<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('companies.index');
});

Route::resource('companies', CompanyController::class);
Route::post('companies/{company}/students', [StudentController::class, 'store'])->name('companies.students.store');
Route::put('students/{student}', [StudentController::class, 'update'])->name('students.update');
