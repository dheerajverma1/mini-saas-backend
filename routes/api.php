<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompanyAuthController;
use App\Http\Controllers\Api\FeatureController;
use App\Http\Controllers\Api\PlanController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::post('/company/register', [CompanyAuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/plans', [PlanController::class, 'index']);

    Route::post('/subscribe', [SubscriptionController::class, 'subscribe'])
        ->middleware('role:admin');

    Route::get('/company/users', [UserController::class, 'index'])
        ->middleware('role:admin,manager');

    Route::post('/company/users', [UserController::class, 'store'])
        ->middleware('role:admin');

    Route::get('/features', [FeatureController::class, 'index']);
});

