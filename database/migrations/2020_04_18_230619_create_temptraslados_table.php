<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTemptrasladosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temptraslados', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('app_id')->unsigned();
            $table->foreign('app_id')->references('id')->on('apps');
            
            $table->bigInteger('producto_id')->unsigned();
            $table->foreign('producto_id')->references('id')->on('productos');

            $table->bigInteger('origen_id')->unsigned();
            $table->foreign('origen_id')->references('id')->on('bodegas');

            $table->bigInteger('destino_id')->unsigned();
            $table->foreign('destino_id')->references('id')->on('bodegas');

            //$table->bigInteger('cantminima')->nullable();
            //$table->bigInteger('cantmax')->nullable();
            $table->string('codigo', 250);
            $table->bigInteger('cantidad');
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
        Schema::dropIfExists('temptraslados');
    }
}
