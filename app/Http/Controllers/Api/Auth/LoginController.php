<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;

//namespace App\Http\Controllers;



class LoginController extends Controller
{

    public function login(Request $request)
    {
        // Validar campos obligatorios
        try {
            $tStart = microtime(true);
            Log::info('login.attempt.start', ['email' => $request->email]);
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
                'flag_inicio_sesion' => 'required|integer' /// SI ES 1 ES TIPO CIERRE SESION SI ES 0 ES TIPO INICIO SESION
            ]);
            // Buscar usuario por email (consulta ligera primero)
            $tQueryStart = microtime(true);
            $user = User::where('email', $request->email)->first();
            $tQueryEnd = microtime(true);
            Log::info('login.db.query', ['email' => $request->email, 'duration_ms' => round(($tQueryEnd - $tQueryStart) * 1000, 2), 'found' => $user ? true : false]);


            //dd($user);
            if (!$user) {
                return response()->json(['error' => 'Usuario no encontrado'], 404);
            }
            if (!empty($user->deleted_at)) {
                return response()->json(['error' => 'Usuario se encuenra eliminado'], 404);
            }

            if ($user->estatus == 0) {
                return response()->json(['error' => 'Usuario inactivo, contactar al administrador'], 403);
            }

            if ($user->bloqueo == 1) {
                return response()->json(['error' => 'Usuario bloqueado, contactar al administrador'], 403);
            }

            // Validar contraseña usando bcrypt
            $tHashStart = microtime(true);
            $hashOk = Hash::check($request->password, $user->password);
            $tHashEnd = microtime(true);
            Log::info('login.hashcheck', ['email' => $request->email, 'duration_ms' => round(($tHashEnd - $tHashStart) * 1000, 2), 'ok' => $hashOk]);

            if (!$hashOk) {
                return response()->json(['error' => 'Contraseña incorrecta'], 401);
            }

            // Generar token JWT (usar usuario ligero)
            $tTokenStart = microtime(true);
            $token = JWTAuth::fromUser($user);
            $tTokenEnd = microtime(true);
            Log::info('login.token', ['email' => $request->email, 'duration_ms' => round(($tTokenEnd - $tTokenStart) * 1000, 2)]);

            // Cargar relaciones pesadas solo para construir la respuesta
            $tLoadRelStart = microtime(true);
            $user->load([
                'Companies.UserCompany.ProfilesUserComp' => function($query) {
                    $query->limit(1000);
                },
                'Companies.UserCompany.ProfilesUserComp.RolDet.Option'
            ]);
            $tLoadRelEnd = microtime(true);
            Log::info('login.db.load_relations', ['email' => $request->email, 'duration_ms' => round(($tLoadRelEnd - $tLoadRelStart) * 1000, 2)]);

            $ttlseconds = JWTAuth::factory()->getTTL() * 60;

            $tParseStart = microtime(true);
            $user = $this->parsearLogin($user);
            $tParseEnd = microtime(true);
            Log::info('login.parse', ['email' => $request->email, 'duration_ms' => round(($tParseEnd - $tParseStart) * 1000, 2)]);
            $tEnd = microtime(true);
            Log::info('login.attempt.end', ['email' => $request->email, 'total_duration_ms' => round(($tEnd - $tStart) * 1000, 2)]);
            //dd($user);
            return response()->json([
                'token' => $token,
                'token_type' => 'bearer',
                'expires_in' => $ttlseconds,
                'user' => [
                    'id' => $user->id ?? null,
                    'email' => $user->email ?? null,
                    'name' => trim(($user->nombre ?? '') . ' ' . ($user->apellido ?? '')),
                    'tipo_usuario' => $user->tipouser ?? null,
                    'remember_token' => $user->remember_token ?? null,
                    'companies' => $user->Companies ?? [],
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function loginv2(Request $request)
    {
        // Validar campos obligatorios
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
                'flag_inicio_sesion' => 'required|integer' /// SI ES 1 ES TIPO CIERRE SESION SI ES 0 ES TIPO INICIO SESION
            ]);
            // Buscar usuario por email
            $user = User::where('email', $request->email)
                ->with([
                    'Companies.UserCompany.ProfilesUserComp' => function($query) {
                        $query->limit(999999);
                    },
                    'Companies.UserCompany.ProfilesUserComp.RolDet.Option'
                ])->first();

            if (!$user) {
                return response()->json(['error' => 'Usuario no encontrado'], 404);
            }
            if (!$user->deleted_at == null) {
                return response()->json(['error' => 'Usuario se encuenra eliminado'], 404);
            }

            if ($user->estatus == 0) {
                return response()->json(['error' => 'Usuario inactivo, contactar al administrador'], 403);
            }

            if ($user->bloqueo == 1) {
                return response()->json(['error' => 'Usuario bloqueado, contactar al administrador'], 403);
            }
            // Validar contraseña usando bcrypt
            if (!Hash::check($request->password, $user->password)) {
                return response()->json(['error' => 'Contraseña incorrecta'], 401);
            }

            $token = JWTAuth::fromUser($user);

            $ttlseconds = JWTAuth::factory()->getTTL() * 60;

            $user = $this->parsearLogin($user);
            //dd($user);
            return response()->json([
                'token' => $token,
                'token_type' => 'bearer',
                'expires_in' => $ttlseconds,
                'user' => [
                    'id' => $user->id ?? null,
                    'email' => $user->email ?? null,
                    'name' => trim(($user->nombre ?? '') . ' ' . ($user->apellido ?? '')),
                    'tipo_usuario' => $user->tipouser ?? null,
                    'companies' => $user->Companies ?? [],
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            $tStart = microtime(true);
            Log::info('logout.attempt.start', ['ip' => $request->ip(), 'email_seed' => $request->input('email')]);

            // Si envías token como parámetro
            $token = $request->bearerToken() ?? $request->token;
            Log::info('logout.token.received', ['has_token' => $token ? true : false]);

            // Obtener el usuario autenticado
            $tAuthStart = microtime(true);
            $user = JWTAuth::setToken($token)->authenticate();
            $tAuthEnd = microtime(true);
            Log::info('logout.authenticate', ['duration_ms' => round(($tAuthEnd - $tAuthStart) * 1000, 2), 'user_id' => $user->id ?? null]);

            if (!$user) {
                Log::warning('logout.no_user', ['token' => $token]);
                return response()->json(['error' => 'Usuario no autenticado'], 401);
            }

            // Invalidate the token
            $tInvStart = microtime(true);
            JWTAuth::invalidate($token);
            $tInvEnd = microtime(true);
            Log::info('logout.invalidate', ['duration_ms' => round(($tInvEnd - $tInvStart) * 1000, 2)]);

            // Limpiar remember_token
            $tSaveStart = microtime(true);
            $user->remember_token = null;
            $user->save();
            $tSaveEnd = microtime(true);
            Log::info('logout.user_save', ['duration_ms' => round(($tSaveEnd - $tSaveStart) * 1000, 2)]);

            $tEnd = microtime(true);
            Log::info('logout.attempt.end', ['total_duration_ms' => round(($tEnd - $tStart) * 1000, 2), 'user_id' => $user->id ?? null]);

            return response()->json(['message' => 'Sesión cerrada exitosamente']);
        } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
            Log::error('logout.error.token_expired', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Token expirado'], 401);
        } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
            Log::error('logout.error.token_invalid', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Token inválido'], 401);
        } catch (\Exception $e) {
            Log::error('logout.exception', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Error al cerrar sesión', 'details' => $e->getMessage()], 500);
        }
    }

    private function parsearLogin($user)
    {
        $companies = $user->Companies->transform(function ($company) {
            // Tomar el primer registro user_company
            $uc = $company->UserCompany->first();

            // Si no hay user_company, solo devuelve la company
            //if (!$uc) return $company;

            // Obtener perfiles (opciones) del usuario en esta compañía
            $profiles = $uc->ProfilesUserComp->map(function ($profile) {
                $option = optional($profile->RolDet->Option);

                return [
                    'option' => [
                        'nombre' => $option->nombre,
                        'url' => $option->url,
                    ],
                    'permisos' => [
                        'est_create' => $profile->est_create,
                        'est_read' => $profile->est_read,
                        'est_update' => $profile->est_update,
                        'est_delete' => $profile->est_delete,
                        'est_print' => $profile->est_print,
                        'est_export' => $profile->est_export,
                        'est_comod1' => $profile->est_comod1,
                        'est_comod2' => $profile->est_comod2,
                        'est_comod3' => $profile->est_comod3,
                        'est_comod4' => $profile->est_comod4,
                        'est_comod5' => $profile->est_comod5,
                        'est_comod6' => $profile->est_comod6,
                        'est_comod7' => $profile->est_comod7,
                        'est_comod8' => $profile->est_comod8,
                        'est_comod9' => $profile->est_comod9,
                        'est_comod10' => $profile->est_comod10,
                    ]
                ];
            })->unique(fn($item) => $item['option']['url'])->values();
            //dd($profiles);
            // Devuelve la company con user_company y perfiles
            return [
                'id' => $company->id,
                'rol_id' => $company->rol_id,
                'nick' => $company->nick,
                'razonsocial' => $company->razonsocial,
                'direccion' => $company->direccion,
                'telefono' => $company->telefono,
                'identificacion' => $company->identificacion,
                'conexion' => $company->conexion,
                'comentario' => $company->comentario,
                'vigencia' => $company->vigencia,
                'notifica' => $company->notifica,
                'acceso' => $company->acceso,
                'entorno' => $company->entorno,
                'created_at' => $company->created_at,
                'updated_at' => $company->updated_at,
                'deleted_at' => $company->deleted_at,

                // Datos del user_company
                'user_company' => $uc->only([
                    'id',
                    'user_id',
                    'tipouser',
                    'tipouser_code',
                    'comentario',
                    'cant_dashboard',
                    'dashboard1',
                    'dashboard2',
                    'dashboard3',
                    'dashboard4',
                    'cant_dashbox',
                    'dashbox1',
                    'dashbox2',
                    'dashbox3',
                    'dashbox4'
                ]),

                // Perfiles / opciones del usuario en esta compañía
                'profiles_user_comp' => $profiles,
            ];
        });
        $user = $user->setRelation('Companies', $companies);
        return $user;
    }

    public function pruebarequest(Request $request)
    {
        response()->json([
            'mensaje' => 'Funciona correctamente'
        ]);
    }
}
