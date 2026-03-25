/**
 * @author Antonio Baez
 * created on 8.12.2019
 */
(function () {
  'use strict';

  angular.module('wiIntelligence.indicador.capacitaciones')
      .controller('CapacitacionesModuleCtrl', CapacitacionesModuleCtrl);

  /** @ngInject */
  function CapacitacionesModuleCtrl($scope, $http, $filter, $window, $location, $state, $uibModal, $timeout, editableOptions, editableThemes) {
      
      var vm = this;
      
      /* New capacitacion ----------------------------------------------------------------------------------*/
      
        $scope.formNewCapacitacion={};
      
        $scope.formNewCapacitacion.inputCapacitacionConvocados = 0;
        $scope.formNewCapacitacion.inputCapacitacionDiasCapacitacion = 0;
      
        $scope.formNewCapacitacion.grupo_available = false;
      
        $scope.formNewCapacitacion.checkGrupo = function (form){

            if(!form.inputCapacitacionGrupo.$invalid){

                $http.get("indicador/desercion/exists_grupo/"+$scope.formNewCapacitacion.inputCapacitacionGrupo).then(function (response) {
                  $scope.formNewCapacitacion.grupo_available = response.data == 1 ? true : false;
                });

            }else{
                $scope.formNewCapacitacion.grupo_available = false;
            }

        };
  
        $scope.selectedCapacitador = {};
        $scope.standardCapacitador = {};
        $scope.standardSelectCapacitadores = [];

        $http.get("indicador/desercion/get_capacitadores").then(function (response) {
          $scope.standardSelectCapacitadores = response.data;
        });
      
        //$scope.formNewCapacitacion.dt = new Date();
        $scope.formNewCapacitacion.fecha_operaciones = new Date();
        $scope.formNewCapacitacion.fecha_dia_cero = new Date();
        $scope.formNewCapacitacion.fecha_dia_uno = new Date();
        $scope.formNewCapacitacion.fecha_final = new Date();
        $scope.open = open;
        $scope.opened = false;
        $scope.formats = ['dd-MMMM-yyyy', 'yyyy/MM/dd', 'dd.MM.yyyy', 'yyyy-MM-dd', 'shortDate'];
        $scope.format = $scope.formats[3];
        $scope.options = {
            dateDisabled: disabled,
            showWeeks: false
        };

        function open() {
            $scope.opened = true;
        }

        function disabled(data) {
            var date = data.date,
            mode = data.mode;
            return mode === 'day' && (date.getDay() === 0 || date.getDay() === 6);
        }
      
        $scope.disabled = undefined;
      
        $scope.selectedSede = {};
        $scope.standardSede = {};
        $scope.standardSelectSedes = [];
      
        $http.get("indicador/desercion/get_sedes").then(function (response) {
          $scope.standardSelectSedes = response.data;
        });
      
        $scope.selectedPeriodo = {};
        $scope.standardPeriodo = {};
        $scope.standardSelectPeriodos = [];
      
        $http.get("indicador/desercion/get_periodos").then(function (response) {
          $scope.standardSelectPeriodos = response.data;
        });
      
        $scope.selectedTurno = {};
        $scope.standardTurno = {};
        $scope.standardSelectTurnos = [
            {id: 1, name: 'Mañana'},
            {id: 2, name: 'Tarde'}
        ];
      
        //$scope.formNewCapacitacion.fecha_dia_uno = '-';
        //$scope.formNewCapacitacion.fecha_operaciones = '-';
      
      /*-----------------------------------------------------------------*/

        $scope.goBack = function (){
            window.history.back();
        };

        function resetForm(stateName) {
              if ($state.is(stateName)) {
                  $state.reload();
              } else {
                  $state.reload();
                  $state.go(stateName);
              }
          }

          function getAlert(page, size){
              $uibModal.open({
                  animation: true,
                  templateUrl: page,
                  size: size,
                  resolve: {
                  }
              });
          }
      
  }
    
})();