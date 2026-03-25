/**
 * @author Antonio Baez
 * created on 4.12.2019
 */
(function () {
  'use strict';

  angular.module('wiIntelligence.indicador.cursos_y_capacitaciones')
      .controller('CursosYCapacitacionesModuleCtrl', CursosYCapacitacionesModuleCtrl);

  /** @ngInject */
  function CursosYCapacitacionesModuleCtrl($scope, $http, $filter, $window, $location, $state, $uibModal, $timeout, editableOptions, editableThemes) {
      
      var vm = this;
      
      /* Tabla Capacitaciones ---------------------------------------------------------------------- */
      
      $scope.getListaCursos = function(){
        return $http.get("indicador/desercion/get_courses").then(function (response) {
            return response.data;
        });
      }
      
      $scope.refreshTables = function(){  
          $scope.getListaCursos().then(function(data) {
            $scope.cursos_table.listaCursos = data;
            $scope.cursos_table.listaC = data;
            $scope.listaCursos_loaded = true;
          });          
      }
      
      $scope.cursos_table = {};
      //$scope.cursos_table.listaCursos = [];
      //$scope.cursos_table.listaC = [];
      $scope.cursos_table.tamanioTablaListaCursos = 10;
      $scope.listaCursos_loaded = false;
      
      $scope.refreshTables();
      
      /* Tabla Capacitaciones ---------------------------------------------------------------------- */
      
      $scope.convocados_table = {};
      //$scope.convocados_table.tamanioTablaListaAsistencias= 10;
      $scope.listaConvocados_loaded = false;
      $scope.id_grupo = 0;
      $scope.codigo_grupo_tomar_asistencias_selecionado = " ";
      $scope.dias_avance_capacitacion_grupo_tomar_asistencias_selecionado = 0;
      
      $scope.tomarAsitencias = function(id, codigo, dias){
          
          $scope.id_grupo = id;
          
          $scope.codigo_grupo_tomar_asistencias_selecionado = codigo;
          
          $scope.dias_avance_capacitacion_grupo_tomar_asistencias_selecionado = dias;
          
          resetForm("cursos_y_capacitaciones.tomar_aistencia");
          
          $http.get("indicador/desercion/get_asistens/"+id).then(function (response) {
                $scope.convocados_table.listaAsistencias = response.data;
          });
      }
      
      /* Lista Asistencias ---------------------------------------------------------------------- */
      
      $scope.sendAsistens = function(){
       
          //console.log($scope.convocados_table.listaAsistencias);
          
          var formData = new FormData();

          formData.append("_token", document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
          formData.append("cu_asistens", JSON.stringify($scope.convocados_table.listaAsistencias));
          formData.append("cu_grupo", $scope.id_grupo);
          formData.append("cu_dia", $scope.dias_avance_capacitacion_grupo_tomar_asistencias_selecionado);
          
          $http.post('indicador/desercion/save_asistens', formData, {
            transformRequest: angular.identity,
            headers: {'Content-Type': undefined}
          })
          .success(function (response) {
            //alert('sent OK');
            //console.log(response);
            $scope.sending = false;
            getAlert('template/success_modal/Lista enviada correctamente');
            resetForm("cursos_y_capacitaciones.cursos");
            
          })
          .error(function (response) {
            //alert('error sending.');
            //console.log(response);
            $scope.sending = false;
            getAlert('template/danger_modal/Falla al enviar la lista');
          });
          
      }
      
      $scope.cancelSendAsistens = function(){
          resetForm("cursos_y_capacitaciones.cursos");
      }
      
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