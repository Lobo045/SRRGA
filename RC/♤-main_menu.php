<?php //Configuracion y Datos
  //Configuracion de la Pagina
    $page_title = 'Solicitudes';
    require_once('includes/load.php');
    include_once('layouts/header.php');
    // include_once('Ψ-a-data.php');
    
  //Configuracion de Datos Generales ♤
    $user        = current_user();
    $uaenc       = remove_junk(ucfirst($user['user_enc']));
    $usfix       = remove_junk(ucfirst($user['id']));
    $urank       = remove_junk(ucfirst($user['user_level']));
    $area        = remove_junk(ucfirst($user['user_dept']));
    $uarea       = remove_junk(ucfirst($user['user_dept']));
    $uaenc2      = remove_junk(ucfirst($user['user_level']));
    $userid      = remove_junk(ucfirst($user['id']));

    $ym = isset($_GET['ym']) ? $_GET['ym'] : date('Y-m');



    $d = isset($_GET['d']) ? $_GET['d'] : '';
    if($d === ''){
      $req_side     = ♤_select_pending_by_month($ym);
      $title        = $ym;
    }else{
      $req_side     = ♤_select_pending_by_day($ym, $d);
      $title        = $ym.'-'.$d;
    }


    $req_open     = ♤_select_all_pending_by_month($ym);
    
    $req_close    = ♤_select_all_done();

    $fecha       = date('Y-m-d');
    $fecha_mod   = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-30 min'));
    $fecha_1     = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
    $fecha_2     = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
    $masdos      = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
    $mascin      = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));
    $notificat   = ["",'<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"><path fill="currentColor" d="M12.003 21q-1.866 0-3.51-.708q-1.643-.709-2.859-1.924t-1.925-2.856T3 12.003t.709-3.51Q4.417 6.85 5.63 5.634t2.857-1.925T11.997 3t3.51.709q1.643.708 2.859 1.922t1.925 2.857t.709 3.509t-.708 3.51t-1.924 2.859t-2.856 1.925t-3.509.709M12 20q3.35 0 5.675-2.325T20 12t-2.325-5.675T12 4T6.325 6.325T4 12t2.325 5.675T12 20m0-3.5h1v-9h-3v1h2z"/></svg>',
                       '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"><path fill="currentColor" d="M12.003 21q-1.866 0-3.51-.708q-1.643-.709-2.859-1.924t-1.925-2.856T3 12.003t.709-3.51Q4.417 6.85 5.63 5.634t2.857-1.925T11.997 3t3.51.709q1.643.708 2.859 1.922t1.925 2.857t.709 3.509t-.708 3.51t-1.924 2.859t-2.856 1.925t-3.509.709M12 20q3.35 0 5.675-2.325T20 12t-2.325-5.675T12 4T6.325 6.325T4 12t2.325 5.675T12 20m-2.5-3.5h5v-1h-4v-2.384q0-.27.173-.443t.443-.173h1.769q.69 0 1.153-.462t.462-1.154V9.115q0-.69-.462-1.153t-1.16-.462H9.5v1h3.385q.269 0 .442.173t.173.443v1.769q0 .269-.173.442t-.442.173h-1.77q-.69 0-1.153.463T9.5 13.122z"/></svg> ',
                       '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"><path fill="currentColor" d="M12.003 21q-1.866 0-3.51-.708q-1.643-.709-2.859-1.924t-1.925-2.856T3 12.003t.709-3.51Q4.417 6.85 5.63 5.634t2.857-1.925T11.997 3t3.51.709q1.643.708 2.859 1.922t1.925 2.857t.709 3.509t-.708 3.51t-1.924 2.859t-2.856 1.925t-3.509.709M12 20q3.35 0 5.675-2.325T20 12t-2.325-5.675T12 4T6.325 6.325T4 12t2.325 5.675T12 20m-2.5-3.5h3.378q.697 0 1.16-.462t.462-1.153V13.23q0-.592-.31-.883q-.31-.29-.69-.348q.38-.058.69-.348t.31-.883V9.115q0-.69-.462-1.153t-1.16-.462H9.5v1h3.385q.269 0 .442.173t.173.443v1.769q0 .269-.173.442t-.442.173h-1.77v1h1.77q.269 0 .442.173t.173.443v1.769q0 .269-.173.442t-.442.173H9.5z"/></svg>',
                       '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"><path fill="currentColor" d="M12.003 21q-1.866 0-3.51-.708q-1.643-.709-2.859-1.924t-1.925-2.856T3 12.003t.709-3.51Q4.417 6.85 5.63 5.634t2.857-1.925T11.997 3t3.51.709q1.643.708 2.859 1.922t1.925 2.857t.709 3.509t-.708 3.51t-1.924 2.859t-2.856 1.925t-3.509.709M12 20q3.35 0 5.675-2.325T20 12t-2.325-5.675T12 4T6.325 6.325T4 12t2.325 5.675T12 20m-2.5-3.5h3.378q.697 0 1.16-.462t.462-1.153V13.23q0-.592-.31-.883q-.31-.29-.69-.348q.38-.058.69-.348t.31-.883V9.115q0-.69-.462-1.153t-1.16-.462H9.5v1h3.385q.269 0 .442.173t.173.443v1.769q0 .269-.173.442t-.442.173h-1.77v1h1.77q.269 0 .442.173t.173.443v1.769q0 .269-.173.442t-.442.173H9.5z"/></svg>',
                       '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"><path fill="currentColor" d="M12.003 21q-1.866 0-3.51-.708q-1.643-.709-2.859-1.924t-1.925-2.856T3 12.003t.709-3.51Q4.417 6.85 5.63 5.634t2.857-1.925T11.997 3t3.51.709q1.643.708 2.859 1.922t1.925 2.857t.709 3.509t-.708 3.51t-1.924 2.859t-2.856 1.925t-3.509.709M12 20q3.35 0 5.675-2.325T20 12t-2.325-5.675T12 4T6.325 6.325T4 12t2.325 5.675T12 20m-2.5-3.5h3.378q.697 0 1.16-.462t.462-1.153v-1.77q0-.69-.462-1.152t-1.153-.463H10.5v-3h4v-1h-5v5h3.385q.269 0 .442.173t.173.443v1.769q0 .269-.173.442t-.442.173H9.5z"/></svg>'];

?>

<?php
$ym = isset($_GET['ym']) ? $_GET['ym'] : date('Y-m');
$timestamp = strtotime($ym . '-01');

$t    = 0;
$list = ♤_find_dates($ym);

if ($timestamp === false) {
    $ym = date('Y-m');
    $timestamp = strtotime($ym . '-01');
}

$today = date('Y-m-d');
setlocale(LC_TIME, 'es_ES.UTF-8', 'es_MX.UTF-8', 'spanish');
$html_title = strftime('%B - %Y', $timestamp);
$html_title = ucfirst($html_title);

$prev = date('Y-m', strtotime('-1 month', $timestamp));
$next = date('Y-m', strtotime('+1 month', $timestamp));

$day_count = date('t', $timestamp);
$first_day = date('w', $timestamp);

$weeks = [];
$week = [];

// Pad empty cells before first day
for ($i = 0; $i < $first_day; $i++) {
    $week[] = '<td></td>';
}

// Fill days For when the dates happen 
for ($day = 1; $day <= $day_count; $day++) {

    $date = $ym . '-' . str_pad($day, 2, '0', STR_PAD_LEFT);

    $noDia = $day < 10 ? '0'.$day : $day;

    $link = "♤-main_menu?ym=".$ym."&d=".$noDia;
    if($list[$t]['date'] === $date){
      $num = $list[$t]['tot'];
      if($num > 5){
        $plus = '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"><path fill="currentColor" d="M11.5 12.5V16q0 .213.144.356t.357.144t.356-.144T12.5 16v-3.5H16q.213 0 .356-.144t.144-.357t-.144-.356T16 11.5h-3.5V8q0-.213-.144-.356t-.357-.144t-.356.144T11.5 8v3.5H8q-.213 0-.356.144t-.144.357t.144.356T8 12.5zm.503 8.5q-1.867 0-3.51-.708q-1.643-.709-2.859-1.924t-1.925-2.856T3 12.003t.709-3.51Q4.417 6.85 5.63 5.634t2.857-1.925T11.997 3t3.51.709q1.643.708 2.859 1.922t1.925 2.857t.709 3.509t-.708 3.51t-1.924 2.859t-2.856 1.925t-3.509.709M12 20q3.35 0 5.675-2.325T20 12t-2.325-5.675T12 4T6.325 6.325T4 12t2.325 5.675T12 20m0-8"/></svg>';
        $class = ($date === $today) ? 'today' : '';
        $week[] = "<td class='text-center $class' style='font-size: 15px;'><a href='$link' style='color:black'> $day <span class='text-right'>$plus</span></a></td>";
      }else{
        $class = ($date === $today) ? 'today' : '';
        $week[] = "<td class='text-center $class' style='font-size: 15px;'><a href='$link' style='color:black'> $day <span class='text-right'>$notificat[$num]</span></a></td>";
      }
      $t++;
    }else{
    $class = ($date === $today) ? 'today' : '';
    $week[] = "<td class='text-center $class' style='font-size: 15px;'><a href='$link' style='color:black'>$day</a> </td>";
    }


    // When week is complete
    if (count($week) === 7) {
        $weeks[] = '<tr>' . implode('', $week) . '</tr>';
        $week = [];
    }
}

// Pad remaining cells after last day
if (count($week) > 0) {
    while (count($week) < 7) {
        $week[] = '<td></td>';
    }
    $weeks[] = '<tr>' . implode('', $week) . '</tr>';
}
?>



<div class="panel-body"><!--Div Correcto -->
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

  <?php //Ventana Solicitudes Normales ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes <?php print_r() ?></span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
        <?php if($area === '34' or $area === '1'): ?>
        <a href="♤-add_registry" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Solicitud</a>
        <?php endif ?>

      </div>
    </div>
<div class="col-md-6   col-sm-12 well pull-right-lg" style="border:0">

  <div class="col-md-12" style="padding:0">
    <table class="table table-bordered table-style table-responsive">
      <tr>
        <th colspan="1">
          <a href="?ym=<?php echo $prev; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
              <path fill="currentColor" d="m12 15.289l.689-.689l-2.1-2.1H15.5v-1h-4.911l2.1-2.1L12 8.711L8.711 12zM12.003 21q-1.867 0-3.51-.708q-1.643-.709-2.859-1.924t-1.925-2.856T3 12.003t.709-3.51Q4.417 6.85 5.63 5.634t2.857-1.925T11.997 3t3.51.709q1.643.708 2.859 1.922t1.925 2.857t.709 3.509t-.708 3.51t-1.924 2.859t-2.856 1.925t-3.509.709"/>
            </svg>
          </a>
        </th>
        <th class='text-center' style='font-size: 20px;' colspan="5"><a href='<?php echo("♤-main_menu?ym=".$ym) ?>' style='color:white'> <?php echo ucfirst($html_title); ?></a></th>
        <th colspan="1">
          <a class='pull-right' href="?ym=<?php echo $next; ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
              <path fill="currentColor" d="M12 15.289L15.288 12L12 8.711l-.688.689l2.1 2.1H8.5v1h4.912l-2.1 2.1zM12.003 21q-1.867 0-3.51-.708q-1.643-.709-2.859-1.924t-1.925-2.856T3 12.003t.709-3.51Q4.417 6.85 5.63 5.634t2.857-1.925T11.997 3t3.51.709q1.643.708 2.859 1.922t1.925 2.857t.709 3.509t-.708 3.51t-1.924 2.859t-2.856 1.925t-3.509.709"/>
            </svg>
          </a>
        </th>
      </tr>

      <tr>
        <th class='text-center' >S</th><th class='text-center' >M</th><th class='text-center' >T</th><th class='text-center' >W</th>
        <th class='text-center' >T</th><th class='text-center' >F</th><th class='text-center' >S</th>
      </tr>

      <?php
        foreach ($weeks as $day) {
          echo $day;
        }
      ?>
    </table>
  </div>
  
</div>
<div class="col-md-6 col-sm-12 well pull-right-lg" style="border:0">

    <table class="table">
      <tr><th class="text-center" style="width: 30%;"><?php echo $title ?></th></tr>
    </table>

      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th style="width: 1%;"  class="text-center">No:</th>
            <th style="width: 15%;"  class="text-center">Solicitante:</th>
            <th style="width: 5%;"  class="text-center">Fecha:</th>
            <th style="width: 5%;"  class="text-center">Horario:</th>
            <th style="width: 30%;"  class="text-center">Lugar:</th>
            <th style="width: 5%;"  class="text-center">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($req_side as $reqop):
            $user_info = ¤_lookup_user_by_id($reqop['id_user_reg']);
            $user_name =  $user_info[0]['name'].' '.$user_info[0]['ap_pat'].' '.$user_info[0]['ap_mat'];
            ?>
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"> <?php print_r($user_name);?></td>
            <td class="text-center"> <?php echo $reqop['date'];?></td>

            <td class="text-center"> De <?php echo $reqop['start'];?> a <?php echo $reqop['end'];?></td>

            <td class="text-center"> <?php echo $reqop['place'];?></td>
          <td class="text-center" <?php //Funcion de Botones?>>

            <a href="♤-view?id=<?php echo ((int)$reqop['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-eye-open"></span>
            </a>
            <?php if($area === '1' or $area === '34'): ?>

            <a href="♤-edit_entry?id=<?php echo ((int)$reqop['id']);?>" class="btn btn-warning btn-xs"title="Ver" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-pencil"></span>
            </a>
            <?php endif; ?>


            <?php if($area === '11' or $userid === '1' or $area === '8'): ?>
            <a href="♤-add_registry_ans?id=<?php echo ((int)$reqop['id']);?>" class="btn btn-info btn-xs"title="Responder al documento" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-file"></span>
            </a>
            <?php endif; ?>

          </td>          
        </tr>
          <?php endforeach; ?>
        </tbody>
      </table>  
  
</div>  
  
  </div></div>
  <?php if($area === '1' or $area === '34'): ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Abiertas</span></strong>
      <div class="pull-right">
        <a href="♤-view_all" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-book"></span>Ver Todo</a>
      </div>
    </div>



    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th style="width: 1%;" class="text-center"></th>
            <th style="width: 1%;" class="text-center">No:</th>
            <th style="width: 10%;" class="text-center">Solicitante:</th>
            <th style="width: 5%;" class="text-center">Fecha:</th>
            <th style="width: 5%;" class="text-center">Horario:</th>
            <th style="width: 20%;" class="text-center">Lugar:</th>
            <th style="width: 20%;" class="text-center">Dependencia:</th>
            <th style="width: 25%;"  class="text-center">Servicios Solicitados:</th>
            <th style="width: 5%;"  class="text-center">Fecha de registo:</th>
            <th style="width: 10%;" class="text-center">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $i = 1;
          foreach ($req_open as $reqop):
            $user_info = ¤_lookup_user_by_id($reqop['id_user_reg']);
            $user_name =  $user_info[0]['name'].' '.$user_info[0]['ap_pat'].' '.$user_info[0]['ap_mat'];
            ?>
          <tr>
            <td class="text-center">
              <?php if($userid === $reqop['id_user_reg']): ?>
              <a style="color:#e66465" href="♤-cancel?id=<?php echo ((int)$reqop['id']);?>" class="btn btn-wrong btn-xs"title="Borrar" data-toggle="tooltip">
                <span class="glyphicon-btn-s glyphicon-remove"></span>
              </a>
              <?php endif ?>

            </td>             
            <td class="text-center"> <?php echo $i;?></td>
            <td class="text-center"> <?php print_r($user_name);?></td>
            <td class="text-center"> <?php echo $reqop['date'];?></td>

            <td class="text-center"> De <?php echo $reqop['start'];?> a <?php echo $reqop['end'];?></td>

            <td class="text-center"> <?php echo $reqop['place'];?></td>
            <td class="text-center"> <?php echo $reqop['dep_conv'];?></td>

            <td class="text-center"> <?php echo $reqop['service'];?></td>
            <td class="text-center"> <?php echo $reqop['date_reg'];?></td>
          <td class="text-center" <?php //Funcion de Botones?>>

            <a href="♤-view?id=<?php echo ((int)$reqop['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-eye-open"></span>
            </a>

            <?php if($userid === $reqop['id_user_reg']): ?>
            <a href="♤-edit_entry?id=<?php echo ((int)$reqop['id']);?>" class="btn btn-warning btn-xs"title="Ver" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-pencil"></span>
            </a>
              <?php endif ?>


          </td>          
        </tr>
          <?php 
          $i++;
        endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>
<?php endif ?>



  <?php if($area !== '34'): ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Abiertas</span></strong>
      <div class="pull-right">
        <a href="♤-view_all" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-book"></span>Ver Todo</a>
      </div>
    </div>
    

    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th style="width: 1%;" class="text-center">No:</th>
            <th style="width: 10%;" class="text-center">Solicitante:</th>
            <th style="width: 5%;" class="text-center">Fecha:</th>
            <th style="width: 5%;" class="text-center">Horario:</th>
            <th style="width: 20%;" class="text-center">Lugar:</th>
            <th style="width: 20%;" class="text-center">Dependencia:</th>
            <th style="width: 25%;"  class="text-center">Servicios Solicitados:</th>
            <th style="width: 5%;"  class="text-center">Fecha de registo:</th>
            <th style="width: 10%;" class="text-center">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $i = 1;
          foreach ($req_open as $reqop):
            $user_info = ¤_lookup_user_by_id($reqop['id_user_reg']);
            $user_name =  $user_info[0]['name'].' '.$user_info[0]['ap_pat'].' '.$user_info[0]['ap_mat'];
            ?>
          <tr>
            <td class="text-center"> <?php echo $i;?></td>
            <td class="text-center"> <?php print_r($user_name);?></td>
            <td class="text-center"> <?php echo $reqop['date'];?></td>

            <td class="text-center"> De <?php echo $reqop['start'];?> a <?php echo $reqop['end'];?></td>

            <td class="text-center"> <?php echo $reqop['place'];?></td>
            <td class="text-center"> <?php echo $reqop['dep_conv'];?></td>

            <td class="text-center"> <?php echo $reqop['service'];?></td>
            <td class="text-center"> <?php echo $reqop['date_reg'];?></td>
          <td class="text-center" <?php //Funcion de Botones?>>

            <a href="♤-view?id=<?php echo ((int)$reqop['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-eye-open"></span>
            </a>

            <?php if($area === '11' or $area === '1' or $area === '8'): ?>

            <a href="♤-add_registry_ans?id=<?php echo ((int)$reqop['id']);?>" class="btn btn-info btn-xs"title="Responder al documento" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-file"></span>
            </a>
            <?php endif ?>

          </td>          
        </tr>
          <?php 
          $i++;
        endforeach; ?>
        </tbody>
      </table>
    </div>

  </div></div>
<?php endif ?>


<?php  ?>

  <?php //Para ver solicitudes abiertas ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Cerradas</span></strong>
      <div class="pull-right">
        <a href="♤-view_all_done" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-book"></span>Ver Todo</a>
      </div>
    </div>

    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">No:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Fecha:</th>
            <th class="text-center">Horario:</th>
            <th class="text-center">Lugar:</th>
            <th class="text-center">Dependencia:</th>
            <th class="text-center">Servicios Solicitados:</th>
            <th class="text-center">Fecha de registo:</th>
            <th class="text-center">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $i = 1;
          foreach ($req_close as $reqop):
            $user_info = ¤_lookup_user_by_id($reqop['id_user_reg']);
            $user_name =  $user_info[0]['name'].' '.$user_info[0]['ap_pat'].' '.$user_info[0]['ap_mat'];
            ?>
          <tr>
            <td class="text-center"> <?php echo $i;?></td>
            <td class="text-center"> <?php print_r($user_name);?></td>
            <td class="text-center"> <?php echo $reqop['date'];?></td>

            <td class="text-center"> De <?php echo $reqop['start'];?> a <?php echo $reqop['end'];?></td>

            <td class="text-center"> <?php echo $reqop['place'];?></td>
            <td class="text-center"> <?php echo $reqop['dep_conv'];?></td>

            <td class="text-center"> <?php echo $reqop['service'];?></td>
            <td class="text-center"> <?php echo $reqop['date_reg'];?></td>
          <td class="text-center" <?php //Funcion de Botones?>>

            <a href="♤-view?id=<?php echo ((int)$reqop['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-eye-open"></span>
            </a>

          </td>          
        </tr>
          <?php 
          $i++;
        endforeach; ?>
        </tbody>
      </table>
    </div>

  </div></div>
<?php  ?>



<?php include_once('layouts/footer.php'); ?>
