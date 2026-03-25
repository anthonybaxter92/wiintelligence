<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');
});*/

Auth::routes();

//Route::get('/home', 'HomeController@index')->name('home');

//Route::get('/login', 'MainController@login')->middleware('guest');

# Otras rutas
Route::post('auditLog','Project5sController@guardarFormulario')->name('projects5s.guardarFormulario');

# Rutas de Indicadores
Route::group(['middleware' => 'auth'], function(){
    
    //Route::get('/', 'HomeController@index')->name('home');

    // Home
    Route::get('/', 'MainController@index');

    // HTML Theme Blur Admin Template
    Route::group(['prefix' => 'template'], function () {
        
        Route::get('/back_top', 'View\TemplateController@backTop');
        Route::get('/ba_sidebar', 'View\TemplateController@baSidebar');
        Route::get('/ba_wizard', 'View\TemplateController@baWizard');
        Route::get('/content_top', 'View\TemplateController@contentTop');
        Route::get('/msg_center', 'View\TemplateController@msgCenter');
        Route::get('/page_top', 'View\TemplateController@pageTop');
        Route::get('/progress_bar_round', 'View\TemplateController@progressBarRound');

        // General Modals
        Route::get('/success_modal/{msg}', 'View\TemplateController@main_successModal');
        Route::get('/danger_modal/{msg}', 'View\TemplateController@main_dangerModal');

    });

    Route::group(['prefix' => 'main'], function () {
        
        Route::get('/wellcome', 'MainController@mainView');
    
        Route::group(['prefix' => 'admin-module-views'], function () {
            
            Route::get('/nuevo_usuario', 'AdminController@get_nuevo_usuario_form');
            Route::get('/detalle_usuario', 'AdminController@get_detalle_usuario_form');
            Route::get('/lista_usuarios', 'AdminController@lista_usuarios');
            Route::get('/tabla_lista_usuarios', 'AdminController@tabla_lista_usuarios');

        });

        Route::group(['prefix' => 'admin-module-functions'], function () {

            Route::get('/areas_activas', 'AdminController@get_areas_active');
            Route::get('/sedes_activas', 'AdminController@get_sedes_active');
            Route::get('/puestos_activos', 'AdminController@get_puestos_active');
            Route::get('/perfiles_activos', 'AdminController@get_perfiles_active');
            Route::get('/usuarios_activos', 'AdminController@get_users_active');

            Route::get('/paises', 'AdminController@get_paises');
            Route::get('/sedes/{id_pais}', 'AdminController@get_sedes');

            Route::post('/save_new_user', 'AdminController@main_save_new_user');
            Route::get('/get_detail_user/{id_user}', 'AdminController@main_get_detail_user');

            // Search if a email address exists
            Route::get('/exists_email/{email_address}', 'AdminController@main_exist_email');
            Route::get('/exists_email_id/{id_user}/{email_address}', 'AdminController@main_exist_email_2');
            // Search if a username address exists
            Route::get('/exists_nickname/{username}', 'AdminController@main_exist_username');

        });

    });

    Route::group(['prefix' => 'indicador'], function () {


        # Vistas y recursos de Deserción
        Route::group(['prefix' => '/desercion'], function () {
            
            Route::get('/main', 'DesercionController@index');

            /* Views -------------------------- */
            Route::get('/lista_cursos', 'DesercionController@listaCursos');
            Route::get('/tabla_lista_cursos', 'DesercionController@tablaListaCursos');
            Route::get('/lista_asistencias', 'DesercionController@listaAsistencias');
            Route::get('/tabla_lista_asistencias', 'DesercionController@tablaListaAsistencias');
            Route::get('/botones_lista_asistencias', 'DesercionController@botonesListaAsistencias');

            Route::get('/reportes', 'DesercionController@listaCursos');
            Route::get('/tabla_reportes', 'DesercionController@tablaListaCursos');
            //Route::get('/nueva_capacitacion', 'DesercionController@listaCursos');
            //Route::get('/formulario_nueva_capacitacion', 'DesercionController@tablaListaCursos');

            Route::get('/reportes_capacitaciones', 'DesercionController@reportesCapacitaciones');
            Route::get('/tabla_reportes_capacitaciones', 'DesercionController@tablaReportesCapacitaciones');

            Route::get('/reportes_capacitaciones', 'DesercionController@reportesCapacitaciones');
            Route::get('/tabla_reportes_capacitaciones', 'DesercionController@tablaReportesCapacitaciones');

            Route::get('/detalle_informe_diario_capacitacion', 'DesercionController@detalleInformeDiarioCapacitacion');
            Route::get('/formulario_detalle_informe_diario_capacitacion', 'DesercionController@formularioDetalleInformeDiarioCapacitacion');
            Route::get('/formulario_detalle_informe_diario_capacitacion_asistencias', 'DesercionController@formularioDetalleInformeDiarioCapacitacionAsistencias');
            Route::get('/formulario_detalle_informe_diario_capacitacion_faltas', 'DesercionController@formularioDetalleInformeDiarioCapacitacionFaltas');
            Route::get('/formulario_detalle_informe_diario_capacitacion_programados', 'DesercionController@formularioDetalleInformeDiarioCapacitacionProgramados');

            // Altas y bajas capacitaciones
            Route::get('/nueva_capacitacion', 'DesercionController@nuevaCapacitacion');
            Route::get('/formulario_nueva_capacitacion', 'DesercionController@formularioNuevaCapacitacion');
            
            /* Resources -------------------------- */
            Route::get('/get_courses', 'DesercionController@getCourses');
            Route::get('/get_asistens/{id_grupo}', 'DesercionController@getAsistens');
            Route::post('/save_asistens', 'DesercionController@saveAsistens');

            Route::get('/get_reports_of_courses', 'DesercionController@getReportsOfCourses');

            // Asistencias y faltas por grupo
            Route::get('/get_summary/{id_grupo}', 'DesercionController@getSummary');
            Route::get('/get_asistens_by_group/{id_grupo}', 'DesercionController@getAsistensByGroup');
            Route::get('/get_absences_by_group/{id_grupo}', 'DesercionController@getAbsencesByGroup');
            Route::get('/get_summary_by_group/{id_grupo}', 'DesercionController@getSummaryByGroup');

            Route::get('/get_capacitadores', 'DesercionController@getCapacitadores');
            Route::get('/get_sedes', 'DesercionController@getSedes');
            Route::get('/get_periodos', 'DesercionController@getPeriodos');
            Route::get('/exists_grupo/{codigo_grupo}', 'DesercionController@existGrupo');

        });

        # Vistas y recursos de 5s
        Route::group(['prefix' => '5sIndicador'], function () {
            
            Route::get('/indicador5s','Project5sController@lista')->name('projects5s.lista');
            Route::get('/indicador5s/Crear','Project5sController@create')->name('projects5s.create');
            Route::get('/indicador5s/categorias','Project5sController@index')->name('projects5s.index');

            Route::post('/indicador5s','Project5sController@guardarAuditoria')->name('projects5s.guardarAuditoria');
            Route::get('/indicador5s/{id}','Project5sController@delete')->name('projects5s.delete');
            Route::post('actualizarAuditoria/{idAudit}/{totPtsObtn}/{ptsMaxObtn}','Project5sController@actualizarAuditoria')->name('projects5s.actualizarAuditoria');

            Route::get('/json_resultado_inventario/{id}','Project5sController@json_resultado_inventario')->name('projects5s.json_resultado_inventario');
            Route::get('/json_resultado_inventario_p_y_NA/{id}','Project5sController@json_resultado_inventario_p_y_NA')->name('projects5s.json_resultado_inventario_p_y_NA');
            Route::get('/json_resultado_inventario_totales/{id}','Project5sController@json_resultado_inventario_totales')->name('projects5s.json_resultado_inventario_totales');
            Route::get('/json_resultado_inventario_totalesNA/{id}','Project5sController@json_resultado_inventario_totalesNA')->name('projects5s.json_resultado_inventario_totalesNA');
            Route::get('/json_obtener_valores_finales/{id}','Project5sController@json_obtener_valores_finales')->name('projects5s.json_obtener_valores_finales');
            /* Views -------------------------- */
            Route::get('/lista_auditorias', 'Project5sController@listaAuditorias');
            Route::get('/tabla_lista_auditorias', 'Project5sController@tablaListaAuditorias');
            Route::get('/crear_auditoria', 'Project5sController@crearAuditoria');
            Route::get('/crear', 'Project5sController@crearAuditoriaFormulario');
            /* Resources -------------------------- */
            Route::get('/get_audits', 'Project5sController@getAudits');
            Route::post('/store_new_audit', 'Project5sController@saveNewAudit');
            Route::get('/listaCategorias','Project5sController@index')->name('projects5s.index');
            Route::get('/listadePreguntas/{category}/{aud}','Project5sController@loadquestions')->name('projects5s.loadquestions');
            Route::post('/actualiz arAuditoria', 'Project5sController@actualizarAuditoria')->name('projects5s.actualizarAuditoria');
            Route::post('/eliminarAuditoria/{idAudit}', 'Project5sController@delete')->name('projects5s.delete');
            Route::get('/jsonCategorias/{id}','Project5sController@pruebasDatos')->name('projects5s.pruebasDatos');
            Route::get('/JsonRespuestas','Project5sController@JsonRespuestas')->name('projects5s.JsonRespuestas');
            Route::get('/JsonServiceWebPeriodo','Project5sController@JsonServiceWebPeriodo')->name('projects5s.JsonServiceWebPeriodo');
            Route::get('/JsonServiceWebSubPeriodo/{id_periodo}/{id_medicion}','Project5sController@JsonServiceWebSubPeriodo')->name('projects5s.JsonServiceWebSubPeriodo');
            Route::get('/JsonServiceWebCampanas','Project5sController@JsonServiceWebCampanas')->name('projects5s.JsonServiceWebCampanas');

            Route::get('/JsonServiceWebSubCampanas/{id_campana}','Project5sController@JsonServiceWebSubCampanas')->name('projects5s.JsonServiceWebSubCampanas');
            Route::get('/listadePreguntasYRespuestas','Project5sController@irViewFormularioPreguntasYRespuestas')->name('projects5s.irViewFormularioPreguntasYRespuestas');

            Route::get('/ResultadoDeAuditoria','Project5sController@irViewResultadoDelIndicador')->name('projects5s.irViewResultadoDelIndicador');

            Route::get('/JsonServiceWebMediciones','Project5sController@JsonServiceWebMediciones')->name('projects5s.irViewFormularioPreguntasYRespuestas');

        });

    });

});