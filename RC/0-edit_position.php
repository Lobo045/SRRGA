<?php  
defined('SITE_ROOT');
echo('SITE_ROOT'); ?>

<?php
  $page_title = 'Revisar Llamadas';
  require_once('includes/load.php');
  page_require_level(9);
  $user           = current_user();
  $position_edit  = find_by_id('user_carg',(int)$_GET['data']);

  $data  = $_GET['data'];


  //if(!$position_edit){
    //$session->msg("d","No Se Encuentra la Solicitud.");
    //redirect('solicitudpen.php');
  //}

?>
<?php
 if(isset($_POST['0-edit_position'])){
   $req_fields = array('name-position');
   validate_fields($req_fields);
   if(empty($errors)){
    $n_pos   = remove_junk($db->escape($_POST['name-position']));
    $date    = make_date();
    $query  = "UPDATE user_carg SET";
    $query .=" us_enc ='{$n_pos}',last_mov='{$date}',active='1'";
    $query  .=" WHERE (id ='{$data}');";
    $result = $db->query($query);
    if($result && $db->affected_rows() === 1){
      //$berry2 = log_edit($a_id,$a_tact,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
      $session->msg('s',"El Registro se Actualizo. ");
      redirect('0-control_user?type=5', false);
    } else {
      $session->msg('d',' Lo siento, Actualización falló.');
      redirect('0-edit_position?data='.$data, false);
    }
} else{
$session->msg("d", $errors);
redirect('0-edit_position?data='.$data, false);
}
}
?>


<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>


<div class="row"><div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Cargos</span></strong>
      <div class="pull-right">
      
      </div>
    </div>
    <div class="panel-body">

<form method="post" action="0-edit_position?data=<?php echo $data?>" class="clearfix" >
<table class="table">
<td class="text-center" style="width: 20%;"></td>
<td class="text-center" style="width: 50%;">
<label class="control-label">Cargo:</label>
  <input type="text" class="form-control" name="name-position" placeholder="Cargo" maxlength="40" value="<?php echo remove_junk($position_edit['us_enc']);?>" required>
</td>
<td class="text-center" style="width: 20%;"></td>
</Table>

<Table>
  <tr>
    <td class="text-center" style="width: 40%;">
    </td>
    <td class="text-center" style="width: 5%;">
    <button class="btn btn-danger" onclick="window.history.go(-1); return false;"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</button>
    </td>
    <td class="text-center" style="width: 5%;">
    <button type="submit" name="0-edit_position" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\edit.png">Editar</button>
      </td>
      </tr>
</Table>

          </form>
         </div>
        </div>
      </div>

<?php include_once('layouts/footer.php'); ?>
