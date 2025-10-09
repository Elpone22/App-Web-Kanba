<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarea;
use Illuminate\Validation\Rule;

class TareaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tareas = Tarea::query()
            ->latest('id_tarea')
            ->get();

        if ($tareas->isEmpty()) {
            return response()->json([
                'success' => true,
                'message' => 'No hay tareas aún',
                'data' => [],
            ], 200);
        }

        return response()->json([
            'success' => true,
            'message' => 'Listado de tareas obtenido correctamente',
            'data' => $tareas,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre_tarea' => ['required', 'string', 'max:255'],
            'descripcion_tarea' => ['nullable', 'string'],
            'fecha_asignacion' => ['required', 'date'],
            'fecha_limite' => ['required', 'date', 'after_or_equal:fecha_asignacion'],
            'asignado_por' => ['required', 'string', 'max:255'],
            'asignado_a' => ['required', 'string', 'max:255'],
            'porcentaje_avance' => ['nullable', 'integer', 'between:0,100'],
            'prioridad' => ['required', Rule::in(['bajo','medio','alto','extremo'])],
            'id_columna' => ['required', 'integer', 'exists:columnas,id_columna'],
        ]);

        $tarea = Tarea::create($data);
        return response()->json([
            'success' => true,
            'message' => 'Tarea creada correctamente',
            'data' => $tarea,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Tarea $tarea)
    {
        return response()->json([
            'success' => true,
            'message' => 'Tarea obtenida correctamente',
            'data' => $tarea,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tarea $tarea)
    {
        $data = $request->validate([
            'nombre_tarea' => ['sometimes', 'required', 'string', 'max:255'],
            'descripcion_tarea' => ['sometimes', 'nullable', 'string'],
            'fecha_asignacion' => ['sometimes', 'required', 'date'],
            'fecha_limite' => ['sometimes', 'required', 'date', 'after_or_equal:fecha_asignacion'],
            'asignado_por' => ['sometimes', 'required', 'string', 'max:255'],
            'asignado_a' => ['sometimes', 'required', 'string', 'max:255'],
            'porcentaje_avance' => ['sometimes', 'nullable', 'integer', 'between:0,100'],
            'prioridad' => ['sometimes', 'required', Rule::in(['bajo','medio','alto','extremo'])],
            'id_columna' => ['sometimes', 'required', 'integer', 'exists:columnas,id_columna'],
        ]);

        $tarea->update($data);
        return response()->json([
            'success' => true,
            'message' => 'Tarea actualizada correctamente',
            'data' => $tarea,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tarea $tarea)
    {
        $tarea->delete();
        return response()->json([
            'success' => true,
            'message' => 'Tarea eliminada correctamente',
            'data' => null,
        ], 200);
    }
}
