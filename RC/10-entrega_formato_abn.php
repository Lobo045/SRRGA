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
  $box_num        = view_data_form_2($_GET['form'],$box_num_d['box_ord']);
  $cont_delivery  = view_data_form_3($_GET['form'],$box_num_d['box_ord']);
  $sup_rev        = assign_form_view('rc_format_process',(int)$_GET['sef']);
  $usersoli       = remove_junk($sup_rev['us_soli']);
  $data_form_sol  = view_data_sol_form((int)$_GET['sef']);

  //$rem_inf        = box_in_delivery('rc_alm_box',(int)$_GET['form']);
  $rem_inf        = delivery_in_process((int)$_GET['delivery']);

  $ra1_entr  = remove_junk($db->escape($_POST['ra1-alm']));
  $ra2_entr  = remove_junk($db->escape($_POST['ra1-alm']));
  $abm_det  = remove_junk($db->escape($_POST['abn-det']));
  $sec_alm_5_a   = secure_format_report($ra1_entr,$ra2_entr,$secure_3);
  foreach ($sec_alm_5_a as $sa5_a):
    $sec_a_5_a = remove_junk($sa5_a['id']); 
  endforeach;
?>

<?php foreach ($rem_inf as $lot):?>
  <?php //Datos de Inicio de Form
  $delivery_id      = remove_junk($lot['id']);
  $ra1_alm_b        = remove_junk($lot['ra1_entr']);
  $ra1_alm_sec      = remove_junk($lot['ra1_alm_sec']);
  $ra2_alm_b        = remove_junk($lot['ra2_entr']);
  $ord_alm          = remove_junk($lot['box_ord']);
  $format_cant_b    = remove_junk($lot['format_delive']);
  $format_sec_b     = remove_junk($lot['format_delive']);
  $box_secure       = remove_junk($lot['id']);
  ?>
<?php endforeach; ?>

<?php
  // Seguridad F-1
  //$id = $_GET['remesa'];
  //$secure = secure_rem_alm((int)$_GET['remesa']); 
  //$rem_inf = box_inf('rc_alm_rem',(int)$_GET['remesa']);
  //if(!$rem_inf)
  //{
    //$session->msg("d","No se encuentra los datos.");
    //redirect('10-control_rem');
  //}
?>  

<?php
  $box_sform  = remove_junk($db->escape($_POST['box-sform'])); //Tipo de Formato
  $data_consec_2  = secure_format_delivery_count($_GET['form'],$delivery_id);
  foreach ($data_consec as $dconse):
  $d_consec   = remove_junk($dconse['ra2_alm']);
  endforeach;
  foreach ($data_consec_2 as $dconse_2):
  $d_consec_sec_2 = remove_junk($dconse_2['COUNT(*)']);
  endforeach;
?>

<?php
  //if($format_sec_b === '0')
  //{
  //$update = box_update_empty($delivery_id,$ra1_alm_b,$format_sec_b,$useradd,'4');
  //$session->msg('s','Caja Nueva Seleccionada');
  //redirect('10-entrega_formato_abn?sef='.$_GET['sef'].'&form='.$_GET['form'].'&delivery='.$_GET['delivery'], false);
  //}
?>

<?php //Codigo Incertar
if(empty($d_consec_sec_2)): //Start-A
{//Start-A
  if(isset($_POST['10-entrega_formato_abn']))//Start-B (No Cuenta con Else)
  {//Start-B (No Cuenta con Else)
    $req_fields = array('ra1-alm');
    validate_fields($req_fields);
    if(empty($errors))//Start-C
    {//Start-IF-C
      $ra3_tot   = ($ra2_entr - $ra1_entr);
      $form_tot  = ($ra3_tot + 1);
      $box_comp  = remove_junk($cont_delivery['box_cont_sec']);
      if(empty($box_comp))//Start-D
      {//Start-IF-D
        $box  = remove_junk($box_num['box_cont_sec']);
      }
      else//Else-D
      {//Start-Else-D
        $box  = remove_junk($cont_delivery['box_cont_sec']);
      }//End-Else-D
      $cont_box     = ($box - $form_tot);
      $pla_num      = remove_junk($data_form_sol['pla_ent']);
      $rem_entr     = remove_junk($box_num['rem_alm']);
      $format_box   = remove_junk($box_num['format_alm']);
      $id_box       =  remove_junk($box_num['id']);
      $ofi_entr     = remove_junk($data_form_sol['ofi_ent']);
      $mun_entr     = remove_junk($data_form_sol['mun_ent']);
      $tot_form     = remove_junk($box_num['tot_alm']);
      $box_ord      = remove_junk($box_num['box_ord']);
      $date         = make_date();
      $mounth       = date('m');
      $year         = date('Y');
      if($ra1_entr < $ra1_alm_b)//Start-E
      {//Start-IF-E
        $session->msg('d','El folio: '.$ra1_entr.' debe ser superior que '.$ra1_alm_b.', debe estar dentro del rango de la entrega');
        redirect('10-entrega_formato_abn?sef='.$_GET['sef'].'&form='.$_GET['form'].'&delivery='.$_GET['delivery'], false);
      }//End-IF-E 
        else//Start-Else-E
        {//Start-Else-E
          if($ra2_entr > $ra2_alm_b)//Start-IF-F
          {//Start-IF-F
            $session->msg('d','El folio: '.$ra2_entr.' debe ser inferior que '.$ra2_alm_b.', debe estar dentro del rango de la entrega');
            redirect('10-entrega_formato_abn?sef='.$_GET['sef'].'&form='.$_GET['form'].'&delivery='.$_GET['delivery'], false);
          }//End-IF-F
          else//Start-else-F
          {//Start-else-F

            //if ($ra1_entr <> $ra1_alm_b)//Start-IF-G
            //{//Start-IF-G (Filtro con Consecutivo del Rango de La caja sin Entregas, Primer Entrega de la caja)
              //$session->msg('d','El folio: '.$ra1_entr.' de inicio no es consecutivo del rango inicial de la caja '.$ra1_alm_b.', Favor de segir el consecutivo. (Filtro Inicio A)');
              //redirect('10-entrega_formato_abn?sef='.$_GET['sef'].'&form='.$_GET['form'].'&delivery='.$_GET['delivery'], false);
            //}//End-IF-G

            if ($sec_a_5_a > 0) //IF A001 este se agrega por Start-IF-G
            {
              $session->msg('d','El folio de reporte '.$ra1_entr.' ya se encuentra registrado, favor de revisar los datos.');
              redirect('10-entrega_formato_abn?sef='.$_GET['sef'].'&form='.$_GET['form'].'&delivery='.$_GET['delivery'], false);
            } 
            else//Start-Else-G
            {//Start-Else-G
      
            if ($ra1_entr > $ra2_entr)//Start-IF-G-A
              {
                $session->msg('d','El folio Final: '.$ra2_entr.' debe ser mayor que el folio Inicial: '.$ra1_entr.', Favor de revisar');
                redirect('10-entrega_formato_abn?sef='.$_GET['sef'].'&form='.$_GET['form'].'&delivery='.$_GET['delivery'], false);
              }
              else//Start-Else-G-A
              {
              // Entregas en Cajas
              $query        = "INSERT INTO rc_format_delivery_abn (";
              $query      .=" `contr_deli`,`rem_entr`,`box_entr`,`format_entr`,`box_ord`,`pla_entr`,`mun_entr`,`ofi_entr`,`ra1_entr`,`ra2_entr`,`tot_entr`,`box_cont_sec`,`format_delive`,`us_are`,`contr_sol`,`us_add`,`first_mov`,`mounth_entr`,`year_entr`,`us_soli`,`box_sta_form`,`can_del_pro`,`det_sol_entr`";
              $query      .=") VALUES (";
              $query      .="'{$delivery_id}','{$rem_entr}','{$id_box}','{$format_box}','{$box_ord}','{$pla_num}','{$mun_entr}','{$ofi_entr}','{$ra1_entr}','{$ra2_entr}','{$tot_form}','{$cont_box}','{$form_tot}','10','{$secure_4}','{$useradd}','{$date}','{$mounth}','{$year}','{$usersoli}','{$box_sform}','0','{$abm_det}'";
              $query      .=")";
              if($db->query($query))//Start-IF-H
              {//Start-IF-H
                $sum_rang = ($form_tot + $ra1_alm_sec); 
                $rest_format  = ($format_sec_b - $form_tot); 
                //$update = box_update_delivery($delivery_id,$sum_rang,$rest_format);
                $session->msg('s',"Formato Agregados");
                redirect('10-entrega_formato_abn?sef='.$_GET['sef'].'&form='.$_GET['form'].'&delivery='.$_GET['delivery'], false);
              } 
              else//Start-ELSE-H
              {//Start-ELSE-H
                $session->msg('d',' Lo siento, Registro falló.');
                redirect('10-assign_forms', false);
              }//End-ELSE-H

            }//END-Else-G-A

            }//End-Else-G
          }//End-else-F
        }//End-Else-E
    }//End-IF-C
    else//Start-Else-C
    {//Start-Else-C
      $session->msg("d", $errors);
      redirect('10-entrega_formato_abn.php',false);
    }//End-ELSE-C
  }// End-B (No Cuenta con Else)
}//End-IF-A

elseif($d_consec_sec_2 > 0): //Elseif-A
{//Start-A
  $session->msg('d',' Error EX.');redirect('10-control_ent', false);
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
  <strong><img class="img-tittle" src=".\libs\css\img\B\format.png"><span>Reporte de anomalia en entrega</span></strong>
</div>

<form method="post" action="10-entrega_formato_abn?sef=<?php echo (int)$_GET['sef'];?>&form=<?php echo (int)$_GET['form'];?>&delivery=<?php echo (int)$_GET['delivery'];?>" class="clearfix">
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
  <label for="box-alm" class="control-label">Identificador Entrega:</label>
  <input type="text" class="text-center form-control" value="<?php echo remove_junk(ucwords($delivery_id)); ?>" Disabled>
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

  <?php if(isset($box_num_d['box_ord'])): //Si Hay Cajas Disponibles?>
    <?php if($secure_3 === '1'): //Formato Unico?>
      <table class="table">
      <tr>
      <th class="text-center" style="width: 20%;">
      <label for="control-label" class="control-label">Folio con anomalia:</label>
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
      <input type="text" class="text-center form-control form-number" id="ran1_01_d" name="ra1-alm" placeholder="Ingrese folio con anomalia" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran1_01_d"></div>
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
      <label for="control-label" class="control-label">Folio con anomalia:</label>
      </th>
      </tr>
      </table>
      <table>
      <thead>
      <tr>
      <th class="text-center" style="width: 20%;"></th>
      <th class="text-center" style="width: 20%;"></th>
      <tr>
      </thead>
      <tbody>
      <td class="text-center">
      <input type="text" class="text-center form-control form-number" id="ran1_02_d" name="ra1-alm" placeholder="Ingrese folio con anomalia" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran1_02_d"></div>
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
      <label for="control-label" class="control-label">Folio con anomalia:</label>
      </th>
      </tr>
      </table>
      <table>
      <thead>
      <tr>
      <th class="text-center" style="width: 20%;"></th>
      <th class="text-center" style="width: 20%;"></th>
      <tr>
      </thead>
      <tbody>
      <td class="text-center">
      <input type="text" class="text-center form-control form-number" id="ran1_03_d" name="ra1-alm" placeholder="Ingrese folio con anomalia" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran1_03_d"></div>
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
      <label for="control-label" class="control-label">Folio con anomalia:</label>
      </th>
      </tr>
      </table>
      <table>
      <thead>
      <tr>
      <th class="text-center" style="width: 20%;"></th>
      <th class="text-center" style="width: 20%;"></th>
      <tr>
      </thead>
      <tbody>
      <td class="text-center">
      <input type="text" class="text-center form-control form-number" id="ran1_04_d" name="ra1-alm" placeholder="Ingrese folio con anomalia" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran1_04_d"></div>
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
      <label for="control-label" class="control-label">Folio con anomalia:</label>
      </th>
      </tr>
      </table>
      <table>
      <thead>
      <tr>
      <th class="text-center" style="width: 20%;"></th>
      <th class="text-center" style="width: 20%;"></th>
      <tr>
      </thead>
      <tbody>
      <td class="text-center">
      <input type="text" class="text-center form-control form-number" id="ran1_05_d" name="ra1-alm" placeholder="Ingrese folio con anomalia" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
      </td>
      <td class="text-center" style="width: 5%;">
      <div id="result-ran1_05_d"></div>
      </td>
      </table>
      </td>
      </tr>
      </tbody>
      </table>
    <?php endif;?>
  <?php endif;?>

  <table class="table">
        <tr><th class="text-center" style="width: 2%;">Detalle de formato con anomalia. (Opcional)</th></tr>
        <tr>
        <td>
        <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="abn-det" placeholder="Anotaciones Internas." rows="3" cols="130" maxlength="300" autocomplete="off"></textarea>
        </td>
        </tr>
      </Table>

  <table>
  <td class="text-center" style="width: 20%;">
    </td>
    <td class="text-center" style="width: 20%;">
    <label for="sup-pla" class="control-label">Estado de Formato:</label>
    <select class="form-control" name="box-sform" required>
    <option value="">Seleccione</option>
    <?php  foreach ($all_sform as $sform): // Prueba?>
    <option value="<?php echo (int)$sform['id'] //Prueba?>">
    <?php echo $sform['name_tipo'] ?></option>
    <?php endforeach; ?>
    </select>
    </td>
    <td class="text-center" style="width: 20%;">
    </td>
  </Table>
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
  <button class="btn btn-accept" type="submit" name="10-entrega_formato_abn"><img class="img-botton" src=".\libs\css\img\W\accept.png">Agregar</button>
  </td>
  <?php endif;?>
  </tr>
  </Table>

  </form>
  </div>
  </div>
  </div>


<?php include_once('layouts/footer.php'); ?>
