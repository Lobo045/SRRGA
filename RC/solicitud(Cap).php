<?php
  $page_title = 'Solicitudes';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
   $user = current_user();
  $userid = remove_junk(ucfirst($user['id']));
  $urank = remove_junk(ucfirst($user['user_level']));
  $uarea = remove_junk(ucfirst($user['user_dept']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $capt = join_act_capus($urank,$uarea,$userid);
  $captetc = join_act_cap3($urank,$uarea,$userid);
  $captsol = join_act_cap4($urank,$uarea,$userid);
  $captpen = join_act_cap2($urank,$uarea,$userid);
  $user = current_user();
  $urank = remove_junk(ucfirst($user['user_level']));
  $fecha = date('m/d/Y');
  $fecha_1 = date('m/d/Y', strtotime($fecha. ' - 1 day'));
  $fecha_2 = date('m/d/Y', strtotime($fecha. ' - 2 day'));
  $masdosdias = date('m/d/Y', strtotime($fecha. ' - 3 day'));
  $mascincodias = date('m/d/Y', strtotime($fecha. ' - 7 day'));
 $user = current_user();
 $uaenc = remove_junk(ucfirst($user['user_enc']));
 $area  = remove_junk(ucfirst($user['user_dept']));
?>

<?php 
                if ($area === '2')
                redirect('home.php',false);
                elseif ($area === '20')
                echo'';
                else
                redirect('home.php',false);
?>

<?php include_once('layouts/header.php'); ?>
  <div class="row">
     <div class="col-md-12">
     <?php echo display_msg($msg); ?>
     </div>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
        <h4 class="pull-left">Solicitudes Abiertas</h4>
         <div class="pull-right">
           <a href="add_solitip.php" class="btn btn-primary">Agragar una Solicitud</a>
         </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered" >
            <thead>
              <tr>
                <th class="text-center">#</th>
                <th class="text-center">Numero Solicitud:</th>
                <th class="text-center">Origen:</th>
                <th class="text-center">Tipo de Acta:</th>
                <th class="text-center">Nombre:</th>
                <th class="text-center">Apellido Paterno:</th>
                <th class="text-center">Apellido Materno:</th>
                <th class="text-center">Fecha de Nacimiento:</th>
                <th class="text-center">Ingreso:</th>
                <th class="text-center">Usuario:</th>
                <th class="text-center">Prioridad:</th>
                <th class="text-center">Advertencia:</th>
                <th class="text-center">Estado:</th>
                <th class="text-center">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($capt as $capts):?>
              <tr>
                <td class="text-center col-md-1"> <?php echo count_id();?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['id']); ?></td>
                <td class="text-center col-md-1"> 
                <?php 
                if (remove_junk($capts['name_tip']) === 'Relaciones Exteriores')
                echo'<span class="label label-danger">Rel Exteriores</span>';
                elseif (remove_junk($capts['name_tip']) <> 'Otros')
                echo remove_junk($capts['name_tip']);
                ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['act_name']); ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['nom_reg']); ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['apepat_reg']); ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['apemat_reg']); ?></td>
                <td class="text-center col-md-1"> <?php echo read_dateofftime($capts['fechnac_reg']); ?></td>
                <td class="text-center col-md-1"> <?php echo read_date($capts['first_mov']); ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['usname']); ?></td>
                
                <td class="text-center"> 
                <?php 
                if (remove_junk($capts['prio_name']) === 'Urgente')
                echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($capts['prio_name']) === 'Alta')
                echo'<span class="label label-warning">Alta</span>';
                elseif (remove_junk($capts['prio_name']) === 'Normal')
                echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($capts['prio_name']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['prio_name']) === 'ERROR')
                echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($capts['prio_name']) <> 'Otro')
                echo remove_junk($capts['prio_name']);;
                ?></td>

                <td class="text-center">
                  <?php 
                if (read_dateadv($capts['first_mov']) <= $mascincodias)
                echo'<span class="label label-danger">+7D</span>';
                elseif (read_dateadv($capts['first_mov']) <= $masdosdias)
                echo'<span class="label label-warning">+3D</span>';
                elseif (read_dateadv($capts['first_mov']) === $fecha)
                echo '<span class="label label-success">OK</span>';
                elseif (read_dateadv($capts['first_mov']) === $fecha_1)
                echo '<span class="label label-success">OK</span>';
                elseif (read_dateadv($capts['first_mov']) === $fecha_2)
                echo '<span class="label label-success">OK</span>';
                elseif (read_dateadv($capts['first_mov']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (read_dateadv($capts['first_mov']) <> 'Otro')
                echo '<span class="label label-danger">**ERROR**</span>';
                ?>
              </td>

              <td class="text-center"> 
                <?php 
                if (remove_junk($capts['name_tipo']) === 'Solucionado')
                echo'<span class="label label-success">Solucionado</span>';
                elseif (remove_junk($capts['name_tipo']) === 'En Proceso')
                echo'<span class="label label-warning">En Proceso</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Abierto')
                echo '<span class="label label-success">Abierto</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Cerrado')
                echo '<span class="label label-danger">Cerrado</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Editado')
                echo '<span class="label label-info">Editado</span>';
                elseif (remove_junk($capts['name_tipo']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Error')
                echo '<span class="label label-danger">Error</span>';
                elseif (remove_junk($capts['name_tipo']) <> 'Otro')
                echo remove_junk($capts['name_tipo']);
                ?></td>

                <td class="text-center">
                  <div class="btn-group">
                    <a href="report_solENVIMP.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\printer.png">
                    </a>


                    <?php if($uarea === '20'):?>
                    <?php if(remove_junk($capts['solu_act']) === '3'):?>
                    <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                    <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                    <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip">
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

    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
        <h4 class="pull-left">Solicitudes En Proceso</h4>
        </div>
        <div class="panel-body">
          <table class="table table-bordered" >
            <thead>
              <tr>
                <th class="text-center">#</th>
                <th class="text-center">Numero Solicitud:</th>
                <th class="text-center">Origen:</th>
                <th class="text-center">Tipo de Acta:</th>
                <th class="text-center">Nombre:</th>
                <th class="text-center">Apellido Paterno:</th>
                <th class="text-center">Apellido Materno:</th>
                <th class="text-center">Fecha de Nacimiento:</th>
                <th class="text-center">Ingreso:</th>
                <th class="text-center">Usuario:</th>
                <th class="text-center">Prioridad:</th>
                <th class="text-center">Advertencia:</th>
                <th class="text-center">Estado:</th>
                <th class="text-center">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($captpen as $capts):?>
              <tr>
                <td class="text-center col-md-1"> <?php echo count_id();?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['id']); ?></td>
                <td class="text-center col-md-1"> 
                <?php 
                if (remove_junk($capts['name_tip']) === 'Relaciones Exteriores')
                echo'<span class="label label-danger">Rel Exteriores</span>';
                elseif (remove_junk($capts['name_tip']) <> 'Otros')
                echo remove_junk($capts['name_tip']);
                ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['act_name']); ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['nom_reg']); ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['apepat_reg']); ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['apemat_reg']); ?></td>
                <td class="text-center col-md-1"> <?php echo read_dateofftime($capts['fechnac_reg']); ?></td>
                <td class="text-center col-md-1"> <?php echo read_date($capts['first_mov']); ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['usname']); ?></td>
                
                <td class="text-center"> 
                <?php 
                if (remove_junk($capts['prio_name']) === 'Urgente')
                echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($capts['prio_name']) === 'Alta')
                echo'<span class="label label-warning">Alta</span>';
                elseif (remove_junk($capts['prio_name']) === 'Normal')
                echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($capts['prio_name']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['prio_name']) === 'ERROR')
                echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($capts['prio_name']) <> 'Otro')
                echo remove_junk($capts['prio_name']);;
                ?></td>

                <td class="text-center">
                  <?php 
                if (read_dateadv($capts['first_mov']) <= $mascincodias)
                echo'<span class="label label-danger">+7D</span>';
                elseif (read_dateadv($capts['first_mov']) <= $masdosdias)
                echo'<span class="label label-warning">+3D</span>';
                elseif (read_dateadv($capts['first_mov']) === $fecha)
                echo '<span class="label label-success">OK</span>';
                elseif (read_dateadv($capts['first_mov']) === $fecha_1)
                echo '<span class="label label-success">OK</span>';
                elseif (read_dateadv($capts['first_mov']) === $fecha_2)
                echo '<span class="label label-success">OK</span>';
                elseif (read_dateadv($capts['first_mov']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (read_dateadv($capts['first_mov']) <> 'Otro')
                echo '<span class="label label-danger">**ERROR**</span>';
                ?>
              </td>

              <td class="text-center"> 
                <?php 
                if (remove_junk($capts['name_tipo']) === 'Solucionado')
                echo'<span class="label label-success">Solucionado</span>';
                elseif (remove_junk($capts['name_tipo']) === 'En Proceso')
                echo'<span class="label label-warning">En Proceso</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Abierto')
                echo '<span class="label label-success">Abierto</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Cerrado')
                echo '<span class="label label-danger">Cerrado</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Editado')
                echo '<span class="label label-info">Editado</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Revisar')
                echo '<span class="label label-danger">Revisar --></span>';
                elseif (remove_junk($capts['name_tipo']) === 'Revisar')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Error')
                echo '<span class="label label-danger">Error</span>';
                elseif (remove_junk($capts['name_tipo']) <> 'Otro')
                echo remove_junk($capts['name_tipo']);
                ?></td>

                <td class="text-center">
                  <div class="btn-group">
                    <a href="report_solENVIMP.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\printer.png">
                    </a>


                    <?php if($uarea === '20'):?>
                    <?php if(remove_junk($capts['solu_act']) === '3'):?>
                    <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                    <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                    <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip">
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

    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
        <h4 class="pull-left">Solicitudes con Errores</h4>
        </div>
        <div class="panel-body">
          <table class="table table-bordered" >
            <thead>
              <tr>
                <th class="text-center">#</th>
                <th class="text-center">Numero Solicitud:</th>
                <th class="text-center">Origen:</th>
                <th class="text-center">Tipo de Acta:</th>
                <th class="text-center">Nombre:</th>
                <th class="text-center">Apellido Paterno:</th>
                <th class="text-center">Apellido Materno:</th>
                <th class="text-center">Fecha de Nacimiento:</th>
                <th class="text-center">Ingreso:</th>
                <th class="text-center">Usuario:</th>
                <th class="text-center">Prioridad:</th>
                <th class="text-center">Advertencia:</th>
                <th class="text-center">Estado:</th>
                <th class="text-center">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($captetc as $capts):?>
              <tr>
                <td class="text-center col-md-1"> <?php echo count_id();?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['id']); ?></td>
                <td class="text-center col-md-1"> 
                <?php 
                if (remove_junk($capts['name_tip']) === 'Relaciones Exteriores')
                echo'<span class="label label-danger">Rel Exteriores</span>';
                elseif (remove_junk($capts['name_tip']) <> 'Otros')
                echo remove_junk($capts['name_tip']);
                ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['act_name']); ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['nom_reg']); ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['apepat_reg']); ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['apemat_reg']); ?></td>
                <td class="text-center col-md-1"> <?php echo read_dateofftime($capts['fechnac_reg']); ?></td>
                <td class="text-center col-md-1"> <?php echo read_date($capts['first_mov']); ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['usname']); ?></td>
                
                <td class="text-center"> 
                <?php 
                if (remove_junk($capts['prio_name']) === 'Urgente')
                echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($capts['prio_name']) === 'Alta')
                echo'<span class="label label-warning">Alta</span>';
                elseif (remove_junk($capts['prio_name']) === 'Normal')
                echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($capts['prio_name']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['prio_name']) === 'ERROR')
                echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($capts['prio_name']) <> 'Otro')
                echo remove_junk($capts['prio_name']);;
                ?></td>

                <td class="text-center">
                  <?php 
                if (read_dateadv($capts['first_mov']) <= $mascincodias)
                echo'<span class="label label-danger">+7D</span>';
                elseif (read_dateadv($capts['first_mov']) <= $masdosdias)
                echo'<span class="label label-warning">+3D</span>';
                elseif (read_dateadv($capts['first_mov']) === $fecha)
                echo '<span class="label label-success">OK</span>';
                elseif (read_dateadv($capts['first_mov']) === $fecha_1)
                echo '<span class="label label-success">OK</span>';
                elseif (read_dateadv($capts['first_mov']) === $fecha_2)
                echo '<span class="label label-success">OK</span>';
                elseif (read_dateadv($capts['first_mov']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (read_dateadv($capts['first_mov']) <> 'Otro')
                echo '<span class="label label-danger">**ERROR**</span>';
                ?>
              </td>

              <td class="text-center"> 
                <?php 
                if (remove_junk($capts['name_tipo']) === 'Solucionado')
                echo'<span class="label label-success">Solucionado</span>';
                elseif (remove_junk($capts['name_tipo']) === 'En Proceso')
                echo'<span class="label label-warning">En Proceso</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Abierto')
                echo '<span class="label label-success">Abierto</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Cerrado')
                echo '<span class="label label-danger">Cerrado</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Editado')
                echo '<span class="label label-info">Editado</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Revisar')
                echo '<span class="label label-danger">Revisar --></span>';
                elseif (remove_junk($capts['name_tipo']) === 'Revisar')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Error')
                echo '<span class="label label-danger">Error</span>';
                elseif (remove_junk($capts['name_tipo']) <> 'Otro')
                echo remove_junk($capts['name_tipo']);
                ?></td>

                <td class="text-center">
                  <div class="btn-group">
                    <a href="report_solENVIMP.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\printer.png">
                    </a>


                    <?php if($uarea === '20'):?>
                    <?php if(remove_junk($capts['solu_act']) === '3'):?>
                    <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                    <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                    <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip">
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

    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
        <h4 class="pull-left">Solicitudes Solucionadas o Cerradas 10 Ultimas</h4>
        </div>
        <div class="panel-body">
          <table class="table table-bordered" >
            <thead>
              <tr>
                <th class="text-center">#</th>
                <th class="text-center">Numero Solicitud:</th>
                <th class="text-center">Origen:</th>
                <th class="text-center">Tipo de Acta:</th>
                <th class="text-center">Nombre:</th>
                <th class="text-center">Apellido Paterno:</th>
                <th class="text-center">Apellido Materno:</th>
                <th class="text-center">Fecha de Nacimiento:</th>
                <th class="text-center">Ingreso:</th>
                <th class="text-center">Usuario:</th>
                <th class="text-center">Prioridad:</th>
                <th class="text-center">Advertencia:</th>
                <th class="text-center">Estado:</th>
                <th class="text-center">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($captsol as $capts):?>
              <tr>
                <td class="text-center col-md-1"> <?php echo count_id();?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['id']); ?></td>
                <td class="text-center col-md-1"> 
                <?php 
                if (remove_junk($capts['name_tip']) === 'Relaciones Exteriores')
                echo'<span class="label label-danger">Rel Exteriores</span>';
                elseif (remove_junk($capts['name_tip']) <> 'Otros')
                echo remove_junk($capts['name_tip']);
                ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['act_name']); ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['nom_reg']); ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['apepat_reg']); ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['apemat_reg']); ?></td>
                <td class="text-center col-md-1"> <?php echo read_dateofftime($capts['fechnac_reg']); ?></td>
                <td class="text-center col-md-1"> <?php echo read_date($capts['first_mov']); ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($capts['usname']); ?></td>
                
                <td class="text-center"> 
                <?php 
                if (remove_junk($capts['prio_name']) === 'Urgente')
                echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($capts['prio_name']) === 'Alta')
                echo'<span class="label label-warning">Alta</span>';
                elseif (remove_junk($capts['prio_name']) === 'Normal')
                echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($capts['prio_name']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['prio_name']) === 'ERROR')
                echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($capts['prio_name']) <> 'Otro')
                echo remove_junk($capts['prio_name']);;
                ?></td>

                <td class="text-center">
                  <?php 
                if (read_dateadv($capts['first_mov']) <= $mascincodias)
                echo'<span class="label label-danger">+7D</span>';
                elseif (read_dateadv($capts['first_mov']) <= $masdosdias)
                echo'<span class="label label-warning">+3D</span>';
                elseif (read_dateadv($capts['first_mov']) === $fecha)
                echo '<span class="label label-success">OK</span>';
                elseif (read_dateadv($capts['first_mov']) === $fecha_1)
                echo '<span class="label label-success">OK</span>';
                elseif (read_dateadv($capts['first_mov']) === $fecha_2)
                echo '<span class="label label-success">OK</span>';
                elseif (read_dateadv($capts['first_mov']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (read_dateadv($capts['first_mov']) <> 'Otro')
                echo '<span class="label label-danger">**ERROR**</span>';
                ?>
              </td>

              <td class="text-center"> 
                <?php 
                if (remove_junk($capts['name_tipo']) === 'Solucionado')
                echo'<span class="label label-success">Solucionado</span>';
                elseif (remove_junk($capts['name_tipo']) === 'En Proceso')
                echo'<span class="label label-warning">En Proceso</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Abierto')
                echo '<span class="label label-success">Abierto</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Cerrado')
                echo '<span class="label label-danger">Cerrado</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Editado')
                echo '<span class="label label-info">Editado</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Revisar')
                echo '<span class="label label-danger">Revisar --></span>';
                elseif (remove_junk($capts['name_tipo']) === 'Revisar')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Error')
                echo '<span class="label label-danger">Error</span>';
                elseif (remove_junk($capts['name_tipo']) <> 'Otro')
                echo remove_junk($capts['name_tipo']);
                ?></td>

                <td class="text-center">
                  <div class="btn-group">
                    <a href="report_solENVIMP.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\printer.png">
                    </a>


                    <?php if($urank === '1'):?>
                    <?php if(remove_junk($capts['solu_act']) === '3'):?>
                    <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                    <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                    <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php endif;?>
                    <?php endif;?>

                    <?php if($urank === '3'):?>
                    <?php if(remove_junk($capts['solu_act']) === '3'):?>
                    <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"  title="Ver" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                    </a>
                    <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                    <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"  title="Ver" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                    </a>
                    <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                    <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                    </a>
                    <?php endif;?>
                    <?php endif;?>

                    <?php if($urank === '4'):?>
                    <?php if(remove_junk($capts['solu_act']) === '3'):?>
                    <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                    <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                    <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip">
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


  </div>
  <?php include_once('layouts/footer.php'); ?>
