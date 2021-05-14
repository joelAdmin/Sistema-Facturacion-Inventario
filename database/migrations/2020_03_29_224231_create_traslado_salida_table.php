<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrasladoSalidaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('traslado_salida', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('traslado_id')->unsigned();
            $table->foreign('traslado_id')->references('id')->on('traslados');

            $table->bigInteger('salida_id')->unsigned();
            $table->foreign('salida_id')->references('id')->on('salidas');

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
        Schema::dropIfExists('traslado_salida');
    }
}
