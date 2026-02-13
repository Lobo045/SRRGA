<?php
  $page_title = 'Soporte';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
  $user = current_user();
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $usfix = remove_junk(ucfirst($user['id']));
  $config = find_by_id('user_conf',$usfix);

  //$uaenc = remove_junk(ucfirst($user['user_enc']));
  
  $supp = sup_join_table_0();
  $suppop = sup_join_table_1();
  $suppetc = sup_join_table_2();
  $suppsol = sup_join_table_3();
  $supppen = sup_join_table_4();

  $suppus = sup_join_table_0_user($usfix);
  $suppopus = sup_join_table_1_user($usfix);
  $suppetcus = sup_join_table_2_user($usfix);
  $suppsolus = sup_join_table_3_user($usfix);
  $supppenus = sup_join_table_4_user($usfix);

  $countglob = count_sup_open();

  $fecha = date('Y-m-d');
  $fecha_mod = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-30 min'));
  $fecha_1 = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));

?>

<?php 
  if ($uaenc === '3')
  redirect('home',false);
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
  redirect('home',false);
?>

<?php include_once('layouts/header.php'); ?>
  
<div class="row">
  <div>
  <?php echo display_msg($msg); ?>
  </div>
</div>


<?php if($uaenc === '1'): //Nivel Administrador 1?>

<?php // Soporte Conteo ?>
<div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
          <div class="panel-headingop clearfix">
          <strong>
            <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Total de Soportes</span>
          </strong>
          <div class="pull-right">
          <a href="config_support" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-cog"></span>Ajustes</a>
         </div>
        </div>
        <div class="panel-body">

          <table class="table table-bordered table-striped" >
            <thead>
            <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Nombre:</th>
                <th class="text-center" style="width: 5%;">Tipo Solicitud:</th>
                <th class="text-center" style="width: 5%;">Numero:</th>
              </tr>
            </thead>
            <tbody>
                <?php foreach ($countglob as $cotg):?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($cotg['uscount']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($cotg['tipsol']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($cotg['COUNT(*)']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
</div>  

<?php if($config['conf_support'] === '0'): //Configuracion?>
<?php // Soporte en Abiertas Usuario ?>
  <div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-headingop clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-list-alt"></span>
  <span>Soporte Abiertas (Entrantes)</span>
  </strong>
  <div class="pull-right">
  <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
  <a href="add_support" class="btn btn-primary">Agregar Soporte</a>
  <a href="1-report_support" class="btn btn-primary">Reporte</a>
  </div>
  </div>
  <div class="panel-body">
  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 1%;">#</th>
  <th class="text-center" style="width: 5%;">Lugar:</th>
  <th class="text-center" style="width: 5%;">Tipo:</th>
  <th class="text-center" style="width: 5%;">Ingreso:</th>
  <th class="text-center" style="width: 5%;">Solicitante:</th>
  <th class="text-center" style="width: 5%;">Prioridad:</th>
  <th class="text-center" style="width: 5%;">Advertencia:</th>
  <th class="text-center" style="width: 5%;">Asignado:</th>
  <th class="text-center" style="width: 5%;">Estado:</th>
  <th class="text-center" style="width: 10%;">Acciones:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($suppopus as $supps):?>
  <tr>
  <td class="text-center"> <?php echo count_id();?></td>
  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
  <td class="text-center"> <?php echo remove_junk($supps['name_tip']); ?></td>
  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
  <td class="text-center"><span class="label <?php echo remove_junk($supps['label_priority']); ?>"><?php echo remove_junk($supps['prio_name']); ?></span></td> 
  <td class="text-center">
    <?php 
      if (dateofftime($supps['first_mov']) === $fecha)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === $fecha_1)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === $fecha_2)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === '')
      echo '<span class="label label-danger">*ERROR*</span>';
      elseif (dateofftime($supps['first_mov']) <= $mascincodias)
      echo'<span class="label label-danger">+7D</span>';
      elseif (dateofftime($supps['first_mov']) <= $masdosdias)
      echo'<span class="label label-warning">+3D</span>';
      elseif (dateofftime($supps['first_mov']) <> 'Otro')
      echo '<span class="label label-danger">**ERROR**</span>';
    ?>
  </td>
  <td class="text-center"><span class="label <?php echo remove_junk($supps['label_status']); ?>"><?php echo remove_junk($supps['name_tipo']); ?></span></td>
  <td class="text-center"> <?php echo remove_junk($supps['usassign']); ?></td>
  <td class="text-center">
  <div class="btn-group">
  <?php if($uaenc === '1'):?>
  <?php if(remove_junk($supps['us_assign']) <> '0'):?>
  <?php if(remove_junk($supps['solu_sup']) === '3'): // Mostrar Boton en Error Cuando es Admin?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip">
  <img class="img-minbot" src=".\libs\css\img\W\edit.png">
  </a>
  <?php elseif(remove_junk($supps['solu_sup']) === '2'): // Mostrar Boton en Proceso y Editadas Cuando es Admin?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
  <img class="img-minbot" src=".\libs\css\img\W\edit.png">
  </a>
  <?php elseif(remove_junk($supps['solu_sup']) <> '3'): // Mostrar Boton Abiertas y Editadas Cuando es Admin?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
  <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
  <?php endif;?>
  <?php endif;?>
  <?php endif;?>
  
  <?php if(remove_junk($supps['us_assign']) === '0'):?>
    <a href="edit_support_assign?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Asignar" data-toggle="tooltip">
    <span class="glyphicon-btn-s glyphicon-random"></span>
    </a>
  <?php endif;?>

  </div>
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

<?php if($config['conf_support'] === '1'): //Configuracion?>
<?php // Soporte en Abiertas Usuarios ?>
  <div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-headingop clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-list-alt"></span>
  <span>Soportes Abiertas</span>
  </strong>
  <div class="pull-right">
    <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
  <a href="add_support" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Soporte</a>
  <a href="1-report_support" class="btn btn-primary">Reporte</a>
  </div>
  </div>
  <div class="panel-body">
  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 1%;">#</th>
  <th class="text-center" style="width: 5%;">Lugar:</th>
  <th class="text-center" style="width: 5%;">Tipo:</th>
  <th class="text-center" style="width: 5%;">Ingreso:</th>
  <th class="text-center" style="width: 5%;">Solicitante:</th>
  <th class="text-center" style="width: 5%;">Prioridad:</th>
  <th class="text-center" style="width: 5%;">Advertencia:</th>
  <th class="text-center" style="width: 5%;">Estado:</th>
  <th class="text-center" style="width: 10%;">Asignado:</th>
  <th class="text-center" style="width: 10%;">Acciones:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($suppop as $supps):?>
  <tr>
  <td class="text-center"> <?php echo count_id();?></td>
  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
  <td class="text-center"> <?php echo remove_junk($supps['name_tip']);?></td>           
  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>               
  <td class="text-center"><span class="label <?php echo remove_junk($supps['label_priority']); ?>"><?php echo remove_junk($supps['prio_name']); ?></span></td> 
  <td class="text-center">
    <?php 
      if (dateofftime($supps['first_mov']) === $fecha)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === $fecha_1)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === $fecha_2)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === '')
      echo '<span class="label label-danger">*ERROR*</span>';
      elseif (dateofftime($supps['first_mov']) <= $mascincodias)
      echo'<span class="label label-danger">+7D</span>';
      elseif (dateofftime($supps['first_mov']) <= $masdosdias)
      echo'<span class="label label-warning">+3D</span>';
      elseif (dateofftime($supps['first_mov']) <> 'Otro')
      echo '<span class="label label-danger">**ERROR**</span>';
    ?>
  </td>
  <td class="text-center"><span class="label <?php echo remove_junk($supps['label_status']); ?>"><?php echo remove_junk($supps['name_tipo']); ?></span></td>
  <td class="text-center"> 
  <?php if(remove_junk($supps['us_assign']) === $usfix): ?> 
  <p class="meus"><?php echo remove_junk($supps['usassign']); ?><p>
  <?php endif;?>

  <?php if(remove_junk($supps['us_assign']) <> $usfix): ?> 
  <p class="otherus"><?php echo remove_junk($supps['usassign']); ?><p>
  <?php endif;?>
  </td>
  <td class="text-center">
  <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\magni.png"></a>
  <?php if($uaenc === '1'):?>
  <?php if(remove_junk($supps['us_assign']) <> '0'):?>
  <?php if(remove_junk($supps['solu_sup']) === '3'): // Mostrar Boton en Error Cuando es Admin?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip">
  <img class="img-minbot" src=".\libs\css\img\W\edit.png">
  </a>
  <?php elseif(remove_junk($supps['solu_sup']) === '2'): // Mostrar Boton en Proceso y Editadas Cuando es Admin?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
  <img class="img-minbot" src=".\libs\css\img\W\edit.png">
  </a>
  <?php elseif(remove_junk($supps['solu_sup']) <> '3'): // Mostrar Boton Abiertas y Editadas Cuando es Admin?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
  <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
  <?php endif;?>
  <?php endif;?>
  <?php endif;?>

  <?php if(remove_junk($supps['us_assign']) === '0'):?>
    <a href="edit_support_assign?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Asignar" data-toggle="tooltip">
    <span class="glyphicon-btn-s glyphicon-random"></span>
    </a>
  <?php endif;?>

  </div>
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

<?php if($config['conf_support'] === '0'): //Configuracion Procesos?>
<div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-headingwarn clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-list-alt"></span>
  <span>Soporte Pendientes (Seguimiento del Soporte)</span>
  </strong>
  </div>
  <div class="panel-body">
  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 1%;">#</th>
  <th class="text-center" style="width: 5%;">Lugar:</th>
  <th class="text-center" style="width: 5%;">Tipo:</th>
  <th class="text-center" style="width: 5%;">Ingreso:</th>
  <th class="text-center" style="width: 5%;">Solicitante:</th>
  <th class="text-center" style="width: 5%;">Prioridad:</th>
  <th class="text-center" style="width: 5%;">Advertencia:</th>
  <th class="text-center" style="width: 5%;">Estado:</th>
  <th class="text-center" style="width: 10%;">Acciones:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($supppenus as $supps):?>
  <tr>
  <td class="text-center"> <?php echo count_id();?></td>
  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
  <td class="text-center"> 
  <?php echo remove_junk($supps['name_tip']);?></td>
  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
  <td class="text-center"><span class="label <?php echo remove_junk($supps['label_priority']); ?>"><?php echo remove_junk($supps['prio_name']); ?></span></td> 
  <td class="text-center">
    <?php 
      if (dateofftime($supps['first_mov']) === $fecha)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === $fecha_1)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === $fecha_2)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === '')
      echo '<span class="label label-danger">*ERROR*</span>';
      elseif (dateofftime($supps['first_mov']) <= $mascincodias)
      echo'<span class="label label-danger">+7D</span>';
      elseif (dateofftime($supps['first_mov']) <= $masdosdias)
      echo'<span class="label label-warning">+3D</span>';
      elseif (dateofftime($supps['first_mov']) <> 'Otro')
      echo '<span class="label label-danger">**ERROR**</span>';
    ?>
  </td>
  <td class="text-center"><span class="label <?php echo remove_junk($supps['label_status']); ?>"><?php echo remove_junk($supps['name_tipo']); ?></span></td>
  <td class="text-center">
  <div class="btn-group">
  <?php if($uaenc === '1'):?>
  <?php if(remove_junk($supps['solu_sup']) === '3'):?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
  <?php elseif(remove_junk($supps['solu_sup']) === '2'):?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
  <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
  <?php endif;?>
  <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
  <?php endif;?>
  <?php if($uaenc === '4'):?>
  <?php if(remove_junk($supps['solu_sup']) === '3'):?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
  <?php elseif(remove_junk($supps['solu_sup']) === '2'):?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a> 
  <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
  <?php endif;?>
  <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
  <?php endif;?> 
  </div>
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

<?php if($config['conf_support'] === '1'): //Configuracion Proceso?>
<?php // Soporte en Proceso ?>
  <div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-headingwarn clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-list-alt"></span>
  <span>Soportes Pendientes</span>
  </strong>
  </div>
  <div class="panel-body">
  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 1%;">#</th>
  <th class="text-center" style="width: 5%;">Lugar:</th>
  <th class="text-center" style="width: 5%;">Tipo:</th>
  <th class="text-center" style="width: 5%;">Ingreso:</th>
  <th class="text-center" style="width: 5%;">Solicitante:</th>
  <th class="text-center" style="width: 5%;">Prioridad:</th>
  <th class="text-center" style="width: 5%;">Advertencia:</th>
  <th class="text-center" style="width: 5%;">Estado:</th>
  <th class="text-center" style="width: 5%;">Asignado:</th>
  <th class="text-center" style="width: 10%;">Acciones:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($supppen as $supps):?>
  <tr>
  <td class="text-center"> <?php echo count_id();?></td>
  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
  <td class="text-center"> <?php echo remove_junk($supps['name_tip']);?></td>
  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
  <td class="text-center"><span class="label <?php echo remove_junk($supps['label_priority']); ?>"><?php echo remove_junk($supps['prio_name']); ?></span></td> 
  <td class="text-center">
    <?php 
      if (dateofftime($supps['first_mov']) === $fecha)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === $fecha_1)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === $fecha_2)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === '')
      echo '<span class="label label-danger">*ERROR*</span>';
      elseif (dateofftime($supps['first_mov']) <= $mascincodias)
      echo'<span class="label label-danger">+7D</span>';
      elseif (dateofftime($supps['first_mov']) <= $masdosdias)
      echo'<span class="label label-warning">+3D</span>';
      elseif (dateofftime($supps['first_mov']) <> 'Otro')
      echo '<span class="label label-danger">**ERROR**</span>';
    ?>
  </td>
  <td class="text-center"><span class="label <?php echo remove_junk($supps['label_status']); ?>"><?php echo remove_junk($supps['name_tipo']); ?></span></td>
  <td class="text-center"> 
  <?php if(remove_junk($supps['us_assign']) === $usfix): ?> 
  <p class="meus"><?php echo remove_junk($supps['usassign']); ?><p>
  <?php endif;?>
  <?php if(remove_junk($supps['us_assign']) <> $usfix): ?> 
  <p class="otherus"><?php echo remove_junk($supps['usassign']); ?><p>
  <?php endif;?>
  </td>
  <td class="text-center">
  <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\magni.png"></a>
  <?php if($uaenc === '1'):?>
  <?php if(remove_junk($supps['us_assign']) === $usfix): ?>       
  <?php if(remove_junk($supps['solu_sup']) === '2'):?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
  <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
  <?php elseif(remove_junk($supps['solu_sup']) <> '2'):?>
  <a href="#" class="btn btn-danger btn-xs"  title="Error" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\Cancel.png"></a>
  <?php endif;?>
  <?php endif;?>
  <?php endif;?>
  <?php if(remove_junk($supps['us_assign']) <> $usfix): ?>       
  <?php if(remove_junk($supps['solu_sup']) === '2'):?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
  <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
  <?php elseif(remove_junk($supps['solu_sup']) <> '2'):?>
  <a href="#" class="btn btn-danger btn-xs"  title="Error" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\Cancel.png"></a>
  <?php endif;?>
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

<?php if($config['conf_support'] === '0'): //Configuracion Error?>
<div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-headingerr clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-list-alt"></span>
  <span>Soporte con Errores (Faltan Datos o no son Correctos)</span>
  </strong>
  </div>
  <div class="panel-body">
  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 1%;">#</th>
  <th class="text-center" style="width: 5%;">Lugar:</th>
  <th class="text-center" style="width: 5%;">Tipo:</th>
  <th class="text-center" style="width: 5%;">Ingreso:</th>
  <th class="text-center" style="width: 5%;">Solicitante:</th>
  <th class="text-center" style="width: 5%;">Prioridad:</th>
  <th class="text-center" style="width: 5%;">Advertencia:</th>
  <th class="text-center" style="width: 5%;">Estado:</th>
  <th class="text-center" style="width: 10%;">Acciones:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($suppetcus as $supps):?>
  <tr>
  <td class="text-center"> <?php echo count_id();?></td>
  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
  <td class="text-center"> <?php echo remove_junk($supps['name_tip']); ?></td>
  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
  <td class="text-center"><span class="label <?php echo remove_junk($supps['label_priority']); ?>"><?php echo remove_junk($supps['prio_name']); ?></span></td> 
  <td class="text-center">
    <?php 
      if (dateofftime($supps['first_mov']) === $fecha)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === $fecha_1)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === $fecha_2)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === '')
      echo '<span class="label label-danger">*ERROR*</span>';
      elseif (dateofftime($supps['first_mov']) <= $mascincodias)
      echo'<span class="label label-danger">+7D</span>';
      elseif (dateofftime($supps['first_mov']) <= $masdosdias)
      echo'<span class="label label-warning">+3D</span>';
      elseif (dateofftime($supps['first_mov']) <> 'Otro')
      echo '<span class="label label-danger">**ERROR**</span>';
    ?>
  </td>
  <td class="text-center"><span class="label <?php echo remove_junk($supps['label_status']); ?>"><?php echo remove_junk($supps['name_tipo']); ?></span></td>
  <td class="text-center"><div class="btn-group">
  <?php if($uaenc === '1'):?>
  <?php if(remove_junk($supps['solu_sup']) === '3'):?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
  <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
  <?php elseif(remove_junk($supps['solu_sup']) === '2'):?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
  <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
  <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
  <?php endif;?>
  <?php endif;?>
  </div>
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

<?php if($config['conf_support'] === '1'): //Configuracion Error?>
<?php // Soporte con Errores?>
  <div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-headingerr clearfix">
  <strong>
  <img class="img-tittle" src=".\libs\css\img\B\note.png">
  <span>Soportes con Errores</span>
  </strong>
  </div>
  <div class="panel-body">
  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 1%;">#</th>
  <th class="text-center" style="width: 5%;">Lugar:</th>
  <th class="text-center" style="width: 5%;">Tipo:</th>
  <th class="text-center" style="width: 5%;">Ingreso:</th>
  <th class="text-center" style="width: 5%;">Solicitante:</th>
  <th class="text-center" style="width: 5%;">Prioridad:</th>
  <th class="text-center" style="width: 5%;">Advertencia:</th>
  <th class="text-center" style="width: 5%;">Estado:</th>
  <th class="text-center" style="width: 5%;">Asignado:</th>
  <th class="text-center" style="width: 10%;">Acciones:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($suppetc as $supps):?>
  <tr>
  <td class="text-center"> <?php echo count_id();?></td>
  <td class="text-center"> <?php echo remove_junk($supps['place']);?></td>
  <td class="text-center"> <?php echo remove_junk($supps['name_tip']);?></td>
  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
  <td class="text-center"><span class="label <?php echo remove_junk($supps['label_priority']); ?>"><?php echo remove_junk($supps['prio_name']); ?></span></td> 
  <td class="text-center">
    <?php 
      if (dateofftime($supps['first_mov']) === $fecha)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === $fecha_1)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === $fecha_2)
      echo '<span class="label label-success">OK</span>';
      elseif (dateofftime($supps['first_mov']) === '')
      echo '<span class="label label-danger">*ERROR*</span>';
      elseif (dateofftime($supps['first_mov']) <= $mascincodias)
      echo'<span class="label label-danger">+7D</span>';
      elseif (dateofftime($supps['first_mov']) <= $masdosdias)
      echo'<span class="label label-warning">+3D</span>';
      elseif (dateofftime($supps['first_mov']) <> 'Otro')
      echo '<span class="label label-danger">**ERROR**</span>';
    ?>
  </td>
  <td class="text-center"><span class="label <?php echo remove_junk($supps['label_status']); ?>"><?php echo remove_junk($supps['name_tipo']); ?></span></td>
  <td class="text-center"> 
  <?php if(remove_junk($supps['us_assign']) === $usfix): ?> 
  <p class="meus"><?php echo remove_junk($supps['usassign']); ?><p>
  <?php endif;?>
  <?php if(remove_junk($supps['us_assign']) <> $usfix): ?> 
  <p class="otherus"><?php echo remove_junk($supps['usassign']); ?><p>
  <?php endif;?>
  </td>
  <td class="text-center">
  <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\magni.png"></a>
  <?php if($uaenc === '1'):?>
  <?php if(remove_junk($supps['us_assign']) === $usfix): ?>       
  <?php if(remove_junk($supps['solu_sup']) === '3'):?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
  <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
  <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
  <a href="#" class="btn btn-danger btn-xs"  title="Error" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\Cancel.png"></a>
  <?php endif;?>
  <?php endif;?>
  <?php endif;?>
  <?php if(remove_junk($supps['us_assign']) <> $usfix): ?>       
  <?php if(remove_junk($supps['solu_sup']) === '3'):?>
  <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
  <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
  <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
  <a href="#" class="btn btn-danger btn-xs"  title="Error" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\Cancel.png"></a>
  <?php endif;?>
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

<?php // Soporte con Solucionadas o Cerradas?>
<div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-headingsolu clearfix">
  <strong>
  <img class="img-tittle" src=".\libs\css\img\B\note.png">
  <span>Soporte Solucionadas o Cerradas 10 Ultimas</span>
  </strong>
  </div>
  <div class="panel-body">
  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 1%;">#</th>
  <th class="text-center" style="width: 5%;">Lugar:</th>
  <th class="text-center" style="width: 5%;">Ingreso:</th>
  <th class="text-center" style="width: 5%;">Solicitante:</th>
  <th class="text-center" style="width: 5%;">Estado:</th>
  <th class="text-center" style="width: 5%;">Usuario Atendio:</th>
  <th class="text-center" style="width: 1%;">Acciones:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($suppsol as $supps):?>
  <tr>
  <td class="text-center"> <?php echo count_id();?></td>
  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
  <td class="text-center"><span class="label <?php echo remove_junk($supps['label_status']); ?>"><?php echo remove_junk($supps['name_tipo']); ?></span></td>

  <td class="text-center"> 
  <?php if(remove_junk($supps['us_assign']) === $usfix): ?> 
  <p class="meus"><?php echo remove_junk($supps['usassign']); ?><p>
  <?php endif;?>
  <?php if(remove_junk($supps['us_assign']) <> $usfix): ?> 
  <p class="otherus"><?php echo remove_junk($supps['usassign']); ?><p>
  <?php endif;?>
  </td>
  <td class="text-center">
  <?php
  //<a href="report_solENVIMP?id=<X?php echo (int)$supps['id'];?X>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
  //  <img class="img-minbot" src=".\libs\css\img\W\printer.png">
  //</a>
  ?>
  <?php if($uaenc === '1'):?>
  <?php if(remove_junk($supps['solu_sup']) === '4'): //Mostrar Lupa en Solucionadas?>
  <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
  <img class="img-minbot" src=".\libs\css\img\W\magni.png">
  </a>
  <?php endif;?>
  <?php if(remove_junk($supps['solu_sup']) === '5'): //Mostrar Lupa en Cerradas?>
  <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
  <img class="img-minbot" src=".\libs\css\img\W\magni.png">
  </a>
  <?php endif;?>
  <?php endif;?>

  <?php if ($nomostrar === '1'): //No Mostrar?> 
  <?php if(remove_junk($supps['us_assign']) <> $usfix): ?>       
  <?php if(remove_junk($supps['solu_sup']) === '4'):?>
  <a href="#" class="btn btn-danger btn-xs"  title="Otro Usuario" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\Cancel.png"></a>
  <?php endif;?>
  <?php endif;?>
  <?php endif;?>

  <?php if((read_date_24h($supps['last_mov'])) > $fecha_mod):?>
  <?php if(remove_junk($supps['us_assign']) === $usfix): ?>
  <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
  <?php endif;?>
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
  </div>
</div>
<?php endif; //Nivel Administrador 1 Fin?>

<?php if($uaenc === '2'): //Nivel Encargado 2?>
<?php // Soporte Conteo ?>
<div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-headingop clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-list-alt"></span>
  <span>Total de Soportes</span>
  </strong>
  <div class="pull-right">
  <a href="config_support" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-cog"></span>Ajustes</a>
  </div>
  </div>
  <div class="panel-body">

  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 1%;">#</th>
  <th class="text-center" style="width: 5%;">Nombre:</th>
  <th class="text-center" style="width: 5%;">Tipo Solicitud:</th>
  <th class="text-center" style="width: 5%;">Numero:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($countglob as $cotg):?>
  <tr>
  <td class="text-center"> <?php echo count_id();?></td>
  <td class="text-center"> <?php echo remove_junk($cotg['uscount']); ?></td>
  <td class="text-center"> <?php echo remove_junk($cotg['tipsol']); ?></td>
  <td class="text-center"> <?php echo remove_junk($cotg['COUNT(*)']); ?></td>
  </tr>
  <?php endforeach; ?>
  </tbody>
  </table>
  </div>
  </div>
  </div>
</div>

<?php if($config['conf_support'] === '0'): //Configuracion Abierto?>
<?php // Soporte en Abiertas Usuario ?>
  <div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-headingop clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-list-alt"></span>
  <span>Soporte Abiertas (Entrantes)</span>
  </strong>
  <div class="pull-right">
  <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
  <a href="add_support" class="btn btn-primary">Agregar Soporte</a>
  <a href="1-report_support" class="btn btn-primary">Reporte</a>
  </div>
  </div>
  <div class="panel-body">
  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 1%;">#</th>
  <th class="text-center" style="width: 5%;">Lugar:</th>
  <th class="text-center" style="width: 5%;">Tipo:</th>
  <th class="text-center" style="width: 5%;">Ingreso:</th>
  <th class="text-center" style="width: 5%;">Solicitante:</th>
  <th class="text-center" style="width: 5%;">Prioridad:</th>
  <th class="text-center" style="width: 5%;">Advertencia:</th>
  <th class="text-center" style="width: 5%;">Estado:</th>
  <th class="text-center" style="width: 5%;">Asignado:</th>
  <th class="text-center" style="width: 10%;">Acciones:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($suppopus as $supps):?>
  <tr>
  <td class="text-center"> <?php echo count_id();?></td>
  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
  <td class="text-center"> 
  <?php 
    if (remove_junk($supps['name_tip']) === 'Relaciones Exteriores')
    echo'<span class="label label-danger">Rel Exteriores</span>';
    elseif (remove_junk($supps['name_tip']) <> 'Otros')
    echo remove_junk($supps['name_tip']);
  ?>
  </td>
  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
  <td class="text-center"> 
    <?php if (remove_junk($supps['prio_name']) === 'Urgente')
    echo'<span class="label label-danger">Urgente</span>';
    elseif (remove_junk($supps['prio_name']) === 'Alta')
    echo'<span class="label label-warning">Alta</span>';
    elseif (remove_junk($supps['prio_name']) === 'Normal')
    echo '<span class="label label-success">Normal</span>';
    elseif (remove_junk($supps['prio_name']) === '')
    echo '<span class="label label-danger">*ERROR*</span>';
    elseif (remove_junk($supps['prio_name']) === 'ERROR')
    echo '<span class="label label-danger">ERROR</span>';
    elseif (remove_junk($supps['prio_name']) <> 'Otro')
    echo remove_junk($supps['prio_name']);?>
  </td>
  <td class="text-center">
    <?php if (dateofftime($supps['first_mov']) === $fecha)
    echo '<span class="label label-success">OK</span>';
    elseif (dateofftime($supps['first_mov']) === $fecha_1)
    echo '<span class="label label-success">OK</span>';
    elseif (dateofftime($supps['first_mov']) === $fecha_2)
    echo '<span class="label label-success">OK</span>';
    elseif (dateofftime($supps['first_mov']) === '')
    echo '<span class="label label-danger">*ERROR*</span>';
    elseif (dateofftime($supps['first_mov']) <= $mascincodias)
    echo'<span class="label label-danger">+7D</span>';
    elseif (dateofftime($supps['first_mov']) <= $masdosdias)
    echo'<span class="label label-warning">+3D</span>';
    elseif (dateofftime($supps['first_mov']) <> 'Otro')
    echo '<span class="label label-danger">**ERROR**</span>'; ?>
  </td>
  <td class="text-center"> 
    <?php if (remove_junk($supps['name_tipo']) === 'Solucionado')
    echo'<span class="label label-success">Solucionado</span>';
    elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
    echo'<span class="label label-warning">En Proceso</span>';
    elseif (remove_junk($supps['name_tipo']) === 'Abierto')
    echo '<span class="label label-success">Abierto</span>';
    elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
    echo '<span class="label label-danger">Cerrado</span>';
    elseif (remove_junk($supps['name_tipo']) === 'Editado')
    echo '<span class="label label-info">Editado</span>';
    elseif (remove_junk($supps['name_tipo']) === '')
    echo '<span class="label label-danger">*ERROR*</span>';
    elseif (remove_junk($supps['name_tipo']) === 'Error')
    echo '<span class="label label-danger">Error</span>';
    elseif (remove_junk($supps['name_tipo']) <> 'Otro')
    echo remove_junk($supps['name_tipo']);?>
  </td>
  <td class="text-center"> 
    <?php 
    if (remove_junk($supps['us_assign']) === '0')
    echo'<span class="label label-danger">Sin Asignar</span>';
    elseif (remove_junk($supps['us_assign']) <> '0')
    echo remove_junk($supps['usassign']);
    ?>
  </td>
  <td class="text-center">
    <div class="btn-group">
      <?php
      //<a href="report_solENVIMP?id=<X?php echo (int)$supps['id'];?X>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
      //  <img class="img-minbot" src=".\libs\css\img\W\printer.png">
      //</a>
      ?>
    <?php if($uaenc === '2'):?>
      <?php if(remove_junk($supps['us_assign']) <> '0'):?>
    <?php if(remove_junk($supps['solu_sup']) === '3'): // Mostrar Boton en Error Cuando es Admin?>
    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip">
    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
    </a>
    <?php elseif(remove_junk($supps['solu_sup']) === '2'): // Mostrar Boton en Proceso y Editadas Cuando es Admin?>
    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
    <?php elseif(remove_junk($supps['solu_sup']) <> '3'): // Mostrar Boton Abiertas y Editadas Cuando es Admin?>
    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
    <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
    <?php endif;?>
    <?php endif;?>
    <?php endif;?>

    <?php if(remove_junk($supps['us_assign']) === '0'):?>
    <a href="edit_support_assign?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
    <?php endif;?>
    </div>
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

<?php if($config['conf_support'] === '1'): //Configuracion Abierto?>
<?php // Soporte en Abiertas Usuarios ?>
    <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
          <div class="panel-headingop clearfix">
          <strong>
          <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Soportes Abiertas</span>
          </strong>
          <div class="pull-right">
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
          <a href="add_support" class="btn btn-primary">Agregar Soporte</a>
          <a href="1-report_support" class="btn btn-primary">Reporte</a>
        </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Tipo:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Prioridad:</th>
                <th class="text-center" style="width: 5%;">Advertencia:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 10%;">Asignado:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($suppop as $supps):?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tip']) === 'Relaciones Exteriores')
                    echo'<span class="label label-danger">Rel Exteriores</span>';
                    elseif (remove_junk($supps['name_tip']) <> 'Otros')
                    echo remove_junk($supps['name_tip']);
                    ?>
                  </td>           
                  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>               
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['prio_name']) === 'Urgente')
                    echo'<span class="label label-danger">Urgente</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Alta')
                    echo'<span class="label label-warning">Alta</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Normal')
                    echo '<span class="label label-success">Normal</span>';
                    elseif (remove_junk($supps['prio_name']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['prio_name']) === 'ERROR')
                    echo '<span class="label label-danger">ERROR</span>';
                    elseif (remove_junk($supps['prio_name']) <> 'Otro')
                    echo remove_junk($supps['prio_name']);;
                    ?>
                  </td>
                  <td class="text-center">
                    <?php 
                    if (dateofftime($supps['first_mov']) === $fecha)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_1)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_2)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (dateofftime($supps['first_mov']) <= $mascincodias)
                    echo'<span class="label label-danger">+7D</span>';
                    elseif (dateofftime($supps['first_mov']) <= $masdosdias)
                    echo'<span class="label label-warning">+3D</span>';
                    elseif (dateofftime($supps['first_mov']) <> 'Otro')
                    echo '<span class="label label-danger">**ERROR**</span>';
                    ?>
                  </td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tipo']) === 'Solucionado')
                    echo'<span class="label label-success">Solucionado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                    echo'<span class="label label-warning">En Proceso</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                    echo '<span class="label label-success">Abierto</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                    echo '<span class="label label-danger">Cerrado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Editado')
                    echo '<span class="label label-info">Editado</span>';
                    elseif (remove_junk($supps['name_tipo']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Error')
                    echo '<span class="label label-danger">Error</span>';
                    elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                    echo remove_junk($supps['name_tipo']);
                    ?>
                  </td>
                  <td class="text-center"> 
                  <?php if(remove_junk($supps['us_assign']) === $usfix): ?> 
                    <p class="meus"><?php echo remove_junk($supps['usassign']); ?><p>
                  <?php endif;?>

                  <?php if(remove_junk($supps['us_assign']) <> $usfix): ?> 
                  <p class="otherus"><?php echo remove_junk($supps['usassign']); ?><p>
                  <?php endif;?>
                  </td>
                  <td class="text-center">
                      <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\magni.png"></a>
                      <?php if($uaenc === '2'):?>
                      <?php if(remove_junk($supps['solu_sup']) === '3'): // Mostrar Boton en Error Cuando es Admin?>
                      <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                      <?php elseif(remove_junk($supps['solu_sup']) === '2'): // Mostrar Boton en Proceso y Editadas Cuando es Admin?>
                      <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                      <?php elseif(remove_junk($supps['solu_sup']) <> '3'): // Mostrar Boton Abiertas y Editadas Cuando es Admin?>
                      <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                      <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
                      <?php endif;?>
                      <?php endif;?>

                    </div>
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

<?php if($config['conf_support'] === '0'): //Configuracion Procesos?>
<div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingwarn clearfix">
        <strong>
          <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Soporte Pendientes (Seguimiento del Soporte)</span>
          </strong>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
              <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Tipo:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Prioridad:</th>
                <th class="text-center" style="width: 5%;">Advertencia:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($supppenus as $supps):?>
              <tr>
                <td class="text-center"> <?php echo count_id();?></td>
                <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
                <td class="text-center"> 
                <?php 
                if (remove_junk($supps['name_tip']) === 'Relaciones Exteriores')
                echo'<span class="label label-danger">Rel Exteriores</span>';
                elseif (remove_junk($supps['name_tip']) <> 'Otros')
                echo remove_junk($supps['name_tip']);
                ?></td>
                <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
                <td class="text-center"> 
                <?php 
                if (remove_junk($supps['prio_name']) === 'Urgente')
                echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($supps['prio_name']) === 'Alta')
                echo'<span class="label label-warning">Alta</span>';
                elseif (remove_junk($supps['prio_name']) === 'Normal')
                echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($supps['prio_name']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($supps['prio_name']) === 'ERROR')
                echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($supps['prio_name']) <> 'Otro')
                echo remove_junk($supps['prio_name']);;
                ?></td>
                <td class="text-center">
                  <?php 
                  if (dateofftime($supps['first_mov']) === $fecha)
                  echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($supps['first_mov']) === $fecha_1)
                  echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($supps['first_mov']) === $fecha_2)
                  echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($supps['first_mov']) === '')
                  echo '<span class="label label-danger">*ERROR*</span>';
                  elseif (dateofftime($supps['first_mov']) <= $mascincodias)
                  echo'<span class="label label-danger">+7D</span>';
                  elseif (dateofftime($supps['first_mov']) <= $masdosdias)
                  echo'<span class="label label-warning">+3D</span>';
                  elseif (dateofftime($supps['first_mov']) <> 'Otro')
                  echo '<span class="label label-danger">**ERROR**</span>';
                  ?>
                </td>
                <td class="text-center"> 
                <?php 
                  if (remove_junk($supps['name_tipo']) === 'Solucionado')
                  echo'<span class="label label-success">Solucionado</span>';
                  elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                  echo'<span class="label label-warning">En Proceso</span>';
                  elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                  echo '<span class="label label-success">Abierto</span>';
                  elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                  echo '<span class="label label-danger">Cerrado</span>';
                  elseif (remove_junk($supps['name_tipo']) === 'Editado')
                  echo '<span class="label label-info">Editado</span>';
                  elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                  echo '<span class="label label-danger">Revisar --></span>';
                  elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                  echo '<span class="label label-danger">*ERROR*</span>';
                  elseif (remove_junk($supps['name_tipo']) === 'Error')
                  echo '<span class="label label-danger">Error</span>';
                  elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                  echo remove_junk($supps['name_tipo']);
                ?>
                </td>
                <td class="text-center">
                  <div class="btn-group">
                    <?php
                    //<a href="report_solENVIMP?id=<X?php echo (int)$supps['id'];?X>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
                    //  <img class="img-minbot" src=".\libs\css\img\W\printer.png">
                    //</a>
                    ?>
                    <?php if($uaenc === '2'):?>
                    <?php if(remove_junk($supps['solu_sup']) === '3'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    
                    <?php elseif(remove_junk($supps['solu_sup']) === '2'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <?php endif;?>
                    <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
                    <?php endif;?>
                    <?php if($uaenc === '4'):?>
                    <?php if(remove_junk($supps['solu_sup']) === '3'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <?php elseif(remove_junk($supps['solu_sup']) === '2'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <?php endif;?>
                    <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
                    <?php endif;?>
                  
                  </div>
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

<?php if($config['conf_support'] === '1'): //Configuracion Proceso?>
<?php // Soporte en Proceso ?>
    <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingwarn clearfix">
        <strong>
            <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Soportes Pendientes</span>
          </strong>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Tipo:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Prioridad:</th>
                <th class="text-center" style="width: 5%;">Advertencia:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Asignado:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($supppen as $supps):?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tip']) === 'Relaciones Exteriores')
                    echo'<span class="label label-danger">Rel Exteriores</span>';
                    elseif (remove_junk($supps['name_tip']) <> 'Otros')
                    echo remove_junk($supps['name_tip']);
                    ?>
                  </td>
                  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['prio_name']) === 'Urgente')
                    echo'<span class="label label-danger">Urgente</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Alta')
                    echo'<span class="label label-warning">Alta</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Normal')
                    echo '<span class="label label-success">Normal</span>';
                    elseif (remove_junk($supps['prio_name']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['prio_name']) === 'ERROR')
                    echo '<span class="label label-danger">ERROR</span>';
                    elseif (remove_junk($supps['prio_name']) <> 'Otro')
                    echo remove_junk($supps['prio_name']);;
                    ?>
                  </td>
                  <td class="text-center">
                      <?php 
                    if (dateofftime($supps['first_mov']) === $fecha)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_1)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_2)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (dateofftime($supps['first_mov']) <= $mascincodias)
                    echo'<span class="label label-danger">+7D</span>';
                    elseif (dateofftime($supps['first_mov']) <= $masdosdias)
                    echo'<span class="label label-warning">+3D</span>';
                    elseif (dateofftime($supps['first_mov']) <> 'Otro')
                    echo '<span class="label label-danger">**ERROR**</span>';
                    ?>
                  </td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tipo']) === 'Solucionado')
                    echo'<span class="label label-success">Solucionado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                    echo'<span class="label label-warning">En Proceso</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                    echo '<span class="label label-success">Abierto</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                    echo '<span class="label label-danger">Cerrado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Editado')
                    echo '<span class="label label-info">Editado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">Revisar --></span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Error')
                    echo '<span class="label label-danger">Error</span>';
                    elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                    echo remove_junk($supps['name_tipo']);
                    ?>
                  </td>

                  <td class="text-center"> 
                  <?php if(remove_junk($supps['us_assign']) === $usfix): ?> 
                    <p class="meus"><?php echo remove_junk($supps['usassign']); ?><p>
                  <?php endif;?>

                  <?php if(remove_junk($supps['us_assign']) <> $usfix): ?> 
                  <p class="otherus"><?php echo remove_junk($supps['usassign']); ?><p>
                  <?php endif;?>
                  </td>

                  <td class="text-center">
                      <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\magni.png"></a>

                      <?php if($uaenc === '2'):?>
                        <?php if(remove_junk($supps['us_assign']) === $usfix): ?>       
                          <?php if(remove_junk($supps['solu_sup']) === '2'):?>
                          <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                          <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>

                          <?php elseif(remove_junk($supps['solu_sup']) <> '2'):?>
                          <a href="#" class="btn btn-danger btn-xs"  title="Error" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\Cancel.png"></a>
                          <?php endif;?>
                        <?php endif;?>
                      <?php endif;?>

                      <?php if(remove_junk($supps['us_assign']) <> $usfix): ?>       
                        <?php if(remove_junk($supps['solu_sup']) === '2'):?>
                        <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>

                        <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
                        <?php elseif(remove_junk($supps['solu_sup']) <> '2'):?>
                        <a href="#" class="btn btn-danger btn-xs"  title="Error" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\Cancel.png"></a>
                        <?php endif;?>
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

<?php if($config['conf_support'] === '0'): //Configuracion Error?>
<div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingerr clearfix">
        <strong>
            <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Soporte con Errores (Faltan Datos o no son Correctos)</span>
          </strong>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
              <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Tipo:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Prioridad:</th>
                <th class="text-center" style="width: 5%;">Advertencia:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($suppetcus as $supps):?>
              <tr>
                <td class="text-center"> <?php echo count_id();?></td>
                <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
                <td class="text-center"> 
                <?php 
                if (remove_junk($supps['name_tip']) === 'Relaciones Exteriores')
                echo'<span class="label label-danger">Rel Exteriores</span>';
                elseif (remove_junk($supps['name_tip']) <> 'Otros')
                echo remove_junk($supps['name_tip']);
                ?></td>
                <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
                <td class="text-center"> 
                <?php 
                if (remove_junk($supps['prio_name']) === 'Urgente')
                echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($supps['prio_name']) === 'Alta')
                echo'<span class="label label-warning">Alta</span>';
                elseif (remove_junk($supps['prio_name']) === 'Normal')
                echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($supps['prio_name']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($supps['prio_name']) === 'ERROR')
                echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($supps['prio_name']) <> 'Otro')
                echo remove_junk($supps['prio_name']);;
                ?></td>

                <td class="text-center">
                  <?php 
                if (dateofftime($supps['first_mov']) === $fecha)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($supps['first_mov']) === $fecha_1)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($supps['first_mov']) === $fecha_2)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($supps['first_mov']) === '')
                echo '<span class="label label-danger">**ERROR**</span>';
                elseif (dateofftime($supps['first_mov']) <= $mascincodias)
                echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($supps['first_mov']) <= $masdosdias)
                echo'<span class="label label-warning">+3D</span>';
                elseif (dateofftime($supps['first_mov']) <> 'Otro')
                echo '<span class="label label-danger">**ERROR**</span>';
                ?>
              </td>

              <td class="text-center"> 
                <?php 
                if (remove_junk($supps['name_tipo']) === 'Solucionado')
                echo'<span class="label label-success">Solucionado</span>';
                elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                echo'<span class="label label-warning">En Proceso</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                echo '<span class="label label-success">Abierto</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                echo '<span class="label label-danger">Cerrado</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Editado')
                echo '<span class="label label-info">Editado</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                echo '<span class="label label-danger">Revisar --></span>';
                elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Error')
                echo '<span class="label label-danger">Error</span>';
                elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                echo remove_junk($supps['name_tipo']);
                ?></td>

                <td class="text-center">
                  <div class="btn-group">
                    <?php
                    //<a href="report_solENVIMP?id=<X?php echo (int)$supps['id'];?X>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
                    //  <img class="img-minbot" src=".\libs\css\img\W\printer.png">
                    //</a>
                    ?>


                    <?php if($uaenc === '2'):?>
                    <?php if(remove_junk($supps['solu_sup']) === '3'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>

                    <?php elseif(remove_junk($supps['solu_sup']) === '2'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
                    <?php endif;?>
                    <?php endif;?>
                  </div>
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

  <?php if($config['conf_support'] === '1'): //Configuracion Error?>
    <?php // Soporte con Errores?>
    <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingerr clearfix">
        <strong>
            <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Soportes con Errores</span>
          </strong>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Tipo:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Prioridad:</th>
                <th class="text-center" style="width: 5%;">Advertencia:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Asignado:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($suppetc as $supps):?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tip']) === 'Relaciones Exteriores')
                    echo'<span class="label label-danger">Rel Exteriores</span>';
                    elseif (remove_junk($supps['name_tip']) <> 'Otros')
                    echo remove_junk($supps['name_tip']);
                    ?>
                  </td>
                  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['prio_name']) === 'Urgente')
                    echo'<span class="label label-danger">Urgente</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Alta')
                    echo'<span class="label label-warning">Alta</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Normal')
                    echo '<span class="label label-success">Normal</span>';
                    elseif (remove_junk($supps['prio_name']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['prio_name']) === 'ERROR')
                    echo '<span class="label label-danger">ERROR</span>';
                    elseif (remove_junk($supps['prio_name']) <> 'Otro')
                    echo remove_junk($supps['prio_name']);;
                    ?>
                  </td>
                  <td class="text-center">
                    <?php 
                    if (dateofftime($supps['first_mov']) === $fecha)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_1)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_2)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === '')
                    echo '<span class="label label-danger">**ERROR**</span>';
                    elseif (dateofftime($supps['first_mov']) <= $mascincodias)
                    echo'<span class="label label-danger">+7D</span>';
                    elseif (dateofftime($supps['first_mov']) <= $masdosdias)
                    echo'<span class="label label-warning">+3D</span>';
                    elseif (dateofftime($supps['first_mov']) <> 'Otro')
                    echo '<span class="label label-danger">**ERROR**</span>';
                    ?>
                  </td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tipo']) === 'Solucionado')
                    echo'<span class="label label-success">Solucionado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                    echo'<span class="label label-warning">En Proceso</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                    echo '<span class="label label-success">Abierto</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                    echo '<span class="label label-danger">Cerrado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Editado')
                    echo '<span class="label label-info">Editado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">Revisar --></span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Error')
                    echo '<span class="label label-danger">Error</span>';
                    elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                    echo remove_junk($supps['name_tipo']);
                    ?>
                  </td>
                  <?php 
                  //if (remove_junk($supps['us_assign']) === '0')
                  //echo'<span class="label label-danger">Sin Asignar</span>';
                  //elseif (remove_junk($supps['us_assign']) <> '0')
                  //echo remove_junk($supps['usassign']);
                  //?>
                  <td class="text-center"> 
                  <?php if(remove_junk($supps['us_assign']) === $usfix): ?> 
                    <p class="meus"><?php echo remove_junk($supps['usassign']); ?><p>
                  <?php endif;?>

                  <?php if(remove_junk($supps['us_assign']) <> $usfix): ?> 
                  <p class="otherus"><?php echo remove_junk($supps['usassign']); ?><p>
                  <?php endif;?>
                  </td>
                  <td class="text-center">
                      <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\magni.png"></a>

                      <?php if($uaenc === '2'):?>
                        <?php if(remove_junk($supps['us_assign']) === $usfix): ?>       
                          <?php if(remove_junk($supps['solu_sup']) === '3'):?>
                          <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip">
                          <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                          </a>

                          <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip">
                          <img class="img-minbot" src=".\libs\css\img\W\note.png">
                          </a>

                          <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
                          <a href="#" class="btn btn-danger btn-xs"  title="Error" data-toggle="tooltip">
                          <img class="img-minbot" src=".\libs\css\img\W\Cancel.png">
                          </a>
                          <?php endif;?>
                        <?php endif;?>
                      <?php endif;?>

                      <?php if(remove_junk($supps['us_assign']) <> $usfix): ?>       
                        <?php if(remove_junk($supps['solu_sup']) === '3'):?>
                        <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>

                        <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Contestar" data-toggle="tooltip">
                        <img class="img-minbot" src=".\libs\css\img\W\note.png">
                        </a>

                        <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
                        <a href="#" class="btn btn-danger btn-xs"  title="Error" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\Cancel.png"></a>
                        <?php endif;?>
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

  <?php // Soporte con Solucionadas o Cerradas?>
  <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingsolu clearfix">
        <strong>
            <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Soporte Solucionadas o Cerradas 10 Ultimas</span>
          </strong>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Usuario Atendio:</th>
                <th class="text-center" style="width: 1%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($suppsol as $supps):?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
                  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tipo']) === 'Solucionado')
                    echo'<span class="label label-success">Solucionado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                    echo'<span class="label label-warning">En Proceso</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                    echo '<span class="label label-success">Abierto</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                    echo '<span class="label label-danger">Cerrado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Editado')
                    echo '<span class="label label-info">Editado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">Revisar --></span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Error')
                    echo '<span class="label label-danger">Error</span>';
                    elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                    echo remove_junk($supps['name_tipo']);
                    ?>
                  </td>
                  <td class="text-center"> 
                  <?php if(remove_junk($supps['us_assign']) === $usfix): ?> 
                    <p class="meus"><?php echo remove_junk($supps['usassign']); ?><p>
                  <?php endif;?>
                  <?php if(remove_junk($supps['us_assign']) <> $usfix): ?> 
                  <p class="otherus"><?php echo remove_junk($supps['usassign']); ?><p>
                  <?php endif;?>
                  </td>
                  <td class="text-center">
                      <?php
                      //<a href="report_solENVIMP?id=<X?php echo (int)$supps['id'];?X>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
                      //  <img class="img-minbot" src=".\libs\css\img\W\printer.png">
                      //</a>
                      ?>
                      <?php if($uaenc === '2'):?>
                      <?php if(remove_junk($supps['solu_sup']) === '4'): //Mostrar Lupa en Solucionadas?>
                        <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\magni.png"></a>
                      <?php endif;?>

                      <?php if(remove_junk($supps['solu_sup']) === '5'): //Mostrar Lupa en Cerradas?>
                      <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\magni.png"></a>
                      
                      <?php endif;?>
                      <?php endif;?>

                      <?php if ($nomostrar === '1'): //No Mostrar?> 
                      <?php if(remove_junk($supps['us_assign']) <> $usfix): ?>       
                        <?php if(remove_junk($supps['solu_sup']) === '4'):?>
                        <a href="#" class="btn btn-danger btn-xs"  title="Otro Usuario" data-toggle="tooltip">
                        <img class="img-minbot" src=".\libs\css\img\W\Cancel.png">
                        </a>
                        <?php endif;?>
                      <?php endif;?>
                      <?php endif;?>

                      <?php if((read_date_24h($supps['last_mov'])) > $fecha_mod):?>
                      <?php if(remove_junk($supps['us_assign']) === $usfix): ?>  
                      <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\note.png">
                      </a>
                      <?php endif;?>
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
    </div>
<?php endif; //Nivel Encargado 2 Fin?>

<?php if($uaenc === '4'): //Nivel Soporte 4?>
  <?php //Soporte Abiertas?>  
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingop clearfix">
        <strong>
            <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Soporte Abiertas (Entrantes)</span>
          </strong>
         <div class="pull-right">
         <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
         <a href="add_support" class="btn btn-primary">Agregar Soporte</a>
         <a href="1-report_support" class="btn btn-primary">Reporte</a>
         </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
              <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Tipo:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Prioridad:</th>
                <th class="text-center" style="width: 5%;">Advertencia:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Asignado:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($suppopus as $supps):?>
              <tr>
                <td class="text-center"> <?php echo count_id();?></td>
                <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
                <td class="text-center"> 
                <?php 
                if (remove_junk($supps['name_tip']) === 'Relaciones Exteriores')
                echo'<span class="label label-danger">Rel Exteriores</span>';
                elseif (remove_junk($supps['name_tip']) <> 'Otros')
                echo remove_junk($supps['name_tip']);
                ?></td>
                <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
                
                <td class="text-center"> 
                <?php 
                if (remove_junk($supps['prio_name']) === 'Urgente')
                echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($supps['prio_name']) === 'Alta')
                echo'<span class="label label-warning">Alta</span>';
                elseif (remove_junk($supps['prio_name']) === 'Normal')
                echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($supps['prio_name']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($supps['prio_name']) === 'ERROR')
                echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($supps['prio_name']) <> 'Otro')
                echo remove_junk($supps['prio_name']);;
                ?></td>

                <td class="text-center">
                  <?php 
                if (dateofftime($supps['first_mov']) === $fecha)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($supps['first_mov']) === $fecha_1)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($supps['first_mov']) === $fecha_2)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($supps['first_mov']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($supps['first_mov']) <= $mascincodias)
                echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($supps['first_mov']) <= $masdosdias)
                echo'<span class="label label-warning">+3D</span>';
                elseif (dateofftime($supps['first_mov']) <> 'Otro')
                echo '<span class="label label-danger">**ERROR**</span>';
                ?>
              </td>

              <td class="text-center"> 
                <?php 
                if (remove_junk($supps['name_tipo']) === 'Solucionado')
                echo'<span class="label label-success">Solucionado</span>';
                elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                echo'<span class="label label-warning">En Proceso</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                echo '<span class="label label-success">Abierto</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                echo '<span class="label label-danger">Cerrado</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Editado')
                echo '<span class="label label-info">Editado</span>';
                elseif (remove_junk($supps['name_tipo']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Error')
                echo '<span class="label label-danger">Error</span>';
                elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                echo remove_junk($supps['name_tipo']);
                ?></td>
                <td class="text-center"> <?php echo remove_junk($supps['usassign']); ?></td>
                <td class="text-center">
                  <div class="btn-group">
                    <?php
                    //<a href="report_solENVIMP?id=<X?php echo (int)$supps['id'];?X>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
                    //  <img class="img-minbot" src=".\libs\css\img\W\printer.png">
                    //</a>
                    ?>

                    <?php if($uaenc === '4'):?>
                    <?php if(remove_junk($supps['us_assign']) <> '0'):?>
                    <?php if(remove_junk($supps['solu_sup']) === '3'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>

                    <?php elseif(remove_junk($supps['solu_sup']) === '2'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>

                    <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
                    <?php endif;?>
                    <?php endif;?>

                    <?php if(remove_junk($supps['us_assign']) === '0'):?>
                      <a href="edit_support_assign?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                    <?php endif;?>

                    <?php endif;?>
                   
                  </div>
                </td>
              </tr>
             <?php endforeach; ?>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  <?php //Soporte Abiertas Fin?>

  <?php if($uaenc === '0'): //No Mostrar?>
    <?php // Soporte Todos
    /*<div class="col-md-12">
      <div class="panel panel-default">
          <div class="panel-heading clearfix">
          <strong>
            <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Soportes Pendientes</span>
          </strong> 
          <div class="pull-right">
         </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Municipio:</th>
                <th class="text-center" style="width: 5%;">Officialia:</th>
                <th class="text-center" style="width: 5%;">Tipo:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Prioridad:</th>
                <th class="text-center" style="width: 5%;">Advertencia:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 10%;">Asignado:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($supp as $supps):?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['munic']); ?></td>
                  <td class="text-center">
                    <?php 
                    if (remove_junk($supps['ofi_sup']) === '0')
                    echo'<span class="label label-Info">Pabellón</span>';
                    elseif (remove_junk($supps['ofi_sup']) <> '0')
                    echo remove_junk($supps['ofi_sup']);
                    ?>
                  </td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tip']) === 'Relaciones Exteriores')
                    echo'<span class="label label-danger">Rel Exteriores</span>';
                    elseif (remove_junk($supps['name_tip']) <> 'Otros')
                    echo remove_junk($supps['name_tip']);
                    ?>
                  </td>           
                  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>               
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['prio_name']) === 'Urgente')
                    echo'<span class="label label-danger">Urgente</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Alta')
                    echo'<span class="label label-warning">Alta</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Normal')
                    echo '<span class="label label-success">Normal</span>';
                    elseif (remove_junk($supps['prio_name']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['prio_name']) === 'ERROR')
                    echo '<span class="label label-danger">ERROR</span>';
                    elseif (remove_junk($supps['prio_name']) <> 'Otro')
                    echo remove_junk($supps['prio_name']);;
                    ?>
                  </td>
                  <td class="text-center">
                    <?php 
                    if (dateofftime($supps['first_mov']) === $fecha)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_1)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_2)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (dateofftime($supps['first_mov']) <= $mascincodias)
                    echo'<span class="label label-danger">+7D</span>';
                    elseif (dateofftime($supps['first_mov']) <= $masdosdias)
                    echo'<span class="label label-warning">+3D</span>';
                    elseif (dateofftime($supps['first_mov']) <> 'Otro')
                    echo '<span class="label label-danger">**ERROR**</span>';
                    ?>
                  </td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tipo']) === 'Solucionado')
                    echo'<span class="label label-success">Solucionado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                    echo'<span class="label label-warning">En Proceso</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                    echo '<span class="label label-success">Abierto</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                    echo '<span class="label label-danger">Cerrado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Editado')
                    echo '<span class="label label-info">Editado</span>';
                    elseif (remove_junk($supps['name_tipo']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Error')
                    echo '<span class="label label-danger">Error</span>';
                    elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                    echo remove_junk($supps['name_tipo']);
                    ?>
                  </td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['us_assign']) === '0')
                    echo'<span class="label label-danger">Sin Asignar</span>';
                    elseif (remove_junk($supps['us_assign']) <> '0')
                    echo remove_junk($supps['usassign']);
                    ?>
                  </td>
                  <td class="text-center" <?php //Funcion de Botones?>>
                    <div class="btn-group" <?php //Funcion de Botones?>>
                      <?php if($uaenc === '4'):?>
                          <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                          <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                          </a>
                      <?php endif;?>
                      
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    */
    ?>
  <?php endif;?>

  <?php //Soporte Pendiente?>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingwarn clearfix">
        <strong>
            <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Soporte Pendientes (Seguimiento del Soporte)</span>
          </strong>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
              <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Tipo:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Prioridad:</th>
                <th class="text-center" style="width: 5%;">Advertencia:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($supppenus as $supps):?>
              <tr>
                <td class="text-center"> <?php echo count_id();?></td>
                <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
                <td class="text-center"> 
                <?php 
                if (remove_junk($supps['name_tip']) === 'Relaciones Exteriores')
                echo'<span class="label label-danger">Rel Exteriores</span>';
                elseif (remove_junk($supps['name_tip']) <> 'Otros')
                echo remove_junk($supps['name_tip']);
                ?></td>

                
                
                <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
                
                <td class="text-center"> 
                <?php 
                if (remove_junk($supps['prio_name']) === 'Urgente')
                echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($supps['prio_name']) === 'Alta')
                echo'<span class="label label-warning">Alta</span>';
                elseif (remove_junk($supps['prio_name']) === 'Normal')
                echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($supps['prio_name']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($supps['prio_name']) === 'ERROR')
                echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($supps['prio_name']) <> 'Otro')
                echo remove_junk($supps['prio_name']);;
                ?></td>

                <td class="text-center">
                  <?php 
                if (dateofftime($supps['first_mov']) === $fecha)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($supps['first_mov']) === $fecha_1)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($supps['first_mov']) === $fecha_2)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($supps['first_mov']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($supps['first_mov']) <= $mascincodias)
                echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($supps['first_mov']) <= $masdosdias)
                echo'<span class="label label-warning">+3D</span>';
                elseif (dateofftime($supps['first_mov']) <> 'Otro')
                echo '<span class="label label-danger">**ERROR**</span>';
                ?>
              </td>

              <td class="text-center"> 
                <?php 
                if (remove_junk($supps['name_tipo']) === 'Solucionado')
                echo'<span class="label label-success">Solucionado</span>';
                elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                echo'<span class="label label-warning">En Proceso</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                echo '<span class="label label-success">Abierto</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                echo '<span class="label label-danger">Cerrado</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Editado')
                echo '<span class="label label-info">Editado</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                echo '<span class="label label-danger">Revisar --></span>';
                elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Error')
                echo '<span class="label label-danger">Error</span>';
                elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                echo remove_junk($supps['name_tipo']);
                ?></td>

                <td class="text-center">
                  <div class="btn-group">
                    <?php
                    //<a href="report_solENVIMP?id=<X?php echo (int)$supps['id'];?X>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
                    //  <img class="img-minbot" src=".\libs\css\img\W\printer.png">
                    //</a>
                    ?>


                    <?php if($uaenc === '1'):?>
                    <?php if(remove_junk($supps['solu_sup']) === '3'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <?php elseif(remove_junk($supps['solu_sup']) === '2'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
                    <?php endif;?>
                    <?php endif;?>
                    <?php if($uaenc === '4'):?>
                    <?php if(remove_junk($supps['solu_sup']) === '3'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <?php elseif(remove_junk($supps['solu_sup']) === '2'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
                    <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <?php endif;?>
                    <?php endif;?>
                   
                  </div>
                </td>
              </tr>
             <?php endforeach; ?>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  <?php //Soporte Pendiente Fin?>

  <?php //Soporte Error?>  
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingerr clearfix">
        <strong>
            <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Soporte con Errores (Faltan Datos o no son Correctos)</span>
          </strong>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
              <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Tipo:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Prioridad:</th>
                <th class="text-center" style="width: 5%;">Advertencia:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($suppetcus as $supps):?>
              <tr>
                <td class="text-center"> <?php echo count_id();?></td>
                <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
                <td class="text-center"> 
                <?php 
                if (remove_junk($supps['name_tip']) === 'Relaciones Exteriores')
                echo'<span class="label label-danger">Rel Exteriores</span>';
                elseif (remove_junk($supps['name_tip']) <> 'Otros')
                echo remove_junk($supps['name_tip']);
                ?></td>

                
                
                <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
                
                <td class="text-center"> 
                <?php 
                if (remove_junk($supps['prio_name']) === 'Urgente')
                echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($supps['prio_name']) === 'Alta')
                echo'<span class="label label-warning">Alta</span>';
                elseif (remove_junk($supps['prio_name']) === 'Normal')
                echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($supps['prio_name']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($supps['prio_name']) === 'ERROR')
                echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($supps['prio_name']) <> 'Otro')
                echo remove_junk($supps['prio_name']);;
                ?></td>

                <td class="text-center">
                  <?php 
                if (dateofftime($supps['first_mov']) === $fecha)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($supps['first_mov']) === $fecha_1)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($supps['first_mov']) === $fecha_2)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($supps['first_mov']) === '')
                echo '<span class="label label-danger">**ERROR**</span>';
                elseif (dateofftime($supps['first_mov']) <= $mascincodias)
                echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($supps['first_mov']) <= $masdosdias)
                echo'<span class="label label-warning">+3D</span>';
                elseif (dateofftime($supps['first_mov']) <> 'Otro')
                echo '<span class="label label-danger">**ERROR**</span>';
                ?>
              </td>

              <td class="text-center"> 
                <?php 
                if (remove_junk($supps['name_tipo']) === 'Solucionado')
                echo'<span class="label label-success">Solucionado</span>';
                elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                echo'<span class="label label-warning">En Proceso</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                echo '<span class="label label-success">Abierto</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                echo '<span class="label label-danger">Cerrado</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Editado')
                echo '<span class="label label-info">Editado</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                echo '<span class="label label-danger">Revisar --></span>';
                elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Error')
                echo '<span class="label label-danger">Error</span>';
                elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                echo remove_junk($supps['name_tipo']);
                ?></td>

                <td class="text-center">
                  <div class="btn-group">
                     <?php
                    //<a href="report_solENVIMP?id=<X?php echo (int)$supps['id'];?X>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
                    //  <img class="img-minbot" src=".\libs\css\img\W\printer.png">
                    //</a>
                    ?>


                    <?php if($uaenc === '1'):?>
                    <?php if(remove_junk($supps['solu_sup']) === '3'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>

                    <?php elseif(remove_junk($supps['solu_sup']) === '2'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>

                    <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
                    <?php endif;?>
                    <?php endif;?>

                    <?php if($uaenc === '4'):?>
                    <?php if(remove_junk($supps['solu_sup']) === '3'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                    <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>

                    <?php elseif(remove_junk($supps['solu_sup']) === '2'):?>
                    <a href="view_solicitud?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Ver" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                    </a>
                    <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
                    <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    
                    </a>
                    <?php endif;?>
                    <?php endif;?>
                   
                  </div>
                </td>
              </tr>
             <?php endforeach; ?>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  <?php //Soporte Error Fin?>
    
  <?php //Soporte Solucionado?>  
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingsolu clearfix">
        <strong>
            <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Soporte Solucionadas o Cerradas 10 Ultimas (Todos del Equipo)</span>
          </strong>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Atendio:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($suppsolus as $supps):?>
              <tr>
                <td class="text-center"> <?php echo count_id();?></td>
                <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
                <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>

              <td class="text-center"> 
                <?php 
                if (remove_junk($supps['name_tipo']) === 'Solucionado')
                echo'<span class="label label-success">Solucionado</span>';
                elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                echo'<span class="label label-warning">En Proceso</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                echo '<span class="label label-success">Abierto</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                echo '<span class="label label-danger">Cerrado</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Editado')
                echo '<span class="label label-info">Editado</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                echo '<span class="label label-danger">Revisar --></span>';
                elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($supps['name_tipo']) === 'Error')
                echo '<span class="label label-danger">Error</span>';
                elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                echo remove_junk($supps['name_tipo']);
                ?></td>

                <td class="text-center"> <?php echo remove_junk($supps['usatend']); ?></td>

                <td class="text-center">
                  <div class="btn-group">
                    <?php
                    //<a href="report_solENVIMP?id=<X?php echo (int)$supps['id'];?X>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
                    //  <img class="img-minbot" src=".\libs\css\img\W\printer.png">
                    //</a>
                    ?>


                    <?php if($uaenc === '1'):?>
                    <?php if(remove_junk($supps['solu_sup']) === '4'): //Mostrar Lupa en Solucionadas?>
                      <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                    </a>
                    <?php endif;?>

                    <?php if(remove_junk($supps['solu_sup']) === '5'): //Mostrar Lupa en Cerradas?>
                      <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                    </a>
                    <?php endif;?>
                    <?php endif;?>


                    <?php if($uaenc === '4'): //Nivel Soporte?>
                      <?php if(remove_junk($supps['solu_sup']) === '4'): //Mostrar Lupa en Solucionadas?>
                      <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                    </a>
                    <?php endif;?>

                    <?php if(remove_junk($supps['solu_sup']) === '5'): //Mostrar Lupa en Cerradas?>
                      <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                    </a>
                    <?php endif;?>
                    <?php endif;?>
                   
                  </div>
                </td>
              </tr>
             <?php endforeach; ?>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  <?php //Soporte Solucionado Fin?>
  </div>

<?php endif; //Nivel Soporte 4 Fin?>

<?php if($uaenc === '5'): //Nivel Operador 5?>
  <?php // Soporte en Conteo ?>
    <div class="col-md-12">
      <div class="panel panel-default">
          <div class="panel-headingop clearfix">
          <strong>
            <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Total de Soportes</span>
          </strong>
          <div class="pull-right">
         </div>
        </div>
        <div class="panel-body">

          <table class="table table-bordered table-striped" >
            <thead>
            <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Nombre:</th>
                <th class="text-center" style="width: 5%;">Tipo Solicitud:</th>
                <th class="text-center" style="width: 5%;">Numero:</th>
              </tr>
            </thead>
            <tbody>
                <?php foreach ($countglob as $cotg):?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($cotg['uscount']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($cotg['tipsol']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($cotg['COUNT(*)']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php // Soporte en Conteo Fin?>  
    
  <?php // Soporte en Abiertas ?>
    <div class="col-md-12">
      <div class="panel panel-default">
          <div class="panel-headingop clearfix">
          <strong>
            <img class="img-tittle" src=".\libs\css\img\B\note.png">
            <span>Soportes Abiertas</span>
          </strong>
          <div class="pull-right">
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
           <a href="add_support" class="btn btn-primary">Agregar Soporte</a>
           <a href="1-report_support" class="btn btn-primary">Reporte</a>
         </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Tipo:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Prioridad:</th>
                <th class="text-center" style="width: 5%;">Advertencia:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 10%;">Asignado:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($suppop as $supps):?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td> 
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tip']) === 'Relaciones Exteriores')
                    echo'<span class="label label-danger">Rel Exteriores</span>';
                    elseif (remove_junk($supps['name_tip']) <> 'Otros')
                    echo remove_junk($supps['name_tip']);
                    ?>
                  </td>           
                  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>               
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['prio_name']) === 'Urgente')
                    echo'<span class="label label-danger">Urgente</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Alta')
                    echo'<span class="label label-warning">Alta</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Normal')
                    echo '<span class="label label-success">Normal</span>';
                    elseif (remove_junk($supps['prio_name']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['prio_name']) === 'ERROR')
                    echo '<span class="label label-danger">ERROR</span>';
                    elseif (remove_junk($supps['prio_name']) <> 'Otro')
                    echo remove_junk($supps['prio_name']);;
                    ?>
                  </td>
                  <td class="text-center">
                    <?php 
                    if (dateofftime($supps['first_mov']) === $fecha)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_1)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_2)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (dateofftime($supps['first_mov']) <= $mascincodias)
                    echo'<span class="label label-danger">+7D</span>';
                    elseif (dateofftime($supps['first_mov']) <= $masdosdias)
                    echo'<span class="label label-warning">+3D</span>';
                    elseif (dateofftime($supps['first_mov']) <> 'Otro')
                    echo '<span class="label label-danger">**ERROR**</span>';
                    ?>
                  </td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tipo']) === 'Solucionado')
                    echo'<span class="label label-success">Solucionado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                    echo'<span class="label label-warning">En Proceso</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                    echo '<span class="label label-success">Abierto</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                    echo '<span class="label label-danger">Cerrado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Editado')
                    echo '<span class="label label-info">Editado</span>';
                    elseif (remove_junk($supps['name_tipo']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Error')
                    echo '<span class="label label-danger">Error</span>';
                    elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                    echo remove_junk($supps['name_tipo']);
                    ?>
                  </td>
                  <td class="text-center"> 
                    <?php if(remove_junk($supps['us_assign']) === $usfix): ?> 
                      <p class="meus"><?php echo remove_junk($supps['usassign']); ?><p>
                    <?php endif;?>

                    <?php if(remove_junk($supps['us_assign']) <> $usfix): ?> 
                    <p class="otherus"><?php echo remove_junk($supps['usassign']); ?><p>
                    <?php endif;?>
                  </td>

                  <?php // Botones en Soporte Abierto Operador?>
                  
                  <td class="text-center" >
                      <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\magni.png"></a>
                      <?php if($uaenc === '5'):?>
                        <?php if(remove_junk($supps['us_assign']) <> '0'):?>
                        <?php if(remove_junk($supps['solu_sup']) === '3'): // Mostrar Boton en Error Cuando es Admin?>
                        <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                        <?php elseif(remove_junk($supps['solu_sup']) === '2'): // Mostrar Boton en Proceso y Editadas Cuando es Admin?>
                        <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                        <?php elseif(remove_junk($supps['solu_sup']) <> '3'): // Mostrar Boton Abiertas y Editadas Cuando es Admin?>
                        <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>
                        <?php if(remove_junk($supps['us_assign']) === $usfix): ?> 
                        <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
                        <?php endif;?>
                        <?php endif;?>
                        <?php endif;?>
                      <?php endif;?>


                      <?php if(remove_junk($supps['us_assign']) === '0'):?>
                      <a href="edit_support_assign?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                    <?php endif;?>

                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php // Soporte en Abiertas Fin?>

  <?php // Soporte en Proceso ?>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingwarn clearfix">
        <strong>
            <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Soportes Pendientes</span>
          </strong>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Tipo:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Prioridad:</th>
                <th class="text-center" style="width: 5%;">Advertencia:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Asignado:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($supppen as $supps):?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tip']) === 'Relaciones Exteriores')
                    echo'<span class="label label-danger">Rel Exteriores</span>';
                    elseif (remove_junk($supps['name_tip']) <> 'Otros')
                    echo remove_junk($supps['name_tip']);
                    ?>
                  </td>
                  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['prio_name']) === 'Urgente')
                    echo'<span class="label label-danger">Urgente</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Alta')
                    echo'<span class="label label-warning">Alta</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Normal')
                    echo '<span class="label label-success">Normal</span>';
                    elseif (remove_junk($supps['prio_name']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['prio_name']) === 'ERROR')
                    echo '<span class="label label-danger">ERROR</span>';
                    elseif (remove_junk($supps['prio_name']) <> 'Otro')
                    echo remove_junk($supps['prio_name']);;
                    ?>
                  </td>
                  <td class="text-center">
                      <?php 
                    if (dateofftime($supps['first_mov']) === $fecha)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_1)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_2)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (dateofftime($supps['first_mov']) <= $mascincodias)
                    echo'<span class="label label-danger">+7D</span>';
                    elseif (dateofftime($supps['first_mov']) <= $masdosdias)
                    echo'<span class="label label-warning">+3D</span>';
                    elseif (dateofftime($supps['first_mov']) <> 'Otro')
                    echo '<span class="label label-danger">**ERROR**</span>';
                    ?>
                  </td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tipo']) === 'Solucionado')
                    echo'<span class="label label-success">Solucionado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                    echo'<span class="label label-warning">En Proceso</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                    echo '<span class="label label-success">Abierto</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                    echo '<span class="label label-danger">Cerrado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Editado')
                    echo '<span class="label label-info">Editado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">Revisar --></span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Error')
                    echo '<span class="label label-danger">Error</span>';
                    elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                    echo remove_junk($supps['name_tipo']);
                    ?>
                  </td>

                  <td class="text-center"> 
                  <?php if(remove_junk($supps['us_assign']) === $usfix): ?> 
                    <p class="meus"><?php echo remove_junk($supps['usassign']); ?><p>
                  <?php endif;?>

                  <?php if(remove_junk($supps['us_assign']) <> $usfix): ?> 
                  <p class="otherus"><?php echo remove_junk($supps['usassign']); ?><p>
                  <?php endif;?>
                  </td>

                  <td class="text-center">
                      <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\magni.png"></a>

                      <?php if($uaenc === '5'):?>
                        <?php if(remove_junk($supps['us_assign']) === $usfix): ?>       
                          <?php if(remove_junk($supps['solu_sup']) === '2'):?>
                          <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                          <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                          </a>

                          <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip">
                          <img class="img-minbot" src=".\libs\css\img\W\note.png">
                          </a>

                          <?php elseif(remove_junk($supps['solu_sup']) <> '2'):?>
                          <a href="#" class="btn btn-danger btn-xs"  title="Error" data-toggle="tooltip">
                          <img class="img-minbot" src=".\libs\css\img\W\Cancel.png">
                          </a>
                          <?php endif;?>
                        <?php endif;?>
                      <?php endif;?>

                      <?php if(remove_junk($supps['us_assign']) <> $usfix): ?>       
                        <?php if(remove_junk($supps['solu_sup']) === '2'):?>
                        <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>

                        <?php if(remove_junk($supps['us_assign']) === $usfix): ?> 
                        <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Contestar" data-toggle="tooltip">
                        <img class="img-minbot" src=".\libs\css\img\W\note.png">
                        </a>
                        <?php endif;?>

                        <?php elseif(remove_junk($supps['solu_sup']) <> '2'):?>
                        <a href="#" class="btn btn-danger btn-xs"  title="Error" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\Cancel.png"></a>
                        <?php endif;?>
                      <?php endif;?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php // Soporte en Proceso Fin?>

  <?php // Soporte con Errores?>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingerr clearfix">
        <strong>
            <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Soportes con Errores</span>
          </strong>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Tipo:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Prioridad:</th>
                <th class="text-center" style="width: 5%;">Advertencia:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Asignado:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($suppetc as $supps):?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tip']) === 'Relaciones Exteriores')
                    echo'<span class="label label-danger">Rel Exteriores</span>';
                    elseif (remove_junk($supps['name_tip']) <> 'Otros')
                    echo remove_junk($supps['name_tip']);
                    ?>
                  </td>
                  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['prio_name']) === 'Urgente')
                    echo'<span class="label label-danger">Urgente</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Alta')
                    echo'<span class="label label-warning">Alta</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Normal')
                    echo '<span class="label label-success">Normal</span>';
                    elseif (remove_junk($supps['prio_name']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['prio_name']) === 'ERROR')
                    echo '<span class="label label-danger">ERROR</span>';
                    elseif (remove_junk($supps['prio_name']) <> 'Otro')
                    echo remove_junk($supps['prio_name']);;
                    ?>
                  </td>
                  <td class="text-center">
                    <?php 
                    if (dateofftime($supps['first_mov']) === $fecha)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_1)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_2)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === '')
                    echo '<span class="label label-danger">**ERROR**</span>';
                    elseif (dateofftime($supps['first_mov']) <= $mascincodias)
                    echo'<span class="label label-danger">+7D</span>';
                    elseif (dateofftime($supps['first_mov']) <= $masdosdias)
                    echo'<span class="label label-warning">+3D</span>';
                    elseif (dateofftime($supps['first_mov']) <> 'Otro')
                    echo '<span class="label label-danger">**ERROR**</span>';
                    ?>
                  </td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tipo']) === 'Solucionado')
                    echo'<span class="label label-success">Solucionado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                    echo'<span class="label label-warning">En Proceso</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                    echo '<span class="label label-success">Abierto</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                    echo '<span class="label label-danger">Cerrado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Editado')
                    echo '<span class="label label-info">Editado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">Revisar --></span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Error')
                    echo '<span class="label label-danger">Error</span>';
                    elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                    echo remove_junk($supps['name_tipo']);
                    ?>
                  </td>

                 
                  <?php 
                  //if (remove_junk($supps['us_assign']) === '0')
                  //echo'<span class="label label-danger">Sin Asignar</span>';
                  //elseif (remove_junk($supps['us_assign']) <> '0')
                  //echo remove_junk($supps['usassign']);
                  //?>


                  <td class="text-center"> 
                  <?php if(remove_junk($supps['us_assign']) === $usfix): ?> 
                    <p class="meus"><?php echo remove_junk($supps['usatend']); ?><p>
                  <?php endif;?>

                  <?php if(remove_junk($supps['us_assign']) <> $usfix): ?> 
                  <p class="otherus"><?php echo remove_junk($supps['usatend']); ?><p>
                  <?php endif;?>
                  </td>


                  <td class="text-center">
                      <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\magni.png"></a>

                      <?php if($uaenc === '5'):?>
                        <?php if(remove_junk($supps['us_assign']) === $usfix): ?>       
                          <?php if(remove_junk($supps['solu_sup']) === '3'):?>
                          <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip">
                          <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                          </a>

                          <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip">
                          <img class="img-minbot" src=".\libs\css\img\W\note.png">
                          </a>

                          <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
                          <a href="#" class="btn btn-danger btn-xs"  title="Error" data-toggle="tooltip">
                          <img class="img-minbot" src=".\libs\css\img\W\Cancel.png">
                          </a>
                          <?php endif;?>
                        <?php endif;?>
                      <?php endif;?>

                      <?php if(remove_junk($supps['us_assign']) <> $usfix): ?>       
                        <?php if(remove_junk($supps['solu_sup']) === '3'):?>
                        <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>

                        <?php if(remove_junk($supps['us_assign']) === $usfix): ?> 
                        <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Contestar" data-toggle="tooltip">
                        <img class="img-minbot" src=".\libs\css\img\W\note.png">
                        </a>
                        <?php endif;?>

                        <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
                        <a href="#" class="btn btn-danger btn-xs"  title="Error" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\Cancel.png"></a>
                        <?php endif;?>
                      <?php endif;?>

                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php // Soporte con Errores Fin?>

  <?php // Soporte con Solucionadas o Cerradas?>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingsolu clearfix">
        <strong>
            <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Soporte Solucionadas o Cerradas 10 Ultimas</span>
          </strong>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Usuario Atendio:</th>
                <th class="text-center" style="width: 1%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($suppsol as $supps):?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
                  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tipo']) === 'Solucionado')
                    echo'<span class="label label-success">Solucionado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                    echo'<span class="label label-warning">En Proceso</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                    echo '<span class="label label-success">Abierto</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                    echo '<span class="label label-danger">Cerrado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Editado')
                    echo '<span class="label label-info">Editado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">Revisar --></span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Error')
                    echo '<span class="label label-danger">Error</span>';
                    elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                    echo remove_junk($supps['name_tipo']);
                    ?>
                  </td>

                  <td class="text-center"> 
                  <?php if(remove_junk($supps['us_assign']) === $usfix): ?> 
                    <p class="meus"><?php echo remove_junk($supps['usatend']); ?><p>
                  <?php endif;?>

                  <?php if(remove_junk($supps['us_assign']) <> $usfix): ?> 
                  <p class="otherus"><?php echo remove_junk($supps['usatend']); ?><p>
                  <?php endif;?>
                  </td>

                  <td class="text-center">
                      <?php
                      //<a href="report_solENVIMP?id=<X?php echo (int)$supps['id'];?X>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
                      //  <img class="img-minbot" src=".\libs\css\img\W\printer.png">
                      //</a>
                      ?>
                      <?php if($uaenc === '5'):?>
                      <?php if(remove_junk($supps['solu_sup']) === '4'): //Mostrar Lupa en Solucionadas?>
                        <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\magni.png"></a>
                      <?php endif;?>

                      <?php if(remove_junk($supps['solu_sup']) === '5'): //Mostrar Lupa en Cerradas?>
                      <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\magni.png"></a>
                      <?php endif;?>
                      <?php endif;?>

                      <?php if ($nomostrar === '1'): //No Mostrar?> 
                      <?php if(remove_junk($supps['us_assign']) <> $usfix): ?>       
                        <?php if(remove_junk($supps['solu_sup']) === '4'):?>
                        <a href="#" class="btn btn-danger btn-xs"  title="Otro Usuario" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\Cancel.png"></a>
                        <?php endif;?>
                      <?php endif;?>
                      <?php endif;?>

                      <?php if((read_date_24h($supps['last_mov'])) > $fecha_mod):?>
                      <?php if(remove_junk($supps['us_assign']) === $usfix): ?>  
                      <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
                      <?php endif;?>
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
  <?php // Soporte con Solucionadas o Cerradas Fin?>

<?php endif; //Nivel Operador 5 Fin?>

<?php if($uaenc === '6'): //Nivel Supervisor 6?>
  <?php // Soporte en Abiertas ?>
    <div class="col-md-12">
      <div class="panel panel-default">
          <div class="panel-headingop clearfix">
          <strong>
            <span class="glyphicon-panel glyphicon-list-alt"></span>
            <span>Soportes Abiertas</span>
          </strong>
          <div class="pull-right">
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
          <a href="add_support" class="btn btn-primary">Agregar Soporte</a>
          <a href="1-report_support" class="btn btn-primary">Reporte</a>
         </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Tipo:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Prioridad:</th>
                <th class="text-center" style="width: 5%;">Advertencia:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 10%;">Asignado:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($suppop as $supps):?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tip']) === 'Relaciones Exteriores')
                    echo'<span class="label label-danger">Rel Exteriores</span>';
                    elseif (remove_junk($supps['name_tip']) <> 'Otros')
                    echo remove_junk($supps['name_tip']);
                    ?>
                  </td>           
                  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>               
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['prio_name']) === 'Urgente')
                    echo'<span class="label label-danger">Urgente</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Alta')
                    echo'<span class="label label-warning">Alta</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Normal')
                    echo '<span class="label label-success">Normal</span>';
                    elseif (remove_junk($supps['prio_name']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['prio_name']) === 'ERROR')
                    echo '<span class="label label-danger">ERROR</span>';
                    elseif (remove_junk($supps['prio_name']) <> 'Otro')
                    echo remove_junk($supps['prio_name']);;
                    ?>
                  </td>
                  <td class="text-center">
                    <?php 
                    if (dateofftime($supps['first_mov']) === $fecha)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_1)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_2)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (dateofftime($supps['first_mov']) <= $mascincodias)
                    echo'<span class="label label-danger">+7D</span>';
                    elseif (dateofftime($supps['first_mov']) <= $masdosdias)
                    echo'<span class="label label-warning">+3D</span>';
                    elseif (dateofftime($supps['first_mov']) <> 'Otro')
                    echo '<span class="label label-danger">**ERROR**</span>';
                    ?>
                  </td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tipo']) === 'Solucionado')
                    echo'<span class="label label-success">Solucionado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                    echo'<span class="label label-warning">En Proceso</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                    echo '<span class="label label-success">Abierto</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                    echo '<span class="label label-danger">Cerrado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Editado')
                    echo '<span class="label label-info">Editado</span>';
                    elseif (remove_junk($supps['name_tipo']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Error')
                    echo '<span class="label label-danger">Error</span>';
                    elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                    echo remove_junk($supps['name_tipo']);
                    ?>
                  </td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['us_assign']) === '0')
                    echo'<span class="label label-danger">Sin Asignar</span>';
                    elseif (remove_junk($supps['us_assign']) <> '0')
                    echo remove_junk($supps['usassign']);
                    ?>
                  </td>
                  <td class="text-center" <?php //Funcion de Botones?>>
                    <div class="btn-group" <?php //Funcion de Botones?>>
                    <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\magni.png"></a>
                      <?php if($uaenc === '6'):?>
                        <?php if(remove_junk($supps['us_assign']) <> '0'):?>
                        <?php if(remove_junk($supps['solu_sup']) === '1'): //Mostrar Lupa en Abieras?>

                      <a href="edit_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\edit.png"></a>

                  <?php endif;?>
                  <?php endif;?>
                  <?php endif;?>


                <?php if(remove_junk($supps['us_assign']) === '0'):?>
                <a href="edit_support_assign?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                <?php endif;?>

                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php // Soporte en Abiertas Fin?>

  <?php // Soporte en Proceso ?>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingwarn clearfix">
        <strong>
            <img class="img-tittle" src=".\libs\css\img\B\note.png">
            <span>Soportes pendientes</span>
          </strong>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Tipo:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Prioridad:</th>
                <th class="text-center" style="width: 5%;">Advertencia:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Asignado:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($supppen as $supps): //Funcion Soporte Pendiente?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tip']) === 'Relaciones Exteriores')
                    echo'<span class="label label-danger">Rel Exteriores</span>';
                    elseif (remove_junk($supps['name_tip']) <> 'Otros')
                    echo remove_junk($supps['name_tip']);
                    ?>
                  </td>
                  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['prio_name']) === 'Urgente')
                    echo'<span class="label label-danger">Urgente</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Alta')
                    echo'<span class="label label-warning">Alta</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Normal')
                    echo '<span class="label label-success">Normal</span>';
                    elseif (remove_junk($supps['prio_name']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['prio_name']) === 'ERROR')
                    echo '<span class="label label-danger">ERROR</span>';
                    elseif (remove_junk($supps['prio_name']) <> 'Otro')
                    echo remove_junk($supps['prio_name']);;
                    ?>
                  </td>
                  <td class="text-center">
                      <?php 
                    if (dateofftime($supps['first_mov']) === $fecha)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_1)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_2)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (dateofftime($supps['first_mov']) <= $mascincodias)
                    echo'<span class="label label-danger">+7D</span>';
                    elseif (dateofftime($supps['first_mov']) <= $masdosdias)
                    echo'<span class="label label-warning">+3D</span>';
                    elseif (dateofftime($supps['first_mov']) <> 'Otro')
                    echo '<span class="label label-danger">**ERROR**</span>';
                    ?>
                  </td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tipo']) === 'Solucionado')
                    echo'<span class="label label-success">Solucionado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                    echo'<span class="label label-warning">En Proceso</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                    echo '<span class="label label-success">Abierto</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                    echo '<span class="label label-danger">Cerrado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Editado')
                    echo '<span class="label label-info">Editado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">Revisar --></span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Error')
                    echo '<span class="label label-danger">Error</span>';
                    elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                    echo remove_junk($supps['name_tipo']);
                    ?>
                  </td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['us_assign']) === '0')
                    echo'<span class="label label-danger">Sin Asignar</span>';
                    elseif (remove_junk($supps['us_assign']) <> '0')
                    echo remove_junk($supps['usassign']);
                    ?>
                  </td>
                  <td class="text-center" <?php //Funcion de Botones?>>
                    <div class="btn-group" <?php //Funcion de Botones?>>
                      <?php if($uaenc === '6'): //Botones de Nivel Supervisor?>
                        <?php if(remove_junk($supps['solu_sup']) === '2'): //Mostrar Lupa en Solucionadas en Proceso?>
                          <a href="view_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Ver" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\magni.png"></a>
                        <?php endif;?>
                      <?php endif;?>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  <?php // Soporte en Proceso Fin?>

  <?php // Soporte con Errores?>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingerr clearfix">
        <strong>
            <img class="img-tittle" src=".\libs\css\img\B\note.png">
            <span>Soportes con Errores</span>
          </strong>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Tipo:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Prioridad:</th>
                <th class="text-center" style="width: 5%;">Advertencia:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Asignado:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($suppetc as $supps):?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tip']) === 'Relaciones Exteriores')
                    echo'<span class="label label-danger">Rel Exteriores</span>';
                    elseif (remove_junk($supps['name_tip']) <> 'Otros')
                    echo remove_junk($supps['name_tip']);
                    ?>
                  </td>
                  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['prio_name']) === 'Urgente')
                    echo'<span class="label label-danger">Urgente</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Alta')
                    echo'<span class="label label-warning">Alta</span>';
                    elseif (remove_junk($supps['prio_name']) === 'Normal')
                    echo '<span class="label label-success">Normal</span>';
                    elseif (remove_junk($supps['prio_name']) === '')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['prio_name']) === 'ERROR')
                    echo '<span class="label label-danger">ERROR</span>';
                    elseif (remove_junk($supps['prio_name']) <> 'Otro')
                    echo remove_junk($supps['prio_name']);;
                    ?>
                  </td>
                  <td class="text-center">
                    <?php 
                    if (dateofftime($supps['first_mov']) === $fecha)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_1)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === $fecha_2)
                    echo '<span class="label label-success">OK</span>';
                    elseif (dateofftime($supps['first_mov']) === '')
                    echo '<span class="label label-danger">**ERROR**</span>';
                    elseif (dateofftime($supps['first_mov']) <= $mascincodias)
                    echo'<span class="label label-danger">+7D</span>';
                    elseif (dateofftime($supps['first_mov']) <= $masdosdias)
                    echo'<span class="label label-warning">+3D</span>';
                    elseif (dateofftime($supps['first_mov']) <> 'Otro')
                    echo '<span class="label label-danger">**ERROR**</span>';
                    ?>
                  </td>
                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($supps['name_tipo']) === 'Solucionado')
                    echo'<span class="label label-success">Solucionado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'En Proceso')
                    echo'<span class="label label-warning">En Proceso</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Abierto')
                    echo '<span class="label label-success">Abierto</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Cerrado')
                    echo '<span class="label label-danger">Cerrado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Editado')
                    echo '<span class="label label-info">Editado</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">Revisar --></span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Revisar')
                    echo '<span class="label label-danger">*ERROR*</span>';
                    elseif (remove_junk($supps['name_tipo']) === 'Error')
                    echo '<span class="label label-danger">Error</span>';
                    elseif (remove_junk($supps['name_tipo']) <> 'Otro')
                    echo remove_junk($supps['name_tipo']);
                    ?>
                  </td>
                  <td class="text-center"> 
                  <?php 
                  if (remove_junk($supps['us_assign']) === '0')
                  echo'<span class="label label-danger">Sin Asignar</span>';
                  elseif (remove_junk($supps['us_assign']) <> '0')
                  echo remove_junk($supps['usassign']);
                  ?></td>
                  <td class="text-center">
                    <div class="btn-group">
                      <?php
                      //<a href="report_solENVIMP?id=<X?php echo (int)$supps['id'];?X>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
                      //  <img class="img-minbot" src=".\libs\css\img\W\printer.png">
                      //</a>
                      ?>

                      <?php if($uaenc === '6'):?>
                      <?php if(remove_junk($supps['solu_sup']) === '3'):?>
                      <a href="view_solicitud?id=<?php echo (int)$supps['id'];?>" class="btn btn-Danger btn-xs"  title="Ver" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\magni.png"></a>
                    
                      <?php elseif(remove_junk($supps['solu_sup']) <> '3'):?>
                      <a href="view_solicitud?id=<?php echo (int)$supps['id'];?>" class="btn btn-Danger btn-xs"  title="Ver" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\magni.png"></a>
                      <?php endif;?>
                      <?php endif;?>
                    
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php // Soporte con Errores Fin?>

  <?php // Soporte con Solucionadas o Cerradas?>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
        <strong>
            <img class="img-tittle" src=".\libs\css\img\B\note.png">
            <span>Soporte Solucionadas o Cerradas 10 Ultimas</span>
          </strong>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Solicitante:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Usuario Atendio:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($suppsol as $supps):?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>
                  <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['usname']); ?></td>
                  <td class="text-center"><span class="label <?php echo remove_junk($supps['label_status']); ?>"><?php echo remove_junk($supps['name_tipo']); ?></span></td> 
                  <td class="text-center"> <?php echo remove_junk($supps['usatend']); ?></td>
                  <td class="text-center">
                    <?php if((read_date_24h($supps['last_mov'])) > $fecha_mod):?>
                    <?php if(remove_junk($supps['us_assign']) === $usfix): ?>
                    <a href="rev_support?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><img class="img-minbot" src=".\libs\css\img\W\note.png"></a>
                    <?php endif;?>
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
  <?php // Soporte con Solucionadas o Cerradas Fin?>

<?php endif;?>


  <?php include_once('layouts/footer.php'); ?>
