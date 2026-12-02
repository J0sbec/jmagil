<?php

namespace App\Http\Controllers;

use App\Models\RegistroAlerta;
use App\Http\Requests\StoreRegistroAlertaRequest;
use App\Http\Requests\UpdateRegistroAlertaRequest;
use Carbon\Carbon;

class RegistroAlertaController extends Controller
{
    /**
     * Mostrar todas las alertas.
     */
    public function index()
    {
        $registros = RegistroAlerta::all();

        return view('alarma.registros', ['registros' => $registros]);
    }

    public function destroy($id)
    {
        // Obtener el rol desde la cookie
        $role = request()->cookie('user_rol') ?? null;

        // Verificar si el usuario es administrador
        if ($role !== 'administrador') {
            return redirect()->back()->with('error', 'No tienes permiso para eliminar registros.');
        }

        // Buscar el registro
        $registro = RegistroAlerta::find($id);

        // Verificar si el registro existe antes de eliminarlo
        if ($registro) {
            $registro->delete();
            return redirect()->back()->with('success', 'Registro eliminado correctamente.');
        }

        return redirect()->back()->with('error', 'No se encontró el registro.');
    }
}
