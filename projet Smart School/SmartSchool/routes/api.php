<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



// Cette seule ligne génère automatiquement les 5 routes du CRUD (GET, POST, PUT, DELETE)
Route::apiResource('students', StudentController::class);