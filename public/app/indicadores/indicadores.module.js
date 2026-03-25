/**
 * @author Antonio Baez
 * created on 3.12.2019
 */
(function () {
  'use strict';

    // Get permission allowed to user

    var permissions_string = $("#features").val();
    var permisos = permissions_string.split("-");
    permisos.pop();
    console.log(permisos);

    var modulos = [
        'ui.router',
        //'wiIntelligence.indicador.principal',
    ];

    var modules = modulos.concat(permisos);

    angular.module('wiIntelligence.indicador', modules)
        .config(routeConfig);

    /** @ngInject */
    function routeConfig($urlRouterProvider, baSidebarServiceProvider) {
        $urlRouterProvider.otherwise('/principal');
    }

})();