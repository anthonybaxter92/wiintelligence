<style>
table tr {
  text-align:center;
}
table th {
  text-align:center;
}
</style>
<div class="widgets">

  <div class="row">
    <div class="col-md-12">
      <div
          ba-panel
          ba-panel-title="Resultado De La Auditoria"
          ba-panel-class="with-scroll" ng-controller="Auditoria5sModuleCtrl">
      <table class="table table-bordered" id="tb_informacion">
          <thead>
            <tr>
              <th>Categoría</th>
              <th colspan="3">Cumple con Registro Apoyo Visual</th>
              <th>Estado de Mamparas</th>
              <th>Estado de Escritorios / mesas</th>
              <th>Estado de Tapizado / Alfombrado</th>
              <th>Estado de Sillas</th>
              <th>Estado / Funcionamiento de los equipos tecnológicos</th>
              <th>Estado / Funcionamiento de las Instalaciones eléctricas, conectividad</th>
              <th>Estado / Funcionamiento de los servicios higiénicos</th>
              <th>Estado de Paredes / Viniles</th>
              <th>Estado de los Locker</th>
              <th>Limpieza adecuada</th>
              <th>Temperatura / Iluminación adecuada</th>
              <th>Herramientas de comunicación corporativa (Cuadros, murales, MDY TV)</th>
              <th>Otros</th>
              <th>Detalles del hallazgo</th>
            </tr>
            <tr>
              <th>&nbsp;</th>
              <th>Sí</th>
              <th>No</th>
              <th>NA</th>
            </tr>
          </thead>
          <tbody>
            <tr ng-repeat="ad in auditoria.ResultadoRespuesta">
              <td> @{{ad.nombre}}</td>
              <td ng-if="ad.column1 == 1">X</td>
              <td ng-if="ad.column1 == 1"></td>
              <td ng-if="ad.column1 == 1"></td>
              <td ng-if="ad.column1 == 0"></td>
              <td ng-if="ad.column1 == 0">X</td>
              <td ng-if="ad.column1 == 0"></td>
              <td ng-if="ad.column1 == -1"></td>
              <td ng-if="ad.column1 == -1"></td>
              <td ng-if="ad.column1 == -1">X</td>
              <td>@{{ad.column2}}</td>
              <td>@{{ad.column3}}</td>
              <td>@{{ad.column4}}</td>
              <td>@{{ad.column5}}</td>
              <td>@{{ad.column6}}</td>
              <td>@{{ad.column7}}</td>
              <td>@{{ad.column8}}</td>
              <td>@{{ad.column9}}</td>
              <td>@{{ad.column10}}</td>
              <td>@{{ad.column11}}</td>
              <td>@{{ad.column12}}</td>
              <td>@{{ad.column13}}</td>
              <td>@{{ad.column14}}</td>
              <td>&nbsp;</td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
               <td colspan="4">Puntaje Obtenido</td>
               <td ng-repeat="ad in auditoria.ResultadoTotalRespuesta">@{{ad.maxColumn2}}</td>
               <td ng-repeat="ad in auditoria.ResultadoTotalRespuesta">@{{ad.maxColumn3}}</td>
               <td ng-repeat="ad in auditoria.ResultadoTotalRespuesta">@{{ad.maxColumn4}}</td>
               <td ng-repeat="ad in auditoria.ResultadoTotalRespuesta">@{{ad.maxColumn5}}</td>
               <td ng-repeat="ad in auditoria.ResultadoTotalRespuesta">@{{ad.maxColumn6}}</td>
               <td ng-repeat="ad in auditoria.ResultadoTotalRespuesta">@{{ad.maxColumn7}}</td>
               <td ng-repeat="ad in auditoria.ResultadoTotalRespuesta">@{{ad.maxColumn8}}</td>
               <td ng-repeat="ad in auditoria.ResultadoTotalRespuesta">@{{ad.maxColumn9}}</td>
               <td ng-repeat="ad in auditoria.ResultadoTotalRespuesta">@{{ad.maxColumn10}}</td>
               <td ng-repeat="ad in auditoria.ResultadoTotalRespuesta">@{{ad.maxColumn11}}</td>
               <td ng-repeat="ad in auditoria.ResultadoTotalRespuesta">@{{ad.maxColumn12}}</td>
               <td ng-repeat="ad in auditoria.ResultadoTotalRespuesta">@{{ad.maxColumn13}}</td>
               <td ng-repeat="ad in auditoria.ResultadoTotalRespuesta">@{{ad.maxColumn14}}</td>
               <td>&nbsp;</td>
            </tr>
            <tr>
                <td colspan="4">Puntaje Máximo</td>
                 <td>@{{cantRegistro}}</td>
                 <td>@{{cantRegistro}}</td>
                 <td>@{{cantRegistro}}</td>
                 <td>@{{cantRegistro}}</td>
                 <td>@{{cantRegistro}}</td>
                 <td>@{{cantRegistro}}</td>
                 <td>@{{cantRegistro}}</td>
                 <td>@{{cantRegistro}}</td>
                 <td>@{{cantRegistro}}</td>
                 <td>@{{cantRegistro}}</td>
                 <td>@{{cantRegistro}}</td>
                 <td>@{{cantRegistro}}</td>
                 <td>@{{cantRegistro}}</td>
                  <td>&nbsp;</td>
            </tr>
            <tr>
             <td colspan="4">Cantidad  NA</td>
             <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{ad2.maxColumn2}}</td>
             <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{ad2.maxColumn3}}</td>
             <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{ad2.maxColumn4}}</td>
             <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{ad2.maxColumn5}}</td>
             <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{ad2.maxColumn6}}</td>
             <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{ad2.maxColumn7}}</td>
             <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{ad2.maxColumn8}}</td>
             <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{ad2.maxColumn9}}</td>
             <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{ad2.maxColumn10}}</td>
             <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{ad2.maxColumn11}}</td>
             <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{ad2.maxColumn12}}</td>
             <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{ad2.maxColumn13}}</td>
             <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{ad2.maxColumn14}}</td>
             <td>&nbsp;</td>
            </tr>
            <tr>
               <td colspan="4">Puntaje Máximo-NA</td>
               <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{cantRegistro-ad2.maxColumn2}}</td>
               <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{cantRegistro-ad2.maxColumn3}}</td>
               <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{cantRegistro-ad2.maxColumn4}}</td>
               <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{cantRegistro-ad2.maxColumn5}}</td>
               <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{cantRegistro-ad2.maxColumn6}}</td>
               <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{cantRegistro-ad2.maxColumn7}}</td>
               <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{cantRegistro-ad2.maxColumn8}}</td>
               <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{cantRegistro-ad2.maxColumn9}}</td>
               <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{cantRegistro-ad2.maxColumn10}}</td>
               <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{cantRegistro-ad2.maxColumn11}}</td>
               <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{cantRegistro-ad2.maxColumn12}}</td>
               <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{cantRegistro-ad2.maxColumn13}}</td>
               <td ng-repeat="ad2 in auditoria.ResultadoTotalRespuestaNA">@{{cantRegistro-ad2.maxColumn14}}</td>
               <td>&nbsp;</td>
            </tr>
            <tr>
              <td colspan="4">% Obtenido Bloque</td>
              <td ng-repeat="ad3 in auditoria.ResultadoInventario_pYna">@{{(ad3.puntosObtenidoColumn2/(cantRegistro-ad3.cantidadNAColumn2))*100 | number : 2 }}%</td>
              <td ng-repeat="ad3 in auditoria.ResultadoInventario_pYna">@{{(ad3.puntosObtenidoColumn3/(cantRegistro-ad3.cantidadNAColumn3))*100 | number : 2 }}%</td>
              <td ng-repeat="ad3 in auditoria.ResultadoInventario_pYna">@{{(ad3.puntosObtenidoColumn4/(cantRegistro-ad3.cantidadNAColumn4))*100 | number : 2 }}%</td>
              <td ng-repeat="ad3 in auditoria.ResultadoInventario_pYna">@{{(ad3.puntosObtenidoColumn5/(cantRegistro-ad3.cantidadNAColumn5))*100 | number : 2 }}%</td>
              <td ng-repeat="ad3 in auditoria.ResultadoInventario_pYna">@{{(ad3.puntosObtenidoColumn6/(cantRegistro-ad3.cantidadNAColumn6))*100 | number : 2 }}%</td>
              <td ng-repeat="ad3 in auditoria.ResultadoInventario_pYna">@{{(ad3.puntosObtenidoColumn7/(cantRegistro-ad3.cantidadNAColumn7))*100 | number : 2 }}%</td>
              <td ng-repeat="ad3 in auditoria.ResultadoInventario_pYna">@{{(ad3.puntosObtenidoColumn8/(cantRegistro-ad3.cantidadNAColumn8))*100 | number : 2 }}%</td>
              <td ng-repeat="ad3 in auditoria.ResultadoInventario_pYna">
                @{{(ad3.puntosObtenidoColumn9/(cantRegistro-ad3.cantidadNAColumn9))*100 | number : 2 }}%
              </td>
              <td ng-repeat="ad3 in auditoria.ResultadoInventario_pYna">@{{(ad3.puntosObtenidoColumn10/(cantRegistro-ad3.cantidadNAColumn10))*100 | number : 2 }}%</td>
              <td ng-repeat="ad3 in auditoria.ResultadoInventario_pYna">@{{(ad3.puntosObtenidoColumn11/(cantRegistro-ad3.cantidadNAColumn11))*100 | number : 2 }}%</td>
              <td ng-repeat="ad3 in auditoria.ResultadoInventario_pYna">@{{(ad3.puntosObtenidoColumn12/(cantRegistro-ad3.cantidadNAColumn12))*100 | number : 2 }}%</td>
              <td ng-repeat="ad3 in auditoria.ResultadoInventario_pYna">@{{(ad3.puntosObtenidoColumn13/(cantRegistro-ad3.cantidadNAColumn13))*100 | number : 2 }}%</td>
              <td ng-repeat="ad3 in auditoria.ResultadoInventario_pYna">@{{(ad3.puntosObtenidoColumn14/(cantRegistro-ad3.cantidadNAColumn14))*100 | number : 2}}%</td>
              <td>&nbsp;</td>
            </tr>
            <tr>
              <td colspan="4">Total Puntos Obtenidos</td>
              <td ng-repeat="ad4 in auditoria.json_obtener_valores_finales">@{{ ad4.total_obtenido }}</td>
            </tr>
            <tr>
               <td colspan="4">Puntos máximos a obtener</td>
               <td ng-repeat="ad4 in auditoria.json_obtener_valores_finales">@{{ ad4.pts_mx_a_obtener }}</td>
            </tr>
            <tr>
              <td colspan="4">Resultado</td>
              <td ng-if="ad4.pts_mx_a_obtener!=0" ng-repeat="ad4 in auditoria.json_obtener_valores_finales">
              @{{ (ad4.total_obtenido/ad4.pts_mx_a_obtener)*100  | number : 2 }}%</td>
              <td ng-if="ad4.pts_mx_a_obtener==0" ng-repeat="ad4 in auditoria.json_obtener_valores_finales">0%</td>
            </tr>
          </tfoot>
      </table>
    </div>
    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
        <button type="button"
        ng-if="idEstado==1"
        ng-repeat="ad4 in auditoria.json_obtener_valores_finales" class="btn btn-primary" id="btnFinalizarAuditoria" ng-click="EnviarResultadoFinales(idaudit,ad4.total_obtenido,ad4.pts_mx_a_obtener)">Finalizar Auditoria
        </button>
        <button type="button" class="btn btn-secondary" ng-click="cancelAdd()">Volver</button>
    </div>
  </div>
</div>