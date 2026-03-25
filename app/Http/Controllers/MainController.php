<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use URL;
use Auth;
use Socialite;
use App\Models\User;
use wiIntelligence;

class MainController extends Controller
{

    private $componets = array(
        't_backTop' => 'template/back_top',
        't_baSidebar' => 'template/ba_sidebar',
        't_baWizard' => 'template/ba_wizard',
        't_contentTo' => 'template/content_top',
        't_msgCenter' => 'template/msg_center',
        't_pageTop' => 'template/page_top',
        't_progressBarRound' => 'template/progress_bar_round'
     );

    /**
     * Display dashboard
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('main.main',[
            "components" => $this->getThemeComponets(),
            "user" => $this->getUserData(),
            "features" => $this->getFeatures()
        ]);
    }

    /**
     * Get a group of variables.
     *
     * @return \Illuminate\Http\Response
     */
    private function getThemeComponets()
    {
        $variables = "";
        // Se formate para que el cliente (Angular) las reconosca
        foreach($this->componets as $com => $c){
            $variables.=("theme.".$com."='".URL::to($c)."';");
        }

        return $variables;
    }

    /**
     * Get a group of variables.
     *
     * @return \Illuminate\Http\Response
     */
    private function getUserData()
    {
        $variables = "";

        $fields = array(
            "id" => Auth::user()->id,
            "name" => Auth::user()->nombre,
            "id_perfil" => Auth::user()->id_perfil,
            "apellido_paterno" => Auth::user()->apellido_paterno,
            "apellido_materno" => Auth::user()->apellido_materno,
            "remember_token" => Auth::user()->remember_token,
            "email" => Auth::user()->email,
            "password" => Auth::user()->password,
            "created_at" => Auth::user()->created_at,
            "updated_at" => Auth::user()->update_at,
            "deleted_at" => Auth::user()->delete_at,

            //extras
            "short_name" => explode(" ",Auth::user()->nombre)[0],
            "picture_name" => 'profile',
            "picture_ext" => 'jpg',
        );

        // Se formatea para que el framework del cliente (Angular) lo reconosca
        foreach($fields as $fie => $f){
            $variables.=("user.".$fie."='".$f."';");
        }

        return $variables;
    }

    /**
     * Get a group of variables.
     *
     * @return \Illuminate\Http\Response
     */
    private function getFeatures()
    {
        return wiIntelligence::getFeaturesAccordingProfile(Auth::user()->id);
    }

    /**
     *
     *
     * @return \Illuminate\Http\Response
     */
    public function mainView()
    {
        return view('main.wellcome');
    }
}
