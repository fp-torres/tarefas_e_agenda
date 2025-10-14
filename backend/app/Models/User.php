<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
   
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'timezone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // 🔗 Relacionamento: um usuário tem muitas agendas
    public function agendas()
    {
        return $this->hasMany(Agenda::class);
    }

    // 🔗 Relacionamento: um usuário tem muitas tarefas
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
    // Dentro da classe User
public function tags()
{
    return $this->hasMany(Tag::class);
}

}
