<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TbDsGrupo extends Model
{
    use SoftDeletes;
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tb_ds_grupos';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'codigo', 'campana', 'sede', 'capacitador','periodo', 'turno', 'fecha_dia_cero', 'fecha_dia_uno', 'fecha_final', 'fecha_operaciones', 'convocados_rys', 'inicio_dia_cero', 'agregados', 'traslados', 'inicio_dia_uno', 'dias_de_capacitacion', 'dias_avance_capacitacion', 'participantes_al_corte', 'rango_disponibilidad_full_time', 'rango_disponibilidad_part_time', 'participantes_full_time_inicio', 'participantes_part_time_inicio', 'n_ingresos_proy', 'participantes_full_time_cierre', 'participantes_part_time_cierre', 'n_ingresos_operaciones', 'n_reprobados', 'corte', 'observaciones', 
    ];

    /**
     * 
     */
    public function getCampanaAssociated()
    {
        return $this->belongsTo('App\Models\Campana','campana');
    }

    /**
     * 
     */
    public function getSedeAssociated()
    {
        return $this->belongsTo('App\Models\Sede','sede');
    }

    /**
     * 
     */
    public function getCapacitadorAssociated()
    {
        return $this->belongsTo('App\Models\TbDsCapacitador','capacitador');
    }

    /**
     * 
     */
    public function getPeriodoAssociated()
    {
        return $this->belongsTo('App\Models\TbDsPeriodo','periodo');
    }

    /**
     * 
     */
    public function getAsistencias()
    {
        return $this->hasMany('App\Models\TbDsAsistencia','grupo');
    }

    /**
     * 
     */
    public function getConvocados()
    {
        return $this->hasMany('App\Models\TbDsConvocado','grupo');
    }
}
