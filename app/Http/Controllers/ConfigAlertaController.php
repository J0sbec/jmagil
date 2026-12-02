<?php

namespace App\Http\Controllers;

use App\Models\ConfigAlerta;
use App\Http\Requests\StoreConfigAlertaRequest;
use App\Http\Requests\UpdateConfigAlertaRequest;

class ConfigAlertaController extends Controller
{
    //mostrar todas las configuraciones
    public function index()
    {
        $configuracion = ConfigAlerta::all();
        return view('alarma.configuracion', ['configuracion' => $configuracion]);
    }

    //crear configuraciones
    public function create()
    {
        return view('alarma.configuracionAlarma.crear');
    }

    //guardar configuraciones
    public function store(StoreConfigAlertaRequest $request)
    {
        ConfigAlerta::create([
            'zona' => $request->zona,
            'hora_activacion_inicio' => $request->hora_activacion_inicio,
            'hora_activacion_fin' => $request->hora_activacion_fin,
        ]);

        return to_route('configuracion');
    }

   
     // muestra el formulario para actualizar.
     
    public function edit(ConfigAlerta $configAlerta)
    {
        return view('alarma.configuracionAlarma.editar', compact('configAlerta'));
    }

    
     // Actualizar la configuracion
     
    public function update(UpdateConfigAlertaRequest $request, ConfigAlerta $configAlerta)
    {
        // Actualizamos los campos del modelo
        $configAlerta->zona = $request->zona;
        $configAlerta->hora_activacion_inicio = $request->hora_activacion_inicio;
        $configAlerta->hora_activacion_fin = $request->hora_activacion_fin;

        // Guardamos los cambios en la base de datos
        $configAlerta->save();

        // Redirigir con mensaje de éxito
        return redirect()->route('configuracion')->with('success', 'Configuración actualizada.');
    }


    //eliminar la configuracion
    public function destroy($id)
    {
        // Buscar el documento por su ID
        $configAlerta = ConfigAlerta::find($id);

        // Verificar si el documento existe
        if ($configAlerta) {
            $configAlerta->delete(); // Eliminar el documento de MongoDB
            return redirect()->route('configuracion')->with('success', 'Configuración eliminada.');
        }

        // Si no se encuentra el documento
        return redirect()->route('configuracion')->with('error', 'Configuración no encontrada.');
    }
}
