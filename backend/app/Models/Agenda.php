<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'color',
    ];

    // 🔗 Cada agenda pertence a um usuário
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔗 Cada agenda tem várias tarefas
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
