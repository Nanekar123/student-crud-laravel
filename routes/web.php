<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// Home page (optional, just a welcome page)
route::get('/', function () {
    return redirect()->route('students.index');
});

// ----------------------
// Student CRUD Routes
// ----------------------

// Show all students
Route::get('/students', [StudentController::class, 'index'])->name('students.index');

// Show form to create new student
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');

// Store new student (form submit)
Route::post('/students', [StudentController::class, 'store'])->name('students.store');

// Show form to edit student
Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');

// Update student (form submit)
Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');

// Delete student
Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');
