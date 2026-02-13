<?php
  $page_title = 'Bloqueo';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
  $user = current_user();
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $usfix = remove_junk($user['id']);
  $depto  = remove_junk($user['user_dept']);
  $data_block =	$db->query("SELECT * FROM 0_block_log
  WHERE active ='1' ORDER BY first_mov DESC LIMIT 15");


  $fecha = date('Y-m-d');
  $fecha_mod = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-30 min'));
  $fecha_1 = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));

?>

<?php include_once('layouts/header.php'); ?>
  
<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>


<?php if($depto === '1'):?>
  <div class="row">
    <div class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-headingop clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-list-alt"></span>
    <span>Bloqueo</span>
    </strong>
    <div class="pull-right">
    <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
    </div>
    </div>
    <div class="panel-body">
    <table class="table table-bordered table-striped" >
    <thead>
    <tr>
    <th class="text-center" style="width: 1%;">#</th>
    <th class="text-center" style="width: 5%;">IP:</th>
    <th class="text-center" style="width: 5%;">Estado:</th>
    <th class="text-center" style="width: 5%;">Fecha:</th>
    <th class="text-center" style="width: 10%;">Acciones:</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($data_block as $dat_blo):?>
    <tr>
    <td class="text-center"><?php echo count_id();?></td>
    <td class="text-center"><?php echo decri_d_block(remove_junk($dat_blo['ip'])); ?></td>
    <td class="text-center">
    <?php
      if (remove_junk($dat_blo['block']) === '1') echo'<span class="label label-danger">Bloqueado</span>';
      elseif (remove_junk($dat_blo['block']) === '2') echo'<span class="label label-success">Desbloqueado</span>';
    ?>
    </td>
    <td class="text-center"><?php echo read_date($dat_blo['first_mov']); ?></td>
    <td class="text-center">
      <?php if (remove_junk($dat_blo['block']) === '1'):?>
        <a href="0-remove_block?data=<?php echo spec_cha_e($dat_blo['id']);?>" class="btn btn-danger btn-xs" title="Desbloquear" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
      <?php endif;?>

      <?php if (remove_junk($dat_blo['block']) === '2'):?>
        <a class="btn btn-disabled btn-xs" title="ya esta Desbloqueado" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
      <?php endif;?>
    </td>

    </tr>
    <?php endforeach; ?>
    </tbody>
    </table>
    </div>
    </div>
    </div>
  </div>
<?php endif;?>

<?php include_once('layouts/footer.php'); ?>
