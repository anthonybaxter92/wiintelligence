<?php

namespace App\Http\Controllers\View;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //return view('main.main');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function backTop()
    {
        return view('template.components.backTop');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function baSidebar()
    {
        return view('template.components.ba-sidebar');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function baWizard()
    {
        return view('template.components.baWizard');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function contentTop()
    {
        return view('template.components.contentTop');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function msgCenter()
    {
        return view('template.components.msgCenter');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function pageTop()
    {
        return view('template.components.pageTop');
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function progresBarRound()
    {
        return view('template.components.contentBarRound');
    }

    /**
     * Modal View Success
     *
     * @return \Illuminate\Http\Response
     */
    public function main_successModal($msg)
    {
        return view('template.components.successModal', ["msg" => $msg]);
    }

    /**
     * Modal View Danger
     *
     * @return \Illuminate\Http\Response
     */
    public function main_dangerModal($msg)
    {
        return view('template.components.dangerModal', ["msg" => $msg]);
    }
}
