<?php

use Illuminate\Support\Facades\Route;
use App\Models\Person;
use App\Models\Task;

Route::get('/', function () {
    return view('dashboard', [
        'people' => Person::with('tasks')->get(),
        'tasks' => Task::with('people')->get()
    ]);
});

// CRUD pessoas (web)
Route::post('/people', [PersonController::class, 'storeWeb']);
Route::delete('/people/{person}', [PersonController::class, 'destroy']);

// CRUD tasks (web)
Route::post('/tasks', [TaskController::class, 'storeWeb']);
Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);