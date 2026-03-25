<?php

use Illuminate\Foundation\Inspiring;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->describe('Display an inspiring quote');

Artisan::command('mdy_ai', function () {
    $this->comment("Departamento de Automatización e Innovación");
    $this->comment("Antonio Báez      -  México");
    $this->comment("Gilmer Melgarejo  -  Perú");
})->describe('Display an MDY_AI information');