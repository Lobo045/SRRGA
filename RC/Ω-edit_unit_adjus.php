<?php
  $page_title = 'Editar Unidad';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Ω-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $data_d  = find_by_id('om_unit_adjus',$id_decry);
  $all_origin  = find_table_Ω('om_item','list','ASC');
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
  if(isset($_POST['Ω-edit_unit_adjus'])){
    $req_fields = array('data-01','data-04');
    validate_fields($req_fields);
    if(empty($errors))
    {
      include_once('Ω-b-data.php');
      $record  = remove_junk($data_d['record']);





      $data_01 = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
      $data_02 = remove_junk($db->escape($_POST['data-02']));
      $data_ma = find_by_id_Ω('om_mark',$data_02);
      $data_ma = decri_d_form($data_ma['mark_name']);
      $data_03 = encri_d_form(remove_junk($db->escape($_POST['data-03'])));
      $data_04 = remove_junk($db->escape($_POST['data-04']));
      if($data_04 === "0") {$tactive = 'Inactivo';}
      if($data_04 === "1") {$tactive = 'Activo';}
      $date    = make_date();

      $data_it = find_by_id_Ω('om_item',$data_02);
      $data_it = decri_d_form($data_it['item_name']);

      
      $query   = "UPDATE om_unit_adjus SET";
      $query   .=" appro='0',list='{$data_letter}',unit='{$data_01}',remaining='{$data_01}',item='{$data_02}',detail_description='{$data_03}',us_mod='{$usdata}',active='{$data_04}',dept_mod='{$area}',fetch_mod='{$date}',last_mov='{$date}'";
      $query   .=" WHERE id ='{$data_d['id']}'";
      $result  = $db->query($query);
        if($result && $db->affected_rows() === 1){
          $log = log_unit_adjus_Ω($id_decry,'2',encri_d_form('Se edita la cantidad a restar de '.decri_d_form($data_01).', ítem: '.$data_it.' y descripción '.decri_d_form($data_03).' - '.$tactive.'.'),$usdata,$area,$date,$date,'1',$record);
          $session->msg('s',"Cantidad editado, está pendiente de ser aprobado.");
          redirect('Ω-control_unit_adjus', false);
        } else {
          $session->msg('d','La unidad no se puede editar.');
          redirect('Ω-control_unit_adjus', false);
        }
    } 
    else{
      $session->msg("d", $errors);
      redirect('Ω-control_unit_adjus', false);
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
      <span>Editar unidades</span>
      </strong>
      <div class="pull-right">
        <a href="Ω-control_unit_adjus" type="submit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control Menu</a>
      </div>
    </div>

    <form method="post" action="Ω-edit_unit_adjus?data=<?php echo spec_cha_e($data_d['id']);?>" class="clearfix">
      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-01">No:</label>
          <p class="form-view"><?php echo remove_junk($data_d['id']);?></p>
        </td>
        <td class="text-center" style="width: 30%;">
          <label for="data-01">Cantidad de unidades:</label>
          <input type="text" class="text-center form-number" name="data-01" minlength="0" maxlength="5" value="<?php echo decri_d_form(remove_junk($data_d['unit']));?>" autocomplete="off">
        </td>
        <td class="text-center" style="width: 40%;">
          <label for="data-02" class="control-label">Ítem</label>
          <select class="form-control" name="data-02" placeholder="Seleccionar" title="Marca la cual pertenece el Artículo." data-toggle="tooltip" value="<?php echo remove_junk($data_d['item_mark']);?>" required> <?PHP //required?>
          <option value="">[Seleccionar]</option>
          <?php  foreach ($all_origin as $depend): ?>
          <option value="<?php echo (int)$depend['id']?>" <?php if($data_d['item'] === $depend['id']): echo "Selected"; endif;?>>
          <?php echo decri_d_form($depend['item_name'])?></option>
          <?php endforeach; ?>
          </select>
        </td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p></th></tr>
        <td class="text-center" style="width: 30%;">
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-03" placeholder="Escriba la Descripción" rows="2" cols="120" maxlength="300" title="Descripción." data-toggle="tooltip" autocomplete="off" required><?php echo decri_d_form(remove_junk($data_d['detail_description']));?></textarea>
        </td>
        </tr>
      </table>

      <table class="table">
        <tr>
          <th class="text-center" style="width: 30%;" colspan = "3">Activo:</th>
        </tr>
        <tr>
        <td class="text-center" style="width: 30%;">
        </td>
        <td class="text-center" style="width: 10%;">
          <p class="form-view">
            <input type="radio" name="data-04" value="1" <?php if($data_d['active'] === "1"): echo "checked"; endif; ?>>Habilitado
            <br>
            <input type="radio" name="data-04" value="0" <?php if($data_d['active'] === "0"): echo "checked"; endif; ?>>Deshabilitado
          </p>
        </td>
        <td class="text-center" style="width: 30%;">
        </td>
        </tr>
      </table>
      
      <table class="table">
        <td>
          <div id="botton-right">
            <a href="Ω-control_unit_adjus" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control</a>
            <button class="btn btn-upgrade" type="submit" name="Ω-edit_unit_adjus"><span class="glyphicon-btn-xl glyphicon-ok"></span>Actualizar</button>
          </div>
        </td> 
      </table>
    </form>

</div>
</div>
</div>


<?php include_once('layouts/footer.php'); ?>
