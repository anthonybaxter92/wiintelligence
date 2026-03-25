<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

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
            $table->increments('id');
            $table->string('nombre');
            $table->string('apellido_paterno');
            $table->string('apellido_materno')->nullable();
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->integer('id_usuarioCreador')->nullable();
            $table->integer('id_usuarioModifica')->nullable();
            /* Foreign key ------------------------ */
            $table->integer('id_area')->unsigned();
            $table->integer('id_perfil')->unsigned();
            $table->integer('id_puesto')->unsigned();
            $table->integer('id_sede')->unsigned()->nullable();
            $table->integer('id_pais')->unsigned()->nullable();
            /* ------------------------------------ */
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
            /* Relations ----------------------------------------------------------------- */
            $table->foreign('id_area')->references('id')->on('area');
            $table->foreign('id_perfil')->references('id')->on('perfil');
            $table->foreign('id_puesto')->references('id')->on('puesto');
            //$table->foreign('id_sede')->references('id')->on('sede');
            //$table->foreign('id_pais')->references('id')->on('tb_pais');
            /* --------------------------------------------------------------------------- */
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