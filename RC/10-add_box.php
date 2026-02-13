<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registro de Cajas';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user           = current_user();
  $all_categories = find_all('categories');
  $all_place      = find_ofi_place_active('places');
  $all_tact       = find_allactive('tip_act');
  $all_pact       = find_allactivedesc('priority');
  $all_munact     = find_allactive('municipality');
  $all_ussup      = find_allactivesuport('users');
  $all_user       = find_allOrdus('users');
  $useradd        = $_SESSION["user_id"];
  $urank          = remove_junk(ucfirst($user['user_level']));
  $area           = remove_junk(ucfirst($user['user_dept']));
  $encus          = remove_junk(ucfirst($user['user_enc']));
  $uaenc          = remove_junk(ucfirst($user['user_enc']));
  $data_rem       = secure_rem_alm($_GET['remesa']);
  $box_rem        = box_alm_id((int)$_GET['remesa'],'10','DESC');
  $all_format     = find_all('rc_alm_form');
  $date           = make_date();
  $usare          = remove_junk(ucfirst($user['user_dept']));
?>

<?php
// Seguridad F-1
  $id = $_GET['remesa'];
  $secure = secure_rem_alm((int)$_GET['remesa']); 
  $rem_inf = box_inf('rc_alm_rem',(int)$_GET['remesa']);
  //Si no se encuentra el Dato Redirigir
  if(!$rem_inf)
  {
    $session->msg("d","No se encuentra el Lote.");
    redirect('10-control_rem');
  }
?>  

<?php
// Seguridad F-2
 foreach ($secure as $sec):?>
  <?php 
  $secure_2 = count_box_alm($_GET['remesa']); 
  $secure_3 = remove_junk($sec['format_alm']);
  ?>
  <?php foreach ($secure_2 as $sec2):?>
  <?php
  if(remove_junk($sec['box_tot']) <= remove_junk($sec2['COUNT(*)']))
  {
  $session->msg("w","Lote con cajas completas.");
  $update_2 = box_update($id,$useradd,$date);
  redirect('10-control_rem?RC=Completo');
  }
  ?>
  <?php endforeach; ?>
  <?php endforeach; ?>

  <?php foreach ($rem_inf as $box):?>
  <?php //Datos de Inicio de Form
  $rem_alm        = remove_junk($box['id']);
  $ra1_alm_b      = remove_junk($box['ra1_alm']);
  $ra2_alm_b      = remove_junk($box['ra2_alm']);
  $ord_alm        = remove_junk($box['ord_alm']);
  $box_alm_t_b        = remove_junk($box['box_tot']);
  $format_cant_b  = remove_junk($box['format_cant']);
  $box_secure     = remove_junk($box['id']);
  ?>
  <?php endforeach; ?>

  <?php foreach ($secure as $sec):?>
  <?php $contbox = count_box_alm($sec['id']); ?>
  <?php foreach ($contbox as $cont):?>
  <?php 
  $sec_1 = remove_junk($sec['box_tot']);
  $sec_2 = remove_junk($cont['COUNT(*)']); 
  $sec_2 = $sec_2 +1
  ?>
  <?php endforeach; ?>
<?php endforeach; ?>

<?php
//marca Cantidad por caja de Remesa en cada Caja
  $data_form  = secure_rem_alm($_GET['remesa']);
  foreach ($data_form as $dform): //Indicacion
  $d_form   = remove_junk($dform['format_one_box']);
  endforeach;

  $sec_f_5  = secure_form_5($secure_3);
  foreach ($sec_f_5 as $sf5):
  $cant_form   = remove_junk($sf5['format_cant']);
  endforeach;

  $secure_rang_1  = remove_junk($db->escape($_POST['ra1-alm']));
  $sec_alm_5_a   = secure_alm_5_a($secure_rang_1,$cant_form,$secure_3);
  foreach ($sec_alm_5_a as $sa5_a):
  $sec_a_5_a = remove_junk($sa5_a['id']); 
  endforeach;

  $secure_rang_2 = remove_junk($db->escape($_POST['ra2-alm']));
  $sec_alm_5_b   = secure_alm_5_b($secure_rang_2,$cant_form ,$secure_3);
  foreach ($sec_alm_5_b as $sa5_b):
  $sec_a_5_b = remove_junk($sa5_b['id']); 
  endforeach;

  $data_consec  = secure_box_1($secure_3,$_GET['remesa']);
  $data_consec_2  = secure_box_count($secure_3,$_GET['remesa']);
  foreach ($data_consec as $dconse):
  $d_consec   = remove_junk($dconse['ra2_alm']);
  endforeach;
  foreach ($data_consec_2 as $dconse_2):
  $d_consec_sec_2 = remove_junk($dconse_2['COUNT(*)']);
  endforeach;
?>

<?php
// Star IF-ELSEIF    
if(empty($d_consec_sec_2)):
  {// Start-I
    if(isset($_POST['10-add_box'])){
    $req_fields = array('box-alm');
    validate_fields($req_fields);
    // Start-H
      if(empty($errors)){
      $date       = make_date();
      $mounth     = date('m');
      $year       = date('Y');
      $usasign    = $useradd;
      $ussoli     = $useradd;
      $box_alm    = remove_junk($db->escape($_POST['box-alm']));
      $rang1_alm  = remove_junk($db->escape($_POST['ra1-alm']));
      $rang2_alm  = remove_junk($db->escape($_POST['ra2-alm']));
      $total_alm  = ($rang2_alm - $rang1_alm +1);
      $box_idex   = remove_junk($db->escape($_POST['box-idex']));
      $box_ordex  = remove_junk($db->escape($_POST['box-ordex']));
      $det_alm    = remove_junk($db->escape($_POST['det-alm']));
      if ($rang1_alm < $ra1_alm_b){
        $session->msg('d','El folio: '.$rang1_alm.' debe ser superior que '.$ra1_alm_b.', debe estar dentro del rango de lote');
        redirect('10-add_box?remesa='.$_GET['remesa'], false);
      } 
      else{
        if ($rang2_alm > $ra2_alm_b){
          $session->msg('d','El folio: '.$rang2_alm.' debe ser inferior que '.$ra2_alm_b.', debe estar dentro del rango de lote');
          redirect('10-add_box?remesa='.$_GET['remesa'], false);
        } 
        else{
      // Start-F
              if ($sec_a_5_a > 0){
                $session->msg('d','El folio: '.$rang1_alm.' en el rango ya esta ingresado');
                redirect('10-add_box?remesa='.$_GET['remesa'], false);
              } 
              else{
              // Start-E
                if ($sec_a_5_b > 0){
                  $session->msg('d','El folio: '.$rang2_alm.' en el rango rango ya esta ingresado');
                  redirect('10-add_box?remesa='.$_GET['remesa'], false);
                } 
                else{
                // Start-D
                  if($total_alm <> $d_form){
                    $session->msg('d','El rango debe ser igual a '.$d_form.' del rango de folios '.$rang1_alm.' a '.$rang2_alm. ' = '.$total_alm.' formatos.');
                    redirect('10-add_box?remesa='.$_GET['remesa'], false);
                  } 
                  else 
                  {

                  // Start-C  
                    if ($rang1_alm <> $ra1_alm_b){
                    $session->msg('d','El folio: '.$rang1_alm.', no es consecutivo del Rango inicial de la primera caja '.$ra1_alm_b.'.');
                    redirect('10-add_box?remesa='.$_GET['remesa'], false);
                    } 
                    else 
                    {
                      $query      = "INSERT INTO rc_alm_box (";
                      $query     .=" us_soli,box_ord,format_alm,box_alm,ra1_alm,ra1_alm_sec,ra2_alm,descrip_alm,tot_alm,rem_alm,box_cont_sec,pla_alm,mounth_alm,year_alm,ofi_alm,mun_alm,us_add,first_mov,urank,us_are,us_enc,us_assign,are_assign,solu_alm";
                      $query     .=") VALUES (";
                      $query     .=" '{$ussoli}','{$box_ordex}','{$secure_3}','{$box_alm}','{$rang1_alm}','{$rang1_alm}','{$rang2_alm}','{$det_alm}','{$total_alm}','{$box_idex}','{$d_form}','56','{$mounth}','{$year}','0','39','{$useradd}','{$date}','{$urank}','{$area}','{$encus}','0','1','1'";
                      $query     .=")"; 


                    // Start-B
                      if($sec_1 <= $sec_2)
                      {
                      $update_1 = rem_box_update($id,$useradd,$date);
                      }
                    // End-B

                    // Start-A
                      if($db->query($query)){
                      $session->msg('s',"Registro Agregado Correctamente - Filtro (Inicio)");
                      redirect('10-add_box?remesa='.$_GET['remesa'], false);
                      } 
                      else
                      {
                        $session->msg('d',' Lo siento, Registro falló.');
                        redirect('10-add_box?remesa='.$_GET['remesa'], false);
                      }
                    // End-A
                    }
                  // End-C

                  } 
                // End-D
                } 
              // End-E
              }
            // End-F
      } 
    }
  }
      else{
      $session->msg("d", $errors);
      redirect('10-add_box?remesa='.$_GET['remesa'],false);
      }
    // End-H
    }
  // End-I
  }

elseif($d_consec_sec_2 > 0):
  {// Start-I
    if(isset($_POST['10-add_box'])){
    $req_fields = array('box-alm');
    validate_fields($req_fields);
    // Start-H
      if(empty($errors)){
      $date       = make_date();
      $mounth     = date('m');
      $year       = date('Y');
      $usasign    = $useradd;
      $ussoli     = $useradd;
      $box_alm    = remove_junk($db->escape($_POST['box-alm']));
      $rang1_alm  = remove_junk($db->escape($_POST['ra1-alm']));
      $rang2_alm  = remove_junk($db->escape($_POST['ra2-alm']));
      $total_alm  = ($rang2_alm - $rang1_alm +1);
      $box_idex   = remove_junk($db->escape($_POST['box-idex']));
      $box_ordex  = remove_junk($db->escape($_POST['box-ordex']));
      $det_alm    = remove_junk($db->escape($_POST['det-alm']));
      if ($rang1_alm < $ra1_alm_b){
        $session->msg('d','El folio: '.$rang1_alm.' debe ser superior que '.$ra1_alm_b.', debe estar dentro del rango de lote');
        redirect('10-add_box?remesa='.$_GET['remesa'], false);
      } 
      else{

        if ($rang2_alm > $ra2_alm_b){
          $session->msg('d','El folio: '.$rang2_alm.' debe ser inferior que '.$ra2_alm_b.', debe estar dentro del rango de lote');
          redirect('10-add_box?remesa='.$_GET['remesa'], false);
        } 
        else{
          // Start-G
            if ($rang1_alm <> $d_consec+1){
              $session->msg('d','El folio: '.$rang1_alm.', no es consecutivo de '.$d_consec.'.');
              redirect('10-add_box?remesa='.$_GET['remesa'], false);
            } 
            else{
            // Start-F
              if ($sec_a_5_a > 0){
                $session->msg('d','El folio: '.$rang1_alm.' en el rango ya esta ingresado');
                redirect('10-add_box?remesa='.$_GET['remesa'], false);
              } 
              else{
              // Start-E
                if ($sec_a_5_b > 0){
                  $session->msg('d','El folio: '.$rang2_alm.' en el rango rango ya esta ingresado');
                  redirect('10-add_box?remesa='.$_GET['remesa'], false);
                } 
                else{
                // Start-D
                  if($total_alm <> $d_form){
                    $session->msg('d','El rango debe ser igual a '.$d_form.' del rango de folios '.$rang1_alm.' a '.$rang2_alm. ' = '.$total_alm.' formatos.');
                    redirect('10-add_box?remesa='.$_GET['remesa'], false);
                  } 
                  else 
                  {
                  // Start-C  
                    if($rang2_alm <= $rang1_alm){
                      $session->msg('d',' El Rango del Folio Final no debe ser mayor que el Inicial.');
                      redirect('10-add_box?remesa='.$_GET['remesa'], false);
                    } 
                    else 
                    {
                      $query      = "INSERT INTO rc_alm_box (";
                      $query     .=" us_soli,box_ord,format_alm,box_alm,ra1_alm,ra1_alm_sec,ra2_alm,descrip_alm,tot_alm,rem_alm,box_cont_sec,pla_alm,mounth_alm,year_alm,ofi_alm,mun_alm,us_add,first_mov,urank,us_are,us_enc,us_assign,are_assign,solu_alm";
                      $query     .=") VALUES (";
                      $query     .=" '{$ussoli}','{$box_ordex}','{$secure_3}','{$box_alm}','{$rang1_alm}','{$rang1_alm}','{$rang2_alm}','{$det_alm}','{$total_alm}','{$box_idex}','{$d_form}','56','{$mounth}','{$year}','0','39','{$useradd}','{$date}','{$urank}','{$area}','{$encus}','0','1','1'";
                      $query     .=")"; 
                    // Start-B
                      if($sec_1 <= $sec_2)
                      {
                      $update = rem_box_update($id,$useradd,$date);
                      }
                    // End-B
                    // Start-A
                      if($db->query($query)){
                      $session->msg('s',"Registro Agregado Correctamente Filtro (B)");
                      redirect('10-add_box?remesa='.$_GET['remesa'], false);
                      } 
                      else
                      {
                        $session->msg('d',' Lo siento, Registro falló.');
                        redirect('10-add_box?remesa='.$_GET['remesa'], false);
                      }
                    // End-A
                    }
                  // End-C
                  } 
                // End-D
                } 
              // End-E
              }
            // End-F
            } 
          // End-G
      } 
    }
  }
      else{
      $session->msg("d", $errors);
      redirect('10-add_box?remesa='.$_GET['remesa'],false);
      }
    // End-H
    }
  // End-I
  }
endif;
// End IF-ELSEIF 
?>

<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
  <div class="row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>
  

  <?php
  $format_inf     = format_detail($secure_3['format_alm']); //Muestra Tipo de Formato
  $format_name    = remove_junk($format_inf['format_name']);
  $format_panel   = remove_junk($format_inf['panel_type']);
  ?>


    <div class="col-md-12">
    <div class="panel panel-default">
    <div class="<?php echo remove_junk($format_panel)?> clearfix">
    <strong><img class="img-tittle" src=".\libs\css\img\B\note.png"><span>Registro de Caja de <?php echo remove_junk($format_name)?></span></strong>
    </div>

    <form method="post" action="10-add_box?remesa=<?php echo (int)$_GET['remesa'];?>" class="clearfix">
    <table class="table">
    <thead>
      <tr>
      <th class="text-center" style="width: 20%;"></th>
      <th class="text-center" style="width: 20%;"></th>
      <th class="text-center" style="width: 20%;">Datos de Lote.</th>
      <th class="text-center" style="width: 20%;"></th>
      <th class="text-center" style="width: 20%;"></th>
      </tr>
    </thead>
    <tbody>
    <tr>
    <td class="text-center" style="width: 10%;">
      <label class="control-label">Orden:</label>
          <p class="form-view"><?php echo remove_junk($ord_alm);?></p>
      </td>

      <td class="text-center" style="width: 10%;">
      <label class="control-label">Rango de Folio en Lote:</label>
          <p class="form-view"><?php echo remove_junk($ra1_alm_b);?> - <?php echo remove_junk($ra2_alm_b);?></p>
      </td>

      <td class="text-center" style="width: 10%;">
      <label class="control-label">Cantidad de cajas en lote:</label>
          <p class="form-view"><?php echo remove_junk($box_alm_t_b);?></p>
      </td>

      <td class="text-center" style="width: 10%;">
      <label class="control-label">Total de Formatos:</label>
          <p class="form-view"><?php echo remove_junk($format_cant_b);?></p>
      </td>
    </tr>
    </tbody>
    </table>

    <table class="table">
    <thead>
      <tr>
      <th class="text-center" style="width: 20%;"></th>
      <th class="text-center" style="width: 40%;">Registro de caja para Formato Unico.</th>
      <th class="text-center" style="width: 30%;"></th>
      </tr>
    </thead>
    <tbody>
    <tr>
      <td class="text-center"></td>
      <td class="text-center"><label for="box-alm" class="control-label">Identificador Caja:</label>
      <input type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" / class="text-center form-control form-number" id="boxav-X" name="box-alm" placeholder="Ingrese numero para identificar" required>
      <input hidden id="remesa" name="box-idex" value="<?php echo remove_junk($rem_alm);?>">
      <input hidden name="box-ordex" value="<?php echo remove_junk($ord_alm);?>"></td>
      <td class="text-center">
      <div id="result-boxav"></div>
    </td>
    </tr>

    <tr>
    <th class="text-center" style="width: 20%;">
    </th>
    <th class="text-center" style="width: 20%;">
    <label for="control-label" class="control-label">Rango Folios:</label>
    </th>
    <th class="text-center" style="width: 20%;">
    </th>
    <tr>
    </tbody>
    </table>

    <table>
    <thead>
    <tr>
    <th class="text-center" style="width: 20%;"></th>
    <th class="text-center" style="width: 20%;"></th>
    <th class="text-center" style="width: 1%;"></th>
    <th class="text-center" style="width: 20%;"></th>
    <th class="text-center" style="width: 20%;"></th>
    <tr>
    </thead>

  <?php if($secure_3 === '1'): //Formato Unico?>
    <tbody>
    <td class="text-center">
    <input type="text" class="text-center form-control form-number-1" id="ran1" name="ra1-alm" placeholder="Inicio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
    </td>
    <td class="text-center" style="width: 5%;">
    <div id="result-ran1"></div>
    </td>
    <td class="text-center" style="width: 1%;"><b>a</b></td>
    <td class="text-center" style="width: 10%;">
    <input type="text" class="text-center form-control form-number-2" id="ran2" name="ra2-alm" placeholder="Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
    </td>
    <td class="text-center" style="width: 5%;">
    <div id="result-ran2"></div>
    </td>
    </table>
    </td>
    </tr>
    </tbody>
  <?php endif;?>

  <?php if($secure_3 === '2'): //Formato Unico Homologado?>
    <tbody>
    <td class="text-center">
    <input type="text" class="text-center form-control form-number-1" id="ran1_2" name="ra1-alm" placeholder="Inicio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
    </td>
    <td class="text-center" style="width: 5%;">
    <div id="result-ran1_2"></div>
    </td>
    <td class="text-center" style="width: 1%;"><b>a</b></td>
    <td class="text-center" style="width: 10%;">
    <input type="text"  class="text-center form-control form-number-2" id="ran2_2" name="ra2-alm" placeholder="Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
    </td>
    <td class="text-center" style="width: 5%;">
    <div id="result-ran2_2"></div>
    </td>
    </table>
    </td>
    </tr>
    </tbody>
  <?php endif;?>

  <?php if($secure_3 === '3'): //Formato Orden Inhumacion?>
    <tbody>
    <td class="text-center">
    <input type="text"  class="text-center form-control form-number-1" id="ran1_3" name="ra1-alm" placeholder="Inicio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
    </td>
    <td class="text-center" style="width: 5%;">
    <div id="result-ran1_3"></div>
    </td>
    <td class="text-center" style="width: 1%;"><b>a</b></td>
    <td class="text-center" style="width: 10%;">
    <input type="text"  class="text-center form-control form-number-2" id="ran2_3" name="ra2-alm" placeholder="Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
    </td>
    <td class="text-center" style="width: 5%;">
    <div id="result-ran2_3"></div>
    </td>
    </table>
    </td>
    </tr>
    </tbody>
  <?php endif;?>

  <?php if($secure_3 === '4'): ?>
    <tbody>
    <td class="text-center">
    <input type="text" class="text-center form-control form-number-1" id="ran1_4" name="ra1-alm" placeholder="Inicio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
    </td>
    <td class="text-center" style="width: 5%;">
    <div id="result-ran1_4"></div>
    </td>
    <td class="text-center" style="width: 1%;"><b>a</b></td>
    <td class="text-center" style="width: 10%;">
    <input type="text" class="text-center form-control form-number-2" id="ran2_4" name="ra2-alm" placeholder="Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
    </td>
    <td class="text-center" style="width: 5%;">
    <div id="result-ran2_4"></div>
    </td>
    </table>
    </td>
    </tr>
    </tbody>
  <?php endif;?>
    
  <?php if($secure_3 === '5'): //Formato Solicitud de Divorcio?>
    <tbody>
    <td class="text-center">
    <input type="text" class="text-center form-control form-number-1" id="ran1_5" name="ra1-alm" placeholder="Inicio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
    </td>
    <td class="text-center" style="width: 5%;">
    <div id="result-ran1_5"></div>
    </td>
    <td class="text-center" style="width: 1%;"><b>a</b></td>
    <td class="text-center" style="width: 10%;">
    <input type="text" class="text-center form-control form-number-2" id="ran2_5" name="ra2-alm" placeholder="Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
    </td>
    <td class="text-center" style="width: 5%;">
    <div id="result-ran2_5"></div>
    </td>
    </table>
    </td>
    </tr>
    </tbody>
  <?php endif;?>

  <?php if($secure_3 >= '6'): //Formato no configurado?>
    <tbody>
    <td class="text-center">
    <input type="text" class="text-center form-control form-number-1" name="ra1-alm" placeholder="Inicio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
    </td>
    <td class="text-center" style="width: 5%;">
    <div ></div>
    </td>
    <td class="text-center" style="width: 1%;"><b>a</b></td>
    <td class="text-center" style="width: 10%;">
    <input type="text" class="text-center form-control form-number-2" name="ra2-alm" placeholder="Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
    </td>
    <td class="text-center" style="width: 5%;">
    <div ></div>
    </td>
    </table>
    </td>
    </tr>
    </tbody>
  <?php endif;?>



  </table>

<table class="table">
<tr>
<th class="text-center" style="width: 2%;">Detalle del la Caja. (Opcional)</th>
</tr>
<tr>
<td>
<p>Maximo: 300 Caracteres:<span id="counted"></span></p>
<textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" name="det-alm" placeholder="Escriba los detalles del lote." rows="3" cols="130" maxlength="300"></textarea>
</td>
</tr>
</table>

    <table>
    <td class="text-center" style="width: 40%;">
    </td>
    <td class="text-center" style="width: 5%;">
    <a href="10-control_box?remesa=<?php echo $_GET['remesa'];?>" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\back.png">Cancelar</a>
    </td>
    <td class="text-center" style="width: 5%;">
    <button class="btn btn-info" type="submit" name="10-add_box"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar</button>
    </td>
    </tr>
    </Table>
    </form>
    </div>
    </div>
    </div>

<div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-headingop clearfix">
  <strong>
  <img class="img-tittle" src=".\libs\css\img\B\note.png">
  <?php foreach ($data_rem as $rem):?>
  <span>Ultimas Caja Regitradas</span>
  <?php endforeach; ?>
  </strong>
  </div>
  <div class="panel-body">
  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 1%;">#</th>
  <th class="text-center" style="width: 5%;">Num. Caja:</th>
  <th class="text-center" style="width: 5%;">Rango de Formatos:</th>
  <th class="text-center" style="width: 5%;">Estado de Caja:</th>
  <th class="text-center" style="width: 5%;">Total:</th>
  <th class="text-center" style="width: 5%;">Ingreso:</th>
  <th class="text-center" style="width: 5%;">Ingreso:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($box_rem as $box):?>
  <tr>
  <td class="text-center"> <?php echo count_id();?></td>
  <td class="text-center"> <?php echo remove_junk($box['box_alm']); ?></td>
  <td class="text-center"> <?php echo remove_junk($box['ra1_alm']); ?> a <?php echo remove_junk($box['ra2_alm']); ?></td>
  <td class="text-center">
  <?php if(remove_junk($box['tot_alm']) === $d_form)
  {echo'<span class="label label-success">Correcto</span>';}
  else
  {echo'<span class="label label-danger">incorrecto</span>';} ?>
  </td>
  <td class="text-center"> <?php echo remove_junk($box['tot_alm']); ?></td>
  <td class="text-center"> <?php echo read_date($box['first_mov']); ?></td>
  <td class="text-center"> <?php echo remove_junk($box['usname']); ?></td>
  </tr>
  <?php endforeach; ?>
  </tbody>
  </table>
  </div>
  </div>
  </div>

  
<?php include_once('layouts/footer.php'); ?>
