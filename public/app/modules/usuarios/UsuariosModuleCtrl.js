/**
 * @author Antonio Baez
 * created on 3.12.2019
 */
(function () {
  'use strict';

  angular.module('wiIntelligence.modules.usuarios')
      .controller('UsuariosModuleCtrl', UsuariosModuleCtrl);

  /** @ngInject */
  function UsuariosModuleCtrl($scope, $http, $filter, fileReader, $window, $location, $state, $uibModal, $timeout, editableOptions, editableThemes) {
      
      var vm = this;
      
    
  /* tabla usuarios ----------------------------------------------------------------------------------*/
      
      
      
    $scope.usuarios_table = {};
    $scope.usuarios_table.tamanioTablaListaUsuarios = 10;
    $scope.listaUsuarios_loaded = false;

    $scope.refreshTables = function(){
        $scope.getListaUsuarios().then(function(data) {
          $scope.usuarios_table.listaUsuarios = data;
          $scope.usuarios_table.listaU = data;
          $scope.listaUsuarios_loaded = true;
        });
    }
      
    $scope.getListaUsuarios = function(){
      return $http.get('main/admin-module-functions/usuarios_activos').then(function (response) {
          return response.data;
      });
    }
    
    $scope.refreshTables();
      
  /* New user ----------------------------------------------------------------------------------*/
    
    $scope.formNewUser={};

    //$scope.formUser.imageSrc = "";

    $scope.formNewUser.imageSrc = $filter('profilePicture')('picture');
    $scope.formNewUser.noPicture = true;

    $scope.removePicture = function () {
      //$scope.formNewUser.imageSrc = '';//$filter('appImage')('theme/no-photo.png');
        $scope.formNewUser.imageSrc = $filter('profilePicture')('picture');
      $scope.formNewUser.noPicture = true;
    };

    $scope.uploadPicture = function () {
      var fileInput = document.getElementById('uploadFile');
        $scope.formNewUser.noPicture = true;
        fileInput.click();
    };
      
    $scope.formNewUser.nickname_available = false;
      
    $scope.formNewUser.checkNickname = function (form){
        
        if(!form.inputUserNickname.$invalid){
            
            $http.get("main/admin-module-functions/exists_nickname/"+$scope.formNewUser.inputUserNickname).then(function (response) {
              $scope.formNewUser.nickname_available = response.data == 1 ? true : false;
            });
            
        }else{
            $scope.formNewUser.nickname_available = false;
        }
        
    };
      
    $scope.formNewUser.email_available = false;
    
      
    // Chek if email address exists
    $scope.formNewUser.checkEmail = function (form){
        
        if(!form.inputUserEmail.$invalid){
            
            $http.get("main/admin-module-functions/exists_email/"+$scope.formNewUser.inputUserEmail).then(function (response) {
              $scope.formNewUser.email_available = response.data == 1 ? true : false;
            });
            
        }else{
            $scope.formNewUser.email_available = false;
        }
        
    };
      
    $scope.selectedArea = {};
    //$scope.selectedArea.selected = "";
    $scope.standardArea = {};
    $scope.standardSelectAreas = [];
      
    $http.get("main/admin-module-functions/areas_activas").then(function (response) {
      $scope.standardSelectAreas = response.data;
    });
    
    $scope.selectedPais = {};
    $scope.standardPais = {};
    $scope.standardSelectPaises = [];
      
    //$http.get("http://158.69.241.104:2018/WebService.asmx/GetJsonPaisSGI").then(function (response) {
    $http.get("main/admin-module-functions/paises").then(function (response) {
      $scope.standardSelectPaises = response.data;
    });
      
    $scope.selectedSede = {};
    $scope.standardSede = {};
    $scope.standardSelectSedes = [];
      
    $scope.getSedes = function (item, model){
        //$http.get("158.69.241.104:2018/WebService,asmx/GetJson").then(function (response) {
        $http.get("main/admin-module-functions/sedes/"+model.in_idpais).then(function (response) {
          $scope.standardSelectSedes = response.data;
        });
    };
      
    $scope.selectedPuesto = {};
    $scope.standardPuesto = {};
    $scope.standardSelectPuestos = [];
      
    $http.get("main/admin-module-functions/puestos_activos").then(function (response) {
      $scope.standardSelectPuestos = response.data;
    });

    $scope.selectedPerfil = {};
    $scope.standardPerfil = {};
    $scope.standardSelectPerfiles = [];
      
    $http.get("main/admin-module-functions/perfiles_activos").then(function (response) {
      $scope.standardSelectPerfiles = response.data;
    });
    
    $scope.cancelAdd = function (){
        resetForm("usuarios.lista_usuarios");
    };
      
    $scope.saveUser = function(){
        
        $scope.sending = true;
        
        var formData = new FormData();
        
        formData.append("_token", document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        
        formData.append("nu_nombre", $scope.formNewUser.inputUserName); 
        formData.append("nu_apellido_paterno", $scope.formNewUser.inputUserApellidoP); 
        formData.append("nu_apellido_materno", $scope.formNewUser.inputUserApellidoM);
        
        formData.append("nu_email", $scope.formNewUser.inputUserEmail);
        formData.append("nu_nickname", $scope.formNewUser.inputUserNickname);
        formData.append("nu_password", $scope.formNewUser.inputUserPassword);
        
        formData.append("nu_area", $scope.selectedArea.selected.id); 
        formData.append("nu_pais", $scope.selectedPais.selected.in_idpais); 
        formData.append("nu_sede", $scope.selectedSede.selected.in_idcentro); 
        formData.append("nu_puesto", $scope.selectedPuesto.selected.id);
        formData.append("nu_perfil", $scope.selectedPerfil.selected.id);
        
        $http.post('main/admin-module-functions/save_new_user', formData, {
            transformRequest: angular.identity,
            headers: {'Content-Type': undefined}
        })
        .success(function (response) {
            console.log(response);
            $scope.sending = false;
            //$scope.refreshTables();
            getAlert('template/success_modal/Usuario agregado correctamente');
            resetForm("usuarios.nuevo_usuario");
        })
        .error(function (response) {
            console.log(response);
            $scope.sending = false;
            getAlert('template/danger_modal/Falla al guardar el usuario');
        });
    }
      
/* Detail user ----------------------------------------------------------------------------------*/
    
    $scope.formEditUser={};
     
    $scope.ue_selectedArea = {};
    $scope.ue_standardArea = {};
    $scope.ue_standardSelectAreas = [];
      
    $scope.ue_selectedPais = {};
    $scope.ue_standardPais = {};
    $scope.ue_standardSelectPaises = [];
      
    $scope.ue_selectedSede = {};
    $scope.ue_standardSede = {};
    $scope.ue_standardSelectSedes = [];
      
    $scope.ue_selectedPuesto = {};
    $scope.ue_standardPuesto = {};
    $scope.ue_standardSelectPuestos = [];
      
    $scope.ue_selectedPerfil = {};
    $scope.ue_standardPerfil = {};
    $scope.ue_standardSelectPerfiles = [];
    
    $scope.formEditUser.email_available = true;
      
    $scope.formEditUser.editUser = false;
      
    $scope.formEditUser.enableEdit = function (){
        $scope.formEditUser.editUser = true;
    };
      
    $scope.formEditUser.cancelEdit = function (){
        $scope.formEditUser.editUser = false;
    };
      
    $scope.detalleUsuario = function (id){
        
        $http.get("main/admin-module-functions/get_detail_user/"+id).then(function (response) {
            
            $scope.formEditUser.inputUserName = response.data.nombre;
            $scope.formEditUser.inputUserApellidoP = response.data.apellido_paterno;
            $scope.formEditUser.inputUserApellidoM = response.data.apellido_materno;
            $scope.formEditUser.inputUserNickname = response.data.username;
            $scope.formEditUser.inputUserEmail = response.data.email;
            $scope.formEditUser.inputUserArea = response.data.area;
            $scope.formEditUser.inputUserPuesto = response.data.puesto;
            $scope.formEditUser.inputUserPerfil = response.data.perfil;
            $scope.formEditUser.inputUserPais = response.data.pais;
            $scope.formEditUser.inputUserSede = response.data.sede;
            
            $scope.ue_selectedArea.selected = {id: response.data.us_area_id, name: response.data.us_area_name};
            $scope.ue_selectedPais.selected = {id: response.data.us_pais_id, vc_pais: response.data.us_pais_name};
            $scope.ue_selectedSede.selected = {id: response.data.us_sede_id, vc_centro: response.data.us_sede_name};
            $scope.ue_selectedPuesto.selected = {id: response.data.us_puesto_id, name: response.data.us_puesto_name};
            $scope.ue_selectedPerfil.selected = {id: response.data.us_perfil_id, name: response.data.us_perfil_name};
            
        });
        
        $state.go('usuarios.detalle_detalle');
    }
    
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