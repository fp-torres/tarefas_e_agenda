<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'remind_at',
        'notified',
    ];

    protected $casts = [
        'remind_at' => 'datetime',
        'notified' => 'boolean',
    ];

    // 🔗 Cada lembrete pertence a uma tarefa
    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
