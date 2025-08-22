<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\KelasController;

// Route default Laravel untuk user login
Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

// Auth
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/login', [LoginController::class, 'login']);

// CRUD Users (otomatis membuat index, store, show, update, destroy)
Route::apiResource('users', UserController::class);

// CRUD Kelas
Route::apiResource('kelas', KelasController::class);
