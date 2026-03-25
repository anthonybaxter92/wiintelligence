/**
 * @author Antonio Baez
 * created on 17.12.2019
 */
(function () {
  'use strict';

  angular.module('wiIntelligence.modules.usuarios', [])
      .config(routeConfig);

  /** @ngInject */
  function routeConfig($stateProvider, $urlRouterProvider) {
    $stateProvider
        .state('usuarios', {
          url: '/usuarios',
          template : '<ui-view  autoscroll="true" autoscroll-body-top></ui-view>',
          abstract: true,
          controller: 'UsuariosModuleCtrl',
          title: 'Usuarios',
          sidebarMeta: {
            icon: 'ion-ios-people',
            order: 100,
          },
        })
        .state('usuarios.nuevo_usuario', {
          url: '/nuevo_usuario',
          templateUrl: 'main/admin-module-views/nuevo_usuario',
          title: 'Nuevo Usuario',
          sidebarMeta: {
            order: 0,
          },
        })
        .state('usuarios.lista_usuarios', {
          url: '/lista_usuario',
          templateUrl: 'main/admin-module-views/lista_usuarios',
          title: 'Lista Usuarios',
          sidebarMeta: {
            order: 1,
          },
        })
        .state('usuarios.detalle_detalle', {
          url: '/lista_usuario',
          templateUrl: 'main/admin-module-views/detalle_usuario',
          title: 'Usuario Detalle',
        });

    $urlRouterProvider.when('/usuarios','/usuarios/nuevo');
  }
})();