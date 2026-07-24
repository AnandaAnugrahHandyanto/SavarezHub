<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ServerController;
use App\Http\Controllers\AgentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Enjoy building your API!
|
*/

Route::get('/', function () {
    return ['message' => 'Welcome to Savarez Hub API'];
});

// TODO: Add Auth Routes

// User Routes
Route::apiResource('users', UserController::class);

// Server Routes
Route::apiResource('servers', ServerController::class);

// Agent Routes
Route::apiResource('agents', AgentController::class);
