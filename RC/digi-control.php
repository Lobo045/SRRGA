<?php
  $page_title = 'Digitalizacion';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
  $user = current_user();
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $usfix = remove_junk(ucfirst($user['id']));
  $config = find_by_id('user_conf',$usfix);

  //$uaenc = remove_junk(ucfirst($user['user_enc']));
  
  $supp = dig_join_table_0();
  $suppop = dig_join_table_1();
  $suppetc = dig_join_table_2();
  $suppsol = dig_join_table_3();
  $supppen = dig_join_table_4();

  $fecha = date('Y-m-d');
  $fecha_mod = date('d/m/Y g:i:s a',strtotime($now.'-0 day,-0 month,-0 Year,-5 hours'));
  $fecha_1 = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));

?>

<?php include_once('layouts/header.php'); ?>
  
  <div class="row">
    <div>
    <?php echo display_msg($msg); ?>
    </div>

    <?php // Digitalizacion en Abiertas Usuarios ?>
    <div class="col-md-12">
      <div class="panel panel-default">
          <div class="panel-headingop clearfix">
          <strong>
            <img class="img-tittle" src=".\libs\css\img\B\note.png">
            <span>Digitalizaciones de Cajas</span>
          </strong>
          <div id="botton-right">
          <a href="digi-add_digitalizacion" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\add.png">Agregar Caja</a>
         </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Caja Indice:</th>
                <th class="text-center" style="width: 5%;">Caja Sistema:</th>
                <th class="text-center" style="width: 5%;">Rango de Actas:</th>
                <th class="text-center" style="width: 5%;">Total:</th>
                <th class="text-center" style="width: 5%;">Lugar:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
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
                  <td class="text-center"> <?php echo remove_junk($supps['box_dig']); ?></td>   
                  <td class="text-center"> <?php echo remove_junk($supps['box_indi']); ?></td>   
                  <td class="text-center"> <?php echo remove_junk($supps['ra1_dig']); ?> - <?php echo remove_junk($supps['ra2_dig']); ?></td>   
                  <td class="text-center"><?php echo remove_junk($supps['ra2_dig']-$supps['ra1_dig']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['place']); ?></td>   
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
                      <a href="view_x.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                      </a>
                  <?php if(remove_junk($supps['us_assign']) === '0'): // Mostrar a todos si no esta Asignado?>
                      <?php if(remove_junk($supps['solu_sup']) === '3'): // Mostrar Boton?>
                      <a href="edit_x.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                      </a>
                      <?php elseif(remove_junk($supps['solu_sup']) === '2'): // Mostrar Boton en Proceso y Editadas Cuando es Admin?>
                      <a href="edit_x.php?id=<?php echo (int)$supps['id'];?>>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                      </a>
                      <?php elseif(remove_junk($supps['solu_sup']) <> '3'): // Mostrar Boton Abiertas y Editadas Cuando es Admin?>
                      <a href="edit_x.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                      </a>
                      <a href="digi-rev.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Asignar" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\assign.png">
                      </a>
                      <?php endif;?>
                  <?php endif;?>

                  <?php if(remove_junk($supps['us_assign']) === $usfix): // Mostrar Boton?>
                      <?php if(remove_junk($supps['solu_sup']) === '3'): // Mostrar Boton?>
                      <a href="edit_x.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                      </a>
                      <?php elseif(remove_junk($supps['solu_sup']) === '2'): // Mostrar Boton en Proceso y Editadas Cuando es Admin?>
                      <a href="edit_x.php?id=<?php echo (int)$supps['id'];?>>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                      </a>
                      <?php elseif(remove_junk($supps['solu_sup']) <> '3'): // Mostrar Boton Abiertas y Editadas Cuando es Admin?>
                      <a href="edit_x.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                      </a>
                      <a href="rev_x.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\note.png">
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

    <?php // Digitalizacion en Proceso ?>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingwarn clearfix">
        <strong>
            <img class="img-tittle" src=".\libs\css\img\B\note.png">
            <span>Digitalizaciones Pendientes</span>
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
                    <p class="meus"><?php echo remove_junk($supps['usatend']); ?><p>
                  <?php endif;?>

                  <?php if(remove_junk($supps['us_assign']) <> $usfix): ?> 
                  <p class="otherus"><?php echo remove_junk($supps['usatend']); ?><p>
                  <?php endif;?>
                  </td>

                  <td class="text-center">
                      <a href="view_x.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                      </a>

                      <?php if($uaenc === '1'):?>
                        <?php if(remove_junk($supps['us_assign']) === $usfix): ?>       
                          <?php if(remove_junk($supps['solu_sup']) === '2'):?>
                          <a href="edit_x.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                          <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                          </a>

                          <a href="rev_x.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip">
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
                        <a href="edit_x.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                        <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                        </a>

                        <a href="rev_x.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-danger btn-xs"  title="Contestar" data-toggle="tooltip">
                        <img class="img-minbot" src=".\libs\css\img\W\note.png">
                        </a>

                        <?php elseif(remove_junk($supps['solu_sup']) <> '2'):?>
                        <a href="#" class="btn btn-danger btn-xs"  title="Error" data-toggle="tooltip">
                        <img class="img-minbot" src=".\libs\css\img\W\Cancel.png">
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

  <?php // Digitalizacion Finalizada?>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingsolu clearfix">
        <strong>
            <img class="img-tittle" src=".\libs\css\img\B\note.png">
            <span>Digitalizacion Solucionadas o Cerradas 10 Ultimas</span>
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
                      //<a href="report_solENVIMP.php?id=<X?php echo (int)$supps['id'];?X>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
                      //  <img class="img-minbot" src=".\libs\css\img\W\printer.png">
                      //</a>
                      ?>


                      <?php if($uaenc === '1'):?>
                      <?php if(remove_junk($supps['solu_sup']) === '4'): //Mostrar Lupa en Solucionadas?>
                        <a href="view_x.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                      </a>
                      <?php endif;?>

                      <?php if(remove_junk($supps['solu_sup']) === '5'): //Mostrar Lupa en Cerradas?>
                      <a href="view_x.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                      </a>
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

              
                      <?php if((read_date($supps['fech_atend'])) < $fecha_mod):?>
                      <?php if(remove_junk($supps['us_assign']) === $usfix): ?>
                      <a href="rev_x.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip">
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


  <?php include_once('layouts/footer.php'); ?>
