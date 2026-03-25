<form name="detailInformeDiarioCapacitacion" ng-submit="">
    
    <div class="row">
        <div class="col-md-3">
            <div class="form-group ">
                <label for="grupo">Grupo</label>
                <label class="form-control">@{{resumen.datosCapacitacion.grupo}}</label>
            </div>
            <div class="form-group ">
                <label for="grupo">Capacitador</label>
                <label class="form-control">@{{resumen.datosCapacitacion.capacitador}}</label>
            </div>
            <div class="form-group ">
                <label for="grupo">Fecha Operaciones</label>
                <label class="form-control">@{{resumen.datosCapacitacion.fecha_operaciones}}</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group ">
                <label for="grupo">Sede</label>
                <label class="form-control">@{{resumen.datosCapacitacion.sede}}</label>
            </div>
            <div class="form-group ">
                <label for="grupo">Fecha Día Cero</label>
                <label class="form-control">@{{resumen.datosCapacitacion.fecha_dia_cero}}</label>
            </div>
            
            <div class="form-group ">
                <label for="grupo">Convocados RyS</label>
                <label class="form-control">@{{resumen.datosCapacitacion.convocados_rys}}</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group ">
                <label for="grupo">Periodo</label>
                <label class="form-control">@{{resumen.datosCapacitacion.periodo}}</label>
            </div>
            <div class="form-group ">
                <label for="grupo">Fecha Día 1</label>
                <label class="form-control">@{{resumen.datosCapacitacion.fecha_dia_uno}}</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group ">
                <label for="grupo">Turno</label>
                <label class="form-control">@{{resumen.datosCapacitacion.turno}}</label>
            </div>
            <div class="form-group ">
                <label for="grupo">Fecha Final</label>
                <label class="form-control">@{{resumen.datosCapacitacion.fecha_final}}</label>
            </div>
        </div>
    </div>
    
    <h3 class="with-line"></h3>
    
    <div class="row">
        <div class="col-md-2">
            <div class="form-group ">
                <label for="grupo">Inicio dia cero</label>
                <label class="form-control">@{{resumen.datosCapacitacion.inicio_dia_cero}}</label>
            </div>
            <div class="form-group ">
                <label for="grupo">Inicio dia 1</label>
                <label class="form-control">@{{resumen.datosCapacitacion.inicio_dia_uno_at}}</label>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group ">
                <label for="grupo">Caida dia cero</label>
                <label class="form-control">@{{resumen.datosCapacitacion.caida_dia_cero}}</label>
            </div>
            <div class="form-group ">
                <label for="grupo">Caida dia uno</label>
                <label class="form-control">@{{resumen.datosCapacitacion.caida_dia_uno}}</label>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group ">
                <label for="grupo">Deserción dia cero</label>
                <label class="form-control">@{{resumen.datosCapacitacion.desercion_dia_cero}}</label>
            </div>
            <div class="form-group ">
                <label for="grupo">Deserción dia uno</label>
                <label class="form-control">@{{resumen.datosCapacitacion.desercion_dia_uno}}</label>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group ">
                <label for="grupo">Inicio dia uno</label>
                <label class="form-control">@{{resumen.datosCapacitacion.inicio_dia_uno}}</label>
            </div>
            <div class="form-group ">
                <label for="grupo">Deserción Global</label>
                <label class="form-control">@{{resumen.datosCapacitacion.desercion_global}}</label>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group ">
                <label for="grupo">Agregados</label>
                <label class="form-control">@{{resumen.datosCapacitacion.agregados}}</label>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group ">
                <label for="grupo">Traslados</label>
                <label class="form-control">@{{resumen.datosCapacitacion.traslados}}</label>
            </div>
        </div>
    </div>
    <h3 class="with-line"></h3>
    <div class="row">
        <div class="col-md-2">
            <div class="form-group ">
                <label for="grupo">Dias de Capacitación</label>
                <label class="form-control">@{{resumen.datosCapacitacion.dias_de_capacitacion}}</label>
            </div>
            <div class="form-group ">
                <label for="grupo">Faltas</label>
                <label class="form-control">@{{resumen.datosCapacitacion.faltas}}</label>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group ">
                <label for="grupo">Dias Avance Capacitacion</label>
                <label class="form-control">@{{resumen.datosCapacitacion.dias_avance_capacitacion}}</label>
            </div>
            <div class="form-group ">
                <label for="grupo">% ABS Grupo</label>
                <label class="form-control">@{{resumen.datosCapacitacion.abs_grupo}}</label>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group ">
                <label for="grupo">Progreso Capacitación</label>
                <label class="form-control">@{{resumen.datosCapacitacion.progreso_capacitacion}}</label>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group ">
                <label for="grupo">Participantes al Corte</label>
                <label class="form-control">@{{resumen.datosCapacitacion.participantes_al_corte}}</label>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group ">
                <label for="grupo">Programados</label>
                <label class="form-control">@{{resumen.datosCapacitacion.programados}}</label>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group ">
                <label for="grupo">Asistencias</label>
                <label class="form-control">@{{resumen.datosCapacitacion.asistencias}}</label>
            </div>
        </div>
    </div>
    <h3 class="with-line">Inicio de grupo</h3>
    <div class="row">
        <div class="col-md-3">
            <div class="form-group ">
                <label for="grupo">Rango Disponibilidad Full Time</label>
                <label class="form-control">@{{resumen.datosCapacitacion.rango_disponibilidad_full_time}}</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group ">
                <label for="grupo">Rango Disponibilidad Part Time</label>
                <label class="form-control">@{{resumen.datosCapacitacion.rango_disponibilidad_part_time}}</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group ">
                <label for="grupo">Participantes Full Time Inicio</label>
                <label class="form-control">@{{resumen.datosCapacitacion.participantes_full_time_inicio}}</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group ">
                <label for="grupo">Participantes Part Time Inicio</label>
                <label class="form-control">@{{resumen.datosCapacitacion.participantes_part_time_inicio}}</label>
            </div>
        </div>
    </div>
    <h3 class="with-line">Resolución de capacitaciones (Cierre)</h3>
    <div class="row">
        <div class="col-md-3">
            <div class="form-group ">
                <label for="grupo">Nº Ingresos (PROY)</label>
                <label class="form-control">@{{resumen.datosCapacitacion.n_ingresos_proy}}</label>
            </div>
            <div class="form-group ">
                <label for="grupo">Nº Reprobados</label>
                <label class="form-control">@{{resumen.datosCapacitacion.n_reprobados}}</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group ">
                <label for="grupo">Participantes Full Time Cierre</label>
                <label class="form-control">@{{resumen.datosCapacitacion.participantes_full_time_cierre}}</label>
            </div>
            <div class="form-group ">
                <label for="grupo">Efectividad Aprobación</label>
                <label class="form-control">@{{resumen.datosCapacitacion.efectividad_aprobacion}}</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group ">
                <label for="grupo">Participantes Part Time Cierre</label>
                <label class="form-control">@{{resumen.datosCapacitacion.participantes_part_time_cierre}}</label>
            </div>
            <div class="form-group ">
                <label for="grupo">Observación</label>
                <label class="form-control">@{{resumen.datosCapacitacion.observaciones}}</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group ">
                <label for="grupo">Nº Ingresos Operaciones</label>
                <label class="form-control">@{{resumen.datosCapacitacion.n_ingresos_operaciones}}</label>
            </div>
        </div>
    </div>
</form>