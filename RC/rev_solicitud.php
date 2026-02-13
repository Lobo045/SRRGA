<?php  
defined('SITE_ROOT');
echo('SITE_ROOT'); ?>

<?php
  $page_title = 'Atender Solicitud';
  require_once('includes/load.php');
  // page_require_level(9);
  $user = current_user();
  $act_rev = find_by_idact('act_process',(int)$_GET['id']);
  $all_tact = find_allactive('tip_act');
  $all_munact = find_allactive('municipality');
  $all_oact = find_allactive('tip_enc');
  $all_eact = find_allactive('status_sol');
  $all_pact = find_allactive('priority');
  $all_user = find_allactive('users');
  $usname = remove_junk(ucfirst($act_rev['us_add']));
  $see_users = find_nameuser($usname);
  $usname2 = remove_junk(ucfirst($act_rev['us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname3 = remove_junk(ucfirst($act_rev['us_mod']));
  $see_users3 = find_nameuser($usname3);
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $id_sol =  remove_junk(ucfirst($act_rev['id']));
?>

<?php
  $d_tenc = $act_rev['tip_enc'];
  $f_tenc = find_tabla_id('tip_enc',$d_tenc); 

  $d_tact = $act_rev['tip_act'];
  $f_tact = find_tabla_id('tip_act',$d_tact); 

  $d_acto = $act_rev['tip_acto'];
  $f_acto = find_tabla_id('tip_acto',$d_acto); 

  $d_prio = $act_rev['prio_act'];
  $f_prio = find_tabla_id('priority',$d_prio); 

  $d_munic = $act_rev['mun_act'];
  $f_munic = find_tabla_id('municipality',$d_munic); 

  $d_stat = $act_rev['solu_act'];
  $f_stat = find_tabla_id('status_sol',$d_stat); 
?>

<?php 
  // if ($urank === '100')
  // redirect('home.php',false);
  // elseif ($urank === '5')
  // echo'';
  // elseif ($urank === '4')
  // echo'';
  // elseif ($urank === '3')
  // echo'';
  // elseif ($urank === '2')
  // echo'';
  // elseif ($urank === '1')
  // echo'';
  // else
  // redirect('home.php',false);

  
?>

<?php
  if($area === '4' || $area === '24' || $area === '25'){
    if($act_rev['us_are'] === $area){ 
      //OK
    }
    else{
      $session->msg('d','No es el Área que solicita la petición.');
      redirect('solicitud', false);}
  }
?>

<?php
  if(isset($_POST['rev_solicitud'])){
  $req_fields = array('act-sol','act-cade','act-est');
  validate_fields($req_fields);

  if(empty($errors)){
     $act_revt     = remove_junk($db->escape($_POST['act-sol']));
     $act_cade     = remove_junk($db->escape($_POST['act-cade']));
     $act_est      = remove_junk($db->escape($_POST['act-est']));
     $act_tip      = remove_junk($db->escape($act_rev['tip_act']));
     $a_nom        = remove_junk($db->escape($act_rev['nom_reg']));
     $a_appat      = remove_junk($db->escape($act_rev['apepat_reg']));
     $a_apmat      = remove_junk($db->escape($act_rev['apemat_reg']));
     $a_id         = remove_junk($db->escape($act_rev['id']));
     $date         = make_date();
     $query   = "UPDATE act_process SET";
     $query  .=" det_sol_act ='{$act_revt}',cad_act ='{$act_cade}',solu_act ='{$act_est}',us_atend ='{$useradd}',fech_atend ='{$date}'";
     $query  .=" WHERE (id ='{$act_rev['id']}' and solu_act IN (1,2,3,4,6,7) and active = '1');";
     $result = $db->query($query);
             if($result && $db->affected_rows() === 1){
              $berry2 = log_atend($a_id,$act_tip,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
              $session->msg('s',"La Solicitud ha sido Actualizado. ");
               redirect('solicitud.php', false);
             } else {
               $session->msg('d',' Lo siento, Actualización falló.');
               redirect('rev_solicitud.php?id='.$act_rev['id'], false);
             }
 } else{
     $session->msg("d", $errors);
     redirect('rev_solicitud.php?id='.$act_rev['id'], false);
 }
  }
?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Solicitud: <?php echo remove_junk($act_rev['id']);?></span></strong>
    <div class="pull-right">
      <form class="clearfix" method="post" action="report_solENVIMP.php?id=<?php echo (int)$act_rev['id'];?>" target="_blank">
        <td class="text-center">
        <a href="report_solENVIMP.php?id=<?php echo (int)$act_rev['id'];?>" type="submit" name="submitsol" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span>Imprimir</a>
        </td>
      </form>
    </div>
  </div>
  <form method="post" action="rev_solicitud.php?id=<?php echo (int)$act_rev['id'] ?>">
    <table class="table">
      <?php foreach ($f_tenc as $tenc): ?>
        <td class="text-center" style="width: 20%;">
        <label class="control-label text-center">Origen:</label>
        <p class="form-view"><?php echo remove_junk($tenc['name_tip']);?></p>
        </td>
      <?php endforeach; ?>

      <?php foreach ($f_tact as $tact): ?>
        <td class="text-center" style="width: 20%;">
        <label class="control-label text-center">Tipo de Acta:</label>
        <p class="form-view"><?php echo remove_junk($tact['act_name']);?></p>
        </td>
      <?php endforeach; ?>

      <?php foreach ($f_acto as $acto): ?>
        <td class="text-center" style="width: 25%;">
        <label class="control-label text-center">Tipo de Acto:</label>
        <p class="form-view"><?php echo remove_junk($acto['tip_toname']);?></p>
        </td>
      <?php endforeach; ?>

      <?php foreach ($f_prio as $prio): ?>
        <td class="text-center" style="width: 15%;">
        <label class="control-label text-center">Prioridad:</label>
        <p class="form-view"><?php echo remove_junk($prio['prio_name']);?></p>
        </td>
      <?php endforeach; ?>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
        <label class="control-label">No. Solicitud:</label>
        <p class="form-view"><?php echo remove_junk($act_rev['id']);?></p>
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="fech-reg" class="control-label">Ingresado:</label>
        <p class="form-view"><?php echo read_date($act_rev['first_mov']);?></p>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">Ingresado por:</label>
        <?php foreach ($see_users as $see_user): ?>
        <p class="form-view"><?php echo remove_junk($see_user['name']);?></p>
        <?php endforeach; ?>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">Editado por:</label>
        <?php foreach ($see_users3 as $see_user3): ?>
        <p class="form-view"><?php if (remove_junk(ucfirst($act_rev['us_mod'])) === '0') echo 'Sin Editar'; elseif(remove_junk(ucfirst($act_rev['us_mod'])) <> '0')  echo remove_junk($see_user3['name']);?></p>
        <?php endforeach; ?>
      </td>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 100%;">Detalle de Acta</th></tr>
    </table>

    <table class="table">
      <?php if($act_rev['tip_act'] === '1'):?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label class="control-label">Nombre de registrado</label>
          <p class="form-view"><?php echo remove_junk($act_rev['nom_reg']);?> <?php echo remove_junk($act_rev['apepat_reg']);?> <?php echo remove_junk($act_rev['apemat_reg']);?></p>
        </td>
        
        <td class="text-center" style="width: 10%;">
          <label class="control-label">Fecha de Nacimiento</label>
          <p class="form-view"><?php echo read_dateofftime($act_rev['fechnac_reg']);?></p>
        </td>
      </tr>

      <?php elseif($act_rev['tip_act'] === '2'):?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label class="control-label">Nombre del Difunto</label>
          <p class="form-view"><?php echo remove_junk($act_rev['nom_reg']);?> <?php echo remove_junk($act_rev['apepat_reg']);?> <?php echo remove_junk($act_rev['apemat_reg']);?></p>
        </td>
      </tr>
      <?php elseif($act_rev['tip_act'] === '3'): ?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <label class="control-label">Nombre de Conyugue 1</label>
            <p class="form-view"><?php echo remove_junk($act_rev['nom_reg']);?> <?php echo remove_junk($act_rev['apepat_reg']);?> <?php echo remove_junk($act_rev['apemat_reg']);?></p>
          </td>
          <td class="text-center" style="width: 10%;">
            <label class="control-label">Nombre de Conyugue 2</label>
            <p class="form-view"><?php echo remove_junk($act_rev['nom_reg2']);?> <?php echo remove_junk($act_rev['apepat_reg2']);?> <?php echo remove_junk($act_rev['apemat_reg2']);?></p>
          </td>
        </tr>
      <?php endif;?>
    </table>

    <table class="table">
      <tr>
        <td class="text-center" style="width: 5%;">
          <label  class="control-label">No Acta</label>
          <p class="form-view"><?php echo remove_junk($act_rev['no_act']);?></p>
        </td>
        <td class="text-center" style="width: 5%;">
          <label  class="control-label">Libro:</label>
          <p class="form-view"><?php echo remove_junk($act_rev['lib_act']);?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label  class="control-label">Fecha de Registro</label>
          <p class="form-view"><?php echo read_dateofftime($act_rev['fechreg_act']);?></p>
        </td>

        <td class="text-center" style="width: 5%;">
          <label class="control-label">Año de Registro</label>
          <p class="form-view"><?php echo remove_junk($act_rev['anreg_act']);?></p>
        </td>
        <td class="text-center" style="width: 5%;">
          <label class="control-label">Oficialía</label>
          <p class="form-view"><?php echo remove_junk($act_rev['ofi_act']);?></p>
        </td>

        <?php foreach ($f_munic as $munic): ?>
          <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Municipio de Registro:</label>
          <p class="form-view"><?php echo remove_junk($munic['name']);?></p>
          </td>
        <?php endforeach; ?>
      </tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
        <label for="act-cur" class="control-label">CURP en SIRC.</u></label>
        <p class="form-view"><?php echo remove_junk($act_rev['curp_act']);?></p>
      </td>

      <?php if($act_rev['curp_act'] === $act_rev['curp_act_2']): ?>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">No Requiere Actualizar CURP</u></label>
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="act-cur2" class="control-label">CURP Nuevo o Correcto. (No Requiere Actualizar)</u></label>
        <p class="form-view"><?php echo remove_junk($act_rev['curp_act_2']);?></p>
      </td>

      <?php elseif($act_rev['curp_act_2'] === ''): ?>
        <td class="text-center" style="width: 10%;">
        <label class="control-label">X Error Antes de Actualizar App X</u></label>
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="act-cur2" class="control-label">CURP (CURP Nulo, Error Antes de Actualizar App)</u></label>
        <input style="background-color: #D5CF89;" readonly="readonly" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"  placeholder="Ingrese el CURP" maxlength="18" autocomplete="off" value="<?php echo remove_junk($act_rev['curp_act_2']);?>">
      </td>

      <?php elseif($act_rev['curp_act'] === '0'): ?>
      <td class="text-center" style="width: 10%;">
      <label class="control-label">>>>> Agregar CURP >>>></u></label>
      </td>

      <td class="text-center" style="width: 10%;">
      <label for="act-cur2" class="control-label">CURP Nuevo o Correcto. (Agregar CURP)</u></label>
      <input style="background-color: #D5CF89;" readonly="readonly" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"  placeholder="Ingrese el CURP" maxlength="18" autocomplete="off" value="<?php echo remove_junk($act_rev['curp_act_2']);?>">
      </td>

      <?php elseif($act_rev['curp_act'] <> $act_rev['curp_act_2']): ?>
      <td class="text-center" style="width: 10%;">
      <label class="control-label">>>>>Actualizar a este CURP >>>></u></label>
      </td>

      <td class="text-center" style="width: 10%;">
      <label for="act-cur2" class="control-label">CURP Nuevo o Correcto. (Requiere Actualizar)</u></label>
      <input style="background-color: #D58989;" readonly="readonly" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control"  placeholder="Ingrese el CURP" maxlength="18" autocomplete="off" value="<?php echo remove_junk($act_rev['curp_act_2']);?>">
      </td>
      <?php endif;?>
    </table>

    <table class="table">
      <th class="text-center" style="width: 30%;">Cadena Generada con Datos de Esta Solicitud: 
      <u style="color: 	#B22222">
      <?php
      $n = 5;
      printf('%01d', $act_rev['tip_act']);
      printf('%02d', '19');
      printf('%03d', $act_rev['mun_act']);
      printf('%04d', $act_rev['ofi_act']);
      printf('%04d', $act_rev['anreg_act']);
      printf('%05d', $act_rev['no_act']);
      printf('%01d', '0');
      ?></u></th>

      <th class="text-center" style="width: 30%;">Con BIS "1" de esta Solicitud: 
      <u style="color: 	#B22222"><?php
      $n = 5;
      printf('%01d', $act_rev['tip_act']);
      printf('%02d', '19');
      printf('%03d', $act_rev['mun_act']);
      printf('%04d', $act_rev['ofi_act']);
      printf('%04d', $act_rev['anreg_act']);
      printf('%05d', $act_rev['no_act']);
      printf('%01d', '1');
      ?></u></th>
    </table>  

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Detalle de Solicitud</th></tr>
      <tr>
      <td class="text-center">
      <p class="form-view"><?php echo remove_junk($act_rev['rep_act']);?></p>
      </td>
      </tr>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Respuesta:</th></tr>
      <tr>
      <td align = "center">
      <p><span id="counted"></span></p>
      <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="act-sol" placeholder="Escriba la Solucion" rows="3" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($act_rev['det_sol_act']);?></textarea>
      </td>
      </tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 15%;">
        <label for="act-cade" class="control-label">Cadena:</label>
        <input type="number" class="form-control" name="act-cade" placeholder="Escriba la Cadena de SIDEA" autocomplete="off" value="<?php echo remove_junk($act_rev['cad_act']);?>" required>
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="act-est" class="control-label">Seleccionar Estado:</label>
        <select class="form-control" name="act-est" required>
        <option value="">Sin Estado</option>
        <?php  foreach ($all_eact as $eact): ?>
        <option  value="<?php echo (int)$eact['id']; ?>" <?php if($act_rev['solu_act'] === $eact['id']): echo "Selected"; endif; ?> >
        <?php echo $eact['name_tipo'] ?></option>
        <?php endforeach; ?>
        </select>
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="fech-sol" class="control-label">Atendido el:</label>
        <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php echo read_date($act_rev['fech_atend']);?>">
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="fech-sol" class="control-label">Atendio:</label>
        <?php foreach ($see_users2 as $see_user2): ?>
          <p class="form-view"><?php if (remove_junk(ucfirst($act_rev['us_atend'])) === '0') echo 'No Atendido'; elseif(remove_junk(ucfirst($act_rev['us_atend'])) <> '0') echo remove_junk($see_user2['name']);?></p>
        <?php endforeach; ?>
      </td>
    </table>

    <table class="table">
      <td class="text-center">
      <div class="pull-right">
        <a class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        <a href="report_solENVIMP.php?id=<?php echo (int)$act_rev['id'];?>" type="submit" name="submitsol" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span>Imprimir</a>
        <button type="submit" name="rev_solicitud" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-menu-right"></span>Aceptar</button>
      </div>
      </td>
    </table>

    <?php if($act_rev['X'] === '0'): ?>
      <?php if($act_rev['tip_act'] === '1'): ?>
      <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
      <td>
      <label  class="control-label">Codigo Individuo (Seleccionar y Ctrl + A)</label>
      <div>
      <textarea class="textarea" wrap="off" cols="40" rows="2" readonly>
      SELECT CLAVE_ALFA,CLAVE_HOMO,FECHA_NACI,NACIMIENTO,MATRIMONIO,DEFUNCION
      ,DIVORCIO,SEXO,NOMBRE,APELLIDO_PATERNO,APELLIDO_MATERNO,CURP,CLAVE_ALFA_PADRE,CLAVE_ALFA_MADRE 
      FROM RC_INDIVIDUO F WHERE F.APELLIDO_PATERNO = '<?php echo remove_junk($act_rev['apepat_reg']);?>' AND F.APELLIDO_MATERNO = '<?php echo remove_junk($act_rev['apemat_reg']);?>' 
      AND F.NOMBRE LIKE '<?php echo remove_junk($act_rev['nom_reg']);?>' FOR UPDATE</textarea>
      </div>
      </td>

      <td>
      <label  class="control-label">Codigo Acta (Seleccionar y Ctrl + A)</label>
      <div>
      <textarea class="textarea" wrap="off" cols="40" rows="2" readonly>
      SELECT A.CLAVE_ALFA,A.CLAVE_HOMO,A.LIBRO,A.TOMO,A.FOJA,A.ACTA,A.BIS,
      A.FECHA_REGI,A.ANIO_REGI,A.OFICIALIA,A.MUNICIPIO_REGI,A.CERT_NACI,A.nombre_padre,
      A.paterno_padre,A.materno_padre,NALIDAD_PADRE,PAIS_NACI_PADRE,ENT_NACI_PADRE,MUN_NACI_PADRE,
      A.nombre_madre,A.paterno_madre,A.materno_madre,NALIDAD_MADRE,PAIS_NACI_MADRE,ENT_NACI_MADRE,MUN_NACI_MADRE
      FROM Rc_Nacimiento A
      WHERE A.Anio_Regi = '<?php echo remove_junk($act_rev['anreg_act']);?>' AND a.oficialia = '<?php echo remove_junk($act_rev['ofi_act']);?>' and a.municipio_regi = '<?php echo remove_junk($act_rev['mun_act']);?>' and a.acta = '<?php echo remove_junk($act_rev['no_act']);?>' FOR UPDATE</textarea>
      </div>
      </td>

      <td>
      <div>
      <label  class="control-label">Codigo SIDEA</label>
      </div>
      <div>
      <label  class="control-label">(Seleccionar, Ctrl + A y Ctrl + C para Copiar)</label>
      </div>
      <div>
      <textarea class="textarea" wrap="off" cols="40" rows="2" readonly>
      Select CADENA,CO_FECHA_REGISTRO,PE_NOMBRES,PE_PRIMERAPELLIDO,PE_SEGUNDOAPELLIDO,
      PE_FECHANACIMIENTO,PE_CURP,OT_ERRORORIGEN from interconexion.nrc_Nacimientos a
      where a.anioregistro = '<?php echo remove_junk($act_rev['anreg_act']);?>' and a.oficialia = '<?php echo remove_junk($act_rev['ofi_act']);?>' 
      and a.municipioregistro = '<?php echo remove_junk($act_rev['mun_act']);?>' and a.numeroacta = '<?php echo remove_junk($act_rev['no_act']);?>'</textarea>
      </div>
      </td>
      </table>

      <?php elseif($act_rev['tip_act'] === '2'): ?>
      <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
      <td class="text-center col-md-2"> 
      <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%; background-color: #b7a2f6;">

      <td>
      <label  class="control-label">Codigo Individuo (Seleccionar y Ctrl + A)</label>
      <div>
      <textarea class="textarea" wrap="off" cols="40" rows="2" readonly>
      SELECT CLAVE_ALFA,CLAVE_HOMO,FECHA_NACI,NACIMIENTO,MATRIMONIO,DEFUNCION
      ,DIVORCIO,SEXO,NOMBRE,APELLIDO_PATERNO,APELLIDO_MATERNO,CURP,CLAVE_ALFA_PADRE,CLAVE_ALFA_MADRE 
      FROM RC_INDIVIDUO F WHERE F.APELLIDO_PATERNO = '<?php echo remove_junk($act_rev['apepat_reg']);?>' AND F.APELLIDO_MATERNO = '<?php echo remove_junk($act_rev['apemat_reg']);?>' 
      AND F.NOMBRE LIKE '<?php echo remove_junk($act_rev['nom_reg']);?>' FOR UPDATE</textarea>
      </div>
      </td>

      <td>
      <label  class="control-label">Acta de Defuncion (Seleccionar y Ctrl + A)</label>
      <div>
      <textarea class="textarea" wrap="off" cols="40" rows="2" readonly>
      SELECT CLAVE_ALFA, CLAVE_HOMO, LIBRO,TOMO, FOJA, ACTA, BIS, FECHA_REGI, ANIO_REGI, OFICIALIA, 
      MUNICIPIO_REGI, CERTIFICADO_MEDICO FROM Rc_Defuncion A 
      WHERE A.Anio_Regi = '<?php echo remove_junk($act_rev['anreg_act']);?>' AND a.oficialia = '<?php echo remove_junk($act_rev['ofi_act']);?>' and a.municipio_regi = '<?php echo remove_junk($act_rev['mun_act']);?>' and a.acta = '<?php echo remove_junk($act_rev['no_act']);?>' FOR UPDATE</textarea>
      </div>
      </td>

      <td>
      <label  class="control-label">Defuncion SIDEA (Seleccionar y Ctrl + A)</label>
      <div>
      <textarea class="textarea" wrap="off" cols="40" rows="2" readonly>
      SELECT CADENA,OT_CERTIFICADO_DE,CO_FECHA_REGISTRO,NUMEROACTA,PE_NOMBRES,PE_PRIMERAPELLIDO,
      PE_SEGUNDOAPELLIDO,PE_EDAD,OT_ERRORORIGEN from interconexion.nrc_DEFUNCIONES a
      where a.anioregistro = '<?php echo remove_junk($act_rev['anreg_act']);?>' and a.oficialia = '<?php echo remove_junk($act_rev['ofi_act']);?>' and a.municipioregistro = '<?php echo remove_junk($act_rev['mun_act']);?>' and a.numeroacta = '<?php echo remove_junk($act_rev['no_act']);?>'</textarea>
      </div>
      </td>
      </table>

      <?php elseif($act_rev['tip_act'] === '3'): ?>
      <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
      <td class="text-center col-md-2"> 
      <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%; background-color: #ffbf80;">

      <td>
      <label  class="control-label">Codigo Individuo (Seleccionar y Ctrl + A)</label>
      <div>
      <textarea class="textarea" wrap="off" cols="40" rows="2" readonly>
      SELECT CLAVE_ALFA,CLAVE_HOMO,FECHA_NACI,NACIMIENTO,MATRIMONIO,DEFUNCION
      ,DIVORCIO,SEXO,NOMBRE,APELLIDO_PATERNO,APELLIDO_MATERNO,CURP,CLAVE_ALFA_PADRE,CLAVE_ALFA_MADRE 
      FROM RC_INDIVIDUO F WHERE F.APELLIDO_PATERNO = '<?php echo remove_junk($act_rev['apepat_reg']);?>' AND F.APELLIDO_MATERNO = '<?php echo remove_junk($act_rev['apemat_reg']);?>' 
      AND F.NOMBRE LIKE '<?php echo remove_junk($act_rev['nom_reg']);?>' FOR UPDATE</textarea>
      </div>
      </td>

      <td>
      <label  class="control-label">Acta de Matrimonio (Seleccionar y Ctrl + A)</label>
      <div>
      <textarea class="textarea" wrap="off" cols="40" rows="2" readonly>
      SELECT CLAVE_HOMO_EL, LIBRO,TOMO, FOJA, ACTA, BIS, FECHA_REGI, ANIO_REGI, 
      OFICIALIA, MUNICIPIO_REGI FROM Rc_Matrimonio A WHERE A.Anio_Regi = '<?php echo remove_junk($act_rev['anreg_act']);?>' 
      and a.oficialia = '<?php echo remove_junk($act_rev['ofi_act']);?>' and a.municipio_regi = '<?php echo remove_junk($act_rev['mun_act']);?>' and a.acta = '<?php echo remove_junk($act_rev['no_act']);?>' FOR UPDATE</textarea>
      </div>
      </td>

      <td>
      <label  class="control-label">Matrimonio SIDEA (Seleccionar y Ctrl + A)</label>
      <div>
      <textarea class="textarea" wrap="off" cols="40" rows="2" readonly>
      select CADENA,P1_NOMBRES,P1_PRIMERAPELLIDO,P1_SEGUNDOAPELLIDO,P2_NOMBRES,P2_PRIMERAPELLIDO,P2_SEGUNDOAPELLIDO,CN_FECHAACTUALIZACION,OT_ERRORORIGEN from interconexion.nrc_Matrimonios a
      where a.anioregistro = '<?php echo remove_junk($act_rev['anreg_act']);?>' and a.oficialia = '<?php echo remove_junk($act_rev['ofi_act']);?>' and a.municipioregistro = '<?php echo remove_junk($act_rev['mun_act']);?>' and a.numeroacta = '<?php echo remove_junk($act_rev['no_act']);?>'</textarea>
      </div>
      </td>
      </table>

      <?php endif;?>
    <?php endif;?>
  </form>
</div></div></div>

<?php include_once('layouts/footer.php'); ?>
