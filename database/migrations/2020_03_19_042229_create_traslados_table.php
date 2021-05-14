<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrasladosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('traslados', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('app_id')->unsigned();
            $table->foreign('app_id')->references('id')->on('apps');
            
            /*$table->bigInteger('producto_id')->unsigned();
            $table->foreign('producto_id')->references('id')->on('productos');*/

            $table->bigInteger('origen_id')->unsigned();
            $table->foreign('origen_id')->references('id')->on('bodegas');

            $table->bigInteger('destino_id')->unsigned();
            $table->foreign('destino_id')->references('id')->on('bodegas');
            
            $table->bigInteger('user_id')->unsigned();
            $table->foreign('user_id')->references('id')->on('users');

            $table->bigInteger('cantidad');
            $table->longText('descripcion')->nullable();
            $table->boolean('status');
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
        Schema::dropIfExists('traslados');
    }
}
