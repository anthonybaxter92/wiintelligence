<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTbIndicador5sCabeceraTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_indicador5s_cabecera', function (Blueprint $table) {
                $table->Increments('id');
                $table->string('titulo',100);
            /* Foreign key ------------------------ */
                $table->integer('Id_periodo')->nullable();
                $table->integer('Id_subperiodo')->nullable();
                $table->integer('Id_indicador')->nullable();
                $table->integer('Id_sede')->nullable();
                $table->integer('Id_campana')->nullable();
                $table->integer('Id_Subcampana')->nullable();
            /* ------------------------------------ */
                $table->integer('Id_usuarioCreador')->nullable();
                $table->integer('Id_usuarioModifica')->nullable();
                $table->integer('Id_estado')->nullable();
                $table->timestamps();
                $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_indicador5s_cabecera');
    }
}
