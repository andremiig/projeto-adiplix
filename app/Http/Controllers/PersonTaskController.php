<?php

namespace App\Http\Controllers;
use App\Models\Person;

use Illuminate\Http\Request;

//Controller para a tabela pivô

class PersonTaskController extends Controller
{
public function assignTask(Request $request, Person $person) {
    $person->tasks()->attach($request->task_id);
    return $person->load('tasks');
}

public function unassignTask(Request $request, Person $person) {
    $person->tasks()->detach($request->task_id);
    return $person->load('tasks');
}

}
