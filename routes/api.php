<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FuncaoController;
use App\Http\Controllers\BarbershopController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProfessionalController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\FinancialEntryController;
use App\Http\Controllers\CommissionController;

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

// Rotas de Barbearias (protegidas por autenticação)
Route::prefix('barbershops')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [BarbershopController::class, 'index']);
    Route::post('/', [BarbershopController::class, 'store']);
    Route::put('/{barbershop}', [BarbershopController::class, 'update']);
});

// Rotas com contexto de barbearia (multi-tenant)
Route::middleware(['auth:sanctum', 'tenant'])->group(function () {
    Route::prefix('customers')->group(function () {
        Route::get('/', [CustomerController::class, 'index']);
        Route::post('/', [CustomerController::class, 'store']);
        Route::get('/{customer}', [CustomerController::class, 'show']);
        Route::put('/{customer}', [CustomerController::class, 'update']);
        Route::delete('/{customer}', [CustomerController::class, 'destroy']);
    });

    Route::prefix('professionals')->group(function () {
        Route::get('/', [ProfessionalController::class, 'index']);
        Route::post('/', [ProfessionalController::class, 'store']);
        Route::get('/{professional}', [ProfessionalController::class, 'show']);
        Route::put('/{professional}', [ProfessionalController::class, 'update']);
        Route::delete('/{professional}', [ProfessionalController::class, 'destroy']);
    });

    Route::prefix('services')->group(function () {
        Route::get('/', [ServiceController::class, 'index']);
        Route::post('/', [ServiceController::class, 'store']);
        Route::get('/{service}', [ServiceController::class, 'show']);
        Route::put('/{service}', [ServiceController::class, 'update']);
        Route::delete('/{service}', [ServiceController::class, 'destroy']);
    });

    Route::prefix('products')->group(function () {
        Route::get('/', [ProductController::class, 'index']);
        Route::post('/', [ProductController::class, 'store']);
        Route::get('/{product}', [ProductController::class, 'show']);
        Route::put('/{product}', [ProductController::class, 'update']);
        Route::delete('/{product}', [ProductController::class, 'destroy']);
    });

    Route::prefix('appointments')->group(function () {
        Route::get('/', [AppointmentController::class, 'index']);
        Route::post('/', [AppointmentController::class, 'store']);
        Route::get('/{appointment}', [AppointmentController::class, 'show']);
        Route::put('/{appointment}', [AppointmentController::class, 'update']);
        Route::delete('/{appointment}', [AppointmentController::class, 'destroy']);
    });

    Route::prefix('financial-entries')->group(function () {
        Route::get('/', [FinancialEntryController::class, 'index']);
        Route::post('/', [FinancialEntryController::class, 'store']);
        Route::get('/{financialEntry}', [FinancialEntryController::class, 'show']);
        Route::put('/{financialEntry}', [FinancialEntryController::class, 'update']);
        Route::delete('/{financialEntry}', [FinancialEntryController::class, 'destroy']);
    });

    Route::prefix('commissions')->group(function () {
        Route::get('/', [CommissionController::class, 'index']);
        Route::put('/{commission}', [CommissionController::class, 'update']);
    });
});

// Rotas de Funções (protegidas por autenticação)
Route::prefix('funcoes')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [FuncaoController::class, 'index']);
    Route::get('/{id}', [FuncaoController::class, 'show']);
    Route::post('/', [FuncaoController::class, 'store']);
    Route::put('/{id}', [FuncaoController::class, 'update']);
    Route::delete('/{id}', [FuncaoController::class, 'destroy']);
});
