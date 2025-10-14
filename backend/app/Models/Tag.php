<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'color',
    ];

    // 🔗 Cada tag pertence a um usuário
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔗 Uma tag pode estar em várias tarefas (N:N)
    public function tasks()
    {
        return $this->belongsToMany(Task::class);
    }
}
