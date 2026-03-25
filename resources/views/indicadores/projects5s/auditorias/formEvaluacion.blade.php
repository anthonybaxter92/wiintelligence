<div class="widgets">
<div class="row">
	<div class="col-md-12" ng-controller="Auditoria5sModuleCtrl">
   <button type="button" class="btn btn-default btn-with-icon"
    	ng-click="listaCategoria(idaudit)">
			<i class="ion-chevron-left"></i>Volver
   </button>
  </div>
</div>
<br>
<div class="row">
<div class="col-md-12">
<div ba-panel ba-panel-title="Formulario de respuestas"
  	  ba-panel-class="with-scroll" ng-controller="Auditoria5sModuleCtrl">
<input type="hidden" value="@{{idaudit}}" id="hdf_idAudit">
<input type="hidden" value="@{{idcategory}}" id="hdf_codCategory">
<table id="tbpreguntas" class="table table-bordered table-condensed" ng-repeat="ad in auditoria.listaPreguntasYRespuestas">
<tr ng-repeat="ad in auditoria.listaPreguntasYRespuestas">
  <tr>
    <td colspan="4" class="btn-primary">
       @{{ ad.nombre }}
    </td>
</tr>
<tr class="trrespuesta">
      <td><input type="radio" id="chklCumple" name="grp_@{{ ad.id }}" value="1">Cumple</td>
      <td><input type="radio" id="chklNoCumple" name="grp_@{{ ad.id }}" value="0">No Cumple</td>
      <td><input type="radio" id="chkNoAplica" name="grp_@{{ ad.id }}" value="-1">No Aplica</td>
      <td><textarea name="comentario" disabled="disabled"></textarea></td>
</tr>
</tr>
</table>
<table>
  <tr>
    <td><button id="btnGuardar" ng-if="cantRegistro >0" class="btn btn-primary" type="submit">Guardar</button></td>
    <td><button id="btnCancelar" class="btn btn-danger" ng-click="listaCategoria(idaudit)">Cancelar</button></td>
</tr>
</table>
<br/>
</div>
</div>
</div>
</div>
<script type="text/javascript">
 $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });
  //Validamos que si presionamos una opcion de tipo No aplica se habilite la caja de comentarios
  $(document).on("click","table tr input[type=radio]",function(e){
      var row=$(this).closest("tr");
      var value_checked=$(row).find("td input[type=radio]:checked").val();
      //Si se presiona opcion "No aplica"
      if(value_checked==-1)
      {
        //Se habilita el control de comentarios
        $(row).find("td textarea[name='comentario']").removeAttr("disabled");
      }else{
        //Se desabilita el control de comentarios
        $(row).find("td textarea[name='comentario']").attr("disabled","disabled");
        //Se Limpia el contenido del control de comentarios
        $(row).find("td textarea[name='comentario']").val("");
      }
  });

  $(document).on("click","#btnGuardar",function(e){

    var listaRespuestasCapturadas=[];
     //Cancela el evento
    e.preventDefault();
    //Recorremos todas las respuestas de la tabla
    var cantidad_preguntas=0;
    var cantidad_preguntas_marcadas=0;
    $('table tr.trrespuesta').each(function()
    {
       var control=$(this).find("input[type=radio]");
      var caja_texto=$(this).find("textarea[name='comentario']");
      cantidad_preguntas++;
      $(control).each(function ()
      {
        //Verificamos si marco alguna de las alternativas
        if($(this).is(':checked'))
        {
          cantidad_preguntas_marcadas++;
          var objRespuestas={};
          objRespuestas.Id_pregunta=$(this).attr("name").replace('grp_','').trim();
          objRespuestas.In_respuesta=$(this).val();
          objRespuestas.Id_categoria=$("#hdf_codCategory").val();
          objRespuestas.Id_cabIndicador= $("#hdf_idAudit").val();
          objRespuestas.comentario=caja_texto.val();
          objRespuestas.Id_estado=1;
          listaRespuestasCapturadas.push(objRespuestas);
        }
      });
    });
    if(cantidad_preguntas!=cantidad_preguntas_marcadas)
    {
      swal("","!!Verifique que todas las preguntas fueron marcadas.");
      return false;
    }
    swal({
        title: "Estas Seguro(a)?",
        text: "Verifique que la información que esta por guardar este correcto, \nSi esta correcto Proceder",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Si, Guardar",
        cancelButtonText: "No, Cancelar!",
        closeOnConfirm: false,
        closeOnCancel: false
      },
      function(isConfirm) {
        if (isConfirm) {
            $.ajax({
        type:'POST',
        url:'{{ url('auditLog') }}',
        data:JSON.stringify(listaRespuestasCapturadas),
        beforeSend:function()
        {
          $('h3').text("cargando la información");
        },
        success:function(data)
        {
            swal.close();
          if(parseInt(data)<=0)
          {
            swal("","Los datos no se guardaron :(");
          } else {
            location.href="#/auditoria_5s/listaCategorias";
          }
        }
      });
        } else {
          swal.close();
        }
      });
  });
</script>