<div class="widgets">

  <div class="row">
    
    <div class="col-lg-6 col-md-12">
      <div ba-panel ba-panel-title="Asistencia @{{ codigo_grupo_tomar_asistencias_selecionado }} dia @{{ dias_avance_capacitacion_grupo_tomar_asistencias_selecionado }}" ba-panel-class="with-scroll table-panel">
        <div include-with-scope="indicador/desercion/tabla_lista_asistencias"></div>
      </div>
    </div>
    
    <div class="col-md-6">
        <div
          ba-panel
          ba-panel-title="Funciones"
          ba-panel-class="with-scroll">
        <div ng-include="'indicador/desercion/botones_lista_asistencias'"></div>
      </div>
    </div>  
    
  </div>

</div>