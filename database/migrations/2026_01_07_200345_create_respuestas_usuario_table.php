<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRespuestasUsuarioTable extends Migration
{
    public function up()
    {
        Schema::create('respuestas_usuario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resultado_id')->constrained('resultados_examen')->onDelete('cascade');
            $table->foreignId('pregunta_id')->constrained('preguntas_examen')->onDelete('cascade');
            $table->foreignId('opcion_id')->nullable()->constrained('opciones_pregunta');
            $table->text('respuesta_texto')->nullable();
            $table->json('respuesta_json')->nullable();
            $table->integer('puntaje_obtenido')->default(0);
            $table->boolean('correcta')->default(false);
            $table->integer('tiempo_respuesta')->default(0)->comment('Tiempo en segundos para responder');
            $table->timestamps();

            $table->index(['resultado_id', 'pregunta_id']);
            $table->index(['resultado_id', 'correcta']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('respuestas_usuario');
    }
}
