<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultadosExamenTable extends Migration
{
    public function up()
    {
        Schema::create('resultados_examen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examen_id')->constrained('examenes')->onDelete('cascade');
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->integer('puntaje_obtenido')->default(0);
            $table->decimal('porcentaje', 5, 2)->default(0);
            $table->boolean('aprobado')->default(false);
            $table->integer('tiempo_utilizado')->default(0)->comment('En segundos');
            $table->integer('intento_numero')->default(1);
            // Agregar fecha_inicio (nullable o con now() por defecto, pero mejor nullable)
            $table->dateTime('fecha_inicio')->nullable();
            // fecha_fin puede ser nullable también
            $table->dateTime('fecha_fin')->nullable();
            $table->json('respuestas')->nullable()->comment('Respuestas del usuario');
            $table->json('detalles_calificacion')->nullable()->comment('Detalle pregunta por pregunta');
            $table->enum('estado', ['en_progreso', 'completado', 'abandonado', 'expirado'])->default('en_progreso');
            $table->timestamps();

            $table->index(['examen_id', 'usuario_id']);
            $table->index(['usuario_id', 'aprobado']);
            $table->index(['examen_id', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('resultados_examen');
    }
}
