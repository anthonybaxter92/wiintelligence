<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIndicadorDetalleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('indicador_detalle', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            /* Foreign key ------------------------ */
            $table->integer('Id_indicador')->unsigned();
            $table->integer('Id_campana')->unsigned();
            $table->integer('Id_sede')->unsigned();
            $table->integer('id_usuarioCreador')->nullable();
            $table->integer('id_usuarioModifica')->nullable();
            /* ------------------------------------ */
            $table->timestamps();
            $table->softDeletes();
            /* Relations ----------------------------------------------------------------- */
            $table->foreign('Id_indicador')->references('id')->on('indicador');
            $table->foreign('Id_campana')->references('id')->on('campana');
            $table->foreign('Id_sede')->references('id')->on('sede');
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
        /*Schema::table('indicador_detalle', function (Blueprint $table) {
            //
        });*/
        Schema::dropIfExists('indicador_detalle');
    }
}