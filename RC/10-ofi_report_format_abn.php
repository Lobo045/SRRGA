<?php defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Reporte de formatos afectados';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user           = current_user();
  $useradd        = $_SESSION["user_id"];
  $area           = remove_junk(ucfirst($user['user_dept']));
  $secure_3       = remove_junk((int)$_GET['form']);
  $format_inf     = format_detail((int)$_GET['form']); //Muestra Tipo de Formato
  $format_panel   = remove_junk($format_inf['panel_type']);
  $secure_4       = remove_junk((int)$_GET['sef']);
  $sup_rev        = assign_form_view_ofi((int)$_GET['id']);
  $usersoli       = remove_junk($sup_rev['us_soli']);
  $rem_inf        = report_ofi_data((int)$_GET['sef'],(int)$_GET['form']);

  $rest_tot_a     = sum_entr_rest((int)$_GET['sef']); //Suma menos de lo ingresado por Oficial
?>

<?php foreach ($rest_tot_a as $tot_a):
  $rest_tot_b     = remove_junk($tot_a['rest']); //Resta de lo Reportado?>
<?php endforeach; ?>

<?php foreach ($rem_inf as $lot):?>
  <?php //Datos de Inicio de Form
  $box_id         = remove_junk($lot['id']); //?
  $ra1_entr_b     = remove_junk($lot['ra1_entr']);

  $ra1_entr_sec  = remove_junk($lot['ra1_entr']); //Se debe agregar menos los registros 
  $ra1_entr_sec  = ($ra1_entr_sec + $rest_tot_b);


  $ra2_entr_b     = remove_junk($lot['ra2_entr']);
  $ord_entr       = remove_junk($lot['box_ord']);
  $format_cant_b  = remove_junk($lot['tot_entr']);



  $format_sec_b  = remove_junk($lot['format_delive']);
  $format_sec_b  = ($format_sec_b - $rest_tot_b);



  $box_secure     = remove_junk($lot['id']);
  $rem_entr       = remove_junk($lot['rem_entr']);
  $id_box         = remove_junk($lot['box_entr']);
  $format_box     = remove_junk($lot['format_entr']);
  $box_ord        = remove_junk($lot['box_ord']);
  $pla_num        = remove_junk($lot['pla_entr']);
  $mun_entr       = remove_junk($lot['mun_entr']);
  $ofi_entr       = remove_junk($lot['ofi_entr']);
  $tot_form       = remove_junk($lot['tot_entr']);
  $cont_box       = remove_junk($lot['box_cont_sec']);
  $form_tot       = remove_junk($lot['format_delive']);
  $boxstaform     = remove_junk($lot['box_sta_form']);
  $candelpro      = remove_junk($lot['can_del_pro']);
  ?>
<?php endforeach; ?>

<?php
  if(!$rem_inf)
  {
    $session->msg("d","No se encuentra los datos.");
    redirect('10-control_reception-b?id='.$_GET['id'], false);
  }
?>  

<?php //Codigo Incertar
if(isset($_POST['10-ofi_report_format_abn']))//Start-B (No Cuenta con Else)
{//Start-B (No Cuenta con Else)
  $req_fields = array('ra1-entr');
  validate_fields($req_fields);
  if(empty($errors))//Start-C
  {//Start-IF-C
    $ra1_entr   =  remove_junk($db->escape($_POST['ra1-entr']));
    $ra2_entr   =  remove_junk($db->escape($_POST['ra1-entr']));
    $abn_det    =  remove_junk($db->escape($_POST['abn-det']));
    $cad_entr   =  '00000000000000000000';
    $date       =  make_date();
    $mounth     =  date('m');
    $year       =  date('Y');
    if($ra1_entr < $ra1_entr_sec)//Start-E
    {//Start-IF-E
      $session->msg('d','El folio: '.$ra1_entr.' debe ser superior que '.$ra1_entr_sec.', debe estar dentro del rango');
      redirect('10-ofi_report_format_abn?id='.$_GET['id'].'&sef='.$_GET['sef'].'&form='.$_GET['form'], false);
    }//End-IF-E 
    else//Start-Else-E
    {//Start-Else-E
      if($ra2_entr > $ra2_entr_b)//Start-IF-F
      {//Start-IF-F
        $session->msg('d','El folio: '.$ra2_entr.' debe ser inferior que '.$ra2_entr_b.', debe estar dentro del rango');
        redirect('10-ofi_report_format_abn?id='.$_GET['id'].'&sef='.$_GET['sef'].'&form='.$_GET['form'], false);
      }//End-IF-F
      else//Start-else-F
      {//Start-else-F
        if ($ra1_entr <> $ra1_entr_sec)//Start-IF-G
        {//Start-IF-G (Filtro con Consecutivo del Rango de entrega)
          $session->msg('d','El folio: '.$ra1_entr.' de inicio no es consecutivo del rango inicial de la entrega '.$ra1_entr_sec.', Favor de segir el consecutivo. (Filtro Inicio A)');
          redirect('10-ofi_report_format_abn?id='.$_GET['id'].'&sef='.$_GET['sef'].'&form='.$_GET['form'], false);
        }//End-IF-G
        else//Start-Else-G
        {//Start-Else-G
          if ($ra1_entr > $ra2_entr)//Start-IF-G-A
          {
            $session->msg('d','El folio Final: '.$ra2_entr.' debe ser mayor que el folio Inicial: '.$ra1_entr.', Favor de revisar');
            redirect('10-ofi_report_format_abn?id='.$_GET['id'].'&sef='.$_GET['sef'].'&form='.$_GET['form'], false);
          }
          else//Start-Else-G-A
          {
            // Entregas en Cajas
            $query        = "INSERT INTO rc_format_report (";
            $query      .=" `rem_entr`,`box_entr`,`format_entr`,`box_ord`,`pla_entr`,`mun_entr`,`ofi_entr`,`ra1_entr`,`ra2_entr`,`cad_entr`,`tot_entr`,`box_cont_sec`,`format_delive`,`us_are`,`contr_sol`,`us_add`,`first_mov`,`mounth_entr`,`year_entr`,`us_soli`,`box_sta_form`,`can_del_pro`,`rep_abn`,`format_report`";
            $query      .=") VALUES (";
            $query      .="'{$rem_entr}','{$id_box}','{$format_box}','{$box_ord}','{$pla_num}','{$mun_entr}','{$ofi_entr}','{$ra1_entr}','{$ra2_entr}','{$cad_entr}','{$tot_form}','{$cont_box}','{$form_tot}','{$area}','{$secure_4}','{$useradd}','{$date}','{$mounth}','{$year}','{$usersoli}','{$boxstaform}','{$candelpro}','{$abn_det}','1'";
            $query      .=")";
            if($db->query($query))//Start-IF-H
            {//Start-IF-H
              //$update = box_update_delivery($box_id,$sum_rang,$rest_format);
              $session->msg('s',"Formato reportado");
              //redirect('10-assign_forms?id='.$secure_4, false);
              redirect('10-control_reception-c?id='.$_GET['id'], false);
            } 
            else//Start-ELSE-H
            {//Start-ELSE-H
              $session->msg('d',' Lo siento, Registro falló.');
              redirect('10-control_reception-c?id='.$_GET['id'], false);
            }//End-ELSE-H
          }//END-Else-G-A
        }//End-Else-G
      }//End-else-F
    }//End-Else-E
  }//End-IF-C
  else//Start-Else-C
  {//Start-Else-C
    $session->msg("d", $errors);
    redirect('10-ofi_report_format_abn?id='.$_GET['id'].'&sef='.$_GET['sef'].'&form='.$_GET['form'], false);
  }//End-ELSE-C
}// End-B (No Cuenta con Else)
?>

<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
  <div class="row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<div class="col-md-12">
<div class="panel panel-default">
  <div class="<?php echo $format_panel;?> clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-file"></span>
      <?php if($secure_3 === '1'): //Formato Unico?>
      <span>Reporte formato unico afectado</span></strong>
      <?php endif;?>

      <?php if($secure_3 === '2'): //Formato Unico Homologado?>
      <span>Reporte formato homologado afectado</span>
      <?php endif;?>

      <?php if($secure_3 === '3'): //Formato Orden Inhumacion?>
      <span>Reporte formato orden de inhumacion afectado</span>
      <?php endif;?>

      <?php if($secure_3 === '4'): //Formato Entrega de Matrimonio?>
      <span>Reporte formato de Matrimonio afectado</span>
      <?php endif;?>

      <?php if($secure_3 === '5'): //Formato Entrega de Divorcio?>
      <span>Reporte formato Divorcio afectado</span>
      <?php endif;?>

      <?php if($secure_3 > '5'): //Formato ?>
      <span>Reporte formato no Configurado<?php echo remove_junk($rem['ord_entr']); ?> afectado</span>
      <?php endif;?>
    </strong>
  </div>

  <form method="post" action="10-ofi_report_format_abn?id=<?php echo (int)$_GET['id'];?>&sef=<?php echo (int)$_GET['sef'];?>&form=<?php echo (int)$_GET['form'];?>" class="clearfix">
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
      
    <table class="table">
      <thead>
      <tr>
      <th class="text-center" style="width: 40%;">Datos de formatos entregado</th>
      </tr>
      </thead>
    </table>

    <table class="table">
      <tbody>
      <tr>
      <td class="text-center" style="width: 5%;">
        <label for="box-alm" class="control-label">Identificador:</label>
        <input type="text" class="text-center form-control" value="<?php echo remove_junk(ucwords($box_id)); ?>" Disabled>
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="box-alm" class="control-label">Orden en Caja:</label>
        <input type="text" class="text-center form-control" value="<?php echo remove_junk(ucwords($ord_entr)); ?>" Disabled>
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="box-alm" class="control-label">Cantidad Restante:</label>
        <input type="text" class="text-center form-control" value="<?php echo remove_junk(ucwords($format_sec_b)); ?>" Disabled>
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="box-alm" class="control-label">Rango Restante:</label>
        <input type="text" class="text-center form-control" value="<?php echo remove_junk($ra1_entr_sec);?> a <?php echo remove_junk($ra2_entr_b); ?>" Disabled>
      </td>
      </tr>
    </table>

    <table class="table">
      <tr>
      <th class="text-center" style="width: 20%;">
      <label for="control-label" class="control-label">Reporte de formatos afectado:</label>
      </th>
      </tr>
    </table>

    <table>
      <thead>
        <tr>
        <th class="text-center" style="width: 20%;"></th>
        <th class="text-center" style="width: 20%;"></th>
        <th class="text-center" style="width: 20%;"></th>
        <tr>
      </thead>
      <tbody>
        <?php if($secure_3 === '1'): //Formato Unico?>
          <td class="text-center">
          <label for="control-label" class="control-label">Folio de Reporte:</label>
          <input type="text" class="text-center form-control form-number" id="ran1_01_d" name="ra1-entr" placeholder="Folio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
          </td>
          <td class="text-center" style="width: 5%;">
          <div id="result-ran1_01_d"></div>
          </td>
        <?php endif;?>

        <?php if($secure_3 === '2'): //Formato Unico Homologado?>
          <td class="text-center">
          <label for="control-label" class="control-label">Folio de Reporte:</label>
          <input type="text" class="text-center form-control form-number" id="ran1_02_d" name="ra1-entr" placeholder="Folio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
          </td>
          <td class="text-center" style="width: 5%;">
          <div id="result-ran1_02_d"></div>
          </td>
        <?php endif;?>

        <?php if($secure_3 === '3'): //Formato Orden Inhumacion?>
          <td class="text-center">
          <label for="control-label" class="control-label">Folio de Reporte:</label>
          <input type="text" class="text-center form-control form-number" id="ran1_03_d" name="ra1-entr" placeholder="Folio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
          </td>
          <td class="text-center" style="width: 5%;">
          <div id="result-ran1_03_d"></div>
          </td>
        <?php endif;?>

        <?php if($secure_3 === '4'): //Formato Entrega de Matrimonio?>
          <td class="text-center">
          <label for="control-label" class="control-label">Folio de Reporte:</label>
          <input type="text" class="text-center form-control form-number" id="ran1_04_d" name="ra1-entr" placeholder="Folio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
          </td>
          <td class="text-center" style="width: 5%;">
          <div id="result-ran1_04_d"></div>
          </td>
        <?php endif;?>

        <?php if($secure_3 === '5'): //Formato Entrega de Divorcio?>
          <td class="text-center">
          <label for="control-label" class="control-label">Folio de Reporte:</label>
          <input type="text" class="text-center form-control form-number" id="ran1_05_d" name="ra1-entr" placeholder="Folio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
          </td>
          <td class="text-center" style="width: 5%;">
          <div id="result-ran1_05_d"></div>
          </td>
        <?php endif;?>

        <table class="table">
          <tr>
            <th class="text-center" style="width: 2%;">Detalle (No Configurado)</th>
          </tr>
          <tr>
            <td>
            <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
            <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="abn-det" placeholder="Anotaciones." rows="3" cols="130" maxlength="300" autocomplete="off" required></textarea>
            </td>
          </tr>
        </Table>


      </tbody>
    </table>

    <table>
      <td class="text-center" style="width: 40%;">
      </td>
      <td class="text-center" style="width: 5%;">
        <a onclick="history.back()" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
      <button class="btn btn-accept" type="submit" name="10-ofi_report_format_abn"><img class="img-botton" src=".\libs\css\img\W\accept.png">Agregar</button>
      </td>
      </tr>
    </Table>
  </form>

</div>
</div>

<?php include_once('layouts/footer.php'); ?>