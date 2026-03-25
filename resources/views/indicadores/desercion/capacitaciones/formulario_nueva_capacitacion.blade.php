<form name="newCapacitacion" ng-submit="">
    
    <div class="row">
        <div class="col-md-3">
            <div class="form-group " ng-class="{'has-error': validCGN, 'has-warning': formNewCapacitacion.grupo_available}">
                <label for="inputCapacitacionGrupo">Grupo</label>
                
                <input type="text" class="form-control" id="inputCapacitacionGrupo" name="inputCapacitacionGrupo" ng-model="formNewCapacitacion.inputCapacitacionGrupo" placeholder="" ng-keyup="formNewCapacitacion.checkGrupo(newCapacitacion)" required>
                
                <span class="help-block sub-little-text" ng-show="validCGN=(newCapacitacion.inputCapacitacionGrupo.$dirty && newCapacitacion.inputCapacitacionGrupo.$invalid && newCapacitacion.inputCapacitacionGrupo.$error.required)">El Código de Grupo es requerido.</span>
                
                <span class="help-block sub-little-text" ng-show="formNewCapacitacion.grupo_available">El Código de Grupo ya existe.</span>
            </div>
            <div class="form-group ">
                <label for="grupo">Capacitador</label>
                <ui-select id="inputCapacitacionCapacitador" ng-model="selectedCapacitador.selected"
                   class="btn-group bootstrap-select form-control"
                   ng-disabled="false"
                   append-to-body="true"
                   search-enabled="true">
                  <ui-select-match placeholder="Seleccionar">
                    <span>@{{$select.selected.nombre}}</span>
                  </ui-select-match>
                  <ui-select-choices repeat="standardCapacitador in standardSelectCapacitadores | filter: $select.search">
                    <span ng-bind-html="standardCapacitador.nombre"></span>
                  </ui-select-choices>
                </ui-select>
            </div>
            <div class="form-group ">
                <label for="grupo">Fecha Final</label>
                <p class="input-group" ng-controller="CapacitacionesModuleCtrl">
                    <input id="inputCapacitacionFechaFinal" type="text" class="form-control" uib-datepicker-popup="@{{format}}" datepicker-options="options" ng-model="formNewCapacitacion.fecha_final" is-open="opened" ng-required="true" close-text="Close" alt-input-formats="altInputFormats" show-button-bar="false" readonly/>
                  <span class="input-group-btn">
                    <button type="button" class="btn btn-default" ng-click="open()"><i class="glyphicon glyphicon-calendar"></i></button>
                  </span>
                </p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group ">
                <label for="grupo">Sede</label>
                <ui-select id="inputCapacitacionSede" ng-model="selectedSede.selected"
                   class="btn-group bootstrap-select form-control"
                   ng-disabled="false"
                   append-to-body="true"
                   search-enabled="true">
                  <ui-select-match placeholder="Seleccionar">
                    <span>@{{$select.selected.nombre}}</span>
                  </ui-select-match>
                  <ui-select-choices repeat="standardSede in standardSelectSedes | filter: $select.search">
                    <span ng-bind-html="standardSede.nombre"></span>
                  </ui-select-choices>
                </ui-select>
            </div>
            <div class="form-group " ng-class="{'has-error': validCDC, 'has-warning': newCapacitacion.inputCapacitacionDiasCapacitacion.$error.number}">
                <label for="grupo">Dias Capacitación</label>
                <input type="number" class="form-control" id="inputCapacitacionDiasCapacitacion" name="inputCapacitacionDiasCapacitacion" ng-model="formNewCapacitacion.inputCapacitacionDiasCapacitacion" placeholder="" min="0" value="" required>
                <span class="help-block sub-little-text" ng-show="validCDC=(newCapacitacion.inputCapacitacionDiasCapacitacion.$dirty && newCapacitacion.inputCapacitacionDiasCapacitacion.$invalid && newCapacitacion.inputCapacitacionDiasCapacitacion.$error.required)">Los Dias de Capacitación es requerido.</span>
                <span class="help-block sub-little-text" ng-show="newCapacitacion.inputCapacitacionDiasCapacitacion.$error.number">Los Dias de Capacitación debe ser numerico</span>
            </div>
            <div class="form-group ">
                <label for="grupo">Fecha Operaciones</label>
                <p class="input-group" ng-controller="CapacitacionesModuleCtrl">
                    <input id="inputCapacitacionFechaOperaciones" type="text" class="form-control" uib-datepicker-popup="@{{format}}" datepicker-options="options" ng-model="formNewCapacitacion.fecha_operaciones" is-open="opened" ng-required="true" close-text="Close" alt-input-formats="altInputFormats" show-button-bar="false" readonly/>
                  <span class="input-group-btn">
                    <button type="button" class="btn btn-default" ng-click="open()"><i class="glyphicon glyphicon-calendar"></i></button>
                  </span>
                </p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group ">
                <label for="grupo">Periodo</label>
                <ui-select id="inputCapacitacionPeriodo" ng-model="selectedPeriodo.selected"
                   class="btn-group bootstrap-select form-control"
                   ng-disabled="false"
                   append-to-body="true"
                   search-enabled="true">
                  <ui-select-match placeholder="Seleccionar">
                    <span>@{{$select.selected.nombre}}</span>
                  </ui-select-match>
                  <ui-select-choices repeat="standardPeriodo in standardSelectPeriodos | filter: $select.search">
                    <span ng-bind-html="standardPeriodo.nombre"></span>
                  </ui-select-choices>
                </ui-select>
            </div>
            <div class="form-group ">
                <label for="grupo">Fecha Día Cero</label>
                <p class="input-group" ng-controller="CapacitacionesModuleCtrl">
                    <input id="inputCapacitacionFechaDiaCero" type="text" class="form-control" uib-datepicker-popup="@{{format}}" datepicker-options="options" ng-model="formNewCapacitacion.fecha_dia_cero" is-open="opened" ng-required="true" close-text="Close" alt-input-formats="altInputFormats" show-button-bar="false" readonly/>
                  <span class="input-group-btn">
                    <button type="button" class="btn btn-default" ng-click="open()"><i class="glyphicon glyphicon-calendar"></i></button>
                  </span>
                </p>
            </div>
            <div class="form-group " ng-class="{'has-error': validCRS, 'has-warning': newCapacitacion.inputCapacitacionConvocados.$error.number}">
                <label for="grupo">Convocados RyS</label>
                <input type="number" class="form-control" id="inputCapacitacionConvocados" name="inputCapacitacionConvocados" ng-model="formNewCapacitacion.inputCapacitacionConvocados" placeholder="" min="0" value="" required>
                <span class="help-block sub-little-text" ng-show="validCRS=(newCapacitacion.inputCapacitacionConvocados.$dirty && newCapacitacion.inputCapacitacionConvocados.$invalid && newCapacitacion.inputCapacitacionConvocados.$error.required)">Convocados RyS es requerido.</span>
                <span class="help-block sub-little-text" ng-show="newCapacitacion.inputCapacitacionConvocados.$error.number">Convocados RyS debe ser numerico</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group ">
                <label for="grupo">Turno</label>
                <ui-select id="inputCapacitacionTurno" ng-model="selectedTurno.selected"
                   class="btn-group bootstrap-select form-control"
                   ng-disabled="false"
                   append-to-body="true"
                   search-enabled="false">
                  <ui-select-match placeholder="Seleccionar">
                    <span>@{{$select.selected.name}}</span>
                  </ui-select-match>
                  <ui-select-choices repeat="standardTurno in standardSelectTurnos | filter: $select.search">
                    <span ng-bind-html="standardTurno.name"></span>
                  </ui-select-choices>
                </ui-select>
            </div>
            <div class="form-group ">
                <label for="grupo">Fecha Día 1</label>
                <p class="input-group" ng-controller="CapacitacionesModuleCtrl">
                    <input id="inputCapacitacionFechaDiaUno" type="text" class="form-control" uib-datepicker-popup="@{{format}}" datepicker-options="options" ng-model="formNewCapacitacion.fecha_dia_uno" is-open="opened" ng-required="true" close-text="Close" alt-input-formats="altInputFormats" show-button-bar="false" readonly/>
                  <span class="input-group-btn">
                    <button type="button" class="btn btn-default" ng-click="open()"><i class="glyphicon glyphicon-calendar"></i></button>
                  </span>
                </p>
            </div>
        </div>        
    </div>
    
    <h3 class="with-line"></h3>
    
    <div class="row">
        <div class="col-md-3">
            <div class="form-group " ng-class="{'has-error': validCDFT}">
                <label for="inputCapacitacionGrupo">Rango Disponibilidad Full Time</label>
                
                <input type="text" class="form-control" id="inputCapacitacionDisponibilidadFullTime" name="inputCapacitacionDisponibilidadFullTime" ng-model="formNewCapacitacion.inputCapacitacionDisponibilidadFullTime" placeholder="" required>
                
                <span class="help-block sub-little-text" ng-show="validCDFT=(newCapacitacion.inputCapacitacionDisponibilidadFullTime.$dirty && newCapacitacion.inputCapacitacionDisponibilidadFullTime.$invalid && newCapacitacion.inputCapacitacionDisponibilidadFullTime.$error.required)">Rango Disponibilidad Full Time es requerido.</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group " ng-class="{'has-error': validCDFT}">
                <label for="inputCapacitacionGrupo">Rango Disponibilidad Part Time</label>
                
                <input type="text" class="form-control" id="inputCapacitacionDisponibilidadPartTime" name="inputCapacitacionDisponibilidadPartTime" ng-model="formNewCapacitacion.inputCapacitacionDisponibilidadPartTime" placeholder="" required>
                
                <span class="help-block sub-little-text" ng-show="validCDFT=(newCapacitacion.inputCapacitacionDisponibilidadPartTime.$dirty && newCapacitacion.inputCapacitacionDisponibilidadPartTime.$invalid && newCapacitacion.inputCapacitacionDisponibilidadPartTime.$error.required)">Rango Disponibilidad Part Time es requerido.</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group ">
                <label>Participantes Full Time Inicio</label>
                <label class="form-control">@{{formNewCapacitacion.inputCapacitacionConvocados}}</label>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group ">
                <label>Participantes Part Time Inicio</label>
                <label class="form-control">@{{formNewCapacitacion.inputCapacitacionConvocados}}</label>
            </div>
        </div>
    </div>
    
</form>