<?php

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Area;
use App\Models\Campana;
use App\Models\Perfil;
use App\Models\Puesto;
use App\Models\Sede;
use App\Models\Indicador;
use App\Models\Ruta;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(UsersTableSeeder::class);

        Area::create([
            'nombre' => "Area",
            'descripcion' => "   "
        ]);

        $area = Area::create([
            'nombre' => "Automatización e Innovación",
            'descripcion' => "   "
        ]);

        Campana::create([
            'id' => 1,
            'nombre' => "Campaña",
            'descripcion' => "   "
        ]);

        Perfil::create([
            'nombre' => "Perfil",
            'descripcion' => "   "
        ]);

        $perfil = Perfil::create([
            'nombre' => "Administrador",
            'descripcion' => "   "
        ]);
        
        Ruta::create([
            'ruta' => "wiIntelligence.modules.usuarios",
            'id_perfil' => $perfil->id
        ]);

        Puesto::create([
            'nombre' => "Puesto",
            'descripcion' => "   "
        ]);

        $puesto = Puesto::create([
            'nombre' => "Administrador de Sitio",
            'descripcion' => "   "
        ]);

        $sede = Sede::create([
            'id' => 1,
            'nombre' => "Sede",
            'descripcion' => "   "
        ]);

        User::create([
            'id' => 1,
            'nombre' => "Administrador",
            'apellido_paterno' => "General",
            'apellido_materno' => " --- ",
            'username' => "admin",
            'email' => "admin@mdybpo.com",
            'password' => bcrypt("admin"),
            'id_area' => $area->id,
            'id_perfil' => $perfil->id,
            'id_puesto' => $puesto->id,
            'id_sede' => $sede->id,
            'id_pais' => 2
        ]);

        Indicador::create([
            'id' => 1,
            'nombre' => "5s",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 2,
            'nombre' => "Ausentismo",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 3,
            'nombre' => "Calidad emitida",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 4,
            'nombre' => "Cursos sello y competencias",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 5,
            'nombre' => "ECO",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 6,
            'nombre' => "Eficiencia",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 7,
            'nombre' => "Estaciones",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 8,
            'nombre' => "Horas sin facturar por fallas de IT",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 9,
            'nombre' => "Ingreso vs presupuesto",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 10,
            'nombre' => "KSAT",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 11,
            'nombre' => "Llamadas previas DM",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 12,
            'nombre' => "Notas de crédito vs ingresos",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 13,
            'nombre' => "Participación apoyo psicoterapéutico",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 14,
            'nombre' => "Plantilla cubierta",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 15,
            'nombre' => "Productividad",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 16,
            'nombre' => "Recomendación",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 17,
            'nombre' => "Rotación",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 18,
            'nombre' => "Plantilla cubierta",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 19,
            'nombre' => "UAFIR",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 20,
            'nombre' => "Utilización",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 21,
            'nombre' => "Vacantes",
            'descripcion' => "   "
        ]);

        Indicador::create([
            'id' => 22,
            'nombre' => "Ventas",
            'descripcion' => "   "
        ]);

    }
}
