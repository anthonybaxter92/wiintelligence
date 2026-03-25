<form name="newAuditoria" ng-submit="save()">
    <div ng-show="sending">
        <div class="progress ng-scope">
          <div class="progress-bar progress-bar-primary progress-bar-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="40" style="width: 100%">
            <span class="sr-only">100% Complete (success)</span>
          </div>
        </div>
        <h2>Guardando ...</h2>
    </div>
    <div ng-if="!sending">
      <div class="row">
        <div class="col-md-12">
          <div class="input-group" ng-class="{'has-error': (auditoria.inputidMedicion.$dirty && auditoria.inputidMedicion.$invalid)}">
                <span class="input-group-addon input-group-addon-primary addon-left" id="basic-addon1">Medicion</span>
                <select  class="form-control" id="ddl_auditoria" name="inputidMedicion" ng-model="auditoria.inputidMedicion">
                    <option  ng-repeat="ad2 in auditoria.listaMediciones"
                            value="@{{ ad2.in_idmedicion }}">
                                   @{{ ad2.vc_medicion }}
                    </option>
                </select>
            </div>

            <div class="input-group" ng-class="{'has-error': (auditoria.inputidPeriodo.$dirty && auditoria.inputidPeriodo.$invalid)}">
                <span class="input-group-addon input-group-addon-primary addon-left" id="basic-addon1">Periodo</span>
                <select  class="form-control" id="ddl_periodo"  name="inputidPeriodo"
                  ng-change="onselectPeriodo()"
                  ng-model="auditoria.inputidPeriodo" required>
                  <option  ng-repeat="ad2 in auditoria.listaPeriodo"
                            value="@{{ ad2.in_idperiodo }}">
                                   @{{ ad2.vc_periodo }}
                  </option>
                </select>
            </div>

          <div class="input-group" ng-class="{'has-error': (auditoria.inputidsubperiodo.$dirty && auditoria.inputidsubperiodo.$invalid)}">
                <span class="input-group-addon input-group-addon-primary addon-left" id="basic-addon1">Sub Periodo</span>
                <select  class="form-control" id="ddl_Subperiodo" name="inputidsubperiodo" ng-model="auditoria.inputidsubperiodo">
                  <option  ng-repeat="ad in auditoria.listaSubPeriodo"
                            value="@{{ ad.in_detalleperiodo }}">
                                   @{{ ad.vc_fecha }}
                    </option>
                </select>
            </div>

            <div class="input-group" ng-class="{'has-error': (auditoria.inputidcampana.$dirty && auditoria.inputidcampana.$invalid)}">
                <span class="input-group-addon input-group-addon-primary addon-left" id="basic-addon1">Campaña</span>
                <select  class="form-control" id="ddl_campana" name="inputidcampana"
                ng-change="onselecCampana()"
                ng-model="auditoria.inputidcampana">
                    <option  ng-repeat="ad in auditoria.listaCampanas"
                            value="@{{ ad.in_idcampana }}">
                                   @{{ ad.vc_campana }}
                    </option>
                </select>
            </div>
              <div class="input-group" ng-class="{'has-error': (auditoria.inputidsubcampana.$dirty && auditoria.inputidsubcampana.$invalid)}">
                <span class="input-group-addon input-group-addon-primary addon-left" id="basic-addon1">Sub Campaña</span>
                <select  class="form-control" id="ddl_subcampana" name="inputidsubcampana" ng-model="auditoria.inputidsubcampana"
                 >
                  <option  ng-repeat="ad in auditoria.listaSubCampanas"
                            value="@{{ ad.in_idsubcampana }}">
                                   @{{ ad.vc_subcampana }}
                    </option>
                </select>
            </div>

            <div class="input-group" ng-class="{'has-error': (auditoria.inputTitleName.$dirty && auditoria.inputTitleName.$invalid)}">
                <span class="input-group-addon input-group-addon-primary addon-left" id="basic-addon1">Titulo</span>
                <input type="text" class="form-control" id="inputAreaName" name="inputTitleName" ng-model="auditoria.inputTitleName" placeholder="" required>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-4 col-xs-6">
            <button type="submit" class="btn btn-primary btn-with-icon" ng-disabled="(auditoria.inputTitleName.$dirty && auditoria.inputTitleName.$invalid)" id="btnGrabar">
                <i class="ion-plus-circled"></i>Agregar
            </button>
            <button type="button" class="btn btn-danger btn-with-icon" ng-click="cancelAdd()">
                <i class="ion-android-cancel"></i>Cancelar
            </button>
        </div>
    </div>
    </div>
</form>
<script type="text/javascript">
  $(document).on("click","#btnGrabar",function(){
    var str_msg="";
    var cant=0;
    var val_periodo=$("#ddl_periodo").val();
    var val_subperiodo=$("#ddl_Subperiodo").val();
    var val_medicion=$("#ddl_auditoria").val();
    var val_campana=$("#ddl_campana").val();
    var val_subcampana=$("#ddl_subcampana").val();

    if(val_periodo=="? undefined:undefined ?"){cant++;str_msg+="* Campo Periodo Obligatorio\n"};
    if(val_subperiodo=="? undefined:undefined ?"){cant++;str_msg+="* Campo Sub Periodo Obligatorio\n"};
    if(val_medicion=="? undefined:undefined ?"){cant++;str_msg+="* Campo Medicion Obligatorio\n"};
    if(val_campana=="? undefined:undefined ?"){cant++;str_msg+="* Campo Campaña Obligatorio\n"};
    if(val_subcampana=="? undefined:undefined ?"){cant++;str_msg+="* Campo Sub Campaña Obligatorio\n"};

    if(cant>0)
    {
      swal("",str_msg);
      return false;
    }else{
      return true;
    }
});
</script>