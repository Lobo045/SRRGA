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
  $sup_rev        = assign_form_view_ofi((int)$_GET['id']);
  $sup_rev_2      = assign_form_view_ofi_sub((int)$_GET['sef']);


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
  <strong><span class="glyphicon-panel glyphicon-file"></span><span>Reporte Oficialia</span></strong>
  </div>

<table>
  <tr>
    <td>
    <a href="#" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-book"></span>Reporte de formatos utilizados</a>
    <a href="#" type="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-warning-sign"></span>Reporte formatos malogrados</a>
    <a onclick="history.back()" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </td>
  </tr>
</Table>

</div>
</div>
</div>


<?php include_once('layouts/footer.php'); ?>
