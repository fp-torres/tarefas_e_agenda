<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'agenda_id',
        'user_id',
        'title',
        'description',
        'due_date',
        'completed',
        'priority',
    ];

    protected $casts = [
        'completed' => 'boolean',
        'due_date' => 'datetime',
    ];

    // 🔗 Cada tarefa pertence a um usuário
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔗 Cada tarefa pertence a uma agenda
    public function agenda()
    {
        return $this->belongsTo(Agenda::class);
    }

    // 🔗 Uma tarefa tem muitos lembretes
    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }

    // 🔗 Uma tarefa pode ter várias tags (N:N)
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
