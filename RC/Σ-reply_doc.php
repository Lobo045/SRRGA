<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Σ-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);

  //$recent_doc = find_recent_product_added('4');
  //$recent_doc = join_docs_table_recent_Δ();
  //$usermod        = $_SESSION["user_id"];
  //$usattend       = $_SESSION["user_id"];
  //$user           = current_user();
  //$area           = remove_junk(ucfirst($user['user_dept']));
  //$id             = (int)$_GET['data'];
  //$results_insert = data_Δ_incert((int)$_GET['data']);
  //$reply_select   = (int)$_GET['reply'];
  //$results        = join_Δ_table_o_view((int)$_GET['data'],'1');
  //$reply_1        = join_Δ_table_reply_1((int)$_GET['data'],'1');
  //$reply_2        = join_Δ_table_reply_2((int)$_GET['data']);
  //$reply_log      = join_Δ_table_log_View((int)$_GET['data']);
  //$all_concept    = find_allactive('d_type_concept');
  //$date_mouth     = date_mouth('2023-'.$results['mounth_doc'].'-01 12:00:00');
?>

<?php 
  if(!$results || $results['check_inhab'] == '1'){
    $session->msg("d","No se encuentra la información solicitada.");
    redirect('Σ-control_data_requests',false);
  }
?>

<?php
if(isset($_POST['submit'])){
  $req_fields = array('check');
  if(empty($errors)){
    if($results['doc_sol'] == 1 || $results['doc_sol'] == 6 ){
      $tpro_m = $doc_edit['tip_process'];
      $m_tact = $doc_edit['tip_acto'];
      $update_Σ = update_process_Σ($id_decry,$usid,$usid,$depto,'2');
      if($update_Σ && $db->affected_rows() === 1){
        $log = log_Σ($id_decry,'4',encri_d_form('Se libera la petición para su atención.'),$m_tact,$usid,$depto,$date,'1',$tpro_m,$record);
        $session->msg('s',"Solicitud en proceso.");
        redirect('Σ-control_data_requests', false);
      }else{
        $session->msg('d','Error, favor de revisar los datos.');
        redirect('Σ-control_data_requests', false);
      }
    }

    else if($results['doc_sol'] == 2){  
        $tpro_m = $doc_edit['tip_process'];
      $m_tact = $doc_edit['tip_acto'];
      $update_Σ = update_process_Σ($id_decry,$usid,$usid,$depto,'4');
      if($update_Σ && $db->affected_rows() === 1){
        $log = log_Σ($id_decry,'5',encri_d_form('Se soluciona o finaliza la petición.'),$m_tact,$usid,$depto,$date,'1',$tpro_m,$record);
        $session->msg('s',"Solicitud concluida.");
        redirect('Σ-control_data_requests', false);
      }else{
        $session->msg('d','Error, favor de revisar los datos.');
        redirect('Σ-control_data_requests', false);
      }
    }
  }
}
?>

<script>
  function habilitar1(value){
		if(value==true)
		{
			// habilitamos
			document.getElementById("ipadm").disabled=false;
		}else if(value==false){
			// deshabilitamos
			document.getElementById("ipadm").disabled=true;
		}
	}
</script>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<?php if($results['doc_sol'] == 1 || $results['doc_sol'] == 6 ): ?><?php if($results['tip_process'] === '1'): ?><?php endif;?>
  <form action="Σ-reply_doc?data=<?php echo $data_id;?>" method="POST" enctype="multipart/form-data">
    <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-format-neutral">
      <strong><span class="glyphicon-panel glyphicon-info-sign"></span> <span>Datos de Solicitud</span></strong>
        <div class="pull-right">
          <td class="text-center" style="width: 1%;"><a href="Σ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
        </div>
      </div>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de la Solicitud:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;">
        </td>
        <td class="text-center" style="width: 20%;"><label>Tipo:</label><p class="form-view">
          <?php if ($results['tip_process'] === '1')
            echo '<span class="label label-info">Procedimientos de Aclaración</span>';
            elseif ($results['tip_process'] === '2')
            echo '<span class="label label-info">Procedimiento de rectificación particular</span>';
            elseif ($results['tip_process'] === '3')
            echo '<span class="label label-info">Procedimiento de rectificación registro civil</span>';
            elseif ($results['tip_process'] === '4')
            echo '<span class="label label-info">Procedimiento de corrección</span>';?>
        </p></td>
        <td class="text-center" style="width: 20%;">
          <label class="control-label text-center">tipo de Acto:</label>
          <p class="form-view"><?php $type_act = find_table_n_foreach('tip_act',$docs_view['tip_acto']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></p>
        </td>
        <td class="text-center" style="width: 20%;">
      </table> 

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
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">No. Expediente Interno:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form($docs_view['file_num_int']));?></p>
        </td>
        <?php if($results['tip_process'] === '2' || $results['tip_process'] === '3'):?>
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">No. Espediente Judicial:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form($docs_view['file_num_jud']));?></p>
        </td>
        <?php endif;?>
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Telefono de Contacto:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form(($docs_view['tel_cont'])));?></p>
        </td>
      </table>



      <table class="table">
        <?php if($results['tip_process'] === '1' || $results['tip_process'] === '2' || $results['tip_process'] === '3'):?>
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Folio de Boleta de Pago:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form(($docs_view['ticket_pay'])));?></p>
        </td>
        <?php endif;?>
        <?php if($results['tip_process'] === '2'):?>
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Folio de Verificacion:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form(($docs_view['ticket_check'])));?></p>
        </td>
        <?php endif;?>
        <?php if($results['tip_process'] === '4'):?>
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Cadena:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form(($docs_view['cad_act'])));?></p>
        </td>
        <?php endif;?>
      </table>



      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Detalle incorrecto:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form($docs_view['detail_incorrect']));?></p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Detalle Correcto:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form($docs_view['detail_correct']));?></p>
        </td>
      </table>



      <?php if($doc_edit['file_size_i'] <> '0'):{?>
        <table class="table">
          <tr><th class="text-center" style="width: 30%;">Documento anexo (peso de archivo: <?php echo bytes(remove_junk($docs_view['file_size_i']));?>)</th></tr>
        </table>
          <?php $file_dir_i = decri_d_form(remove_junk($results['file_dir_i'])); $file_name_i = decri_d_form(remove_junk($results['file_name_i'])); $dir_i = $file_dir_i.'/'.$file_name_i;?>
          <?php if(file_exists($dir_i)):{?>
        <table class="table">
            <div class="pdf-view-div">
            <embed src= "<?php echo decri_d_form(remove_junk($docs_view['file_dir_i']));?>/<?php echo decri_d_form(remove_junk($docs_view['file_name_i']));?>">
            </div>
        </table>
        <?php } ?>

          <?php else:{?>
            
          <table class="table">
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Vista de Documento:</label>
              <p class="form-view">Documento Dañado o no es Visible</p>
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
            <p class="form-view">El archivo no ha sido agregado</p>
          </td>
      </table>
      <?php } ?>

      <?php endif;?>

      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
        <td class="text-center" style="width: 1%;"><a href="Σ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Poner en Proceso</button>
        </td>
      </table>
    </div></div></div></div>

    <?PHP//div Modal Entrega?>
          <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
            <div class="modal-header">
              <h3 class="modal-title" id="ModalbuttonLabel">
              <strong><span class="glyphicon glyphicon-alert"></span> <span>Atencion!</span></strong>
              </h3>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <h4>Es correcta esta informacion?</h4>
              <p>La petición se enviara en proceso para estar pendiente.</p>
              <table class="table table-striped">
                <tr>
                  <td class="text-center" style="width: 5%;">
                    <label for="check" class="control-label">Si es correcta:</u></label>
                    <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="check" value='1'>
                  </td>
                </tr>
              </table>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-remove-sign"></span>Cancelar</button>
              <button type="submit" name="submit" id="ipadm" disabled class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Continuar</button>
            </div>

          </div></div></div></div>
    <?php //Fin Modal ?>
  </form>

  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-link"></span><span>Historial Últimos 15 movimientos</span></strong>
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
<?php endif; ?>

<?php if($results['doc_sol'] == 2): ?>

  <form action="Σ-reply_doc?data=<?php echo $data_id;?>" method="POST" enctype="multipart/form-data">
    <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-format-neutral">
      <strong><span class="glyphicon-panel glyphicon-info-sign"></span> <span>Datos de Solicitud</span></strong>
        <div class="pull-right">
          <td class="text-center" style="width: 1%;"><a href="Σ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
        </div>
      </div>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de la Solicitud:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;">
        </td>
        <td class="text-center" style="width: 20%;"><label>Tipo:</label><p class="form-view">
          <?php if ($results['tip_process'] === '1')
            echo '<span class="label label-info">Procedimientos de Aclaración</span>';
            elseif ($results['tip_process'] === '2')
            echo '<span class="label label-info">Procedimiento de rectificación particular</span>';
            elseif ($results['tip_process'] === '3')
            echo '<span class="label label-info">Procedimiento de rectificación registro civil</span>';
            elseif ($results['tip_process'] === '4')
            echo '<span class="label label-info">Procedimiento de corrección</span>';?>
        </p></td>
        <td class="text-center" style="width: 20%;">
          <label class="control-label text-center">tipo de Acto:</label>
          <p class="form-view"><?php $type_act = find_table_n_foreach('tip_act',$docs_view['tip_acto']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></p>
        </td>
        <td class="text-center" style="width: 20%;">
      </table> 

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
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">No. Expediente Interno:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form($docs_view['file_num_int']));?></p>
        </td>
        <?php if($results['tip_process'] === '2' || $results['tip_process'] === '3'):?>
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">No. Espediente Judicial:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form($docs_view['file_num_jud']));?></p>
        </td>
        <?php endif;?>
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Telefono de Contacto:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form(($docs_view['tel_cont'])));?></p>
        </td>
      </table>



      <table class="table">
        <?php if($results['tip_process'] === '1' || $results['tip_process'] === '2' || $results['tip_process'] === '3'):?>
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Folio de Boleta de Pago:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form(($docs_view['ticket_pay'])));?></p>
        </td>
        <?php endif;?>
        <?php if($results['tip_process'] === '2'):?>
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Folio de Verificacion:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form(($docs_view['ticket_check'])));?></p>
        </td>
        <?php endif;?>
        <?php if($results['tip_process'] === '4'):?>
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Cadena:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form(($docs_view['cad_act'])));?></p>
        </td>
        <?php endif;?>
      </table>



      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Detalle incorrecto:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form($docs_view['detail_incorrect']));?></p>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label class="control-label text-center">Detalle Correcto:</label>
          <p class="form-view"><?php echo remove_junk(decri_d_form($docs_view['detail_correct']));?></p>
        </td>
      </table>




      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Documento anexo (peso de archivo: <?php echo bytes(remove_junk($docs_view['file_size_i']));?>)</th></tr>
      </table>
        <?php $file_dir_i = decri_d_form(remove_junk($results['file_dir_i'])); $file_name_i = decri_d_form(remove_junk($results['file_name_i'])); $dir_i = $file_dir_i.'/'.$file_name_i;?>
        <?php if(file_exists($dir_i)):{?>
      <table class="table">
          <div class="pdf-view-div">
          <embed src= "<?php echo decri_d_form(remove_junk($docs_view['file_dir_i']));?>/<?php echo decri_d_form(remove_junk($docs_view['file_name_i']));?>">
          </div>
      </table>
      <?php } ?>

        <?php else:{?>
        <table class="table">
          <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Vista de Documento:</label>
            <p class="form-view">Documento Dañado o no es Visible</p>
          </td>
      </table>
      <?php } ?>

      <?php endif;?>

      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
        <td class="text-center" style="width: 1%;"><a href="Σ-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a solicitudes</a></td>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="button" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-ok"></span>Finalizar</button>
        </td>
      </table>
    </div></div></div></div>

    <?PHP//div Modal Entrega?>
          <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
            <div class="modal-header">
              <h3 class="modal-title" id="ModalbuttonLabel">
              <strong><span class="glyphicon glyphicon-alert"></span> <span>Atencion!</span></strong>
              </h3>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <h4>Es correcta esta informacion?</h4>
              <p>la petición será concluida y no se podrá modificar.</p>
              <table class="table table-striped">
                <tr>
                  <td class="text-center" style="width: 5%;">
                    <label for="check" class="control-label">Si es correcta:</u></label>
                    <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="check" value='1'>
                  </td>
                </tr>
              </table>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-remove-sign"></span>Cancelar</button>
              <button type="submit" name="submit" id="ipadm" disabled class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok"></span>Finalizar</button>
            </div>

          </div></div></div></div>
    <?php //Fin Modal ?>
  </form>

  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-link"></span><span>Historial Últimos 15 movimientos</span></strong>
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
<?php endif; ?>


<?php include_once('layouts/footer.php'); ?>
