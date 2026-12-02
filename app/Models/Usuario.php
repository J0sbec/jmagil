<?php

namespace App\Models;

use MongoDB\Laravel\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $connection = 'mongodb_admin';
    protected $collection = 'usuarios';

    protected $fillable = [
        'nombre', 'correo', 'password', 'rol'
    ];

    protected $hidden = [
        'password',
    ];
}
