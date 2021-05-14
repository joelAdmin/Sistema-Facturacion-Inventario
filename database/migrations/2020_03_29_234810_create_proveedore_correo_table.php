<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProveedoreCorreoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proveedore_correo', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('proveedore_id')->unsigned();
            $table->foreign('proveedore_id')->references('id')->on('proveedores');

            $table->bigInteger('correo_id')->unsigned();
            $table->foreign('correo_id')->references('id')->on('correos');

            $table->longText('decripcion')->nullable();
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
        Schema::dropIfExists('proveedore_correo');
    }
}
