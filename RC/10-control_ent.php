<?php
  $page_title = 'Entrega para Formatos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
  $user         = current_user();
  $secure_dep   = remove_junk(ucfirst($user['user_dept']));
  $uaenc        = remove_junk(ucfirst($user['user_enc']));
  $usfix        = remove_junk(ucfirst($user['id']));
  $config       = find_by_id('user_conf',$usfix);

  //$uaenc = remove_junk(ucfirst($user['user_enc']));
  $entp = ent_join_table_0();
  $entpop = ent_join_table_1(); //en Uso Abiertas
  $entppen = ent_join_table_2(); // en proceso
  $entpsol = ent_join_table_3(); //En Uso Solucionadas y Cerradas

  $entppenus = ent_join_table_4_user($usfix); //En uso

  $countglob = count_sup_open();

  $fecha = date('Y-m-d');
  $fecha_mod = date('d/m/Y g:i:s a',strtotime($now.'-0 day,-0 month,-0 Year,-5 hours'));
  $fecha_1 = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));

?>

<?php 
  //if ($uaenc === '3')
  //redirect('home.php',false);
  //elseif ($uaenc === '4')
  //echo'';
  //elseif ($uaenc === '5')
  //echo'';
  //elseif ($uaenc === '6')
  //echo'';
  //elseif ($uaenc === '2')
  //echo'';
  //elseif ($uaenc === '1')
  //echo'';
  //else
  //redirect('home.php',false);
?>

<?php include_once('layouts/header.php'); ?>
  
<div class="row">
  <div>
  <?php echo display_msg($msg); ?>
  </div>
</div>

<?php // Botones ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-list-alt"></span>
    <span>Menu</span>

    </strong>
  </div>
  <div class="panel-body">
    <?php if($secure_dep === '1'): //1: Sistemas?>
      <a href="10-add_ent.php" class="btn btn-primary" name="add_entport"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Entrega</a>
    <?php endif;?>
    <?php if($secure_dep === '10'): //1: Almacen?>
      <a href="10-add_ent.php" class="btn btn-primary" name="add_entport"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Entrega</a>
    <?php endif;?>
    <a href="10-control_ent_search_1" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar Entrega por Usuario</a>
    <a href="10-control_ent_search_2" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar Entrega por Ubicacion</a>
    <a href="10-control_ent_search_3" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar Fecha ultimo movimiento</a>
    
    <a href="10-report_delivery" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-th-list"></span>Reportes</a>
  </div>
</div></div></div>

<?php // Entrega para Formatos en Abiertas Usuario ?>
  <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-format-neutral clearfix">
        <strong>
            <span class="glyphicon-panel glyphicon-duplicate"></span>
            <span>Entrega para Formatos Abiertas (Entrantes)</span>
          </strong>
         <div class="pull-right">

         </div>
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
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($entpop as $entps):?>
              <tr>
                <td class="text-center"> <?php echo count_id_1();?></td>
                <td class="text-center"> <?php echo remove_junk($entps['place']); ?></td>
                <td class="text-center"> <?php echo read_date($entps['first_mov']); ?></td>
                <td class="text-center"> <?php echo remove_junk($entps['ussoli']); ?></td>
                <td class="text-center"><span class="label <?php echo remove_junk($entps['label_priority']); ?>"><?php echo remove_junk($entps['prio_name']); ?></span></td>
                <td class="text-center">
                  <?php 
                if (dateofftime($entps['first_mov']) === $fecha)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($entps['first_mov']) === $fecha_1)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($entps['first_mov']) === $fecha_2)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($entps['first_mov']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($entps['first_mov']) <= $mascincodias)
                echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($entps['first_mov']) <= $masdosdias)
                echo'<span class="label label-warning">+3D</span>';
                elseif (dateofftime($entps['first_mov']) <> 'Otro')
                echo '<span class="label label-danger">**ERROR**</span>';
                ?>
              </td>

              <td class="text-center"> 
              <span class="label <?php echo $entps['label_type'];?>"><?php echo $entps['name_tipo'];?></span>
              </td>
                <td class="text-center">
                  <a href="10-view_forms?id=<?php echo (int)$entps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                  <?php if($secure_dep === '1'): //1: Sistemas?>
                    <?php if(remove_junk($entps['solu_sup']) === '3'): // Mostrar Boton en Error Cuando es Admin?>
                    <a href="10-edit_ent.php?id=<?php echo (int)$entps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                    <?php elseif(remove_junk($entps['solu_sup']) === '2'): // Mostrar Boton en Proceso y Editadas Cuando es Admin?>
                    <a href="10-edit_ent.php?id=<?php echo (int)$entps['id'];?>>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                    <?php elseif(remove_junk($entps['solu_sup']) <> '3'): // Mostrar Boton Abiertas y Editadas Cuando es Admin?>
                    <a href="10-edit_ent.php?id=<?php echo (int)$entps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                    <a href="10-assign_forms?id=<?php echo (int)$entps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th-list"></span></a>
                    <?php endif;?>
                  <?php endif;?>
                  <?php if($secure_dep === '10'): //1: Almacen?>
                    <?php if(remove_junk($entps['solu_sup']) === '3'): // Mostrar Boton en Error Cuando es Admin?>
                    <a href="10-edit_ent.php?id=<?php echo (int)$entps['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                    <?php elseif(remove_junk($entps['solu_sup']) === '2'): // Mostrar Boton en Proceso y Editadas Cuando es Admin?>
                    <a href="10-edit_ent.php?id=<?php echo (int)$entps['id'];?>>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                    <?php elseif(remove_junk($entps['solu_sup']) <> '3'): // Mostrar Boton Abiertas y Editadas Cuando es Admin?>
                    <a href="10-edit_ent.php?id=<?php echo (int)$entps['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                    <a href="10-assign_forms?id=<?php echo (int)$entps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th-list"></span></a>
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

<?php // Entrega para Formatos en En Proceso Usuario ?>
  <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingwarn clearfix">
        <strong>
            <span class="glyphicon-panel glyphicon-duplicate"></span>
            <span>Entrega para Formatos En Proceso (Seguimiento del Entrega para Formatos)</span>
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
                <th class="text-center" style="width: 5%;">Usuario que Revisa:</th>
                <th class="text-center" style="width: 10%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($entppen as $entps):?>
              <tr>
                <td class="text-center"> <?php echo count_id_2();?></td>
                <td class="text-center"> <?php echo remove_junk($entps['place']); ?></td>
                <td class="text-center"> <?php echo read_date($entps['first_mov']); ?></td>
                <td class="text-center"> <?php echo remove_junk($entps['ussoli']); ?></td>
                <td class="text-center"><span class="label <?php echo remove_junk($entps['label_priority']); ?>"><?php echo remove_junk($entps['prio_name']); ?></span></td>
                <td class="text-center">
                  <?php 
                if (dateofftime($entps['first_mov']) === $fecha)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($entps['first_mov']) === $fecha_1)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($entps['first_mov']) === $fecha_2)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($entps['first_mov']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($entps['first_mov']) <= $mascincodias)
                echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($entps['first_mov']) <= $masdosdias)
                echo'<span class="label label-warning">+3D</span>';
                elseif (dateofftime($entps['first_mov']) <> 'Otro')
                echo '<span class="label label-danger">**ERROR**</span>';
                ?>
              </td>
              <td class="text-center"> 
              <span class="label <?php echo $entps['label_type'];?>"><?php echo $entps['name_tipo'];?></span>
              </td>

              <td class="text-center">
              <?php echo remove_junk($entps['usname']); ?>
              </td>

              <td class="text-center">
                  <a href="10-view_forms?id=<?php echo (int)$entps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php if($secure_dep === '1'): //1: Sistemas?>
                  <a href="10-assign_forms?id=<?php echo (int)$entps['id'];?>" class="btn btn-accept btn-xs" title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th-list"></span></a>
                <?php endif;?>
                <?php if($secure_dep === '10'): //1: Almacen?>
                  <a href="10-assign_forms?id=<?php echo (int)$entps['id'];?>" class="btn btn-accept btn-xs" title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th-list"></span></a>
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

<?php // Entrega para Formatos con Solucionadas?>
  <div class="row">
    <div class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-duplicate"></span>
    <span>Entrega para Formatos Solucionadas 10 Ultimas</span>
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
    <?php foreach ($entpsol as $entps):?>
    <tr>
    <td class="text-center"> <?php echo count_id_3();?></td>
    <td class="text-center"> <?php echo remove_junk($entps['place']); ?></td>
    <td class="text-center"> <?php echo read_date($entps['first_mov']); ?></td>
    <td class="text-center"> <?php echo remove_junk($entps['ussoli']); ?></td>
    <td class="text-center"> 
    <span class="label <?php echo $entps['label_type'];?>"><?php echo $entps['name_tipo'];?></span>
    </td>
    <td class="text-center"><span><?php echo remove_junk($entps['usatend']);?></span></td>
    <td class="text-center">
    <?php
    //<a href="report_solENVIMP.php?id=<X?php echo (int)$entps['id'];?X>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
    //  <span class="glyphicon-btn-s glyphicon-print"></span>
    //</a>
    ?>
    <a href="10-view_forms?id=<?php echo (int)$entps['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
    <span class="glyphicon-btn-s glyphicon-search"></span>
    </a>
    

    <?php if ($nomostrar === '1'): //No Mostrar?> 
    <?php if(remove_junk($entps['us_assign']) <> $usfix): ?>       
    <?php if(remove_junk($entps['solu_sup']) === '4'):?>
    <a href="#" class="btn btn-danger btn-xs"  title="Otro Usuario" data-toggle="tooltip">
    <img class="img-minbot" src=".\libs\css\img\W\Cancel.png">
    </a>
    <?php endif;?>
    <?php endif;?>
    <?php endif;?>

    <?php if((read_date($entps['last_mov'])) < $fecha_mod):?>
    <?php if(remove_junk($entps['us_assign']) === $usfix): ?>
    <a href="10-assign_forms?id=<?php echo (int)$entps['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip">
    <span class="glyphicon-btn-s glyphicon-th-list"></span>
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
</div>

<?php include_once('layouts/footer.php'); ?>
