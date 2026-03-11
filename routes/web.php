<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

//Student Routes//
Route::resource('students', StudentController::class);
Route::post('students/{student}/documents', [StudentController::class, 'storeDocument'])->name('students.storeDocument');
Route::get('students/{student}/pdf', [StudentController::class, 'downloadPDF'])->name('students.downloadPDF');
