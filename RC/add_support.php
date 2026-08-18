<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registro de Soporte';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $all_categories = find_all('categories');
  $all_place = find_all_place_active('places');
  $all_tact = find_allactive('tip_sup');
  $all_oact = find_allactive('tip_sup');
  $all_pact = find_allactivedesc('priority');
  $all_munact = find_allactive('municipality');
  $all_ussup = find_allactivesuport('users');
  $all_user = find_user_habi('users');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
?>

<!--
<X?php 
                if ($uaenc === '3')
                echo'';
                elseif ($uaenc === '2')
                redirect('add_solicitud+.php',false);
                elseif ($uaenc === '1')
                redirect('add_solicitud+.php',false);
                elseif ($uaenc === '')
                redirect('home.php',false);
?>
-->

<?php
  $pla_sup    = remove_junk($db->escape($_POST['sup-pla']));
  $pla_sub = place_inf($pla_sup);
?>

<?php foreach ($pla_sub as $plasub):?>
<?php 
    $data_ofi = remove_junk($plasub['pla_ofi']);
    $data_mun = remove_junk($plasub['pla_mun_id']);
  ?>
<?php endforeach; ?>

<?php
  if(isset($_POST['add_support'])){
  $req_fields = array('sup-det','sup-ori');
   validate_fields($req_fields);
  
  if(empty($errors)){
    $p_det     = remove_junk($db->escape($_POST['sup-det']));
    $a_ori     = remove_junk($db->escape($_POST['sup-ori']));
    $a_ofi =  $data_ofi;
    $a_mun =  $data_mun;
    $date    = make_date();
    $mounth = date('m');
    $year = date('Y');

    if($uaenc === '1'): // Administrador
    {
      $usasign  = remove_junk($db->escape($_POST['us-assign']));
      $ussoli  = remove_junk($db->escape($_POST['us-solicit']));
      } 
    elseif($uaenc === '0'): //Prueba
    {
      $usasign  = remove_junk($db->escape($_POST['us-assign']));
      $ussoli   = remove_junk($db->escape($_POST['us-solicit']));
    }
    elseif ($uaenc === '2'): //Encargado 2
    {
      $usasign  = remove_junk($db->escape($_POST['us-assign']));
      $ussoli  = remove_junk($db->escape($_POST['us-solicit']));
    } 
    elseif ($uaenc === '3'): //Encargado 3
      {
      } 
    elseif($uaenc === '4'): //Soporte 4
    {
      $usasign = $useradd;
      $ussoli  = remove_junk($db->escape($_POST['us-solicit']));
    } 
    elseif ($uaenc === '5'): //Operador 5
    {
      $usasign  = remove_junk($db->escape($_POST['us-assign']));
      $ussoli  = remove_junk($db->escape($_POST['us-solicit']));
    }
    elseif ($uaenc === '6'): //Supervisor 6
    {
      $usasign  = remove_junk($db->escape($_POST['us-assign']));
      $ussoli  = remove_junk($db->escape($_POST['us-solicit']));
    }
    endif;
    $query  = "INSERT INTO support_process (";
    $query .=" pla_sub,mounth_sup,year_sup,ofi_sup,mun_sup,rep_sup,us_add,first_mov,urank,us_are,tip_sup,prio_sup,us_enc,us_assign,are_assign,us_soli";
    $query .=") VALUES (";
    $query .=" '{$pla_sup}','{$mounth}','{$year}','{$a_ofi}','{$a_mun}','{$p_det}','{$useradd}','{$date}','{$urank}','{$area}','{$a_ori}','3','{$encus}','{$usasign}','1','{$ussoli}'";
    $query .=")";  
    if($db->query($query)){
    //$berry2 = log_sol('Soporte',$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
    $session->msg('s',"Registro de Soporte Agregado Correctamente");
    redirect('support.php', false);
    } else {
    $session->msg('d',' Lo siento, Registro de Soporte falló.');
    redirect('add_support', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('add_support',false);
   }
 }
?>

<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
    <div class="row">
        <div class="col-md-12">
            <?php echo display_msg($msg); ?>
        </div>
    </div>

    <?php if($uaenc === '0'): //Nivel Prueba de Administrador?>
    <form method="post" action="add_support" id="GeneForm" class="clearfix">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-format-neutral clearfix"><strong><span
                                class="glyphicon-panel glyphicon-list-alt"></span><span>Modo Prueba Agregar
                                Soporte</span></strong></div>
                    <table class="table">
                        <tr>
                            <th class="text-center">Registro de Soporte de Informatica (Prueba).</th>
                        </tr>
                    </table>
                    <table class="table">
                        <tr>
                            <td class="text-center" style="width: 20%;">
                                <label for="sup-ori" class="control-label">Seleccionar Origen:</label>
                                <select class="form-control" name="sup-ori" required>
                                    <option value="">Origen</option>
                                    <?php  foreach ($all_oact as $oact): ?>
                                    <option value="<?php echo (int)$oact['id'] ?>">
                                        <?php echo $oact['name_tip'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td class="text-center" style="width: 20%;">
                                <label for="sup-pla" class="control-label">Ubicación:</label>
                                <select class="form-control" name="sup-pla"
                                    title="Ubicacion que muestra el encargado del area, el sistema toma en cuenta la ubicacion en este campo."
                                    data-toggle="tooltip" required>
                                    <option value="">Ubicacion</option>
                                    <?php foreach ($all_place as $apla): 
                  $con_us = consult_user($apla['pla_resp']);?>
                                    <option value="<?php echo (int)$apla['id'] //Prueba?>">
                                        <?php echo $apla['place'] ?> - Encargado:
                                        (<?php echo remove_junk($con_us['name']); ?>
                                        <?php echo remove_junk($con_us['ap_pat']); ?>
                                        <?php echo remove_junk($con_us['ap_mat']); ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                    </table>
                    <table class="table">
                        <tr>
                        <td class="text-center" style="width: 20%;">
                            <label for="Usuario">Solicitante: </label>
                            <select class="form-control" name="us-solicit" required>
                                <option value="">Seleccionar Solicitante:</option>
                                <option value="1">
                                    Seleccionar Solicitante:
                                </option>
                                <?php  
                                foreach ($all_user as $use): 
                                $con_us = consult_user($use['id']);
                                $pla_cons  = consult_place($con_us['pla_us']);
                                $are_cons  = consult_area($con_us['user_dept']);
                                ?>
                                  <option value="<?php echo (int)$use['id']; ?>"
                                      <?php if($product['pro_asign'] === $use['id']): echo "selected"; endif; ?>>
                                      <?php echo remove_junk($use['name']); ?>
                                      <?php echo remove_junk($use['ap_pat']); ?>
                                      <?php echo remove_junk($use['ap_mat']); ?> (<?php echo $pla_cons['place'] ?>
                                      - <?php echo $are_cons['area_name'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                            <td class="text-center" style="width: 20%;">
                                <label class="control-label">Asignar Soporte:</label>
                                <select class="form-control" name="us-assign" required>
                                    <option value="">Seleccionar Usuario</option>
                                    <option value="0">Sin Asignar (General)</option>
                                    <?php  foreach ($all_ussup as $sup): ?>
                                    <option value="<?php echo (int)$sup['id']; ?>">
                                        <?php echo $sup['name'] ?> <?php echo $sup['ap_pat'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                    </table>
                    <table class="table">
                        <tr>
                            <th class="text-center" style="width: 2%;">Detalle Inicio para Soporte.</th>
                        </tr>

                        <tr>
                            <td>
                                <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
                                <textarea
                                    onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                    onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                    type="text" name="sup-det" placeholder="Anotaciones de Soporte." rows="3" cols="130"
                                    maxlength="300" autocomplete="off" required></textarea>
                            </td>
                        </tr>
                    </Table>
                    <table class="table" style="border-collapse: collapse; width: 100%;">
                        <td class="text-center" style="width: 40%;"></td>
                        <td class="text-center" style="width: 5%;"><button class="btn btn-danger"
                                onclick="history.go(-1);"><img class="img-botton"
                                    src=".\libs\css\img\W\back.png">Regresar</button></td>
                        <td class="text-center" style="width: 5%;"><button class="btn btn-info" type="submit"
                                name="add_support"><img class="img-botton"
                                    src=".\libs\css\img\W\accept.png">Aceptar</button></td>
                    </Table>
    </form>

</div>
</div>
</div>
<?php endif;?>

<?php if($uaenc === '1'): //Nivel Administrador 1?>
<form method="post" action="add_support" id="GeneForm" class="clearfix">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-format-neutral clearfix"><strong><span
                            class="glyphicon-panel glyphicon-list-alt"></span><span>Agregar Registro de
                            Soporte</span></strong></div>
                <table class="table">
                    <tr>
                        <th class="text-center">Registro de Soporte de Informatica (Admin).</th>
                    </tr>
                </table>
                <table class="table">
                    <tr>
                        <td class="text-center" style="width: 20%;">
                            <label for="sup-ori" class="control-label">Seleccionar Origen:</label>
                            <select class="form-control" name="sup-ori" required>
                                <option value="">Origen</option>
                                <?php  foreach ($all_oact as $oact): ?>
                                <option value="<?php echo (int)$oact['id'] ?>">
                                    <?php echo $oact['name_tip'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td class="text-center" style="width: 20%;">
                            <label for="sup-pla" class="control-label">Ubicacion:</label>
                            <select class="form-control" name="sup-pla"
                                title="Ubicacion que muestra el encargado del area, el sistema toma en cuenta la ubicacion en este campo."
                                data-toggle="tooltip" required>
                                <option value="">Ubicacion</option>
                                <?php foreach ($all_place as $apla): 
            $con_us = consult_user($apla['pla_resp']);?>
                                <option value="<?php echo (int)$apla['id'] //Prueba?>">
                                    <?php echo $apla['place'] ?> - Encargado:
                                    (<?php echo remove_junk($con_us['name']); ?>
                                    <?php echo remove_junk($con_us['ap_pat']); ?>
                                    <?php echo remove_junk($con_us['ap_mat']); ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                </table>
                <table class="table">
                    <tr>
                        <td class="text-center" style="width: 20%;">
                            <label for="Usuario">Solicitante: </label>
                            <select class="form-control" name="us-solicit" required>
                                <option value="">Seleccionar Solicitante:</option>
                                <?php  
                                foreach ($all_user as $use): 
                                $con_us = consult_user($use['id']);
                                $pla_cons  = consult_place($con_us['pla_us']);
                                $are_cons  = consult_area($con_us['user_dept']);
                                ?>
                              <option value="<?php echo (int)$use['id']; ?>"
                                  <?php if($product['pro_asign'] === $use['id']): echo "selected"; endif; ?>>
                                  <?php echo remove_junk($use['name']); ?>
                                  <?php echo remove_junk($use['ap_pat']); ?>
                                  <?php echo remove_junk($use['ap_mat']); ?> (<?php echo $pla_cons['place'] ?>
                                  - <?php echo $are_cons['area_name'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td class="text-center" style="width: 20%;">
                            <label class="control-label">Asignar Soporte:</label>
                            <select class="form-control" name="us-assign" required>
                                <option value="">Seleccionar Usuario</option>
                                <option value="0">Sin Asignar (General)</option>
                                <?php  foreach ($all_ussup as $sup): ?>
                                <option value="<?php echo (int)$sup['id']; ?>">
                                    <?php echo $sup['name'] ?> <?php echo $sup['ap_pat'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                </table>

                <table class="table">
                    <tr>
                        <th class="text-center" style="width: 2%;">Detalle Inicio para Soporte.</th>
                    </tr>
                    <tr>
                        <td>
                            <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
                            <textarea
                                onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                type="text" name="sup-det" placeholder="Anotaciones de Soporte." rows="3" cols="130"
                                maxlength="300" autocomplete="off" required></textarea>
                        </td>
                    </tr>
                </Table>

                <table class="table">
                    <td class="text-center" style="width: 40%;"></td>
                    <td class="text-center" style="width: 5%;"><button class="btn btn-danger"
                            onclick="history.go(-1);"><span
                                class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</button></td>
                    <td class="text-center" style="width: 5%;"><button class="btn btn-accept" type="submit"
                            name="add_support"><span class="glyphicon-btn-xl glyphicon-ok-sign"></span>Aceptar</button>
                    </td>
                </Table>
</form>

</div>
</div>
</div>
</form>


<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-format-neutral clearfix">
                <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Busqueda de Usuario para Seccion
                        Solicita</span></strong>
            </div>
            <div class="panel-body">

                <form method="post" action="search_add_support" autocomplete="off" id="sug-form-support">
                    <div class="form-group">
                        <div class="input-group">
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-primary">Búsqueda</button>
                            </span>
                            <input type="text" id="sug_input_us" class="form-control" name="title"
                                placeholder="Buscar por Nombre">
                        </div>
                        <div id="result_us" class="list-group"></div>
                    </div>
                </form>

                <form method="post" action="search_user.php">
                    <table class="table table-bordered">
                        <thead>
                            <th class="text-center" style="width: 10%;">Nombre</th>
                            <th class="text-center" style="width: 10%;">Apellido Paterno</th>
                            <th class="text-center" style="width: 10%;">Apellido Materno</th>
                            <th class="text-center" style="width: 10%;">Usuario</th>
                            <th class="text-center" style="width: 10%;">Rol de usuario:</th>
                            <th class="text-center" style="width: 10%;">Area:</th>
                            <th class="text-center" style="width: 10%;">Asignacion:</th>
                        </thead>
                        <tbody id="support_name_info"> </tbody>
                    </table>
                </form>
            </div>
        </div>
    </div>

</div>
<?php endif;?>

<?php if($uaenc === '   '): //Nivel Encargado 2?>
<form method="post" action="add_support" id="GeneForm" class="clearfix">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-format-neutral clearfix"><strong><span
                            class="glyphicon-panel glyphicon-list-alt"></span><span>Agregar Registro de
                            Soporte</span></strong>
                </div>
                <table class="table">
                    <tr>
                        <th class="text-center">Registro de Soporte de Informatica (Encargado).</th>
                    </tr>
                </table>
                <table class="table">
                    <tr>
                        <td class="text-center" style="width: 20%;">
                            <label for="sup-ori" class="control-label">Seleccionar Origen:</label>
                            <select class="form-control" name="sup-ori" required>
                                <option value="">Origen</option>
                                <?php  foreach ($all_oact as $oact): ?>
                                <option value="<?php echo (int)$oact['id'] ?>">
                                    <?php echo $oact['name_tip'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td class="text-center" style="width: 20%;">
                            <label for="sup-pla" class="control-label">Ubicacion:</label>
                            <select class="form-control" name="sup-pla"
                                title="Ubicacion que muestra el encargado del area, el sistema toma en cuenta la ubicacion en este campo."
                                data-toggle="tooltip" required>
                                <option value="">Ubicacion</option>
                                <?php foreach ($all_place as $apla): 
                  $con_us = consult_user($apla['pla_resp']);?>
                                <option value="<?php echo (int)$apla['id'] //Prueba?>">
                                    <?php echo $apla['place'] ?> - Encargado:
                                    (<?php echo remove_junk($con_us['name']); ?>
                                    <?php echo remove_junk($con_us['ap_pat']); ?>
                                    <?php echo remove_junk($con_us['ap_mat']); ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                </table>

                <table class="table">
                    <tr>
                        <td class="text-center" style="width: 20%;">
                            <label for="Usuario">Solicitante: </label>
                            <select class="form-control" name="us-solicit" required>
                                <option value="">Seleccionar Solicitante:</option>
                                <option value="1">
                                    Seleccionar Solicitante:
                                </option>
                                <?php  
                                foreach ($all_user as $use): 
                                $con_us = consult_user($use['id']);
                                $pla_cons  = consult_place($con_us['pla_us']);
                                $are_cons  = consult_area($con_us['user_dept']);
                                ?>
                                <option value="<?php echo (int)$use['id']; ?>"
                                    <?php if($product['pro_asign'] === $use['id']): echo "selected"; endif; ?>>
                                    <?php echo remove_junk($use['name']); ?>
                                    <?php echo remove_junk($use['ap_pat']); ?>
                                    <?php echo remove_junk($use['ap_mat']); ?> (<?php echo $pla_cons['place'] ?>
                                    - <?php echo $are_cons['area_name'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </td>

                        <td class="text-center" style="width: 20%;">
                            <label class="control-label">Asignar Soporte:</label>
                            <select class="form-control" name="us-assign" required>
                                <option value="">Seleccionar Usuario</option>
                                <option value="0">Sin Asignar (General)</option>
                                <?php  foreach ($all_ussup as $sup): ?>
                                <option value="<?php echo (int)$sup['id']; ?>">
                                    <?php echo $sup['name'] ?> <?php echo $sup['ap_pat'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>

                    </tr>
                </table>

                <table class="table">
                    <tr>
                        <th class="text-center" style="width: 2%;">Detalle Inicio para Soporte.</th>
                    </tr>

                    <tr>
                        <td>
                            <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
                            <textarea
                                onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                type="text" name="sup-det" placeholder="Anotaciones de Soporte." rows="3" cols="130"
                                maxlength="300" autocomplete="off" required></textarea>
                        </td>
                    </tr>
                </Table>

                <table class="table">
                    <td class="text-center" style="width: 40%;">
                    </td>

                    <td class="text-center" style="width: 5%;">
                        <button class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton"
                                src=".\libs\css\img\W\back.png">Regresar</button>
                    </td>
                    <td class="text-center" style="width: 5%;">
                        <button class="btn btn-info" type="submit" name="add_support"><img class="img-botton"
                                src=".\libs\css\img\W\accept.png">Aceptar</button>
                    </td>
                    </tr>
                </Table>

            </div>
        </div>
    </div>
</form>
<?php endif;?>

<?php if($uaenc === '3'): //Nivel Usuario 3?>
<form method="post" action="add_support" id="GeneForm" class="clearfix">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-format-neutral clearfix"><strong><span
                            class="glyphicon-panel glyphicon-list-alt"></span><span>No Aurorizado
                            (Soporte)</span></strong></div>

                <table class="table">
                    <tr>
                        <th class="text-center">Favor de contactar al Administrador o supervisor del area.</th>
                    </tr>
                </table>
                <table class="table" style="border-collapse: collapse; width: 100%;">
                    <td class="text-center" style="width: 40%;">
                    </td>
                    <td class="text-center" style="width: 5%;">
                        <button class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton"
                                src=".\libs\css\img\W\back.png">Regresar</button>
                    </td>
                    </tr>
                </Table>

            </div>
        </div>
    </div>
</form>
<?php endif;?>

<?php if($uaenc === '4'): //Nivel Soporte 4?>
<form method="post" action="add_support" id="GeneForm" class="clearfix">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-format-neutral clearfix"><strong><span
                            class="glyphicon-panel glyphicon-list-alt"></span><span>Agregar Registro de
                            Soporte</span></strong>
                </div>

                <form method="post" action="add_support" id="GeneForm" class="clearfix">
                    <table class="table">
                        <tr>
                            <th class="text-center">Registro de Soporte de Informatica (Soporte).</th>
                        </tr>
                    </table>
                    <table class="table">
                        <tr>
                            <td class="text-center" style="width: 20%;">
                                <label for="sup-ori" class="control-label">Seleccionar Origen:</label>
                                <select class="form-control" name="sup-ori" required>
                                    <option value="">Origen</option>
                                    <?php  foreach ($all_oact as $oact): ?>
                                    <option value="<?php echo (int)$oact['id'] ?>">
                                        <?php echo $oact['name_tip'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td class="text-center" style="width: 20%;">
                                <label for="sup-pla" class="control-label">Ubicacion:</label>
                                <select class="form-control" name="sup-pla"
                                    title="Ubicacion que muestra el encargado del area, el sistema toma en cuenta la ubicacion en este campo."
                                    data-toggle="tooltip" required>
                                    <option value="">Ubicacion</option>
                                    <?php foreach ($all_place as $apla): 
                    $con_us = consult_user($apla['pla_resp']);?>
                                    <option value="<?php echo (int)$apla['id'] //Prueba?>">
                                        <?php echo $apla['place'] ?> - Encargado:
                                        (<?php echo remove_junk($con_us['name']); ?>
                                        <?php echo remove_junk($con_us['ap_pat']); ?>
                                        <?php echo remove_junk($con_us['ap_mat']); ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        <td class="text-center" style="width: 20%;">
                            <label for="Usuario">Solicitante: </label>
                            <select class="form-control" name="us-solicit" required>
                                <option value="">Seleccionar Solicitante:</option>
                                <option value="1">
                                    Seleccionar Solicitante:
                                </option>
                                <?php  
                                foreach ($all_user as $use): 
                                $con_us = consult_user($use['id']);
                                $pla_cons  = consult_place($con_us['pla_us']);
                                $are_cons  = consult_area($con_us['user_dept']);
                                ?>
                                <option value="<?php echo (int)$use['id']; ?>"
                                    <?php if($product['pro_asign'] === $use['id']): echo "selected"; endif; ?>>
                                    <?php echo remove_junk($use['name']); ?>
                                    <?php echo remove_junk($use['ap_pat']); ?>
                                    <?php echo remove_junk($use['ap_mat']); ?> (<?php echo $pla_cons['place'] ?>
                                    - <?php echo $are_cons['area_name'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </td>

                        </tr>
                    </table>


                    <table class="table">
                        <tr>
                            <th class="text-center" style="width: 2%;">Detalle Inicio para Soporte.</th>
                        </tr>

                        <tr>
                            <td>
                                <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
                                <textarea
                                    onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                    onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                    type="text" name="sup-det" placeholder="Anotaciones de Soporte." rows="3" cols="130"
                                    maxlength="300" autocomplete="off" required></textarea>
                            </td>
                        </tr>
                    </table>

                    <table class="table">
                        <td class="text-center" style="width: 40%;">
                        </td>

                        <td class="text-center" style="width: 5%;">
                            <button class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton"
                                    src=".\libs\css\img\W\back.png">Regresar</button>
                        </td>
                        <td class="text-center" style="width: 5%;">
                            <button class="btn btn-info" type="submit" name="add_support"><img class="img-botton"
                                    src=".\libs\css\img\W\accept.png">Aceptar</button>
                        </td>
                        </tr>
                    </Table>
                </form>

            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-format-neutral clearfix">
                    <strong><span class="glyphicon-panel glyphicon-list-alt"></span>
                        <span>Busqueda de Usuario para Seccion Solicita</span>
                    </strong>
                </div>
                <div class="panel-body">

                    <form method="post" action="search_add_support" autocomplete="off" id="sug-form-support">
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-btn">
                                    <button type="submit" class="btn btn-primary">Búsqueda</button>
                                </span>
                                <input type="text" id="sug_input_us" class="form-control" name="title"
                                    placeholder="Buscar por Nombre">
                            </div>
                            <div id="result_us" class="list-group"></div>
                        </div>
                    </form>

                    <form method="post" action="search_user.php">
                        <table class="table table-bordered">
                            <thead>
                                <th class="text-center" style="width: 10%;">Nombre</th>
                                <th class="text-center" style="width: 10%;">Apellido Paterno</th>
                                <th class="text-center" style="width: 10%;">Apellido Materno</th>
                                <th class="text-center" style="width: 10%;">Usuario</th>
                                <th class="text-center" style="width: 10%;">Rol de usuario:</th>
                                <th class="text-center" style="width: 10%;">Area:</th>
                                <th class="text-center" style="width: 10%;">Asignacion:</th>
                            </thead>
                            <tbody id="support_name_info"> </tbody>
                        </table>
                    </form>
                </div>
            </div>
        </div>

    </div>
    <?php endif;?>

    <?php if($uaenc === '5'): //Nivel Operador 5?>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-format-neutral clearfix">
                    <strong><img class="img-tittle" src=".\libs\css\img\B\note.png"><span>Agregar Registro de
                            Soporte</span></strong>
                </div>

                <form method="post" action="add_support" id="GeneForm" class="clearfix">
                    <table class="table">
                        <tr>
                            <th class="text-center">Registro de Soporte de Informatica (Operador).</th>
                        </tr>
                    </table>
                    <table class="table">
                        <tr>
                            <td class="text-center" style="width: 20%;">
                                <label for="sup-ori" class="control-label">Seleccionar Origen:</label>
                                <select class="form-control" name="sup-ori" required>
                                    <option value="">Origen</option>
                                    <?php  foreach ($all_oact as $oact): ?>
                                    <option value="<?php echo (int)$oact['id'] ?>">
                                        <?php echo $oact['name_tip'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td class="text-center" style="width: 20%;">
                                <label for="sup-pla" class="control-label">Ubicacion:</label>
                                <select class="form-control" name="sup-pla"
                                    title="Ubicacion que muestra el encargado del area, el sistema toma en cuenta la ubicacion en este campo."
                                    data-toggle="tooltip" required>
                                    <option value="">Ubicacion</option>
                                    <?php foreach ($all_place as $apla): 
                  $con_us = consult_user($apla['pla_resp']);?>
                                    <option value="<?php echo (int)$apla['id'] //Prueba?>">
                                        <?php echo $apla['place'] ?> - Encargado:
                                        (<?php echo remove_junk($con_us['name']); ?>
                                        <?php echo remove_junk($con_us['ap_pat']); ?>
                                        <?php echo remove_junk($con_us['ap_mat']); ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                    </table>

                    <table class="table" style="border-collapse: collapse; width: 100%; display:block;">
                        <tr>
                        <td class="text-center" style="width: 20%;">
                            <label for="Usuario">Solicitante: </label>
                            <select class="form-control" name="us-solicit" required>
                                <option value="">Seleccionar Solicitante:</option>
                                <option value="1">
                                    Seleccionar Solicitante:
                                </option>
                                <?php  
                                foreach ($all_user as $use): 
                                $con_us = consult_user($use['id']);
                                $pla_cons  = consult_place($con_us['pla_us']);
                                $are_cons  = consult_area($con_us['user_dept']);
                                ?>
                                <option value="<?php echo (int)$use['id']; ?>"
                                    <?php if($product['pro_asign'] === $use['id']): echo "selected"; endif; ?>>
                                    <?php echo remove_junk($use['name']); ?>
                                    <?php echo remove_junk($use['ap_pat']); ?>
                                    <?php echo remove_junk($use['ap_mat']); ?> (<?php echo $pla_cons['place'] ?>
                                    - <?php echo $are_cons['area_name'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </td>

                            <td class="text-center" style="width: 20%;">
                                <label class="control-label">Asignar Soporte:</label>
                                <select class="form-control" name="us-assign" required>
                                    <option value="">Seleccionar Usuario</option>
                                    <option value="0">Sin Asignar (General)</option>
                                    <?php  foreach ($all_ussup as $sup): ?>
                                    <option value="<?php echo (int)$sup['id']; ?>">
                                        <?php echo $sup['name'] ?> <?php echo $sup['ap_pat'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>

                        </tr>
                    </table>

                    <table class="table"
                        style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
                        <tr>
                            <th class="text-center" style="width: 2%;">Detalle Inicio para Soporte.</th>
                        </tr>

                        <tr>
                            <td>
                                <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
                                <textarea
                                    onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                    onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                    type="text" name="sup-det" placeholder="Anotaciones de Soporte." rows="3" cols="130"
                                    maxlength="300" autocomplete="off" required></textarea>
                            </td>
                        </tr>
                    </Table>

                    <table class="table" style="border-collapse: collapse; width: 100%;">
                        <td class="text-center" style="width: 40%;">
                        </td>

                        <td class="text-center" style="width: 5%;">
                            <button class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton"
                                    src=".\libs\css\img\W\back.png">Regresar</button>
                        </td>
                        <td class="text-center" style="width: 5%;">
                            <button class="btn btn-info" type="submit" name="add_support"><img class="img-botton"
                                    src=".\libs\css\img\W\accept.png">Aceptar</button>
                        </td>
                        </tr>
                    </Table>
                </form>

            </div>
        </div>
    </div>
    <?php endif;?>

    <?php if($uaenc === '6'): //Nivel Supervisor 6?>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-format-neutral clearfix">
                    <strong><img class="img-tittle" src=".\libs\css\img\B\note.png"><span>Agregar Registro de
                            Soporte</span></strong>
                </div>

                <form method="post" action="add_support" id="GeneForm" class="clearfix">
                    <table class="table">
                        <tr>
                            <th class="text-center">Registro de Soporte de Informatica (Supervisor).</th>
                        </tr>
                    </table>
                    <table class="table">
                        <tr>
                            <td class="text-center" style="width: 20%;">
                                <label for="sup-ori" class="control-label">Seleccionar Origen:</label>
                                <select class="form-control" name="sup-ori" required>
                                    <option value="">Origen</option>
                                    <?php  foreach ($all_oact as $oact): ?>
                                    <option value="<?php echo (int)$oact['id'] ?>">
                                        <?php echo $oact['name_tip'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td class="text-center" style="width: 20%;">
                                <label for="sup-pla" class="control-label">Ubicacion:</label>
                                <select class="form-control" name="sup-pla"
                                    title="Ubicacion que muestra el encargado del area, el sistema toma en cuenta la ubicacion en este campo."
                                    data-toggle="tooltip" required>
                                    <option value="">Ubicacion</option>
                                    <?php foreach ($all_place as $apla): 
                  $con_us = consult_user($apla['pla_resp']);?>
                                    <option value="<?php echo (int)$apla['id'] //Prueba?>">
                                        <?php echo $apla['place'] ?> - Encargado:
                                        (<?php echo remove_junk($con_us['name']); ?>
                                        <?php echo remove_junk($con_us['ap_pat']); ?>
                                        <?php echo remove_junk($con_us['ap_mat']); ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                    </table>

                    <table class="table" style="border-collapse: collapse; width: 100%; display:block;">
                        <tr>
                        <td class="text-center" style="width: 20%;">
                            <label for="Usuario">Solicitante: </label>
                            <select class="form-control" name="us-solicit" required>
                                <option value="">Seleccionar Solicitante:</option>
                                <option value="1">
                                    Seleccionar Solicitante:
                                </option>
                                <?php  
                                foreach ($all_user as $use): 
                                $con_us = consult_user($use['id']);
                                $pla_cons  = consult_place($con_us['pla_us']);
                                $are_cons  = consult_area($con_us['user_dept']);
                                ?>
                                <option value="<?php echo (int)$use['id']; ?>"
                                    <?php if($product['pro_asign'] === $use['id']): echo "selected"; endif; ?>>
                                    <?php echo remove_junk($use['name']); ?>
                                    <?php echo remove_junk($use['ap_pat']); ?>
                                    <?php echo remove_junk($use['ap_mat']); ?> (<?php echo $pla_cons['place'] ?>
                                    - <?php echo $are_cons['area_name'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </td>

                            <td class="text-center" style="width: 20%;">
                                <label class="control-label">Asignar Soporte:</label>
                                <select class="form-control" name="us-assign" required>
                                    <option value="">Seleccionar Usuario</option>
                                    <option value="0">Sin Asignar (General)</option>
                                    <?php  foreach ($all_ussup as $sup): ?>
                                    <option value="<?php echo (int)$sup['id']; ?>">
                                        <?php echo $sup['name'] ?> <?php echo $sup['ap_pat'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>

                        </tr>
                    </table>

                    <table class="table"
                        style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
                        <tr>
                            <th class="text-center" style="width: 2%;">Detalle Inicio para Soporte.</th>
                        </tr>

                        <tr>
                            <td>
                                <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
                                <textarea
                                    onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                    onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                                    type="text" name="sup-det" placeholder="Anotaciones de Soporte." rows="3" cols="130"
                                    maxlength="300" autocomplete="off" required></textarea>
                            </td>
                        </tr>
                    </Table>

                    <table class="table" style="border-collapse: collapse; width: 100%;">
                        <td class="text-center" style="width: 40%;">
                        </td>

                        <td class="text-center" style="width: 5%;">
                            <button class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton"
                                    src=".\libs\css\img\W\back.png">Regresar</button>
                        </td>
                        <td class="text-center" style="width: 5%;">
                            <button class="btn btn-info" type="submit" name="add_support"><img class="img-botton"
                                    src=".\libs\css\img\W\accept.png">Aceptar</button>
                        </td>
                        </tr>
                    </Table>
                </form>

            </div>
        </div>
    </div>
    <?php endif;?>


    <?php include_once('layouts/footer.php'); ?>