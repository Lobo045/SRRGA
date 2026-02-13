<?php
 require_once('includes/load.php');
 $current_time = time(); 
 $user         = current_user();
 $page_title   = 'Reporte vista Por Usuario';
 $useradd      = $_SESSION["user_id"];
 $uaenc        = remove_junk(ucfirst($user['user_enc']));
 $urank        = remove_junk(ucfirst($user['user_level']));
 $area         = remove_junk(ucfirst($user['user_dept']));
 $all_uscap    = find_alluserinsol('users');
 page_require_level(5);
?>

<?php // Arreglado 05-10-2022

      $date1       = "2023-10-01 00:00:00";
      $date2       = "2023-10-31 23:59:59";
      $us_atend    = "%";

      
?>

<?php //Areglado 05-10-2022

  //Reporte Soporte
    $c_support        = count_by_idsupport($date1,$date2,$us_atend,'support_process');
    $c_support_1      = count_by_idsupport_1($date1,$date2,$us_atend,'support_process');
    $c_support_2      = count_by_idsupport_2($date1,$date2,$us_atend,'support_process');
    $c_support_3      = count_by_idsupport_3($date1,$date2,$us_atend,'support_process');
    $c_support_4      = count_by_idsupport_4($date1,$date2,$us_atend,'support_process');

    $d_suport_c       = count_by_support_fech($date1,$date2,$us_atend,'support_process');
    $d_support        = find_support_fetch($date1,$date2,$us_atend,'support_process');

?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingop clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-stats"></span>
    <span>Reporte de <?php echo date_mouth($date1);?> <?php echo read_dateyear($date1);?></span>
    <?php foreach ($see_users as $see_user): ?>
    <span>De: <?php echo remove_junk(ucfirst($see_user['name'])); ?> <?php echo remove_junk(ucfirst($see_user['ap_pat'])); ?><?php echo remove_junk(ucfirst($see_user['ap_mat'])); ?></span>
    <?php endforeach; ?>
    </strong>
      <div class="pull-right"> 
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
    </div>

  <div class="panel-body">
    <body>



      <form enctype="multipart/form-data">
        <?php if($c_brigasist['total'] <> '0'):       //Mostrar si hay Brigadas Asistidas?>
          <table style="width: 100%;" class="table table-bordered table-striped">
            <thead>
            <tr>
            <th class="text-center" style="width: 50%; background: rgb(152, 189, 126);"><h4>Brigadas Asistidas:</h4> </th>
            </tr>
            </thead>
            <tbody>
              <td class="text-center">
                <table class="table table-bordered table-striped-brig" >
                  <thead>
                  <p class="form-view"><?php echo remove_junk($c_brigasist['total']);?></p>
                  <tr>
                  <th class="text-center" style="background: rgb(152, 189, 126);">#</th>
                  <th class="text-center" style="background: rgb(152, 189, 126);">Brigada:</th>
                  <th class="text-center" style="background: rgb(152, 189, 126);">Fecha de Evento:</th>
                  <th class="text-center" style="background: rgb(152, 189, 126);">Municipio de Evento:</th>
                  <th class="text-center" style="background: rgb(152, 189, 126);">Fecha de Ingreso:</th>
                  </tr>
                  </thead>
                  <tbody>
                      <?php foreach ($c_brigasist_data as $cbd):?>
                      <tr>
                      <td class="text-center"> <?php echo count_id();?></td>
                      <td class="text-center"><?php echo remove_junk($cbd['brig_descrip']); ?></td>
                      <td class="text-center"><?php echo read_dateofftime($cbd['brig_dat']); ?></td>
                      <td class="text-center"><?php echo remove_junk($cbd['munic']); ?></td>
                      <td class="text-center"> <?php echo read_date($cbd['first_mov']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr></tr>
                  </tbody>
                </table>
              </td>
            </tbody>
          </table>
        <?php endif;                                  //Mostrar si hay Brigadas Asistidas?>

        
          <table style="width: 100%;" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th class="text-center" style="width: 50%; background: rgb(202, 168, 160);"><h4>Soportes Atendidas:</h4></th>
            </tr>
          </thead>
          <tbody>
            <td class="text-center">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <p class="form-view"><?php echo remove_junk($c_support['total']);?></p>
                    <th class="text-center" style="background: rgb(202, 168, 160);">Llamada Oficialia:</th>
                    <th class="text-center" style="background: rgb(202, 168, 160);">Llamada Interna:</th>
                    <th class="text-center" style="background: rgb(202, 168, 160);">Presencial Oficialia:</th>
                    <th class="text-center" style="background: rgb(202, 168, 160);">Presencial Interno:</th>
                  </tr>
                </thead>
              <tbody>
              <tr>
                <td class="text-center" style="width: 10%;">
                  <p class="form-view"><?php echo remove_junk($c_support_1['total']);?></p>
                </td>
                <td class="text-center" style="width: 10%;">
                  <p class="form-view"><?php echo remove_junk($c_support_2['total']);?></p>
                </td>
                <td class="text-center" style="width: 10%;">
                  <p class="form-view"><?php echo remove_junk($c_support_3['total']);?></p>
                </td>
                <td class="text-center" style="width: 10%;">
                  <p class="form-view"><?php echo remove_junk($c_support_4['total']);?></p>
                </td>
              </tr>
              <tr>
                <?php if($d_suport_c['total'] <> '0'): //Mostrar si hay Soportes?>
                    <table class="table table-bordered table-striped-support" >
                      <thead>
                        <tr>
                          <th class="text-center" style="width: 1%; background: rgb(202, 168, 160);">#</th>
                          <th class="text-center" style="width: 1%; background: rgb(202, 168, 160);">N.O:</th>
                          <th class="text-center" style="width: 5%; background: rgb(202, 168, 160);">Lugar:</th>
                          <th class="text-center" style="width: 5%; background: rgb(202, 168, 160);">Tipo:</th>
                          <th class="text-center" style="width: 5%; background: rgb(202, 168, 160);">Solicitante:</th>
                          <th class="text-center" style="width: 5%; background: rgb(202, 168, 160);">Estado:</th>
                          <th class="text-center" style="width: 10%; background: rgb(202, 168, 160);">Ingreso:</th>
                          <th class="text-center" style="width: 10%; background: rgb(202, 168, 160);">Finalizado:</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach ($d_support as $supps):
                        $con_us     = consult_user($supps['us_soli']);
                        $pla_cons   = consult_place($supps['pla_sub']);
                        $tip_sup    = consult_tip_sup($supps['tip_sup']);
                        $sta_sol    = consult_status_sol($supps['solu_sup']);?>
                        <tr>
                          <td class="text-center"> <?php echo count_id_5();?></td>
                          <td class="text-center"> <?php echo remove_junk($supps['id']); ?></td>
                          <td class="text-center"> <?php echo remove_junk($pla_cons['place']); ?></td>
                          <td class="text-center">
                            <?php if (remove_junk($tip_sup['name_tip']) === 'Presencial Oficialia')
                              echo '<span class="label label-Info">Presencial Oficialia</span>';
                              elseif (remove_junk($tip_sup['name_tip']) <> 'Presencial Oficialia')
                              echo remove_junk($tip_sup['name_tip']);?>
                          </td>
                          <td class="text-center"> <?php echo remove_junk($con_us['name']); ?> <?php echo remove_junk($con_us['ap_pat']);?> <?php echo remove_junk($con_us['ap_mat']);?></td>
                          <td class="text-center">  <?php echo remove_junk($sta_sol['name_tipo']); ?></span></td>
                          <td class="text-center"> <?php echo read_date($supps['first_mov']); ?></td>
                          <td class="text-center"> <?php echo read_date($supps['last_mov']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr></tr>
                      </tbody>
                    </table>
                <?php endif; //Mostrar si hay Soportes?>
              </tr>
            <tbody>
            </table>
          </tbody>
          </table>

        

        
        <div class="pull-right">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
      </form>
    </body>
  </div>
</div>
</div>

</div>
<?php include_once('layouts/footer.php'); ?>
