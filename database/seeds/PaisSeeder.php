<?php
use Illuminate\Database\Seeder;
use App\Models\Pais;
class PaisSeeder extends Seeder
{
    public function run()
    {
    	Pais::create([
	            'id' => 1,
	            'nombre' => "Perú",
	            'Id_estado' => "1"
	    ]);
	    Pais::create([
	            'id' => 2,
	            'nombre' => "Mexico",
	            'Id_estado' => "1"
	    ]);
    }
}