/**
 * @author Antonio Baez
 * created on 3.12.2019
 */
(function () {
  'use strict';

  angular.module('wiIntelligence.indicador.capacitaciones', [])
      .config(routeConfig);

  /** @ngInject */
  function routeConfig($stateProvider, $urlRouterProvider) {
    $stateProvider
        .state('capacitaciones', {
          url: '/capacitaciones',
          template : '<ui-view  autoscroll="true" autoscroll-body-top></ui-view>',
          abstract: true,
          controller: 'CapacitacionesModuleCtrl',
          title: 'Capacitaciones',
          sidebarMeta: {
            icon: 'ion-ios-list-outline',
            order: 400,
          },
        })
        .state('capacitaciones.nueva_capacitacion', {
          url: '/nueva_capacitacion',
          templateUrl: 'indicador/desercion/nueva_capacitacion',
          title: 'Nueva Capacitación',
          sidebarMeta: {
            order: 0,
          },
        })
        .state('capacitaciones.capaciaciones', {
          url: '/capaciaciones',
          templateUrl: 'indicador/desercion/capaciaciones',
          title: 'Capacitaciones',
          sidebarMeta: {
            order: 1,
          },
        });

    $urlRouterProvider.when('/capacitaciones','/capacitaciones/capaciaciones');
  }
})();