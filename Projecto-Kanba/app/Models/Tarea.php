<?php

namespace App\Models;

use App\Models\Columna;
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
        'id_columna',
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
     * Relación: una tarea pertenece a una columna
     */
    public function columna(): BelongsTo
    {
        return $this->belongsTo(Columna::class, 'id_columna', 'id_columna');
    }
}
