<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Options;
use App\Models\RolDet;
use App\Models\OptionsUserCompany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * STANLEY - Controlador API para gestión de opciones del sistema (SECM_0001)
 * Basado en la funcionalidad del ILCA antiguo
 * Maneja CRUD completo de opciones con sus 16 permisos
 */
class OptionsController extends Controller
{
    public function __construct()
    {
        // STANLEY - Sin middleware para pruebas
    }

    /**
     * STANLEY - Listar todas las opciones con paginación y filtros
     * GET /api/options
     */
    public function index(Request $request)
    {
        try {
            $query = Options::whereNull('deleted_at');

            // STANLEY - Filtro por búsqueda (nombre o url)
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('nombre', 'LIKE', "%{$search}%")
                      ->orWhere('url', 'LIKE', "%{$search}%");
                });
            }

            // STANLEY - Obtener todas las opciones sin paginación
            $options = $query->orderBy('id', 'asc')->get();

            return response()->json([
                'success' => true,
                'data' => $options,
                'total' => $options->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener opciones: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * STANLEY - Obtener una opción específica
     * GET /api/options/{id}
     */
    public function show($id)
    {
        try {
            $option = Options::whereNull('deleted_at')->find($id);

            if (!$option) {
                return response()->json([
                    'success' => false,
                    'message' => 'Opción no encontrada'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $option
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener opción: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * STANLEY - Crear nueva opción
     * POST /api/options
     */
    public function store(Request $request)
    {
        try {
            // STANLEY - Validaciones
            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:100',
                'url' => 'required|string|max:100|unique:options,url,NULL,id,deleted_at,NULL',
                'permisos' => 'array'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Errores de validación',
                    'errors' => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();

            // STANLEY - Procesar permisos (igual que en ILCA antiguo)
            $permisos_default = [0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0];
            $permisos_nombres = ['Crear','Consultar','Editar','Eliminar','Imprimir','Exportar','1','2','3','4','5','6','7','8','9','10'];
            
            if ($request->has('permisos') && is_array($request->permisos)) {
                foreach ($request->permisos as $permiso) {
                    $indice = array_search($permiso, $permisos_nombres);
                    if ($indice !== false) {
                        $permisos_default[$indice] = 1;
                    }
                }
            }

            // STANLEY - Crear opción
            $option = Options::create([
                'nombre' => $request->nombre,
                'url' => $request->url,
                'est_create' => $permisos_default[0],
                'est_read' => $permisos_default[1],
                'est_update' => $permisos_default[2],
                'est_delete' => $permisos_default[3],
                'est_print' => $permisos_default[4],
                'est_export' => $permisos_default[5],
                'est_comod1' => $permisos_default[6],
                'est_comod2' => $permisos_default[7],
                'est_comod3' => $permisos_default[8],
                'est_comod4' => $permisos_default[9],
                'est_comod5' => $permisos_default[10],
                'est_comod6' => $permisos_default[11],
                'est_comod7' => $permisos_default[12],
                'est_comod8' => $permisos_default[13],
                'est_comod9' => $permisos_default[14],
                'est_comod10' => $permisos_default[15],
                'user_uuid_created' => 1, // STANLEY - Hardcodeado para pruebas
                'user_uuid_updated' => 1, // STANLEY - Hardcodeado para pruebas
                'created_at' => now(),
                'updated_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Opción creada exitosamente',
                'data' => $option
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al crear opción: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * STANLEY - Actualizar opción existente
     * PUT /api/options/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            $option = Options::whereNull('deleted_at')->find($id);

            if (!$option) {
                return response()->json([
                    'success' => false,
                    'message' => 'Opción no encontrada'
                ], 404);
            }

            // STANLEY - Validaciones
            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:100',
                'url' => 'required|string|max:100|unique:options,url,' . $id . ',id,deleted_at,NULL',
                'permisos' => 'array'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Errores de validación',
                    'errors' => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();

            // STANLEY - Procesar permisos
            $permisos_default = [0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0];
            $permisos_nombres = ['Crear','Consultar','Editar','Eliminar','Imprimir','Exportar','1','2','3','4','5','6','7','8','9','10'];
            
            if ($request->has('permisos') && is_array($request->permisos)) {
                foreach ($request->permisos as $permiso) {
                    $indice = array_search($permiso, $permisos_nombres);
                    if ($indice !== false) {
                        $permisos_default[$indice] = 1;
                    }
                }
            }

            // STANLEY - Actualizar opción
            $option->update([
                'nombre' => $request->nombre,
                'url' => $request->url,
                'est_create' => $permisos_default[0],
                'est_read' => $permisos_default[1],
                'est_update' => $permisos_default[2],
                'est_delete' => $permisos_default[3],
                'est_print' => $permisos_default[4],
                'est_export' => $permisos_default[5],
                'est_comod1' => $permisos_default[6],
                'est_comod2' => $permisos_default[7],
                'est_comod3' => $permisos_default[8],
                'est_comod4' => $permisos_default[9],
                'est_comod5' => $permisos_default[10],
                'est_comod6' => $permisos_default[11],
                'est_comod7' => $permisos_default[12],
                'est_comod8' => $permisos_default[13],
                'est_comod9' => $permisos_default[14],
                'est_comod10' => $permisos_default[15],
                'user_uuid_updated' => 1, // STANLEY - Hardcodeado para pruebas
                'updated_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Opción actualizada exitosamente',
                'data' => $option->fresh()
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar opción: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * STANLEY - Eliminar opción (soft delete)
     * DELETE /api/options/{id}
     */
    public function destroy($id)
    {
        try {
            $option = Options::whereNull('deleted_at')->find($id);

            if (!$option) {
                return response()->json([
                    'success' => false,
                    'message' => 'Opción no encontrada'
                ], 404);
            }

            DB::beginTransaction();

            // STANLEY - Soft delete
            $option->update([
                'deleted_at' => now(),
                'user_uuid_updated' => 1, // STANLEY - Hardcodeado para pruebas
                'updated_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Opción eliminada exitosamente'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar opción: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * STANLEY - Restaurar opción eliminada
     * POST /api/options/{id}/restore
     */
    public function restore($id)
    {
        try {
            $option = Options::whereNotNull('deleted_at')->find($id);

            if (!$option) {
                return response()->json([
                    'success' => false,
                    'message' => 'Opción eliminada no encontrada'
                ], 404);
            }

            DB::beginTransaction();

            $option->update([
                'deleted_at' => null,
                'user_uuid_updated' => 1, // STANLEY - Hardcodeado para pruebas
                'updated_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Opción restaurada exitosamente',
                'data' => $option->fresh()
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al restaurar opción: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * STANLEY - Eliminar opción con roles asociados (forzado)
     * DELETE /api/options/{id}/force
     */
    public function destroyWithRole($id)
    {
        try {
            $option = Options::whereNull('deleted_at')->find($id);

            if (!$option) {
                return response()->json([
                    'success' => false,
                    'message' => 'Opción no encontrada'
                ], 404);
            }

            DB::beginTransaction();

            // STANLEY - Eliminar la opción
            $option->update([
                'deleted_at' => now(),
                'user_uuid_updated' => 1,
                'updated_at' => now()
            ]);

            // STANLEY - Obtener los roles asociados
            $roles = RolDet::where('option_id', $id)
                ->whereNull('deleted_at')
                ->get();

            foreach ($roles as $rol) {
                // STANLEY - Eliminar rol_det
                $rol->update([
                    'deleted_at' => now(),
                    'user_uuid_updated' => 1,
                    'updated_at' => now()
                ]);

                // STANLEY - Eliminar options_user_comp asociados
                OptionsUserCompany::where('roldet_id', $rol->id)
                    ->whereNull('deleted_at')
                    ->update([
                        'deleted_at' => now(),
                        'user_uuid_updated' => 1,
                        'updated_at' => now()
                    ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Opción eliminada exitosamente de roles y usuarios'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar opción: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * STANLEY - Exportar opciones a Excel/JSON
     * GET /api/options/export/data
     */
    public function export(Request $request)
    {
        try {
            $options = Options::whereNull('deleted_at')
                ->orderBy('id', 'asc')
                ->get();

            $exportData = $options->map(function($option) {
                return [
                    'ID' => $option->id,
                    'Nombre' => $option->nombre,
                    'URL' => $option->url,
                    'C' => $option->est_create ? 'S' : 'N',
                    'R' => $option->est_read ? 'S' : 'N',
                    'U' => $option->est_update ? 'S' : 'N',
                    'D' => $option->est_delete ? 'S' : 'N',
                    'P' => $option->est_print ? 'S' : 'N',
                    'E' => $option->est_export ? 'S' : 'N',
                    '1' => $option->est_comod1 ? 'S' : 'N',
                    '2' => $option->est_comod2 ? 'S' : 'N',
                    '3' => $option->est_comod3 ? 'S' : 'N',
                    '4' => $option->est_comod4 ? 'S' : 'N',
                    '5' => $option->est_comod5 ? 'S' : 'N',
                    '6' => $option->est_comod6 ? 'S' : 'N',
                    '7' => $option->est_comod7 ? 'S' : 'N',
                    '8' => $option->est_comod8 ? 'S' : 'N',
                    '9' => $option->est_comod9 ? 'S' : 'N',
                    '10' => $option->est_comod10 ? 'S' : 'N'
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $exportData,
                'total' => $exportData->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al exportar opciones: ' . $e->getMessage()
            ], 500);
        }
    }
}