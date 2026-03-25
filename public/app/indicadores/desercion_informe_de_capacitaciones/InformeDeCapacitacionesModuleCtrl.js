/**
 * @author Antonio Baez
 * created on 11.12.2019
 */
(function () {
  'use strict';

  angular.module('wiIntelligence.indicador.informe_de_capacitaciones')
      .controller('InformeDeCapacitacionesModuleCtrl', InformeDeCapacitacionesModuleCtrl);

  /** @ngInject */
  function InformeDeCapacitacionesModuleCtrl($scope, $http, $filter, $window, $location, $state, $uibModal, $timeout, editableOptions, editableThemes) {
      
      var vm = this;
      
      /* Tabla Reportes Capacitaciones ---------------------------------------------------------------------- */
      
      $scope.getReportesCapacitaciones = function(){
        return $http.get("indicador/desercion/get_reports_of_courses").then(function (response) {
            return response.data;
        });
      }
      
      $scope.refreshTables = function(){  
          $scope.getReportesCapacitaciones().then(function(data) {
            $scope.reportes_capacitaciones_table.reportesCapacitaciones = data;
            $scope.reportes_capacitaciones_table.reportesC = data;
            $scope.reportesCapacitaciones_loaded = true;
          });          
      }
      
      $scope.reportes_capacitaciones_table = {};
      $scope.reportes_capacitaciones_table.tamanioTablaReportesCapacitaciones = 10;
      $scope.reportesCapacitaciones_loaded = false;
      
      $scope.refreshTables();
      
      /* Formulario Detalle Capacitacion ---------------------------------------------------------------------- */
      
      $scope.detalleCapacitacion_loaded = false;
      $scope.id_grupo = 0;
      $scope.resumen = {};
      
      $scope.detalleReporte = function(id_grupo){
          $scope.id_grupo = id_grupo;
         
         $http.get("indicador/desercion/get_summary/"+id_grupo).then(function (response) {
            $scope.resumen.datosCapacitacion = response.data;
             //console.log(response.data);
         });
          
         $http.get("indicador/desercion/get_asistens_by_group/"+id_grupo).then(function (response) {
            $scope.resumen.diasAsistencias = response.data;
             //console.log(response.data);
         });
          
         $http.get("indicador/desercion/get_absences_by_group/"+id_grupo).then(function (response) {
            $scope.resumen.diasFaltas = response.data;
             //console.log(response.data);
         });
          
         $http.get("indicador/desercion/get_summary_by_group/"+id_grupo).then(function (response) {
            $scope.resumen.diasProgramados = response.data;
             //console.log(response.data);
         });
          
          resetForm('informe_de_capacitaciones.detalle_informe_diario_capacitacion');
      };      
      
      /*-------------------------------------------------------------------------------------------- */
      
      $scope.progressFunction = function() {
           return $timeout(function() {}, 3000);
       };
      
      function resetForm(stateName) {
            if ($state.is(stateName)) {
                $state.reload();
            } else {
                $state.go(stateName);
            }
        }

        function getAlert(page, size){
            $uibModal.open({
                animation: true,
                templateUrl: page,
                size: size,
                resolve: {
                  /*items: function () {
                    return $scope.items;
                  }*/
                }
            });
        }

        function resetForm(stateName) {
            if ($state.is(stateName)) {
                $state.reload();
            } else {
                $state.go(stateName);
            }
        }
  
  }
    
})();