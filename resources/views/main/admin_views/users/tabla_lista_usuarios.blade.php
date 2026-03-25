
<div class="horizontal-scroll">
  <div class="form-group select-page-size-wrap ">
    <label>Filas por p&aacute;gina
      <select class="form-control selectpicker show-tick" title="Rows on page" selectpicker
              ng-model="usuarios_table.tamanioTablaListaUsuarios" ng-options="i for i in [5,10,15,20,25]">
      </select>
    </label>
  </div>
  <table class="table table-hover table-condensed" st-table="usuarios_table.listaUsuarios" st-safe-src="usuarios_table.listaU">
    <thead>
    <tr class="sortable ">
      <!--<th class="table-id" st-sort="id" st-sort-default="false">#</th>-->
      <th class="table-id" st-sort="codigo" st-sort-default="false">Usuario</th>
      <th st-sort="sede">Nombre</th>
      <th st-sort="campana">Email</th>
      <th st-sort="periodo">Perfil</th>
        <th st-sort="status">Status</th>
      <th st-sort="acciones">Acciones</th>
    </tr>

    </thead>
    <tbody>
    <tr ng-repeat="ur in usuarios_table.listaUsuarios" ng-click="" class="row-table">
      <td class="table-id">@{{ur.nickname}}</td>
      <td>@{{ur.nombre}}</td>
      <td>@{{ur.email}}</td>
      <td>@{{ur.perfil}}</td>
        <td>
            <button class="status-button btn btn-xs btn-success" ng-if="ur.status==1">Activo</button>
            <button class="status-button btn btn-xs btn-warning" ng-if="ur.status==0">Inactivo</button>
        </td>
        <td>
            <div class="buttons">
                <button class="btn btn-primary editable-table-button btn-xs" ng-click="detalleUsuario(ur.id)">Detalle</button>
            </div>
        </td>
    </tr>
    </tbody>
    <tfoot>
    <tr>
      <td colspan="6" class="text-center">
        <div st-pagination="" st-items-by-page="usuarios_table.tamanioTablaListaUsuarios" st-displayed-pages="5"></div>
      </td>
    </tr>
    </tfoot>
  </table>

    <div ng-if="(cursos_table.listaUsuarios.length == 0) && listaUsuarios_loaded" class="alert bg-warning text-center">
        <h4><i class="fa fa-exclamation-triangle"></i> Sin datos para mostrar</h4>
    </div>
    <div ng-if="(cursos_table.listaUsuarios.length == 0) && !listaUsuarios_loaded" class="alert bg-info text-center">
        <h4><i class="fa fa-spinner fa-spin"></i> Cargando datos ...</h4>
    </div>

</div>