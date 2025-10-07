<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'usuario',
        'password',
        'nombres',
        'rol',
    ];

    protected $hidden = [
        'password',
    ];

    // 👇 Esto le dice a Laravel que en lugar de 'email' use 'usuario'
    public function getAuthIdentifierName()
    {
        return 'usuario';
    }
}
