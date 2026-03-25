<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTbIndicador5sDetalleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_indicador5s_detalle', function (Blueprint $table) {
                $table->increments('id');
            /* Foreign key ------------------------ */
                $table->integer('Id_cabIndicador')->unsigned();
                $table->integer('Id_categoria')->unsigned();
                $table->integer('Id_pregunta')->unsigned();
            /* ------------------------------------ */
                $table->integer('In_respuesta');
                $table->text('comentario');
                $table->integer('Id_Estado');
                $table->timestamps();
                $table->softDeletes();
            /* Relations ----------------------------------------------------------------- */
                $table->foreign('Id_cabIndicador')->references('id')->on('tb_indicador5s_cabecera');
                $table->foreign('Id_categoria')->references('id')->on('tb_categorias');
                $table->foreign('Id_pregunta')->references('id')->on('tb_preguntas');
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_indicador5s_detalle');
    }
}