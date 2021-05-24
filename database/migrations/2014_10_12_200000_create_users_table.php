<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('email');
            $table->string('codigo')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

            $table->bigInteger('archivo_id')->nullable()->unsigned();
            $table->foreign('archivo_id')->references('id')->on('archivos');
            
            $table->bigInteger('dato_id')->nullable()->unsigned();
            $table->foreign('dato_id')->references('id')->on('datos');

            $table->bigInteger('app_id')->unsigned();
            $table->foreign('app_id')->references('id')->on('apps');

            $table->boolean('status')->default(0);
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
}
