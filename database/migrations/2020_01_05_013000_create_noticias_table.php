<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNoticiasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('noticias', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('categoria_id')->unsigned();
            $table->foreign('categoria_id')->references('id')->on('categorias');
            $table->bigInteger('ambito_id')->unsigned();
            $table->foreign('ambito_id')->references('id')->on('ambitos');

            $table->string('autor');
            $table->string('fuente')->nullable();
            $table->string('url')->nullable();
            $table->boolean('interes');
            $table->boolean('activo');
            
            $table->string('antetitulo')->nullable();
            $table->string('titular');
            $table->string('subtitulo')->nullable();
            $table->longText('entradilla');
            $table->longText('cuerpo');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('noticias');
    }
}
