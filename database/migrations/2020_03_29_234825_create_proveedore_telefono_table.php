<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProveedoreTelefonoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proveedore_telefono', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('proveedore_id')->unsigned();
            $table->foreign('proveedore_id')->references('id')->on('proveedores');

            $table->bigInteger('telefono_id')->unsigned();
            $table->foreign('telefono_id')->references('id')->on('telefonos');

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
        Schema::dropIfExists('proveedore_telefono');
    }
}
