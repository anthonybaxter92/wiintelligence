/**
 * @author Antonio Baez
 * created on 3.12.2019
 */
(function () {
  'use strict';

  angular.module('wiIntelligence.indicador.desercion', [])
      .config(routeConfig);

  /** @ngInject */
  function routeConfig($stateProvider, $urlRouterProvider) {
    $stateProvider
        .state('desercion', {
          url: '/desercion',
          template : '<ui-view  autoscroll="true" autoscroll-body-top></ui-view>',
          abstract: true,
          controller: 'DesercionModuleCtrl',
          title: 'Desercion',
          sidebarMeta: {
            icon: 'ion-arrow-graph-down-right',
            order: 100,
          },
        })
        .state('desercion.informacion', {
          url: '/informacion',
          templateUrl: 'indicador/desercion/main',
          title: 'Información',
          sidebarMeta: {
            order: 0,
          },
        });

    $urlRouterProvider.when('/desercion','/desercion/informacion');
  }
})();