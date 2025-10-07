<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id_roles';
    public $timestamps = false;

    protected $fillable = ['nom_rol'];

    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'rol', 'id_roles');
    }
}
