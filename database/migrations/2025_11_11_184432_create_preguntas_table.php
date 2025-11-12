<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('preguntas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('encuesta_id')->constrained()->onDelete('cascade');
            $table->text('texto');
            $table->enum('tipo', ['opcion_unica', 'opcion_multiple', 'texto_libre', 'escala']);
            $table->boolean('obligatoria')->default(false);
            $table->integer('orden')->default(0);
            $table->timestamps();

            // Índices para mejorar rendimiento
            $table->index(['encuesta_id', 'orden']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('preguntas');
    }
};
