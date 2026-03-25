<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use Notifiable;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nombre', 'apellido_paterno', 'apellido_materno', 'username', 'email', 'password', 'id_area', 'id_perfil', 'id_puesto', 'id_sede', 'id_pais'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     *
     */
    public function getAreaAssociated()
    {
        return $this->belongsTo('App\Models\Area','id_area');
    }

    /**
     *
     */
    public function getPerfilAssociated()
    {
        return $this->belongsTo('App\Models\Perfil','id_perfil');
    }

    /**
     *
     */
    public function getPuestoAssociated()
    {
        return $this->belongsTo('App\Models\Puesto','id_puesto');
    }

    /**
     *
     */
    public function getSedeAssociated()
    {
        return $this->belongsTo('App\Models\Sede','id_sede');
    }

    /**
     *
     */
    public function getPaisAssociated()
    {
        return $this->belongsTo('App\Models\Pais','id_pais');
    }
}