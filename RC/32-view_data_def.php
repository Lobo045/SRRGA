<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Vista Orden';
  require_once('includes/load.php');
  page_require_level(9);
  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);

  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $all_rela= find_allactive('32_pro_relationship');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $results = join_32_table_view('32_pro_ord_inu',$id_decry);
  if($results['pro_death']==='5' || $results['pro_death']==='6'){
  $results = join_32_table_view2('32_pro_ord_inu',$id_decry);

  }
  
  $id = remove_junk($results['id']);
?>

<?php include_once('layouts/header.php'); ?>

<div class="panel-body">
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>
  <div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-headingop clearfix">
  <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Agregar datos de Orden</span></strong>
</div>

<form class="clearfix">

<table class="table"><?php//Titulo de Suscrito"?>
 <tr>
  <th class="text-center" style="width: 2%;">Tramite.</th>
 </tr>
</table>

<table class="table"><?PHP//Fecha entrega"?>
 <tr>
  <td class="text-center" style="width: 10%;"></td>
  <td class="text-center" style="width: 10%;">
  <label for="data-25" class="control-label">Tipo:</label>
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
    <label for="data-25" class="control-label">Tipo Difunto:</label>
    <?php if (remove_junk($results['pro_death']) === '0')
    echo'<p class="form-view"><span class="label label-danger">(N/A)</span></p>';
    if (remove_junk($results['pro_death']) === '1')
    echo'<p class="form-view"><span class="label label-danger">Muerte Fetal</span></p>';
    if (remove_junk($results['pro_death']) === '2')
    echo'<p class="form-view"><span class="label label-info">Fallecimiento</span></p>';
    if (remove_junk($results['pro_death']) === '3')
    echo'<p class="form-view"><span class="label label-info">Miembro Corporal</span></p>';
    if (remove_junk($results['pro_death']) === '5')
    echo'<p class="form-view"><span class="label label-info">Fallecimiento Nacional</span></p>';?>
  </td>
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
      <label for="data-4" class="control-label">Ingreso:</label>
      <p class="form-view"><?php echo date_full($results['first_mov']);?></p>
    </td>
  <td class="text-center" style="width: 10%;">
      <label for="data-4" class="control-label">Turno:</label>
      <p class="form-view"><?php echo remove_junk($results['pro_section']); ?>-<?php echo remove_junk($results['pro_turn']);?></p>
    </td>
    <td class="text-center" style="width: 10%;">
      <label for="data-4" class="control-label">Fecha de entrega estimada:</label>
      <p class="form-view"><?php echo date_full($results['fetch_delivery']); ?></p>
    </td>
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
    <label for="data-4" class="control-label">Nombre:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_nom']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-5" class="control-label">Apellido Paterno:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_apepat']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-6" class="control-label">Apellido Materno:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_apemat']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
      <label for="data-15" class="control-label">Parentesco:</label>
      <?php $parent = find_by_id('32_pro_relationship',$results['pro_parent_fam']); ?>
      <p class="form-view"><?php echo remove_junk($parent['name']);?></p>
    </td>
 </tr>
</table>

<?php if($vista === 'No'): //PRUEBA?>
<?php if(remove_junk($results['us_add']) === $usfix): //persona que agrega?>
<table class="table">
  <tr>
    <td class="text-center" style="width: 10%;">
      <label for="data-13" class="control-label">Telefono: (Con Lada)</label>
      <p class="form-view"><?php echo remove_junk($results['pro_tel_fam']);?></p>
    </td>

    <td class="text-center" style="width: 10%;">
      <label for="data-14" class="control-label">Celular:</label>
      <p class="form-view"><?php echo remove_junk($results['pro_cel_fam']);?></p>
    </td>

    <td class="text-center" style="width: 10%;">
      <label for="data-20" class="control-label">Correo:</label>
      <p class="form-view"><?php echo remove_junk($results['pro_mail_fam']);?></p>
    </td>
  </tr>
</table>
<?php endif;?>
<?php endif;?>

<table class="table"><?php//Titulo de Difunto"?>
 <tr>
  <th class="text-center" style="width: 2%;">Datos de Difunto.</th>
 </tr>
</table>

<table class="table"><?PHP//Nombre Difunto"?>
 <tr>
  <td class="text-center" style="width: 10%;">
    <label for="data-7" class="control-label">Nombre:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_nom_dif']);?></p>
  </td>
    <td class="text-center" style="width: 10%;">
    <label for="data-8" class="control-label">Apellido Paterno:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_apepat_dif']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-9" class="control-label">Apellido Materno:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_apemat_dif']);?></p>
  </td>
 </tr>
</table>

<table class="table"><?php//Datos Principales"?>

  <td class="text-center" style="width: 20%;">
    <label for="data-2" class="control-label">No. Certificado:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_cert']);?></p>
  </td>

  <td class="text-center" style="width: 20%;">
    <label for="data-3">Costo (Sin agregar coma o punto):</label>
    <p class="form-view"><?php echo remove_junk($results['pro_price']);?></p>
  </td>
</table>

<table class="table"><?php//Titulo de Familiar"?>
 <tr>
  <th class="text-center" style="width: 2%;">Datos Funeraria.</th>
 </tr>
</table>

<table class="table">
<tr>
  <td class="text-center" style="width: 10%;">
    <label for="data-16" class="control-label">Nombre de Funeraria:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_mortuary']);?></p>
  </td>

  <?php if($results['pro_tip_mortuary'] === '1'):?>
    <td class="text-center" style="width: 5%;">
    <label for="data-16" class="control-label">Lugar:</label>
      <p class="form-view">Panteón</p>
    </td>
  <?php endif;?>

  <?php if($results['pro_tip_mortuary'] === '2'):?>
    <td class="text-center" style="width: 5%;">
    <label for="data-16" class="control-label">Lugar:</label>
      <p class="form-view">Crematorio</p>
    </td>
  <?php endif;?>

  <td class="text-center" style="width: 10%;">
    <label for="data-18" class="control-label">Nombre Lugar:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_name_pantheon']);?></p>
  </td>

  <?php if($results['pro_death'] === '5'): ?>
  <td class="text-center" style="width: 10%;">
    <label for="data-15" class="control-label">Estado:</label>
    <?php $parent = find_by_id('state',$results['pro_state']); ?>
    <p class="form-view"><?php echo remove_junk($parent['state_name']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-15" class="control-label">Municipio:</label>
    <?php $parent = find_by_id('state_municipality',$results['pro_mun']); ?>
    <p class="form-view"><?php echo remove_junk($parent['municipio']);?></p>
  </td>
</tr>
</table>
  <?php elseif($results['pro_death'] === '6'): ?>
  <td class="text-center" style="width: 10%;">
    <label for="data-15" class="control-label">Pais:</label>
    <?php $parent = find_by_id('country',$results['pro_mun']); ?>
    <p class="form-view"><?php echo remove_junk($parent['country_name']);?></p>
  </td>
  <td class="text-center" style="width: 10%;">
    <label for="data-15" class="control-label">Lugar:</label>
    <?php $parent = find_by_id('32_help_estado',$results['pro_state']); ?>
    <p class="form-view"><?php echo remove_junk($parent['estado']);?></p>
  </td>
</tr>
</table>
  <?php else: ?>
  <td class="text-center" style="width: 10%;">
    <label for="data-15" class="control-label">Parentesco:</label>
    <?php $parent = find_by_id('municipality',$results['pro_mun']); ?>
    <p class="form-view"><?php echo remove_junk($parent['name']);?></p>
  </td>
</tr>
</table>
  <?php endif ?>

  


<table class="table"><?php//Titulo de Familiar"?>
 <tr>
  <th class="text-center" style="width: 2%;">Datos Certificado.</th>
 </tr>
</table>

<table class="table"><?PHP//Nombre Difunto"?>
 <tr>
  <td class="text-center" style="width: 10%;">
    <label for="data-7" class="control-label">Folio de Inhumación:</label>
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
