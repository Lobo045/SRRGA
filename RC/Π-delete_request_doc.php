<?php
  $page_title = 'Eliminar';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Π-a-data.php');
  page_require_level(9);

  if ($del_req['us_add'] <> $usdata)
{$session->msg('d','No es el usuario que subio el archivo.'); 
redirect('Π-control_data_requests',false);}

elseif($del_req['check_asign'] === '1'){
  $session->msg("d","La petición ya ha sido aceptado/a por la persona asignado/a.");
  redirect('Π-control_data_requests');
}
elseif($del_req['check_asign'] === '2'){
  $session->msg("d","La petición ya ha sido rechazado/a por la persona asignado/a.");
  redirect('Π-control_data_requests');
}
?>

<?php 
  if($del_req['check_disable'] === '0'){echo'';} //Informatica y Oficialia de Partes
  else
  {
    $session->msg('d','El archivo ya ha sido eliminado.'); redirect('Π-control_data_requests',false);
  }
  //if($uaenc === '1' || $uaenc === '2'){echo'';} //Admin y Encargado
  //else
  //{
  //  $session->msg('d','No tiene permiso para esta ventana - 2.'); redirect('home',false);
  //}
?>

<?php
if(!$del_req){
  $session->msg("d","No se encuentra los datos");
  redirect('Π-control_data_requests');
  }
  else {
    if(isset($_POST['submit'])){
      if(empty($errors)){
            $record  = remove_junk($del_req['record']);
            if(file_exists($dir_i)){unlink($dir_i); $fn_i = encri_d_form('empty');}
            if(delete_request_docs_Π($id_decry,$usdata,$area,$date,$fn_i)){
              if(delete_perm_docs_Π($record,$date)){
                if(delete_view_docs_Π($id_decry,$date)){
                  $log = log_Π($id_decry,'4',encri_d_form('Se inhabilita el archivo.'),$usdata,$area,$date,$date,'1',$record);
                  $session->msg('w',"Se inhabilita el archivo, permisos y vistas.");
                  redirect("Π-control_data_requests?data=$data_id", false);
                }
                else {$session->msg('d',' Lo siento, registro falló.'); redirect('Π-control_data_requests', false);}
              }
                else {$session->msg('d',' Lo siento, registro falló.'); redirect('Π-control_data_requests', false);}
              }
            else {$session->msg('d',' Lo siento, registro falló.'); redirect('Π-control_data_requests', false);}
      }
    }
  }
?>


<div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-link"></span><span>Vista Documento Actual</span></strong>
        <div class="pull-right">
          <a class="btn btn-danger" href="Π-control_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a> 
        </div>
    </div>

    <table class="table">
      <td class="text-center" style="width: 10%;">
      <label>No. Oficio:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($del_req['file_title']));?></p>
      </td>
      <td class="text-center" style="width: 20%;"></td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
      <label>Detalle:</label>
      <p class="form-view"><?php echo remove_junk(decri_d_form($del_req['file_detail']));?></p>
      </td>
    </table>

    <?php if(!$del_req['file_name_i']): {?>
      <div class="panel-body">
        <table class="table">
          <td class="text-center" style="width: 30%;">
            <p class="form-view">Sin archivo Anexo</p>
          </td>
        </table>
      </div>
    <?php } else: {?>
      <div class="panel-body">
      <div class="pdf-view-div"><embed class="pdf-view" src= "<?php echo decri_d_form(remove_junk($del_req['file_dir_i']));?>/<?php echo decri_d_form(remove_junk($del_req['file_name_i']));?>"></div>
    </div>
      <?php } endif; ?>


      <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-alert"></span>inhabilitar</button>
      </td>
    </table>
  </div></div></div>


<form action="Π-delete_request_doc?data=<?php echo spec_cha_e($del_req['id']);?>" method="POST" enctype="multipart/form-data">   
  <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
  <div class="modal-header">
  <h3 class="modal-title" id="ModalbuttonLabel"><strong><span class="glyphicon glyphicon-alert"></span> <span>Atencion!</span></strong></h3>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  </div>
  <div class="modal-body">
  <h4>Se eliminara el archivo</h4>
  <p>El archivo será eliminado de manera permanente, es correcto el movimiento?</p>
  <table class="table table-striped">
  <tr>
  </tr>
  </table>
  </div>
  <div class="modal-footer">
  <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-remove-sign"></span>Cancelar</button>
  <button type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-floppy-remove"></span>Si, Eliminar</button>
  </div>
  </div></div></div></div>
</form>

<?php include_once('layouts/footer.php');?>
