<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registro de Cajas';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user           = current_user();
  $all_ussup      = find_allactivesuport('users');
  $all_user       = find_allOrdus('users');
  $all_sform      = find_allactive('rc_status_format');
  $useradd        = $_SESSION["user_id"];
  $urank          = remove_junk(ucfirst($user['user_level']));
  $area           = remove_junk(ucfirst($user['user_dept']));
  $encus          = remove_junk(ucfirst($user['user_enc']));
  $uaenc          = remove_junk(ucfirst($user['user_enc']));
  $data_rem       = secure_rem_alm($_GET['remesa']);
  $box_rem        = box_alm_id((int)$_GET['remesa'],'10','DESC');
  $all_format     = find_all('rc_alm_form');
  $secure_3       = remove_junk((int)$_GET['form']);

  $format_inf     = format_detail((int)$_GET['form']); //Muestra Tipo de Formato
  $select         = $_GET['form'];
  $format_panel   = remove_junk($format_inf['panel_type']);

  $secure_4       = remove_junk((int)$_GET['sef']);
  $box_num_d      = view_data_form_1($_GET['form']);
  //$box_num        = view_data_form_2($_GET['form'],$box_num_d['box_ord']); error se requiere revision
  //$cont_delivery  = view_data_form_3($_GET['form'],$box_num_d['box_ord']); error se requiere revision

  $box_num        = view_data_form_2($_GET['form']);  //Se requiere revisar para su correcto funcionamiento
  $cont_delivery  = view_data_form_3($_GET['form']);  //Se requiere revisar para su correcto funcionamiento


  $sup_rev        = assign_form_view('rc_format_process',(int)$_GET['sef']);
  $usersoli       = remove_junk($sup_rev['us_soli']);
  $data_form_sol  = view_data_sol_form((int)$_GET['sef']);
  $rem_inf        = box_in_delivery('rc_alm_box',(int)$_GET['form']);
?>

<?php foreach ($rem_inf as $lot):?>
  <?php //Datos de Inicio de Form
  $box_id           = remove_junk($lot['id']); //Identificador de la Caja
  $ra1_alm_b        = remove_junk($lot['ra1_alm']); //Rango 1
  $ra1_alm_sec      = remove_junk($lot['ra1_alm_sec']);
  $ra2_alm_b        = remove_junk($lot['ra2_alm']);
  $ord_alm          = remove_junk($lot['box_ord']);
  $format_cant_b    = remove_junk($lot['tot_alm']);
  $format_sec_b     = remove_junk($lot['box_cont_sec']);
  $box_secure       = remove_junk($lot['id']);
  ?>
<?php endforeach; ?>


<?php
  $data_consec_2  = secure_format_delivery_count($_GET['form'],$box_id);
  foreach ($data_consec_2 as $dconse_2):
  $d_consec_sec_2 = remove_junk($dconse_2['COUNT(*)']);
  endforeach;
?>

<?php
  if($format_sec_b === '0')
  {
  $update = box_update_empty($box_id,$ra1_alm_b,$format_sec_b,$useradd,'4');
  $session->msg('s','Caja nueva seleccionada, puede seleccionar el formato nuevamente.');
  redirect('10-assign_forms?id='.$_GET['sef'], false);
  //redirect('10-entrega_formato?sef='.$_GET['sef'].'&form='.$_GET['form'], false);
  }
?>

<?php //Codigo Incertar
$id_box       = remove_junk($box_num['id']);
$rem_entr     = remove_junk($box_num['rem_alm']);
$format_box   = remove_junk($box_num['format_alm']);
$tot_form     = remove_junk($box_num['tot_alm']);
$box_ord      = remove_junk($box_num['box_ord']);
$pla_num      = remove_junk($data_form_sol['pla_ent']);
$ofi_entr     = remove_junk($data_form_sol['ofi_ent']);
$mun_entr     = remove_junk($data_form_sol['mun_ent']);
$date         = make_date();
$mounth       = date('m');
$year         = date('Y');

//$cont_box     = ($box - $form_tot);


if(empty($d_consec_sec_2)): //Start-A
{//Start-A
  if(isset($_POST['10-entrega_formato']))//Start-B (No Cuenta con Else)
  {//Start-B (No Cuenta con Else)
    $req_fields = array('ra1-alm','ra2-alm');
    validate_fields($req_fields);
    if(empty($errors))//Start-C
    {//Start-IF-C
      $ra1_entr  = remove_junk($db->escape($_POST['ra1-alm']));
      $ra2_entr  = remove_junk($db->escape($_POST['ra2-alm']));
      $ra3_tot   = ($ra2_entr - $ra1_entr);
      $form_tot  = ($ra3_tot + 1);
      $box_comp  = remove_junk($cont_delivery['box_cont_sec']);
      $cont_box     = ($format_sec_b - $form_tot);
      if(empty($box_comp))//Start-D
      {//Start-IF-D
        //$box  = remove_junk($box_num['box_cont_sec']);
      }
      else//Else-D
      {//Start-Else-D
        //$box  = remove_junk($cont_delivery['box_cont_sec']);
      }//End-Else-D
      
      // Aqui se encontraba el codigo de las cajas

      if($ra1_entr < $ra1_alm_b)//Start-E
      {//Start-IF-E
        $session->msg('d','El folio: '.$ra1_entr.' debe ser superior que '.$ra1_alm_b.', debe estar dentro del rango de la caja');
        redirect('10-entrega_formato?sef='.$_GET['sef'].'&form='.$_GET['form'], false);
      }//End-IF-E 
        else//Start-Else-E
        {//Start-Else-E
          if($ra2_entr > $ra2_alm_b)//Start-IF-F
          {//Start-IF-F
            $session->msg('d','El folio: '.$ra2_entr.' debe ser inferior que '.$ra2_alm_b.', debe estar dentro del rango de la caja');
            redirect('10-entrega_formato?sef='.$_GET['sef'].'&form='.$_GET['form'], false);
          }//End-IF-F
          else//Start-else-F
          {//Start-else-F
            if ($ra1_entr <> $ra1_alm_b)//Start-IF-G
            {//Start-IF-G (Filtro con Consecutivo del Rango de La caja sin Entregas, Primer Entrega de la caja)
              $session->msg('d','El folio: '.$ra1_entr.' de inicio no es consecutivo del rango inicial de la caja '.$ra1_alm_b.', Favor de segir el consecutivo. (Filtro Inicio A)');
              redirect('10-entrega_formato?sef='.$_GET['sef'].'&form='.$_GET['form'], false);
            }//End-IF-G
            else//Start-Else-G
            {//Start-Else-G

            if ($ra1_entr > $ra2_entr)//Start-IF-G-A
              {
                $session->msg('d','El folio Final: '.$ra2_entr.' debe ser mayor que el folio Inicial: '.$ra1_entr.', Favor de revisar');
                redirect('10-entrega_formato?sef='.$_GET['sef'].'&form='.$_GET['form'], false);
              }

              else//Start-Else-G-A
              {
              // Entregas en Cajas
              $query        = "INSERT INTO rc_format_delivery (";
              $query      .=" `rem_entr`,`box_entr`,`format_entr`,`box_ord`,`pla_entr`,`mun_entr`,`ofi_entr`,`ra1_entr`,`ra2_entr`,`tot_entr`,`box_cont_sec`,`format_delive`,`us_are`,`contr_sol`,`us_add`,`first_mov`,`mounth_entr`,`year_entr`,`us_soli`,`box_sta_form`,`can_del_pro`";
              $query      .=") VALUES (";
              $query      .="'{$rem_entr}','{$id_box}','{$format_box}','{$box_ord}','{$pla_num}','{$mun_entr}','{$ofi_entr}','{$ra1_entr}','{$ra2_entr}','{$tot_form}','{$cont_box}','{$form_tot}','10','{$secure_4}','{$useradd}','{$date}','{$mounth}','{$year}','{$usersoli}','1','0'";
              $query      .=")";
              if($db->query($query))//Start-IF-H
              {//Start-IF-H
                $sum_rang = ($form_tot + $ra1_alm_sec); 
                $rest_format  = ($format_sec_b - $form_tot); 
                $update = box_update_delivery($box_id,$sum_rang,$rest_format);
                  if($rest_format == '0'){$update_2 = box_update_empty($box_id,$ra1_alm_b,$rest_format,$useradd,'4');}
                $session->msg('s',"Formato Agregados");
                //redirect('10-assign_forms?id='.$secure_4, false);
                redirect('10-assign_forms?id='.$_GET['sef'], false);
              } 
              else//Start-ELSE-H
              {//Start-ELSE-H
                $session->msg('d',' Lo siento, Registro falló.');redirect('10-assign_forms', false);
              }//End-ELSE-H

            }//END-Else-G-A

            }//End-Else-G
          }//End-else-F
        }//End-Else-E
    }//End-IF-C
    else//Start-Else-C
    {//Start-Else-C
      $session->msg("d", $errors);
      redirect('10-entrega_formato.php',false);
    }//End-ELSE-C
  }// End-B (No Cuenta con Else)
}//End-IF-A

elseif($d_consec_sec_2 > 0): //Elseif-A
{//Start-A
  if(isset($_POST['10-entrega_formato']))//Start-B (No Cuenta con Else)
  {//Start-B (No Cuenta con Else)
    $req_fields = array('ra1-alm','ra2-alm' );
    validate_fields($req_fields);
    if(empty($errors))//Start-C
    {//Start-IF-C
      $ra1_entr  = remove_junk($db->escape($_POST['ra1-alm']));
      $ra2_entr  = remove_junk($db->escape($_POST['ra2-alm']));
      $ra3_tot   = ($ra2_entr - $ra1_entr);
      $form_tot  = ($ra3_tot + 1);
      $box_comp  = remove_junk($cont_delivery['box_cont_sec']);
      $cont_box  = ($format_sec_b - $form_tot);
      if(empty($box_comp))//Start-D
      {//Start-IF-D
        //$box  = remove_junk($box_num['box_cont_sec']);
      }
      else//Else-D
      {//Start-Else-D
        //$box  = remove_junk($cont_delivery['box_cont_sec']);
      }//End-Else-D

      // Aqui se encontraba el codigo de las cajas

      if($ra1_entr < $ra1_alm_b)//Start-E
      {//Start-IF-E
        $session->msg('d','El folio: '.$ra1_entr.' debe ser superior que '.$ra1_alm_b.', debe estar dentro del rango de la caja');
        redirect('10-entrega_formato?sef='.$_GET['sef'].'&form='.$_GET['form'], false);
      }//End-IF-E 
        else//Start-Else-E
        {//Start-Else-E
          if($ra2_entr > $ra2_alm_b)//Start-IF-F
          {//Start-IF-F
            $session->msg('d','El folio: '.$ra2_entr.' debe ser inferior que '.$ra2_alm_b.', debe estar dentro del rango de la caja');
            redirect('10-entrega_formato?sef='.$_GET['sef'].'&form='.$_GET['form'], false);
          }//End-IF-F
          else//Start-else-F
          {//Start-else-F
            if ($ra1_entr <> $ra1_alm_sec)//Start-IF-G (Filtro con Consecutivo del Rango de La caja con entregas)
            {//Start-IF-G
              $session->msg('d','El folio: '.$ra1_entr.' de inicio no es consecutivo de la caja '.$ra1_alm_sec.', Favor de segir el consecutivo. (Filtro con Datos B)');
              redirect('10-entrega_formato?sef='.$_GET['sef'].'&form='.$_GET['form'], false);
            }//End-IF-G
            else//Start-Else-G
            {//Start-Else-G
            if ($ra1_entr > $ra2_entr)//Start-IF-G-A
              {
                $session->msg('d','El folio Final: '.$ra2_entr.' debe ser mayor que el folio Inicial: '.$ra1_entr.', Favor de revisar');
                redirect('10-entrega_formato?sef='.$_GET['sef'].'&form='.$_GET['form'], false);
              }
              else//Start-Else-G-A
              {
              $query        = "INSERT INTO rc_format_delivery (";
              $query      .=" `rem_entr`,`box_entr`,`format_entr`,`box_ord`,`pla_entr`,`mun_entr`,`ofi_entr`,`ra1_entr`,`ra2_entr`,`tot_entr`,`box_cont_sec`,`format_delive`,`us_are`,`contr_sol`,`us_add`,`first_mov`,`mounth_entr`,`year_entr`,`us_soli`,`box_sta_form`,`can_del_pro`";
              $query      .=") VALUES (";
              $query      .="'{$rem_entr}','{$id_box}','{$format_box}','{$box_ord}','{$pla_num}','{$mun_entr}','{$ofi_entr}','{$ra1_entr}','{$ra2_entr}','{$tot_form}','{$cont_box}','{$form_tot}','10','{$secure_4}','{$useradd}','{$date}','{$mounth}','{$year}','{$usersoli}','1','0'";
              $query      .=")";
              if($db->query($query))//Start-IF-H
              {//Start-IF-H
                $sum_rang = ($form_tot + $ra1_alm_sec); 
                $rest_format  = ($format_sec_b - $form_tot); 
                $update = box_update_delivery($box_id,$sum_rang,$rest_format);
                  if($rest_format == '0'){$update_2 = box_update_empty($box_id,$ra1_alm_b,$rest_format,$useradd,'4');}
                $session->msg('s',"Formato Agregados");
                redirect('10-assign_forms?id='.$secure_4, false);
              } 
              else//Start-ELSE-H
              {//Start-ELSE-H
                $session->msg('d',' Lo siento, Registro falló.');redirect('10-assign_forms', false);
              }//End-ELSE-H
            }//END-Else-G-A
            }//End-Else-G
          }//End-else-F
        }//End-Else-E
    }//End-IF-C
    else//Start-Else-C
    {//Start-Else-C
      $session->msg("d", $errors);
      redirect('10-entrega_formato.php',false);
    }//End-ELSE-C
  }// End-B (No Cuenta con Else)
}//End-IF-A
endif;
?>

<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
  <div class="row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>

<div class="col-md-12">
<div class="panel panel-default">
<div class="<?php echo $format_panel;?> clearfix">

<?php if($secure_3 === '1'): //Formato Unico?>
  <strong><img class="img-tittle" src=".\libs\css\img\B\format.png"><span>Entrega formato Unico "Error si es Cero: (<?php echo $d_consec_sec_2;?>)  Caja: <?php echo $box_id;?>"</span></strong>
<?php endif;?>

<?php if($secure_3 === '2'): //Formato Unico Homologado?>
  <strong><img class="img-tittle" src=".\libs\css\img\B\format.png"><span>Entrega formato Homologado "Error si es Cero: (<?php echo $d_consec_sec_2;?>)  Caja: <?php echo $box_id;?>"</span></strong>
<?php endif;?>

<?php if($secure_3 === '3'): //Formato Orden Inhumacion?>
  <strong><img class="img-tittle" src=".\libs\css\img\B\format.png"><span>Entrega formato orden de Inhumacion "Error si es Cero: (<?php echo $d_consec_sec_2;?>)  Caja: <?php echo $box_id;?>"</span></strong>
<?php endif;?>

<?php if($secure_3 === '4'): //Formato Entrega de Matrimonio?>
  <strong><img class="img-tittle" src=".\libs\css\img\B\format.png"><span>Entrega de formato Entrega de Matrimonio "Error si es Cero: (<?php echo $d_consec_sec_2;?>)  Caja: <?php echo $box_id;?>"</span></strong>
<?php endif;?>

<?php if($secure_3 === '5'): //Formato Entrega de Divorcio?>
  <strong><img class="img-tittle" src=".\libs\css\img\B\format.png"><span>Entrega de formato Entrega de Divorcio "Error si es Cero: (<?php echo $d_consec_sec_2;?>)  Caja: <?php echo $box_id;?>"</span></strong>
<?php endif;?>

<?php if($secure_3 === '6'): //Formato ?>
  <strong><img class="img-tittle" src=".\libs\css\img\B\format.png"><span>Entrega de formato Entrega de Constancia de Inexistencia<?php echo remove_junk($rem['ord_alm']); ?></span></strong>
<?php endif;?>

<?php if($secure_3 === '7'): //Formato ?>
  <strong><img class="img-tittle" src=".\libs\css\img\B\format.png"><span>Entrega de formato Constancia de Aclaracion <?php echo remove_junk($rem['ord_alm']); ?></span></strong>
<?php endif;?>


<?php if($secure_3 === '8'): //Formato ?>
  <strong><img class="img-tittle" src=".\libs\css\img\B\format.png"><span>Entrega de formato Entrega de Constancia de Solteria <?php echo remove_junk($rem['ord_alm']); ?></span></strong>
<?php endif;?>

<?php if($secure_3 > '8'): //Formato ?>
  <strong><img class="img-tittle" src=".\libs\css\img\B\format.png"><span>Formato no Configurado<?php echo remove_junk($rem['ord_alm']); ?></span></strong>
<?php endif;?>

</div>

<form method="post" action="10-entrega_formato?sef=<?php echo (int)$_GET['sef'];?>&form=<?php echo (int)$_GET['form'];?>" class="clearfix">
<table class="table">
  <tr><th class="text-center">Datos para Asignacion:</th></tr>
  </table>
  <table class="table">
  <td class="text-center" style="width: 15%;">
  <label class="control-label">Ubicacion:</label>
  <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Ubicacion" maxlength="40" autocomplete="off" value="<?php echo remove_junk($sup_rev['place']);?>" required>
  </td>
  <td class="text-center" style="width: 20%;">
  <label class="control-label">Solicitado por:</label>
  <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Solicitante" maxlength="40" autocomplete="off" value="<?php echo remove_junk($sup_rev['ussoli']);?>" required>
  </td>
  <td class="text-center" style="width: 15%;">
  <label for="fech-sol" class="control-label text-center">Entrega Ingresada el:</label>
  <input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php echo read_date($sup_rev['first_mov']);?>">
  </td>
  </tr>
  </table>
  

<?php if(isset($box_num_d['box_ord'])): //Si no hay cajas dispobibles?>
  <table class="table">
    <thead>
    <tr>
    <th class="text-center" style="width: 40%;">Datos de Caja</th>
    </tr>
  </thead>
  </table>

  <table class="table">
  <tbody>
  <tr>

  <td class="text-center" style="width: 5%;">
  <label for="box-alm" class="control-label">Identificador Caja:</label>
  <input type="text" class="text-center form-control" value="<?php echo remove_junk(ucwords($box_id)); ?>" Disabled>
  </td>

  <td class="text-center" style="width: 5%;">
  <label for="box-alm" class="control-label">Orden en Caja:</label>
  <input type="text" class="text-center form-control" value="<?php echo remove_junk(ucwords($ord_alm)); ?>" Disabled>
  </td>

  <td class="text-center" style="width: 5%;">
  <label for="box-alm" class="control-label">Cantidad Registrada:</label>
  <input type="text" class="text-center form-control" value="<?php echo remove_junk(ucwords($format_cant_b)); ?>" Disabled>
  </td>

  <td class="text-center" style="width: 5%;">
  <label for="box-alm" class="control-label">Rango Registrado:</label>
  <input type="text" class="text-center form-control" value="<?php echo remove_junk($ra1_alm_b);?> a <?php echo remove_junk($ra2_alm_b); ?>" Disabled>
  </td>
  </tr>
  </table>

  <table class="table">
  <tbody>
  <tr>
  <td class="text-center" style="width: 5%;">
  <label for="box-alm" class="control-label">Total en la Caja:</label>
  <input type="text" class="text-center form-control" value="<?php echo remove_junk(ucwords($format_sec_b)); ?>" Disabled>
  </td>

  <?php if($format_sec_b === $format_cant_b): ?>
  <td class="text-center" style="width: 1%;">
  <img class="img-tittle" src=".\libs\css\img\B\box_close.png">
  </td>
  <?php endif;?>

  <?php if($format_sec_b < $format_cant_b): ?>
  <td class="text-center" style="width: 1%;">
  <img class="img-tittle" src=".\libs\css\img\B\box_open.png">
  </td>
  <?php endif;?>

  <td class="text-center" style="width: 5%;">
  <label for="box-alm" class="control-label">Rango disponible en Caja:</label>
  <input type="text" class="text-center form-control" value="<?php echo remove_junk($ra1_alm_sec);?> a <?php echo remove_junk($ra2_alm_b); ?>" Disabled>
  </td>
  </tr>
  </table>


  <?php if(isset($box_num_d['box_ord'])): //Si Hay Cajas Disponibles?>
    <?php if($secure_3 === '1'): //Formato Unico?>
      <table class="table">
      <tr>
      <th class="text-center" style="width: 20%;">
      <label for="control-label" class="control-label">Rango folios para entrega:</label>
      </th>
      </tr>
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
      <tbody>
      <td class="text-center">
      <input type="text" class="text-center form-control form-number" id="ran1_01_d" name="ra1-alm" placeholder="Inicio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran1_01_d"></div>
      </td>
      <td class="text-center" style="width: 1%;"><b>a</b></td>
      <td class="text-center" style="width: 10%;">
      <input type="text" class="text-center form-control form-number-1" id="ran2_01_d" name="ra2-alm" placeholder="Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran2_01_d"></div>
      </td>
      </table>
      </td>
      </tr>
      </tbody>
      </table>
    <?php endif;?>

    <?php if($secure_3 === '2'): //Formato Unico Homologado?>
      <table class="table">
      <tr>
      <th class="text-center" style="width: 20%;">
      <label for="control-label" class="control-label">Rango folios para entrega:</label>
      </th>
      </tr>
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
      <tbody>
      <td class="text-center">
      <input type="text" class="text-center form-control form-number" id="ran1_02_d" name="ra1-alm" placeholder="Inicio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran1_02_d"></div>
      </td>
      <td class="text-center" style="width: 1%;"><b>a</b></td>
      <td class="text-center" style="width: 10%;">
      <input type="text" class="text-center form-control form-number-1" id="ran2_02_d" name="ra2-alm" placeholder="Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran2_02_d"></div>
      </td>
      </table>
      </td>
      </tr>
      </tbody>
      </table>
    <?php endif;?>

    <?php if($secure_3 === '3'): //Formato Orden Inhumacion?>
      <table class="table">
      <tr>
      <th class="text-center" style="width: 20%;">
      <label for="control-label" class="control-label">Rango folios para entrega:</label>
      </th>
      </tr>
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
      <tbody>
      <td class="text-center">
      <input type="text" class="text-center form-control form-number" id="ran1_03_d" name="ra1-alm" placeholder="Inicio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran1_03_d"></div>
      </td>
      <td class="text-center" style="width: 1%;"><b>a</b></td>
      <td class="text-center" style="width: 10%;">
      <input type="text" class="text-center form-control form-number-1" id="ran2_03_d" name="ra2-alm" placeholder="Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran2_03_d"></div>
      </td>
      </table>
      </td>
      </tr>
      </tbody>
      </table>
    <?php endif;?>

    <?php if($secure_3 === '4'): //Formato Entrega de Matrimonio?>
      <table class="table">
      <tr>
      <th class="text-center" style="width: 20%;">
      <label for="control-label" class="control-label">Rango folios para entrega:</label>
      </th>
      </tr>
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
      <tbody>
      <td class="text-center">
      <input type="text" class="text-center form-control form-number" id="ran1_04_d" name="ra1-alm" placeholder="Inicio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran1_04_d"></div>
      </td>
      <td class="text-center" style="width: 1%;"><b>a</b></td>
      <td class="text-center" style="width: 10%;">
      <input type="text" class="text-center form-control form-number-1" id="ran2_04_d" name="ra2-alm" placeholder="Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran2_04_d"></div>
      </td>
      </table>
      </td>
      </tr>
      </tbody>
      </table>
    <?php endif;?>

    <?php if($secure_3 === '5'): //Formato Entrega de Divorcio?>
      <table class="table">
      <tr>
      <th class="text-center" style="width: 20%;">
      <label for="control-label" class="control-label">Rango folios para entrega:</label>
      </th>
      </tr>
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
      <tbody>
      <td class="text-center">
      <input type="text" class="text-center form-control form-number" id="ran1_05_d" name="ra1-alm" placeholder="Inicio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran1_05_d"></div>
      </td>
      <td class="text-center" style="width: 1%;"><b>a</b></td>
      <td class="text-center" style="width: 10%;">
      <input type="text" class="text-center form-control form-number-1" id="ran2_05_d" name="ra2-alm" placeholder="Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran2_05_d"></div>
      </td>
      </table>
      </td>
      </tr>
      </tbody>
      </table>
    <?php endif;?>

    <?php if($secure_3 === '6'): //Formato Entrega de Divorcio?>
      <table class="table">
      <tr>
      <th class="text-center" style="width: 20%;">
      <label for="control-label" class="control-label">Rango folios para entrega:</label>
      </th>
      </tr>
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
      <tbody>
      <td class="text-center">
      <input type="text" class="text-center form-control form-number" id="ran1_06_d" name="ra1-alm" placeholder="Inicio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran1_06_d"></div>
      </td>
      <td class="text-center" style="width: 1%;"><b>a</b></td>
      <td class="text-center" style="width: 10%;">
      <input type="text" class="text-center form-control form-number-1" id="ran2_06_d" name="ra2-alm" placeholder="Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran2_06_d"></div>
      </td>
      </table>
      </td>
      </tr>
      </tbody>
      </table>
    <?php endif;?>

    <?php if($secure_3 === '7'): //Formato Entrega de Divorcio?>
      <table class="table">
      <tr>
      <th class="text-center" style="width: 20%;">
      <label for="control-label" class="control-label">Rango folios para entrega:</label>
      </th>
      </tr>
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
      <tbody>
      <td class="text-center">
      <input type="text" class="text-center form-control form-number" id="ran1_07_d" name="ra1-alm" placeholder="Inicio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran1_07_d"></div>
      </td>
      <td class="text-center" style="width: 1%;"><b>a</b></td>
      <td class="text-center" style="width: 10%;">
      <input type="text" class="text-center form-control form-number-1" id="ran2_07_d" name="ra2-alm" placeholder="Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran2_07_d"></div>
      </td>
      </table>
      </td>
      </tr>
      </tbody>
      </table>
    <?php endif;?>

    <?php if($secure_3 === '8'): //Formato Entrega de Divorcio?>
      <table class="table">
      <tr>
      <th class="text-center" style="width: 20%;">
      <label for="control-label" class="control-label">Rango folios para entrega:</label>
      </th>
      </tr>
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
      <tbody>
      <td class="text-center">
      <input type="text" class="text-center form-control form-number" id="ran1_08_d" name="ra1-alm" placeholder="Inicio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran1_08_d"></div>
      </td>
      <td class="text-center" style="width: 1%;"><b>a</b></td>
      <td class="text-center" style="width: 10%;">
      <input type="text" class="text-center form-control form-number-1" id="ran2_08_d" name="ra2-alm" placeholder="Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran2_08_d"></div>
      </td>
      </table>
      </td>
      </tr>
      </tbody>
      </table>
    <?php endif;?>
  <?php endif;?>
<?php endif;?>

<?php if(empty($box_num_d['box_ord'])): //Si esta Vacio?>
  <table>
  <tr>
	<td colspan="13" align="center"><strong>No se encontraron cajas: <a href="10-control_rem" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\add.png">Agregar o Administrar Lotes</a></strong></td>
	</tr>
  </table>
<?php endif;?>

  <table>
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
  <a href="10-assign_forms?id=<?php echo $_GET['sef'];?>" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
  </td>
  <?php if(isset($box_num_d['box_ord'])): //Si Hay Cajas Disponibles Quitar Boton?>
  <td class="text-center" style="width: 5%;">
  <button class="btn btn-accept" type="submit" name="10-entrega_formato"><img class="img-botton" src=".\libs\css\img\W\accept.png">Agregar</button>
  </td>
  <?php endif;?>
  </tr>
  </Table>

  </form>
  </div>
  </div>
  </div>


<?php include_once('layouts/footer.php'); ?>
