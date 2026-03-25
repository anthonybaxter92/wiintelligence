/**
 * @author Antonio Baez
 * created on 2.12.2019
 */
(function () {
  'use strict';

  angular.module('wiIntelligence.indicador.principal', [])
      .config(routeConfig);

  /** @ngInject */
  function routeConfig($stateProvider) {
    $stateProvider
        .state('principal', {
          url: '/principal',
          templateUrl: 'main/wellcome',
          title: 'Principal',
          sidebarMeta: {
            icon: 'ion-android-home',
            order: 0,
          },
        });
  }

})();
