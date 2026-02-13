<?php
 require_once('includes/load.php');
 $page_title   = 'Reporte de Entrega';
 page_require_level(5);
?>

<?php
 if(isset($_POST['submit'])){
  $req_dates = array('start-date','end-date');
  validate_fields($req_dates);
  if(empty($errors))
  {
      $start_date   = remove_junk($db->escape($_POST['start-date']));
      $end_date     = remove_junk($db->escape($_POST['end-date']));
      if(empty($_POST['pla-rep']))
      {
        $place     = '%';
      }
      else
      {
        $place     = remove_junk($db->escape($_POST['pla-rep']));
      }
      $date1        = date("Y-m-d", strtotime($start_date));
      $date2        = date("Y-m-d", strtotime($end_date));
      $date1        = $date1.' 00:00:00';
      $date2        = $date2.' 23:59:59';


      
      $results_c    = count_report_delivery_a($date1,$date2,$place);
      $results      = find_report_delivery_a($date1,$date2,$place);
      $results_f1   = count_report_format_one($date1,$date2,'1',$place); //Conteo total de formato unico
      $results_f2   = count_report_format_one($date1,$date2,'2',$place); //Conteo total de formato unico
      $results_f3   = count_report_format_one($date1,$date2,'3',$place); //Conteo total de formato unico
      $results_f4   = count_report_format_one($date1,$date2,'4',$place); //Conteo total de formato unico
      $results_f5   = count_report_format_one($date1,$date2,'5',$place); //Conteo total de formato unico
      $results_f6   = count_report_format_one($date1,$date2,'6',$place); //Conteo total de formato unico
      $results_f7   = count_report_format_one($date1,$date2,'7',$place); //Conteo total de formato unico
      $results_f8   = count_report_format_one($date1,$date2,'8',$place); //Conteo total de formato unico
  }
  else{
    $session->msg("d", $errors);
    redirect('10-report_delivery', false);
  }
 } 
 else{
  $session->msg("d", "Seleccionar Fecha");
  redirect('10-report_delivery', false);
 }
?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-format-neutral clearfix">
<strong>
<span class="glyphicon-panel glyphicon-list-alt"></span>
<span>Reporte del dia <?php echo read_dateofftime($date1);?> a <?php echo read_dateofftime($date2);?></span>
</strong>
<div class="pull-right">
<button class="btn btn-danger" onclick="history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</button>
</div>
</div>
<div class="panel-body">

<body>
<?php if($results): ?>
  <?php if($results_c['total'] === '0'): //Mostrar si hay Solicitudes Atendidas?>
    <table style="width: 100%;" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th class="text-center" style="width: 50%;"><h4>Sin Entregas<h4></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="text-center"><h3>No hay entregas para mostrar</h3><button class="btn btn-danger" onclick="history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</button></td>
        </tr>
      </tbody>
    </table>

  <?php endif;?>

  <?php if($results_c['total'] > '0'): //Mostrar si hay entregas?>
  <form enctype="multipart/form-data">
    <table style="width: 100%;" class="table" ><?php //Total de entregas y formatos entregados?>
      <tbody>
        <td class="text-center">
          <table style="width: 100%;" class="table table-bordered table-striped"><?php //Total de Entregas?>
            <thead>
              <tr>
              <th class="text-center" style="width: 50%;"><span>Total de Entregas</span></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">
                <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results_c['total']);?>">
                </td>
              </tr>
            </tbody>
          </table>
        </td>
        <td class="text-center">
          <table style="width: 100%;" class="table table-bordered table-striped"><?php //Total de formatos entregados?>
            <thead>
              <tr>
              <th class="text-center" style="width: 50%;"><span>Total de formatos entregados</span></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">
                <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results_f1['total']+$results_f2['total']+$results_f3['total']+$results_f4['total']+$results_f5['total']);?>">
                </td>
              </tr>
            </tbody>
          </table>
        </td>
      </tbody>
    </table>
    <table style="width: 100%;" class="table" >
      <tbody>
        <td class="text-center">
          <table style="width: 100%;" class="table table-bordered table-striped"><?php //Total F.Unico?>
            <thead>
              <tr>
              <th class="text-center" style="width: 50%; background-color:#53a46f;"><span>Total F.Unico</span></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">
                <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Entregas" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results_f1['total']);?>">
                </td>
              </tr>
            </tbody>
          </table>
        </td>
        <td class="text-center">
          <table style="width: 100%;" class="table table-bordered table-striped"><?php //Total F.Homologado?>
            <thead>
              <tr>
              <th class="text-center" style="width: 50%; background-color:#ae7e60;"><span>Total F.Homologado</span></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">
                <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Entregas" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results_f2['total']);?>">
                </td>
              </tr>
            </tbody>
          </table>
        </td>
        <td class="text-center">
          <table style="width: 100%;" class="table table-bordered table-striped"><?php //Total F.O.Inhumacion?>
            <thead>
              <tr>
              <th class="text-center" style="width: 50%; background-color:#c67aab;"><span>Total F.O.Inhumacion</span></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">
                <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Entregas" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results_f3['total']);?>">
                </td>
              </tr>
            </tbody>
          </table>
        </td>
        <td class="text-center">
          <table style="width: 100%;" class="table table-bordered table-striped"><?php //Total F.S.Matrimonio?>
            <thead>
              <tr>
              <th class="text-center" style="width: 50%; background-color:#bdbc7a;"><span>Total F.S.Matrimonio</span></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">
                <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Entregas" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results_f4['total']);?>">
                </td>
              </tr>
            </tbody>
          </table>
        </td>
        <td class="text-center">
          <table style="width: 100%;" class="table table-bordered table-striped"><?php //Total F.S.Divorcio?>
            <thead>
              <tr>
              <th class="text-center" style="width: 50%; background-color:#86b374;"><span>Total F.S.Divorcio</span></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">
                <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Entregas" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results_f5['total']);?>">
                </td>
              </tr>
            </tbody>
          </table>
        </td>

        <tr>
          <td class="text-center">
            <table style="width: 100%;" class="table table-bordered table-striped"><?php //Total F.S.Divorcio?>
              <thead>
                <tr>
                <th class="text-center" style="width: 50%; background-color:#338aff;"><span>Total F.C.Aclaracion</span></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="text-center">
                  <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Entregas" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results_f6['total']);?>">
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
          <td class="text-center">
            <table style="width: 100%;" class="table table-bordered table-striped"><?php //Total F.S.Divorcio?>
              <thead>
                <tr>
                <th class="text-center" style="width: 50%; background-color:#338aff;"><span>Total F.C.Inexistencia</span></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="text-center">
                  <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Entregas" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results_f7['total']);?>">
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
          <td class="text-center">
            <table style="width: 100%;" class="table table-bordered table-striped"><?php //Total F.S.Divorcio?>
              <thead>
                <tr>
                <th class="text-center" style="width: 50%; background-color:#338aff;"><span>Total F.C.Solteria</span></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="text-center">
                  <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Sin Entregas" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results_f8['total']);?>">
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>

      </tbody>
    </table>
    <table style="width: 100%;" class="table table-bordered table-striped" >
      <thead>
        <tr>
          <th class="text-center" style="width: 1%;">#</th>
          <th class="text-center" style="width: 1%;">ID:</th>
          <th class="text-center" style="width: 10%;">Lugar:</th>
          <th class="text-center" style="width: 10%;">Solicitante:</th>
          <th class="text-center" style="width: 1%;">Fecha:</th>
          <th class="text-center" style="width: 1%;">Estado:</th>
          <th class="text-center" style="width: 1%;">F.Unico:</th>
          <th class="text-center" style="width: 1%;">F.Homologado:</th>
          <th class="text-center" style="width: 1%;">F.O.Inumacion:</th>
          <th class="text-center" style="width: 1%;">F.S.Matrimonio:</th>
          <th class="text-center" style="width: 1%;">F.S.Divorcio:</th>


          <th class="text-center" style="width: 1%;">F.C.Aclaracion:</th>
          <th class="text-center" style="width: 1%;">F.C.Inexistencia:</th>
          <th class="text-center" style="width: 1%;">F.C.Solteria:</th>



          <th class="text-center" style="width: 1%;">Total:</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($results as $rdva):?>
        <tr>
        <td class="text-center"> <?php echo count_id_1();?></td>
        <td class="text-center"> <?php echo remove_junk($rdva['id']); ?></td>
        <td class="text-center"> <?php echo remove_junk($rdva['place']); ?></td>
        <td class="text-center"> <?php echo remove_junk($rdva['ussoli']); ?></td>
        <td class="text-center"> <?php echo read_date($rdva['last_mov']); ?></td>
        <td class="text-center"> <span class="label <?php echo $rdva['label_type'];?>"><?php echo $rdva['name_tipo'];?></span></td>

        <?php $result_f_1 = count_report_format_1($rdva['id']); foreach ($result_f_1 as $rdva_1):?>
          <td class="text-center"> <?php echo remove_junk($rdva_1['total']); ?></td>
        <?php endforeach; ?>
        <?php $result_f_2 = count_report_format_2($rdva['id']); foreach ($result_f_2 as $rdva_2):?>
          <td class="text-center"> <?php echo remove_junk($rdva_2['total']); ?></td>
        <?php endforeach; ?>
        <?php $result_f_3 = count_report_format_3($rdva['id']); foreach ($result_f_3 as $rdva_3):?>
          <td class="text-center"> <?php echo remove_junk($rdva_3['total']); ?></td>
        <?php endforeach; ?>
        <?php $result_f_4 = count_report_format_4($rdva['id']); foreach ($result_f_4 as $rdva_4):?>
          <td class="text-center"> <?php echo remove_junk($rdva_4['total']); ?></td>
        <?php endforeach; ?>
        <?php $result_f_5 = count_report_format_5($rdva['id']); foreach ($result_f_5 as $rdva_5):?>
          <td class="text-center"> <?php echo remove_junk($rdva_5['total']); ?></td>
        <?php endforeach; ?>
        <?php $result_f_6 = count_report_format_6($rdva['id']); foreach ($result_f_6 as $rdva_6):?>
          <td class="text-center"> <?php echo remove_junk($rdva_6['total']); ?></td>
        <?php endforeach; ?>
        <?php $result_f_7 = count_report_format_7($rdva['id']); foreach ($result_f_7 as $rdva_7):?>
          <td class="text-center"> <?php echo remove_junk($rdva_7['total']); ?></td>
        <?php endforeach; ?>
        <?php $result_f_8 = count_report_format_8($rdva['id']); foreach ($result_f_8 as $rdva_8):?>
          <td class="text-center"> <?php echo remove_junk($rdva_8['total']); ?></td>
        <?php endforeach; ?>

        <?php $result_f = count_report_format_t($rdva['id']); foreach ($result_f as $rdva_t):?>
          <td class="text-center"> <?php echo remove_junk($rdva_t['total']); ?></td>
        <?php endforeach; ?>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
    </div>
  </form>
  <?php endif;?>

<?php else:
  $session->msg("d", "No hay datos para mostrar. ");
  redirect('report_global_a', false);
endif;?>

</div>
</div>
</div>

</div>
<?php include_once('layouts/footer.php'); ?>
