<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ruta extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'ruta';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'ruta', 'id_perfil' 
    ];

    /**
     * 
     */
    public function getPerfilAssociated()
    {
        return $this->belongsTo('App\Models\Perfil','id_perfil');
    }
}
