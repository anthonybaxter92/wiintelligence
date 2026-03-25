<div class="widgets">
<div class="row">
  	<div class="col-md-12">
  		<button type="button" ng-if="user.id_perfil==3" class="btn btn-primary btn-with-icon" ng-click="NewAdd()">
            <i class="ion-plus-round"></i>Nuevo Registro
        </button>
  	</div>
</div>
<br>
<div class="row">
	<div class="col-md-12">
		<div ba-panel ba-panel-title="Auditorias" ba-panel-class="with-scroll">
			<div include-with-scope="indicador/5sIndicador/tabla_lista_auditorias"></div>
		</div>
	</div>
</div>
</div>