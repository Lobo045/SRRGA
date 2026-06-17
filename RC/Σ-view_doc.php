<?php
  $page_title = 'Vista';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Σ-a-data.php');
  page_require_level(9);
  if(!$docs_view){
    $session->msg("d","No se encuentra la información solicitada.");
    redirect('Σ-control_data_requests',false);
  }
?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<?php if($docs_view['check_inhab'] === '0'):?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-format-neutral clearfix">
        <strong><span class="glyphicon-panel glyphicon-link"></span><span>Visor</span></strong>
        <div class="pull-right">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
      </div>
      <div class="panel-body">

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Ingresado el Día:</label>
          <p class="form-view"><?php echo read_date($docs_view['first_mov']);?></p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Nombre Solicitante:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form($docs_view['nom_reg']).' '.decri_d_form($docs_view['apepat_reg']).' '.decri_d_form($docs_view['apemat_reg']));?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Nombre en el Documento:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form($docs_view['nom_act']).' '.decri_d_form($docs_view['apepat_act']).' '.decri_d_form($docs_view['apemat_act']));?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Peso de Documento:</label>
          <p class="form-view"><?php echo bytes(remove_junk($docs_view['file_size_i']));?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Telefono:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form($docs_view['tel_cont']));?></p>
        </td>
      </table>

      <?php if($doc_edit['file_size_i'] <> '0'):{?>

      <?php if(file_exists($dir_i)):{?>
        <div class="pdf-view-div">
          <embed src= "<?php echo decri_d_form(remove_junk($docs_view['file_dir_i']));?>/<?php echo decri_d_form(remove_junk($docs_view['file_name_i']));?>">
        </div>
      <?php } ?>

      <?php else:{?>
        <table class="table">
          <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Vista de Documento:</label>
            <p class="form-view">El documento no ha sido agregado.</p>
          </td>
        </table>
      <?php } ?>

      <?php endif;?>


      <?php } ?>

      <?php else:{?>
        <table class="table">
          <tr><th class="text-center" style="width: 30%;">Documento anexo (peso de archivo: <?php echo bytes(remove_junk($docs_view['file_size_i']));?>)</th></tr>
        </table>
        <table class="table">
          <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Vista de Documento:</label>
            <p class="form-view">El documento no ha sido agregado.</p>
          </td>
        </table>
      <?php } ?>
      <?php endif; ?>

    </div>
  </div></div></div>

<?php endif;?>





<?php if($depto === '1'): //Solo Vista Seleccion 1 Edicion Datos?>



  <?php if($docs_view['check_inhab'] === '1'):?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-format-neutral clearfix">
        <strong><span class="glyphicon-panel glyphicon-link"></span><span>Detalles</span></strong>
        <div class="pull-right">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
      </div>
      <div class="panel-body">

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Ingresado el Día:</label>
          <p class="form-view"><?php echo read_date($docs_view['first_mov']);?></p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Nombre Solicitante:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form($docs_view['nom_reg']).' '.decri_d_form($docs_view['apepat_reg']).' '.decri_d_form($docs_view['apemat_reg']));?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Nombre en el Documento:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form($docs_view['nom_act']).' '.decri_d_form($docs_view['apepat_act']).' '.decri_d_form($docs_view['apemat_act']));?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Peso de Documento:</label>
          <p class="form-view"><?php echo bytes(remove_junk($docs_view['file_size_i']));?></p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Detalle de Inhabilitado:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form($docs_view['detail_inhab']));?></p>
        </td>
      </table>  

    </div>
  </div></div></div>
<?php endif;?>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-link"></span><span>Historial Últimos 15 movimientos (Informática)</span></strong>
      <div class="pull-right">
      </div>
    </div>
    <div class="panel-body">

    <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center" style="width: 1%;">Acto:</th>
            <th class="text-center" style="width: 1%;">Tipo:</th>
            <th class="text-center" style="width: 1%;">T. log:</th>
            <th class="text-center" style="width: 20%;">Descripción:</th>
            <th class="text-center" style="width: 15%;">Usuario:</th>
            <th class="text-center" style="width: 1%;">Depto:</th>
            <th class="text-center" style="width: 15%;">Fecha:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($flog as $ldata):?>
          <tr>
            <td class="text-center"><?php echo count_id_1();?></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$ldata['tip_acto']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center">
              <?php 
                if      ($ldata['tip_process'] === '1'){echo '<span class="label label-info">Aclaración</span>';}
                elseif  ($ldata['tip_process'] === '2'){echo '<span class="label label-info">Rectificación Particulares</span>';}
                elseif  ($ldata['tip_process'] === '3'){echo '<span class="label label-info">Rectificación Registro Civil</span>';}
                elseif  ($ldata['tip_process'] === '4'){echo '<span class="label label-info">Corrección</span>';}
              ?>
            </td>
            <td class="text-center">
              <?php 
                if      ($ldata['tip_log'] === '1'){echo '<span class="label label-info">Agrega</span>';}
                elseif  ($ldata['tip_log'] === '2'){echo '<span class="label label-warning">Modifica</span>';}
                elseif  ($ldata['tip_log'] === '3'){echo '<span class="label label-danger">Elimina</span>';}
                elseif  ($ldata['tip_log'] === '4'){echo '<span class="label label-info">Asigna</span>';}
                elseif  ($ldata['tip_log'] === '5'){echo '<span class="label label-info">Resuelve</span>';}
              ?>
            </td>
            <td class="text-center"><?php echo remove_junk(decri_d_form($ldata['detail_log']));?></td>  
            <td class="text-center"><?php $usadd = find_user_Σ($ldata['us_add']); foreach ($usadd as $usera): echo remove_junk($usera['usadd']); endforeach;?></td>
            <td class="text-center"><?php $depto = find_depto_Σ($ldata['us_are']); foreach ($depto as $dep): echo remove_junk($dep['area_name']); endforeach;?></td>

            <td class="text-center"><?php echo read_date($ldata['first_mov']);?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>


  </div>
</div></div></div>
 <?php endif;?>





<?php include_once('layouts/footer.php'); ?>
