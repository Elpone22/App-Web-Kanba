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
        $query = Columna::query()
            ->with('tareas')
            ->orderBy('posicion', 'asc');
    
        if ($request->has('id_tablero')) {
            $query->where('id_tablero', $request->id_tablero);
        }
    
        $columnas = $query->get();
    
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
            'data' => $columnas->map(function($columna) {
                return [
                    'id_columna' => $columna->id_columna,
                    'nombre_columna' => $columna->nombre_columna,
                    'posicion' => $columna->posicion,
                    'id_tablero' => $columna->id_tablero,
                    'tareas' => $columna->tareas->map(function($tarea) {
                        return [
                            'id_tarea' => $tarea->id_tarea,
                            'nombre_tarea' => $tarea->nombre_tarea,
                            'descripcion_tarea' => $tarea->descripcion_tarea,
                            'fecha_asignacion' => $tarea->fecha_asignacion,
                            'fecha_limite' => $tarea->fecha_limite,
                            'asignado_por' => $tarea->asignado_por,
                            'asignado_a' => $tarea->asignado_a,
                            'porcentaje_avance' => $tarea->porcentaje_avance,
                            'prioridad' => $tarea->prioridad,
                            'id_columna' => $tarea->id_columna
                        ];
                    })
                ];
            })
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre_columna' => ['string', 'max:255'],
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
            'nombre_columna' => ['string', 'max:255'],
            'posicion' => ['nullable', 'integer'],
            'id_tablero' => ['required', 'integer', 'exists:tablero,id_tablero'],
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
