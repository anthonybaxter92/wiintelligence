<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use URL;
use Auth;
use Socialite;
use App\Models\User;
use App\Models\Area;
use App\Models\Sede;
use App\Models\Puesto;
use App\Models\Perfil;
use wiIntelligence;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function get_nuevo_usuario_form()
    {
        return view('main.admin_views.users.nuevo_usuario');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function lista_usuarios()
    {   
        return view('main.admin_views.users.lista_usuarios');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function tabla_lista_usuarios()
    {   
        return view('main.admin_views.users.tabla_lista_usuarios');        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function main_save_new_user(Request $request)
    {
        User::create([
            'nombre' => $request->input('nu_nombre'),
            'apellido_paterno' => $request->input('nu_apellido_paterno'),
            'apellido_materno' => $request->input('nu_apellido_materno'),
            'username' => $request->input('nu_nickname'),
            'email' => $request->input('nu_email'),
            'password' => bcrypt($request->input('nu_password')),
            'id_area' => $request->input('nu_area'),
            'id_perfil' => $request->input('nu_perfil'),
            'id_puesto' => $request->input('nu_puesto'),
            'id_sede' => $request->input('nu_sede'),
            'id_pais' => $request->input('nu_pais')
        ]);

        return json_encode(["success"]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function get_users_active()
    {
        $users = array();

        $userModel = User::withTrashed()->get();

        foreach($userModel as $ur){
            array_push($users,[
                "id" => $ur->id,
                "nickname" => $ur->username,
                "nombre" => $ur->nombre." ".$ur->apellido_paterno." ".$ur->apellido_materno,
                "email" => $ur->email,
                "perfil" => $ur->getPerfilAssociated()->first()->nombre,
                "status" => $ur->deleteD_at == null ? 1:0
            ]);
        }
        return json_encode($users);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function get_areas_active()
    {
        $areas = array();

        $areaModel = Area::orderBy('nombre', 'asc')->get();
        
        foreach($areaModel as $am){
            array_push($areas,[
                "id" => $am->id,
                "name" => $am->nombre,
                ]);
        }
        
        return json_encode($areas);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function get_paises()
    {
        $cURLConnection = curl_init();

        curl_setopt($cURLConnection, CURLOPT_URL, 'http://158.69.241.104:2018/WebService.asmx/GetJsonPaisSGI');
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, true);

        $paisesList = curl_exec($cURLConnection);
        curl_close($cURLConnection);

        return $paisesList;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function get_sedes($id_pais)
    {
        $cURLConnection = curl_init();

        curl_setopt($cURLConnection, CURLOPT_URL, 'http://158.69.241.104:2018/WebService.asmx/GetJsonCentroSGI?id_pais='.$id_pais);
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, true);

        $sedesList = curl_exec($cURLConnection);
        curl_close($cURLConnection);

        return $sedesList;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function get_sedes_active()
    {
        $sedes = array();

        $sedeModel = Sede::orderBy('nombre', 'asc')->get();
        
        foreach($sedeModel as $sd){
            array_push($sedes,[
                "id" => $sd->id,
                "name" => $sd->nombre,
                ]);
        }
        
        return json_encode($sedes);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function get_puestos_active()
    {
        $puesto = array();

        $puestoModel = Puesto::orderBy('nombre', 'asc')->get();
        
        foreach($puestoModel as $pt){
            array_push($puesto,[
                "id" => $pt->id,
                "name" => $pt->nombre,
                ]);
        }
        
        return json_encode($puesto);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function get_perfiles_active()
    {
        $perfil = array();

        $perfilModel = Perfil::orderBy('nombre', 'asc')->get();
        
        foreach($perfilModel as $pf){
            array_push($perfil,[
                "id" => $pf->id,
                "name" => $pf->nombre,
                ]);
        }
        
        return json_encode($perfil);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function get_detalle_usuario_form()
    {
        return view('main.admin_views.users.detalle_usuario');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function main_get_detail_user($id_user)
    {
        $user = User::find($id_user);

        $user['area'] = $user->getAreaAssociated()->first()->nombre;
        $user['us_area_id'] = $user->getAreaAssociated()->first()->id;
        $user['us_area_name'] = $user->getAreaAssociated()->first()->nombre;
        $user['puesto'] = $user->getPuestoAssociated()->first()->nombre;
        $user['us_puesto_id'] = $user->id_puesto;
        $user['us_puesto_name'] = $user->getPuestoAssociated()->first()->nombre;
        $user['perfil'] = $user->getPerfilAssociated()->first()->nombre;
        $user['us_perfil_id'] = $user->id_perfil;
        $user['us_perfil_name'] = $user->getPerfilAssociated()->first()->nombre;

        $paises = json_decode(AdminController::get_paises());

        $found_key = array_search($user->id_pais, array_column($paises, 'in_idpais'));

        $user['pais'] = $paises[$found_key]->vc_pais;

        $user['us_pais_id'] = $paises[$found_key]->in_idpais;
        $user['us_pais_name'] = $paises[$found_key]->vc_pais;

        $sedes = json_decode(AdminController::get_sedes($paises[$found_key]->in_idpais));

        $found_key = array_search($user->id_sede, array_column($sedes, 'in_idcentro'));

        $user['sede'] = $sedes[$found_key]->vc_centro;

        $user['us_sede_id'] = $sedes[$found_key]->in_idcentro;
        $user['us_sede_name'] = $sedes[$found_key]->vc_centro;

        return json_encode($user);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function main_exist_email($email_address = "")
    {  
        $email = User::withTrashed()->where("email", $email_address)->first();

        if($email){
            return 1;
        }else{
            return 0;
        }
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function main_exist_email_2($id_user, $email_address = "")
    {   
        
        //echo(User::find($id_user)->email != $email_address);exit;
        //$email = User::withTrashed()->where("email", $email_address)->first();

        return !(User::find($id_user)->email == $email_address) && !(AdminController::main_exist_email($email_address)) ? 1 : 0;
    }

    /**
    * 
    *
    * @return \Illuminate\Http\Response
    */
   public function main_exist_username($username = "")
   {  
       $nickname = User::withTrashed()->where("username", $username)->first();

       if($nickname){
           return 1;
       }else{
           return 0;
       }
   }
}
