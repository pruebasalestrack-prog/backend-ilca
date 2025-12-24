<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use App\Models\RolDet;
use App\Models\Options;
use App\Models\Groups;
use App\Models\OptionsUserCompany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RolesController extends Controller
{
    /**
     * Listar todos los roles con sus opciones
     */
    public function index()
    {
        try {
            $roles = DB::table('roles')
                ->whereNull('deleted_at')
                ->orderBy('id')
                ->get();

            $rolesConOpciones = [];

            foreach ($roles as $rol) {
                $opciones = DB::table('rol_det as rd')
                    ->join('options as op', 'rd.option_id', '=', 'op.id')
                    ->leftJoin('groups as g', 'rd.group_id', '=', 'g.id')
                    ->where('rd.rol_id', $rol->id)
                    ->whereNull('rd.deleted_at')
                    ->select(
                        'op.id as option_id',
                        'op.nombre as option_nombre',
                        'op.url',
                        'rd.group_id',
                        'g.nombre as grupo_nombre',
                        'rd.acceso',
                        'rd.est_create',
                        'rd.est_read',
                        'rd.est_update',
                        'rd.est_delete',
                        'rd.est_print',
                        'rd.est_export',
                        'rd.est_comod1',
                        'rd.est_comod2',
                        'rd.est_comod3',
                        'rd.est_comod4',
                        'rd.est_comod5',
                        'rd.est_comod6',
                        'rd.est_comod7',
                        'rd.est_comod8',
                        'rd.est_comod9',
                        'rd.est_comod10'
                    )
                    ->orderBy('op.nombre')
                    ->get();

                $rolesConOpciones[] = [
                    'id' => $rol->id,
                    'nombre' => $rol->nombre,
                    'created_at' => $rol->created_at,
                    'updated_at' => $rol->updated_at,
                    'opciones' => $opciones
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $rolesConOpciones
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener roles',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener opciones asignadas a un rol
     */
    public function getOpciones($id)
    {
        try {
            $opciones = DB::select("
                SELECT 
                    o.id,
                    o.codigo,
                    o.nombre,
                    rd.est_create as `create`,
                    rd.est_read as `read`,
                    rd.est_update as `update`,
                    rd.est_delete as `delete`,
                    rd.est_comod1 as comod1,
                    rd.est_comod2 as comod2
                FROM rol_det rd
                INNER JOIN options o ON rd.option_id = o.id
                WHERE rd.rol_id = ?
                AND rd.deleted_at IS NULL
                ORDER BY o.nombre
            ", [$id]);

            return response()->json([
                'success' => true,
                'data' => $opciones
            ], 200);
        } catch (\Exception $e) {
            \Log::error('Error en getOpciones: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener opciones del rol',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener un rol específico con sus opciones asignadas
     */
    public function show($id)
    {
        try {
            $rol = Rol::find($id);

            if (!$rol) {
                return response()->json([
                    'success' => false,
                    'message' => 'Rol no encontrado'
                ], 404);
            }

            // Obtener opciones asignadas al rol con sus permisos
            $opciones = DB::table('rol_det as rd')
                ->join('options as op', 'rd.option_id', '=', 'op.id')
                ->leftJoin('groups as g', 'rd.group_id', '=', 'g.id')
                ->where('rd.rol_id', $id)
                ->whereNull('rd.deleted_at')
                ->select(
                    'op.id as option_id',
                    'op.nombre as option_nombre',
                    'op.url',
                    'rd.group_id',
                    'g.nombre as grupo_nombre',
                    'rd.acceso',
                    'rd.est_create',
                    'rd.est_read',
                    'rd.est_update',
                    'rd.est_delete',
                    'rd.est_print',
                    'rd.est_export',
                    'rd.est_comod1',
                    'rd.est_comod2',
                    'rd.est_comod3',
                    'rd.est_comod4',
                    'rd.est_comod5',
                    'rd.est_comod6',
                    'rd.est_comod7',
                    'rd.est_comod8',
                    'rd.est_comod9',
                    'rd.est_comod10'
                )
                ->orderBy('op.nombre')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $rol->id,
                    'nombre' => $rol->nombre,
                    'opciones' => $opciones
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener rol',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener grupos disponibles para asignar a opciones
     */
    public function getGroups()
    {
        try {
            $grupos = DB::table('groups as hijo')
                ->select('hijo.id as hijo_id', 'hijo.nombre as hijo', 'hijo.tiponivel as tiponiv', 'padre.nombre as padre')
                ->leftJoin('groups as padre', 'hijo.group_id', '=', 'padre.id')
                ->where('hijo.tiponivel', '<=', '3')
                ->whereNull('hijo.deleted_at')
                ->orderBy('hijo.tiponivel')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $grupos
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener grupos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener opciones disponibles (no asignadas al rol)
     */
    public function getAvailableOptions($rolId)
    {
        try {
            $options = DB::table('options')
                ->select('id', 'nombre', 'url', 'est_create', 'est_read', 'est_update', 'est_delete', 
                        'est_print', 'est_export', 'est_comod1', 'est_comod2', 'est_comod3', 'est_comod4', 
                        'est_comod5', 'est_comod6', 'est_comod7', 'est_comod8', 'est_comod9', 'est_comod10')
                ->whereNotIn('id', function($query) use ($rolId) {
                    $query->select('option_id')
                        ->from('rol_det')
                        ->where('rol_id', $rolId)
                        ->whereNull('deleted_at');
                })
                ->whereNull('deleted_at')
                ->orderBy('nombre')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $options
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener opciones disponibles',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear un nuevo rol
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'opciones' => 'nullable|array',
            'opciones.*.option_id' => 'required_with:opciones|exists:options,id',
            'opciones.*.group_id' => 'nullable',
            'opciones.*.acceso' => 'nullable'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $fecha = date('Y-m-d H:i:s');
            $userId = auth()->id() ?? 1;

            $rol = Rol::create([
                'nombre' => $request->nombre,
                'user_uuid_created' => $userId,
                'user_uuid_updated' => $userId,
                'created_at' => $fecha,
                'updated_at' => $fecha
            ]);

            // Agregar opciones si se proporcionaron
            if ($request->has('opciones') && is_array($request->opciones)) {
                foreach ($request->opciones as $opcion) {
                    $optionData = DB::table('options')->where('id', $opcion['option_id'])->first();
                    
                    if ($optionData) {
                        DB::table('rol_det')->insert([
                            'rol_id' => $rol->id,
                            'option_id' => $opcion['option_id'],
                            'group_id' => $opcion['group_id'] ?? null,
                            'est_create' => $optionData->est_create ?? 0,
                            'est_read' => $optionData->est_read ?? 0,
                            'est_update' => $optionData->est_update ?? 0,
                            'est_delete' => $optionData->est_delete ?? 0,
                            'est_print' => $optionData->est_print ?? 0,
                            'est_export' => $optionData->est_export ?? 0,
                            'est_comod1' => $optionData->est_comod1 ?? 0,
                            'est_comod2' => $optionData->est_comod2 ?? 0,
                            'est_comod3' => $optionData->est_comod3 ?? 0,
                            'est_comod4' => $optionData->est_comod4 ?? 0,
                            'est_comod5' => $optionData->est_comod5 ?? 0,
                            'est_comod6' => $optionData->est_comod6 ?? 0,
                            'est_comod7' => $optionData->est_comod7 ?? 0,
                            'est_comod8' => $optionData->est_comod8 ?? 0,
                            'est_comod9' => $optionData->est_comod9 ?? 0,
                            'est_comod10' => $optionData->est_comod10 ?? 0,
                            'acceso' => $opcion['acceso'] ?? 0,
                            'user_uuid_created' => $userId,
                            'user_uuid_updated' => $userId,
                            'created_at' => $fecha,
                            'updated_at' => $fecha
                        ]);
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Rol creado correctamente',
                'data' => $rol
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al crear rol',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar opciones de un rol
     */
    public function updateOpciones(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'opciones' => 'required|array',
            'opciones.*.option_id' => 'required|exists:options,id',
            'opciones.*.group_id' => 'nullable',
            'opciones.*.acceso' => 'nullable'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $rol = Rol::find($id);
            if (!$rol) {
                return response()->json([
                    'success' => false,
                    'message' => 'Rol no encontrado'
                ], 404);
            }

            // Eliminar opciones actuales (soft delete)
            DB::table('rol_det')
                ->where('rol_id', $id)
                ->whereNull('deleted_at')
                ->update([
                    'deleted_at' => date('Y-m-d H:i:s'),
                    'user_uuid_updated' => auth()->id() ?? 1,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

            // Agregar nuevas opciones
            $fecha = date('Y-m-d H:i:s');
            $userId = auth()->id() ?? 1;

            foreach ($request->opciones as $opcion) {
                $optionData = DB::table('options')->where('id', $opcion['option_id'])->first();
                
                if ($optionData) {
                    DB::table('rol_det')->insert([
                        'rol_id' => $id,
                        'option_id' => $opcion['option_id'],
                        'group_id' => $opcion['group_id'] ?? null,
                        'est_create' => $optionData->est_create ?? 0,
                        'est_read' => $optionData->est_read ?? 0,
                        'est_update' => $optionData->est_update ?? 0,
                        'est_delete' => $optionData->est_delete ?? 0,
                        'est_print' => $optionData->est_print ?? 0,
                        'est_export' => $optionData->est_export ?? 0,
                        'est_comod1' => $optionData->est_comod1 ?? 0,
                        'est_comod2' => $optionData->est_comod2 ?? 0,
                        'est_comod3' => $optionData->est_comod3 ?? 0,
                        'est_comod4' => $optionData->est_comod4 ?? 0,
                        'est_comod5' => $optionData->est_comod5 ?? 0,
                        'est_comod6' => $optionData->est_comod6 ?? 0,
                        'est_comod7' => $optionData->est_comod7 ?? 0,
                        'est_comod8' => $optionData->est_comod8 ?? 0,
                        'est_comod9' => $optionData->est_comod9 ?? 0,
                        'est_comod10' => $optionData->est_comod10 ?? 0,
                        'acceso' => $opcion['acceso'] ?? 0,
                        'user_uuid_created' => $userId,
                        'user_uuid_updated' => $userId,
                        'created_at' => $fecha,
                        'updated_at' => $fecha
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Opciones actualizadas correctamente'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar opciones',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar un rol
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $rol = Rol::find($id);

            if (!$rol) {
                return response()->json([
                    'success' => false,
                    'message' => 'Rol no encontrado'
                ], 404);
            }

            $rol->update([
                'nombre' => $request->nombre,
                'user_uuid_updated' => auth()->id() ?? 1,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Rol actualizado correctamente',
                'data' => $rol
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar rol',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar permisos en options_user_comp cuando se desactivan en rol_det
     */
    private function updateOptionsUserComp($rolDetId, $permisos)
    {
        $updates = [];
        
        if (($permisos['create'] ?? 0) == 0) $updates['est_create'] = 0;
        if (($permisos['read'] ?? 0) == 0) $updates['est_read'] = 0;
        if (($permisos['update'] ?? 0) == 0) $updates['est_update'] = 0;
        if (($permisos['delete'] ?? 0) == 0) $updates['est_delete'] = 0;
        if (($permisos['print'] ?? 0) == 0) $updates['est_print'] = 0;
        if (($permisos['export'] ?? 0) == 0) $updates['est_export'] = 0;
        if (($permisos['comod1'] ?? 0) == 0) $updates['est_comod1'] = 0;
        if (($permisos['comod2'] ?? 0) == 0) $updates['est_comod2'] = 0;
        if (($permisos['comod3'] ?? 0) == 0) $updates['est_comod3'] = 0;
        if (($permisos['comod4'] ?? 0) == 0) $updates['est_comod4'] = 0;
        if (($permisos['comod5'] ?? 0) == 0) $updates['est_comod5'] = 0;
        if (($permisos['comod6'] ?? 0) == 0) $updates['est_comod6'] = 0;
        if (($permisos['comod7'] ?? 0) == 0) $updates['est_comod7'] = 0;
        if (($permisos['comod8'] ?? 0) == 0) $updates['est_comod8'] = 0;
        if (($permisos['comod9'] ?? 0) == 0) $updates['est_comod9'] = 0;
        if (($permisos['comod10'] ?? 0) == 0) $updates['est_comod10'] = 0;

        if (!empty($updates)) {
            $updates['user_uuid_updated'] = auth()->id() ?? 1;
            $updates['updated_at'] = date('Y-m-d H:i:s');
            
            DB::table('options_user_comp')
                ->where('roldet_id', $rolDetId)
                ->whereNull('deleted_at')
                ->update($updates);
        }
    }

    /**
     * Duplicar un rol
     */
    public function duplicate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'rol_id' => 'required|exists:roles,id',
            'nombre' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Crear el nuevo rol
            $nuevoRol = Rol::create([
                'nombre' => $request->nombre,
                'user_uuid_created' => auth()->id() ?? 1,
                'user_uuid_updated' => auth()->id() ?? 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            // Copiar el detalle del rol original
            $detalleOriginal = RolDet::where('rol_id', $request->rol_id)
                ->whereNull('deleted_at')
                ->get();

            foreach ($detalleOriginal as $detalle) {
                RolDet::create([
                    'rol_id' => $nuevoRol->id,
                    'option_id' => $detalle->option_id,
                    'group_id' => $detalle->group_id,
                    'est_create' => $detalle->est_create,
                    'est_read' => $detalle->est_read,
                    'est_update' => $detalle->est_update,
                    'est_delete' => $detalle->est_delete,
                    'est_print' => $detalle->est_print,
                    'est_export' => $detalle->est_export,
                    'est_comod1' => $detalle->est_comod1,
                    'est_comod2' => $detalle->est_comod2,
                    'est_comod3' => $detalle->est_comod3,
                    'est_comod4' => $detalle->est_comod4,
                    'est_comod5' => $detalle->est_comod5,
                    'est_comod6' => $detalle->est_comod6,
                    'est_comod7' => $detalle->est_comod7,
                    'est_comod8' => $detalle->est_comod8,
                    'est_comod9' => $detalle->est_comod9,
                    'est_comod10' => $detalle->est_comod10,
                    'acceso' => $detalle->acceso,
                    'user_uuid_created' => auth()->id() ?? 1,
                    'user_uuid_updated' => auth()->id() ?? 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Rol duplicado correctamente',
                'data' => $nuevoRol
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al duplicar rol',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar un rol (soft delete)
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $rol = Rol::find($id);

            if (!$rol) {
                return response()->json([
                    'success' => false,
                    'message' => 'Rol no encontrado'
                ], 404);
            }

            // Validar si está en uso en company
            $enUso = DB::table('company')
                ->where('rol_id', $id)
                ->whereNull('deleted_at')
                ->count();

            if ($enUso > 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar, rol está en uso en ' . $enUso . ' compañía(s)',
                    'en_uso' => true,
                    'count' => $enUso
                ], 400);
            }

            // Eliminar el rol
            $rol->user_uuid_updated = auth()->id() ?? 1;
            $rol->updated_at = date('Y-m-d H:i:s');
            $rol->save();
            $rol->delete();

            // Eliminar el detalle del rol
            RolDet::where('rol_id', $id)
                ->whereNull('deleted_at')
                ->update([
                    'deleted_at' => date('Y-m-d H:i:s'),
                    'user_uuid_updated' => auth()->id() ?? 1,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Rol eliminado correctamente'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar rol',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exportar roles
     */
    public function export()
    {
        try {
            $roles = Rol::whereNull('deleted_at')
                ->orderBy('id')
                ->get();

            $data = [];
            foreach ($roles as $rol) {
                $data[] = [
                    'ID' => $rol->id,
                    'Nombre' => $rol->nombre
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $data
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al exportar roles',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
