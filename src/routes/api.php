<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PrincipalController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/users/permissions', [PrincipalController::class, 'getPermissions']);
Route::get('/users/{id}/rolebyuser', [PrincipalController::class, 'getRoleByUser']);
Route::post('/users/{id}/permissions', [PrincipalController::class, 'addPermissions']);
Route::put('/users/{id}/permissions', [PrincipalController::class, 'updatePermission']);
Route::delete('/users/{id}/permissions/{view_id}', [PrincipalController::class, 'deletePermission']);