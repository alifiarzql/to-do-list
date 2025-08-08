<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Ubah route '/' agar langsung ke daftar tugas
Route::get('/', [TaskController::class, 'index']);

// Resource untuk operasi CRUD
Route::resource('tasks', TaskController::class);

