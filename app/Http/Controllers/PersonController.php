<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Person::with('tasks')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required | email | unique:people,email', // | email | unique:people,email', validar no controller sem deixar ir para DB que o email é unico
        ]);

        $person = Person::create($request->all());

        return $person;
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
    public function update(Request $request, Person $person)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:people,email,' . $person->id, //É para comprovar que "“email deve ser único na tabela, EXCETO para essa pessoa”
        ]);
        $person->update($request->all());

        return $person;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Person $person)
    {
        $person->delete();

        return $person;
    }
}
