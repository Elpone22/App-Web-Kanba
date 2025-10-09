<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Columna extends Model
{
    use HasFactory;

    protected $table = 'columnas';
    protected $primaryKey = 'id_columna';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nombre_columna',
        'posicion',
        'id_tablero',
    ];

    protected $casts = [
        'posicion' => 'integer',
    ];

    /**
     * Usar la llave primaria personalizada para route model binding
     */
    public function getRouteKeyName(): string
    {
        return $this->getKeyName(); // 'id_columna'
    }

    /**
     * Relación: una columna pertenece a un tablero
     */
    public function tablero(): BelongsTo
    {
        return $this->belongsTo(Tablero::class, 'id_tablero', 'id_tablero');
    }

    /**
     * Relación: una columna tiene muchas tareas
     */
    public function tareas(): HasMany
    {
        return $this->hasMany(Tarea::class, 'id_columna', 'id_columna');
    }
}
