<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController; // <-- Add this here

Route::get('/', function () {
    return view('welcome');
});

// Your student route
Route::get('/student/{id?}', [StudentController::class, 'index']);