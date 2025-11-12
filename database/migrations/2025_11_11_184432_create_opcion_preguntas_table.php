<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('opcion_preguntas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pregunta_id')->constrained()->onDelete('cascade');
            $table->string('texto');
            $table->string('valor')->nullable();
            $table->integer('orden')->default(0);
            $table->timestamps();

            // Índices para mejorar rendimiento
            $table->index(['pregunta_id', 'orden']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('opcion_preguntas');
    }
};
