<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Columna;
use Illuminate\Validation\Rule;

class ColumnaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Columna::query()->with('tareas');

        // Filtrar por tablero si se proporciona
        if ($request->has('id_tablero')) {
            $query->where('id_tablero', $request->id_tablero);
        }

        $columnas = $query->orderBy('posicion')->get();

        if ($columnas->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'No hay columnas aún',
                'data' => [],
            ], 200);
        }

        return response()->json([
            'success' => true,
            'message' => 'Listado de columnas obtenido correctamente',
            'data' => $columnas,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre_columna' => ['required', 'string', 'max:255'],
            'posicion' => ['nullable', 'integer'],
            'id_tablero' => ['required', 'integer', 'exists:tablero,id_tablero'],
        ]);

        // Si no se proporciona posición, asignar la siguiente disponible
        if (!isset($data['posicion'])) {
            $maxPosicion = Columna::where('id_tablero', $data['id_tablero'])->max('posicion');
            $data['posicion'] = $maxPosicion !== null ? $maxPosicion + 1 : 0;
        }

        $columna = Columna::create($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Columna creada correctamente',
            'data' => $columna,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Columna $columna)
    {
        $columna->load('tareas');
        
        return response()->json([
            'success' => true,
            'message' => 'Columna obtenida correctamente',
            'data' => $columna,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Columna $columna)
    {
        $data = $request->validate([
            'nombre_columna' => ['sometimes', 'required', 'string', 'max:255'],
            'posicion' => ['sometimes', 'nullable', 'integer'],
            'id_tablero' => ['sometimes', 'required', 'integer', 'exists:tablero,id_tablero'],
        ]);

        $columna->update($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Columna actualizada correctamente',
            'data' => $columna,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Columna $columna)
    {
        $columna->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Columna eliminada correctamente',
            'data' => null,
        ], 200);
    }
}
