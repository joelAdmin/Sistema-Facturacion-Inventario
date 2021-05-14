<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDatoTelefonoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dato_telefono', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('dato_id')->unsigned();
            $table->foreign('dato_id')->references('id')->on('datos');

            $table->bigInteger('telefono_id')->unsigned();
            $table->foreign('telefono_id')->references('id')->on('telefonos');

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
        Schema::dropIfExists('dato_telefono');
    }
}
