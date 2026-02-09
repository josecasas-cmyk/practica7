<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EventoController extends Controller
{
    public function index()
    {
        // Recuperar todos los recursos
        $eventos = Evento::all();
        // Retornar los recursos recuperados
        $respuesta = [
            'eventos' => $eventos,
            'status' => 200,
        ];
        return response()->json($respuesta); 
    }

public function store(Request $request) 
{
    $validator = Validator::make($request->all(), [ 
        'titulo' => 'required',
        'descripcion' => 'required', 
        'fecha_inicio' => 'required|date', 
        'fecha_fin' => 'required|date', 
        'ubicacion' => 'required',
    ]);

    if ($validator->fails()) {
            $respuesta = [
                'message' => 'Datos faltantes',
                'status' => 400, // Petición inválida
            ];
        return response()->json($respuesta, 400); 
    }

        $evento = Evento::create([
            'titulo' => $request->titulo, 
            'descripcion' => $request->descripcion, 
            'fecha_inicio' => $request->fecha_inicio, 
            'fecha_fin' => $request->fecha_fin, 
            'ubicacion' => $request->ubicacion,
        ]);

        if (!$evento) {
            $respuesta = [
                'message' => 'Error al crear el evento',
                'status' => 500, // Error interno del servidor
            ];

           return response()->json($respuesta, 500); 
        }

        $respuesta = [
            'evento' => $evento,
            'status' => 201,
        ];
        
        return response()->json($respuesta, 201); }

    public function show($id)
    {
        $evento = Evento::find($id); 
        if (!$evento) {
            $respuesta = [
                'message' => 'Evento no encontrado',
                'status' => 404, // No encontrado
            ];
        return response()->json($respuesta, 404); }
    
        $respuesta = [
            'evento' => $evento,
            'status' => 200, // OK
        ];
        
        return response()->json($respuesta); 
    }

    public function update(Request $request, $id) {
        $evento = Evento::find($id);

        if (!$evento) 
        {
            $respuesta = [
                'message' => 'Evento no encontrado',
                'status' => 404, // No encontrado
            ];
        
            return response()->json($respuesta, 404); 
        }

        $validator = Validator::make($request->all(), [ 
            'titulo' => 'required', 
            'descripcion' => 'required',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date',
            'ubicacion' => 'required',
        ]);

        if ($validator->fails()) 
        {
            $respuesta = [
                'message' => 'Datos faltantes',
                'status' => 400, // Petición inválida
            ];
            
            return response()->json($respuesta, 400); 
        }

        $evento->titulo = $request->titulo; $evento->descripcion = $request->descripcion; $evento->fecha_inicio = $request->fecha_inicio; $evento->fecha_fin = $request->fecha_fin; $evento->ubicacion = $request->ubicacion; $evento->save();
        
        $respuesta = [
            'evento' => $evento,
            'status' => 200, // OK
        ];
    
        return response()->json($respuesta); 
    }

    public function destroy($id)
    {
      $evento = Evento::find($id);

        if (!$evento) 
        {
            $respuesta = [
                'message' => 'Evento no encontrado',
                'status' => 404, // No encontrado
            ];
            
            return response()->json($respuesta, 404); 
        }
        
        $evento->delete();
        
        $respuesta = [
            'message' => 'Evento eliminado',
            'status' => 200, // OK
        ];
        
        return response()->json($respuesta); 
    }
}