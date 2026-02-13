<?php //Configuracion y Datos
  //Configuracion de la Pagina
    $page_title = 'Solicitudes';
    require_once('includes/load.php');
    include_once('layouts/header.php');
    page_require_level(9);
  //Configuracion de Datos Generales
    $user           = current_user();
    $uaenc          = remove_junk(ucfirst($user['user_enc']));
    $usfix          = remove_junk(ucfirst($user['id']));
    $urank          = remove_junk(ucfirst($user['user_level']));
    $area           = remove_junk(ucfirst($user['user_dept']));
    $uarea          = remove_junk(ucfirst($user['user_dept']));
    $uaenc2         = remove_junk(ucfirst($user['user_level']));
    $userid         = remove_junk(ucfirst($user['id']));
  //Configuracion de los Datos del Area de Sistemas
    $solact         = join_act_table();
    $solactop       = join_act_table1();
    $solactetc      = join_act_table2();
    $solactsol      = join_act_table3();
    $solactpen      = join_act_table4();
    $capt           = join_act_cap1('0','20','0');
    $fecha          = date('Y-m-d');
    $fecha_mod      = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-30 min'));
    $fecha_1        = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
    $fecha_2        = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
    $masdos         = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
    $mascin         = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));
  //Configuracion de Datos del Area de Captura
    $captusare      = join_act_capus($urank,$uarea,$userid); //Antes $capt
    $captpen        = join_act_cap2($urank,$uarea,$userid);
    $captetc        = join_act_cap3($urank,$uarea,$userid);
    $captsol        = join_act_cap4($urank,$uarea,$userid);

  //Configuracion de Datos del Area de Captura
    $captusare_gene  = gene_table_cap($uarea,"1','6");
    $captpen_gene    = gene_table_cap($uarea,"2");
    $captetc_gene    = gene_table_cap($uarea,"3");
    $captsol_gene    = gene_table_cap($uarea,"4");

    //Configuracion de Datos del Area de Captura
    $corrare_gene = gene_table_corr($uarea,"1','6");
    $corrpen_gene = gene_table_corr($uarea,"2");
    $corretc_gene = gene_table_corr($uarea,"3");
    $corrsol_gene = gene_table_corr($uarea,"4");


  //Configuracion de Datos del Area de Atencion al Usuario
    $solactgene     = join_act_tablesolic1($uarea,$userid);
    $solactpengene  = join_act_tablesolic2($uarea,$userid);
    $solacterrgene  = join_act_tablesolic3($uarea,$userid);
    $solactsolgene  = join_act_tablesolic4($uarea,$userid);
?>

<?php //Permisos
  //if ($uaenc === '5')
  //redirect('home.php',false);
  //elseif ($uaenc === '4')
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

<div class="panel-body"><!--Div Correcto -->
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<?php if($area === '1'): //1: Mostrar si el Departamento Sistemas?>
  <?php //Ventana Solicitudes Normales ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
        <a href="Ψ-data_request_arch" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-book"></span>Solicitudes de Archivo</a>
        <a href="add_solitip" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Solicitud</a>
      </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Origen:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Prioridad:</th>
            <th class="text-center">Dias:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center">Asignado:</th>
            <th class="text-center">Fecha Asignado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($solactop as $solacts):?>
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_acto']); ?>"><?php echo remove_junk($solacts['name_tip_act']); ?></span></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($solacts['name_tip']) === 'Relaciones Exteriores')
                echo'<span class="label label-danger">Rel Exteriores</span>';
                elseif (remove_junk($solacts['name_tip']) <> 'Otros')
                echo remove_junk($solacts['name_tip']);
              ?>
            </td>
            <td class="text-center"> <?php echo remove_junk($solacts['nom_reg']); ?> <?php echo remove_junk($solacts['apepat_reg']); ?> <?php echo remove_junk($solacts['apemat_reg']); ?></td>
            <td class="text-center"> <?php echo read_date($solacts['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($solacts['usname']); ?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_priority']); ?>"><?php echo remove_junk($solacts['prio_name']); ?></span></td> 
            <td class="text-center">
              <?php 
                if (dateofftime($solacts['first_mov']) === $fecha)            echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === $fecha_1)      echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === $fecha_2)      echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === '')            echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($solacts['first_mov']) <= $mascin)  echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($solacts['first_mov']) <= $masdos)    echo'<span class="label label-ref">+3D</span>';
                elseif (dateofftime($solacts['first_mov']) <> 'Otro')         echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_status']); ?>"><?php echo remove_junk($solacts['name_tipo']); ?></span></td>
            <td class="text-center"> 
              <?php if (remove_junk($solacts['us_assign']) === '0') echo'<span class="label label-danger">Sin Asignar</span>';
              elseif (remove_junk($solacts['us_assign']) <> '0')  echo remove_junk($solacts['usassign']);?>
            </td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($solacts['us_assign']) === '0')
                echo'<span class="label label-danger">Sin Asignar</span>';
                elseif (remove_junk($solacts['us_assign']) <> '0')
                echo read_date($solacts['assign_mov']);
              ?>
            </td>

            <?php //Funcion de Botones?>
            <td class="text-center">
              <a href="view_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs" title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="Ψ-data_application?data=<?php echo spec_cha_e($solacts['id']);?>" class="btn btn-info btn-xs"title="Solicitar a Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-book"></span></a>
              <?php if(remove_junk($solacts['us_add']) === $usfix): //Solicitud Abierta Sin Asignar?>
                <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                  <?php if($uaenc === '7'): //Usuario Invitado?>
                    <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                  <?php endif;?>
              <?php endif;?>
              <?php $capsec = remove_junk(ucfirst($solacts['us_assign'])); //Funcion Botones?>

              <?php if($solacts['us_are'] <> '6'): //Solicitud No Asignada?><?php if($solacts['us_are'] <> '33'): //Solicitud No Asignada?><?php if($solacts['tip_enc'] <> '4'): //Si es diferente a Rel Exterior?>

                <?php if($capsec === '0'): //-----0-------?>
                    <?php if($uaenc === '1'): //Para usuario Administrador?>
                      <?php if(remove_junk($solacts['solu_act']) === '1'):?>
                        <?php if(remove_junk($solacts['are_assign']) === '20'):?>
                          <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                        <?php endif;?>
                          <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                      <?php elseif(remove_junk($solacts['solu_act']) === '6'):?>
                        <?php if(remove_junk($solacts['are_assign']) === '20' || remove_junk($solacts['are_assign']) === '33'):?>
                          <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                          <?php endif;?>
                          <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                      <?php endif;?>
                    <?php endif;?>

                    <?php if($uaenc === '5'): //Para usuario Operador?>
                      <?php if(remove_junk($solacts['solu_act']) === '3'):?>
                        <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                      <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                        <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                      <?php elseif(remove_junk($solacts['solu_act']) <> '3'):?>
                        <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                        <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                      <?php endif;?>

                    <?php endif;?>

                    <?php if($uaenc === '6'): //Para usuario Supervisor?>
                      <?php if(remove_junk($solacts['solu_act']) === '3'):?>
                        <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                      <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                        <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                      <?php elseif(remove_junk($solacts['solu_act']) <> '3'):?>
                        <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Asignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                        <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                      <?php endif;?>
                    <?php endif;?>
                    <?php if($uaenc === '4'): //Para usuario soporte?>
                      <?php if(remove_junk($solacts['are_assign']) === '20'):?>
                      <?php if(remove_junk($solacts['solu_act']) === '3'):?>
                        <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                      <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                        <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                      <?php elseif(remove_junk($solacts['solu_act']) <> '3'):?>
                        <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                      <?php endif;?>
                      <?php endif;?>
                    <?php endif;?>
                <?php endif; //-----0-------?>

                <?php if($capsec <> '0'): //Solicitud Asignada a Usuario?>
                  <?php if($uaenc === '1'): //Rango Administrador?>
                    <?php if(remove_junk($solacts['solu_act']) === '1'): //Solicitud Diferente a Cualquiera?>
                      <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Reasignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                      <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                    <?php elseif(remove_junk($solacts['solu_act']) === '6'): //Solicitud con Error?>
                      <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Reasignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                      <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                    <?php endif;?>

                  <?php endif;?>

                  <?php if($uaenc === '3'): //Rango Usuario?>
                    <?php if(remove_junk($solacts['solu_act']) === '1'): //Solicitud Diferente a Cualquiera?>
                      <?php if(remove_junk($solacts['us_assign']) === $usfix): //Solicitud con Error (Usuario que subio la Solicitud puede Editar)?>
                        <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                      <?php endif;?>

                    <?php elseif(remove_junk($solacts['solu_act']) === '6'): //Solicitud con Error?>
                        <?php if(remove_junk($solacts['us_assign']) === $usfix): //Solicitud con Error (Usuario que subio la Solicitud puede Editar)?>
                          <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                        <?php endif;?>
                    <?php endif;?>

                  <?php endif;?>

                  <?php if($uaenc === '4'): //Rango Operador?>
                    
                    <?php if(remove_junk($solacts['solu_act']) === '3'):?>
                      <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                    <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                      <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                    <?php elseif(remove_junk($solacts['solu_act']) <> '3'):?>
                      <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                    <?php endif;?>

                  <?php endif;?>

                  <?php if($uaenc === '5'): //Rango Operador?>
                    
                    <?php if(remove_junk($solacts['solu_act']) === '3'): //Solicitud con Error?>
                      <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                    <?php if(remove_junk($solacts['us_add']) === $usfix): //Solicitud con Error (Usuario que subio la Solicitud puede Editar)?>
                      <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                    <?php endif;?>

                    <?php elseif(remove_junk($solacts['solu_act']) === '2'): //Solicitud En Proceso?>
                      <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                      <?php if(remove_junk($solacts['us_add']) === $usfix): //Solicitud con Error?>
                        <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                      <?php endif;?>
                    <?php elseif(remove_junk($solacts['solu_act']) <> '3'): //Solicitud Diferente a Cualquiera?>
                      <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Reasignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                      <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                    <?php endif;?>
                  <?php endif;?>

                  <?php if($uaenc === '6'): //Rango Supervisor?>

                    <?php if(remove_junk($solacts['solu_act']) === '3'): //Solicitud con Error?>
                      <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                      <?php if(remove_junk($solacts['us_add']) === $usfix): //Solicitud con Error (Usuario que subio la Solicitud puede Editar)?>
                        <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                      <?php endif;?>

                    <?php elseif(remove_junk($solacts['solu_act']) === '2'): //Solicitud En Proceso?>
                      <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                      <?php if(remove_junk($solacts['us_add']) === $usfix): //Solicitud con Error?>
                        <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                      <?php endif;?>
                    <?php elseif(remove_junk($solacts['solu_act']) <> '3'): //Solicitud Diferente a Cualquiera?>
                      <a href="rev_solicitud(Cap+).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Reasignar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-random"></span></a>
                      <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                    <?php endif;?>

                  <?php endif;?>
                <?php endif;?>

              <?php endif;?><?php endif;?><?php endif;?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>

  <?php //Ventana Solicitudes (Pendientes) ?>
  <div class="col-md-12"><div class="panel panel-default">
      <div class="panel-headingwarn clearfix">
        <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Pendientes</span></strong>
        <div class="pull-right">
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
        </div>
      </div>
      <div class="panel-body">
        <table class="table table-bordered table-striped" >
          <thead>
            <tr>
              <th class="text-center">#</th>
              <th class="text-center">Tipo:</th>
              <th class="text-center">No:</th>
              <th class="text-center">Origen:</th>
              <th class="text-center">Tipo de Acta:</th>
              <th class="text-center">Nombre:</th>
              <th class="text-center">Fecha de Nacimiento:</th>
              <th class="text-center">Ingreso:</th>
              <th class="text-center">Solicitante:</th>
              <th class="text-center">Prioridad:</th>
              <th class="text-center">Dias:</th>
              <th class="text-center">Estado:</th>
              <th class="text-center">Asignado:</th>
              <th class="text-center">Fecha Asignado:</th>
              <th class="text-center" style="width: 15%;">Acciones:</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($solactpen as $solacts):?>
            <tr>
              <td class="text-center"> <?php echo count_id();?></td>
              <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_acto']); ?>"><?php echo remove_junk($solacts['name_tip_act']); ?></span></td>
              <td class="text-center"> <?php echo remove_junk($solacts['id']); ?></td>
              <td class="text-center"> 
                <?php 
                  if (remove_junk($solacts['name_tip']) === 'Relaciones Exteriores')
                  echo'<span class="label label-danger">Rel Exteriores</span>';
                  elseif (remove_junk($solacts['name_tip']) <> 'Otros')
                  echo remove_junk($solacts['name_tip']);
                ?>
              </td>
              <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
              <td class="text-center"> <?php echo remove_junk($solacts['nom_reg']); ?> <?php echo remove_junk($solacts['apepat_reg']); ?> <?php echo remove_junk($solacts['apemat_reg']); ?></td>
              <td class="text-center"> <?php echo read_dateofftime($solacts['fechnac_reg']); ?></td>
              <td class="text-center"> <?php echo read_date($solacts['first_mov']); ?></td>
              <td class="text-center"> <?php echo remove_junk($solacts['usname']); ?></td>
              <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_priority']); ?>"><?php echo remove_junk($solacts['prio_name']); ?></span></td>
              <td class="text-center">
                <?php 
                  if (dateofftime($solacts['first_mov']) === $fecha)        echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($solacts['first_mov']) === $fecha_1)  echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($solacts['first_mov']) === $fecha_2)  echo '<span class="label label-success">OK</span>';
                  elseif (dateofftime($solacts['first_mov']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                  elseif (dateofftime($solacts['first_mov']) <= $mascin)    echo'<span class="label label-danger">+7D</span>';
                  elseif (dateofftime($solacts['first_mov']) <= $masdos)    echo'<span class="label label-ref">+3D</span>';
                  elseif (dateofftime($solacts['first_mov']) <> 'Otro')     echo '<span class="label label-danger">**ERROR**</span>';
                ?>
              </td>
              <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_status']); ?>"><?php echo remove_junk($solacts['name_tipo']); ?></span></td>
              <td class="text-center"> <?php echo remove_junk($solacts['usassign']); ?></td>
              <td class="text-center"> <?php echo read_date($solacts['first_mov']); ?></td>

              <td class="text-center" <?php //Funcion de Botones?>>
                <a href="view_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <a href="Ψ-data_application?data=<?php echo spec_cha_e($solacts['id']);?>" class="btn btn-info btn-xs"title="Solicitar a Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-book"></span></a>
                <?php if($uaenc === '1'):?>

                  <?php if(remove_junk($solacts['solu_act']) === '6'):?>
                    <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                  <?php elseif(remove_junk($solacts['solu_act']) === '3'):?>
                    <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                  <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                    <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                  <?php endif;?>

                <?php endif;?>

                <?php if($uaenc === '4'):?>

                  <?php if(remove_junk($solacts['solu_act']) === '3'):?>
                    <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                  <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                    <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                  <?php elseif(remove_junk($solacts['solu_act']) <> '3'):?>
                    <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                  <?php endif;?>

                <?php endif;?>

                <?php if($uaenc === '5'): //Operador?>

                  <?php if(remove_junk($solacts['solu_act']) === '6'):?>
                    <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                  <?php elseif(remove_junk($solacts['solu_act']) === '3'):?>
                    <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                  <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                    <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                  <?php endif;?>

                <?php endif;?>

                <?php if($uaenc === '6'):?>

                  <?php if(remove_junk($solacts['solu_act']) === '6'):?>
                    <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                  <?php elseif(remove_junk($solacts['solu_act']) === '3'):?>
                    <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                  <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                    <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                  <?php endif;?>

                <?php endif;?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
  </div></div>

  <?php //Funcion Solicitudes (Error) ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingerr clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes con Error</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>

    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">No:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Fecha de Nacimiento:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Prioridad:</th>
            <th class="text-center">Dias:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        
        <tbody>
          <?php foreach ($solactetc as $solacts):?>
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_acto']); ?>"><?php echo remove_junk($solacts['name_tip_act']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($solacts['id']); ?></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($solacts['nom_reg']); ?> <?php echo remove_junk($solacts['apepat_reg']); ?> <?php echo remove_junk($solacts['apemat_reg']); ?></td>
            <td class="text-center"> <?php echo read_dateofftime($solacts['fechnac_reg']); ?></td>
            <td class="text-center"> <?php echo read_date($solacts['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($solacts['usname']); ?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_priority']); ?>"><?php echo remove_junk($solacts['prio_name']); ?></span></td>
            <td class="text-center">
              <?php 
                if (dateofftime($solacts['first_mov']) === $fecha)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === $fecha_1)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === $fecha_2)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === '')
                echo '<span class="label label-danger">**ERROR**</span>';
                elseif (dateofftime($solacts['first_mov']) <= $mascin)
                echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($solacts['first_mov']) <= $masdos)
                echo'<span class="label label-ref">+3D</span>';
                elseif (dateofftime($solacts['first_mov']) <> 'Otro')
                echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_status']); ?>"><?php echo remove_junk($solacts['name_tipo']); ?></span></td>
            
            <td class="text-center" <?php //Funcion Botones Con Error ?>>
              <a href="view_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <?php if($uaenc === '1'):?>

                <?php if(remove_junk($solacts['us_add']) === $usfix): ?>
                  <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php endif;?>

                <?php if(remove_junk($solacts['solu_act']) === '3'):?>
                  <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>

              <?php endif;?>

              <?php if($uaenc === '4'):?>

                <?php if(remove_junk($solacts['solu_act']) === '3'):?>
                  <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                  <a href="view_solicitud.php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-warning btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php elseif(remove_junk($solacts['solu_act']) <> '3'):?>
                  <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php endif;?>

              <?php endif;?>

              <?php if($uaenc === '6'):?>

                <?php if(remove_junk($solacts['us_add']) === $usfix): ?>
                  <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php endif;?>

                <?php if(remove_junk($solacts['solu_act']) === '3'):?>
                  <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>

              <?php endif;?>

            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>

  <?php //Funcion Solicitudes (Solucionadas) ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Solucionadas o Cerradas 10 Ultimas</span></strong>
      <div class="pull-right">
        <a href="search" class="btn btn-primary"><span class="glyphicon-btn-s glyphicon-search"></span>Buscar Solicitud</a>
        <a href="solicitud_b" class="btn btn-primary"><span class="glyphicon-btn-s glyphicon-search"></span>Ver Todo</a>
      </div>
    </div>

    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">No:</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Fecha de Nacimiento:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center">Trasferido:</th>
            <th class="text-center">Usuario Asigno:</th>
            <th class="text-center">Usuario Atendio:</th>
            <th class="text-center">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($solactsol as $solacts):?>
          <tr>
            <td class="text-center"><?php echo remove_junk($solacts['id']); ?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_acto']); ?>"><?php echo remove_junk($solacts['name_tip_act']); ?></span></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"><?php echo remove_junk($solacts['nom_reg']); ?> <?php echo remove_junk($solacts['apepat_reg']); ?> <?php echo remove_junk($solacts['apemat_reg']); ?></td>
            <td class="text-center"><?php echo read_dateofftime($solacts['fechnac_reg']); ?></td>
            <td class="text-center"><?php echo read_date($solacts['first_mov']); ?></td>
            <td class="text-center"><?php echo remove_junk($solacts['usname']); ?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_status']); ?>"><?php echo remove_junk($solacts['name_tipo']); ?></span></td>
            <td class="text-center">
              <?php 
                if (remove_junk($solacts['us_assign']) === '0') echo'<span class="label label-danger">Sin Asignar</span>';
                elseif (remove_junk($solacts['us_assign']) <> '0') echo read_date($solacts['assign_mov']);
              ?>
            </td>
            <td class="text-center"> <?php echo remove_junk($solacts['usasigmov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($solacts['usatend']); ?></td>
            
            <td class="text-center" <?php //Botones de Solicitudes Solucionadas ?>>
          
              <?php if($uaenc === '1'):?>

                <?php if(remove_junk($solacts['solu_act']) === '4'):?>
                  <a href="view_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php elseif(remove_junk($solacts['solu_act']) === '5'):?>
                  <a href="view_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php endif;?>

                <?php if((read_date_24h($solacts['last_mov'])) > $fecha_mod):?>
                  <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>

              <?php endif;?>

              <?php if($uaenc === '4'):?>

                <?php if(remove_junk($solacts['solu_act']) === '4'):?>
                  <a href="view_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php elseif(remove_junk($solacts['solu_act']) === '5'):?>
                  <a href="view_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php endif;?>

                <?php if((read_date_24h($solacts['last_mov'])) > $fecha_mod):?>
                  <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>
                
              <?php endif;?>

              <?php if($uaenc === '6'):?>

                <?php if(remove_junk($solacts['solu_act']) === '4'):?>
                  <a href="view_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php elseif(remove_junk($solacts['solu_act']) === '5'):?>
                  <a href="view_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php endif;?>

              <?php endif;?>

            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div></div>
<?php endif;?>

<?php if($area === '4'): //4: Mostrar si el Departamento Atencion al Usuario?>
  <?php //Ventana Solicitudes (Abiertas)?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Abiertas</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
        <a href="Ψ-data_request_arch" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-book"></span>Solicitudes de Archivo</a>
        <a href="add_solitip" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Solicitud</a>
      </div>
    </div>

    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center-ar" style="width: 1%;">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Fecha de Nacimiento:</th>
            <th class="text-center">Dias:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center">Asignado:</th>
            <th class="text-center">Fecha Asignado:</th>
            <th class="text-center">Ingresado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($solactgene as $solacts):?>
          <tr>
            <td class="text-center"> <?php echo count_id_1();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_acto']); ?>"><?php echo remove_junk($solacts['name_tip_act']); ?></span></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($solacts['nom_reg']); ?> <?php echo remove_junk($solacts['apepat_reg']); ?> <?php echo remove_junk($solacts['apemat_reg']); ?></td>
            <?php if(remove_junk($solacts['act_name']) === 'Nacimiento'):?>
            <?php if($solacts['fechnac_reg'] > $solacts['fechreg_act']):?>
            <td class="text-center"><span class="label label-danger">Menor que Nacimiento</span></td>
            <?php elseif($solacts['fechnac_reg'] < $solacts['fechreg_act']):?>
            <td class="text-center"> <?php echo read_dateofftime($solacts['fechreg_act']); ?></td>
            <?php elseif($solacts['fechnac_reg'] = $solacts['fechreg_act']):?>
            <td class="text-center"> <?php echo read_dateofftime($solacts['fechreg_act']); ?></td>
            <?php endif;?>
            <?php elseif(remove_junk($solacts['act_name']) === 'Defuncion'):?>
            <td class="text-center">N/A</td>
            <?php elseif(remove_junk($solacts['act_name']) === 'Matrimonio'):?>
            <td class="text-center">N/A</td>
            <?php elseif(remove_junk($solacts['act_name']) <> 'Nacimiento'):?>
            <td class="text-center"> <?php echo read_dateofftime($solacts['fechreg_act']); ?></td>
            <?php endif;?>
            <td class="text-center">
              <?php 
                if (dateofftime($solacts['first_mov']) === $fecha)        echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === $fecha_1)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === $fecha_2)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($solacts['first_mov']) <= $mascin)    echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($solacts['first_mov']) <= $masdos)    echo'<span class="label label-ref">+3D</span>';
                elseif (dateofftime($solacts['first_mov']) <> 'Otro')     echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_status']); ?>"><?php echo remove_junk($solacts['name_tipo']); ?></span></td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($solacts['us_assign']) === '0')
                echo'<span class="label label-danger">Sin Asignar</span>';
                elseif (remove_junk($solacts['us_assign']) <> '0')
                echo remove_junk($solacts['usassign']);
              ?>
            </td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($solacts['assign_mov']) === '')
                echo'<span class="label label-danger">Sin Asignar</span>';
                elseif (remove_junk($solacts['assign_mov']) <> '')
                echo read_date($solacts['assign_mov']);
              ?>
            </td>
            <td class="text-center"> <?php echo read_date($solacts['first_mov']); ?></td>
            <td class="text-center">
              <?php if(remove_junk($solacts['solu_act']) === '3'):?>
                <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <?php elseif(remove_junk($solacts['solu_act']) <> '3'):?>
                <a href="view_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <a href="Ψ-data_application?data=<?php echo spec_cha_e($solacts['id']);?>" class="btn btn-info btn-xs"title="Solicitar a Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-book"></span></a>
                <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                
                <?php if(remove_junk($solacts['tip_det_act']) === '0' OR remove_junk($solacts['tip_det_act']) === '1' AND remove_junk($solacts['us_add']) === $usfix):?>
                  <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>


              <?php endif;?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div></div>

  <?php //Ventana Solicitudes (Pendientes)?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingwarn clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Pendientes</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center" style="width: 20%;">Nombre:</th>
            <th class="text-center">Fecha de Nacimiento:</th>
            <th class="text-center">Dias:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center">Asignado:</th>
            <th class="text-center">Fecha Asignado:</th>
            <th class="text-center">Cadena:</th>
            <th class="text-center">Ingresado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($solactpengene as $solacts):?>
          <tr>
            <td class="text-center"> <?php echo count_id_2();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_acto']); ?>"><?php echo remove_junk($solacts['name_tip_act']); ?></span></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($solacts['nom_reg']); ?> <?php echo remove_junk($solacts['apepat_reg']); ?> <?php echo remove_junk($solacts['apemat_reg']); ?></td>
            <?php if(remove_junk($solacts['act_name']) === 'Nacimiento'):?>

              <?php if($solacts['fechnac_reg'] > $solacts['fechreg_act']):?>
                <td class="text-center"><span class="label label-danger">Menor que Nacimiento</span></td>
              <?php elseif($solacts['fechnac_reg'] < $solacts['fechreg_act']):?>
                <td class="text-center"> <?php echo read_dateofftime($solacts['fechreg_act']); ?></td>
              <?php elseif($solacts['fechnac_reg'] = $solacts['fechreg_act']):?>
                <td class="text-center"> <?php echo read_dateofftime($solacts['fechreg_act']); ?></td>
              <?php endif;?>

            <?php elseif(remove_junk($solacts['act_name']) === 'Defuncion'):?>
              <td class="text-center">N/A</td>
            <?php elseif(remove_junk($solacts['act_name']) === 'Matrimonio'):?>
              <td class="text-center">N/A</td>
            <?php elseif(remove_junk($solacts['act_name']) <> 'Nacimiento'):?>
              <td class="text-center"> <?php echo read_dateofftime($solacts['fechreg_act']); ?></td>
            <?php endif;?>

            <td class="text-center">
              <?php 
                if (dateofftime($solacts['first_mov']) === $fecha)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === $fecha_1)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === $fecha_2)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($solacts['first_mov']) <= $mascin)
                echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($solacts['first_mov']) <= $masdos)
                echo'<span class="label label-ref">+3D</span>';
                elseif (dateofftime($solacts['first_mov']) <> 'Otro')
                echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_status']); ?>"><?php echo remove_junk($solacts['name_tipo']); ?></span></td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($solacts['us_assign']) === '0')
                echo'<span class="label label-danger">Sin Asignar</span>';
                elseif (remove_junk($solacts['us_assign']) <> '0')
                echo remove_junk($solacts['usassign']);
              ?>
            </td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($solacts['assign_mov']) === '')
                echo'<span class="label label-danger">Sin Asignar</span>';
                elseif (remove_junk($solacts['assign_mov']) <> '')
                echo read_date($solacts['assign_mov']);
              ?>
            </td>
            <td class="text-center">
            <?php if (remove_junk($solacts['cad_act']) === '')
              echo'<p>N/A</p>';
              else
              echo remove_junk($solacts['cad_act']);?></td>
            <td class="text-center"> <?php echo read_date($solacts['first_mov']); ?></td>
            <td class="text-center">
              <a href="view_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <a href="Ψ-data_application?data=<?php echo spec_cha_e($solacts['id']);?>" class="btn btn-info btn-xs"title="Solicitar a Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-book"></span></a>
              <?php if(remove_junk($solacts['tip_det_act']) === '0' OR remove_junk($solacts['tip_det_act']) === '1' AND remove_junk($solacts['us_add']) === $usfix):?>
                <a href="rev_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>

  <?php //Ventana Solicitudes (Errores)?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingerr clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes con Errores</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>

     <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center" style="width: 20%;">Nombre:</th>
            <th class="text-center">Fecha de Nacimiento:</th>
            <th class="text-center">Dias:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center">Asignado:</th>
            <th class="text-center">Fecha Asignado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
            <th class="text-center">Ingresado:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($solacterrgene as $solacts):?>
          <tr>
            <td class="text-center"> <?php echo count_id_2();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_acto']); ?>"><?php echo remove_junk($solacts['name_tip_act']); ?></span></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($solacts['nom_reg']); ?> <?php echo remove_junk($solacts['apepat_reg']); ?> <?php echo remove_junk($solacts['apemat_reg']); ?></td>
            
            <?php if(remove_junk($solacts['act_name']) === 'Nacimiento'):?>

               <?php if($solacts['fechnac_reg'] > $solacts['fechreg_act']):?>
                <td class="text-center"><span class="label label-danger">Menor que Nacimiento</span></td>
              <?php elseif($solacts['fechnac_reg'] < $solacts['fechreg_act']):?>
                <td class="text-center"> <?php echo read_dateofftime($solacts['fechreg_act']); ?></td>
              <?php elseif($solacts['fechnac_reg'] = $solacts['fechreg_act']):?>
                <td class="text-center"> <?php echo read_dateofftime($solacts['fechreg_act']); ?></td>
              <?php endif;?>

             <?php elseif(remove_junk($solacts['act_name']) === 'Defuncion'):?>
              <td class="text-center">N/A</td>
            <?php elseif(remove_junk($solacts['act_name']) === 'Matrimonio'):?>
              <td class="text-center">N/A</td>
            <?php elseif(remove_junk($solacts['act_name']) <> 'Nacimiento'):?>
              <td class="text-center"> <?php echo read_dateofftime($solacts['fechreg_act']); ?></td>
            <?php endif;?>

             <td class="text-center">
              <?php 
                if (dateofftime($solacts['first_mov']) === $fecha)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === $fecha_1)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === $fecha_2)
                echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($solacts['first_mov']) === '')
                echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($solacts['first_mov']) <= $mascin)
                echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($solacts['first_mov']) <= $masdos)
                echo'<span class="label label-ref">+3D</span>';
                elseif (dateofftime($solacts['first_mov']) <> 'Otro')
                echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_status']); ?>"><?php echo remove_junk($solacts['name_tipo']); ?></span></td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($solacts['us_assign']) === '0')
                echo'<span class="label label-danger">Sin Asignar</span>';
                elseif (remove_junk($solacts['us_assign']) <> '0')
                echo remove_junk($solacts['usassign']);
              ?>
              </td>
              <td class="text-center"> 
              <?php 
                if (remove_junk($solacts['assign_mov']) === '')
                echo'<span class="label label-danger">Sin Asignar</span>';
                elseif (remove_junk($solacts['assign_mov']) <> '')
                echo read_date($solacts['assign_mov']);
              ?>
            </td>
            <td class="text-center">
              <?php if(remove_junk($solacts['solu_act']) === '3'):?>
                <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <?php elseif(remove_junk($solacts['solu_act']) === '2'):?>
                <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <?php elseif(remove_junk($solacts['solu_act']) <> '3'):?>
                <a href="view_solicitud.php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <a href="edit_solicitud.php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <?php endif;?>
            </td>
            <td class="text-center"> <?php echo read_date($solacts['first_mov']); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>

  <?php //Ventana Solicitudes (Resueltos)?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Solucionadas o Cerradas 10 Ultimas</span></strong>
    </div>

    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center" style="width: 1%;">Tipo:</th>
            <th class="text-center" style="width: 1%;">Tipo de Acta:</th>
            <th class="text-center" style="width: 20%;">Nombre:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center">Asignado:</th>
            <th class="text-center">Fecha Asignado:</th>
            <th class="text-center">Cadena:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
            <th class="text-center">Usuario Agrega:</th>
            <th class="text-center">Ingresado:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($solactsolgene as $solacts):?>
          <tr>
            <td class="text-center"> <?php echo count_id_4();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_acto']); ?>"><?php echo remove_junk($solacts['name_tip_act']); ?></span></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($solacts['nom_reg']); ?> <?php echo remove_junk($solacts['apepat_reg']); ?> <?php echo remove_junk($solacts['apemat_reg']); ?></td>

            <td class="text-center"><span class="label <?php echo remove_junk($solacts['label_status']); ?>"><?php echo remove_junk($solacts['name_tipo']); ?></span></td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($solacts['us_assign']) === '0')
                echo'<span class="label label-danger">Sin Asignar</span>';
                elseif (remove_junk($solacts['us_assign']) <> '0')
                echo remove_junk($solacts['usassign']);
              ?>
            </td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($solacts['assign_mov']) === '')
                echo'<span class="label label-danger">Sin Asignar</span>';
                elseif (remove_junk($solacts['assign_mov']) <> '')
                echo read_date($solacts['assign_mov']);
              ?>
            </td>
            <td class="text-center">
              <?php if (remove_junk($solacts['cad_act']) === '')
              echo'<p>N/A</p>';
              else
              echo remove_junk($solacts['cad_act']);?>
            </td>

            <td class="text-center">
              <a href="view_solicitud.php?id=<?php echo (int)$solacts['id'];?>>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
            </td>
            <td class="text-center"> <?php echo remove_junk($solacts['usname']); ?></td> 
            <td class="text-center"> <?php echo read_date($solacts['first_mov']); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>
<?php endif;?>

<?php if($area === '20'): //20: Mostrar si el Departamento Captura?>
  <?php //Ventana Solicitudes (Abiertas)?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Abiertas</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
        <a href="Ψ-data_request_arch" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-book"></span>Solicitudes de Archivo</a>
        <a href="add_solitip" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Solicitud</a>
      </div>
    </div>

    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">No:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Fecha Asignado:</th>
            <th class="text-center">Prioridad:</th>
            <th class="text-center">Dias:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($captusare as $capts):?>
          <tr>
            <td class="text-center"><?php echo count_id();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_acto']); ?>"><?php echo remove_junk($capts['name_tip_act']); ?></span></td>
            <td class="text-center"><?php echo remove_junk($capts['id']); ?></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"><?php echo remove_junk($capts['nom_reg']); ?> <?php echo remove_junk($capts['apepat_reg']); ?> <?php echo remove_junk($capts['apemat_reg']); ?></td>
            <td class="text-center"><?php echo read_date($capts['first_mov']); ?></td>
            <td class="text-center"><?php echo remove_junk($capts['usname']); ?></td> 
            <td class="text-center"><?php echo read_date($capts['assign_mov']); ?></td>
            <td class="text-center">
              <?php 
                if (remove_junk($capts['prio_name']) === 'Urgente')     echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($capts['prio_name']) === 'Alta')    echo'<span class="label label-ref">Alta</span>';
                elseif (remove_junk($capts['prio_name']) === 'Normal')  echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($capts['prio_name']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['prio_name']) === 'ERROR')   echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($capts['prio_name']) <> 'Otro')     echo remove_junk($capts['prio_name']);
              ?>
            </td>
            <td class="text-center">
              <?php 
                if (dateofftime($capts['first_mov']) === $fecha)        echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_1)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_2)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($capts['first_mov']) <= $mascin)    echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($capts['first_mov']) <= $masdos)    echo'<span class="label label-ref">+3D</span>';
                elseif (dateofftime($capts['first_mov']) <> 'Otro')     echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_status']); ?>"><?php echo remove_junk($capts['name_tipo']); ?></span></td>
            </td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="report_solENVIMP.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-print"></span></a>
              <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="Ψ-data_application?data=<?php echo spec_cha_e($capts['id']);?>" class="btn btn-info btn-xs"title="Solicitar a Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-book"></span></a>
              <?php if($uarea === '20'):?>
                <?php if(remove_junk($capts['solu_act']) === '1'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-accept btn-xs"title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) === '6'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-warning btn-xs"title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>
              <?php endif;?> 
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>

  <?php //Ventana Solicitudes (Pendientes)?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingwarn clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Pendientes</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>

    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">No:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Prioridad:</th>
            <th class="text-center">Dias:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($captpen as $capts):?>
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_acto']); ?>"><?php echo remove_junk($capts['name_tip_act']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($capts['id']); ?></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($capts['nom_reg']); ?> <?php echo remove_junk($capts['apepat_reg']); ?> <?php echo remove_junk($capts['apemat_reg']); ?></td>
            <td class="text-center"> <?php echo read_date($capts['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($capts['usname']); ?></td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($capts['prio_name']) === 'Urgente')     echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($capts['prio_name']) === 'Alta')    echo'<span class="label label-ref">Alta</span>';
                elseif (remove_junk($capts['prio_name']) === 'Normal')  echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($capts['prio_name']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['prio_name']) === 'ERROR')   echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($capts['prio_name']) <> 'Otro')     echo remove_junk($capts['prio_name']);
              ?>
            </td>
            <td class="text-center">
              <?php 
                if (dateofftime($capts['first_mov']) === $fecha)        echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_1)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_2)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($capts['first_mov']) <= $mascin)    echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($capts['first_mov']) <= $masdos)    echo'<span class="label label-ref">+3D</span>';
                elseif (dateofftime($capts['first_mov']) <> 'Otro')     echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_status']); ?>"><?php echo remove_junk($capts['name_tipo']); ?></span></td>
            <td class="text-center">
              <a href="report_solENVIMP.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-print"></span></a>
              <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="Ψ-data_application?data=<?php echo spec_cha_e($capts['id']);?>" class="btn btn-info btn-xs"title="Solicitar a Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-book"></span></a>
              <?php if($uarea === '20'):?>
                <?php if(remove_junk($capts['solu_act']) === '3'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php endif;?>
              <?php endif;?> 
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>

  <?php //Ventana Solicitudes (Errores)?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingerr clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes con Errores</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>

    <div class="panel-body">
      <table class="table table-bordered" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">No:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Prioridad:</th>
            <th class="text-center">Dias:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($captetc as $capts):?>
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_acto']); ?>"><?php echo remove_junk($capts['name_tip_act']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($capts['id']); ?></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($capts['nom_reg']); ?> <?php echo remove_junk($capts['apepat_reg']); ?> <?php echo remove_junk($capts['apemat_reg']); ?></td>
            <td class="text-center"> <?php echo read_date($capts['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($capts['usname']); ?></td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($capts['prio_name']) === 'Urgente')     echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($capts['prio_name']) === 'Alta')    echo'<span class="label label-ref">Alta</span>';
                elseif (remove_junk($capts['prio_name']) === 'Normal')  echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($capts['prio_name']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['prio_name']) === 'ERROR')   echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($capts['prio_name']) <> 'Otro')     echo remove_junk($capts['prio_name']);
              ?>
            </td>
            <td class="text-center">
              <?php 
                if (dateofftime($capts['first_mov']) === $fecha)        echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_1)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_2)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($capts['first_mov']) <= $mascin)    echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($capts['first_mov']) <= $masdos)    echo'<span class="label label-ref">+3D</span>';
                elseif (dateofftime($capts['first_mov']) <> 'Otro')     echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_status']); ?>"><?php echo remove_junk($capts['name_tipo']); ?></span></td>
            <td class="text-center">
              <a href="report_solENVIMP.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-print"></span></a>
              <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <?php if($uarea === '20'):?>
                <?php if(remove_junk($capts['solu_act']) === '3'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php endif;?>
              <?php endif;?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>

  <?php //Ventana Solicitudes (Resueltos)?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Solucionadas o Cerradas 10 Ultimas</span></strong>
    </div>

    <div class="panel-body">
      <table class="table table-bordered" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">No:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($captsol as $capts):?>
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_acto']); ?>"><?php echo remove_junk($capts['name_tip_act']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($capts['id']); ?></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($capts['nom_reg']); ?> <?php echo remove_junk($capts['apepat_reg']); ?> <?php echo remove_junk($capts['apemat_reg']); ?></td>
            <td class="text-center"> <?php echo read_date($capts['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($capts['usname']); ?></td>
            <td class="text-center"> 
              <?php if (remove_junk($capts['name_tipo']) === 'Solucionado')     echo'<span class="label label-success">Solucionado</span>';
              elseif (remove_junk($capts['name_tipo']) === 'En Proceso')        echo'<span class="label label-ref">Pendiente</span>';
              elseif (remove_junk($capts['name_tipo']) === 'Abierto')           echo '<span class="label label-success">Abierto</span>';
              elseif (remove_junk($capts['name_tipo']) === 'Cerrado')           echo '<span class="label label-danger">Cerrado</span>';
              elseif (remove_junk($capts['name_tipo']) === 'Editado')           echo '<span class="label label-tip">Editado</span>';
              elseif (remove_junk($capts['name_tipo']) === 'Revisar')           echo '<span class="label label-danger">Revisar --></span>';
              elseif (remove_junk($capts['name_tipo']) === 'Revisar')           echo '<span class="label label-danger">*ERROR*</span>';
              elseif (remove_junk($capts['name_tipo']) === 'Error')             echo '<span class="label label-danger">Error</span>';
              elseif (remove_junk($capts['name_tipo']) <> 'Otro')               echo remove_junk($capts['name_tipo']);
              ?>
            </td>

            <td class="text-center">
              <a href="report_solENVIMP.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-print"></span></a>
              <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <?php if($urank === '1'):?>
                <?php if(remove_junk($capts['solu_act']) === '3'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php endif;?>
                <?php if((read_date_24h($capts['last_mov'])) > $fecha_mod):?>
                  <a href="rev_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>
                
              <?php endif;?>

              <?php if($urank === '3'):?>

                <?php if(remove_junk($capts['solu_act']) === '3'):?>
                  <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                  <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                  <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php endif;?>

                <?php if((read_date_24h($capts['last_mov'])) > $fecha_mod):?>
                  <a href="rev_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>
                
              <?php endif;?>

              <?php if($urank === '4'):?>

                <?php if(remove_junk($capts['solu_act']) === '3'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php endif;?>

                <?php if((read_date_24h($capts['last_mov'])) > $fecha_mod):?>
                  <a href="rev_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>
                
              <?php endif;?>
            
            </td>

          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div></div>
<?php endif;?>

<?php if($area <> '1'):?>
<?php if($area <> '4'):?>
<?php if($area <> '20'):?>
<?php if($area <> '33'):?>
  <?php //Ventana Solicitudes (Abiertas)?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Abiertas</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
        <a href="Ψ-data_request_arch" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-book"></span>Solicitudes de Archivo</a>
        <a href="add_solitip" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Solicitud</a>
      </div>
    </div>

    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">No:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Prioridad:</th>
            <th class="text-center">Dias:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($corrare_gene as $capts):?>
          <tr>
            <td class="text-center"><?php echo count_id();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_acto']); ?>"><?php echo remove_junk($capts['name_tip_act']); ?></span></td>
            <td class="text-center"><?php echo remove_junk($capts['id']); ?></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$capts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"><?php echo remove_junk($capts['nom_reg']); ?> <?php echo remove_junk($capts['apepat_reg']); ?> <?php echo remove_junk($capts['apemat_reg']); ?></td>
            <td class="text-center"><?php echo read_date($capts['first_mov']); ?></td>
            <td class="text-center"><?php echo remove_junk($capts['usname']); ?></td> 
            <td class="text-center">
              <?php 
                if (remove_junk($capts['prio_name']) === 'Urgente')     echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($capts['prio_name']) === 'Alta')    echo'<span class="label label-ref">Alta</span>';
                elseif (remove_junk($capts['prio_name']) === 'Normal')  echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($capts['prio_name']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['prio_name']) === 'ERROR')   echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($capts['prio_name']) <> 'Otro')     echo remove_junk($capts['prio_name']);
              ?>
            </td>
            <td class="text-center">
              <?php 
                if (dateofftime($capts['first_mov']) === $fecha)        echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_1)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_2)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($capts['first_mov']) <= $mascin)    echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($capts['first_mov']) <= $masdos)    echo'<span class="label label-ref">+3D</span>';
                elseif (dateofftime($capts['first_mov']) <> 'Otro')     echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_status']); ?>"><?php echo remove_junk($capts['name_tipo']); ?></span></td>
            </td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="report_solENVIMP?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-print"></span></a>
              <a href="view_solicitud?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="Ψ-data_application?data=<?php echo spec_cha_e($capts['id']);?>" class="btn btn-info btn-xs"title="Solicitar a Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-book"></span></a>
              <?php if(remove_junk($capts['us_add']) === $usfix): //Solicitud con Error (Usuario que subio la Solicitud puede Editar)?>
                <a href="edit_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <?php endif;?>
              <?php if(remove_junk($capts['solu_act']) === '1'):?>
                  <a href="rev_solicitud?id=<?php echo (int)$capts['id'];?>" class="btn btn-accept btn-xs"title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) === '6'):?>
                  <a href="rev_solicitud?id=<?php echo (int)$capts['id'];?>" class="btn btn-warning btn-xs"title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>

  <?php //Ventana Solicitudes (Pendientes)?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingwarn clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Pendientes</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>

    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">No:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Prioridad:</th>
            <th class="text-center">Dias:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($corrpen_gene as $capts):?>
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_acto']); ?>"><?php echo remove_junk($capts['name_tip_act']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($capts['id']); ?></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$capts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($capts['nom_reg']); ?> <?php echo remove_junk($capts['apepat_reg']); ?> <?php echo remove_junk($capts['apemat_reg']); ?></td>
            <td class="text-center"> <?php echo read_date($capts['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($capts['usname']); ?></td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($capts['prio_name']) === 'Urgente')     echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($capts['prio_name']) === 'Alta')    echo'<span class="label label-ref">Alta</span>';
                elseif (remove_junk($capts['prio_name']) === 'Normal')  echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($capts['prio_name']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['prio_name']) === 'ERROR')   echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($capts['prio_name']) <> 'Otro')     echo remove_junk($capts['prio_name']);
              ?>
            </td>
            <td class="text-center">
              <?php 
                if (dateofftime($capts['first_mov']) === $fecha)        echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_1)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_2)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($capts['first_mov']) <= $mascin)    echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($capts['first_mov']) <= $masdos)    echo'<span class="label label-ref">+3D</span>';
                elseif (dateofftime($capts['first_mov']) <> 'Otro')     echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_status']); ?>"><?php echo remove_junk($capts['name_tipo']); ?></span></td>
            <td class="text-center">
              <a href="report_solENVIMP.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-print"></span></a>
              <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <a href="Ψ-data_application?data=<?php echo spec_cha_e($capts['id']);?>" class="btn btn-info btn-xs"title="Solicitar a Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-book"></span></a>
              
              <?php if(remove_junk($capts['us_add']) === $usfix): //Solicitud con Error (Usuario que subio la Solicitud puede Editar)?>
                <a href="edit_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <?php endif;?>
              <?php if(remove_junk($capts['solu_act']) === '2'):?>
                <a href="rev_solicitud?id=<?php echo (int)$capts['id'];?>" class="btn btn-accept btn-xs"title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
              <?php endif;?>

            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>

  <?php //Ventana Solicitudes (Errores)?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingerr clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes con Errores</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>

    <div class="panel-body">
      <table class="table table-bordered" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">No:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Prioridad:</th>
            <th class="text-center">Dias:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($corretc_gene as $capts):?>
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_acto']); ?>"><?php echo remove_junk($capts['name_tip_act']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($capts['id']); ?></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($capts['nom_reg']); ?> <?php echo remove_junk($capts['apepat_reg']); ?> <?php echo remove_junk($capts['apemat_reg']); ?></td>
            <td class="text-center"> <?php echo read_date($capts['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($capts['usname']); ?></td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($capts['prio_name']) === 'Urgente')     echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($capts['prio_name']) === 'Alta')    echo'<span class="label label-ref">Alta</span>';
                elseif (remove_junk($capts['prio_name']) === 'Normal')  echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($capts['prio_name']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['prio_name']) === 'ERROR')   echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($capts['prio_name']) <> 'Otro')     echo remove_junk($capts['prio_name']);
              ?>
            </td>
            <td class="text-center">
              <?php 
                if (dateofftime($capts['first_mov']) === $fecha)        echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_1)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_2)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($capts['first_mov']) <= $mascin)    echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($capts['first_mov']) <= $masdos)    echo'<span class="label label-ref">+3D</span>';
                elseif (dateofftime($capts['first_mov']) <> 'Otro')     echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_status']); ?>"><?php echo remove_junk($capts['name_tipo']); ?></span></td>
            <td class="text-center">
              <a href="report_solENVIMP.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-print"></span></a>
              <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php if(remove_junk($capts['us_add']) === $usfix): //Solicitud con Error (Usuario que subio la Solicitud puede Editar)?>
                  <a href="edit_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php endif;?>
                <?php if(remove_junk($capts['solu_act']) === '3'):?>
                  <a href="rev_solicitud?id=<?php echo (int)$capts['id'];?>" class="btn btn-accept btn-xs"title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>

  <?php //Ventana Solicitudes (Resueltos)?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Solucionadas o Cerradas 10 Ultimas</span></strong>
    </div>

    <div class="panel-body">
      <table class="table table-bordered" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">No:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($corrsol_gene as $capts):?>
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_acto']); ?>"><?php echo remove_junk($capts['name_tip_act']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($capts['id']); ?></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($capts['nom_reg']); ?> <?php echo remove_junk($capts['apepat_reg']); ?> <?php echo remove_junk($capts['apemat_reg']); ?></td>
            <td class="text-center"> <?php echo read_date($capts['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($capts['usname']); ?></td>
            <td class="text-center"> 
              <?php if (remove_junk($capts['name_tipo']) === 'Solucionado')     echo'<span class="label label-success">Solucionado</span>';
              elseif (remove_junk($capts['name_tipo']) === 'En Proceso')        echo'<span class="label label-ref">Pendiente</span>';
              elseif (remove_junk($capts['name_tipo']) === 'Abierto')           echo '<span class="label label-success">Abierto</span>';
              elseif (remove_junk($capts['name_tipo']) === 'Cerrado')           echo '<span class="label label-danger">Cerrado</span>';
              elseif (remove_junk($capts['name_tipo']) === 'Editado')           echo '<span class="label label-tip">Editado</span>';
              elseif (remove_junk($capts['name_tipo']) === 'Revisar')           echo '<span class="label label-danger">Revisar --></span>';
              elseif (remove_junk($capts['name_tipo']) === 'Revisar')           echo '<span class="label label-danger">*ERROR*</span>';
              elseif (remove_junk($capts['name_tipo']) === 'Error')             echo '<span class="label label-danger">Error</span>';
              elseif (remove_junk($capts['name_tipo']) <> 'Otro')               echo remove_junk($capts['name_tipo']);
              ?>
            </td>

            <td class="text-center">
              <a href="report_solENVIMP.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-print"></span></a>
              <a href="view_solicitud?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <?php if($urank === '1'):?>
                <?php if(remove_junk($capts['solu_act']) === '3'):?>
                  <a href="rev_solicitud?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                  <a href="rev_solicitud?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                  <a href="rev_solicitud?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php endif;?>
                <?php if((read_date_24h($capts['last_mov'])) > $fecha_mod):?>
                  <a href="rev_solicitud?id=<?php echo (int)$capts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>
                
              <?php endif;?>

              <?php if($urank === '3'):?>

                <?php if(remove_junk($capts['solu_act']) === '3'):?>
                  <a href="view_solicitud?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                  <a href="view_solicitud?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                  <a href="view_solicitud?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php endif;?>

                <?php if((read_date_24h($capts['last_mov'])) > $fecha_mod):?>
                  <a href="rev_solicitud?id=<?php echo (int)$capts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>
                
              <?php endif;?>

              <?php if($urank === '4'):?>

                <?php if(remove_junk($capts['solu_act']) === '3'):?>
                  <a href="rev_solicitud?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                  <a href="rev_solicitud?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                  <a href="rev_solicitud?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php endif;?>

                <?php if((read_date_24h($capts['last_mov'])) > $fecha_mod):?>
                  <a href="rev_solicitud?id=<?php echo (int)$capts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>
                
              <?php endif;?>
            
            </td>

          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div></div>
<?php endif;?>
<?php endif;?>
<?php endif;?>
<?php endif;?>

<?php if($area === '33' || $userid === '1'): //33: Mostrar si el Departamento Captura?>
  <?php //Ventana Solicitudes (Abiertas)?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Abiertas</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
        <a href="add_solitip" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Solicitud</a>
      </div>
    </div>

    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">No:</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Origen:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Prioridad:</th>
            <th class="text-center">Dias:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($captusare_gene as $capts):?>
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"> <?php echo remove_junk($capts['id']); ?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_acto']); ?>"><?php echo remove_junk($capts['name_tip_act']); ?></span></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> 
              <?php if (remove_junk($capts['name_tip']) === 'Relaciones Exteriores')
              echo'<span class="label label-danger">Rel Exteriores</span>';
              elseif (remove_junk($capts['name_tip']) <> 'Otros')
              echo remove_junk($capts['name_tip']);
              ?>
            </td>
            <td class="text-center"> <?php echo remove_junk($capts['nom_reg']); ?> <?php echo remove_junk($capts['apepat_reg']); ?> <?php echo remove_junk($capts['apemat_reg']); ?></td>
            <td class="text-center"> <?php echo read_date($capts['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($capts['usname']); ?></td> 
            <td class="text-center">
              <?php 
                if (remove_junk($capts['prio_name']) === 'Urgente')     echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($capts['prio_name']) === 'Alta')    echo'<span class="label label-ref">Alta</span>';
                elseif (remove_junk($capts['prio_name']) === 'Normal')  echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($capts['prio_name']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['prio_name']) === 'ERROR')   echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($capts['prio_name']) <> 'Otro')     echo remove_junk($capts['prio_name']);
              ?>
            </td>
            <td class="text-center">
              <?php 
                if (dateofftime($capts['first_mov']) === $fecha)          echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_1)    echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_2)    echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === '')          echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($capts['first_mov']) <= $mascin)      echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($capts['first_mov']) <= $masdos)      echo'<span class="label label-ref">+3D</span>';
                elseif (dateofftime($capts['first_mov']) <> 'Otro')       echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_status']); ?>"><?php echo remove_junk($capts['name_tipo']); ?></span></td>
            </td>

            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="report_solENVIMP.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-print"></span></a>
              <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <?php if($uarea === '33'):?>
                <?php if(remove_junk($capts['us_add']) === $usfix): //Solicitud Abierta Sin Asignar?>
                  <a href="edit_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                <?php endif;?>
                <?php if(remove_junk($capts['solu_act']) === '1'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-accept btn-xs"title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) === '6'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-warning btn-xs"title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>
              <?php endif;?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div></div>

  <?php //Ventana Solicitudes (Pendientes)?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingwarn clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Pendientes</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>

    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">No:</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Prioridad:</th>
            <th class="text-center">Dias:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($captpen_gene as $capts):?>
          <tr>
            <td class="text-center"> <?php echo count_id_2();?></td>
            <td class="text-center"> <?php echo remove_junk($capts['id']); ?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_acto']); ?>"><?php echo remove_junk($capts['name_tip_act']); ?></span></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($capts['nom_reg']); ?> <?php echo remove_junk($capts['apepat_reg']); ?> <?php echo remove_junk($capts['apemat_reg']); ?></td>
            <td class="text-center"> <?php echo read_date($capts['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($capts['usname']); ?></td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($capts['prio_name']) === 'Urgente')     echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($capts['prio_name']) === 'Alta')    echo'<span class="label label-ref">Alta</span>';
                elseif (remove_junk($capts['prio_name']) === 'Normal')  echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($capts['prio_name']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['prio_name']) === 'ERROR')   echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($capts['prio_name']) <> 'Otro')     echo remove_junk($capts['prio_name']);
              ?>
            </td>
            <td class="text-center">
              <?php 
                if (dateofftime($capts['first_mov']) === $fecha)        echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_1)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_2)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($capts['first_mov']) <= $mascin)    echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($capts['first_mov']) <= $masdos)    echo'<span class="label label-ref">+3D</span>';
                elseif (dateofftime($capts['first_mov']) <> 'Otro')     echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_status']); ?>"><?php echo remove_junk($capts['name_tipo']); ?></span></td>
            
            <td class="text-center">
              <a href="report_solENVIMP.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-print"></span></a>
              <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <?php if($uarea === '33'):?>
                <?php if(remove_junk($capts['solu_act']) === '3'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"title="Atender" data-toggle="tooltip"><span class="glyphicon-btn-s  glyphicon-share"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"title="Atender" data-toggle="tooltip"><span class="glyphicon-btn-s  glyphicon-share"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Atender" data-toggle="tooltip"><span class="glyphicon-btn-s  glyphicon-share"></span></a>
                <?php endif;?>
              <?php endif;?> 
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div></div>

  <?php //Ventana Solicitudes (Errores)?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingerr clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes con Errores</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      </div>
    </div>
    
    <div class="panel-body">
      <table class="table table-bordered" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">No:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Prioridad:</th>
            <th class="text-center">Dias:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($captetc_gene as $capts):?>
          <tr>
            <td class="text-center"> <?php echo count_id_3();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_acto']); ?>"><?php echo remove_junk($capts['name_tip_act']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($capts['id']); ?></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"> <?php echo remove_junk($capts['nom_reg']); ?> <?php echo remove_junk($capts['apepat_reg']); ?> <?php echo remove_junk($capts['apemat_reg']); ?></td>
            <td class="text-center"> <?php echo read_date($capts['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($capts['usname']); ?></td>
            <td class="text-center"> 
              <?php 
                if (remove_junk($capts['prio_name']) === 'Urgente')     echo'<span class="label label-danger">Urgente</span>';
                elseif (remove_junk($capts['prio_name']) === 'Alta')    echo'<span class="label label-ref">Alta</span>';
                elseif (remove_junk($capts['prio_name']) === 'Normal')  echo '<span class="label label-success">Normal</span>';
                elseif (remove_junk($capts['prio_name']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['prio_name']) === 'ERROR')   echo '<span class="label label-danger">ERROR</span>';
                elseif (remove_junk($capts['prio_name']) <> 'Otro')     echo remove_junk($capts['prio_name']);
              ?>
            </td>
            <td class="text-center">
              <?php 
                if (dateofftime($capts['first_mov']) === $fecha)        echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_1)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === $fecha_2)  echo '<span class="label label-success">OK</span>';
                elseif (dateofftime($capts['first_mov']) === '')        echo '<span class="label label-danger">*ERROR*</span>';
                elseif (dateofftime($capts['first_mov']) <= $mascin)    echo'<span class="label label-danger">+7D</span>';
                elseif (dateofftime($capts['first_mov']) <= $masdos)    echo'<span class="label label-ref">+3D</span>';
                elseif (dateofftime($capts['first_mov']) <> 'Otro')     echo '<span class="label label-danger">**ERROR**</span>';
              ?>
            </td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_status']); ?>"><?php echo remove_junk($capts['name_tipo']); ?></span></td>
            
            <td class="text-center">
              <a href="report_solENVIMP.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-print"></span></a>
              <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <?php if($uarea === '33'):?>
                <?php if(remove_junk($capts['solu_act']) === '3'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"title="Atender" data-toggle="tooltip"><span class="glyphicon-btn-s  glyphicon-share"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"title="Atender" data-toggle="tooltip"><span class="glyphicon-btn-s  glyphicon-share"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Atender" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-share"></span></a>
                <?php endif;?>
              <?php endif;?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div></div>

  <?php //Ventana Solicitudes (Resueltos)?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Solucionadas o Cerradas 10 Ultimas</span></strong>
    </div>
    <div class="panel-body">
      <table class="table table-bordered" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Tipo:</th>
            <th class="text-center">No:</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Estado:</th>
            <th class="text-center" style="width: 15%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($captsol_gene as $capts):?>
          <tr>
            <td class="text-center"><?php echo count_id_4();?></td>
            <td class="text-center"><span class="label <?php echo remove_junk($capts['label_acto']); ?>"><?php echo remove_junk($capts['name_tip_act']); ?></span></td>
            <td class="text-center"><?php echo remove_junk($capts['id']); ?></td>
            <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',$solacts['tip_act']); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
            <td class="text-center"><?php echo remove_junk($capts['nom_reg']); ?> <?php echo remove_junk($capts['apepat_reg']); ?> <?php echo remove_junk($capts['apemat_reg']); ?></td>
            <td class="text-center"><?php echo read_date($capts['first_mov']); ?></td>
            <td class="text-center"><?php echo remove_junk($capts['usname']); ?></td>
            <td class="text-center">
              <?php 
                if (remove_junk($capts['name_tipo']) === 'Solucionado')     echo'<span class="label label-success">Solucionado</span>';
                elseif (remove_junk($capts['name_tipo']) === 'En Proceso')  echo'<span class="label label-ref">Pendiente</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Abierto')     echo '<span class="label label-success">Abierto</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Cerrado')     echo '<span class="label label-danger">Cerrado</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Editado')     echo '<span class="label label-tip">Editado</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Revisar')     echo '<span class="label label-danger">Revisar --></span>';
                elseif (remove_junk($capts['name_tipo']) === 'Revisar')     echo '<span class="label label-danger">*ERROR*</span>';
                elseif (remove_junk($capts['name_tipo']) === 'Error')       echo '<span class="label label-danger">Error</span>';
                elseif (remove_junk($capts['name_tipo']) <> 'Otro')         echo remove_junk($capts['name_tipo']);
              ?>
            </td>
            <td class="text-center">
              <a href="report_solENVIMP.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-print"></span></a>
              <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              <?php if($urank === '1'):?>

                <?php if(remove_junk($capts['solu_act']) === '3'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"title="Atender" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-share"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"title="Atender" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-share"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Atender" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-share"></span></a>
                <?php endif;?>

                <?php if((read_date_24h($capts['last_mov'])) > $fecha_mod):?>
                  <a href="rev_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>
                
              <?php endif;?>

              <?php if($urank === '3'):?>

                <?php if(remove_junk($capts['solu_act']) === '3'):?>
                  <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                  <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                  <a href="view_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
                <?php endif;?>

                <?php if((read_date_24h($capts['last_mov'])) > $fecha_mod):?>
                  <a href="rev_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>
              <?php endif;?>
              <?php if($urank === '4'):?>
                <?php if(remove_junk($capts['solu_act']) === '3'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-danger btn-xs"title="Atender" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-share"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) === '2'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>>" class="btn btn-warning btn-xs"title="Atender" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-share"></span></a>
                <?php elseif(remove_junk($capts['solu_act']) <> '3'):?>
                  <a href="rev_solicitud(Cap).php?id=<?php echo (int)$capts['id'];?>" class="btn btn-info btn-xs"title="Atender" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-share"></span></a>
                <?php endif;?>
                <?php if((read_date_24h($capts['last_mov'])) > $fecha_mod):?>
                  <a href="rev_solicitud.php?id=<?php echo (int)$capts['id'];?>" class="btn btn-accept btn-xs"title="Responder" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th"></span></a>
                <?php endif;?>
              <?php endif;?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>
<?php endif;?>


<?php include_once('layouts/footer.php'); ?>
