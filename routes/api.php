<?php

use App\Http\Controllers\Api\NotesController;
use Illuminate\Support\Facades\Route;

Route::controller(NotesController::class)->group(function () {
    Route::get('/notes', 'index');
    Route::get('/notes/{id}', 'show')->whereNumber('id');
    Route::post('/notes', 'store');
    Route::patch('/notes/{id}', 'update')->whereNumber('id');
    Route::delete('/notes/{id}', 'destroy')->whereNumber('id');
});
