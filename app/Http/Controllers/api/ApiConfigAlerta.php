<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\ConfigAlerta;
use Illuminate\Http\Request;
use App\Services\MqttService;

class ApiConfigAlerta extends Controller
{
    public function index()
    {
        $configuraciones = ConfigAlerta::all();
        $data=[
            'configuraciones' => $configuraciones,
            'status'=>200

        ];
        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $configuracion = ConfigAlerta::find($id);
        if (!$configuracion) {
            $data = [
                'message' => 'configuracion no encontrada',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $configuracion->zona = $request->zona;
        $configuracion->hora_activacion_inicio = $request->hora_activacion_inicio;
        $configuracion->hora_activacion_fin = $request->hora_activacion_fin;
        $configuracion->save();

        $data = [
            'message' => 'Configuracion actualizada',
            'configuracion' => $configuracion,
            'status' => 200
        ];
        return response()->json($data, 200);
    }


}
