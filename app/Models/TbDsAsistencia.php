<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TbDsAsistencia extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tb_ds_asistencias';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'dia', 'grupo', 'convocado', 'asistencia', 'traslado', 'caida' 
    ];

    /**
     * 
     */
    public function getGrupoAssociated()
    {
        return $this->belongsTo('App\Models\TbDsGrupo','grupo');
    }

    /**
     * 
     */
    public function getConvocadoAssociated()
    {
        return $this->belongsTo('App\Models\TbDsConvocado','convocado');
    }
}
