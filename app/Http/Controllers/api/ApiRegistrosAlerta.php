<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\RegistroAlerta;
use Illuminate\Http\Request;

class ApiRegistrosAlerta extends Controller
{
    public function index()
    {
        $registros = RegistroAlerta::all();
        $data = [
            'registros' => $registros,
            'status' => 200

        ];
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $registros = RegistroAlerta::create([
            'zona' => $request->zona,
            'fecha' => $request->fecha,
            'hora' => $request->hora,
        ]);

        $data = [
            'resgitro' => $registros,
            'status' => 201,
        ];

        return response()->json($data, 201);
    }

    public function destroy($id)
    {
        $registros = RegistroAlerta::find($id);
        if (!$registros) {
            $data = [
                'message' => 're$registro no encontrado',
                'status' => 404
            ];
            return response()->json($data, 404);
        }

        $registros->delete();
        $data = [
            'message' => 'registro eliminado',
            'status' => 200
        ];
        return response()->json($data, 200);
    }
}
