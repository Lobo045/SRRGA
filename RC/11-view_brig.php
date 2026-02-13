<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registrar Brigada';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  $all_tact = find_allactive('tip_act');
  $all_oact = find_allactive('tip_enc');
  $all_pact = find_allactivedesc('priority');
  $all_munact = find_allactive('municipality');
  $all_instituc = find_allactive('institucion');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $date    = make_date();
  $fecha = date('Y-m-d');
  $fecha_my = date('Y-m');
  $fechanow = date('Y-m-d', strtotime($fecha. '+0 day +0 month +0 Year'));
  $fecha_1 = date('Y-m-d', strtotime($fecha. '+1 day +0 month +0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '+2 day +0 month +0 Year'));
  $fecha_3 = date('Y-m-d', strtotime($fecha. '+3 day +0 month +0 Year'));
  $fecha_4 = date('Y-m-d', strtotime($fecha. '+4 day +0 month +0 Year'));
  $fecha_5 = date('Y-m-d', strtotime($fecha. '+5 day +0 month +0 Year'));
  $fecha_6 = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
?>

<!--
<X?php 
                if ($uaenc === '3')
                echo'';
                elseif ($uaenc === '2')
                redirect('add_solicitud+.php',false);
                elseif ($uaenc === '1')
                redirect('add_solicitud+.php',false);
                elseif ($uaenc === '')
                redirect('home.php',false);
?>
-->

<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Brigadas Asignadas</span></strong>
      <div class="pull-right"><a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a></div>
  </div>

<div class="panel-body">
            <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Nombre del Evento:</th>
                <th class="text-center" style="width: 5%;">Fecha de Evento:</th>
                <th class="text-center" style="width: 5%;">Municipio:</th>
                <th class="text-center" style="width: 5%;">Modificaciones:</th>
                <th class="text-center" style="width: 5%;">Indicador:</th>
                <th class="text-center" style="width: 5%;">Acciones:</th>
              </tr>
            </thead>
    
            <tbody>
              <?php
              $asist = see_asist($useradd);
               foreach ($asist as $asi):?>
              <?php 
                $idbrig = remove_junk($asi['brigada']);
                $brigada = join_brig_info_asist($idbrig);
              foreach ($brigada as $brig):?> 
              <tr>
                <td class="text-center"><?php echo count_id();?></td>   
                <td class="text-center"> <?php echo remove_junk($brig['brig_descrip']); ?></td>
                <td class="text-center"> <?php echo read_dateofftime($asi['brig_dat']); ?></td>
                <td class="text-center"> <?php echo remove_junk($brig['municip']); ?></td>
                <td class="text-center">
                <?php
                 $firstfech = read_date($brig['first_mov']);
                 $lastfech = read_date($brig['last_mov']);
                if ($firstfech === $lastfech)
                echo'<span class="label label-info">Sin Modificaciones</span>';
                elseif (read_date($brig['first_mov']) <> 'Otros')
                echo read_date($brig['last_mov']);
                ?></td>
                <td class="text-center">
                <?php
                if (dateofftime($asi['brig_dat']) === $fecha_1)
                echo '<span class="label label-warning">Brigada: Falta 1 Dia</span>';
                elseif (dateofftime($asi['brig_dat']) === $fecha_2)
                echo '<span class="label label-warning">Brigada: Falta 2 Dias</span>';
                elseif (dateofftime($asi['brig_dat']) === $fecha_3)
                echo '<span class="label label-warning">Brigada: Falta 3 Dias</span>';
                elseif (dateofftime($asi['brig_dat']) === $fecha_4)
                echo '<span class="label label-warning">Brigada: Falta 4 Dias</span>';
                elseif (dateofftime($asi['brig_dat']) === $fecha_5)
                echo '<span class="label label-warning">Brigada: Falta 5 Dias</span>';
                elseif (dateofftime($asi['brig_dat']) === $fechanow)
                echo '<span class="label label-danger">Brigada en Proceso</span>';
                elseif (dateofftime($asi['brig_dat']) >= $fechanow)
                echo '<span class="label label-info">Preparando Brigada</span>';
                elseif (dateofftime($asi['brig_dat']) <= $fechanow)
                echo'<span class="label label-success">Brigada Finalizada</span>';
                elseif (dateofftime($asi['brig_dat']) === '')
                echo '<span class="label label-info">*ERROR*</span>';
                elseif (dateofftime($asi['brig_dat']) <> 'Otro')
                echo '<span class="label label-info">**ERROR**</span>';
                ?>
              </td>
              <td class="text-center">
                <a href="11-view_brigasist?id=<?php echo (int)$asi['brigada'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              </td>
              </tr>
              <?php endforeach; ?>
              <?php endforeach; ?>
            </tbody>
            </table>
      </div>
      </div>


<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Todas las Brigadas (10 Ultimas)</span></strong>
  </div>


<div class="panel-body">
            <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Brigada:</th>
                <th class="text-center" style="width: 5%;">Fecha de Evento:</th>
                <th class="text-center" style="width: 5%;">Municipio de Evento:</th>
                <th class="text-center" style="width: 5%;">Fecha de ultimo Movimiento:</th>
                <th class="text-center" style="width: 5%;">Indicador:</th>
                <th class="text-center" style="width: 5%;">Acciones:</th>
              </tr>
            </thead>
    
            <tbody>
              <?php
              $solact = join_brig_info();
               foreach ($solact as $solacts):?>


              <tr>
                <td class="text-center"><?php echo count_id();?></td>            
                <td class="text-center"> <?php echo remove_junk($solacts['brig_descrip']); ?></td>
                <td class="text-center"> <?php echo read_dateofftime($solacts['brig_dat']); ?></td>
                <td class="text-center"> <?php echo remove_junk($solacts['municip']); ?></td>
                <td class="text-center">
                <?php
                 $firstfech = read_date($solacts['first_mov']);
                 $lastfech = read_date($solacts['last_mov']);
                if ($firstfech === $lastfech)
                echo'<span class="label label-info">Sin Modificaciones</span>';
                elseif (read_date($solacts['first_mov']) <> 'Otros')
                echo read_date($solacts['last_mov']);
                ?></td>

                <td class="text-center">
                <?php
                if (dateofftime($solacts['brig_dat']) === $fecha_1)
                echo '<span class="label label-warning">Brigada: Falta 1 Dia</span>';
                elseif (dateofftime($solacts['brig_dat']) === $fecha_2)
                echo '<span class="label label-warning">Brigada: Falta 2 Dias</span>';
                elseif (dateofftime($solacts['brig_dat']) === $fecha_3)
                echo '<span class="label label-warning">Brigada: Falta 3 Dias</span>';
                elseif (dateofftime($solacts['brig_dat']) === $fecha_4)
                echo '<span class="label label-warning">Brigada: Falta 4 Dias</span>';
                elseif (dateofftime($solacts['brig_dat']) === $fecha_5)
                echo '<span class="label label-warning">Brigada: Falta 5 Dias</span>';
                elseif (dateofftime($solacts['brig_dat']) === $fechanow)
                echo '<span class="label label-danger">Brigada en Proceso</span>';
                elseif (dateofftime($solacts['brig_dat']) >= $fechanow)
                echo '<span class="label label-info">Preparando Brigada</span>';
                elseif (dateofftime($solacts['brig_dat']) <= $fechanow)
                echo'<span class="label label-success">Brigada Finalizada</span>';
                elseif (dateofftime($solacts['brig_dat']) === '')
                echo '<span class="label label-info">*ERROR*</span>';
                elseif (dateofftime($solacts['brig_dat']) <> 'Otro')
                echo '<span class="label label-info">**ERROR**</span>';
                ?>
              </td>


                <td class="text-center">
                  <a href="11-view_brigasist?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
              </td>
              </tr>
             <?php endforeach; ?>
            </tbody>
            </table>
      </div>
      </div>

<?php include_once('layouts/footer.php'); ?>
