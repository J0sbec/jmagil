<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model; 

class ConfigAlerta extends Model
{

    
    protected $connection = 'mongodb_admin'; 
    protected $collection = 'config_alertas'; 

    protected $fillable = ['zona', 'estado', 'zona','hora_activacion_inicio','hora_activacion_fin'];

}
