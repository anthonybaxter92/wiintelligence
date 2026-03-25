<?php
/**
 * Created by PP.
 * User: antoniobaez
 * Date: 02/12/19
 * Time: 4:23 PM
 */

namespace App\Classes;

use App\Models\User;
use App\Models\Ruta;
use Session;
use Hash;
use Html;
use File;
use Exception;
use Auth;
use DB;
use Mail;
use URL;

class wiIntelligence
{

    /**
     * Get site information
     *
     * @return String
     */
    public static function getSiteInformation()
    {
        return 'MDY wiIntelligence 2019';
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public static function getFeaturesAccordingProfile($id_user)
    { 
        $modules = "";
        $user = User::find($id_user);
        $profile = $user->getPerfilAssociated()->first();
        $rutes = $profile->getRutas()->get();

        //dd($rutes);
        foreach($rutes as $r){
            $modules .= $r->ruta.'-';
            //echo $r->ruta."<br/>";
        }
        //dd($modules);
        return $modules;
    }
}