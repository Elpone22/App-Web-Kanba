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
        // Crear la tabla tablero 
        Schema::create('tablero', function (Blueprint $table) {
            $table->id('id_tablero');
            $table->string('nombre_tablero');
            $table->string('descripcion_tablero');
            $table->string('imagen_tablero');
            $table->string('color_tablero');
            $table->string('estado_tablero');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tablero');
    }
};
