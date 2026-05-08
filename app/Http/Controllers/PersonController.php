<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Requests\PersonRequest;

class PersonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
public function index(Request $request)
{
    $people = Person::with('tasks')->get();
    $tasks = Task::with('people')->get();
    if ($request->wantsJson()) {
        return response()->json($people);
    }

    return view('dashboard', compact('people', 'tasks'));
} 
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(PersonRequest $request)
    {
        $person = Person::create($request->validated());
        if ($request->has('tasks')) {
        $person->tasks()->attach($request->input('tasks'));
    }
    if ($request->wantsJson()) {
        return response()->json($person->load('tasks'), 200);
    }

        return redirect()->route('dashboard')->with('success', 'Pessoa criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Person $person)
    {
        $person->load('tasks');
        return $person;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PersonRequest $request, Person $person)
    {
        $person->update($request->validated());
if ($request->has('tasks')) {
        $person->tasks()->sync($request->input('tasks'));
    } else {
        $person->tasks()->sync([]);

    }
    if ($request->wantsJson()) {
            return response()->json($person->load('tasks'), 201);
        }
        return redirect()->route('dashboard')->with('success', 'Pessoa atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Person $person)
    {
        $person->delete();
        if ($request->wantsJson()) {
        return response()->json(['message' => 'Excluído com sucesso']);
    }

return redirect()->route('dashboard')->with('success', 'Pessoa excluída com sucesso!');    }
}
