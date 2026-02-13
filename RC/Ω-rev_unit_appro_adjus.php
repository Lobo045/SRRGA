<?php
  $page_title = 'Aprobar';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Ω-a-data.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $data_un      = find_by_id('om_unit_adjus',$id_decry);
  $all_origin   = find_table_Ω('om_item','list','ASC');
?>

<?php 
  // Acceso
   if ($data_un['appro'] === '0')
    {
    echo'';
    }
    elseif ($data_un['appro'] === '1')
    {
      $session->msg('d','Ya está aprobado la cantidad de resta.');
      redirect('Ω-control_unit_adjus',false);
    }
?>

<?php
  if(isset($_POST['Ω-rev_unit_appro_adjus'])){
    if(empty($errors))
    {
      include_once('Ω-b-data.php');
      $record  = remove_junk($data_un['record']);

      $data_01 = remove_junk($data_un['unit']);
      $data_02 = remove_junk($data_un['item']);
      $data_03 = remove_junk($data_un['detail_description']);
      $data_ma = find_by_id_Ω('om_mark',decri_d_form($data_02));
      $data_ma = decri_d_form($data_ma['mark_name']);
      $data_04 = '1';
      $tactive = 'Activo';
      $date    = make_date();

      $data_it = find_by_id_Ω('om_item',$data_02);
      $data_it = decri_d_form($data_it['item_name']);
      //$data_un = find_by_id('om_item',$data_02);
      $unit_e  = remove_junk($data_un['unit']);
      $rema_e  = remove_junk($data_un['remaining']);

      //if(decri_d_form($unit_e) < decri_d_form($data_01) || decri_d_form($rema_e) < decri_d_form($data_01)){
      if(decri_d_form($rema_e) < decri_d_form($data_01)){
        $session->msg('d','La cantidad a restar no puede ser mayor que el total del ítem.');
        redirect('Ω-control_unit_adjus',false);
      }
      if(decri_d_form($data_01) === '0'){
        $session->msg('d','La cantidad a restar no puede ser cero.');
        redirect('Ω-control_unit_adjus',false);
      }

      $query   = "UPDATE om_unit_adjus SET";
      $query   .=" unit='{$data_01}',remaining='{$data_01}',item='{$data_02}',detail_description='{$data_03}',us_app='{$usdata}',active='{$data_04}',dept_app='{$area}',fetch_app='{$date}',last_mov='{$date}',appro='1'";
      $query   .=" WHERE id ='{$data_un['id']}' AND appro='0'";
      $result  = $db->query($query);
        if($result && $db->affected_rows() === 1){

          //$log = log_unit_Ω($id_decry,'2',encri_d_form('Se Edita unidades a '.decri_d_form($data_01).', Marca '.$data_ma.' y descripción '.decri_d_form($data_03).' - '.$tactive.'.'),$usdata,$area,$date,$date,'1',$record);
          //$session->msg('s',"Unidades editado.");
          //redirect('Ω-control_unit', false);

          $log     = log_unit_Ω('0','5',encri_d_form('Se aprueba cantidad: '.decri_d_form($data_01).', ítem: '.$data_it.' y descripción '.decri_d_form($data_03).' - '.$tactive.'.'),$usdata,$area,$date,$date,'1',$record);
          $unit_f  = (decri_d_form($unit_e) - decri_d_form($data_01));
          $rema_f  = (decri_d_form($rema_e) - decri_d_form($data_01));
          $unit_f  = encri_d_form($unit_f);
          $rema_f  = encri_d_form($rema_f);
          $edit_item = edit_item_Ω($data_02,$unit_f,$rema_f,$date);
          $session->msg('s',"Cantidad restado.");
          redirect('Ω-control_unit_adjus', false);

        } else {
          $session->msg('d','La unidad no se puede aprobar.');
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
      <span>Restar unidades</span>
      </strong>
      <div class="pull-right">
        <a href="Ω-control_unit" type="submit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control Menu</a>
      </div>
    </div>

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-01">No:</label>
          <p class="form-view"><?php echo remove_junk($data_un['id']);?></p>
        </td>

        <td class="text-center" style="width: 20%;">
          <label class="control-label text-center">Cantidad a restar:</label>
          <p class="form-view"><?php echo decri_d_form(remove_junk($data_un['unit']));?></p>
        </td>

        <td class="text-center" style="width: 20%;">
          <label class="control-label text-center">Ítem:</label>
          <p class="form-view"><?php $item_n = find_item_app_Ω($data_un['item']); foreach ($item_n as $iten): echo decri_d_form(remove_junk($iten['item_name'])); endforeach;?></p>
        
        
        
        </td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Respuesta:</th></tr>
        <tr>
        <td class="text-center">
        <p class="form-view"><?php echo decri_d_form(remove_junk($data_un['detail_description']));?></p>
        </td>
        </tr>
      </table>
      
      <table class="table">
        <td>
          <div id="botton-right">
            <a href="Ω-control_unit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control</a>
            <button class="btn btn-upgrade" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-ok"></span>Aprobar</button>
          </div>
        </td> 
      </table>


</div>
</div>
</div>


<form method="post" action="Ω-rev_unit_appro_adjus?data=<?php echo spec_cha_e($data_un['id']);?>" class="clearfix">   
  <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
  <div class="modal-header">
  <h3 class="modal-title" id="ModalbuttonLabel"><strong><span class="glyphicon glyphicon-alert"></span> <span>Atencion!</span></strong></h3>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  </div>
  <div class="modal-body">
  <h4>Se bloqueara la entrada</h4>
  <p>La entrada no podra ser modificado posterior, se restara la cantidad ingresado.</p>
  <table class="table table-striped">
  <tr>
  </tr>
  </table>
  </div>
  <div class="modal-footer">
  <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-remove-sign"></span>Cancelar</button>
  <button type="submit" name="Ω-rev_unit_appro_adjus" class="btn btn-upgrade"><span class="glyphicon-btn-xl glyphicon-ok"></span>Aprobar</button>
  </div>
  </div></div></div></div>
</form>


<?php include_once('layouts/footer.php'); ?>
