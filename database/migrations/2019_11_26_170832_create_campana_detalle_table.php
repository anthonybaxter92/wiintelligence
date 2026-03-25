<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCampanaDetalleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('campana_detalle', function (Blueprint $table) {
            $table->increments('id');
            /* Foreign key ------------------------ */
            $table->integer('Id_usuario')->unsigned();
            $table->integer('Id_campana')->unsigned();
            $table->integer('id_usuarioCreador')->nullable();
            $table->integer('id_usuarioModifica')->nullable();
            /* ------------------------------------ */
            $table->timestamps();
            $table->softDeletes();
        /* Relations ----------------------------------------------------------------- */
            $table->foreign('Id_usuario')->references('id')->on('users');
            $table->foreign('Id_campana')->references('id')->on('campana');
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
        /*Schema::table('campana_detalle', function (Blueprint $table) {
            //
        });*/
       Schema::dropIfExists('campana_detalle');
    }
}