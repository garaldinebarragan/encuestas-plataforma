<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpcionesPreguntaTable extends Migration
{
    public function up()
    {
        Schema::create('opciones_pregunta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pregunta_id')->constrained('preguntas_examen')->onDelete('cascade');
            $table->text('texto');
            $table->boolean('correcta')->default(false);
            $table->integer('orden')->default(0);
            $table->string('imagen_url')->nullable();
            $table->foreignId('emparejamiento_id')->nullable()->constrained('opciones_pregunta');
            $table->text('explicacion')->nullable();
            $table->timestamps();

            $table->index(['pregunta_id', 'correcta']);
            $table->index('orden');
        });
    }

    public function down()
    {
        Schema::dropIfExists('opciones_pregunta');
    }
}
