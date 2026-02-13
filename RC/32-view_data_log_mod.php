<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Vista';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  page_require_level(9);
  $data_id  = $_GET['data']; //Sub
  $id_decry = spec_cha_d($data_id);

  $data_id_2  = $_GET['data_2']; //id
  $id_decry_2 = spec_cha_d($data_id_2);

  $results    = view_log_edit_32('32_pro_ord_inu_mod',$id_decry,$id_decry_2,'1');
  $results_2  = view_log_edit_32('32_pro_ord_inu_mod',$id_decry,$id_decry_2,'2');


  $user     = current_user();
  $usfix    = remove_junk(ucfirst($user['id']));
  $all_rela = find_allactive('32_pro_relationship');
  $useradd  = $_SESSION["user_id"];
  $urank    = remove_junk(ucfirst($user['user_level']));
  $area     = remove_junk(ucfirst($user['user_dept']));
  $uaenc    = remove_junk(ucfirst($user['user_enc']));
  $id       = remove_junk($results['id']);
?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>


<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-headingop clearfix">
  <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Logs de Cambios</span></strong>
</div>


<form class="clearfix">





<table class="table"><?PHP//Fecha entrega"?>
 <tr>
  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Usuario que Modifico:<i style="color: #B22222">(Antes)</i>:</label>
    <p class="form-view"><?php $a_see_users_2 = find_nameuser($results['us_mod']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat'].' '.$asu2['ap_mat']); endforeach;?></p>
  </td>

  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Turno <i style="color: #B22222">(Antes)</i>:</label>
    <p class="form-view"><?php echo read_date($results['mod_mov']); ?></p>
  </td>
 </tr>
</table>

<table class="table"><?PHP//Fecha entrega"?>
 <tr>
  <?php if($results['us_mod'] === $results_2['us_mod']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Usuario que Modifico <i style="color: #388622">(Después)</i></i>:</label>
    <p class="form-view"><?php $a_see_users_2 = find_nameuser($results_2['us_mod']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat'].' '.$asu2['ap_mat']); endforeach;?></p>
  </td>

  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Turno <i style="color: #388622">(Después)</i></i>:</label>
    <p class="form-view"><?php echo read_date($results_2['mod_mov']); ?></p>
  </td>
  <?php endif;?>
 </tr>
</table>

<table class="table"><?PHP//Fecha entrega"?>
 <tr>
  <?php if($results['us_mod'] <> $results_2['us_mod']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Usuario que Modifico <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><i style="color: #B22222"><?php $a_see_users_2 = find_nameuser($results_2['us_mod']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat'].' '.$asu2['ap_mat']); endforeach;?></i></p>
  </td>

  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Turno <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><i style="color: #B22222"><?php echo read_date($results_2['mod_mov']); ?></i></p>
  </td>
  <?php endif;?>
 </tr>
</table>


<table class="table"><?php//Titulo de Suscrito"?>
 <tr>
  <th class="text-center" style="width: 2%;">Datos</th>
 </tr>
</table>

<table class="table"><?PHP//Fecha entrega"?>
 <tr>
  <td class="text-center" style="width: 10%;"></td>
  <td class="text-center" style="width: 10%;">
  <label for="data-25" class="control-label">Tipo <i style="color: #B22222">(Antes)</i>:</label>
    <?php if($results['pro_type_procedure'] === '0'):?>
      <p class="form-view">Sin Tipo de Tramite</p>
    <?php endif;?>
    <?php if($results['pro_type_procedure'] === '1'):?>
      <p class="form-view">Defuncion Normal</p>
    <?php endif;?>
    <?php if($results['pro_type_procedure'] === '2'):?>
      <p class="form-view">Traslado Nacional e Internacional</p>
    <?php endif;?>
    <?php if($results['pro_type_procedure'] === '3'):?>
      <p class="form-view">Sin Tipo de Tramite</p>
    <?php endif;?>
  </td>

  <td class="text-center" style="width: 10%;">
    <label for="data-25" class="control-label">Tipo Difunto <i style="color: #B22222">(Antes)</i>:</label>
    <?php if (remove_junk($results['pro_death']) === '0')
    echo'<p class="form-view"><span class="label label-danger">(N/A)</span></p>';
    if (remove_junk($results['pro_death']) === '1')
    echo'<p class="form-view"><span class="label label-danger">Muerte Fetal</span></p>';
    if (remove_junk($results['pro_death']) === '2')
    echo'<p class="form-view"><span class="label label-info">Fallecimiento</span></p>';
    if (remove_junk($results['pro_death']) === '3')
    echo'<p class="form-view"><span class="label label-info">Miembro Corporal</span></p>';?>
  </td>
  <td class="text-center" style="width: 10%;"></td>
 </tr>
</table>

<table class="table"><?PHP//Fecha entrega"?>
 <tr>
  <td class="text-center" style="width: 10%;"></td>

  <?php if($results['pro_type_procedure'] === $results_2['pro_type_procedure']):?>
    <td class="text-center" style="width: 10%;">
      <label for="data-25" class="control-label">Tipo <i style="color: #388622">(Después)</i>:</label>
      <?php if($results_2['pro_type_procedure'] === '0'):?><p class="form-view">Sin Tipo de Tramite</p><?php endif;?>
      <?php if($results_2['pro_type_procedure'] === '1'):?><p class="form-view">Defuncion Normal</p><?php endif;?>
      <?php if($results_2['pro_type_procedure'] === '2'):?><p class="form-view">Traslado Nacional e Internacional</p><?php endif;?>
      <?php if($results_2['pro_type_procedure'] === '3'):?><p class="form-view">Sin Tipo de Tramite</p><?php endif;?>
    </td>
  <?php endif;?>

  <?php if($results['pro_type_procedure'] <> $results_2['pro_type_procedure']):?>
    <td class="text-center" style="width: 10%;">
      <label for="data-25" class="control-label">Tipo <i style="color: #388622">(Después)</i>:</label>
      <?php if($results_2['pro_type_procedure'] === '0'):?><p class="form-view"><i style="color: #B22222">Sin Tipo de Tramite</i></p><?php endif;?>
      <?php if($results_2['pro_type_procedure'] === '1'):?><p class="form-view"><i style="color: #B22222">Defuncion Normal</i></p><?php endif;?>
      <?php if($results_2['pro_type_procedure'] === '2'):?><p class="form-view"><i style="color: #B22222">Traslado Nacional e Internacional</i></p><?php endif;?>
      <?php if($results_2['pro_type_procedure'] === '3'):?><p class="form-view"><i style="color: #B22222">Sin Tipo de Tramite</i></p><?php endif;?>
    </td>
  <?php endif;?>

  <?php if($results['pro_death'] === $results_2['pro_death']):?>
    <td class="text-center" style="width: 10%;">
      <label for="data-25" class="control-label">Tipo Difunto <i style="color: #388622">(Después)</i>:</label>
      <?php if (remove_junk($results_2['pro_death']) === '0') echo'<p class="form-view"><span class="label label-danger">(N/A)</span></p>';
      if (remove_junk($results_2['pro_death']) === '1') echo'<p class="form-view"><span class="label label-danger">Muerte Fetal</span></p>';
      if (remove_junk($results_2['pro_death']) === '2') echo'<p class="form-view"><span class="label label-info">Fallecimiento</span></p>';
      if (remove_junk($results_2['pro_death']) === '3') echo'<p class="form-view"><span class="label label-info">Miembro Corporal</span></p>';?>
    </td>
  <?php endif;?>

  <?php if($results['pro_death'] <> $results_2['pro_death']):?>
    <td class="text-center" style="width: 10%;">
      <label for="data-25" class="control-label">Tipo Difunto <i style="color: #388622">(Después)</i>:</label>
      <?php if (remove_junk($results_2['pro_death']) === '0') echo'<p class="form-view" style="background-color:#B22222;"><span class="label label-danger">(N/A)</span></p>';
      if (remove_junk($results_2['pro_death']) === '1') echo'<p class="form-view" style="background-color:#B22222;"><span class="label label-danger">Muerte Fetal</span></p>';
      if (remove_junk($results_2['pro_death']) === '2') echo'<p class="form-view"><span class="label label-info">Fallecimiento</span></p>';
      if (remove_junk($results_2['pro_death']) === '3') echo'<p class="form-view" style="background-color:#B22222;"><span class="label label-info">Miembro Corporal</span></p>';?>
    </td>
  <?php endif;?>

  <td class="text-center" style="width: 10%;"></td>
 </tr>
</table>

<table class="table"><?php//Titulo de Suscrito"?>
 <tr>
  <th class="text-center" style="width: 2%;">Datos Internos.</th>
 </tr>
</table>

<table class="table"><?PHP//Fecha entrega"?>
 <tr>
  <td class="text-center" style="width: 10%;">
      <label for="data-4" class="control-label">Ingreso <i style="color: #B22222">(Antes)</i>:</label>
      <p class="form-view"><?php echo date_full($results['first_mov']);?></p>
    </td>
  <td class="text-center" style="width: 10%;">
      <label for="data-4" class="control-label">Turno <i style="color: #B22222">(Antes)</i>:</label>
      <p class="form-view"><?php echo remove_junk($results['pro_section']); ?>-<?php echo remove_junk($results['pro_turn']);?></p>
    </td>
    <td class="text-center" style="width: 10%;">
      <label for="data-4" class="control-label">Fecha de entrega estimada <i style="color: #B22222">(Antes)</i>:</label>
      <p class="form-view"><?php echo date_full($results['fetch_delivery']); ?></p>
    </td>
 </tr>
</table>

<table class="table"><?PHP//Fecha entrega"?>
 <tr>
 <?php if(date_full($results['first_mov']) === date_full($results_2['first_mov'])):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Ingreso <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><?php echo date_full($results_2['first_mov']);?></p>
  </td>
  <?php endif;?>
  <?php if(date_full($results['first_mov']) <> date_full($results_2['first_mov'])):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Ingreso <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><i style="color: #B22222"><?php echo date_full($results_2['first_mov']);?></i></p>
  </td>
  <?php endif;?>

  <?php if($results['pro_section'] === $results_2['pro_section']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Turno <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results_2['pro_section']); ?>-<?php echo remove_junk($results_2['pro_turn']);?></p>
  </td>
  <?php endif;?>
  <?php if($results['pro_section'] <> $results_2['pro_section']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Turno <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><i style="color: #B22222"><?php echo remove_junk($results_2['pro_section']); ?>-<?php echo remove_junk($results_2['pro_turn']);?></i></p>
  </td>
  <?php endif;?>

  <?php if(date_full($results['fetch_delivery']) === date_full($results_2['fetch_delivery'])):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Fecha de entrega estimada <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><?php echo date_full($results_2['fetch_delivery']);?></p>
  </td>
  <?php endif;?>

  <?php if(date_full($results['fetch_delivery']) <> date_full($results_2['fetch_delivery'])):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Fecha de entrega estimada <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><i style="color: #B22222"><?php echo date_full($results_2['fetch_delivery']);?></i></p>
  </td>
  <?php endif;?>

 </tr>
</table>

<table class="table"><?php//Titulo de Suscrito"?>
 <tr>
  <th class="text-center" style="width: 2%;">Datos de Suscrito.</th>
 </tr>
</table>

<table class="table"><?PHP//Nombre Suscrito"?>
 <tr>
  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Nombre <i style="color: #B22222">(Antes)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_nom']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-5" class="control-label">Apellido Paterno <i style="color: #B22222">(Antes)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_apepat']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-6" class="control-label">Apellido Materno <i style="color: #B22222">(Antes)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_apemat']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
      <label for="data-15" class="control-label">Parentesco <i style="color: #B22222">(Antes)</i>:</label>
      <?php $parent = find_by_id('32_pro_relationship',$results['pro_parent_fam']); ?>
      <p class="form-view"><?php echo remove_junk($parent['name']);?></p>
    </td>
 </tr>
</table>

<table class="table"><?PHP//Nombre Suscrito"?>
 <tr>
  <?php if($results['pro_nom'] === $results_2['pro_nom']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Nombre <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results_2['pro_nom']);?></p>
  </td>
  <?php endif;?>
  <?php if($results['pro_nom'] <> $results_2['pro_nom']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Nombre <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><i style="color: #B22222"><?php echo remove_junk($results_2['pro_nom']);?></i></p>
  </td>
  <?php endif;?>
  <?php if($results['pro_apepat'] === $results_2['pro_apepat']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-5" class="control-label">Apellido Paterno <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results_2['pro_apepat']);?></p>
  </td>
  <?php endif;?>
  <?php if($results['pro_apepat'] <> $results_2['pro_apepat']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-5" class="control-label">Apellido Paterno <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><i style="color: #B22222"><?php echo remove_junk($results_2['pro_apepat']);?></i></p>
  </td>
  <?php endif;?>
  <?php if($results['pro_apemat'] === $results_2['pro_apemat']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-6" class="control-label">Apellido Materno <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results_2['pro_apemat']);?></p>
  </td>
  <?php endif;?>
  <?php if($results['pro_apemat'] <> $results_2['pro_apemat']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-6" class="control-label">Apellido Materno <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><i style="color: #B22222"><?php echo remove_junk($results_2['pro_apemat']);?></i></p>
  </td>
  <?php endif;?>
  <?php if($results['pro_parent_fam'] === $results_2['pro_parent_fam']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-15" class="control-label">Parentesco <i style="color: #388622">(Después)</i>:</label>
    <?php $parent = find_by_id('32_pro_relationship',$results_2['pro_parent_fam']); ?>
    <p class="form-view"><?php echo remove_junk($parent['name']);?></p>
  </td>
  <?php endif;?>
  <?php if($results['pro_parent_fam'] <> $results_2['pro_parent_fam']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-15" class="control-label">Parentesco <i style="color: #388622">(Después)</i>:</label>
    <?php $parent = find_by_id('32_pro_relationship',$results_2['pro_parent_fam']); ?>
    <p class="form-view"><i style="color: #B22222"><?php echo remove_junk($parent['name']);?></i></p>
  </td>
  <?php endif;?>
 </tr>
</table>

<table class="table"><?php//Titulo de Difunto"?>
 <tr>
  <th class="text-center" style="width: 2%;">Datos de Difunto.</th>
 </tr>
</table>

<table class="table"><?PHP//Nombre Difunto"?>
 <tr>
  <td class="text-center" style="width: 10%;">
    <label for="data-7" class="control-label">Nombre <i style="color: #B22222">(Antes)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_nom_dif']);?></p>
  </td>
    <td class="text-center" style="width: 10%;">
    <label for="data-8" class="control-label">Apellido Paterno <i style="color: #B22222">(Antes)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_apepat_dif']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-9" class="control-label">Apellido Materno <i style="color: #B22222">(Antes)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_apemat_dif']);?></p>
  </td>
 </tr>
</table>

<table class="table"><?PHP//Nombre Difunto"?>
 <tr>
  <?php if($results['pro_nom_dif'] === $results_2['pro_nom_dif']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-7" class="control-label">Nombre <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results_2['pro_nom_dif']);?></p>
  </td>
  <?php endif;?>
  <?php if($results['pro_nom_dif'] <> $results_2['pro_nom_dif']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-7" class="control-label">Nombre <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><i style="color: #B22222"><?php echo remove_junk($results_2['pro_nom_dif']);?></i></p>
  </td>
  <?php endif;?>
  <?php if($results['pro_apepat_dif'] === $results_2['pro_apepat_dif']):?>
    <td class="text-center" style="width: 10%;">
    <label for="data-8" class="control-label">Apellido Paterno <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results_2['pro_apepat_dif']);?></p>
  </td>
  <?php endif;?>
  <?php if($results['pro_apepat_dif'] <> $results_2['pro_apepat_dif']):?>
    <td class="text-center" style="width: 10%;">
    <label for="data-8" class="control-label">Apellido Paterno <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><i style="color: #B22222"><?php echo remove_junk($results_2['pro_apepat_dif']);?></i></p>
  </td>
  <?php endif;?>
  <?php if($results['pro_apemat_dif'] === $results_2['pro_apemat_dif']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-9" class="control-label">Apellido Materno <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results_2['pro_apemat_dif']);?></p>
  </td>
  <?php endif;?>
  <?php if($results['pro_apemat_dif'] <> $results_2['pro_apemat_dif']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-9" class="control-label">Apellido Materno <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><i style="color: #B22222"><?php echo remove_junk($results_2['pro_apemat_dif']);?></i></p>
  </td>
  <?php endif;?>
 </tr>
</table>

<table class="table"><?php//Datos Principales"?>
<tr>
  <td class="text-center" style="width: 20%;">
    <label for="data-2" class="control-label">No. Certificado <i style="color: #B22222">(Antes)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_cert']);?></p>
  </td>

  <td class="text-center" style="width: 20%;">
    <label for="data-3">Costo <i style="color: #B22222">(Antes)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_price']);?></p>
  </td>
</table>

<table class="table"><?php//Datos Principales"?>

  <?php if($results['pro_cert'] === $results_2['pro_cert']):?>
    <td class="text-center" style="width: 20%;">
    <label for="data-2" class="control-label">No. Certificado <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results_2['pro_cert']);?></p>
    </td>
  <?php endif;?>
  <?php if($results['pro_cert'] <> $results_2['pro_cert']):?>
    <td class="text-center" style="width: 20%;">
    <label for="data-2" class="control-label">No. Certificado <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><i style="color: #B22222"><?php echo remove_junk($results_2['pro_cert']);?></i></p>
    </td>
  <?php endif;?>

  <?php if($results['pro_price'] === $results_2['pro_price']):?>
    <td class="text-center" style="width: 20%;">
    <label for="data-3">Costo <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results_2['pro_price']);?></p>
    </td>
  <?php endif;?>
  <?php if($results['pro_price'] <> $results_2['pro_price']):?>
    <td class="text-center" style="width: 20%;">
    <label for="data-3">Costo <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><i style="color: #B22222"><?php echo remove_junk($results_2['pro_price']);?></i></p>
    </td>
  <?php endif;?>
  </tr>
</table>

<table class="table"><?php//Titulo de Familiar"?>
 <tr>
  <th class="text-center" style="width: 2%;">Datos Funeraria.</th>
 </tr>
</table>

<table class="table">
<tr>
  <td class="text-center" style="width: 10%;">
    <label for="data-16" class="control-label">Nombre de Funeraria <i style="color: #B22222">(Antes)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_mortuary']);?></p>
  </td>

  <?php if($results['pro_tip_mortuary'] === '1'):?>
    <td class="text-center" style="width: 5%;">
    <label for="data-16" class="control-label">Lugar <i style="color: #B22222">(Antes)</i>:</label>
      <p class="form-view">Panteón</p>
    </td>
  <?php endif;?>

  <?php if($results['pro_tip_mortuary'] === '2'):?>
    <td class="text-center" style="width: 5%;">
    <label for="data-16" class="control-label">Lugar <i style="color: #B22222">(Antes)</i>:</label>
      <p class="form-view">Crematorio</p>
    </td>
  <?php endif;?>

  <td class="text-center" style="width: 10%;">
    <label for="data-18" class="control-label">Nombre Lugar <i style="color: #B22222">(Antes)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_name_pantheon']);?></p>
  </td>

  <td class="text-center" style="width: 10%;">
    <label for="data-15" class="control-label">Municipio <i style="color: #B22222">(Antes)</i>:</label>
    <?php $parent = find_by_id('municipality',$results['pro_mun']); ?>
    <p class="form-view"><?php echo remove_junk($parent['name']);?></p>
  </td>
</tr>
</table>


<table class="table">
<tr>
  <?php if($results['pro_mortuary'] === $results_2['pro_mortuary']):?>
    <td class="text-center" style="width: 10%;">
    <label for="data-16" class="control-label">Nombre de Funeraria <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results_2['pro_mortuary']);?></p>
    </td>
  <?php endif;?>
  <?php if($results['pro_mortuary'] <> $results_2['pro_mortuary']):?>
    <td class="text-center" style="width: 10%;">
    <label for="data-16" class="control-label">Nombre de Funeraria <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><i style="color: #B22222"><?php echo remove_junk($results_2['pro_mortuary']);?></i></p>
    </td>
  <?php endif;?>

  <?php if($results['pro_tip_mortuary'] === $results_2['pro_tip_mortuary']):?>
  <?php if($results_2['pro_tip_mortuary'] === '1'):?>
    <td class="text-center" style="width: 5%;">
    <label for="data-16" class="control-label">Lugar <i style="color: #388622">(Después)</i>:</label>
      <p class="form-view">Panteón</p>
    </td>
  <?php endif;?>

  <?php if($results_2['pro_tip_mortuary'] === '2'):?>
    <td class="text-center" style="width: 5%;">
    <label for="data-16" class="control-label">Lugar <i style="color: #388622">(Después)</i>:</label>
      <p class="form-view">Crematorio</p>
    </td>
  <?php endif;?>
  <?php endif;?>

  <?php if($results['pro_tip_mortuary'] <> $results_2['pro_tip_mortuary']):?>
  <?php if($results_2['pro_tip_mortuary'] === '1'):?>
    <td class="text-center" style="width: 5%;">
    <label for="data-16" class="control-label">Lugar <i style="color: #388622">(Después)</i>:</label>
      <p class="form-view"><i style="color: #B22222">Panteón</i></p>
    </td>
  <?php endif;?>

  <?php if($results_2['pro_tip_mortuary'] === '2'):?>
    <td class="text-center" style="width: 5%;">
    <label for="data-16" class="control-label">Lugar <i style="color: #388622">(Después)</i>:</label>
      <p class="form-view"><i style="color: #B22222">Crematorio</i></p>
    </td>
  <?php endif;?>
  <?php endif;?>

  <?php if($results['pro_name_pantheon'] === $results_2['pro_name_pantheon']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-18" class="control-label">Nombre Lugar <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><?php echo remove_junk($results_2['pro_name_pantheon']);?></p>
  </td>
  <?php endif;?>

  <?php if($results['pro_name_pantheon'] <> $results_2['pro_name_pantheon']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-18" class="control-label">Nombre Lugar <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><i style="color: #B22222"><?php echo remove_junk($results_2['pro_name_pantheon']);?></i></p>
  </td>
  <?php endif;?>

  <?php if($results['pro_mun'] === $results_2['pro_mun']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-15" class="control-label">Municipio <i style="color: #388622">(Después)</i>:</label>
    <?php $parent = find_by_id('municipality',$results_2['pro_mun']); ?>
    <p class="form-view"><?php echo remove_junk($parent['name']);?></p>
  </td>
  <?php endif;?>
  <?php if($results['pro_mun'] <> $results_2['pro_mun']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-15" class="control-label">Municipio <i style="color: #388622">(Después)</i>:</label>
    <?php $parent = find_by_id('municipality',$results_2['pro_mun']); ?>
    <p class="form-view"><i style="color: #B22222"><?php echo remove_junk($parent['name']);?></i></p>
  </td>
  <?php endif;?>
</tr>
</table>


<table class="table"><?php//Titulo de Familiar"?>
 <tr>
  <th class="text-center" style="width: 2%;">Datos Certificado.</th>
 </tr>
</table>

<table class="table"><?PHP//Nombre Difunto"?>
 <tr>
  <td class="text-center" style="width: 10%;">
    <label for="data-7" class="control-label">Folio de Inhumación <i style="color: #B22222">(Antes)</i>:</label>
    <p class="form-view">
    <?php 
      if(is_null($results['pro_folio']))
      {echo "No ha sido Ingresado";}
      else
      {echo $results['pro_folio'];}
    ?>
    </p>
  </td>
 </tr>
</table>

<table class="table"><?PHP//Nombre Difunto"?>
 <tr>
  <?php if($results['pro_folio'] === $results_2['pro_folio']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-7" class="control-label">Folio de Inhumación <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view">
    <?php 
      if(is_null($results_2['pro_folio']))
      {echo "No ha sido Ingresado";}
      else
      {echo $results_2['pro_folio'];}
    ?>
    </p>
  </td>
  <?php endif;?>
  <?php if($results['pro_folio'] <> $results_2['pro_folio']):?>
  <td class="text-center" style="width: 10%;">
    <label for="data-7" class="control-label">Folio de Inhumación <i style="color: #388622">(Después)</i>:</label>
    <p class="form-view"><i style="color: #B22222">
    <?php 
      if(is_null($results_2['pro_folio']))
      {echo "No ha sido Ingresado";}
      else
      {echo $results_2['pro_folio'];}
    ?></i>
    </p>
  </td>
  <?php endif;?>
 </tr>
</table>

<Table class="table">
<tr>
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
    <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
  </td>


</tr>
</Table>


          </form>
         </div>
        </div>
      </div>

<?php include_once('layouts/footer.php'); ?>
