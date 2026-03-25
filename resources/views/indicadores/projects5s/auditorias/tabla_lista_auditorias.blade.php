
<div class="horizontal-scroll">
  <div class="form-group select-page-size-wrap ">
    <label>Filas por p&aacute;gina
      <select class="form-control selectpicker show-tick" title="Rows on page" selectpicker
              ng-model="auditorias_table.tamanioTablaListaAuditorias" ng-options="i for i in [5,10,15,20,25]">
      </select>
    </label>
  </div>

<table class="table table-hover table-condensed"
  st-table="auditorias_table.listaAuditorias"  st-safe-src="auditorias_table.listaA">
  <thead>
    <tr class="sortable " >
      <th st-sort="titulo">Titulo</th>
      <th st-sort="created_at">Fecha.Registro</th>
      <th scope="sp1">&nbsp;</th>
      <th scope="sp2">&nbsp;</th>
      <th scope="sp3">&nbsp;</th>
    </tr>
  </thead>
  <tbody>
    <tr ng-repeat="ad in auditorias_table.listaAuditorias" class="row-table">
      <td>@{{ad.titulo}}</td>
      <td>@{{ad.created_at}}</td>
      <td>
         <button type="button" class="btn btn-warning" ng-click="listaCategoria(ad.id)">
            Auditar
        </button>


      </td>
      <td>
        <button type="button" ng-if="user.id_perfil==3" class="btn btn-primary" id="btnProcesarInformacion" ng-click="resultadoDeEncuesta(ad.id,ad.Id_estado)">
            Procesar Información
            </button>
      </td>
      <td>
        <button type="button" ng-if="user.id_perfil==3" class="btn btn-danger" ng-click="eliminarAuditoria(ad.id)" >
            Eliminar
            </button>
          </td>
    </tr>
  </tbody>
  <tfoot>
    <tr>
      <td colspan="6" class="text-center">
        <div st-pagination="" st-items-by-page="auditorias_table.tamanioTablalistaAuditorias" st-displayed-pages="5">
        </div>
      </td>
    </tr>
  </tfoot>
</table>

<div ng-if="(auditorias_table.listaAuditorias.length == 0) && listaAuditorias_loaded" class="alert bg-warning text-center">
  <h4><i class="fa fa-exclamation-triangle"></i> No hay proyectos para mostrar</h4>
</div>
<div ng-if="(auditorias_table.listaAuditorias.length == 0) && !listaAuditorias_loaded" class="alert bg-info text-center">
  <h4><i class="fa fa-spinner fa-spin"></i> Cargando datos ...</h4>
</div>
</div>