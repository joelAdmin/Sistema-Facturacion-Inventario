<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDatoCorreoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dato_correo', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('dato_id')->unsigned();
            $table->foreign('dato_id')->references('id')->on('datos');

            $table->bigInteger('correo_id')->unsigned();
            $table->foreign('correo_id')->references('id')->on('correos');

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
        Schema::dropIfExists('dato_correo');
    }
}
