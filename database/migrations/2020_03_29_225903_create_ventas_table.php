<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVentasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('app_id')->unsigned();
            $table->foreign('app_id')->references('id')->on('apps');

            $table->bigInteger('user_id')->unsigned();
            $table->foreign('user_id')->references('id')->on('users');
            
            $table->bigInteger('cliente_id')->unsigned();
            $table->foreign('cliente_id')->references('id')->on('clientes');

            $table->bigInteger('tipoventa_id')->unsigned();
            $table->foreign('tipoventa_id')->references('id')->on('tipoventas');

            $table->bigInteger('tipoplazo_id')->unsigned();
            $table->foreign('tipoplazo_id')->references('id')->on('tipoplazos');

            $table->bigInteger('tipopago_id')->unsigned();
            $table->foreign('tipopago_id')->references('id')->on('tipopagos');

            $table->string('codigo', 100);
            $table->decimal('impuesto', 20, 2)->nullable();
            $table->decimal('descuento', 20, 2)->nullable();
            $table->decimal('subtotal', 20, 2);
            $table->bigInteger('cantidad')->nullable();

            $table->decimal('total', 20, 2);
            $table->date('fecha');
            $table->date('vencimiento')->nullable();
            $table->longText('descripcion')->nullable();
            $table->boolean('status');
            $table->boolean('anulada')->default(0);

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
        Schema::dropIfExists('ventas');
    }
}
