<div class="vertical-scroll">
  <table class="table table-striped">
    <thead>
    <tr>
      <!--<th class="table-id">#</th>-->
      <th class="table-id">Nombre &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
      <th>Asistencia</th>
    </tr>
    </thead>
    <tbody>
    <tr ng-repeat="cv in convocados_table.listaAsistencias">
      <!--<td class="table-id">@{{cv.id}}</td>-->
      <td class="table-id">@{{cv.nombre}}</td>
      <td>
        <label class="checkbox-inline custom-checkbox nowrap">
            <input type="checkbox" id="convocado_asitencias" name="convocado_asitencias" ng-model="cv.asistencia">
            <!--<span ng-disabled="!cv.asitencia">Si</span>
            <span ng-disabled="cv.asitencia">No</span>-->
            <!--<span>@{{cv.asitencia}}</span>-->
            <span></span>
        </label>  
      </td>
    </tr>
    </tbody>
  </table>
    
    <div ng-if="(convocados_table.listaAsistencias.length == 0) && listaConvocados_loaded" class="alert bg-warning text-center">
        <h4><i class="fa fa-exclamation-triangle"></i> Sin convocados para mostrar</h4>
    </div>
    <div ng-if="(convocados_table.listaAsistencias.length == 0) && !listaConvocados_loaded" class="alert bg-info text-center">
        <h4><i class="fa fa-spinner fa-spin"></i> Cargando datos ...</h4>
    </div>
    
</div>