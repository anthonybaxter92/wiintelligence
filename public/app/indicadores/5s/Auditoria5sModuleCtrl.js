/**
 * @author Antonio Baez
 * created on 5.12.2019
 */
(function () {
  'use strict';

  angular.module('wiIntelligence.indicador.auditoria_5s')
      .controller('Auditoria5sModuleCtrl', Auditoria5sModuleCtrl);

  /** @ngInject */
  function Auditoria5sModuleCtrl($scope, $http, $filter, $window, $location, $state, $uibModal, $timeout, editableOptions, editableThemes) {
    var vm = this;
    $scope.idaudit=0;
    $scope.cantRegistro=0;
    $scope.idcategory=0;
    $scope.contador=0;
    $scope.selectedOption = "";
      /* Tabla ---------------------------------------------------------------------- */
    $scope.getListaAuditorias = function(){
      return $http.get("indicador/5sIndicador/get_audits").then(function (response) {
          return response.data;
      });
    }
    $scope.getListaCategorias = function(){
        return $http.get("indicador/5sIndicador/jsonCategorias/"+$scope.idaudit).then(function (response) {
            return response.data;
       });
    }
    $scope.actualizarLista = function(){
        $scope.getListaCategorias().then(function(data) {
          $scope.auditoria.listaCategoria = data;
        });
    }
    $scope.refreshTables = function(){
        $scope.getListaAuditorias().then(function(data) {
          $scope.auditorias_table.listaAuditorias = data;
          $scope.auditorias_table.listaA = data;
          $scope.listaAuditorias_loaded = true;
        });
    }
    $scope.auditorias_table = {};
    //$scope.auditorias_table.listaAuditorias = [];
    //$scope.auditorias_table.listaA = [];
    $scope.auditorias_table.tamanioTablaListaAuditorias = 10;
    $scope.listaAuditorias_loaded = false;
    $scope.refreshTables();
    $scope.actualizarLista();
    $scope.cancelAdd = function (){
        resetForm("auditoria_5s.auditorias");
    };
    $scope.NewAdd = function (){
      $http.get("indicador/5sIndicador/JsonServiceWebMediciones").then(function (response) {
        $scope.auditoria.listaMediciones =JSON.parse(response.data);
        //console.log(response.data);
      });
      $http.get("indicador/5sIndicador/JsonServiceWebPeriodo").then(function (response) {
          $scope.auditoria.listaPeriodo =JSON.parse(response.data);
      });
      $http.get("indicador/5sIndicador/JsonServiceWebCampanas").then(function (response) {
          $scope.auditoria.listaCampanas =JSON.parse(response.data);
      });
      resetForm("auditoria_5s.crear");
    };

    $scope.listaCategoria = function (id){
      $scope.idaudit=id;
      $http.get("indicador/5sIndicador/jsonCategorias/"+id).then(function (response) {
          $scope.auditoria.listaCategoria = response.data;
      });
      resetForm("auditoria_5s.listaCategorias");
    };

    $scope.EnviarResultadoFinales=function(idAudit,totPtsObtenido,ptsMaxObtener){
      //Metodo final para acutalizar la auditoria
      $http.post("indicador/5sIndicador/actualizarAuditoria/"+idAudit+"/"+totPtsObtenido+"/"+ptsMaxObtener).then(function (response) {
        console.log("<=============")
        console.log(response.data);
        console.log("=============>")
      });
      $scope.refreshTables();
      getAlert('template/success_modal/Auditoria Finalizada correctamente');
      resetForm("auditoria_5s.auditorias");
    }
    $scope.eliminarAuditoria=function(idAudit){
        swal({
          title: "Estas seguro(a)?",
          text: "La Información de la auditoria se eliminara.",
          type: "warning",
          showCancelButton: true,
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Si,Eliminar!",
          cancelButtonText: "No,Cancelar",
          closeOnConfirm: false
        },
        function(isConfirm){
          if(isConfirm){
            $http.post("indicador/5sIndicador/eliminarAuditoria/"+idAudit).then(function (response) {
            });
            swal.close();
            $scope.refreshTables();
            getAlert('template/success_modal/Auditoria Eliminada correctamente');
            resetForm("auditoria_5s.auditorias");
          }
        });
    }
    $scope.formularioEncuesta = function (idAudit,idcategory){
      $scope.idcategory=idcategory;
      $http.get("indicador/5sIndicador/listadePreguntas/"+idcategory+"/"+idAudit).then(function (response) {
          $scope.auditoria.listaPreguntasYRespuestas = response.data;
          $scope.cantRegistro=response.data.length;
      });
      resetForm("auditoria_5s.listaPreguntas");
    }
    $scope.Id_estado=0;
    $scope.resultadoDeEncuesta = function (idAudit,idEstado){
    $scope.idaudit=idAudit;
    $scope.idEstado=idEstado;
    $http.get("indicador/5sIndicador/json_resultado_inventario/"+idAudit).then(function (response) {
          $scope.auditoria.ResultadoRespuesta = response.data;
          $scope.cantRegistro=response.data.length;
    });
    $http.get("indicador/5sIndicador/json_resultado_inventario_totales/"+idAudit).then(function (response2) {
          $scope.auditoria.ResultadoTotalRespuesta = response2.data;
    });
    $http.get("indicador/5sIndicador/json_resultado_inventario_totalesNA/"+idAudit).then(function (response3) {
          $scope.auditoria.ResultadoTotalRespuestaNA = response3.data;
    });
    $http.get("indicador/5sIndicador/json_resultado_inventario_p_y_NA/"+idAudit).then(function (response4) {
          $scope.auditoria.ResultadoInventario_pYna = response4.data;
    });
    $http.get("indicador/5sIndicador/json_obtener_valores_finales/"+idAudit).then(function (response4) {
          $scope.auditoria.json_obtener_valores_finales = response4.data;
    });
     resetForm("auditoria_5s.Respuestas");
    }
     $scope.progressFunction = function() {
         return $timeout(function() {}, 3000);
     };
  $scope.onselectPeriodo = function () {
    $http.get("indicador/5sIndicador/JsonServiceWebSubPeriodo/"+$scope.auditoria.inputidPeriodo+"/"+$scope.auditoria.inputidMedicion).then(function (response) {
        $scope.auditoria.listaSubPeriodo =JSON.parse(response.data);
    });
  };

   $scope.onselecCampana = function () {
     $http.get("indicador/5sIndicador/JsonServiceWebSubCampanas/"+$scope.auditoria.inputidcampana).then(function (response) {
        $scope.auditoria.listaSubCampanas =JSON.parse(response.data);
    });
  };

      /* Nuevo ------------------------------------------------------------ */
    $scope.auditoria = {};
    $scope.save = function ()
    {
        $scope.sending = true;
        var formData = new FormData();
        formData.append("_token", document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        //parametros enviados en el metodo post
        formData.append("titulo", $scope.auditoria.inputTitleName);
        formData.append("Id_indicador", $scope.auditoria.inputidMedicion);
        formData.append("Id_periodo", $scope.auditoria.inputidPeriodo);
        formData.append("Id_subperiodo", $scope.auditoria.inputidsubperiodo);
        formData.append("Id_campana", $scope.auditoria.inputidcampana);
        formData.append("Id_subcampana", $scope.auditoria.inputidsubcampana);


        $http.post('indicador/5sIndicador/store_new_audit', formData, {
              transformRequest: angular.identity,
              headers: {'Content-Type': undefined}
        })
        .success(function (response) {
          console.log(response);
            $scope.sending = false;
            $scope.refreshTables();
            getAlert('template/success_modal/Auditoria creada correctamente');
            resetForm("auditoria_5s.auditorias");
        })
        .error(function (response) {
            $scope.sending = false;
            getAlert('template/danger_modal/Falla al guardar');
        });
    }
    function resetForm(stateName) {
          if ($state.is(stateName)) {
              $state.reload();
          } else {
              $state.reload();
              $state.go(stateName);
          }
    }
    function getAlert(page, size)
    {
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