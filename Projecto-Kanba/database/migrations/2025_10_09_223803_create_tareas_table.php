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
        Schema::create('tareas', function (Blueprint $table) {
            $table->id('id_tarea');
            $table->string('nombre_tarea');
            $table->text('descripcion_tarea')->nullable();
            $table->date('fecha_asignacion');
            $table->date('fecha_limite');
            $table->string('asignado_por');
            $table->string('asignado_a');
            $table->integer('porcentaje_avance')->default(0);
            $table->enum('prioridad', ['bajo', 'medio', 'alto', 'extremo']);
            $table->unsignedBigInteger('id_columna');
            
            $table->foreign('id_columna')->references('id_columna')->on('columnas')->onDelete('cascade');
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
