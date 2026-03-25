<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRutaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ruta', function (Blueprint $table) {
            $table->increments('id');
            $table->string('ruta',500);
            /* Foreign key ------------------------ */
            $table->integer('id_perfil')->unsigned();
            /* ------------------------------------ */
            $table->timestamps();
            $table->softDeletes();
            /* Relations ----------------------------------------------------------------- */
            $table->foreign('id_perfil')->references('id')->on('perfil');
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
        /*Schema::table('ruta', function (Blueprint $table) {
            //
        });*/
      Schema::dropIfExists('ruta');
    }
}