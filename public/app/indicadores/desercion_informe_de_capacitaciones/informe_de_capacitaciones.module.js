/**
 * @author Antonio Baez
 * created on 8.12.2019
 */
(function () {
  'use strict';

  angular.module('wiIntelligence.indicador.informe_de_capacitaciones', [])
      .config(routeConfig);

  /** @ngInject */
  function routeConfig($stateProvider, $urlRouterProvider) {
    $stateProvider
        .state('informe_de_capacitaciones', {
          url: '/informe_de_capacitaciones',
          template : '<ui-view  autoscroll="true" autoscroll-body-top></ui-view>',
          abstract: true,
          controller: 'InformeDeCapacitacionesModuleCtrl',
          title: 'Informe de Capacitaciones',
          sidebarMeta: {
            icon: 'ion-ios-pie',
            order: 500,
          },
        })
        .state('informe_de_capacitaciones.reportes_de_capacitaciones', {
          url: '/reportes_de_capacitaciones',
          templateUrl: 'indicador/desercion/reportes_capacitaciones',
          title: 'Reportes',
          sidebarMeta: {
            order: 0,
          },
        })
        .state('informe_de_capacitaciones.detalle_informe_diario_capacitacion', {
          url: '/detalle_informe_diario_capacitacion',
          templateUrl: 'indicador/desercion/detalle_informe_diario_capacitacion',
          title: 'Reportes',
        });

    $urlRouterProvider.when('/informe_de_capacitaciones','/informe_de_capacitaciones/reportes_de_capacitaciones');
  }
})();