<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', [StudentController::class, 'index'])->name('student.form');
Route::post('/store', [StudentController::class, 'store'])->name('student.store');
Route::get('/display', [StudentController::class, 'display'])->name('student.display');
Route::get('/clear', [StudentController::class, 'clear'])->name('student.clear');
