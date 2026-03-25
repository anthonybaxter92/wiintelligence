'use strict';

 var app = angular.module('wiIntelligence', [
  'ngAnimate',
  'ui.bootstrap',
  'ui.sortable',
  'ui.router',
  'ui.select',
  'ngTouch',
  'toastr',
  'smart-table',
  "xeditable",
  'ui.slimscroll',
  'ngJsTree',
  'angular-progress-button-styles',

  'wiIntelligence.theme',
  //'wiIntelligence.pages',
  'wiIntelligence.modules',
  'wiIntelligence.indicador',
]);

app.run(function($rootScope) {
   
    $rootScope.theme = {};
    $rootScope.modules = {};
    $rootScope.indicador = {};
    
});