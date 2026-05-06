<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\PersonTaskController;

//Gera o Crud para as pessoas e tarefas, respectivamente
Route::apiResource('people', PersonController::class);
Route::apiResource('tasks', TaskController::class);

//Rotas para atribuir e desatribuir tarefas às pessoas
Route::post('/people/{person}/tasks', [PersonTaskController::class, 'assignTask']);
Route::delete('/people/{person}/tasks', [PersonTaskController::class, 'unassignTask']);
