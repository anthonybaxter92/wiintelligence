<?php

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Perfil;
use App\Models\Ruta;
use App\Models\Sede;
use App\Models\Campana;
use App\Models\TbDsPeriodo;
use App\Models\TbDsCapacitador;
use App\Models\TbDsGrupo;
use App\Models\TbDsConvocado;
use App\Models\TbDsAsistencia;

class IndicadorDesercionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $perfil1 =  $perfil2 = $perfil3 = 0;
        $campana1 = $campana2 = $campana3 = $campana4 = 0;
        $sede1 = $sede2 = $sede3 = $sede4 = 0;
        $grupo1 = $grupo2 = $grupo3 = $grupo4 = 0;
        $capacitador1 = $capacitador2 = $capacitador3 = $capacitador4 = 0;
        $periodo1 =  $periodo2 =  $periodo3 =  $periodo4 = 0;
        $date = date('Y-m-d');

        $perfil1 = Perfil::create([
            'nombre' => "Formador Lista",
            'descripcion' => "Envian listas de asistencias a Formador responsable de la reportería"
        ]);

        $perfil2 = Perfil::create([
            'nombre' => "Formador Reportería",
            'descripcion' => "Actualiza informe diario(caidas de personal, agregados, traslados, etc) de acuerdo a las listas entregadas"
        ]);

        $perfil3 = Perfil::create([
            'nombre' => "Coordinador de Capacitación",
            'descripcion' => "Recibe el reporte y valida que este correcto"
        ]);

        Ruta::create([
            'ruta' => "wiIntelligence.indicador.desercion",
            'id_perfil' => $perfil1->id
        ]);

        Ruta::create([
            'ruta' => "wiIntelligence.indicador.cursos_y_capacitaciones",
            'id_perfil' => $perfil1->id
        ]);
        
        Ruta::create([
            'ruta' => "wiIntelligence.indicador.desercion",
            'id_perfil' => $perfil2->id
        ]);
        
        Ruta::create([
            'ruta' => "wiIntelligence.indicador.capacitaciones",
            'id_perfil' => $perfil2->id
        ]);

        Ruta::create([
            'ruta' => "wiIntelligence.indicador.informe_de_capacitaciones",
            'id_perfil' => $perfil2->id
        ]);

        Ruta::create([
            'ruta' => "wiIntelligence.indicador.desercion",
            'id_perfil' => $perfil3->id
        ]);

        Ruta::create([
            'ruta' => "wiIntelligence.indicador.coordicacion_de_capacitacion",
            'id_perfil' => $perfil3->id
        ]);

        $sede1 = Sede::create([
            'nombre' => "Colonial",
            'descripcion' => "   "
        ]);

        $sede2 = Sede::create([
            'nombre' => "Mitras",
            'descripcion' => "   "
        ]);

        $sede3 = Sede::create([
            'nombre' => "Guadalupe",
            'descripcion' => "   "
        ]);

        $sede4 = Sede::create([
            'nombre' => "Merida",
            'descripcion' => "   "
        ]);

        User::create([
            'nombre' => "Formador",
            'apellido_paterno' => "Lista",
            'apellido_materno' => "-",
            'username' => "formador_lista",
            'email' => "formador_lista@mdybpo.com",
            'password' => bcrypt("lista"),
            'id_area' => 1,
            'id_perfil' => $perfil1->id,
            'id_puesto' => 1,
            'id_sede' => $sede1->id
        ]);

        User::create([
            'nombre' => "Formador",
            'apellido_paterno' => "Reportería",
            'apellido_materno' => "-",
            'username' => "formador_reporteria",
            'email' => "formador_reporteria@mdybpo.com",
            'password' => bcrypt("reporte"),
            'id_area' => 1,
            'id_perfil' => $perfil2->id,
            'id_puesto' => 1,
            'id_sede' => 1,
            'id_sede' => 1,
            'id_pais' => 2
        ]);

        User::create([
            'nombre' => "Coordinador",
            'apellido_paterno' => "Capacitación",
            'apellido_materno' => "-",
            'username' => "cordinador_capacitacion",
            'email' => "cordinador_capacitacion@mdybpo.com",
            'password' => bcrypt("capacitacion"),
            'id_area' => 1,
            'id_perfil' => $perfil3->id,
            'id_puesto' => 1,
            'id_sede' => 1,
            'id_pais' => 2
        ]);

        $campana1 = Campana::create([
            'nombre' => "Prepago",
            'descripcion' => "   "
        ]);

        $campana2 = Campana::create([
            'nombre' => "Postpago",
            'descripcion' => "   "
        ]);

        $campana3 = Campana::create([
            'nombre' => "AT MÓVIL",
            'descripcion' => "   "
        ]);

        $campana4 =Campana::create([
            'nombre' => "CIBERTEC",
            'descripcion' => "   "
        ]);

        $periodo1 = TbDsPeriodo::create([
            'nombre' => "201901"
        ]);

        $periodo2 = TbDsPeriodo::create([
            'nombre' => "201902"
        ]);

        $periodo3 = TbDsPeriodo::create([
            'nombre' => "201903"
        ]);

        $periodo4 = TbDsPeriodo::create([
            'nombre' => "201904"
        ]);

        $capacitador1 = TbDsCapacitador::create([
            'nombre' => "Jose Salazar"
        ]);

        $capacitador2 = TbDsCapacitador::create([
            'nombre' => "Hugo Vargas"
        ]);
        
        $capacitador3 = TbDsCapacitador::create([
            'nombre' => "Aurora Castillo"
        ]);

        $capacitador4 = TbDsCapacitador::create([
            'nombre' => "Daniela Ballumbrosio"
        ]);

        $grupo1 = TbDsGrupo::create([
            'codigo' => 'G580', 
            'campana' => $campana1->id, 
            'sede' => $sede1->id, 
            'capacitador' => $capacitador1->id,
            'periodo' => $periodo1->id, 
            'turno' => 'Mañana', 
            'fecha_dia_cero' => $date, 
            'fecha_dia_uno' => $date = date('Y-m-d', strtotime($date. ' + 1 days')), 
            'fecha_final' => $date = date('Y-m-d', strtotime($date. ' + 10 days')), 
            'fecha_operaciones' => $date = date('Y-m-d', strtotime($date. ' + 1 days')), 
            'convocados_rys' => 5, 
            'inicio_dia_cero' => 0, 
            'agregados' => 0, 
            'traslados' => 0, 
            'inicio_dia_uno' => 0, 
            'dias_de_capacitacion' => 10, 
            'dias_avance_capacitacion' => 0, 
            'participantes_al_corte' => 0, 
            'rango_disponibilidad_full_time' => '09:00 - 15:00pm', 
            'rango_disponibilidad_part_time' => '09:00 - 15:00pm', 
            'participantes_full_time_inicio' => 5, 
            'participantes_part_time_inicio' => 5, 
            'n_ingresos_proy' => 5, 
            'participantes_full_time_cierre' => 5, 
            'participantes_part_time_cierre' => 5, 
            'n_ingresos_operaciones' => 0, 
            'n_reprobados' => 0, 
            'corte' => 0,
            'observaciones' => '   ',
        ]);

        $grupo2 = TbDsGrupo::create([
            'codigo' => 'G590', 
            'campana' => $campana2->id, 
            'sede' => $sede2->id, 
            'capacitador' => $capacitador2->id,
            'periodo' => $periodo2->id, 
            'turno' => 'Tarde', 
            'fecha_dia_cero' => $date, 
            'fecha_dia_uno' => $date = date('Y-m-d', strtotime($date. ' + 1 days')), 
            'fecha_final' => $date = date('Y-m-d', strtotime($date. ' + 13 days')), 
            'fecha_operaciones' => $date = date('Y-m-d', strtotime($date. ' + 1 days')), 
            'convocados_rys' => 5, 
            'inicio_dia_cero' => 0, 
            'agregados' => 0, 
            'traslados' => 0, 
            'inicio_dia_uno' => 0, 
            'dias_de_capacitacion' => 13, 
            'dias_avance_capacitacion' => 0, 
            'participantes_al_corte' => 0, 
            'rango_disponibilidad_full_time' => '09:00 - 15:00pm', 
            'rango_disponibilidad_part_time' => '09:00 - 15:00pm', 
            'participantes_full_time_inicio' => 5, 
            'participantes_part_time_inicio' => 5, 
            'n_ingresos_proy' => 5, 
            'participantes_full_time_cierre' => 5, 
            'participantes_part_time_cierre' => 5, 
            'n_ingresos_operaciones' => 0, 
            'n_reprobados' => 0, 
            'corte' => 0,
            'observaciones' => '   ',
        ]);

        $grupo3 = TbDsGrupo::create([
            'codigo' => 'G600', 
            'campana' => $campana3->id, 
            'sede' => $sede3->id, 
            'capacitador' => $capacitador3->id,
            'periodo' => $periodo3->id, 
            'turno' => 'Mañana', 
            'fecha_dia_cero' => $date, 
            'fecha_dia_uno' => $date = date('Y-m-d', strtotime($date. ' + 1 days')), 
            'fecha_final' => $date = date('Y-m-d', strtotime($date. ' + 19 days')), 
            'fecha_operaciones' => $date = date('Y-m-d', strtotime($date. ' + 1 days')), 
            'convocados_rys' => 5, 
            'inicio_dia_cero' => 0, 
            'agregados' => 0, 
            'traslados' => 0, 
            'inicio_dia_uno' => 0, 
            'dias_de_capacitacion' => 19, 
            'dias_avance_capacitacion' => 0, 
            'participantes_al_corte' => 0, 
            'rango_disponibilidad_full_time' => '09:00 - 15:00pm', 
            'rango_disponibilidad_part_time' => '09:00 - 15:00pm', 
            'participantes_full_time_inicio' => 5, 
            'participantes_part_time_inicio' => 5, 
            'n_ingresos_proy' => 5, 
            'participantes_full_time_cierre' => 5, 
            'participantes_part_time_cierre' => 5, 
            'n_ingresos_operaciones' => 0, 
            'n_reprobados' => 0, 
            'corte' => 0,
            'observaciones' => '   ',
        ]);

        $grupo4 = TbDsGrupo::create([
            'codigo' => 'G610', 
            'campana' => $campana4->id, 
            'sede' => $sede4->id, 
            'capacitador' => $capacitador4->id,
            'periodo' => $periodo3->id, 
            'turno' => 'Tarde', 
            'fecha_dia_cero' => $date, 
            'fecha_dia_uno' => $date = date('Y-m-d', strtotime($date. ' + 1 days')), 
            'fecha_final' => $date = date('Y-m-d', strtotime($date. ' + 22 days')), 
            'fecha_operaciones' => $date = date('Y-m-d', strtotime($date. ' + 1 days')), 
            'convocados_rys' => 5, 
            'inicio_dia_cero' => 0, 
            'agregados' => 0, 
            'traslados' => 0, 
            'inicio_dia_uno' => 0, 
            'dias_de_capacitacion' => 22, 
            'dias_avance_capacitacion' => 0, 
            'participantes_al_corte' => 0, 
            'rango_disponibilidad_full_time' => '09:00 - 15:00pm', 
            'rango_disponibilidad_part_time' => '09:00 - 15:00pm', 
            'participantes_full_time_inicio' => 5, 
            'participantes_part_time_inicio' => 5, 
            'n_ingresos_proy' => 5, 
            'participantes_full_time_cierre' => 5, 
            'participantes_part_time_cierre' => 5, 
            'n_ingresos_operaciones' => 0, 
            'n_reprobados' => 0, 
            'corte' => 0,
            'observaciones' => '   ',
        ]);

        TbDsConvocado::create([
            'nombre' => 'Cesar Diaz',
            'grupo' => $grupo1->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Patricia Martinez',
            'grupo' => $grupo1->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Victor Castillo',
            'grupo' => $grupo1->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Leyla Gutierrez',
            'grupo' => $grupo1->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Mauricio Cervantes',
            'grupo' => $grupo1->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Alejandro Chavez',
            'grupo' => $grupo1->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Carla Oyervides',
            'grupo' => $grupo1->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Critstal Miranda',
            'grupo' => $grupo1->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Osmar Tavera',
            'grupo' => $grupo1->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Jenifer Banda',
            'grupo' => $grupo2->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Michelle Macias',
            'grupo' => $grupo2->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Cindy Pulido',
            'grupo' => $grupo2->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Ernesto Teran',
            'grupo' => $grupo2->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Hilario Ascencio',
            'grupo' => $grupo3->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Cristina Preciado',
            'grupo' => $grupo3->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Sandra Pedraza',
            'grupo' => $grupo3->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Hector Cruz',
            'grupo' => $grupo3->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Alma Sanchez',
            'grupo' => $grupo3->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Marcela Luna',
            'grupo' => $grupo4->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Pamela Tapia',
            'grupo' => $grupo4->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Christian Cabrera',
            'grupo' => $grupo4->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Pedro Torres',
            'grupo' => $grupo4->id
        ]);

        TbDsConvocado::create([
            'nombre' => 'Rene Betancourt',
            'grupo' => $grupo4->id
        ]);

    }
}
