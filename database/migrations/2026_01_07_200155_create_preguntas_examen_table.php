<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePreguntasExamenTable extends Migration
{
    public function up()
    {
        Schema::create('preguntas_examen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examen_id')->constrained('examenes')->onDelete('cascade');
            $table->text('texto');
            $table->enum('tipo', [
                'opcion_unica',
                'opcion_multiple',
                'verdadero_falso',
                'texto_corto',
                'texto_largo',
                'emparejamiento'
            ])->default('opcion_unica');
            $table->integer('puntaje')->default(1);
            $table->text('explicacion')->nullable();
            $table->string('categoria')->nullable();
            $table->integer('orden')->default(0);
            $table->string('imagen_url')->nullable();
            $table->json('configuracion')->nullable();
            $table->timestamps();

            $table->index(['examen_id', 'tipo']);
            $table->index(['examen_id', 'categoria']);
            $table->index('orden');
        });
    }

    public function down()
    {
        Schema::dropIfExists('preguntas_examen');
    }
}
