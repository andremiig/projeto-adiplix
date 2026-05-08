<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Person;
use Illuminate\Http\Request;
use App\Http\Requests\TaskRequest;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $people = Person::with('tasks')->get();
        $tasks = Task::with('people')->get();
        if ($request->wantsJson()) {
            return response()->json($tasks);
        }

        // Retorna a view 'dashboard' passando as duas variáveis
        return view('dashboard', compact('people', 'tasks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TaskRequest $request)
    {
        $task = Task::create($request->validated());

        $personIds = $request->input('people', []);
        if (!empty($personIds)) {
            // 3. Faz o vínculo na tabela pivô
            $task->people()->attach($personIds);

            // 4. Registra no histórico para cada pessoa vinculada
            foreach ($personIds as $personId) {
                \App\Models\TaskHistory::create([
                    'person_id'   => $personId,
                    'task_id'     => $task->id,
                    'action'      => 'assigned',
                    'happened_at' => now()
                ]);
            }
        }
        if ($request->wantsJson()) {
            return response()->json($task->load('people'), 201);
        }


        return redirect()->route('dashboard')
            ->with('success', 'Tarefa criada com sucesso!');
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
    public function update(TaskRequest $request, Task $task)
    {
        $task->update($request->validated());
        if ($request->has('people')) {
            $task->people()->sync($request->input('people')); //dica do guilherme
        } else {
            // Opcional: remove todos se nada for enviado (dica do guilherme)
            $task->people()->sync([]);
        }
if ($request->wantsJson()) {
            return response()->json($task->load('people'));
        }
        // 3Carrega a relação atualizada para retornar no JSON
        return redirect()->route('dashboard')
            ->with('success', 'Tarefa atualizada com sucesso!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Task $task)
    {
        $task->delete();
        if ($request->wantsJson()) {
            return response()->json(['message' => 'Tarefa excluída com sucesso!']);
        }

        return redirect()->route('dashboard')->with('success', 'Tarefa excluída com sucesso!');
    }
}
