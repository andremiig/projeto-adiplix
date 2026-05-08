<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskHistory extends Model
{
    protected $table = 'task_histories';
    protected $fillable = [
        'person_id',
        'task_id',
        'action',
        'happened_at'
    ];
    public $timestamps =false;
    /**
     * Retorna a pessoa associada a este registro de histórico
     */
    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    /**
     * Retorna a tarefa associada a este registro de histórico
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
}
