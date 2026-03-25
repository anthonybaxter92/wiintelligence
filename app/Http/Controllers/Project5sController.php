<?php

namespace App\Http\Controllers;

use App\Models\Categorias;
use App\Models\Preguntas;
use App\Models\Tb5sCabecera;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Create5sIndicadorRequest;
use DB;
use DateTime;
use Auth;
use GuzzleHttp\Client;
use Carbon\Carbon;
class Project5sController extends Controller
{
    public function JsonServiceWebMediciones()
    {
        $client = new \GuzzleHttp\Client();
        $res = $client->request('GET', 'http://158.69.241.104:2018/WebService.asmx/GetJsonMedicionesSGI');
        //return  response()->json(['data' => $res->getBody()->getContents()]);
        $dt=response()->json($res->getBody()->getContents());
        return $dt;
    }

    public function lista()
    {
        $data=DB::table('tb_indicador5s_cabecera')
                ->select('tb_indicador5s_cabecera.id','indicador.nombre','sede.nombre as vc_sede','tb_indicador5s_cabecera.created_at','tb_indicador5s_cabecera.Id_estado','tb_indicador5s_cabecera.titulo')
                ->join('indicador', 'tb_indicador5s_cabecera.Id_indicador', '=', 'indicador.id')
                ->join('sede', 'tb_indicador5s_cabecera.Id_sede', '=', 'sede.id')
                ->where('tb_indicador5s_cabecera.Id_estado','<>','0')
                ->orderBy('tb_indicador5s_cabecera.id', 'desc')
                ->get();
        return view('indicadores.projects5s.lista',compact('data'));
    }
    public function obtener_datos_inventario(Request $request)
    {
        return DB::select("call usp_listar_resultado_auditoria(?)",array($request->codAudit));
    }
    public function create()
    {
        return view('indicadores.projects5s.create');
    }

    public function JsonServiceWebPeriodo()
    {
        $client = new \GuzzleHttp\Client();
        $res = $client->request('GET', 'http://158.69.241.104:2018/WebService.asmx/GetJsonPeridoSGI');
        $dt=response()->json($res->getBody()->getContents());
        return $dt;
    }

    public function show($category,$audit)
    {
       if(!empty($category))
        {
            $data=DB::table('tb_preguntas')
            ->select('id','nombre','Id_categoria' )
            ->where('Id_categoria',$category)
            ->get();
        }
       return view('indicadores.projects5s.frmEvaluacion',
        [
            'data'=>$data,
            'category'=>$category,
            'audit'=>$audit
        ]);
    }
    public function guardarAuditoria(Create5sIndicadorRequest $request)
    {
        //Validamos los campos obligatorios
        $fields=request()->validate([
               'titulo' => 'required'
        ]);;
        //Insertamos a la base de datos
        $id = DB::table('tb_indicador5s_cabecera')->insertGetId([
                'Id_indicador' => 1,
                'Id_sede' => 1,
                'titulo'=>request('titulo'),
                'Id_estado'=>1,
                'Id_usuarioCreador'=>1,
                'created_at'=>new DateTime('now')
        ]);
        //Se redirecciona a la vista principal
        return redirect()->route('indicadores.projects5s.lista')->with('msg','Auditoria creada correctamente');
    }
    public function guardarFormulario(Request $request)
    {
        //Convertimos la cadena de texto a JSON
        $data=json_decode($request->getContent(), true);
        try {
            //Insertamos directamente el arreglo al metodo
            DB::table('tb_indicador5s_detalle')->insert($data);
            $respuesta=1;
        } catch (Exception $e) {
            $respuesta=0;
        }
      return $respuesta;
    }
    public function actualizarAuditoria($idAudit,$totPtsObtn,$ptsMaxObtn)
    {
        $queryData=DB::table('tb_indicador5s_cabecera')
            ->select('Id_periodo','Id_subperiodo','Id_indicador','Id_sede','Id_campana','Id_Subcampana','Idpais')
            ->where('id',$idAudit)
            ->get();
           foreach ($queryData as $item) {
                $Id_periodo=$item->Id_periodo;
                $Id_subperiodo=$item->Id_subperiodo;
                $Id_indicador=$item->Id_indicador;
                $Id_sede=$item->Id_sede;
                $Id_campana=$item->Id_campana;
                $Id_subcampana=$item->Id_Subcampana;
                $Id_pais=$item->Idpais;
            }
            if($ptsMaxObtn<=0)
            {
                $porcentaje=0;
            }else{
                $porcentaje=($totPtsObtn/$ptsMaxObtn)*100;
            }
        $client = new \GuzzleHttp\Client();
        $res = $client->request('GET', 'http://158.69.241.104:2018/WebService.asmx/GetaddTableroSGI',
            [
                'query' =>
                [
                    'id_centro' => $Id_sede,
                    'id_subcampana' =>$Id_subcampana,
                    'id_medicion' =>$Id_indicador,
                    'in_idperiodo' =>$Id_periodo,
                    'vc_periodo' =>$Id_subperiodo,
                    'dc_numerador' =>$totPtsObtn,
                    'dc_denominador' =>$ptsMaxObtn
                ]
            ]);
        return DB::select("call usp_actualizar_Auditoria(?,?,?,?)",array(
                    $idAudit,
                    $totPtsObtn,
                    $ptsMaxObtn,
                    $porcentaje
        ));
        //$dt=response()->json($res->getBody()->getContents());
       /*return DB::select("call usp_actualizar_Auditoria(?,?,?,?)",array(
                    $idAudit,
                    $totPtsObtn,
                    $ptsMaxObtn,
                    $porcentaje
        ));*/
       /* try {
            if($ptsMaxObtn<=0)
            {
                $porcentaje=0;
            }else{
                $porcentaje=($totPtsObtn/$ptsMaxObtn)*100;
            }
        $client = new \GuzzleHttp\Client();
        $res = $client->request('POST', 'http://158.69.241.104:2018/WebService.asmx/GetaddTableroSGI',  [
                                    'query' => ['id_centro' =>$Id_sede,
                                                'id_subcampana'=>$Id_subcampana,
                                                'id_medicion'=>$Id_indicador,
                                                'in_year'=>2019,
                                                'in_idperiodo'=>$Id_periodo,
                                                'vc_periodo'=>$Id_subperiodo,
                                                'dc_numerador'=>$totPtsObtn,
                                                'dc_denomiador'=>$ptsMaxObtn
                                               ]
                                ]);
         //$dt=response()->json($res->getBody()->getContents());
        /*return DB::select("call usp_actualizar_Auditoria(?,?,?,?)",array(
                    $idAudit,
                    $totPtsObtn,
                    $ptsMaxObtn,
                    $porcentaje
        ));*/
       /* $respuesta=1;
        } catch (Exception $e) {
            $respuesta=0;
        }*/
    }
    public function delete($idAudit)
    {
        try {
            DB::select("call usp_eliminar_auditoria(?)",array($idAudit));
            $respuesta=1;
        } catch (Exception $e) {
            $respuesta=0;
        }
         //Se redirecciona a la vista principal
        return  $dt;
    }
    public function listaAuditorias()
    {
        return view('indicadores.projects5s.auditorias.lista_auditorias');
    }
    public function tablaListaAuditorias()
    {
        return view('indicadores.projects5s.auditorias.tabla_lista_auditorias');
    }
    public function getAudits()
    {
        $categories = array();
        $categoriesQuery = DB::table('tb_indicador5s_cabecera')
                            ->select('tb_indicador5s_cabecera.id','indicador.nombre','sede.nombre as vc_sede','tb_indicador5s_cabecera.created_at','tb_indicador5s_cabecera.Id_estado','tb_indicador5s_cabecera.titulo')
                            ->join('indicador', 'tb_indicador5s_cabecera.Id_indicador', '=', 'indicador.id')
                            ->join('sede', 'tb_indicador5s_cabecera.Id_sede', '=', 'sede.id')
                            ->where('tb_indicador5s_cabecera.Id_estado','<>','0')
                            ->orderBy('tb_indicador5s_cabecera.id', 'desc')
                            ->get();
        return json_encode($categoriesQuery);
    }
    public function json_resultado_inventario($idAudit)
    {
       $questions= DB::select("call usp_listar_resultado_auditoria(?)",array($idAudit));
       return json_encode($questions);
    }
    public function json_resultado_inventario_totales($idAudit)
    {
       $questions= DB::select("call usp_listar_resultado_finales(?)",array($idAudit));
       return json_encode($questions);
    }
    public function json_resultado_inventario_totalesNA($idAudit)
    {
       $questions= DB::select("call usp_listar_resultado_finales_NA(?)",array($idAudit));
       return json_encode($questions);
    }
    public function json_resultado_inventario_p_y_NA($idAudit)
    {
       $questions= DB::select("call usp_cargar_puntos_y_Na_obtenidos(?)",array($idAudit));
       return json_encode($questions);
    }
    public function json_obtener_valores_finales($idAudit)
    {
       $questions= DB::select("call usp_obtener_valores_finales(?)",array($idAudit));
       return json_encode($questions);
    }
    public function crearAuditoria()
    {
        return view('indicadores.projects5s.auditorias.crear_auditoria');
    }
    public function index(Request $request)
    {
      $questions = DB::table('tb_categorias')
                   ->select(DB::raw('tb_categorias.id, tb_categorias.nombre,
                                    (SELECT COUNT(*) FROM tb_indicador5s_detalle
                                    WHERE tb_indicador5s_detalle.Id_categoria = tb_categorias.id
                                    and tb_indicador5s_detalle.Id_cabIndicador=1) as CantidadRegistro')
                                    )
                   ->get();
    return view('indicadores.projects5s.auditorias.lista_categorias');
    }
    public function pruebasDatos($id)
    {
      $questions = DB::table('tb_categorias')
                   ->select(DB::raw('tb_categorias.id, tb_categorias.nombre,
                                    (SELECT COUNT(*) FROM tb_indicador5s_detalle
                                    WHERE tb_indicador5s_detalle.Id_categoria = tb_categorias.id
                                    and tb_indicador5s_detalle.Id_cabIndicador='.$id.') as CantidadRegistro')
                                    )
                   ->get();
         return json_encode($questions);
    }
    public function loadquestions($category,$audit)
    {
      $questions=DB::table('tb_preguntas')
            ->select('id','nombre','Id_categoria' )
            ->where('Id_categoria',$category)
            ->get();
         return json_encode($questions);
    }
    public function crearAuditoriaFormulario()
    {
        return view('indicadores.projects5s.auditorias.crear');
    }
    public function irViewFormularioPreguntasYRespuestas()
    {
        return view('indicadores.projects5s.auditorias.formEvaluacion');
    }
    public function irViewResultadoDelIndicador()
    {
        return view('indicadores.projects5s.auditorias.resultados_auditoria');
    }
    public function JsonServiceWebSubPeriodo($id_periodo,$id_medicion)
    {
        $client = new \GuzzleHttp\Client();
        $res = $client->request('GET', 'http://158.69.241.104:2018/WebService.asmx/GetJsonSubPeridoSGI',
                                    [
                                        'query' => [
                                            'id_periodo' =>$id_periodo,
                                            'id_centro' =>1,
                                            'id_medicion' =>$id_medicion
                                        ]
                                    ]);
        $dt=response()->json($res->getBody()->getContents());
        return $dt;
    }
    public function JsonServiceWebCampanas()
    {
        //Validar que la campana deberia traer el centro
        $client = new \GuzzleHttp\Client();
        $res = $client->request('GET', 'http://158.69.241.104:2018/WebService.asmx/GetJsonCampanasSGI',  [
                                    'query' => ['id_centro' => '1']
                                ]);
        $dt=response()->json($res->getBody()->getContents());
        return $dt;
    }

    public function JsonServiceWebSubCampanas($id_campana)
    {
        $client = new \GuzzleHttp\Client();
        $res = $client->request('GET', 'http://158.69.241.104:2018/WebService.asmx/GetJsonSubCampanasSGI',  [
                                    'query' => ['id_campana' =>$id_campana]
                                ]);
        $dt=response()->json($res->getBody()->getContents());
        return $dt;
    }
    public function saveNewAudit(Request $request)
    {
        $date = Carbon::now();
        //return $request->Id_subperiodo;
        $id = DB::table('tb_indicador5s_cabecera')->insertGetId([
                'titulo'=> $request->titulo,
                'Id_indicador'=>$request->Id_indicador,
                'Id_periodo'=>$request->Id_periodo,
                'Id_subperiodo'=>$request->Id_subperiodo,
                'Id_campana'=>$request->Id_campana,
                'Id_subcampana'=>$request->Id_subcampana,
                'created_at'=>$date,
                'Id_sede' =>1,
                'IdPais'=>1,
                'Id_estado'=>1,
                'Id_usuarioCreador'=>4,
          ]);
        return json_encode(["success"]);
    }
}