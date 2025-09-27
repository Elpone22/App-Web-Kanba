<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tablero extends Model
{
    use HasFactory;

    // Tabla y llave primaria personalizadas
    protected $table = 'tablero';
    protected $primaryKey = 'id_tablero';

    // Si no usas incrementing o tipo distinto BigInt, ajustar estas dos:
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nombre_tablero',
        'descripcion_tablero',
        'imagen_tablero',
        'color_tablero',
        'estado_tablero',
    ];

    /**
     * Usar la llave primaria personalizada para route model binding
     */
    public function getRouteKeyName(): string
    {
        return $this->getKeyName(); // 'id_tablero'
    }

    /**
     * Relación: un tablero tiene muchas tareas
     */
    public function tareas(): HasMany
    {
        return $this->hasMany(Tarea::class, 'id_tablero', 'id_tablero');
    }
}
