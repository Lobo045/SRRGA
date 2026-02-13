<?php
  $page_title = 'Inhabilitar';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('0-a-data.php');
  page_require_level(9);
?>

<?php // Update
if(isset($_POST['0-remove_block?data='.$data_id.''])){
  if(empty($errors)){

    $doc_01 = remove_junk(decri_d_block($docs_view['doc_01']));
    $doc_02 = remove_junk(decri_d_block($docs_view['doc_02']));

    $doc_01 = '../'.$doc_01;
    $doc_02 = '../'.$doc_02;

    if(file_exists($doc_01)){unlink($doc_01);}
    if(file_exists($doc_02)){unlink($doc_02);}
    $date           = make_date();
    $query          = "UPDATE 0_block_log SET";
    $query         .=" last_mov='{$date}',block='2'";
    $query         .=" WHERE id ='{$id_decry}' AND active='1' AND block='1'";
    $result         = $db->query($query);
    if($result && $db->affected_rows() === 1){
        $session->msg('s',"Reactivado.");
        redirect('0-control_block', false);
        } else {
          $session->msg('d','Error en Activar.');
          redirect('0-control_block', false);
        }
    } else{
      $session->msg("d", $errors);
      redirect('0-control_block',false);
  }
}
?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><strong><span class="glyphicon-panel glyphicon-paperclip"></span> <span>Editar Documento</span></strong>
  </div>

  <form action="0-remove_block?data=<?php echo $data_id; ?>" method="POST" enctype="multipart/form-data">   
    <table class="table">
      <td class="text-center" style="width: 10%;">
        <label class="control-label text-center">IP:</label>
        <p class="form-view"><?php echo remove_junk(decri_d_block($docs_view['ip']));?></p>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label text-center">Bloqueo el Día:</label>
        <p class="form-view"><?php echo read_date($docs_view['first_mov']);?></p>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-alert"></span>Quitar Bloqueo</button>
      </td>
    </table>

    <?PHP//div Modal Entrega?>
    <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title" id="ModalbuttonLabel">
        <strong><span class="glyphicon glyphicon-alert"></span>  <span>Atencion!</span></strong>
        </h3>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <h4>Desea quitar el bloqueo?</h4>
        <p>se habilitara la ip para que puedan acceder de esa terminal.</p>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Cancelar</button>
        <button type="submit" name="0-remove_block?data=<?php echo $data_id;?>" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-arrow-right"></span>Continuar</button>
      </div>

    </div></div></div></div>
    <?php //Fin Modal ?>
  </form>
</div></div></div>

<?php include_once('layouts/footer.php'); ?>
