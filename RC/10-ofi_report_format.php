<?php defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Reporte de formatos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user           = current_user();
  $useradd        = $_SESSION["user_id"];
  $area           = remove_junk(ucfirst($user['user_dept']));

  $usersoli       = remove_junk($sup_rev['us_soli']);
  $all_tip_act    = find_allactive('tip_act');



  $data_id        = $_GET['data'];
  $id_decry       = spec_cha_d($data_id);
  $data_form      = $_GET['form'];
  $form_decry     = spec_cha_d($data_form);

  $data_select    = $_GET['select'];
  $select_decry   = spec_cha_d($data_select);

  $data_sef      = $_GET['sef'];
  $sef_decry      = spec_cha_d($data_sef);


  $secure_4     = remove_junk($sef_decry);
  $rest_tot_a   = sum_entr_rest($sef_decry); //Suma menos de lo ingresado por Oficial

  $sup_rev      = assign_form_view_ofi($id_decry);
  $rem_inf      = report_ofi_data($sef_decry,$form_decry);
  $secure_3     = remove_junk($form_decry);
  $format_inf   = format_detail($form_decry);             //Muestra Tipo de Formato en letra
  $format_panel = remove_junk($format_inf['panel_type']); // Muestra el color del tipo de formato en Panel
?>

<?php foreach ($rest_tot_a as $tot_a):
  $rest_tot_b     = remove_junk($tot_a['rest']); //Resta de lo Reportado?>
<?php endforeach; ?>

<?php foreach ($rem_inf as $lot):?>
  <?php //Datos de Inicio de Form
  $box_id        = remove_junk($lot['id']); //?
  $ra1_entr_b    = remove_junk($lot['ra1_entr']);

  $ra1_entr_sec  = remove_junk($lot['ra1_entr']); //Se debe agregar menos los registros 
  $ra1_entr_sec  = ($ra1_entr_sec + $rest_tot_b);


  $ra2_entr_b    = remove_junk($lot['ra2_entr']);
  $ord_entr      = remove_junk($lot['box_ord']);
  $format_cant_b = remove_junk($lot['tot_entr']);


  $format_sec_b  = remove_junk($lot['format_delive']);
  $format_sec_b  = ($format_sec_b - $rest_tot_b);

  $box_secure   = remove_junk($lot['id']);
  $rem_entr     = remove_junk($lot['rem_entr']);
  $id_box       = remove_junk($lot['box_entr']);
  $format_box   = remove_junk($lot['format_entr']);
  $box_ord      = remove_junk($lot['box_ord']);
  $pla_num      = remove_junk($lot['pla_entr']);
  $mun_entr     = remove_junk($lot['mun_entr']);
  $ofi_entr     = remove_junk($lot['ofi_entr']);
  $tot_form     = remove_junk($lot['tot_entr']);
  $cont_box     = remove_junk($lot['box_cont_sec']);
  $form_tot     = remove_junk($lot['format_delive']);
  $boxstaform   = remove_junk($lot['box_sta_form']);
  $candelpro    = remove_junk($lot['can_del_pro']);
  ?>
<?php endforeach; ?>

<?php
  //if(!$rem_inf)
  //{
    //$session->msg("d","No se encuentra los datos.");
    //redirect('10-control_reception-b?data='.$data_id, false);
  //}
?>  

<?php //Codigo Incertar
if(isset($_POST['10-ofi_report_format']))//Start-B (No Cuenta con Else)
{//Start-B (No Cuenta con Else)
  $req_fields = array('ra1-entr');
  validate_fields($req_fields);
  if(empty($errors))//Start-C
  {//Start-IF-C
    if($select_decry === 'select-1') //Boton Vendido
    {
      $ra1_entr = remove_junk($db->escape($_POST['ra1-entr']));
      $ra2_entr = remove_junk($db->escape($_POST['ra2-entr']));
      $rep_stat = '1'; //Estatus Normal
      $abn_det  = NULL; // Sin Comentarios
      $cad_entr = '00000000000000000000';
      $rtip_act   = '0';
      $select = '1';
    }
    elseif($select_decry === 'select-2') //Boton Exento
    {
      $ra1_entr = remove_junk($db->escape($_POST['ra1-entr']));
      $ra2_entr = remove_junk($db->escape($_POST['ra1-entr']));
      $rep_stat = '1'; //Estatus Normal
      $abn_det  = NULL; // Sin Comentarios
      $cad_entr = remove_junk($db->escape($_POST['cad_entr']));
      $rtip_act = remove_junk($db->escape($_POST['rep-tip-acto']));
      $select = '2';
    }

    elseif($select_decry === 'select-3') //Boton Cancelado
    {
      $ra1_entr = remove_junk($db->escape($_POST['ra1-entr']));
      $ra2_entr = remove_junk($db->escape($_POST['ra1-entr']));
      $rep_stat = '2'; //Estatus Cancelado
      $abn_det  = remove_junk($db->escape($_POST['abn-det']));
      $cad_entr = '00000000000000000000';
      $rtip_act = '0';
      $select   = '3';
    }

    elseif($select_decry === 'select-4') //Boton ?
    {
      $ra1_entr = remove_junk($db->escape($_POST['ra1-entr']));
      $ra2_entr = remove_junk($db->escape($_POST['ra1-entr']));
      $rep_stat = '1'; //Estatus Normal
      $abn_det  = NULL; // Sin Comentarios
      $cad_entr = remove_junk($db->escape($_POST['cad_entr']));
        if($secure_3 === '1' || $secure_3 === '2'){ $rtip_act   = remove_junk($db->escape($_POST['rep-tip-acto']));}
        elseif($secure_3 === '3'){$rtip_act   = '2';}
        elseif($secure_3 === '4'){$rtip_act   = '3';}
        elseif($secure_3 === '5'){$rtip_act   = '4';}
        $select = '4';
    }

    $secure_dup_1   = secure_rev_ra_1($ra1_entr,$ra2_entr);
    foreach ($secure_dup_1 as $dup_1):
      $cont_data_dup_1 = remove_junk($dup_1['COUNT(*)']);
    endforeach;

    $secure_dup_2   = secure_rev_ra_2($ra1_entr,$ra2_entr);
    foreach ($secure_dup_2 as $dup_2):
      $cont_data_dup_2 = remove_junk($dup_2['COUNT(*)']);
    endforeach;

    $ra3_tot   = ($ra2_entr - $ra1_entr);
    $form_tot_rep  = ($ra3_tot + 1);

    $date         = make_date();
    $mounth       = date('m');
    $year         = date('Y');
    if($ra1_entr < $ra1_entr_b)//Start-E
    {//Start-IF-E
      $session->msg('d','El folio: '.$ra1_entr.' debe ser superior que '.$ra1_entr_b.', debe estar dentro del rango de esta entrega.');
      redirect('10-ofi_report_format?data='.$data_id.'&sef='.$data_sef.'&form='.$data_form.'&select='.$data_select, false);
    }//End-IF-E 
    else//Start-Else-E
    {//Start-Else-E
      if($ra2_entr > $ra2_entr_b){//I04
        $session->msg('d','El folio: '.$ra2_entr.' debe ser inferior que '.$ra2_entr_b.', debe estar dentro del rango de esta entrega.');
        redirect('10-ofi_report_format?data='.$data_id.'&sef='.$data_sef.'&form='.$data_form.'&select='.$data_select, false);
      }//I04
      else{//E04
        if ($ra1_entr > $ra2_entr)//I03
        {
          $session->msg('d','El folio Final: '.$ra2_entr.' debe ser mayor que el folio Inicial: '.$ra1_entr.', Favor de revisar');
          redirect('10-ofi_report_format?data='.$data_id.'&sef='.$data_sef.'&form='.$data_form.'&select='.$data_select, false);
        }//I03
        else//E03
        {
            if ($cont_data_dup_1 <> '0')//I02
            {
              $session->msg('d','El folio ingresado ya se encuentra ingresado o dentro de un rango ingresado.');
              redirect('10-ofi_report_format?data='.$data_id.'&sef='.$data_sef.'&form='.$data_form.'&select='.$data_select, false);
            }//I02
            else
            {//E02
              if ($cont_data_dup_2 <> '0')//I01
              {
                $session->msg('d','El folio ingresado ya se encuentra ingresado o dentro de un rango ingresado.');
                redirect('10-ofi_report_format?data='.$data_id.'&sef='.$data_sef.'&form='.$data_form.'&select='.$data_select, false);
              }//I01
              else
              {//E01
                $query        = "INSERT INTO rc_format_report (";
                $query      .=" `control_rep`,`rep_tip_act`,`rep_tip`,`rep_abn`,`rep_stat`,`rem_entr`,`box_entr`,`format_entr`,`box_ord`,`pla_entr`,`mun_entr`,`ofi_entr`,`ra1_entr`,`ra2_entr`,`tot_entr`,`box_cont_sec`,`format_delive`,`us_are`,`contr_sol`,`us_add`,`first_mov`,`mounth_entr`,`year_entr`,`us_soli`,`box_sta_form`,`can_del_pro`,`format_report`,`cad_entr`";
                $query      .=") VALUES (";
                $query      .="'{$id_decry}','{$rtip_act}','{$select}','{$abn_det}','{$rep_stat}','{$rem_entr}','{$id_box}','{$format_box}','{$box_ord}','{$pla_num}','{$mun_entr}','{$ofi_entr}','{$ra1_entr}','{$ra2_entr}','{$tot_form}','{$cont_box}','{$form_tot}','{$area}','{$secure_4}','{$useradd}','{$date}','{$mounth}','{$year}','{$usersoli}','{$boxstaform}','{$candelpro}','{$form_tot_rep}','{$cad_entr}'";
                $query      .=")";
                if($db->query($query))//Start-IF-H
                {//Start-IF-H
                  //$update = box_update_delivery($box_id,$sum_rang,$rest_format);
                  $session->msg('s',"Formatos Reportados");
                  //redirect('10-assign_forms?data='.$secure_4, false);
                  redirect('10-ofi_report_format?data='.$data_id.'&sef='.$data_sef.'&form='.$data_form.'&select='.$data_select, false);
                } 
                else//Start-ELSE-H
                {//Start-ELSE-H
                  $session->msg('d',' Lo siento, Registro falló.');
                  redirect('10-ofi_report_format?data='.$data_id.'&sef='.$data_sef.'&form='.$data_form.'&select='.$data_select, false);
                }//End-ELSE-H
              }//E01
            }//E02
        }//E03
      }//E04
    }//End-Else-E
  }//End-IF-C
  else//Start-Else-C
  {//Start-Else-C
    $session->msg("d", $errors);
    redirect('X', false);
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

<?php if(empty($data_select)): //Selector vacio ?>
    <div class="row">
      <div class="col-md-12">
        <div class="panel panel-default">
          <div class="panel-format-neutral clearfix">
            <strong>
            <span class="glyphicon-panel glyphicon-th-list"></span>
            <span>Seleccionar</span>
            </strong>
          </div>
          <div class="panel-body">

          <?php if($form_decry === '1'): //Formato 1?>
            <a href="10-ofi_report_format?data=<?php echo $data_id?>&sef=<?php echo $data_sef?>&form=<?php echo $data_form?>&select=<?php echo spec_cha_e('select-1')?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-file"></span>Vendido</a>
            <a href="10-ofi_report_format?data=<?php echo $data_id?>&sef=<?php echo $data_sef?>&form=<?php echo $data_form?>&select=<?php echo spec_cha_e('select-2')?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-flag"></span>Exento</a>
            <a href="10-ofi_report_format?data=<?php echo $data_id?>&sef=<?php echo $data_sef?>&form=<?php echo $data_form?>&select=<?php echo spec_cha_e('select-3')?>" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-list"></span>Cancelado</a>
            <?php //Selector vacio<a href="10-ofi_report_format_abn?data=<X?php echo (int)$id?X>&sef=<?php echo (int)$sef_decry?X>&form=<X?php echo (int)$form?X>" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-list"></span>(C)</a>  ?>
          <?php elseif($form_decry <> '1'): //Formato 1?>
            <a href="10-ofi_report_format?data=<?php echo $data_id?>&sef=<?php echo $data_sef?>&form=<?php echo $data_form?>&select=<?php echo spec_cha_e('select-4')?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-flag"></span>Reporte</a>
            <a href="10-ofi_report_format?data=<?php echo $data_id?>&sef=<?php echo $data_sef?>&form=<?php echo $data_form?>&select=<?php echo spec_cha_e('select-3')?>" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-list"></span>Cancelado</a>
          <?php  endif;//Formato 1 ?>

            <a href="10-control_reception-c?data=<?php echo $data_id?>" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Formatos</a>
          </div>
        </div>
      </div>
    </div>
  <?php endif;//Selector vacio?>

<?php // if($form === '1'): //Formato 1?>
  <?php if($select_decry === 'select-1'): //Selector 1?>
    <div class="row">
    <div class="col-md-12">
    <div class="panel panel-default">
      <div class="<?php echo $format_panel;?> clearfix">
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <?php if($secure_3 === '1'): //Formato Unico?>
          <span>Reporte formato Unico Vendidos</span></strong>
          <?php endif;?>

          <?php if($secure_3 === '2'): //Formato Unico Homologado?>
          <span>Reporte formato Homologado</span>
          <?php endif;?>

          <?php if($secure_3 === '3'): //Formato Orden Inhumacion?>
          <span>Reporte formato orden de Inhumacion</span>
          <?php endif;?>

          <?php if($secure_3 === '4'): //Formato Entrega de Matrimonio?>
          <span>Reporte formato Entrega de Matrimonio</span>
          <?php endif;?>

          <?php if($secure_3 === '5'): //Formato Entrega de Divorcio?>
          <span>Reporte formato Entrega de Divorcio</span>
          <?php endif;?>

          <?php if($secure_3 > '5'): //Formato ?>
          <span>Reporte formato no Configurado<?php echo remove_junk($rem['ord_entr']); ?></span>
          <?php endif;?>
        </strong>
      </div>

      <form method="post" action="10-ofi_report_format?data=<?php echo $data_id;?>&sef=<?php echo $data_sef;?>&form=<?php echo $data_form;?>&select=<?php echo $data_select;?>" class="clearfix">
        <table class="table">
          <tr><th class="text-center">Datos para Asignacion:</th></tr>
        </table>

        <table class="table">
          <td class="text-center" style="width: 15%;">
            <label class="control-label">Ubicacion:</label>
            <p class="form-view"><?php echo remove_junk($sup_rev['place']);?></p>
          </td>
          <td class="text-center" style="width: 20%;">
            <label class="control-label">Solicitado por:</label>
            <p class="form-view"><?php echo remove_junk($sup_rev['ussoli']);?></p>
          </td>
          <td class="text-center" style="width: 15%;">
            <label for="fech-sol" class="control-label text-center">Entrega Ingresada el:</label>
            <p class="form-view"><?php echo read_date($sup_rev['first_mov']);?></p>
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
            <label for="box-alm" class="control-label">Formatos Restantes:</label>
            <p class="form-view"><?php echo remove_junk(ucwords($format_sec_b));?></p>
          </td>

          <td class="text-center" style="width: 5%;">
            <label for="box-alm" class="control-label">Rango de Reporte:</label>
            <p class="form-view"> <?php echo remove_junk($ra1_entr_b);?> a <?php echo remove_junk($ra2_entr_b); ?></p>
          </td>
          </tr>
        </table>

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
            <th class="text-center" style="width: 20%;"></th>
            <th class="text-center" style="width: 20%;"></th>
            <tr>
          </thead>
          <tbody>
            <?php if($secure_3 === '1'): //Formato Unico?>
              <td class="text-center">
              <input type="text" class="text-center form-control form-number" id="ran1_01_d" name="ra1-entr" placeholder="Folio Inicial" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
              </td>
              <td class="text-center">
              <div id="result-ran1_01_d"></div>
              </td>

              <td class="text-center">
              <input type="text" class="text-center form-control form-number" id="ran2_01_d" name="ra2-entr" placeholder="Folio Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
              </td>
              <td class="text-center">
              <div id="result-ran2_01_d"></div>
              </td>
            <?php endif;?>

            <?php if($secure_3 === '2'): //Formato Unico Homologado?>
              <td class="text-center">
              <label for="control-label" class="control-label">Folio de Reporte Inicial:</label>
              <input type="text" class="text-center form-control form-number" id="ran1_02_d" name="ra1-entr" placeholder="Folio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
              </td>
              <td class="text-center" style="width: 5%;">
              <div id="result-ran1_02_d"></div>
              </td>

              <td class="text-center">
              <label for="control-label" class="control-label">Folio de Reporte Final:</label>
              <input type="text" class="text-center form-control form-number" id="ran2_02_d" name="ra2-entr" placeholder="Folio Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
              </td>
              <td class="text-center">
              <div id="result-ran2_02_d"></div>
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

              <td class="text-center">
              <label for="control-label" class="control-label">Folio de Reporte Final:</label>
              <input type="text" class="text-center form-control form-number" id="ran2_03_d" name="ra2-entr" placeholder="Folio Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
              </td>
              <td class="text-center">
              <div id="result-ran2_03_d"></div>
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

              <td class="text-center">
              <label for="control-label" class="control-label">Folio de Reporte Final:</label>
              <input type="text" class="text-center form-control form-number" id="ran2_04_d" name="ra2-entr" placeholder="Folio Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
              </td>
              <td class="text-center">
              <div id="result-ran2_04_d"></div>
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

              <td class="text-center">
              <label for="control-label" class="control-label">Folio de Reporte Final:</label>
              <input type="text" class="text-center form-control form-number" id="ran2_05_d" name="ra2-entr" placeholder="Folio Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
              </td>
              <td class="text-center">
              <div id="result-ran2_05_d"></div>
              </td>
            <?php endif;?>
          </tbody>
        </table>

        <table>
          <td class="text-center" style="width: 40%;">
          </td>
          <td class="text-center" style="width: 5%;">
            <a href="10-ofi_report_format?data=<?php echo $data_id?>&sef=<?php echo $data_sef?>&form=<?php echo $data_form?>" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Seleccion</a>
          </td>
          <td class="text-center" style="width: 5%;">
          <button class="btn btn-accept" type="submit" name="10-ofi_report_format"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
          </td>
          </tr>
        </Table>
      </form>

    </div>
    </div>
    </div>
  <?php endif;//Selector 1?>

  <?php if($select_decry === 'select-2'): //Selector 2?>
    <div class="row">
    <div class="col-md-12">
    <div class="panel panel-default">
      <div class="<?php echo $format_panel;?> clearfix">
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <?php if($secure_3 === '1'): //Formato Unico?>
          <span>Reporte formato Unico</span></strong>
          <?php endif;?>

          <?php if($secure_3 === '2'): //Formato Unico Homologado?>
          <span>Reporte formato Homologado</span>
          <?php endif;?>

          <?php if($secure_3 === '3'): //Formato Orden Inhumacion?>
          <span>Reporte formato orden de Inhumacion</span>
          <?php endif;?>

          <?php if($secure_3 === '4'): //Formato Entrega de Matrimonio?>
          <span>Reporte formato Entrega de Matrimonio</span>
          <?php endif;?>

          <?php if($secure_3 === '5'): //Formato Entrega de Divorcio?>
          <span>Reporte formato Entrega de Divorcio</span>
          <?php endif;?>

          <?php if($secure_3 > '5'): //Formato ?>
          <span>Reporte formato no Configurado<?php echo remove_junk($rem['ord_entr']); ?></span>
          <?php endif;?>
        </strong>
      </div>

      <form method="post" action="10-ofi_report_format?data=<?php echo $data_id;?>&sef=<?php echo $data_sef;?>&form=<?php echo $data_form;?>&select=<?php echo $data_select;?>" class="clearfix">
        <table class="table">
          <tr><th class="text-center">Datos para Asignacion:</th></tr>
        </table>

        <table class="table">
          <td class="text-center" style="width: 15%;">
            <label class="control-label">Ubicacion:</label>
            <p class="form-view"><?php echo remove_junk($sup_rev['place']);?></p>
          </td>
          <td class="text-center" style="width: 20%;">
            <label class="control-label">Solicitado por:</label>
            <p class="form-view"><?php echo remove_junk($sup_rev['ussoli']);?></p>
          </td>
          <td class="text-center" style="width: 15%;">
            <label for="fech-sol" class="control-label text-center">Entrega Ingresada el:</label>
            <p class="form-view"><?php echo read_date($sup_rev['first_mov']);?></p>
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
            <p class="form-view"><?php echo remove_junk(ucwords($box_id));?></p>
          </td>

          <td class="text-center" style="width: 5%;">
            <label for="box-alm" class="control-label">Orden en Caja:</label>
            <p class="form-view"><?php echo remove_junk(ucwords($ord_entr));?></p>
          </td>

          <td class="text-center" style="width: 5%;">
            <label for="box-alm" class="control-label">Formatos pendientes:</label>
            <p class="form-view"><?php echo remove_junk(ucwords($format_sec_b));?></p>
          </td>

          <td class="text-center" style="width: 5%;">
            <label for="box-alm" class="control-label">Rango de Reporte:</label>
            <p class="form-view"> <?php echo remove_junk($ra1_entr_b);?> a <?php echo remove_junk($ra2_entr_b); ?></p>
          </td>

          </tr>
        </table>

        <table class="table">
          <tr>
          <th class="text-center" style="width: 20%;">
          <label for="control-label" class="control-label">Datos para Reporte:</label>
          </th>
          </tr>
        </table>

        <table class="table">
          <td class="text-center" style="width: 20%;"></td>
          <td class="text-center" style="width: 20%;">
            <div class="text-center form-group">
            <label for="Estado">Tipo de Acto:</label>
            <select class="text-center form-control" name="rep-tip-acto" required>
            <option value="">Seleccione tipo de acto</option>
            <?php  foreach ($all_tip_act as $ata): ?>
            <option value="<?php echo (int)$ata['id'] ?>">
            <?php echo $ata['act_name'] ?></option>
            <?php endforeach; ?>
            </select>
            </div>
          </td>
          <td class="text-center" style="width: 20%;"></td>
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

            <td class="text-center" style="width: 30%;">
              <label for="control-label" class="control-label">Cadena (20 Numeros):</label>
              <input type="text" class="text-center form-control form-number-1" name="cad_entr" placeholder="Cadena" minlength="19" maxlength="20" required>
            </td>
          </tbody>
        </table>

        <table>
          <td class="text-center" style="width: 40%;">
          </td>
          <td class="text-center" style="width: 5%;">
            <a href="10-ofi_report_format?data=<?php echo $data_id?>&sef=<?php echo $data_sef?>&form=<?php echo $data_form?>" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Seleccion</a>
          </td>
          <td class="text-center" style="width: 5%;">
          <button class="btn btn-accept" type="submit" name="10-ofi_report_format"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
          </td>
          </tr>
        </Table>
      </form>

    </div>
    </div>
    </div>
  <?php endif;//Selector 2?>

  <?php if($select_decry === 'select-3'): //Selector 3?>
    <div class="row">
    <div class="col-md-12">
    <div class="panel panel-default">
      <div class="<?php echo $format_panel;?> clearfix">
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <?php if($secure_3 === '1'): //Formato Unico?>
          <span>Reporte cancelacion formato Unico</span></strong>
          <?php endif;?>

          <?php if($secure_3 === '2'): //Formato Unico Homologado?>
          <span>Reporte formato Homologado</span>
          <?php endif;?>

          <?php if($secure_3 === '3'): //Formato Orden Inhumacion?>
          <span>Reporte formato orden de Inhumacion</span>
          <?php endif;?>

          <?php if($secure_3 === '4'): //Formato Entrega de Matrimonio?>
          <span>Reporte formato Entrega de Matrimonio</span>
          <?php endif;?>

          <?php if($secure_3 === '5'): //Formato Entrega de Divorcio?>
          <span>Reporte formato Entrega de Divorcio</span>
          <?php endif;?>

          <?php if($secure_3 > '5'): //Formato ?>
          <span>Reporte formato no Configurado<?php echo remove_junk($rem['ord_entr']); ?></span>
          <?php endif;?>
        </strong>
      </div>

      <form method="post" action="10-ofi_report_format?data=<?php echo $data_id;?>&sef=<?php echo $data_sef;?>&form=<?php echo $data_form;?>&select=<?php echo $data_select;?>" class="clearfix">
        <table class="table">
          <tr><th class="text-center">Datos para Asignacion:</th></tr>
        </table>

        <table class="table">
          <td class="text-center" style="width: 15%;">
            <label class="control-label">Ubicacion:</label>
            <p class="form-view"><?php echo remove_junk($sup_rev['place']);?></p>
          </td>
          <td class="text-center" style="width: 20%;">
            <label class="control-label">Solicitado por:</label>
            <p class="form-view"><?php echo remove_junk($sup_rev['ussoli']);?></p>
          </td>
          <td class="text-center" style="width: 15%;">
            <label for="fech-sol" class="control-label text-center">Entrega Aceptada el:</label>
            <p class="form-view"><?php echo read_date($sup_rev['first_mov']);?></p>
          </td>
          </tr>
        </table>
          
        <table class="table">
          <thead>
          <tr>
          <th class="text-center" style="width: 40%;">Datos de formatos restantes</th>
          </tr>
          </thead>
        </table>

        <table class="table">
          <tbody>
          <tr>
          <td class="text-center" style="width: 5%;">
            <label for="box-alm" class="control-label">Formatos pendientes:</label>
            <p class="form-view"><?php echo remove_junk(ucwords($format_sec_b)); ?></p>
          </td>
          <td class="text-center" style="width: 5%;">
            <label for="box-alm" class="control-label">Rango de Reporte:</label>
            <p class="form-view"> <?php echo remove_junk($ra1_entr_b);?> a <?php echo remove_junk($ra2_entr_b); ?></p>
          </td>
          </tr>
        </table>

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
          </tbody>
        </table>

        <table class="table"><?php //Detalles para Cancelacion select 3?>
          <tr>
            <th class="text-center" style="width: 2%;">Motivo de Cancelacion</th>
          </tr>
          <tr>
            <td>
            <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
            <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="abn-det" placeholder="Anotaciones." rows="3" cols="130" maxlength="300" autocomplete="off" required></textarea>
            </td>
          </tr>
        </Table>

        <table>
          <td class="text-center" style="width: 40%;">
          </td>
          <td class="text-center" style="width: 5%;">
            <a href="10-ofi_report_format?data=<?php echo $data_id?>&sef=<?php echo $data_sef?>&form=<?php echo $data_form?>" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Seleccion</a>
          </td>
          <td class="text-center" style="width: 5%;">
          <button class="btn btn-accept" type="submit" name="10-ofi_report_format"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
          </td>
          </tr>
        </Table>
      </form>

    </div>
    </div>
    </div>
  <?php endif;//Selector 3?>

  <?php if($select_decry === 'select-4'): //Selector 2?>
    <div class="row">
    <div class="col-md-12">
    <div class="panel panel-default">
      <div class="<?php echo $format_panel;?> clearfix">
        <strong>
          <span class="glyphicon-panel glyphicon-file"></span>
          <?php if($secure_3 === '1'): //Formato Unico?>
          <span>Reporte formato Unico</span></strong>
          <?php endif;?>

          <?php if($secure_3 === '2'): //Formato Unico Homologado?>
          <span>Reporte formato Homologado</span>
          <?php endif;?>

          <?php if($secure_3 === '3'): //Formato Orden Inhumacion?>
          <span>Reporte formato orden de Inhumacion</span>
          <?php endif;?>

          <?php if($secure_3 === '4'): //Formato Entrega de Matrimonio?>
          <span>Reporte formato Entrega de Matrimonio</span>
          <?php endif;?>

          <?php if($secure_3 === '5'): //Formato Entrega de Divorcio?>
          <span>Reporte formato Entrega de Divorcio</span>
          <?php endif;?>

          <?php if($secure_3 > '5'): //Formato ?>
          <span>Reporte formato no Configurado<?php echo remove_junk($rem['ord_entr']); ?></span>
          <?php endif;?>
        </strong>
      </div>

      <form method="post" action="10-ofi_report_format?data=<?php echo $data_id;?>&sef=<?php echo $data_sef;?>&form=<?php echo $data_form;?>&select=<?php echo $data_select;?>" class="clearfix">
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
            <label for="box-alm" class="control-label">Formatos pendientes:</label>
            <input type="text" class="text-center form-control" value="<?php echo remove_junk(ucwords($format_sec_b)); ?>" Disabled>
          </td>

          <td class="text-center" style="width: 5%;">
            <label for="box-alm" class="control-label">Rango de Registro:</label>
            <input type="text" class="text-center form-control" value="<?php echo remove_junk($ra1_entr_b);?> a <?php echo remove_junk($ra2_entr_b); ?>" Disabled>
          </td>
          </tr>
        </table>

        <table class="table">
          <tr>
          <th class="text-center" style="width: 20%;">
          <label for="control-label" class="control-label">Rango folios para entrega:</label>
          </th>
          </tr>
        </table>

        <?php if($secure_3 === '1' || $secure_3 === '2'): //Formato Unico y Homologado?>
        <table class="table">
          <td class="text-center" style="width: 20%;"></td>
          <td class="text-center" style="width: 20%;">
            <div class="text-center form-group">
            <label for="Estado">Tipo de Acto:</label>
            <select class="text-center form-control" name="rep-tip-acto" required>
            <option value="">Seleccione tipo de acto</option>
            <?php  foreach ($all_tip_act as $ata): ?>
            <option value="<?php echo (int)$ata['id'] ?>">
            <?php echo $ata['act_name'] ?></option>
            <?php endforeach; ?>
            </select>
            </div>
          </td>
          <td class="text-center" style="width: 20%;"></td>
        </table>
        <?php endif;?>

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

            <td class="text-center" style="width: 30%;">
              <label for="control-label" class="control-label">Cadena (20 Numeros):</label>
              <input type="text" class="text-center form-control form-number-1" name="cad_entr" placeholder="Cadena" minlength="19" maxlength="20" required>
            </td>
          </tbody>
        </table>

        <table>
          <td class="text-center" style="width: 40%;">
          </td>
          <td class="text-center" style="width: 5%;">
            <a href="10-ofi_report_format?data=<?php echo $data_id?>&sef=<?php echo $data_sef?>&form=<?php echo $data_form?>" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Seleccion</a>
          </td>
          <td class="text-center" style="width: 5%;">
          <button class="btn btn-accept" type="submit" name="10-ofi_report_format"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
          </td>
          </tr>
        </Table>
      </form>

    </div>
    </div>
    </div>
  <?php endif;//Selector 2?>
<?php // endif;//Formato 1 ?>





<div class="row">
<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-list-alt"></span>
      <span>Formatos Reportados</span>
      </strong>

      <?PHP//div pull-right?>
        <div class="pull-right">
          <td style="width: 5%;">
          </td>
        </div>
      <?PHP//div pull-right?>
    </div>

    <?PHP//Form?>

      <?php //Definicion de Actas Entrega y Excluidas
        $condition        = $sup_ofi; 
        $cont_form_rep    = count_forms_report_type($id_decry,$form_decry);
        $result_1_rep	    = view_format_report_type($id_decry,$form_decry);
        //$result_concept	  =  view_concept_report($condition);
      ?>

      <table class="table">
        <tr><th class="text-center">Formatos Reportados:</th></tr>
        </table>
        </tr>
      </table>

      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center" style="width: 1%;">T. Formato:</th>
            <th class="text-center" style="width: 1%;">Acto Reporte:</th>
            <th class="text-center" style="width: 1%;">Tipo:</th>
            <th class="text-center" style="width: 10%;">Rango de Formatos:</th>
            <th class="text-center" style="width: 10%;">Cadena:</th>
            <th class="text-center" style="width: 1%;">Total Reportado:</th>
            <th class="text-center" style="width: 10%;">Fecha Ingreso:</th>
            <th class="text-center" style="width: 10%;">Usuario Ingreso:</th>
            <th class="text-center" style="width: 5%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($cont_form_rep as $cont):
            $cont_data = remove_junk($cont['COUNT(*)']);
            endforeach;
            if($cont_data > 0){
            $n =  1;
            foreach ($result_1_rep as $val):?>
            <?php $format = remove_junk($val['format_entr']); $blbuc = block_button_cancel($condition,$format); ?>
            <tr>
              <td class="text-center"><?php echo count_id_2();?></td>
              <td class="text-center"><span class="label" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['format_name'])?></span></td>
              <?php if (empty($val['rep_tip_act'])): ?>
                <td class="text-center"><span class="label" style="background-color:#993b38;">Sin Acto</span></td>
              <?php elseif ($val['rep_tip_act'] === '0'): ?>
              <td class="text-center"><span class="label" style="background-color:#993b38;">Sin Acto</span></td>
              <?php elseif ($val['rep_tip_act'] <> '0'): ?>
                <td class="text-center"><span class="label" style="background-color:<?php echo remove_junk($val['color_act'])?>;"><?php echo remove_junk($val['act_name'])?></span></td>
              <?php endif; ?>



              <?php if (empty($val['rep_tip'])): ?>
                <td class="text-center"><span class="label" style="background-color:#993b38;">Error 1</span></td>
              <?php elseif ($val['rep_tip'] > '4'): ?>
                <td class="text-center"><span class="label label-danger">Error 2</span></td>
              <?php elseif ($val['rep_tip'] === '4'): ?>
                <td class="text-center"><span class="label label-success">Exento</span></td>
              <?php elseif ($val['rep_tip'] === '3'): ?>
                <td class="text-center"><span class="label label-danger">Cancelado</span></td>
              <?php elseif ($val['rep_tip'] === '2'): ?>
              <td class="text-center"><span class="label label-success">Exento</span></td>
              <?php elseif ($val['rep_tip'] === '1'): ?>
                <td class="text-center"><span class="label label-success">Vendido</span></td>
              <?php endif; ?>




              <?php if ($val['ra1_entr'] <> $val['ra2_entr']): ?>
                <td class="text-center"><?php echo remove_junk($val['ra1_entr']); ?> a <?php echo remove_junk($val['ra2_entr']); ?></td>
              <?php elseif ($val['ra1_entr'] === $val['ra2_entr']): ?>
                <td class="text-center"><?php echo remove_junk($val['ra1_entr']); ?></td>
              <?php endif; ?>
              <td class="text-center"><?php echo remove_junk($val['cad_entr']); ?></td>
              <td class="text-center"><?php echo remove_junk($val['format_report']); ?></td>
              <td class="text-center"><?php echo read_date($val['last_mov']); ?></td>
              <td class="text-center"><?php echo remove_junk($val['usadd']); ?></td>
              <td class="text-center"><a></a></td>
            </tr>
          <?php endforeach;?>		
          <?php }else{?>
          <tr>
          <td colspan="13" align="center"><strong>No se han reportado formatos</strong></td>
          </tr>
          <?php } ?>
        </tbody>
      </table> 


    <?PHP//Form?>
  </div><?php //panel default ?>
</div>
</div>


<?php include_once('layouts/footer.php'); ?>