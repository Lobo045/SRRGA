<?php
  $page_title = 'Fix';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(3);
  $user = current_user();
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $usfix = remove_junk(ucfirst($user['id']));
  
  $f_open = fix_open();
  $f_process = fix_process();
  $f_close = fix_close();

  $fecha = date('Y-m-d');
  $fecha_mod = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-20 min'));
  $fecha_1 = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));

?>

<?php 
  if ($uaenc === '3')
  redirect('home.php',false);
  elseif ($uaenc === '4')
  echo'';
  elseif ($uaenc === '5')
  echo'';
  elseif ($uaenc === '6')
  echo'';
  elseif ($uaenc === '2')
  echo'';
  elseif ($uaenc === '1')
  echo'';
  else
  redirect('home.php',false);
?>

<?php include_once('layouts/header.php'); ?>
  
<div class="row">
  <div>
  <?php echo display_msg($msg); ?>
  </div>
</div>


<?php if($uaenc === '1'): //Nivel Administrador 1?>
  <?php // Botones-Inicio ?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix"><strong><span class="glyphicon-panel glyphicon-list"></span><span>Menu</span></strong></div>
    <div class="panel-body"><a href="0-f-add_fix" type="submit" class="btn btn-primary"><span class="glyphicon-btn-s glyphicon-plus-sign"></span> Agregar FIX</a></div>
  </div></div></div>
  <?php // Botones-Fin ?>

  <?php // Fix Abiertas ?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-folder-open"></span><span> Soportes Fix Abiertas</span></strong>
      <div class="pull-right"><a href="0-f-add_fix" class="btn btn-primary"><span class="glyphicon-btn-s glyphicon-plus-sign"></span> Agregar FIX</a></div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center" style="width: 5%;">Pagina:</th>
            <th class="text-center" style="width: 30%;">Detalle:</th>
            <th class="text-center" style="width: 5%;">Ingreso:</th>
            <th class="text-center" style="width: 5%;">Agrega:</th>
            <th class="text-center" style="width: 5%;">Prioridad:</th>
            <th class="text-center" style="width: 5%;">Advertencia:</th>
            <th class="text-center" style="width: 5%;">Estado:</th>
            <th class="text-center" style="width: 10%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($f_open as $fop): $ecry_id = spec_cha_e($fop['id']);?>
          <tr>
            <td class="text-center"> <?php echo count_id_1();?></td>
            <td class="text-center"> <?php echo decri_d_form(remove_junk($fop['fix_name'])); ?></td>
            <td class="text-center"> <?php echo decri_d_form(remove_junk($fop['fix_det'])); ?></td>
            <td class="text-center"> <?php echo read_date($fop['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fop['usadd']); ?></td> 
            <td class="text-center"><span class="label <?php echo remove_junk($fop['label_priority']); ?>"><?php echo remove_junk($fop['prio_name']); ?></span></td> 
            <td class="text-center">
            <?php 
            if (dateofftime($fop['first_mov']) === $fecha)
            echo '<span class="label label-success">OK</span>';
            elseif (dateofftime($fop['first_mov']) === $fecha_1)
            echo '<span class="label label-success">OK</span>';
            elseif (dateofftime($fop['first_mov']) === $fecha_2)
            echo '<span class="label label-success">OK</span>';
            elseif (dateofftime($fop['first_mov']) === '')
            echo '<span class="label label-danger">*ERROR*</span>';
            elseif (dateofftime($fop['first_mov']) <= $mascincodias)
            echo'<span class="label label-danger">+7D</span>';
            elseif (dateofftime($fop['first_mov']) <= $masdosdias)
            echo'<span class="label label-warning">+3D</span>';
            elseif (dateofftime($fop['first_mov']) <> 'Otro')
            echo '<span class="label label-danger">**ERROR**</span>';?>
            </td>

            <td class="text-center"><span class="label <?php echo remove_junk($fop['label_status']); ?>"><?php echo remove_junk($fop['name_tipo']); ?></span></td> 
            </td>
            <td class="text-center">
              <a href="ex.php?data=<?php echo $ecry_id;?>" class="btn btn-warning btn-xs" title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <a href="0-f-rev_fix?data=<?php echo $ecry_id;?>" class="btn btn-accept btn-xs"  title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div></div>

  <?php // Proceso?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingwarn clearfix"><strong><span class="glyphicon-panel glyphicon-level-up"></span><span> Fix en Proceso</span></strong></div>
    <div class="panel-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center" style="width: 5%;">Pagina:</th>
            <th class="text-center" style="width: 30%;">Detalle:</th>
            <th class="text-center" style="width: 5%;">Ingreso:</th>
            <th class="text-center" style="width: 5%;">Agrega:</th>
            <th class="text-center" style="width: 5%;">Prioridad:</th>
            <th class="text-center" style="width: 5%;">Advertencia:</th>
            <th class="text-center" style="width: 5%;">Estado:</th>
            <th class="text-center" style="width: 10%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($f_process as $fpro):?>
          <tr>
            <td class="text-center"> <?php echo count_id_2();?></td>
            <td class="text-center"> <?php echo remove_junk($fpro['fix_name']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fpro['fix_det']); ?></td>
            <td class="text-center"> <?php echo read_date($fpro['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fpro['usadd']); ?></td> 
            <td class="text-center"><span class="label <?php echo remove_junk($fpro['label_priority']); ?>"><?php echo remove_junk($fpro['prio_name']); ?></span></td> 
            <td class="text-center">
            <?php 
            if (dateofftime($fpro['first_mov']) === $fecha)
            echo '<span class="label label-success">OK</span>';
            elseif (dateofftime($fpro['first_mov']) === $fecha_1)
            echo '<span class="label label-success">OK</span>';
            elseif (dateofftime($fpro['first_mov']) === $fecha_2)
            echo '<span class="label label-success">OK</span>';
            elseif (dateofftime($fpro['first_mov']) === '')
            echo '<span class="label label-danger">*ERROR*</span>';
            elseif (dateofftime($fpro['first_mov']) <= $mascincodias)
            echo'<span class="label label-danger">+7D</span>';
            elseif (dateofftime($fpro['first_mov']) <= $masdosdias)
            echo'<span class="label label-warning">+3D</span>';
            elseif (dateofftime($fpro['first_mov']) <> 'Otro')
            echo '<span class="label label-danger">**ERROR**</span>';?>
            </td>
            <td class="text-center"><span class="label <?php echo remove_junk($fpro['label_status']); ?>"><?php echo remove_junk($fpro['name_tipo']); ?></span></td> 
            </td>

            <td class="text-center">
              <a href="ed.php?id=<?php echo (int)$fop['id'];?>" class="btn btn-warning btn-xs" title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <a href="0-f-rev_fix?id=<?php echo (int)$fop['id'];?>" class="btn btn-accept btn-xs"  title="Revisar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div></div>  

  <?php // Solucionadas o Cerradas?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
      <strong><span class="glyphicon-panel glyphicon-folder-close"></span><span> Fix Solucionadas o Cerradas 10 Ultimas</span></strong>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center" style="width: 5%;">Pagina:</th>
            <th class="text-center" style="width: 30%;">Detalle:</th>
            <th class="text-center" style="width: 5%;">Ingreso:</th>
            <th class="text-center" style="width: 5%;">Agrega:</th>
            <th class="text-center" style="width: 5%;">Estado:</th>
            <th class="text-center" style="width: 5%;">Fecha de Solucion:</th>
            <th class="text-center" style="width: 10%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($f_close as $fclo):?>
          <tr>
            <td class="text-center"> <?php echo count_id_3();?></td>
            <td class="text-center"> <?php echo remove_junk($fclo['fix_name']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fclo['fix_det']); ?></td>
            <td class="text-center"> <?php echo read_date($fclo['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fclo['usadd']); ?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($fclo['label_status']); ?>"><?php echo remove_junk($fclo['name_tipo']); ?></span></td> 
            </td>
            <td class="text-center">
            <?php echo read_date($fclo['last_mov']) ?>
            </td>
            <td class="text-center">
            <div class="btn-group">
            <?php if((read_date_24h($fclo['last_mov'])) > $fecha_mod):?>
            <a href="0-f-rev_fix?id=<?php echo (int)$fclo['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip">
            <img class="img-minbot" src=".\libs\css\img\W\note.png">
            </a>  
            <?php endif;?>          
            </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div></div></div>
<?php endif; //Nivel Administrador 1 Fin?>


<?php if($uaenc <> '1'): //Nivel Diferente Administrador 1?>
<div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix"><strong><span class="glyphicon-panel glyphicon-remove"></span><span>Sin Acceso</span></strong></div>
  <div class="panel-body">
   <p>Habilitado solo para el Administrador</p>
</div></div></div>
<?php endif; //Nivel Diferente Administrador Fin?>

  <?php include_once('layouts/footer.php'); ?>
