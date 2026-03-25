<div class="widgets">
<div class="row">
	<div class="col-md-12">
   <button type="button" class="btn btn-default btn-with-icon"
    	ng-click="cancelAdd()">
			<i class="ion-chevron-left"></i>Volver
   </button>
  </div>
</div>
<br>
<div class="row">
<div class="col-md-12">
  <div ba-panel
	  ba-panel-class="with-scroll">
  <div class="row">
    <ul class="todo-list">
      <li class="item in todoList" style="border:none;">
       <h4>Lista de Categorias</h4>
      <button type="button"  ng-click="actualizarLista()" style="float: right;" id="btnCategorias" class="btn btn-default">Cargar Las Categorias
      <i class="ion-arrow-down-b"></i>
      </button>
      </li>
    </ul>
    <div style="display:none;" id="divCatg">
    <ul class="todo-list" ng-repeat="ad in auditoria.listaCategoria">
      <li ng-if="ad.CantidadRegistro >0" class="item in todoList btn-success">
          @{{ ad.nombre }}
      </li>
      <li ng-if="ad.CantidadRegistro =='0'" class="item in todoList btn-warning"
        ng-click="formularioEncuesta(idaudit,ad.id)">
          @{{ ad.nombre }}
      </li>
    </ul>
</div>
</div>
</div>
</div>
</div>
<script type="text/javascript">
  $(document).on("click","#btnCategorias",function(){
    $("#divCatg").show("slide");
  })
</script>