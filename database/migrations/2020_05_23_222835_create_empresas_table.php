<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmpresasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('empresas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('app_id')->unsigned();
            $table->foreign('app_id')->references('id')->on('apps');

            $table->bigInteger('user_id')->unsigned();
            $table->foreign('user_id')->references('id')->on('users');

            $table->bigInteger('responsabilidad_id')->unsigned();
            $table->foreign('responsabilidad_id')->references('id')->on('responsabilidads');

            $table->bigInteger('persona_id')->unsigned();
            $table->foreign('persona_id')->references('id')->on('personas');

            $table->bigInteger('moneda_id')->unsigned();
            $table->foreign('moneda_id')->references('id')->on('monedas');

            $table->bigInteger('archivo_id')->nullable()->unsigned();
            $table->foreign('archivo_id')->references('id')->on('archivos');

            $table->string('nombre', 100);

            $table->bigInteger('documento_id')->unsigned();
            $table->foreign('documento_id')->references('id')->on('documentos');

            $table->string('documento', 50)->nullable();
            $table->string('web', 100)->nullable();
            $table->string('decimales', 10)->nullable();
            $table->string('separador', 10)->nullable();

            /*$table->bigInteger('telefono_id')->nullable()->unsigned();
            $table->foreign('telefono_id')->references('id')->on('telefonos');

            $table->bigInteger('correo_id')->nullable()->unsigned();
            $table->foreign('correo_id')->references('id')->on('correos');

            $table->bigInteger('correo_id')->nullable()->unsigned();
            $table->foreign('correo_id')->references('id')->on('correos');*/
            
            $table->longText('descripcion')->nullable();
            $table->longText('piefactura')->nullable();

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
        Schema::dropIfExists('empresas');
    }
}
