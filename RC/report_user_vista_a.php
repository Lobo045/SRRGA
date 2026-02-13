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

<?php //Permiso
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

<?php
  if(isset($_POST['submit'])){
  $req_dates = array('start-date');
  validate_fields($req_dates);
  if(empty($errors)){
    $start_date   = remove_junk($db->escape($_POST['start-date']));
    $end_date     = remove_junk($db->escape($_POST['end-date']));
    $date1        = date("Y-m-d", strtotime($start_date));
    $date2        = date("Y-m-d", strtotime($end_date));
    $date1        = $date1.' 00:00:00';
    $date2        = $date2.' 23:59:59';
    $us_atend     = remove_junk($db->escape($_POST['us-assign']));
    if($uaenc === '1'):
      {$us_atend = remove_junk($db->escape($_POST['us-assign']));} 
    elseif($uaenc === '4'):
      {$us_atend = $useradd;} 
    elseif ($uaenc === '5'):
      {$us_atend = remove_junk($db->escape($_POST['us-assign']));}
    elseif ($uaenc === '6'):
      {$us_atend  = remove_junk($db->escape($_POST['us-assign']));}
    endif;
    $results = find_report_fechuser($date1,$date2,$us_atend);
  }
  else{
    $session->msg("d", $errors);
    redirect('report_global_user.php', false);
  }
  } 
  else{
  $session->msg("d", "Seleccionar Fecha");
  redirect('report_global_user.php', false);
  }
?>

<?php
  //Consultas
    $c_actpro         = count_by_idfechusrep($date1,$date2,$us_atend,'act_process');
    $c_actproact      = count_by_idactfetchusrep($date1,$date2,$us_atend,'act_process');
    $c_actproopen     = count_by_idopenusrep($date1,$date2,$us_atend,'act_process');
    $c_actproopenact  = count_by_idactopenusrep($date1,$date2,$us_atend,'act_process');
    $c_actpropro      = count_by_idprocusrep($date1,$date2,$us_atend,'act_process');
    $c_actproproact   = count_by_idactprocusrep($date1,$date2,$us_atend,'act_process');
    $c_actprores      = count_by_idresusrep($date1,$date2,$us_atend,'act_process');
    $c_actproresact   = count_by_idactresusrep($date1,$date2,$us_atend,'act_process');
    $c_actproerr      = count_by_iderrusrep($date1,$date2,$us_atend,'act_process');
    $c_actproerract   = count_by_idacterrusrep($date1,$date2,$us_atend,'act_process');
    $c_actprocerr     = count_by_idcerrusrep($date1,$date2,$us_atend,'act_process');
    $c_actprocerract  = count_by_idactcerrusrep($date1,$date2,$us_atend,'act_process');
    $c_actnac         = count_by_idnacusrep($date1,$date2,$us_atend,'act_process');
    $c_actnacact      = count_by_idnacactusrep($date1,$date2,$us_atend,'act_process');
    $c_actdef         = count_by_iddefusrep($date1,$date2,$us_atend,'act_process');
    $c_actnacdef      = count_by_iddefactusrep($date1,$date2,$us_atend,'act_process');
    $c_actmatri       = count_by_idmatriusrep($date1,$date2,$us_atend,'act_process');
    $c_actnacmatri    = count_by_idmatriactusrep($date1,$date2,$us_atend,'act_process');
    $c_actdivor       = count_by_iddivorusrep($date1,$date2,$us_atend,'act_process');
    $c_actnacdivor    = count_by_iddivoractusrep($date1,$date2,$us_atend,'act_process');
    $c_actrecon       = count_by_idrecoactusrep($date1,$date2,$us_atend,'act_process');
    $c_actadop        = count_by_idadopactusrep($date1,$date2,$us_atend,'act_process');
    $c_call           = count_by_idcall($date1,$date2,$us_atend,'call_process');
    $c_actpronum      = count_by_procces($date1,$date2,$us_atend,'act_process');
    $c_brigasist      = count_by_idbrigasist($date1,$date2,$us_atend,'brig_asist');
    $c_brigasist_data = find_report_data_brig_asist_perday($date1,$date2,$us_atend);
  // Reporte Soporte
    $c_support        = count_by_idsupport($date1,$date2,$us_atend,'support_process');
    $c_support_1      = count_by_idsupport_1($date1,$date2,$us_atend,'support_process');
    $c_support_2      = count_by_idsupport_2($date1,$date2,$us_atend,'support_process');
    $c_support_3      = count_by_idsupport_3($date1,$date2,$us_atend,'support_process');
    $c_support_4      = count_by_idsupport_4($date1,$date2,$us_atend,'support_process');
    $d_suport_c       = count_by_support_fech_perday($date1,$date2,$us_atend,'support_process');
    $d_support        = find_support_fetch_perday($date1,$date2,$us_atend,'support_process');
    $c_equip          = count_by_equipfech($date1,$date2,$us_atend,'products');
  //Conteo Correcciones
    $c_actingress_a  = count_by_ingres_a($date1,$date2,$us_atend,'act_process');
    $c_actingress_b  = count_by_ingres_b($date1,$date2,$us_atend,'act_process');
  //Consultas Extra
    $c_categorie      = count_by_id('categories');
    $c_categorieact   = count_by_idact($date1,$date2,'categories');
    $c_log            = count_by_daylog($date1,$date2,'user_log');
    $c_logact         = count_by_mouthlog($date1,$date2,'user_log');
    $c_solday         = count_by_daylogusrep($date1,$date2,$us_atend,'act_process');
    $c_solmounth      = count_by_mouthlogusrep($date1,$date2,$us_atend,'act_process');
    $c_sol1           = count_by_sol1usrep($date1,$date2,$us_atend,'act_process');
    $c_sol2           = count_by_sol2usrep($date1,$date2,$us_atend,'act_process');
    $c_sol3           = count_by_sol3usrep($date1,$date2,$us_atend,'act_process');
    $c_sol4           = count_by_sol4usrep($date1,$date2,$us_atend,'act_process');
    $c_sol5           = count_by_sol5usrep($date1,$date2,$us_atend,'act_process');
    $c_sol6           = count_by_sol6usrep($date1,$date2,$us_atend,'act_process');
    $c_sol10          = count_by_sol10usrep($date1,$date2,$us_atend,'act_process');
    $c_book           = count_by_bookactsfech($date1,$date2,$us_atend,'book');
    $see_users = find_nameuser($us_atend);
  //Conteo de Equipos Agregados (543)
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
  <span>Reporte del dia <?php echo read_dateofftime($date1);?> a <?php echo read_dateofftime($date2);?></span>
  <?php foreach ($see_users as $see_user): ?>
  <span>De: <?php echo remove_junk(ucfirst($see_user['name'])); ?> <?php echo remove_junk(ucfirst($see_user['ap_pat'])); ?> <?php echo remove_junk(ucfirst($see_user['ap_mat'])); ?></span>
  <?php endforeach; ?>
  </strong>
    <div class="pull-right">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </div>
  </div>
  <div class="panel-body">
    <body>
      <?php if($results): ?>
      <?php if($c_actproact['total'] === '0'):  //Solicitudes?>
        <?php if($c_brigasist['total'] === '0'):  //Brigadas?>
          <?php if($c_support['total'] === '0'): //Soportes?>
            <?php if($c_call['total'] === '0'): //Llamadas?>
              <?php if($c_equip['total'] === '0'): //Equipos?>
                <?php if($c_actingress_a['total'] === '0'): //Actas Ingresadas?>
                  <table class="table">
                    <td class="text-center">
                      <h1><p class="form-view">No hay Tramites</p></h1>
                    </td>
                  </table>
                <?php endif;                                //Actas Ingresadas?>
              <?php endif;                         //Equipos?>
            <?php endif;                        //Llamadas?>
          <?php endif;                           //Soportes?>
        <?php endif;                              //Brigadas?>
      <?php endif;                              //Solicitudes?>

      <form enctype="multipart/form-data">
      <?php if($c_actproact['total'] + $c_brigasist['total'] + $c_equip['total'] + $c_support['total'] + $c_call['total'] + $c_actingress_a['total'] <> '0'):       //Si hay Tramites?>
          <table style="width: 100%;" class="table table-bordered table-striped">
            <thead>
              <tr>
              <th class="text-center" style="width: 50%;"><h4>Total de Tramites<h4></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">
                  <p class="form-view"><?php echo remove_junk($c_actproact['total'] + $c_brigasist['total'] + $c_equip['total'] + $c_support['total'] + $c_call['total'] + $c_actingress_a['total']);?></p>
                </td>
              </tr>
            </tbody>
          </table>

        <?php if($c_actproact['total'] <> '0'):       //Mostrar si hay Solicitudes Atendidas?>
          <table style="width: 100%;" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th class="text-center" style="width: 50%; background: rgb(177, 145, 117);"><h4>Solicitudes atendidas en SIRABI, Total:</h4></th>
                <th class="text-center" style="width: 20%; background: rgb(177, 145, 117);"><h4>Resueltos:</h4></th>
                <th class="text-center" style="width: 20%; background: rgb(177, 145, 117);"><h4>Cerrados:</h4></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">
                  <p class="form-view"><?php echo remove_junk($c_actproresact['total'] + $c_actprocerract['total']);?></p>
                </td>
                <td class="text-center">
                  <p class="form-view"><?php echo remove_junk($c_actproresact['total']);?></p>
                </td>
                <td class="text-center">
                  <p class="form-view"><?php echo remove_junk($c_actprocerract['total']);?></p>
                </td>
              </tr>
              <tr></tr>
              <tr>
                <td class="text-center" colspan="3">
                  <table style="width: 100%;" class="table table-striped">
                    <thead>
                      <th class="text-center" colspan="3" style="width: 20%; background: rgb(177, 145, 117);">Detallado por tipo de Acta Atendido</th>
                    </thead>
                    <tbody>
                      <tr>
                        <td class="text-center">
                          <label  class="control-label text-center">Solicitudes de Nacimiento:</label>
                          <p class="form-view"><?php echo remove_junk($c_actnacact['total']);?></p>
                        </td>
                        <td class="text-center">
                          <label  class="control-label text-center">Solicitudes de Defuncion:</label>
                          <p class="form-view"><?php echo remove_junk($c_actnacdef['total']);?></p>
                        </td>
                        <td class="text-center" style="width: 10%;">
                          <label class="control-label text-center">Solicitudes de Matrimonio:</label>
                          <p class="form-view"><?php echo remove_junk($c_actnacmatri['total']);?></p>
                        </td>
                      </tr>
                      <tr></tr>
                      <tr>
                        <td class="text-center" style="width: 10%;">
                          <label class="control-label text-center">Solicitudes de Divorcio:</label>
                          <p class="form-view"><?php echo remove_junk($c_actnacdivor['total']);?></p>
                        </td>
                        <td class="text-center" style="width: 10%;">
                          <label class="control-label text-center">Solicitudes de Reconocimiento:</label>
                          <p class="form-view"><?php echo remove_junk($c_actrecon['total']);?></p>
                        </td>
                        <td class="text-center" style="width: 10%;">
                          <label class="control-label text-center">Solicitudes de Adopcion:</label>
                          <p class="form-view"><?php echo remove_junk($c_actadop['total']);?></p>
                        </td>
                      </tr>
                      <tr></tr>
                      
                    </tbody>
                  </table>
                </td>
              </tr>
              <tr></tr>
              <tr>
                <td class="text-center" colspan="3">
                <table style="width: 100%;" class="table table-striped">
                  <thead>
                  <th class="text-center" style="width: 20%; background: rgb(177, 145, 117);">Por Tipo de Solicitud (Como fue Solicitada):</th>
                  </thead>
                  <tbody>
                    <tr>
                      <td class="text-center"> 
                        <table style="width: 100%;" class="table table-striped">
                          <thead>
                            <th style="width: 20%; background: rgb(177, 145, 117);" class="text-center">Tipo:</th>
                            <th style="width: 20%; background: rgb(177, 145, 117);" class="text-center">Total:</th>
                          </thead>
                          <tbody>
                            <?php foreach ($c_actpronum as $c_act):?>
                              <tr>
                                <td class="text-center"> 
                                  <?php if (remove_junk($c_act['tip_det_act']) === '3')
                                        echo'<p class="form-view">Corrección</p>';
                                        elseif (remove_junk($c_act['tip_det_act']) === '2')
                                        echo'<p class="form-view">Captura</p>';
                                        elseif (remove_junk($c_act['tip_det_act']) === '1')
                                        echo'<p class="form-view">General</p>';
                                        elseif (remove_junk($c_act['tip_det_act']) === '0')
                                        echo'<p class="form-view">General</p>';?>
                                </td>
                                <td class="text-center"><p class="form-view"><?php echo remove_junk($c_act['COUNT(*)']); ?></p></td>
                              </tr>
                            <?php endforeach; ?>
                              <tr>
                              </tr>
                          </tbody>
                        </table>
                      </td> 
                    </tr>
                    <tr></tr>
                  </tbody>
                </table>
                </td>
              </tr>
            </tbody>
          </table>
          
          <?php                                       // Codigo Oculto de Detalle de origen
            //<table class="table">
            //<tr>
            //<td style="width: 10%;">
            //<label  class="control-label">Detalle por Origen Total: (<X?php echo remove_junk($c_sol1['total'] + $c_sol2['total'] + $c_sol3['total'] + $c_sol4['total'] + $c_sol5['total'] + $c_sol6['total'] + $c_sol7['total'] + $c_sol10['total']);?X>) y Desglose:</label>
            //
            //<table class="table">
            //<tr>
            //<td style="width: 10%;">
            //<label  class="control-label">Llamadas:</label>
            //<input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<X?php echo remove_junk($c_sol1['total']);?X>">
            //</td>
            //<td style="width: 10%;">
            //<label  class="control-label">Usuario Presente:</label>
            //<input readonly="readonly" disabled="true" type="text" class="form-control text-center"  placeholder="Apellido Materno" maxlength="40" autocomplete="off" value="<X?php echo remove_junk($c_sol2['total']);?X>">
            //</td>
            //<td style="width: 10%;">
            //<label class="control-label">Oficialia:</label>
            //<input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Fecha de Nacimiento" autocomplete="off" value="<X?php echo remove_junk($c_sol3['total']);?X>">
            //</td>
            //<td style="width: 10%;">
            //<label class="control-label">Relaciones Exteriores:</label>
            //<input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Fecha de Nacimiento" autocomplete="off" value="<X?php echo remove_junk($c_sol4['total']);?X>">
            //</td>
            //</tr>
            //</table>
            //<table class="table">
            //<tr>
            //<td style="width: 10%;">
            //<label class="control-label">ACTAMEX:</label>
            //<input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Fecha de Nacimiento" autocomplete="off" value="<X?php echo remove_junk($c_sol5['total']);?X>">
            //</td>
            //<td style="width: 10%;">
            //<label class="control-label">Interno:</label>
            //<input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Fecha de Nacimiento" autocomplete="off" value="<X?php echo remove_junk($c_sol6['total']);?X>">
            //</td>
            //<td style="width: 10%;">
            //<label class="control-label">Otros:</label>
            //<input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Fecha de Nacimiento" autocomplete="off" value="<X?php echo remove_junk($c_sol10['total']);?X>">
            //</td>
            //</tr>
            //</table>
            //</table>
          ?>
        <?php endif;                                  //Mostrar si hay Solicitudes Atendidas?>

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

        <?php if($c_support['total'] <> '0'):         //Mostrar si hay Soportes Asistidas?>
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
        <?php endif;                                  //Mostrar si hay Soportes Asistidas?>
        
        <?php if($area === '0'):                      //Solo Mostrar si es Administrador (Revision)?>
          <?php if($c_book['total'] <> '0'): //Mostrar si hay Actas de Libros?>
            <table class="table">
            <tr>
            <td style="width: 10%;">
            <label  class="control-label"><h4>(Libros) Total: (<?php echo remove_junk($c_book['total']);?>)</h4></label>
            <table class="table">
            <tr>
            <?php foreach ($c_book as $fb):
            $id = remove_junk($fb['id']);
            $fcont = count_book_actsfech($date1,$date2,'book_acts');
            ?>
            <?php foreach ($fcont as $fb2):?>
            <td style="width: 10%;">
            <label  class="control-label">Pendiente:</label>
            <input readonly="readonly" disabled="true" type="text" class="form-control text-center"  placeholder="Soporte" maxlength="40" autocomplete="off" value="<?php echo remove_junk($fb2['total']);?>">
            </td>
            <?php endforeach;?>
            <?php endforeach;?>
            </tr>
            </table>
            </td>
            </tr>
            </table>
          <?php endif; //Mostrar si hay Actas de Libros?>
        <?php endif;                                  //Solo Mostrar si es Administrador (Revision)?>

        <?php if($c_equip ['total'] <> '0'):          //Mostrar si hay Equipos Ingresados?>
          <table style="width: 100%;" class="table table-bordered table-striped">
            <thead>
              <tr>
              <th class="text-center" style="width: 50%;"><h4>Equipos Ingresados este Mes para Control Interno de Inventario de Sistemas: </h4></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">
                  <p class="form-view"><?php echo remove_junk($c_equip['total']);?></p>
                </td>
              </tr>
            </tbody>
          </table>
        <?php endif;                                  //Mostrar si hay Equipos Ingresados?>

        <div class="div-conten">
          <?php if($c_call['total'] <> '0'):          //Mostrar si hay Llamadas Atendidas?>
            <div class="div-int">
              <table style="width: 100%;" class="table table-bordered table-striped">
                <thead>
                  <tr>
                  <th class="text-center" style="width: 50%; background: rgb(182, 161, 193);"><h4>(llamadas) No. Llamadas Atendidas: </h4></th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="text-center">
                      <p class="form-view"><?php echo remove_junk($c_call['total']);?></p>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          <?php endif;                                //Mostrar si hay Llamadas Atendidas?>

          <?php if($c_actingress_a['total'] <> '0'):  //Mostrar si hay Llamadas Atendidas?>
            <div class="div-int">
              <table style="width: 100%;" class="table table-bordered table-striped" >
                <thead>
                  <tr>
                    <th class="text-center" style="width: 50%;background: rgb(149, 202, 192);"><h4>Solicitudes de actas de SIRABI Ingresadas en el Sistema: </h4></th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="text-center">
                      <p class="form-view"><?php echo remove_junk($c_actingress_a['total']);?></p>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          <?php endif;                                //Mostrar si hay Actas Ingresadas?>
        </div>
        
      <?php endif;                                  //Si hay Tramites?>

        <?php else:
          $session->msg("d", "No se encontraron Datos. ");
          redirect('report_global_a', false);
          endif;
        ?>
         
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
