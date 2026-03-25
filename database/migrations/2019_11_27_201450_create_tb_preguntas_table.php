<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTbPreguntasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_preguntas', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre');
            $table->integer('Id_estado');
            $table->integer('id_usuarioCreador')->nullable();
            $table->integer('id_usuarioModifica')->nullable();
            $table->timestamps();
            $table->softDeletes();
        /* Foreign key ------------------------ */
            $table->integer('Id_categoria')->unsigned();
         /* ------------------------------------ */
         /* Relations ----------------------------------------------------------------- */
            $table->foreign('Id_categoria')->references('id')->on('tb_categorias');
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
        Schema::dropIfExists('tb_preguntas');
    }
}