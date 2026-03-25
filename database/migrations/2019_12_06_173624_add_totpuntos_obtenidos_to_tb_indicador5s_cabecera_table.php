<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTotpuntosObtenidosToTbIndicador5sCabeceraTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tb_indicador5s_cabecera', function (Blueprint $table) {
             $table->integer('Idpais')->after('Id_campana')->nullable();
            $table->decimal('totpuntos_obtenidos',8,2)->after('Id_usuarioModifica')->nullable();
            $table->decimal('puntosMax_a_obtener',8,2)->after('totpuntos_obtenidos')->nullable();
            $table->decimal('porcentaje_obtenido',8,2)->after('puntosMax_a_obtener')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tb_indicador5s_cabecera', function (Blueprint $table) {
            $table->dropcolumn('totpuntos_obtenidos');
            $table->dropcolumn('puntosMax_a_obtener');
            $table->dropcolumn('porcentaje_obtenido');
            $table->dropcolumn('Idpais');
        });
    }
}
