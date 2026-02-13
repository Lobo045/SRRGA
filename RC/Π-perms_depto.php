<?php
  $page_title = 'Asignar';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Π-a-data.php');
  page_require_level(9);
?>

<?php 
  if(!$doc_edit || $doc_edit['check_inhab'] == '1'){
    $session->msg("d","No se encuentra la información solicitada.");
    redirect('Π-control_data_requests',false);
  }
  elseif ($doc_edit['us_add'] <> $usdata){
    $session->msg('d','No es el usuario que subio el archivo.'); 
    redirect('Π-control_data_requests',false);}
  elseif($doc_edit['check_asign'] === '1'){
    $session->msg("d","La petición ya ha sido aceptado/a por la persona asignado/a.");
    redirect('Π-control_data_requests',false);
  }
  elseif($doc_edit['check_asign'] === '2'){
    $session->msg("d","La petición ya ha sido rechazado/a por la persona asignado/a.");
    redirect('Π-control_data_requests',false);
  }

  elseif($usenc <> '1'){
    $session->msg("d","No cuenta con el permiso para ver esta ventana.");
    redirect('Π-control_data_requests',false);
  }

if ($doc_edit['us_add'] <> $usdata)
{$session->msg('d','No es el usuario que subio el archivo.'); 
redirect('Π-control_data_requests',false);}

?>

<?php
  if(isset($_POST['submit'])){
    $req_fields = array('data_01');
    validate_fields($req_fields);
    if(empty($errors))
    {$data_01 = remove_junk($db->escape($_POST['data_01']));
      redirect('Π-perms_doc_dept?data='.$data_id.'&depto='.spec_cha_e($data_01),false);
    }
  }
?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<?php // Botones ?>
  <div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong>
        <span class="glyphicon-panel glyphicon-th-list"></span>
        <span>Seleccionar Departamento:</span>
        </strong>
      </div>
      <div class="panel-body">
        <form action="Π-perms_depto?data=<?php echo $data_id;?>" method="POST" enctype="multipart/form-data">   
          <table class="table">
            <td class="text-center" style="width: 10%;"></td>
            <td class="text-center" style="width: 20%;"><label for="Asign">Seleccionar:</label>
              <select class="form-control" name="data_01" title="Areas." data-toggle="tooltip" required>
              <option value="">Seleccionar:</option>
              <?php  foreach ($all_depto as $dep): $con_us = consult_user_Π($dep['id']); $pla_cons  = consult_place($con_us['pla_us']);?>
              <option value="<?php echo (int)$dep['id']; ?>">
              <?php echo remove_junk($dep['area_name']); ?></option>
              <?php endforeach; ?>
              </select>
            </td>
            <td class="text-center" style="width: 10%;">
            </td>
          </table>

          <table class="table">
            <td class="text-center" style="width: 40%;"></td>
            <td class="text-center" style="width: 5%;"><a class="btn btn-danger" href="Π-perms_doc?data=<?php echo $data_id;?>"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a></td>
            <td class="text-center" style="width: 5%;"><button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-collapse-down"></span>Seleccionar</button></td>
          </table>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
