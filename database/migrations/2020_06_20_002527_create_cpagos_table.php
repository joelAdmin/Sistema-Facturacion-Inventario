<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCpagosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cpagos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('app_id')->unsigned();
            $table->foreign('app_id')->references('id')->on('apps');

            $table->bigInteger('compra_id')->unsigned();
            $table->foreign('compra_id')->references('id')->on('compras');
            
            $table->bigInteger('user_id')->unsigned();
            $table->foreign('user_id')->references('id')->on('users');

            $table->bigInteger('tipopago_id')->unsigned();
            $table->foreign('tipopago_id')->references('id')->on('tipopagos');

            $table->decimal('deuda', 20, 2)->default(0);
            $table->decimal('monto', 20, 2)->default(0);
           
            $table->longText('descripcion')->nullable();
            $table->longText('nota')->nullable();
            $table->boolean('status')->default(0);
            $table->date('fecha', 0);
            $table->dateTime('fechatime', 0);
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
        Schema::dropIfExists('cpagos');
    }
}
