<?php
  $page_title = 'Llamadas';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  
  $supp = call_join_table_0();
  $suppop = call_join_table_1();
  $suppetc = call_join_table_2();
  $suppsol = call_join_table_3();
  $supppen = call_join_table_4();

  $suppus = call_join_table_0_user($usfix);
  $suppopus = call_join_table_1_user($usfix);
  $suppetcus = call_join_table_2_user($usfix);
  $suppsolus = call_join_table_3_user($usfix);
  $supppenus = call_join_table_4_user($usfix);

  $fecha = date('Y-m-d');
  $fecha_1 = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_in_hour = date('Y-m-d-h-i-s', strtotime($fecha. '-1 hour -1 day -0 month -0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));

?>

<?php// 
     //           if ($uaenc === '5')
     //           redirect('home.php',false);
     //           elseif ($uaenc === '4')
     //           echo'';
     //           elseif ($uaenc === '6')
     //           echo'';
     //           elseif ($uaenc === '2')
     //           echo'';
     //           elseif ($uaenc === '1')
     //           echo'';
     //           else
     //           redirect('home.php',false);
?>

<?php include_once('layouts/header.php'); ?>
  

  <div class="row">
    <div>
    <?php echo display_msg($msg); ?>
    </div>


<?php if($uaenc === '1'): //Nivel Administrador?>

    <?php // Registros?>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
        <strong>
            <img class="img-tittle" src=".\libs\css\img\B\note.png">
            <span>Registro de Llamadas Atendidas (20)</span>
          </strong>
        <div class="pull-right">
           <a href="add_call.php" class="btn btn-primary">Agregar Llamadas</a>
         </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Municipio:</th>
                <th class="text-center" style="width: 5%;">Oficialia:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Usuario:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Usuario Atendio:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($suppsol as $supps):?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['munic']); ?></td>
                  <td class="text-center">
                    <?php 
                    if (remove_junk($supps['ofi_call']) === '0')
                    echo'<span class="label label-Info">Pabellón</span>';
                    elseif (remove_junk($supps['ofi_call']) <> '0')
                    echo remove_junk($supps['ofi_call']);
                    ?>
                  </td>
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
                  <td class="text-center"> <?php echo remove_junk($supps['usatend']); ?></td>
                  <td class="text-center">
                    <div class="btn-group">
                    <a href="view_call.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                      </a>

                      <?php if(remove_junk($supps['us_add']) === $usfix): //Solicitud Editar si es el que subio Usuario?>
                        <?php if(dateofftime($supps['first_mov']) === $fecha):?>
                          <a href="edit_call.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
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

<?php endif;?>


<?php if($uaenc === '4'): //Nivel Soporte?>
  <?php // Registros?>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
        <h4 class="pull-left">Registro de Llamadas Atendidas <?PHP echo $fecha_in_hour;?></h4>

        <div class="pull-right">
           <a href="add_call.php" class="btn btn-primary">Agregar Llamadas</a>
         </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Municipio:</th>
                <th class="text-center" style="width: 5%;">Oficialia:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Usuario:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Usuario Atendio:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($suppsol as $supps):?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['munic']); ?></td>
                  <td class="text-center">
                    <?php 
                    if (remove_junk($supps['ofi_call']) === '0')
                    echo'<span class="label label-Info">Pabellón</span>';
                    elseif (remove_junk($supps['ofi_call']) <> '0')
                    echo remove_junk($supps['ofi_call']);
                    ?>
                  </td>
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
                  <td class="text-center"> <?php echo remove_junk($supps['usatend']); ?></td>
                  <td class="text-center">
                    <div class="btn-group">
                    <a href="view_call.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                      </a>

                      <?php if(remove_junk($supps['us_add']) === $usfix): //Solicitud Editar si es el que subio Usuario?>
                        <?php if(dateofftime($supps['first_mov']) === $fecha):?>
                          <a href="edit_call.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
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

<?php endif;?>


<?php if($uaenc === '5'): //Nivel Operador?>

<?php // Registros?>
<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-heading clearfix">
    <strong>
        <img class="img-tittle" src=".\libs\css\img\B\note.png">
        <span>Registro de Llamadas Atendidas (20)</span>
      </strong>
    <div class="pull-right">
       <a href="add_call.php" class="btn btn-primary">Agregar Llamadas</a>
     </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center" style="width: 5%;">Municipio:</th>
            <th class="text-center" style="width: 5%;">Oficialia:</th>
            <th class="text-center" style="width: 5%;">Ingreso:</th>
            <th class="text-center" style="width: 5%;">Usuario:</th>
            <th class="text-center" style="width: 5%;">Estado:</th>
            <th class="text-center" style="width: 5%;">Usuario Atendio:</th>
            <th class="text-center" style="width: 10%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($suppsol as $supps):?>
            <tr>
              <td class="text-center"> <?php echo count_id();?></td>
              <td class="text-center"> <?php echo remove_junk($supps['munic']); ?></td>
              <td class="text-center">
                <?php 
                if (remove_junk($supps['ofi_call']) === '0')
                echo'<span class="label label-Info">Pabellón</span>';
                elseif (remove_junk($supps['ofi_call']) <> '0')
                echo remove_junk($supps['ofi_call']);
                ?>
              </td>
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
              <td class="text-center"> <?php echo remove_junk($supps['usatend']); ?></td>
              <td class="text-center">
                <div class="btn-group">
                <a href="view_call.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                  <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                  </a>

                  <?php if(remove_junk($supps['us_add']) === $usfix): //Solicitud Editar si es el que subio Usuario?>
                    <?php if(dateofftime($supps['first_mov']) === $fecha):?>
                      <a href="edit_call.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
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

<?php endif;?>

<?php if($uaenc === '6'): //Nivel Supervisor?>
  <?php // Registros?>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
        <h4 class="pull-left">Registro de Llamadas Atendidas <?PHP echo $fecha_in_hour;?></h4>

        <div class="pull-right">
           <a href="add_call.php" class="btn btn-primary">Agregar Llamadas</a>
         </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Municipio:</th>
                <th class="text-center" style="width: 5%;">Oficialia:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Usuario:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Usuario Atendio:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($suppsol as $supps):?>
                <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($supps['munic']); ?></td>
                  <td class="text-center">
                    <?php 
                    if (remove_junk($supps['ofi_call']) === '0')
                    echo'<span class="label label-Info">Pabellón</span>';
                    elseif (remove_junk($supps['ofi_call']) <> '0')
                    echo remove_junk($supps['ofi_call']);
                    ?>
                  </td>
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
                  <td class="text-center"> <?php echo remove_junk($supps['usatend']); ?></td>
                  <td class="text-center">
                    <div class="btn-group">
                    <a href="view_call.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                      </a>

                      <?php if(remove_junk($supps['us_add']) === $usfix): //Solicitud Editar si es el que subio Usuario?>
                        <?php if(dateofftime($supps['first_mov']) === $fecha):?>
                          <a href="edit_call.php?id=<?php echo (int)$supps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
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

<?php endif;?>


  <?php include_once('layouts/footer.php'); ?>
