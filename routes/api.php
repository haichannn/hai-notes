<?php

use App\Http\Controllers\Api\{
    NotesController,
    AuthController
};
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/login', 'login');
    Route::post('/logout', 'logout')->middleware('auth:sanctum');
});

Route::controller(NotesController::class)->middleware(['auth:sanctum'])->group(function () {
    Route::get('/notes', 'index');
    Route::get('/notes/{id}', 'show')->whereNumber('id');
    Route::post('/notes', 'store');
    Route::patch('/notes/{id}', 'update')->whereNumber('id');
    Route::delete('/notes/{id}', 'destroy')->whereNumber('id');
});
