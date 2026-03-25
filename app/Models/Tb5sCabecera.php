<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tb5sCabecera extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tb_indicador5s_cabecera';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'titulo', 'Id_indicador', 'Id_sede', 'Id_campana', 'Id_usuarioCreador', 'Id_usuarioModifica', 'Id_estado', 
    ];

    /**
     * 
     */
    public function getIndicadorAssociated()
    {
        return $this->belongsTo('App\Models\Indicador','Id_indicador');
    }

    /**
     * 
     */
    public function getCampanaAssociated()
    {
        return $this->belongsTo('App\Models\Campana','Id_campana');
    }

    /**
     * 
     */
    public function getSedeAssociated()
    {
        return $this->belongsTo('App\Models\Sede','Id_sede');
    }
}
