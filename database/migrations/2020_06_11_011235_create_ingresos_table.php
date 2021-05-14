<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIngresosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ingresos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('app_id')->unsigned();
            $table->foreign('app_id')->references('id')->on('apps');

            $table->bigInteger('tipoingreso_id')->unsigned();
            $table->foreign('tipoingreso_id')->references('id')->on('tipoingresos');

            $table->bigInteger('dato_id')->nullable()->unsigned();
            $table->foreign('dato_id')->references('id')->on('datos');

            $table->decimal('monto', 20, 2);
            $table->string('nombre', 100);
            $table->longText('descripcion')->nullable();
            $table->boolean('status')->default(1);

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
        Schema::dropIfExists('ingresos');
    }
}
