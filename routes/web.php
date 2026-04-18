<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return redirect()->route('students.index'); // Redirect default page to our student list
});

// This single line creates all the routes for CRUD!
Route::resource('students', StudentController::class);