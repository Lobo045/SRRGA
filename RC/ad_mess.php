<?php
  $page_title = 'Solicitudes';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
    page_require_level(9);
  $solactop = join_comment();
  $capt = join_act_cap1('0','20','0');
  $user = current_user();
  $urank = remove_junk(ucfirst($user['user_level']));
  $fecha = date('m/d/Y');
  $fecha_1 = date('m/d/Y', strtotime($fecha. ' - 1 day'));
  $fecha_2 = date('m/d/Y', strtotime($fecha. ' - 2 day'));
  $masdosdias = date('m/d/Y', strtotime($fecha. ' - 3 day'));
  $mascincodias = date('m/d/Y', strtotime($fecha. ' - 7 day'));
 $user = current_user();
 $uaenc = remove_junk(ucfirst($user['user_enc']));
?>

<?php 
                if ($urank === '5')
                redirect('home.php',false);
                elseif ($urank === '4')
                echo'';
                elseif ($urank === '3')
                echo'';
                elseif ($urank === '2')
                echo'';
                elseif ($urank === '1')
                echo'';
                else
                redirect('home.php',false);
?>

<?php include_once('layouts/header.php'); ?>
  <div class="row">

     <div class="col-md-12">
     </div>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
        <h4 class="pull-left">Comentarios Abiertas</h4>
         <div class="pull-right">
           <a href="add_solitip.php" class="btn btn-primary">Agragar una Solicitud</a>
         </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered" >
            <thead>
              <tr>
                <th class="text-center">#</th>
                <th class="text-center">Comentario:</th>
                <th class="text-center">Ingreso:</th>
                <th class="text-center">Usuario:</th>
                <th class="text-center">Prioridad:</th>
                <th class="text-center">Advertencia:</th>
                <th class="text-center">Estado:</th>
                <th class="text-center">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($solactop as $solacts):?>
              <tr>
                <td class="text-center col-md-1"> <?php echo count_id();?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($solacts['id']); ?></td>
                <td class="text-center col-md-1"> <?php echo read_date($solacts['first_mov']); ?></td>
                <td class="text-center col-md-1"> <?php echo remove_junk($solacts['usname']); ?></td>
                
                <td class="text-center col-md-1"> 
                <?php 
                if (remove_junk($solacts['prio_name']) === 'Urgente')
                echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($solacts['prio_name']) === 'Alta')
                echo'<span class="label label-warning">Alta</span>';
                elseif (remove_junk($solacts['prio_name']) === 'Normal')
                echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($solacts['prio_name']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($solacts['prio_name']) === 'ERROR')
                echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($solacts['prio_name']) <> 'Otro')
                echo remove_junk($solacts['prio_name']);;
                ?></td>

                <td class="text-center col-md-1">
                  <?php 
                if (read_dateadv($solacts['first_mov']) <= $mascincodias)
                echo'<span class="label label-danger">+7D</span>';
                elseif (read_dateadv($solacts['first_mov']) <= $masdosdias)
                echo'<span class="label label-warning">+3D</span>';
                elseif (read_dateadv($solacts['first_mov']) === $fecha)
                echo '<span class="label label-success">OK</span>';
                elseif (read_dateadv($solacts['first_mov']) === $fecha_1)
                echo '<span class="label label-success">OK</span>';
                elseif (read_dateadv($solacts['first_mov']) === $fecha_2)
                echo '<span class="label label-success">OK</span>';
                elseif (read_dateadv($solacts['first_mov']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (read_dateadv($solacts['first_mov']) <> 'Otro')
                echo '<span class="label label-danger">**ERROR**</span>';
                ?>
              </td>

              <td class="text-center col-md-1"> 
                <?php 
                if (remove_junk($solacts['name_tipo']) === 'Solucionado')
                echo'<span class="label label-success">Solucionado</span>';
                elseif (remove_junk($solacts['name_tipo']) === 'En Proceso')
                echo'<span class="label label-warning">En Proceso</span>';
                elseif (remove_junk($solacts['name_tipo']) === 'Abierto')
                echo '<span class="label label-success">Abierto</span>';
                elseif (remove_junk($solacts['name_tipo']) === 'Cerrado')
                echo '<span class="label label-danger">Cerrado</span>';
                elseif (remove_junk($solacts['name_tipo']) === 'Editado')
                echo '<span class="label label-info">Editado</span>';
                elseif (remove_junk($solacts['name_tipo']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($solacts['name_tipo']) === 'Error')
                echo '<span class="label label-danger">Error</span>';
                elseif (remove_junk($solacts['name_tipo']) <> 'Otro')
                echo remove_junk($solacts['name_tipo']);
                ?></td>

                <td class="text-center col-md-1">
                  <div class="btn-group">
                    <a href="report_solENVIMP.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\printer.png">
                    </a>


                    <?php if($urank === '1'):?>
                    <?php if(remove_junk($solacts['solu_act']) === '3'):?>
                    <a href="rev_comment.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                    <a href="rev_comment.php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php elseif(remove_junk($solacts['solu_act']) <> '3'):?>
                    <a href="rev_comment.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php endif;?>
                    <?php endif;?>

                    <?php if($urank === '3'):?>
                    <?php if(remove_junk($solacts['solu_act']) === '3'):?>
                    <a href="rev_comment.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                    <a href="rev_comment.php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php elseif(remove_junk($solacts['solu_act']) <> '3'):?>
                    <a href="rev_comment.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php endif;?>
                    <?php endif;?>

                    <?php if($urank === '4'):?>
                    <?php if(remove_junk($solacts['solu_act']) === '3'):?>
                    <a href="rev_comment.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                    <a href="rev_comment.php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                    <?php elseif(remove_junk($solacts['solu_act']) <> '3'):?>
                    <a href="rev_comment.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip">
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
