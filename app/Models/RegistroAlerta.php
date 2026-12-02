<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model; 

class RegistroAlerta extends Model
{
    protected $connection = 'mongodb_admin';  
    protected $collection = 'registo_alertas'; 

    protected $fillable = ['zona', 'fecha', 'hora']; 

    public $timestamps = false; 
}
