<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->bigIncrements('id');
            
            $table->bigInteger('app_id')->unsigned();
            $table->foreign('app_id')->references('id')->on('apps');

            $table->bigInteger('categoria_id')->unsigned();
            $table->foreign('categoria_id')->references('id')->on('categorias');

            $table->bigInteger('subcategoria_id')->nullable()->unsigned();
            $table->foreign('subcategoria_id')->references('id')->on('subcategorias');

            $table->bigInteger('marca_id')->unsigned();
            $table->foreign('marca_id')->references('id')->on('marcas');

            $table->bigInteger('modelo_id')->nullable()->unsigned();
            $table->foreign('modelo_id')->references('id')->on('modelos');

            $table->bigInteger('size_id')->nullable()->unsigned();
            $table->foreign('size_id')->references('id')->on('sizes');

            $table->string('nombre');
            $table->string('codigo', 100);
            $table->decimal('precio', 20, 2)->default(0);
            $table->decimal('preciocompra', 20, 2)->default(0);
            $table->longText('descripcion')->nullable();
            $table->string('color', 50)->nullable();
            $table->boolean('descuento')->nullable();
            $table->decimal('valdescuento', 10, 2)->nullable();
            $table->date('fechavence')->nullable();
            $table->boolean('status');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('productos');
    }
}
