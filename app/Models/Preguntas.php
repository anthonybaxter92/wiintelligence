<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Preguntas extends Model
{
    use SoftDeletes;
    protected $table = 'tb_preguntas';
    protected $guarded=[];
 	public function getRouteKeyName(){
		return 'Id_categoria';
    }
}