<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Crear la tabla tareas
        Schema::create('tareas', function (Blueprint $table) {
            $table->id('id_tarea');
            // a) Nombre de la tarea
            $table->string('nombre_tarea');

            // b) Descripción de la tarea
            $table->text('descripcion_tarea');

            // c) Fecha de asignación de la tarea
            $table->date('fecha_asignacion');

            // d) Fecha límite para la finalización de la tarea
            $table->date('fecha_limite');

            // e) Persona que asignó la tarea (texto)
            $table->string('asignado_por');

            // f) Persona que debe realizar la tarea (texto)
            $table->string('asignado_a');

            // g) Porcentaje de avance de la tarea (0-100)
            $table->unsignedTinyInteger('porcentaje_avance')->default(0);

            // h) Nivel de prioridad (bajo, medio, alto, extremo)
            $table->enum('prioridad', ['bajo', 'medio', 'alto', 'extremo'])->default('medio');

            // Relación con tablero
            $table->unsignedBigInteger('id_tablero');
            $table->foreign('id_tablero')
                  ->references('id_tablero')
                  ->on('tablero')
                  ->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tareas');
    }
};
