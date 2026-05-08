<?php

use Illuminate\Support\Facades\Route;
use App\Models\Person;
use App\Models\Task;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\TaskController;

Route::get('/', [TaskController::class, 'index'])
    ->name('dashboard');

Route::resource('tasks', TaskController::class);

Route::resource('people', PersonController::class);