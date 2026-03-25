<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Perfil extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'perfil';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nombre', 'descripcion'
    ];

    /**
     * Join each user to perfil.
     */
    public function getUsers()
    {
        return $this->hasMany('App\Models\User','perfil');
    }

    /**
     * Join each ruta to perfil.
     */
    public function getRutas()
    {
        return $this->hasMany('App\Models\Ruta','id_perfil');
    }
}
