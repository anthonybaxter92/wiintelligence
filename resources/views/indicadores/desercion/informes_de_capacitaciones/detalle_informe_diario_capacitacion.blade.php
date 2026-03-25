<div class="widgets">

  <div class="row">
    <div class="col-md-12">
      <div
          ba-panel
          ba-panel-title="Resumen de Estatus"
          ba-panel-class="with-scroll">
        <div ng-include="'indicador/desercion/formulario_detalle_informe_diario_capacitacion'"></div>
      </div>
      
    </div>
    
   <div class="col-md-12">
      <div ba-panel ba-panel-title="Programados" ba-panel-class="with-scroll ">
        <div include-with-scope="indicador/desercion/formulario_detalle_informe_diario_capacitacion_programados"></div>
      </div>
    </div>
      
    <div class="col-md-12">
      <div ba-panel ba-panel-title="Asistencias" ba-panel-class="with-scroll ">
        <div include-with-scope="indicador/desercion/formulario_detalle_informe_diario_capacitacion_asistencias"></div>
      </div>
    </div>
      
    <div class="col-md-12">
      <div ba-panel ba-panel-title="Faltas" ba-panel-class="with-scroll ">
        <div include-with-scope="indicador/desercion/formulario_detalle_informe_diario_capacitacion_faltas"></div>
      </div>
    </div>
  </div>

</div>