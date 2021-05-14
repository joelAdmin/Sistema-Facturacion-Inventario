<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableDatos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('datos', function (Blueprint $table) {
            $table->bigIncrements('id');
            
            $table->bigInteger('app_id')->unsigned();
            $table->foreign('app_id')->references('id')->on('apps');

            $table->bigInteger('archivo_id')->nullable()->unsigned();
            $table->foreign('archivo_id')->references('id')->on('archivos');
            
            $table->string('nombre', 100);
            $table->string('apellido', 100)->nullable();
            $table->date('fechanacimiento')->nullable();
            $table->bigInteger('documento_id')->unsigned();
            $table->foreign('documento_id')->references('id')->on('documentos');
            $table->string('documento', 50)->nullable();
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
        Schema::dropIfExists('datos');
    }
}
