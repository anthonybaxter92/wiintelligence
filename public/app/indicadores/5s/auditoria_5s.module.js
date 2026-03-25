/**
 * @author Antonio Baez
 * created on 5.12.2019
 */
(function () {
  'use strict';

  angular.module('wiIntelligence.indicador.auditoria_5s', [])
      .config(routeConfig);

  /** @ngInject */
  function routeConfig($stateProvider, $urlRouterProvider) {
    $stateProvider
        .state('auditoria_5s', {
          url: '/auditoria_5s',
          template : '<ui-view  autoscroll="true" autoscroll-body-top></ui-view>',
          abstract: true,
          controller: 'Auditoria5sModuleCtrl',
          title: 'Auditorias 5s',
          sidebarMeta: {
            icon: 'ion-ios-bookmarks-outline',
            order: 300,
          },
        })
        .state('auditoria_5s.crear', {
          url: '/crear',
          templateUrl: 'indicador/5sIndicador/crear_auditoria',
          title: 'Nueva Auditoria',
        })
      .state('auditoria_5s.listaCategorias', {
          url: '/listaCategorias',
          templateUrl: 'indicador/5sIndicador/listaCategorias',
          title: 'Lista de Categorias',
        })
        .state('auditoria_5s.listaPreguntas', {
          url: '/listadePreguntasYRespuestas',
          templateUrl: 'indicador/5sIndicador/listadePreguntasYRespuestas',
          title: 'Lista de Preguntas',
        })
        .state('auditoria_5s.Respuestas', {
          url: '/ResultadoDeAuditoria',
          templateUrl: 'indicador/5sIndicador/ResultadoDeAuditoria',
          title: 'Resultados de la Auditoria',
        })
        .state('auditoria_5s.auditorias', {
          url: '/auditorias',
          //templateUrl: 'indicador/5sIndicador/indicador5s',
          templateUrl: 'indicador/5sIndicador/lista_auditorias',
          title: 'Auditorias',
          sidebarMeta: {
            order: 1,
          },
        });

    $urlRouterProvider.when('/auditoria_5s','/auditoria_5s/auditorias');
  }

})();