<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Indicador_Detalle extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'indicador_detalle';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'indicador', 'campana', 'sede' 
    ];

    /**
     * 
     */
    public function getIndicadorAssociated()
    {
        return $this->belongsTo('App\Models\Indicador','indicador');
    }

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
}
