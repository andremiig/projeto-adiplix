<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Task::with('people')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'status' => 'boolean',
        ]);

         $task = Task::create($validate);

        return $task;
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        $task->load('people');
        return $task;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $validate = $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'status' => 'boolean',

        ]);
        $task->update($validate);

        return $task;
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return $task;
    }
}
