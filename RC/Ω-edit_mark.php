<?php
  $page_title = 'Editar Menu';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Ω-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $data_d  = find_by_id('om_mark',$id_decry);
?>

<?php 
  // Acceso
  //  if ($area === '1')  //Sistemas
  //  {
  //  echo'';
  //  }
  //  elseif ($area <> '1')
  //  {
  //    $session->msg('d','No cuenta con el permiso para esta pagina.');
  //    redirect('home',false);
  //  }
?>

<?php
  if(isset($_POST['Ω-edit_mark'])){
    $req_fields = array('data-01','data-02');
    validate_fields($req_fields);
    if(empty($errors))
    {
      include_once('Ω-b-data.php');
      $record  = remove_junk($data_d['record']);
      $data_01 = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
      $data_02 = remove_junk($db->escape($_POST['data-02']));
      if($data_02 === "0") {$tactive = 'Inactivo';}
      if($data_02 === "1") {$tactive = 'Activo';}
      $date    = make_date();
      $query   = "UPDATE om_mark SET";
      $query   .=" list='{$data_letter}',mark_name='{$data_01}',us_mod='{$usdata}',active='{$data_02}',last_mov='{$date}'";
      $query   .=" WHERE id ='{$data_d['id']}'";
      $result  = $db->query($query);
        if($result && $db->affected_rows() === 1){
          $log = log_mark_Ω($id_decry,'2',encri_d_form('Se Edita marca a '.decri_d_form($data_01).' - '.$tactive.'.'),$usdata,$area,$date,$date,'1',$record);
          $session->msg('s',"Origen Editado.");
          redirect('Ω-control_mark', false);
        } else {
          $session->msg('d','La Origen no se puede editar.');
          redirect('Ω-control_mark', false);
        }
    } 
    else{
      $session->msg("d", $errors);
      redirect('Ω-control_mark', false);
    }
  }
?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="row">
    <div class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-th"></span>
      <span>Editar Marca</span>
      </strong>
      <div class="pull-right">
        <a href="Ω-control_mark" type="submit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control Menu</a>
      </div>
    </div>

    <form method="post" action="Ω-edit_mark?data=<?php echo spec_cha_e($data_d['id']);?>" class="clearfix">
      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-01">No:</label>
          <p class="form-view"><?php echo remove_junk($data_d['id']);?></p>
        </td>
        <td class="text-center" style="width: 50%;">
          <label for="data-01">Nombre:</label>
          <input type="text" class="text-center form-control" name="data-01" minlength="0" maxlength="150" value="<?php echo decri_d_form(remove_junk($data_d['mark_name']));?>">
        </td>
      </table>

      <table class="table">
        <tr>
          <th class="text-center" style="width: 30%;" colspan = "3">Vista:</th>
        </tr>
        <tr>
        <td class="text-center" style="width: 30%;">
        </td>
        <td class="text-center" style="width: 10%;">
          <p class="form-view">
            <input type="radio" name="data-02" value="1" <?php if($data_d['active'] === "1"): echo "checked"; endif; ?>>Activo
            <br>
            <input type="radio" name="data-02" value="0" <?php if($data_d['active'] === "0"): echo "checked"; endif; ?>>Oculto
          </p>
        </td>
        <td class="text-center" style="width: 30%;">
        </td>
        </tr>
      </table>
      
      <table class="table">
        <td>
          <div id="botton-right">
            <a href="Ω-control_mark" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control</a>
            <button class="btn btn-upgrade" type="submit" name="Ω-edit_mark"><span class="glyphicon-btn-xl glyphicon-ok"></span>Actualizar</button>
          </div>
        </td> 
      </table>
    </form>

</div>
</div>
</div>


<?php include_once('layouts/footer.php'); ?>
