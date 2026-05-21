<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;

Route::get('/', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerForm']);
Route::post('/register', [AuthController::class, 'register']);

/* SUPER ADMIN LOGIN */
Route::get('/superlogin', [AuthController::class, 'superLoginForm']);
Route::post('/superlogin', [AuthController::class, 'superLogin']);

Route::get('/superregister', [AuthController::class, 'superRegisterForm']);
Route::post('/superregister', [AuthController::class, 'superRegister']);

Route::get('/dashboard', [DashboardController::class, 'index']);

Route::get('/chat', [ChatController::class, 'index']);
Route::post('/chat/send', [ChatController::class, 'send']);
Route::get('/chat/messages', [ChatController::class, 'fetch']);
Route::post('/chat/edit/{id}', [ChatController::class, 'update']);
Route::post('/chat/react/{id}', [ChatController::class, 'react']);
Route::post('/chat/delete-all', [ChatController::class, 'deleteAll']);

Route::get('/admin', [AdminController::class, 'index']);
Route::post('/approve/{id}', [AdminController::class, 'approve']);

Route::get('/logout', [AuthController::class, 'logout']);