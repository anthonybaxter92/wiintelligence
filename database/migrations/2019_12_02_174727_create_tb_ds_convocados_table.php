<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTbDsConvocadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_ds_convocados', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            $table->string('nombre',100);
            /* Foreign key ------------------------ */
            $table->integer('grupo')->unsigned();
            /* ------------------------------------ */
            $table->timestamps();
            $table->softDeletes();
            /* Relations ----------------------------------------------------------------- */
            $table->foreign('grupo')->references('id')->on('tb_ds_grupos');            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_ds_convocados');
    }
}
