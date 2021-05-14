<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDatoDireccionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dato_direccion', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('dato_id')->unsigned();
            $table->foreign('dato_id')->references('id')->on('datos');
            
            $table->bigInteger('direccion_id')->unsigned();
            $table->foreign('direccion_id')->references('id')->on('direccions');

            $table->longText('descripcion')->nullable();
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
        Schema::dropIfExists('dato_direccion');
    }
}
