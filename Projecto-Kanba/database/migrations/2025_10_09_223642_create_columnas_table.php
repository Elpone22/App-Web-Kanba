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
        Schema::create('columnas', function (Blueprint $table) {
            $table->id('id_columna');
            $table->string('nombre_columna');
            $table->integer('posicion')->default(0);
            $table->unsignedBigInteger('id_tablero');
            
            $table->foreign('id_tablero')->references('id_tablero')->on('tablero')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('columnas');
    }
};
