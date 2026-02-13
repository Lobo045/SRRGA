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
    redirect('Π-control_sub_data_requests',false);
  }
  elseif($doc_edit['data_solu'] == '2'){
    $session->msg("w","La petición se encuentra en proceso por el usuario asignado.");
    redirect('Π-control_sub_data_requests',false);
  }
  elseif($doc_edit['data_solu'] == '4'){
    $session->msg("w","La petición se encuentra solucionada por el usuario asignado.");
    redirect('Π-control_sub_data_requests',false);
  }
  elseif($doc_edit['data_solu'] == '9'){
    $session->msg("w","La petición se encuentra cancelada por el usuario asignado.");
    redirect('Π-control_sub_data_requests',false);
  }
?>

<?php
  $record   = remove_junk($doc_edit['record']);
  $securefp = filter_sub_Π_perms($record,$usdata);
  $securefp = remove_junk($securefp['filter']);
?>

<?php
  if(isset($_POST['submit'])){
    $req_fields = array('data_01');
    validate_fields($req_fields);
    if(empty($errors))
    {$data_01 = remove_junk($db->escape($_POST['data_01']));
      redirect('Π-perms_sub_doc_dept_sup?data='.$data_id.'&depto='.spec_cha_e($data_01),false);
    }
  }
?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>



  <?php if($select_decry === '0'): ?>
    <?php if($securefp === '0'): ?>
    <?php // Botones ?>
    <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingop clearfix">
          <strong>
          <span class="glyphicon-panel glyphicon-th-list"></span>
          <span>Departamentos:</span>
          </strong>
        </div>
        <div class="panel-body">
          <form action="Π-perms_sub_dept_sup?data=<?php echo $data_id;?>" method="POST" enctype="multipart/form-data">   
            <table class="table">
              <td class="text-center" style="width: 10%;"></td>
              <td class="text-center" style="width: 20%;"><label for="Asign">Seleccione el departamento:</label>
                <select class="form-control" name="data_01" title="Departamentos." data-toggle="tooltip" required>
                <option value="">Seleccionar:</option>
                <?php if($uaenc === '1' || $uaenc === '2' || $uaenc === '6'):?>
                  <?php  foreach ($all_depto as $dep): $con_us = consult_user_Π($dep['id']);?>
                  <option value="<?php echo (int)$dep['id']; ?>">
                  <?php echo remove_junk($dep['area_name']); ?></option>
                  <?php endforeach; ?>
                <?php endif; ?>
                </select>
              </td>
              <td class="text-center" style="width: 10%;">
              </td>
            </table>

            <table class="table">
              <td class="text-center" style="width: 40%;"></td>
              <td class="text-center" style="width: 5%;"><a class="btn btn-danger" href="Π-perms_sub_doc_sup?data=<?php echo $data_id;?>"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a></td>
              <td class="text-center" style="width: 5%;"><button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-collapse-down"></span>Seleccionar</button></td>
            </table>
          </form>
        </div>
      </div>
    </div>
    </div>
  <?php endif; ?>
  <?php endif; ?>

<?php include_once('layouts/footer.php'); ?>
