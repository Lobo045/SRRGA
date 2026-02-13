<?php
  $page_title = 'Inhabilitar';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Λ-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
?>

<?php 
  if($doc_delete['doc_sol'] == 1 || $doc_delete['doc_sol'] == 6 ){echo'';}
  elseif ($doc_delete['doc_sol'] <> 1 || $doc_delete['doc_sol'] <> 6 )
  {$session->msg('d','No se puede Inhabilitar.'); redirect('Λ-control_data_requests',false);}
?>

<?php
  if(isset($_POST['submit'])){
    if(empty($errors)){
      if(file_exists($dir_i)){unlink($dir_i); $file_name_i = 'empty';}
      if(file_exists($dir_a)){unlink($dir_a); $file_name_a = 'empty';}
      $req_fields     = array('check');
      $check          = remove_junk($db->escape($_POST['check']));
      $date           = make_date();
      $query          = "UPDATE l_cont_doc SET";
      $query         .=" file_name_i='{$file_name_i}',file_name_a='{$file_name_a}',us_disable='{$usermod}',fech_disable='{$date}',check_disable='{$check}',active='0'";
      $query         .=" WHERE id ='{$id}' AND active='1' AND doc_sol IN ('1','6')";
      $result         = $db->query($query);
      if($result && $db->affected_rows() === 1){
          $session->msg('s','Archivo Inhabilitado.');
          redirect('Λ-control_data_requests', false);
          } else {
            $session->msg('d','Error en Inhabilitar.');
            redirect('Λ-control_data_requests', false);
          }
      } else{
        $session->msg("d", $errors);
        redirect('Λ-control_data_requests',false);
    }
  }
?>

<script>
	function habilitar1(value)
	{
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

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><strong><span class="glyphicon-panel glyphicon-paperclip"></span> <span>Editar Documento</span></strong>
  </div>
  <form action="Λ-delete_doc?data=<?php echo $data_id;?>" method="POST" enctype="multipart/form-data">   
    <table class="table"><?php//"?>
      <tr>
        <th class="text-center" style="width: 2%;">Datos Ingresados.</th>
      </tr>
    </table>
    <table class="table"><?PHP//"?>
      <tr>
        <td class="text-center" style="width: 50%;">
          <label for="data-5" class="control-label">Asunto:</label>
          <p class="form-view"><?php echo remove_junk($doc_delete['name_mod']);?></p>
        </td>
          <td class="text-center" style="width: 50%;">
          </td>
      </tr>
    </table>
    <table class="table"><?PHP//"?>
      <tr>
        <td class="text-center" style="width: 50%;">
          <label for="data-5" class="control-label">Descripcion:</label>
          <p class="form-view"><?php echo remove_junk($doc_delete['file_des']);?></p>
        </td>
      </tr>
    </table>
    <table class="table"><?PHP//"?>
      <tr>
        <td class="text-center" style="width: 50%;">
          <label for="data-5" class="control-label">No Oficio:</label>
          <p class="form-view"><?php echo remove_junk($doc_delete['no_ofi']);?></p>
        </td>
      </tr>
    </table>
    <table class="table"><?PHP//"?>
      <tr>
        <td class="text-center" style="width: 20%;">
        </td>
        <td class="text-center" style="width: 40%;">
          <label for="data-5" class="control-label">Nombre del Particular:</label>
          <p class="form-view"><?php echo remove_junk($doc_delete['data_per']);?> <?php echo remove_junk($doc_delete['data_name']);?> <?php echo remove_junk($doc_delete['data_appat']);?> <?php echo remove_junk($doc_delete['data_apmat']);?></p>
        </td>
        <td class="text-center" style="width: 20%;">
        </td>
      </tr>
    </table>
    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-alert"></span>inhabilitar</button>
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
        <h4>Desea inhabilitar esta entrada?</h4>
        <p>Tome en cuenta que la solicitud y datos no van a eliminarse, en cambio se eliminaran los archivo PDF almacenados.</p>
        <table class="table table-striped">
          <tr>
            <td class="text-center" style="width: 5%;">
              <label for="check" class="control-label">Si, inhabilitar la entrada:</u></label>
              <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="check" value='1'>
            </td>
          </tr>
        </table>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Cancelar</button>
        <button type="submit" name="submit" id="ipadm" disabled class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-arrow-right"></span>Continuar</button>
      </div>

    </div></div></div></div>
    <?php //Fin Modal ?>
  </form>
</div></div></div>
<?php include_once('layouts/footer.php');?>