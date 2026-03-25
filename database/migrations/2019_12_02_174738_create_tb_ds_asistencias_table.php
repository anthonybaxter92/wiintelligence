<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTbDsAsistenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_ds_asistencias', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            $table->integer('dia');
            /* Foreign key ------------------------ */
            $table->integer('grupo')->unsigned();
            $table->integer('convocado')->unsigned();
            /* ------------------------------------ */
            $table->boolean('asistencia');
            $table->boolean('traslado')->nullable();
            $table->boolean('caida')->nullable();
            $table->timestamps();
            $table->softDeletes();
            /* Relations ----------------------------------------------------------------- */
            $table->foreign('grupo')->references('id')->on('tb_ds_grupos');
            $table->foreign('convocado')->references('id')->on('tb_ds_convocados');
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
        Schema::dropIfExists('tb_ds_asistencias');
    }
}
