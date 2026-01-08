<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExamenesTable extends Migration
{
    public function up()
    {
        Schema::create('examenes', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->enum('tipo_examen', [
                'evaluacion_conocimientos',
                'certificacion',
                'practico',
                'teorico',
                'habilidades'
            ])->default('evaluacion_conocimientos');
            $table->enum('dificultad', ['basico', 'intermedio', 'avanzado'])->default('intermedio');
            $table->enum('estado', ['activo', 'inactivo', 'borrador', 'finalizado'])->default('borrador');
            $table->integer('puntaje_minimo')->default(70);
            $table->integer('puntaje_total')->default(0);
            $table->integer('duracion_minutos')->default(60);
            $table->integer('intentos_permitidos')->default(1);
            $table->dateTime('fecha_inicio')->nullable();
            $table->dateTime('fecha_fin')->nullable();
            $table->boolean('mostrar_resultados')->default(true);
            $table->boolean('aleatorizar_preguntas')->default(false);
            $table->boolean('mostrar_respuestas_correctas')->default(true);
            $table->integer('tiempo_entre_intentos')->default(0)->comment('Minutos entre intentos');
            $table->text('instrucciones')->nullable();
            $table->json('configuracion')->nullable();
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['estado', 'fecha_inicio', 'fecha_fin']);
            $table->index(['tipo_examen', 'dificultad']);
            $table->index('usuario_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('examenes');
    }
}
