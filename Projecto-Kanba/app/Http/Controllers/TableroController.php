<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tablero;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

class TableroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $tableros = Tablero::query()
                ->latest('id_tablero')
                ->get();

            if ($tableros->count() > 0) {
                // Convertir el nombre de la imagen en una URL completa
                $tableros->transform(function ($tablero) {
                    if ($tablero->imagen_tablero) {
                        $tablero->imagen_tablero = url('storage/' . $tablero->imagen_tablero);
                    }
                    return $tablero;
                });

                return response()->json([
                    'code' => 200,
                    'data' => $tableros
                ], 200);
            } else {
                return response()->json([
                    'code' => 200,
                    'data' => 'No hay tableros aun'
                ], 200);
            }
        } catch (\Throwable $th) {
            return response()->json([
                'code' => 500,
                'data' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Validación de los datos, incluyendo la imagen
            $validacion = Validator::make($request->all(), [
                'nombre_tablero' => 'required|string|max:255',
                'descripcion_tablero' => 'nullable|string',
                'color_tablero' => 'nullable|string|max:50',
                'estado_tablero' => 'nullable|string|max:50',
            ]);

            if ($validacion->fails()) {
                return response()->json([
                    'code' => 400,
                    'data' => $validacion->messages()
                ], 400);
            }
            
            Tablero::create($request->all());
            return response()->json([
                'code' => 200,
                'data' => 'Tablero insertado'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'code' => 500,
                'data' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Tablero $tablero)
    {
        try {
            // Convertir imagen a URL completa si existe
            if ($tablero->imagen_tablero) {
                $tablero->imagen_tablero = url('storage/' . $tablero->imagen_tablero);
            }

            return response()->json([
                'code' => 200,
                'data' => $tablero
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'code' => 500,
                'data' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tablero $tablero)
    {
        try {
            // Validar los datos
            $validacion = Validator::make($request->all(), [
                'nombre_tablero' => 'sometimes|required|string|max:255',
                'descripcion_tablero' => 'nullable|string',
                'color_tablero' => 'nullable|string|max:50',
                'estado_tablero' => 'nullable|string|max:50',
            ]);

            if ($validacion->fails()) {
                return response()->json([
                    'code' => 400,
                    'data' => $validacion->messages()
                ], 400);
            }
            
            $tablero->update($request->all());  
            return response()->json([
                'code' => 200,
                'data' => 'Tablero actualizado'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'code' => 500,
                'data' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tablero $tablero)
    {
        try {
            $tablero->delete();

            return response()->json([
                'code' => 200,
                'data' => 'Tablero eliminado'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'code' => 500,
                'data' => $th->getMessage()
            ], 500);
        }
    }
}
