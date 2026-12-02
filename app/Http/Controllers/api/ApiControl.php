<?php
namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApiControl extends Controller
{
    public function show($accion)
    {
        return view('alarma.apiControl', compact('accion'));
    }
}
