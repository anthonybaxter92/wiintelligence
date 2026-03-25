<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTbDsGruposTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_ds_grupos', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            $table->string('codigo',100);
            /* Foreign key ------------------------ */
            $table->integer('campana')->unsigned();
            $table->integer('sede')->unsigned();
            $table->integer('capacitador')->unsigned();
            $table->integer('periodo')->unsigned();
            /* ------------------------------------ */
            $table->enum('turno',['Mañana', 'Tarde'])->nullable();
            $table->date('fecha_dia_cero')->nullable();
            $table->date('fecha_dia_uno')->nullable();
            $table->date('fecha_final')->nullable();
            $table->date('fecha_operaciones')->nullable();
            $table->integer('convocados_rys')->unsigned();
            $table->integer('inicio_dia_cero')->unsigned();
            $table->integer('agregados')->unsigned();
            $table->integer('traslados')->unsigned();
            $table->integer('inicio_dia_uno')->unsigned();
            $table->integer('dias_de_capacitacion')->unsigned();
            $table->integer('dias_avance_capacitacion')->unsigned();
            $table->integer('participantes_al_corte')->unsigned();
            $table->string('rango_disponibilidad_full_time',100);
            $table->string('rango_disponibilidad_part_time',100);
            $table->integer('participantes_full_time_inicio')->unsigned();
            $table->integer('participantes_part_time_inicio')->unsigned();
            $table->integer('n_ingresos_proy')->unsigned();
            $table->integer('participantes_full_time_cierre')->unsigned();
            $table->integer('participantes_part_time_cierre')->unsigned();
            $table->integer('n_ingresos_operaciones')->unsigned();
            $table->integer('n_reprobados')->unsigned();
            $table->boolean('corte');
            $table->string('observaciones',200);
            $table->timestamps();
            $table->softDeletes();
            /* Relations ----------------------------------------------------------------- */
            $table->foreign('campana')->references('id')->on('campana');
            $table->foreign('sede')->references('id')->on('sede');
            $table->foreign('capacitador')->references('id')->on('tb_ds_capacitadores');
            $table->foreign('periodo')->references('id')->on('tb_ds_periodos');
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
        Schema::dropIfExists('tb_ds_grupos');
    }
}
