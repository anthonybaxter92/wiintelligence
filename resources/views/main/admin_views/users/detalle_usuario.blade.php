<div ba-panel ba-panel-class="profile-page">
    
    <div class="row">
        <h3 class="with-line"></h3>
            <button type="button" class="btn btn-primary btn-with-icon save-profile" ng-click="goBack()">
              <i class="ion-arrow-return-left"></i>Regresar
            </button>
        <h3 class="with-line"></h3>
    </div>
    
    <uib-tabset active="$tabSetStatus.activeTab">
    
        <uib-tab heading="General">
            
            <div class="panel-content">
                <form name="detailUser" novalidate>

                    <div ng-show="sending">
                        <div class="progress ng-scope">
                          <div class="progress-bar progress-bar-primary progress-bar-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="40" style="width: 100%">
                            <span class="sr-only">100% Complete (success)</span>
                          </div>
                        </div>
                        <h2>Enviando datos ...</h2>
                    </div>

                    <div ng-if="!sending">
                        <h3 class="with-line">Informaci&oacute;n del Empleado</h3>

                        <!--div class="row">
                          <div class="col-md-6">
                            <div class="form-group row clearfix">
                              <label for="inputUserName" class="col-sm-3 control-label">Foto</label>

                              <div class="col-sm-9">
                                <div class="userpic">
                                  <div class="userpic-wrapper">
                                    <img id="inputUserPicture" src="@{{ formdetailUser.imageSrc }}" ng-click="uploadPicture()">
                                  </div>
                                  <a href class="change-userpic" ng-click="uploadPicture()" ng-if="(formdetailUser.noPicture)">Agrega Foto de Perfil</a>
                                  <input type="file" id="uploadFile" name="uploadFile" ng-show="false" ng-file-select="onFileSelect($files)" ng-model="formdetailUser.imageSrc" accept="image/*">
                                </div>
                              </div>

                            </div>
                          </div>
                          <div class="col-md-6"></div>
                        </div>-->

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row clearfix" ng-class="{'has-error': validIUN}">
                                  <label for="inputUserName" class="col-sm-3 control-label">Nombre(s)</label>

                                  <div class="col-sm-9">
                                      <div ng-if="!formEditUser.editUser">
                                          <label class="form-control">@{{formEditUser.inputUserName}}</label>
                                      </div>
                                      <div ng-if="formEditUser.editUser">
                                          <input type="text" class="form-control" id="inputUserName" name="inputUserName" ng-model="formEditUser.inputUserName" placeholder="" required>
                                      </div>
                                  </div>

                                    <div class="col-sm-9" ng-show="validIUN=(detailUser.inputUserName.$dirty && detailUser.inputUserName.$invalid)">
                                        <br>
                                        <span class="alert bg-danger" ng-show="detailUser.inputUserName.$error.required">El Nombre es requerido</span>
                                        <br><br>
                                    </div>
                                </div>
                                <div class="form-group row clearfix" ng-class="{'has-error': validIUAP}">
                                  <label for="inputUserApellidoP" class="col-sm-3 control-label">Apellido Paterno</label>

                                  <div class="col-sm-9">
                                      <div ng-if="!formEditUser.editUser">
                                          <label class="form-control">@{{formEditUser.inputUserApellidoP}}</label>
                                      </div>
                                      <div ng-if="formEditUser.editUser">
                                          <input type="text" class="form-control" id="inputUserApellidoP" name="inputUserApellidoP" ng-model="formEditUser.inputUserApellidoP" placeholder="" value="" required>
                                      </div>
                                  </div>

                                    <div class="col-sm-9" ng-show="validIUAP=(detailUser.inputUserApellidoP.$dirty && detailUser.inputUserApellidoP.$invalid)">
                                        <br>
                                        <span class="alert bg-danger" ng-show="detailUser.inputUserApellidoP.$error.required">El Apellido Paterno es requerido</span>
                                        <br><br>
                                    </div>
                                </div>
                                <div class="form-group row clearfix" ng-class="{'has-error': validIUAM}">
                                  <label for="inputUserApellidoM" class="col-sm-3 control-label">Apellido Materno</label>

                                  <div class="col-sm-9">
                                      <div ng-if="!formEditUser.editUser">
                                          <label class="form-control">@{{formEditUser.inputUserApellidoM}}</label>
                                      </div>
                                      <div ng-if="formEditUser.editUser">
                                          <input type="text" class="form-control" id="inputUserApellidoM"  name="inputUserApellidoM" ng-model="formEditUser.inputUserApellidoM" placeholder="" value="" required>
                                      </div>
                                  </div>

                                    <div class="col-sm-9" ng-show="validIUAM=(detailUser.inputUserApellidoM.$dirty && detailUser.inputUserApellidoM.$invalid)">
                                        <br>
                                        <span class="alert bg-danger" ng-show="detailUser.inputUserApellidoM.$error.required">El Apellido Materno es requerido</span>
                                        <br><br>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group row clearfix" ng-class="{'has-error': validIUN, 'has-warning': formdetailUser.nickname_available}">
                                  <label for="inputUserNickname" class="col-sm-3 control-label">Usuario</label>

                                  <div class="col-sm-9">
                                      <div>
                                          <label class="form-control">@{{formEditUser.inputUserNickname}}</label>
                                      </div>
                                    <!--<input type="text" class="form-control" id="inputUserNickname" name="inputUserNickname" ng-model="formEditUser.inputUserNickname" placeholder="" ng-keyup="formEditUser.checkNickname(detailUser)" required>-->
                                  </div>

                                    <div class="col-sm-9" ng-show="formEditUser.nickname_available">
                                        <br>
                                        <span class="alert bg-warning">El Nombre de Usuario ya existe</span>
                                        <br><br>
                                    </div>
                                    <div class="col-sm-9" ng-show="validIUN=(detailUser.inputUserNickname.$dirty && detailUser.inputUserNickname.$invalid)">
                                        <br>
                                        <span class="alert bg-danger" ng-show="detailUser.inputUserNickname.$error.required">El Nombre de Usuario es requerido</span>
                                        <br><br>
                                    </div>
                                </div>
                                <div class="form-group row clearfix" ng-class="{'has-error': validIUE, 'has-warning': formdetailUser.email_available}">
                                  <label for="inputUserEmail" class="col-sm-3 control-label">Email</label>

                                  <div class="col-sm-9">
                                      <div ng-if="!formEditUser.editUser">
                                          <label class="form-control">@{{formEditUser.inputUserEmail}}</label>
                                      </div>
                                      <div ng-if="formEditUser.editUser">
                                          <input type="email" class="form-control" id="inputUserEmail" name="inputUserEmail" ng-model="formEditUser.inputUserEmail" placeholder="" value="" ng-keyup="formEditUser.checkEmail(detailUser)" required>
                                      </div>
                                  </div>

                                    <div class="col-sm-9" ng-show="formdetailUser.email_available">
                                        <br>
                                        <span class="alert bg-warning">La direcci&oacute;n de correo electr&oacute;nico ya existe</span>
                                        <br><br>
                                    </div>
                                    <div class="col-sm-9" ng-show="validIUE=(detailUser.inputUserEmail.$dirty && detailUser.inputUserEmail.$invalid)">
                                        <br>
                                        <span class="alert bg-danger" ng-show="detailUser.inputUserEmail.$error.required">El Email es requerido</span>
                                        <span class="alert bg-danger" ng-show="detailUser.inputUserEmail.$error.email">El Email es invalido</span>
                                        <br><br>
                                    </div>
                                </div>
                                <div ng-if="formEditUser.editUser">
                                <div class="form-group row clearfix" ng-class="{'has-warning': validPE}">
                                  <label for="inputUserPassword" class="col-sm-3 control-label" >Contraseña </label>

                                  <div class="col-sm-9">
                                    <input type="password" class="form-control" id="inputUserPassword" name="inputUserPassword" ng-model="formdetailUser.inputUserPassword" >
                                  </div>
                                </div>
                                <div class="form-group row clearfix" ng-class="{'has-warning': validPE}">
                                  <label for="inputUserConfirmPassword" class="col-sm-3 control-label">Confirmar Contraseña</label>

                                  <div class="col-sm-9">
                                    <input type="password" class="form-control" id="inputUserConfirmPassword" name="inputUserConfirmPassword" ng-model="formdetailUser.inputUserConfirmPassword" >
                                  </div>
                                    <div class="col-sm-9" ng-show="detailUser.inputUserConfirmPassword.$dirty">
                                        <br>
                                        <span class="alert bg-warning" ng-show="validPE=(formdetailUser.inputUserPassword != formdetailUser.inputUserConfirmPassword)">Las contraseñas no coniciden</span>
                                        <br><br>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>

                        <h3 class="with-line">Informaci&oacute;n de Puesto</h3>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row clearfix">
                                  <label class="col-sm-3 control-label">&Aacute;rea</label>
                                  <div class="col-sm-9">
                                      <div ng-if="!formEditUser.editUser">
                                          <label class="form-control">@{{formEditUser.inputUserArea}}</label>
                                      </div>
                                      <div ng-if="formEditUser.editUser">
                                      <ui-select id="inputUserArea" ng-model="ue_selectedArea.selected"
                                       class="btn-group bootstrap-select form-control"
                                       ng-disabled="false"
                                       append-to-body="true"
                                       search-enabled="false">
                                      <ui-select-match placeholder="Seleccionar">
                                        <span>@{{$select.selected.name}}</span>
                                      </ui-select-match>
                                      <ui-select-choices repeat="standardArea in standardSelectAreas | filter: $select.search">
                                        <span ng-bind-html="standardArea.name"></span>
                                      </ui-select-choices>
                                      </ui-select>
                                      </div>
                                  </div>
                                </div>
                                <div class="form-group row clearfix">
                                  <label class="col-sm-3 control-label">País</label>
                                  <div class="col-sm-9">
                                      <div ng-if="!formEditUser.editUser">
                                          <label class="form-control">@{{formEditUser.inputUserPais}}</label>
                                      </div>
                                      <div ng-if="formEditUser.editUser">
                                      <ui-select id="inputUserPais" ng-model="ue_selectedPais.selected"
                                       class="btn-group bootstrap-select form-control"
                                       ng-disabled="false"
                                       append-to-body="true"
                                       search-enabled="false"
                                                 on-select="getSedes($item, $model)">
                                      <ui-select-match placeholder="Seleccionar">
                                        <span>@{{$select.selected.vc_pais}}</span>
                                      </ui-select-match>
                                      <ui-select-choices repeat="standardPais in standardSelectPaises | filter: $select.search">
                                        <span ng-bind-html="standardPais.vc_pais"></span>
                                      </ui-select-choices>
                                      </ui-select>
                                      </div>
                                  </div>
                                </div>
                                <div class="form-group row clearfix">
                                  <label class="col-sm-3 control-label">Sede</label>
                                  <div class="col-sm-9">
                                      <div ng-if="!formEditUser.editUser">
                                          <label class="form-control">@{{formEditUser.inputUserSede}}</label>
                                      </div>
                                      <div ng-if="formEditUser.editUser">
                                      <ui-select id="inputUserSede" ng-model="ue_selectedSede.selected"
                                       class="btn-group bootstrap-select form-control"
                                       ng-disabled="false"
                                       append-to-body="true"
                                       search-enabled="false">
                                      <ui-select-match placeholder="Seleccionar">
                                        <span>@{{$select.selected.vc_centro}}</span>
                                      </ui-select-match>
                                      <ui-select-choices repeat="standardSede in standardSelectSedes | filter: $select.search">
                                        <span ng-bind-html="standardSede.vc_centro"></span>
                                      </ui-select-choices>
                                      </ui-select>
                                      </div>
                                  </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group row clearfix">
                                  <label class="col-sm-3 control-label">Puesto</label>
                                  <div class="col-sm-9">
                                      <div ng-if="!formEditUser.editUser">
                                          <label class="form-control">@{{formEditUser.inputUserPuesto}}</label>
                                      </div>
                                      <div ng-if="formEditUser.editUser">
                                      <ui-select id="inputUserPuesto" ng-model="ue_selectedPuesto.selected"
                                       class="btn-group bootstrap-select form-control"
                                       ng-disabled="false"
                                       append-to-body="true"
                                       search-enabled="false">
                                      <ui-select-match placeholder="Seleccionar">
                                        <span>@{{$select.selected.name}}</span>
                                      </ui-select-match>
                                      <ui-select-choices repeat="standardPuesto in standardSelectPuestos | filter: $select.search">
                                        <span ng-bind-html="standardPuesto.name"></span>
                                      </ui-select-choices>
                                      </ui-select>
                                      </div>
                                  </div>
                                </div>
                                <div class="form-group row clearfix">
                                  <label class="col-sm-3 control-label">Perfil</label>
                                  <div class="col-sm-9">
                                      <div ng-if="!formEditUser.editUser">
                                          <label class="form-control">@{{formEditUser.inputUserPerfil}}</label>
                                      </div>
                                      <div ng-if="formEditUser.editUser">
                                      <ui-select id="inputUserPerfil" ng-model="ue_selectedPerfil.selected"
                                       class="btn-group bootstrap-select form-control"
                                       ng-disabled="false"
                                       append-to-body="true"
                                       search-enabled="false">
                                      <ui-select-match placeholder="Seleccionar">
                                        <span>@{{$select.selected.name}}</span>
                                      </ui-select-match>
                                      <ui-select-choices repeat="standardPerfil in standardSelectPerfiles | filter: $select.search">
                                        <span ng-bind-html="standardPerfil.name"></span>
                                      </ui-select-choices>
                                      </ui-select>
                                      </div>
                                  </div>
                                </div>
                            </div>
                        </div>

                        <div class="notification row clearfix">
                        </div>

                        <div ng-if="formEditUser.editUser">
                            <button type="button" class="btn btn-primary btn-with-icon save-profile" ng-click="saveUser()" ng-disabled="detailUser.inputUserName.$invalid || detailUser.inputUserApellidoP.$invalid || detailUser.inputUserApellidoM.$invalid || detailUser.inputUserEmail.$invalid || detailUser.inputUserNickname.$invalid || (!ue_selectedArea.selected.id) || (!ue_selectedPais.selected.in_idpais) || (!ue_selectedSede.selected.in_idcentro) || (!ue_selectedPuesto.selected.id) || (!ue_selectedPerfil.selected.id) || (formEditUser.email_available)">
                              <i class="ion-android-checkmark-circle"></i>Guardar
                            </button>

                            <button type="button" class="btn btn-danger btn-with-icon save-profile" ng-click="formEditUser.cancelEdit()">
                              <i class="ion-android-cancel"></i>Cancelar
                            </button>
                        </div>
                        <div ng-if="!formEditUser.editUser">
                            <button type="button" class="btn btn-success btn-with-icon save-profile" ng-click="formEditUser.enableEdit()">
                              <i class="ion-android-options"></i>Habilitar Edici&oacute;n
                            </button>
                        </div>
                    </div>

                </form>
            </div>
            
        </uib-tab>
        
        <uib-tab heading="Estado">
            
        </uib-tab>
        
    </uib-tabset>
    
</div>