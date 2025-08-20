<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// аутентификация
Route::post('/register', [AuthController::class, 'register']); // регистрация
Route::post('/reset', [AuthController::class, 'resetToken']); // новый токен
//TaskApi
Route::apiResource('tasks', TaskController::class)->middleware('auth:sanctum');


