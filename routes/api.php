<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'v1'], function () {
    Route::post('/users', [UserController::class, 'store']); // crear un usuario

    Route::get('/users', [UserController::class, 'index']); // listar los usuarios con los filtros

    Route::get('/users/{id}', [UserController::class, 'show']); // detalle de un usuario

    Route::put('/users/{id}', [UserController::class, 'update']); // actualización completa de un usuario

    Route::patch('/users/{id}', [UserController::class, 'partialUpdate']); // actualización parcial de un usuario

    Route::delete('/users/{id}', [UserController::class, 'destroy']); // eliminar usuario con soft delete
 
    Route::post('/users/{id}/restore', [UserController::class, 'restore']); // restaurar un usuario eliminado
});