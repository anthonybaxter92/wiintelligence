<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Categorias extends Model
{
    use SoftDeletes;
		protected $table = 'tb_categorias';

    protected $guarded=[];
 	  public function getRouteKeyName(){
		return 'id';
    }
}