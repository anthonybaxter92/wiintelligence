<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campana_Detalle extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'campana_detalle';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'campana', 'usuario' 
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
    public function getUserAssociated()
    {
        return $this->belongsTo('App\User','usuario');
    }
}
