<?php

use Illuminate\Database\Seeder;
use App\Models\Categorias;
class CategoriasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
     Categorias::create([
        'id' => 1,
        'nombre' => "Recepción",
        'Id_estado' => "1"
    ]);

    Categorias::create([
        'id' => 2,
        'nombre' => "Estaciones de trabajo operativos (Asesores)",
         'Id_estado' => "1"
    ]);
     Categorias::create([
        'id' => 3,
        'nombre' => "Estaciones de trabajo operativos (Supervisores)",
         'Id_estado' => "1"
    ]);
    Categorias::create([
        'id' => 4,
        'nombre' => "Estaciones de trabajo operativos (Ejecutivos)",
         'Id_estado' => "1"
    ]);
    Categorias::create([
        'id' => 5,
        'nombre' => "Sala de juntas",
         'Id_estado' => "1"
    ]);
    Categorias::create([
        'id' => 6,
        'nombre' => "Sala de capacitación",
         'Id_estado' => "1"
    ]);

    Categorias::create([
        'id' => 7,
        'nombre' => "Oficinas administrativas",
         'Id_estado' => "1"
    ]);

    Categorias::create([
        'id' => 8,
        'nombre' => "Oficinas operativas",
         'Id_estado' => "1"
    ]);

    Categorias::create([
        'id' => 9,
        'nombre' => "Baños",
         'Id_estado' => "1"
    ]);

    Categorias::create([
        'id' => 10,
        'nombre' => "Cafetería / Comedor",
         'Id_estado' => "1"
    ]);

    Categorias::create([
        'id' => 11,
        'nombre' => "Locker",
         'Id_estado' => "1"
    ]);

    Categorias::create([
        'id' => 12,
        'nombre' => "Sala de descanso",
         'Id_estado' => "1"
    ]);

    Categorias::create([
        'id' => 13,
        'nombre' => "Áreas de reclutamiento y selección",
         'Id_estado' => "1"
    ]);

    Categorias::create([
        'id' => 14,
        'nombre' => "Equipos de cómputo",
         'Id_estado' => "1"
    ]);
    Categorias::create([
        'id' => 15,
        'nombre' => "Diademas, equipos telefónicos.",
         'Id_estado' => "1"
    ]);

    Categorias::create([
        'id' => 16,
        'nombre' => "Instalaciones eléctricas",
         'Id_estado' => "1"
    ]);

    Categorias::create([
        'id' => 17,
        'nombre' => "Equipos de climas",
         'Id_estado' => "1"
    ]);

    Categorias::create([
        'id' => 18,
        'nombre' => "Site",
         'Id_estado' => "1"
    ]);
    Categorias::create([
        'id' => 19,
        'nombre' => "Decorativos Institucionales",
         'Id_estado' => "1"
    ]);

	Categorias::create([
        'id' => 20,
        'nombre' => "Rutas de evacuación / señaléticas",
         'Id_estado' => "1"
    ]);
    }
}
