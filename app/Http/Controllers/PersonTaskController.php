<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignTaskRequest;
use App\Models\Person;
use App\Models\Task;
use App\Models\TaskHistory;
use Illuminate\Http\Request;

class PersonTaskController extends Controller
{
    /**
     * Vincula várias tarefas a uma pessoa
     */
    public function assignTask(AssignTaskRequest $request, Person $person)
    {
        $data = $request->validated();
        $taskIds = $data['task_ids'];
    
    $person->tasks()->syncWithoutDetaching($taskIds);

        // Cria um registro no histórico para CADA tarefa vinculada
        foreach ($taskIds as $taskId) {
            TaskHistory::create([
                'person_id'   => $person->id,
                'task_id'     => $taskId,
                'action'      => 'assigned',
                'happened_at' => now()
            ]);
        }

        return $person->load('tasks');
    }

    /**
     * Remove o vínculo de várias tarefas de uma pessoa
     */
    public function unassignTask(Request $request, Person $person)
    {
        $request->validate([
            'task_ids' => 'required|array',
            'task_ids.*' => 'exists:tasks,id'
        ]);

        $taskIds = $request->task_ids;

        // Remove os vínculos da tabela pivô
        $person->tasks()->detach($taskIds);

        // Cria um registro no histórico para CADA tarefa desvinculada
        foreach ($taskIds as $taskId) {
            TaskHistory::create([
                'person_id'   => $person->id,
                'task_id'     => $taskId,
                'action'      => 'unassigned',
                'happened_at' => now()
            ]);
        }

        return $person->load('tasks');
    }
}