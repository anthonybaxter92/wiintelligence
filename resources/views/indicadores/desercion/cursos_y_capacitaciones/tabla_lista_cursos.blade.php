<div class="horizontal-scroll">
  <div class="form-group select-page-size-wrap ">
    <label>Filas por p&aacute;gina
      <select class="form-control selectpicker show-tick" title="Rows on page" selectpicker
              ng-model="cursos_table.tamanioTablaListaCursos" ng-options="i for i in [5,10,15,20,25]">
      </select>
    </label>
  </div>
  <table class="table table-hover table-condensed" st-table="cursos_table.listaCursos" st-safe-src="cursos_table.listaC">
    <thead>
    <tr class="sortable ">
      <!--<th class="table-id" st-sort="id" st-sort-default="false">#</th>-->
      <th class="table-id" st-sort="codigo" st-sort-default="false">Grupo</th>
      <th st-sort="periodo">Periodo</th>
      <th st-sort="sede">Sede</th>
      <th st-sort="campana">Campaña</th>
      <th st-sort="turno">Turno</th>
      <th st-sort="capacitador">Capacitador</th>
      <th st-sort="acciones"> Acciones  </th>
    </tr>

    </thead>
    <tbody>
    <tr ng-repeat="lc in cursos_table.listaCursos" ng-click="" class="row-table">
      <td class="table-id">@{{lc.codigo}}</td>
      <td>@{{lc.periodo}}</td>
      <td>@{{lc.sede}}</td>
      <td>@{{lc.campana}}</td>
      <td>@{{lc.turno}}</td>
      <td>@{{lc.capacitador}}</td>
        <td>

        <div class="buttons">
            <button class="btn btn-primary editable-table-button btn-xs" ng-click="tomarAsitencias(lc.id, lc.codigo, lc.dias_avance_capacitacion)">Asistencia</button>
        </div>

        </td>
    </tr>
    </tbody>
    <tfoot>
    <tr>
      <td colspan="6" class="text-center">
        <div st-pagination="" st-items-by-page="cursos_table.tamanioTablaListaCursos" st-displayed-pages="5"></div>
      </td>
    </tr>
    </tfoot>
  </table>

    <div ng-if="(cursos_table.listaCursos.length == 0) && listaCursos_loaded" class="alert bg-warning text-center">
        <h4><i class="fa fa-exclamation-triangle"></i> Sin datos para mostrar</h4>
    </div>
    <div ng-if="(cursos_table.listaCursos.length == 0) && !listaCursos_loaded" class="alert bg-info text-center">
        <h4><i class="fa fa-spinner fa-spin"></i> Cargando datos ...</h4>
    </div>

</div>