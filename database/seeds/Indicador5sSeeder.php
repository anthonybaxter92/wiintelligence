<?php

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Perfil;
use App\Models\Ruta;
class Indicador5sSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $perfil1 = 0;

        $perfil1 = Perfil::create([
            'nombre' => "Formador 5s",
            'descripcion' => "Perfil prueba 5s"
        ]);

        /*Ruta::create([
            'ruta' => "wiIntelligence.indicador.cinco_eses",
            'id_perfil' => $perfil1->id
        ]);*/

        Ruta::create([
            'ruta' => "wiIntelligence.indicador.auditoria_5s",
            'id_perfil' => $perfil1->id
        ]);

        User::create([
            'nombre' => "Formador",
            'apellido_paterno' => "5s",
            'apellido_materno' => " ",
            'username' => "formador_5s",
            'email' => "formador_5s@mdybpo.com",
            'password' => bcrypt("formador"),
            'id_area' => 1,
            'id_perfil' => $perfil1->id,
            'id_puesto' => 1,
            'id_sede' => 1
        ]);

    }
}
