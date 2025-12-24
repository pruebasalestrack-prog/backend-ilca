<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Groups;
use App\Models\RolDet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class GroupsController extends Controller
{
    /**
     * Listar todos los grupos con su jerarquía
     */
    public function index()
    {
        try {
            $groups = DB::select("
                SELECT 
                    niv1.id,
                    niv1.nombre,
                    niv2.nombre as nivel_superior,
                    CASE 
                        WHEN niv1.tiponivel = 1 THEN 'Nivel 1'
                        WHEN niv1.tiponivel = 2 THEN 'Nivel 2'
                        WHEN niv1.tiponivel = 3 THEN 'Nivel 3'
                        ELSE 'Nivel ' + CAST(niv1.tiponivel AS VARCHAR)
                    END as tipo
                FROM groups niv1
                LEFT JOIN groups niv2 ON niv1.group_id = niv2.id AND niv2.deleted_at IS NULL
                ORDER BY niv1.id ASC
            ");

            return response()->json([
                'success' => true,
                'data' => $groups,
                'total' => count($groups)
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
     * Obtener un grupo específico
     */
    public function show($id)
    {
        try {
            $group = Groups::find($id);

            if (!$group) {
                return response()->json([
                    'success' => false,
                    'message' => 'Grupo no encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $group
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener grupo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener grupos por tipo de nivel (para selects dinámicos)
     */
    public function getByLevel(Request $request)
    {
        try {
            $tipo = $request->input('tipo');

            if ($tipo == '1') {
                return response()->json([
                    'success' => true,
                    'data' => []
                ], 200);
            }

            if ($tipo == '2') {
                $grupos = DB::select('SELECT padre.nombre as padre, hijo.nombre as hijo, padre.id as padre_id, hijo.id as hijo_id
                    FROM groups padre
                    FULL OUTER JOIN groups hijo ON (hijo.group_id = padre.id)
                    WHERE hijo.tiponivel = \'1\' AND hijo.deleted_at IS NULL');
            } else if ($tipo == '3') {
                $grupos = DB::select('SELECT padre.nombre as padre, hijo.nombre as hijo, padre.id as padre_id, hijo.id as hijo_id
                    FROM groups padre
                    INNER JOIN groups hijo ON (hijo.group_id = padre.id)
                    WHERE hijo.tiponivel = \'2\' AND hijo.deleted_at IS NULL');
            }

            return response()->json([
                'success' => true,
                'data' => $grupos ?? []
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener grupos por nivel',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear un nuevo grupo
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'tiponivel' => 'required|integer|min:1|max:3',
            'group_id' => 'nullable|exists:groups,id'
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

            $now = date('Y-m-d H:i:s.v');
            
            DB::statement(
                "INSERT INTO groups (group_id, nombre, tiponivel, user_uuid_created, user_uuid_updated, created_at, updated_at) 
                VALUES (?, ?, ?, ?, ?, CONVERT(datetime, ?, 121), CONVERT(datetime, ?, 121))",
                [
                    ($request->group_id == 'N' || empty($request->group_id)) ? null : (int)$request->group_id,
                    $request->nombre,
                    (int)$request->tiponivel,
                    auth()->id() ?? 1,
                    auth()->id() ?? 1,
                    $now,
                    $now
                ]
            );
            
            $group = Groups::where('nombre', $request->nombre)
                ->where('tiponivel', $request->tiponivel)
                ->orderBy('id', 'desc')
                ->first();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Grupo creado correctamente',
                'data' => $group
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al crear grupo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar un grupo
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'tiponivel' => 'required|integer|min:1|max:3',
            'group_id' => 'nullable|exists:groups,id'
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

            $group = Groups::find($id);

            if (!$group) {
                return response()->json([
                    'success' => false,
                    'message' => 'Grupo no encontrado'
                ], 404);
            }

            $now = date('Y-m-d H:i:s.v');
            
            DB::statement(
                "UPDATE groups SET nombre = ?, tiponivel = ?, group_id = ?, user_uuid_updated = ?, updated_at = CONVERT(datetime, ?, 121) WHERE id = ?",
                [
                    $request->nombre,
                    (int)$request->tiponivel,
                    ($request->group_id == 'N' || empty($request->group_id)) ? null : (int)$request->group_id,
                    auth()->id() ?? 1,
                    $now,
                    $id
                ]
            );
            
            $group = Groups::find($id);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Grupo actualizado correctamente',
                'data' => $group
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar grupo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar un grupo (soft delete)
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $group = Groups::find($id);

            if (!$group) {
                return response()->json([
                    'success' => false,
                    'message' => 'Grupo no encontrado'
                ], 404);
            }

            // Validar si está en uso en rol_det
            $enUsoRol = RolDet::where('group_id', $id)
                ->whereNull('deleted_at')
                ->count();

            // Validar si tiene grupos hijos
            $enUsoHijos = Groups::where('group_id', $id)
                ->whereNull('deleted_at')
                ->count();

            if ($enUsoRol > 0 || $enUsoHijos > 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar, grupo está en uso',
                    'en_uso' => true
                ], 400);
            }

            $group->user_uuid_updated = auth()->id() ?? 1;
            $group->save();
            $group->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Grupo eliminado correctamente'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar grupo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exportar grupos
     */
    public function export()
    {
        try {
            $groups = DB::table('groups as niv1')
                ->leftJoin('groups as niv2', 'niv1.group_id', '=', 'niv2.id')
                ->select('niv1.id', 'niv1.nombre', 'niv2.nombre as nombre_sup', 'niv1.tiponivel')
                ->whereNull('niv1.deleted_at')
                ->orderBy('niv1.id')
                ->get();

            $data = [];
            foreach ($groups as $group) {
                $data[] = [
                    'ID' => $group->id,
                    'Nombre' => $group->nombre,
                    'Nivel Superior' => $group->nombre_sup ?? '',
                    'Tipo' => 'Nivel ' . $group->tiponivel
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $data
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al exportar grupos',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
