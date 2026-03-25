<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sede;
use App\Models\TbDsPeriodo;
use App\Models\TbDsCapacitador;
use App\Models\TbDsGrupo;
use App\Models\TbDsConvocado;
use App\Models\TbDsAsistencia;
use DB;

class DesercionController extends Controller
{
    
    // Variable util para los reportes finales
    private $days_in_report = [
        "inicio" => " ",
        "dia_0" =>  " ",
        "dia_1" => " ",
        "dia_2" => " ",
        "dia_3" => " ",
        "dia_4" => " ",
        "dia_5" => " ",
        "dia_6" => " ",
        "dia_7" => " ",
        "dia_8" => " ",
        "dia_9" => " ",
        "dia_10" => " ",
        "dia_11" => " ",
        "dia_12" => " ",
        "dia_13" => " ",
        "dia_14" => " ",
        "dia_15" => " ",
        "dia_16" => " ",
        "dia_17" => " ",
        "dia_18" => " ",
        "dia_19" => " ",
        "dia_20" => " ",
        "dia_21" => " ",
        "dia_22" => " ",
        "dia_23" => " ",
        "dia_24" => " ",
        "dia_25" => " ",
        "dia_26" => " ",
        "dia_27" => " ",
        "dia_28" => " ",
        "dia_29" => " ",
        "total" => " ",
    ];

    /**
     * Display dashboard
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
        return view('indicadores.desercion.main');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function listaCursos()
    {   
        return view('indicadores.desercion.cursos_y_capacitaciones.lista_cursos');        
    }

        /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function tablaListaCursos()
    {   
        return view('indicadores.desercion.cursos_y_capacitaciones.tabla_lista_cursos');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function listaAsistencias()
    {   
        return view('indicadores.desercion.cursos_y_capacitaciones.lista_asistencias');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function tablaListaAsistencias()
    {   
        return view('indicadores.desercion.cursos_y_capacitaciones.tabla_lista_asistencias');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function botonesListaAsistencias()
    {   
        return view('indicadores.desercion.cursos_y_capacitaciones.botones_lista_asistencias');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function reportesCapacitaciones()
    {   
        return view('indicadores.desercion.informes_de_capacitaciones.reportes_capacitaciones');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function tablaReportesCapacitaciones()
    {   
        return view('indicadores.desercion.informes_de_capacitaciones.tabla_reportes_capacitaciones');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function detalleInformeDiarioCapacitacion()
    {   
        return view('indicadores.desercion.informes_de_capacitaciones.detalle_informe_diario_capacitacion');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function formularioDetalleInformeDiarioCapacitacion()
    {   
        return view('indicadores.desercion.informes_de_capacitaciones.formulario_detalle_informe_diario_capacitacion');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function formularioDetalleInformeDiarioCapacitacionAsistencias()
    {   
        return view('indicadores.desercion.informes_de_capacitaciones.tabla_detalle_informe_diario_capacitacion_asistencias');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function formularioDetalleInformeDiarioCapacitacionFaltas()
    {   
        return view('indicadores.desercion.informes_de_capacitaciones.tabla_detalle_informe_diario_capacitacion_faltas');        
    }
    
    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function formularioDetalleInformeDiarioCapacitacionProgramados()
    {   
        return view('indicadores.desercion.informes_de_capacitaciones.tabla_detalle_informe_diario_capacitacion_programados');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function nuevaCapacitacion()
    {   
        return view('indicadores.desercion.capacitaciones.nueva_capacitacion');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function formularioNuevaCapacitacion()
    {   
        return view('indicadores.desercion.capacitaciones.formulario_nueva_capacitacion');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function getCourses()
    {
        $courses = array();

        $coursesModel = TbDsGrupo::where('corte',0)->get();

        foreach($coursesModel as $cm){
            array_push($courses,[
                "id" => $cm->id,
                "codigo" => $cm->codigo,
                "periodo" => $cm->getPeriodoAssociated()->first()->nombre,
                "sede" => $cm->getSedeAssociated()->first()->nombre,
                "campana" => $cm->getCampanaAssociated()->first()->nombre,
                "capacitador" => $cm->getCapacitadorAssociated()->first()->nombre,
                "turno" => $cm->turno,
                "dias_avance_capacitacion" => $cm->dias_avance_capacitacion
            ]);
        }

        return json_encode($courses);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function getAsistens($id_grupo)
    {
        $grupoModel = TbDsGrupo::find($id_grupo)->getConvocados()->get();
        $asistens = array();

        foreach($grupoModel as $as){
            array_push($asistens,[
                "id" => $as->id,
                "nombre" => $as->nombre,
                "asistencia" => '',
            ]);
        }
        return json_encode($asistens);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function saveAsistens(Request $request)
    {
        $asistencias = json_decode($request->input('cu_asistens'));
        $grupo = $request->input('cu_grupo');
        $dia = $request->input('cu_dia');
        $asistencias_cout = 0;
        $caidas_val = 0;
        
        foreach($asistencias as $as){

            TbDsAsistencia::create([
                'dia' => $dia, 
                'grupo' => $grupo, 
                'convocado' => $as->id, 
                'asistencia' => $caidas_val = ( $as->asistencia == 1 ? 1 : 0)
            ]);

            if($caidas_val){
                $asistencias_cout++;
            }
            
        }

        $grupoModel = TbDsGrupo::find($grupo);

        // Se guarda el progreso del dia
        $grupoModel->dias_avance_capacitacion = $dia+1;

        // Comprobamos que se haya iniciado el curso para contar las caidas a partir del dia 1
        if($dia == 0){
            $grupoModel->inicio_dia_cero = $asistencias_cout;
        }else{
            $grupoModel->inicio_dia_uno = $asistencias_cout;
        }

        // Si ya se llego al final del curso, se procedera a cerrar el grupo
        if($grupoModel->dias_avance_capacitacion == $grupoModel->dias_de_capacitacion){
            $grupoModel->corte = 1;
        }

        $grupoModel->save();
        
        return json_encode(['success']);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function getReportsOfCourses()
    {
        $reports = array();

        $coursesModel = TbDsGrupo::all();

        foreach($coursesModel as $cm){
            array_push($reports,[
                "id" => $cm->id,
                "codigo" => $cm->codigo,
                "periodo" => $cm->getPeriodoAssociated()->first()->nombre,
                "sede" => $cm->getSedeAssociated()->first()->nombre,
                "campana" => $cm->getCampanaAssociated()->first()->nombre,
                "capacitador" => $cm->getCapacitadorAssociated()->first()->nombre,
                "turno" => $cm->turno
            ]);
        }

        return json_encode($reports);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function getSummary($id_grupo)
    {
        $grupoModel = TbDsGrupo::find($id_grupo);
        
        $inicio_dia_cero = $grupoModel->inicio_dia_cero > 0 ? $grupoModel->inicio_dia_cero : 1;
        $inicio_dia_uno = $grupoModel->inicio_dia_uno;
        $agregados = $grupoModel->agregados;
        $traslados = $grupoModel->traslados;
        
        $inicio_dia_uno_at = ($agregados + $traslados + $inicio_dia_uno);
        $inicio_dia_uno_at = $inicio_dia_uno_at > 0 ? $inicio_dia_uno_at : 1;
        $caida_dia_cero = ($inicio_dia_cero - $grupoModel->inicio_dia_uno);
        $desercion_dia_cero = sprintf("%.1f%%", ceil(($caida_dia_cero / $inicio_dia_cero) * 100));
        $caida_dia_uno = 1; // Pendiente de calcular
        $desercion_dia_uno = sprintf("%.1f%%", ceil(($caida_dia_uno / $inicio_dia_uno_at) * 100));
        $desercion_global = sprintf("%.1f%%", ceil((($caida_dia_cero + $caida_dia_uno) / $inicio_dia_cero) * 100));

        $dias_de_capacitacion = $grupoModel->dias_de_capacitacion;
        $dias_avance_capacitacion = $grupoModel->dias_avance_capacitacion;
        $dias_avance_capacitacion = $dias_avance_capacitacion > 0 ? $dias_avance_capacitacion : 1;
        $progreso_capacitacion = sprintf("%.2f%%", ceil(($dias_avance_capacitacion / $dias_de_capacitacion) * 100));

        $asistencias = DB::table('tb_ds_asistencias')
                        ->select(DB::raw('count(*) as asistens_count'))
                        ->where('grupo', $id_grupo)
                        ->where('asistencia', 1)
                        ->first()->asistens_count;

        $faltas = DB::table('tb_ds_asistencias')
                    ->select(DB::raw('count(*) as asistens_count'))
                    ->where('grupo', $id_grupo)
                    ->where('asistencia', 0)
                    ->first()->asistens_count;
                    
        $programados = ((DB::table('tb_ds_asistencias')
                        ->select(DB::raw('count(*) as asistens_count'))
                        ->where('grupo', $id_grupo)
                        ->where('asistencia', 1)
                        ->first()->asistens_count) + (DB::table('tb_ds_asistencias')
                        ->select(DB::raw('count(*) as asistens_count'))
                        ->where('grupo', $id_grupo)
                        ->where('asistencia', 0)
                        ->first()->asistens_count));

        $programados = $programados > 0 ? $programados : 1;
        $faltas = $faltas > 0 ? $faltas : 1;

        $abs_grupo = sprintf("%.2f%%", ceil(($faltas / $programados) * 100));
        
        $participantes_al_corte = $grupoModel->participantes_al_corte;
        $participantes_al_corte = $participantes_al_corte > 0 ? $participantes_al_corte : 1;
        $n_ingresos_operaciones = $grupoModel->n_ingresos_operaciones;
        $n_ingresos_operaciones = $n_ingresos_operaciones > 0 ? $n_ingresos_operaciones : 1;

        $n_reprobados = $participantes_al_corte - $n_ingresos_operaciones;

        $efectividad_aprobacion = sprintf("%.2f%%", ceil(($n_ingresos_operaciones / $participantes_al_corte) * 100));

        $grupoDetalle = [
            'grupo' => $grupoModel->codigo,
            'sede' => $grupoModel->getSedeAssociated()->first()->nombre,
            'periodo' => $grupoModel->getPeriodoAssociated->first()->nombre,
            'turno' => $grupoModel->turno,
            'capacitador' => $grupoModel->getCapacitadorAssociated()->first()->nombre,
            'fecha_dia_cero' => $grupoModel->fecha_dia_cero,
            'fecha_dia_uno' => $grupoModel->fecha_dia_uno,
            'fecha_final' => $grupoModel->fecha_final,
            'fecha_operaciones' => $grupoModel->fecha_operaciones,
            'convocados_rys' => $grupoModel->convocados_rys,

            // -----------------

            'inicio_dia_cero' => $inicio_dia_cero,
            'caida_dia_cero' => $caida_dia_cero,
            'desercion_dia_cero' => $desercion_dia_cero,
            'inicio_dia_uno' => $inicio_dia_uno,
            'agregados' => $agregados,
            'traslados' => $traslados ,
            'inicio_dia_uno_at' => $inicio_dia_uno_at,
            'caida_dia_uno' => $caida_dia_uno, //Pendiente de calcular
            'desercion_dia_uno' => $desercion_dia_uno,
            'desercion_global' => $desercion_global,

            // -----------------

            'dias_de_capacitacion' => $dias_de_capacitacion,
            'dias_avance_capacitacion' => $dias_avance_capacitacion,
            'progreso_capacitacion' => $progreso_capacitacion,
            'participantes_al_corte' => $participantes_al_corte,
            'programados' => $programados,
            'asistencias' => $asistencias,
            'faltas' => $faltas,
            'abs_grupo' => $abs_grupo,

            // Inicio de grupo -----------------

            'rango_disponibilidad_full_time' => $grupoModel->rango_disponibilidad_full_time,
            'rango_disponibilidad_part_time' => $grupoModel->rango_disponibilidad_part_time,
            'participantes_full_time_inicio' => $grupoModel->participantes_full_time_inicio,
            'participantes_part_time_inicio' => $grupoModel->participantes_part_time_inicio,

            // Resolución de capacitaciones (Cierre) -----------------

            'n_ingresos_proy' => $grupoModel->n_ingresos_proy,
            'participantes_full_time_cierre' => $grupoModel->participantes_full_time_cierre,
            'participantes_part_time_cierre' => $grupoModel->participantes_part_time_cierre,
            'n_ingresos_operaciones' => $n_ingresos_operaciones,
            //'n_reprobados' => $grupoModel->n_reprobados,
            'n_reprobados' => $n_reprobados,
            'efectividad_aprobacion' => $efectividad_aprobacion,
            'observaciones' => $grupoModel->observaciones

        ];

        return json_encode($grupoDetalle);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function getAsistensByGroup($id_grupo)
    {
        $grupoModel = TbDsGrupo::find($id_grupo);
        //$asistensModel = $grupoModel->getAsistencias()->get();
        $asistens = array();

        // Captura de la primer y ultima columna -------------------
        $this->days_in_report['inicio'] = $grupoModel->inicio_dia_uno;

        $total_asistens = DB::table('tb_ds_asistencias')
                ->select(DB::raw('count(*) as asistens_count'))
                ->where('grupo', $id_grupo)
                ->where('asistencia', 1)
                ->first();

        $this->days_in_report['total'] = $total_asistens->asistens_count;
        

        for($nd = 0; $nd <= 29; $nd++){
            $this->days_in_report['dia_'.$nd] = DB::table('tb_ds_asistencias')
            ->select(DB::raw('count(*) as asistens_count'))
            ->where('grupo', $id_grupo)
            ->where('asistencia', 1)
            ->where('dia', $nd)
            ->first()->asistens_count;
        }

        array_push($asistens,$this->days_in_report);

        return json_encode($asistens);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function getAbsencesByGroup($id_grupo)
    {
        $grupoModel = TbDsGrupo::find($id_grupo);
        //$asistensModel = $grupoModel->getAsistencias()->get();
        $asistens = array();

        // Captura de la primer y ultima columna -------------------
        $this->days_in_report['inicio'] = $grupoModel->inicio_dia_uno;

        $total_absences = DB::table('tb_ds_asistencias')
                ->select(DB::raw('count(*) as asistens_count'))
                ->where('grupo', $id_grupo)
                ->where('asistencia', 0)
                ->first();

        $this->days_in_report['total'] = $total_absences->asistens_count;
        

        for($nd = 0; $nd <= 29; $nd++){
            $this->days_in_report['dia_'.$nd] = DB::table('tb_ds_asistencias')
            ->select(DB::raw('count(*) as asistens_count'))
            ->where('grupo', $id_grupo)
            ->where('asistencia', 0)
            ->where('dia', $nd)
            ->first()->asistens_count;
        }

        array_push($asistens,$this->days_in_report);

        return json_encode($asistens);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function getSummaryByGroup($id_grupo)
    {
        $grupoModel = TbDsGrupo::find($id_grupo);
        //$asistensModel = $grupoModel->getAsistencias()->get();
        $summary = array();

        // Captura de la primer y ultima columna -------------------
        $this->days_in_report['inicio'] = $grupoModel->inicio_dia_uno;

        $total_summary_1 = DB::table('tb_ds_asistencias')
                ->select(DB::raw('count(*) as asistens_count'))
                ->where('grupo', $id_grupo)
                ->where('asistencia', 1)
                ->first();
                
        $total_summary_2 = DB::table('tb_ds_asistencias')
                ->select(DB::raw('count(*) as asistens_count'))
                ->where('grupo', $id_grupo)
                ->where('asistencia', 0)
                ->first();

        $this->days_in_report['total'] = (($total_summary_1->asistens_count) + ($total_summary_2->asistens_count));
        

        for($nd = 0; $nd <= 29; $nd++){
            $this->days_in_report['dia_'.$nd] = ((DB::table('tb_ds_asistencias')
            ->select(DB::raw('count(*) as asistens_count'))
            ->where('grupo', $id_grupo)
            ->where('asistencia', 1)
            ->where('dia', $nd)
            ->first()->asistens_count) + (DB::table('tb_ds_asistencias')
            ->select(DB::raw('count(*) as asistens_count'))
            ->where('grupo', $id_grupo)
            ->where('asistencia', 0)
            ->where('dia', $nd)
            ->first()->asistens_count));
        }

        array_push($summary,$this->days_in_report);

        return json_encode($summary);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getCapacitadores()
    {
        $capacitadores = TbDsCapacitador::all();

        return json_encode($capacitadores);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getSedes()
    {
        $sedes = Sede::all();

        return json_encode($sedes);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getPeriodos()
    {
        $periodos = TbDsPeriodo::all();

        return json_encode($periodos);
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function existGrupo($codigo_grupo = "")
    {
        $grupo = TbDsGrupo::withTrashed()->where("codigo", $codigo_grupo)->first();

        if($grupo){
            return 1;
        }else{
            return 0;
        }
    }
}
