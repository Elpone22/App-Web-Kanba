<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tarea extends Model
{
    use HasFactory;

    // Tabla y llave primaria personalizadas
    protected $table = 'tareas';
    protected $primaryKey = 'id_tarea';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nombre_tarea',
        'descripcion_tarea',
        'fecha_asignacion',
        'fecha_limite',
        'asignado_por',
        'asignado_a',
        'porcentaje_avance',
        'prioridad',
        'id_tablero',
    ];

    protected $casts = [
        'fecha_asignacion' => 'date',
        'fecha_limite' => 'date',
        'porcentaje_avance' => 'integer',
    ];

    /**
     * Usar la llave primaria personalizada para route model binding
     */
    public function getRouteKeyName(): string
    {
        return $this->getKeyName(); // 'id_tarea'
    }

    /**
     * Relación: una tarea pertenece a un tablero
     */
    public function tablero(): BelongsTo
    {
        return $this->belongsTo(Tablero::class, 'id_tablero', 'id_tablero');
    }
}
