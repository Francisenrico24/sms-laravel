<?php

use App\Http\Controllers\DepartmentsController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\SubjectsController;
use App\Http\Controllers\GradesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/departments', [DepartmentsController::class, 'index']);
Route::get('/faculty', [FacultyController::class, 'index']);
Route::get('/students', [StudentsController::class, 'index']);
Route::get('/subjects', [SubjectsController::class, 'index']);
Route::get('/grades', [GradesController::class, 'index']);
