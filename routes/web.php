<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "Welcome to Student System";
});

Route::get('/students', function () {
    return "List of Students";
});

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return "Admin Dashboard";
    });

    Route::get('/students', function () {
        return "Admin Student List";
    });
});

Route::get('/students-view', function () {
    return view('students'); 
});

// use App\Http\Controllers\StudentController;

Route::get('/students-controller', [StudentController::class, 'index']);

Route::get('/student/edit', function () {
    return view('update-student');
});

Route::get('/student/{id}', function ($id) {
    return "Student ID: " . $id;
});


 

Route::put('/student/update', function () {
    return "Student Updated!";
});



use App\Http\Controllers\StudentController;


Route::prefix('admin')->group(function () {
    
    
    Route::get('/manage-students', [StudentController::class, 'index']);

    
    Route::delete('/student/delete', [StudentController::class, 'destroy']);
    
});