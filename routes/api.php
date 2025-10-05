<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FuncaoController;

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

// Rotas de Autenticação
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum');
});

// Rotas de Usuários (protegidas por autenticação)
Route::prefix('users')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [UserController::class, 'index']);
    Route::get('/{id}', [UserController::class, 'show']);
    Route::post('/', [UserController::class, 'store']);
    Route::put('/{id}', [UserController::class, 'update']);
    Route::delete('/{id}', [UserController::class, 'destroy']);
    Route::patch('/{id}/toggle-status', [UserController::class, 'toggleStatus']);
    Route::patch('/{id}/toggle-block', [UserController::class, 'toggleBlock']);
});

// Rotas de Funções (protegidas por autenticação)
Route::prefix('funcoes')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [FuncaoController::class, 'index']);
    Route::get('/{id}', [FuncaoController::class, 'show']);
    Route::post('/', [FuncaoController::class, 'store']);
    Route::put('/{id}', [FuncaoController::class, 'update']);
    Route::delete('/{id}', [FuncaoController::class, 'destroy']);
});
