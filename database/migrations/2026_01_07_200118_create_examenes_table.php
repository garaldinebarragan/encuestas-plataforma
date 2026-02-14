<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('examenes', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('instrucciones')->nullable();
            $table->string('tipo')->default('conocimientos'); // conocimientos, psicometrico, etc.
            $table->string('estado')->default('borrador'); // borrador, activo, finalizado
            $table->integer('puntaje_minimo')->default(70); // porcentaje mínimo para aprobar
            $table->integer('duracion_minutos')->nullable(); // tiempo límite en minutos
            $table->integer('intentos_permitidos')->default(1);
            $table->boolean('anonima')->default(false);
            $table->timestamp('fecha_inicio')->nullable();
            $table->timestamp('fecha_fin')->nullable();
            $table->boolean('aleatorizar_preguntas')->default(false);
            $table->foreignId('usuario_creador_id')->constrained('usuarios')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('examenes');
    }
};
