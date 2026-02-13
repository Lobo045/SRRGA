<?php //Configuracion y Datos
  //Configuracion de la Pagina
    $page_title = 'Menu Codigo Prueba';
    require_once('includes/load.php');
    include_once('layouts/header.php');
    page_require_level(9);
  //Configuracion de Datos Generales
    $user = current_user();
    $user = current_user();
    $uaenc = remove_junk(ucfirst($user['user_enc']));
    $usare = remove_junk(ucfirst($user['user_dept']));
?>

<?php //Permisos
      //          if ($uaenc === '5')
      //          redirect('home.php',false);
      //          elseif ($uaenc === '4')
      //          echo'';
      //          elseif ($uaenc === '6')
      //          echo'';
      //          elseif ($uaenc === '2')
      //          echo'';
      //          elseif ($uaenc === '1')
      //          echo'';
      //          else
      //          redirect('home.php',false);
?>

<div class="row" <?php //Cuerpo ?>>
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-link"></span><span>Paginas de Interes</span></strong>
  </div>
  <div>
    <!-- Tab links -->
    <div class="tab">
      <button class="tablinks" onclick="opentab(event, 'intern')">Servicios Registro Civil</button>
      <button class="tablinks" onclick="opentab(event, 'declara')">Declaracion Patrimonial</button>
      <button class="tablinks" onclick="opentab(event, 'service')">Servicios Servidores Públicos</button>
      <?php if($usare === '1'): //Sistemas?>
        <button class="tablinks" onclick="opentab(event, 'informatica')">Informática</button>
      <?php endif;?>
    </div>

    <!-- Tab content -->
    <div id="intern" class="tabcontent"><!-- Tab 1 -->
      <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th class="text-center"><h3>Servicios Internos</h3></th>
        </tr>
        </tr>
      </thead>
      <tbody>
        <tr>
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th class="text-center">#</th>
                <th class="text-center">Descripcion:</th>
                <th class="text-center">Link:</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center">Correo Institucional Web OWA:</td>
                  <td class="text-center">
                  <a href="https://correo.nl.gob.mx/owa/auth/logon.aspx?replaceCurrent=1&url=https%3a%2f%2fcorreo.nl.gob.mx%2fowa%2f" target="_blank" type="submit" name="Correo" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-envelope"></span>Correo Institucional</a>
                  </td>
                </tr>

                </tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center">Sistema de gestión de la Clave Única de Registro de Población (eCURP):</td>
                  <td class="text-center">
                  <a href=" https://www.curp.gob.mx/eCurp/" target="_blank" type="submit" name="ECurp" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-bookmark"></span>ECurp</a>
                  </td>
                </tr>

                </tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center">Sistema Nacional de Registro de Identidad (SIRABI o SID):</td>
                  <td class="text-center">
                  <a href="http://sirabi.nl.gob.mx:8001/sirabi/" target="_blank" type="submit" name="SIRABI" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-book"></span>SIRABI - SID</a>
                  </td>
                </tr>

                </tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center">Sistema Integral de Impresión de Actas (SIDEA):</td>
                  <td class="text-center">
                  <a href="https://csidea.registrocivil.gob.mx/SideaV2/logOutAction.do" target="_blank" type="submit" name="SIRABI" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-th-list"></span>SIDEA</a>
                  </td>
                </tr>

                </tr>
                  <td class="text-center"> <?php echo count_id(); //http://10.4.1.20/rcActosRegistrales/Login.aspx?ReturnUrl=%2frcActosRegistrales%2findex.aspx?></td>
                  <td class="text-center">Sistema de Oficialías Registro Civil (SOFI):</td>
                  <td class="text-center">
                  <a target="_blank" type="submit" name="SIRABI" class="btn btn-disabled"><span class="glyphicon-btn-xl glyphicon-warning-sign"></span>SOFI</a>
                  </td>
                </tr>

                </tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center">Tesoreria Virtual:</td>
                  <td class="text-center">
                  <a href="https://egobierno.nl.gob.mx/egob/" target="_blank" type="submit" name="Tesoreria Virtual" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Tesoreria Virtual</a>
                  </td>
                </tr>
              <tbody>
          </table>
      </tr>
      </tbody>
      </table>    
    </div><!-- Tab 1 -->

    <div id="declara" class="tabcontent">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center"><h3>Declaracion Patrimonial</h3></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th class="text-center">#</th>
                  <th class="text-center">Descripcion:</th>
                  <th class="text-center">Link:</th>
                </tr>
              </thead>
              <tbody>
                </tr>
                  <td class="text-center"> <?php echo count_id_1();?></td>
                  <td class="text-center">Pagina para la presentación de la declaración de modificación patrimonial a través de DeclaraNet (Inicio de Mayo):</td>
                  <td class="text-center">
                  <a href="https://declaranet.nl.gob.mx/" target="_blank" type="submit" name="DeclaraNet" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-usd"></span>DeclaraNet</a>
                  </td>
                </tr>
                </tr>
                  <td class="text-center"> <?php echo count_id_1();?></td>
                    <td class="text-center">Constancias de Nómina para Empleados, para la declaracion patrimonial:</td>
                    <td class="text-center">
                    <a href="https://miportal.nl.gob.mx" target="_blank" type="submit" name="Constancias" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-piggy-bank"></span>Constancias de Nomina</a>
                  </td>
                </tr>
              <tbody>
            </table>
          </tr>
        </tbody>
      </table>  
    </div>

    <div id="service" class="tabcontent">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center"><h3>Servidor Público</h3></th>
          </tr>
          </tr>
        </thead>
        <tbody>
          <tr>
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th class="text-center">#</th>
                <th class="text-center">Descripcion:</th>
                <th class="text-center">Link:</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center"> <?php echo count_id_2();?></td>
                <td class="text-center">Datos de Trasparencia (SECRETARÍA GENERAL DE GOBIERNO - Direccion General del Registro Civil):</td>
                <td class="text-center">
                <a href="https://transparencia.nl.gob.mx/site/consulta?fi=MjAxNy0yLTE=&ff=MjAyMi01LTI4&dep=U0dH" target="_blank" type="submit" name="Transparencia" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-cloud"></span>Transparencia</a>
                </td>
              </tr>
              <tr>
                <td class="text-center"> <?php echo count_id_2();?></td>
                <td class="text-center">Código Civil para el estado de Nuevo León:</td>
                <td class="text-center">
                <a href="http://www.hcnl.gob.mx/trabajo_legislativo/leyes/codigos/codigo_civil_para_el_estado_de_nuevo_leon/" target="_blank" type="submit" name="Código Civil" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-folder-open"></span>Código Civil</a>
                </td>
              </tr>
              <tr>
                <td class="text-center"> <?php echo count_id_2();?></td>
                <td class="text-center">Ley del registro civil para el estado de Nuevo León:</td>
                <td class="text-center">
                <a href="http://www.hcnl.gob.mx/trabajo_legislativo/leyes/leyes/ley_del_registro_civil_para_el_estado_de_nuevo_leon/" target="_blank" type="submit" name="Ley del Registro Civil" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-bullhorn"></span>Ley del Registro Civil</a>
                </td>
              </tr>
              <tr>
                <td class="text-center"> <?php echo count_id_2(); //http://sa.nl.gob.mx/RHServicios/Index.aspx?ReturnUrl=%2fRHServicios%2fVacacion.aspx?></td>
                <td class="text-center">Servicios Recursos Humanos para el Servidor Publico, para conocer sus dias de Vacaciones y demas:</td>
                <td class="text-center">
                <a target="_blank" type="submit" name="RH Servicios" class="btn btn-disabled"><span class="glyphicon-btn-xl glyphicon-user"></span>RH Servicios</a>
                </td>
              </tr>

              <tr>
                  <td class="text-center"> <?php echo count_id_2();?></td>
                  <td class="text-center">Este es un sitio web oficial del Gobierno del Estado de Nuevo León:</td>
                  <td class="text-center">
                  <a href="https://miportal.nl.gob.mx/" target="_blank" type="submit" name="Mi Portal" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-briefcase"></span>Mi Portal</a>
                  </td>
              </tr>

              <tr>
                <td class="text-center"> <?php echo count_id_2();?></td>
                <td class="text-center">Acceso Nuevo León:</td>
                <td class="text-center">
                <a href="https://acceso.nl.gob.mx/" target="_blank" type="submit" name="Correo" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-certificate"></span>Acceso Nuevo León</a>
                </td>
              </tr>

              </tr>
                <td class="text-center"> <?php echo count_id_2();?></td>
                <td class="text-center">Plataforma E-learning de cursos en linea de intituto de profecionalización:</td>
                <td class="text-center">
                <a href="https://aprendiendo.nl.gob.mx/" target="_blank" type="submit" name="@prendiendo" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-education"></span>@prendiendo</a>
                </td>
              </tr>

              </tr>
                <td class="text-center"> <?php echo count_id_2();?></td>
                <td class="text-center">Link para pagina de Consulta Intertramite:</td>
                <td class="text-center">
                <a href="https://intertramite.nl.gob.mx/" target="_blank" type="submit" name="Intertramite" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-briefcase"></span>Intertramite</a>
                </td>
              </tr>
            <tbody>
          </table>
          </tr>
        </tbody>
      </table>   
    </div> 

    <?php if($usare === '1'): //Sistemas?>
    <div id="informatica" class="tabcontent">
      <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th class="text-center"><h3>informática</h3></th>
            </tr>
            </tr>
          </thead>
          <tbody>
            <tr>
            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th class="text-center">#</th>
                  <th class="text-center">Nombre:</th>
                  <th class="text-center">Link:</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="text-center"> <?php echo count_id_3();?></td>
                  <td class="text-center">Drivers universal para el sistema A400 (Tesoreria):</td>
                  <td class="text-center">
                  <a href="https://drive.google.com/drive/folders/1M7KYDTWBYSMtgp7_O4ln7D4PhLhKmKKJ?usp=sharing" target="_blank" type="submit" name="Impresora" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-print"></span>Driver de Impresora</a>
                  </td>
                </tr>
                <tr>
                  <td class="text-center"> <?php echo count_id_3();?></td>
                  <td class="text-center">Fondo de escritorio para nueva administracion:</td>
                  <td class="text-center">
                  <a href="/SRRGA/0-Imagenes/RC.png" target="_blank" type="submit" name="Impresora" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-picture"></span>Nuevo Fondo de Escritorio</a>
                  </td>
                </tr>
                <tr>
                  <td class="text-center"> <?php echo count_id_3();?></td>
                  <td class="text-center">Tipo de letra para oficios (Protegido con contraseña):</td>
                  <td class="text-center">
                  <a href="/SRRGA/0-libs_login/doc/FI.zip" target="_blank" type="submit" name="Formato" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-font"></span>Formato Institucional</a>
                  </td>
                </tr>

                <tr>
                  <td class="text-center"> <?php echo count_id_3();?></td>
                  <td class="text-center">Aplicaciones de sistemas (Centro de Gobierno: Sistema de Entradas y Salidas):</td>
                  <td class="text-center">
                  <a href="http://sistemas.nl.gob.mx/Aplicaciones/" target="_blank" type="submit" name="Formato" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-list-alt"></span>Sistema de Entradas y Salidas</a>
                  </td>
                </tr>


                <tr>
                  <td class="text-center"> <?php echo count_id_3();?></td>
                  <td class="text-center">Link para instalacion de VPN Sophos (Requiere configuracion adicional):</td>
                  <td class="text-center">
                  <a href="https://portal123.nl.gob.mx/" target="_blank" type="submit" name="SOPHOS" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-wrench"></span>VPN Sophos</a>
                  </td>
                </tr>
              <tbody>
            </table>
            </tr>
          </tbody>
      </table>    
    </div> 
    <?php endif;?>

  </div>
</div></div></div>



<?php include_once('layouts/footer.php'); ?>
