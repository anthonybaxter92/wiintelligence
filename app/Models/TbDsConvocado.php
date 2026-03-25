<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TbDsConvocado extends Model
{
    use SoftDeletes;
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tb_ds_convocados';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nombre', 'grupo'
    ];

    /**
     * 
     */
    public function getAsistencias()
    {
        return $this->hasMany('App\Models\TbDsAsistencia','convocado');
    }

    /**
     * 
     */
    public function getGrupoAssociated()
    {
        return $this->belongsTo('App\Models\TbDsGrupo','grupo');
    }
}
