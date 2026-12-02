<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ControlAlarma extends Controller
{
    public function index()
    {
        return view('alarma.control');
    }
}
