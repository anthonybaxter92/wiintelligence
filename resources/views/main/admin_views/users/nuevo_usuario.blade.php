<div ba-panel ba-panel-class="profile-page">
    <div class="panel-content">
        <form name="newUser" novalidate>
            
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
                            <img id="inputUserPicture" src="@{{ formNewUser.imageSrc }}" ng-click="uploadPicture()">
                          </div>
                          <a href class="change-userpic" ng-click="uploadPicture()" ng-if="(formNewUser.noPicture)">Agrega Foto de Perfil</a>
                          <input type="file" id="uploadFile" name="uploadFile" ng-show="false" ng-file-select="onFileSelect($files)" ng-model="formNewUser.imageSrc" accept="image/*">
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
                            <input type="text" class="form-control" id="inputUserName" name="inputUserName" ng-model="formNewUser.inputUserName" placeholder="" required>
                          </div>

                            <div class="col-sm-9" ng-show="validIUN=(newUser.inputUserName.$dirty && newUser.inputUserName.$invalid)">
                                <br>
                                <span class="alert bg-danger" ng-show="newUser.inputUserName.$error.required">El Nombre es requerido</span>
                                <br><br>
                            </div>
                        </div>
                        <div class="form-group row clearfix" ng-class="{'has-error': validIUAP}">
                          <label for="inputUserApellidoP" class="col-sm-3 control-label">Apellido Paterno</label>

                          <div class="col-sm-9">
                            <input type="text" class="form-control" id="inputUserApellidoP" name="inputUserApellidoP" ng-model="formNewUser.inputUserApellidoP" placeholder="" value="" required>
                          </div>

                            <div class="col-sm-9" ng-show="validIUAP=(newUser.inputUserApellidoP.$dirty && newUser.inputUserApellidoP.$invalid)">
                                <br>
                                <span class="alert bg-danger" ng-show="newUser.inputUserApellidoP.$error.required">El Apellido Paterno es requerido</span>
                                <br><br>
                            </div>
                        </div>
                        <div class="form-group row clearfix" ng-class="{'has-error': validIUAM}">
                          <label for="inputUserApellidoM" class="col-sm-3 control-label">Apellido Materno</label>

                          <div class="col-sm-9">
                            <input type="text" class="form-control" id="inputUserApellidoM"  name="inputUserApellidoM" ng-model="formNewUser.inputUserApellidoM" placeholder="" value="" required>
                          </div>

                            <div class="col-sm-9" ng-show="validIUAM=(newUser.inputUserApellidoM.$dirty && newUser.inputUserApellidoM.$invalid)">
                                <br>
                                <span class="alert bg-danger" ng-show="newUser.inputUserApellidoM.$error.required">El Apellido Materno es requerido</span>
                                <br><br>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row clearfix" ng-class="{'has-error': validIUN, 'has-warning': formNewUser.nickname_available}">
                          <label for="inputUserNickname" class="col-sm-3 control-label">Usuario</label>

                          <div class="col-sm-9">
                            <input type="text" class="form-control" id="inputUserNickname" name="inputUserNickname" ng-model="formNewUser.inputUserNickname" placeholder="" ng-keyup="formNewUser.checkNickname(newUser)" required>
                          </div>
                            
                            <div class="col-sm-9" ng-show="formNewUser.nickname_available">
                                <br>
                                <span class="alert bg-warning">El Nombre de Usuario ya existe</span>
                                <br><br>
                            </div>
                            <div class="col-sm-9" ng-show="validIUN=(newUser.inputUserNickname.$dirty && newUser.inputUserNickname.$invalid)">
                                <br>
                                <span class="alert bg-danger" ng-show="newUser.inputUserNickname.$error.required">El Nombre de Usuario es requerido</span>
                                <br><br>
                            </div>
                        </div>
                        <div class="form-group row clearfix" ng-class="{'has-error': validIUE, 'has-warning': formNewUser.email_available}">
                          <label for="inputUserEmail" class="col-sm-3 control-label">Email</label>

                          <div class="col-sm-9">
                            <input type="email" class="form-control" id="inputUserEmail" name="inputUserEmail" ng-model="formNewUser.inputUserEmail" placeholder="" value="" ng-keyup="formNewUser.checkEmail(newUser)" required>
                          </div>

                            <div class="col-sm-9" ng-show="formNewUser.email_available">
                                <br>
                                <span class="alert bg-warning">La direcci&oacute;n de correo electr&oacute;nico ya existe</span>
                                <br><br>
                            </div>
                            <div class="col-sm-9" ng-show="validIUE=(newUser.inputUserEmail.$dirty && newUser.inputUserEmail.$invalid)">
                                <br>
                                <span class="alert bg-danger" ng-show="newUser.inputUserEmail.$error.required">El Email es requerido</span>
                                <span class="alert bg-danger" ng-show="newUser.inputUserEmail.$error.email">El Email es invalido</span>
                                <br><br>
                            </div>
                        </div>
                        <div class="form-group row clearfix" ng-class="{'has-warning': validPE}">
                          <label for="inputUserPassword" class="col-sm-3 control-label" >Contraseña </label>

                          <div class="col-sm-9">
                            <input type="password" class="form-control" id="inputUserPassword" name="inputUserPassword" ng-model="formNewUser.inputUserPassword" >
                          </div>
                        </div>
                        <div class="form-group row clearfix" ng-class="{'has-warning': validPE}">
                          <label for="inputUserConfirmPassword" class="col-sm-3 control-label">Confirmar Contraseña</label>

                          <div class="col-sm-9">
                            <input type="password" class="form-control" id="inputUserConfirmPassword" name="inputUserConfirmPassword" ng-model="formNewUser.inputUserConfirmPassword" >
                          </div>
                            <div class="col-sm-9" ng-show="newUser.inputUserConfirmPassword.$dirty">
                                <br>
                                <span class="alert bg-warning" ng-show="validPE=(formNewUser.inputUserPassword != formNewUser.inputUserConfirmPassword)">Las contraseñas no coniciden</span>
                                <br><br>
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
                              <ui-select id="inputUserArea" ng-model="selectedArea.selected"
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
                        <div class="form-group row clearfix">
                          <label class="col-sm-3 control-label">País</label>
                          <div class="col-sm-9">
                              <ui-select id="inputUserPais" ng-model="selectedPais.selected"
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
                        <div class="form-group row clearfix">
                          <label class="col-sm-3 control-label">Sede</label>
                          <div class="col-sm-9">
                              <ui-select id="inputUserSede" ng-model="selectedSede.selected"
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
                    <div class="col-md-6">
                        <div class="form-group row clearfix">
                          <label class="col-sm-3 control-label">Puesto</label>
                          <div class="col-sm-9">
                              <ui-select id="inputUserPuesto" ng-model="selectedPuesto.selected"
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
                        <div class="form-group row clearfix">
                          <label class="col-sm-3 control-label">Perfil</label>
                          <div class="col-sm-9">
                              <ui-select id="inputUserPerfil" ng-model="selectedPerfil.selected"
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
                
                <div class="notification row clearfix">
                </div>
                
                <!--<button type="button" class="btn btn-primary btn-with-icon save-profile" ng-click="saveUser()" ng-disabled="newUser.inputUserName.$invalid || newUser.inputUserApellidoP.$invalid || newUser.inputUserApellidoM.$invalid || newUser.inputUserEmail.$invalid || newUser.inputUserNickname.$invalid || (!selectedArea.selected.id) || (!selectedPais.selected.in_idpais) || (!selectedSede.selected.in_idcentro) || (!selectedPuesto.selected.id) || (!selectedPerfil.selected) || (newUser.uploadFile.$invalid) || !(formNewUser.imageSrc != '') || (formNewUser.username_available) || (formNewUser.email_available)">
                  <i class="ion-android-checkmark-circle"></i>Guardar
                </button>-->

                <button type="button" class="btn btn-primary btn-with-icon save-profile" ng-click="saveUser()" ng-disabled="newUser.inputUserName.$invalid || newUser.inputUserApellidoP.$invalid || newUser.inputUserApellidoM.$invalid || newUser.inputUserEmail.$invalid || newUser.inputUserNickname.$invalid || (!selectedArea.selected.id) || (!selectedPais.selected.in_idpais) || (!selectedSede.selected.in_idcentro) || (!selectedPuesto.selected.id) || (!selectedPerfil.selected.id) || (formNewUser.username_available) || (formNewUser.email_available)">
                  <i class="ion-android-checkmark-circle"></i>Guardar
                </button>
                
                <!--<button type="button" class="btn btn-danger btn-with-icon save-profile" ng-click="cancelAdd()">
                    <i class="ion-android-cancel"></i>Cancelar
                </button>-->
                
            </div>
            
        </form>
    </div>
</div>