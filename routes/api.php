<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthorController;

Route::get('/authors', [\App\Http\Controllers\AuthorController::class, 'index']);
Route::post('/authors', [\App\Http\Controllers\AuthorController::class, 'store']);
Route::get('/authors/{id}', [AuthorController::class, 'show']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
