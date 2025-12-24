<?php

use Illuminate\Support\Facades\Route;
//use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\Auth\ResetPasswordController;
use App\Http\Controllers\Api\OptionsController; // STANLEY - Controlador para opciones SECM_0001
use App\Http\Controllers\Api\GroupsController; // Controlador para grupos/menús SECM_0002
use App\Http\Controllers\Api\RolesController; // Controlador para roles SECM_0003


//use App\Http\Controllers\Api\Auth\ForgotPasswordController;


// Route::get('/', function () {
//     return view('welcome');
// });
//Route::get('/csrf-token', function () {
//    return response()->json(['token' => csrf_token()]);
//});

//Route::post('/pruebarequest',[LoginController::class, 'pruebarequest']);

Route::post('/login', [LoginController::class, 'login']); //REQUIERE EMAIL PASSWORD Y FLAG INICIO SESION 
Route::post('/logout', [LoginController::class, 'logout']); //REQUIERE ID Y TOKEN
Route::post('/forgot-password', [ForgotPasswordController::class, 'forgotPassword']);
Route::post('/reset-password', [ResetPasswordController::class, 'resetPassword']);

// ============================================
// GESTIÓN DE OPCIONES (SECM_0001)
// ============================================
Route::get('/options/export', [OptionsController::class, 'export']); // Exportar opciones
Route::get('/options', [OptionsController::class, 'index']); // Listar todas las opciones
Route::get('/options/{id}', [OptionsController::class, 'show']); // Obtener opción específica
Route::post('/options', [OptionsController::class, 'store']); // Crear nueva opción
Route::put('/options/{id}', [OptionsController::class, 'update']); // Actualizar opción
Route::delete('/options/{id}', [OptionsController::class, 'destroy']); // Eliminar opción (soft delete)
Route::post('/options/{id}/restore', [OptionsController::class, 'restore']); // Restaurar opción eliminada
Route::delete('/options/{id}/force', [OptionsController::class, 'destroyWithRole']); // Eliminar opción con roles asociados

// ============================================
// GESTIÓN DE GRUPOS/MENÚS (SECM_0002)
// ============================================
Route::get('/groups/export', [GroupsController::class, 'export']); // Exportar grupos
Route::get('/groups/by-level', [GroupsController::class, 'getByLevel']); // Obtener grupos por nivel
Route::get('/groups', [GroupsController::class, 'index']); // Listar todos los grupos
Route::get('/groups/{id}', [GroupsController::class, 'show']); // Obtener grupo específico
Route::post('/groups', [GroupsController::class, 'store']); // Crear nuevo grupo
Route::put('/groups/{id}', [GroupsController::class, 'update']); // Actualizar grupo
Route::delete('/groups/{id}', [GroupsController::class, 'destroy']); // Eliminar grupo (soft delete)

// ============================================
// GESTIÓN DE ROLES (SECM_0003)
// ============================================
Route::get('/roles/export', [RolesController::class, 'export']); // Exportar roles
Route::get('/roles/groups', [RolesController::class, 'getGroups']); // Obtener grupos para asignar
Route::get('/roles/{id}/available-options', [RolesController::class, 'getAvailableOptions']); // Opciones disponibles
Route::get('/roles/{id}/opciones', [RolesController::class, 'getOpciones']); // Obtener opciones del rol
Route::put('/roles/{id}/opciones', [RolesController::class, 'updateOpciones']); // Actualizar opciones del rol
Route::post('/roles/duplicate', [RolesController::class, 'duplicate']); // Duplicar rol
Route::get('/roles', [RolesController::class, 'index']); // Listar todos los roles
Route::get('/roles/{id}', [RolesController::class, 'show']); // Obtener rol específico con detalle
Route::post('/roles', [RolesController::class, 'store']); // Crear nuevo rol
Route::put('/roles/{id}', [RolesController::class, 'update']); // Actualizar rol
Route::delete('/roles/{id}', [RolesController::class, 'destroy']); // Eliminar rol (soft delete)
