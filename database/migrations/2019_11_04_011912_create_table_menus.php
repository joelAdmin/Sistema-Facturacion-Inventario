<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableMenus extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nombre', 50);
            $table->longText('contenido')->nullable();
            $table->integer('position')->nullable();
            $table->string('url', 100)->nullable();
            $table->string('claseccs', 50)->nullable();
            $table->string('evento', 100)->nullable();
            $table->boolean('activo');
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
        Schema::dropIfExists('menus');
    }
}
