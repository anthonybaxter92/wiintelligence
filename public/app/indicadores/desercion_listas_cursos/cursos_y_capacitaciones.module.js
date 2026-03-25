/**
 * @author Antonio Baez
 * created on 4.12.2019
 */
(function () {
  'use strict';

  angular.module('wiIntelligence.indicador.cursos_y_capacitaciones', [])
      .config(routeConfig);

  /** @ngInject */
  function routeConfig($stateProvider, $urlRouterProvider) {
    $stateProvider
        .state('cursos_y_capacitaciones', {
          url: '/cursos_y_capacitaciones',
          template : '<ui-view  autoscroll="true" autoscroll-body-top></ui-view>',
          abstract: true,
          controller: 'CursosYCapacitacionesModuleCtrl',
          title: 'Cursos y capacitaciones',
          sidebarMeta: {
            icon: 'ion-ios-list-outline',
            order: 200,
          },
        })
        .state('cursos_y_capacitaciones.cursos', {
          url: '/cursos',
          templateUrl: 'indicador/desercion/lista_cursos',
          title: 'Cursos',
          sidebarMeta: {
            order: 0,
          },
        })
        .state('cursos_y_capacitaciones.tomar_aistencia', {
          url: '/tomar_asistencia',
          templateUrl: 'indicador/desercion/lista_asistencias',
          title: 'Tomar Asistencia',
        });
      
    $urlRouterProvider.when('/cursos_y_capacitaciones','/cursos_y_capacitaciones/cursos');
  }
    
})();
