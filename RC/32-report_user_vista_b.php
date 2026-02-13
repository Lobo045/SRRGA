<?php
 require_once('includes/load.php');
 $current_time = time(); 
 $user         = current_user();
 $page_title   = 'Reporte vista Por Usuario';
 $useradd      = $_SESSION["user_id"];
 $uaenc        = remove_junk(ucfirst($user['user_enc']));
 $urank        = remove_junk(ucfirst($user['user_level']));
 $area         = remove_junk(ucfirst($user['user_dept']));
 //$all_uscap    = find_alluserinsol('users');
 page_require_level(5);
?>

<?php //Arreglado 05-10-2022
 if(isset($_POST['submit'])){
  $req_dates = array('start-date');
  validate_fields($req_dates);
  if(empty($errors))
  {
    $start_date   = remove_junk($db->escape($_POST['start-date']));
    $end_date     = remove_junk($db->escape($_POST['end-date']));
    $date1        = date("Y-m-d", strtotime($start_date));
    $date2        = date("Y-m-d", strtotime($end_date));
    $date1        = $date1.' 00:00:00';
    $date2        = $date2.' 23:59:59';
    $us_data     = remove_junk($db->escape($_POST['us-assign']));
  }
  else{
    $session->msg("d", $errors);
    redirect('32-report_inhu', false);
  }
 } 
 else{
  $session->msg("d", "Seleccionar Fecha");
  redirect('32-report_inhu', false);
 }
?>

<?php
  $c_inhuma_add = count_by_total($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_0 = count_by_type_0($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_0_1 = count_by_type_0_1($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_0_2 = count_by_type_0_2($date1,$date2,'32_pro_ord_inu');

  $c_inhuma_1 = count_by_type_1($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_1_1 = count_by_type_1_1($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_1_2 = count_by_type_1_2($date1,$date2,'32_pro_ord_inu');

  $c_inhuma_2 = count_by_type_2($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_2_1 = count_by_type_2_1($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_2_2 = count_by_type_2_2($date1,$date2,'32_pro_ord_inu');

  $c_inhuma_3 = count_by_type_3($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_3_1 = count_by_type_3_1($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_3_2 = count_by_type_3_2($date1,$date2,'32_pro_ord_inu');



  $c_inhuma_end = count_by_total_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_0_end = count_by_type_0_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_0_1_end = count_by_type_0_1_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_0_2_end = count_by_type_0_2_end($date1,$date2,'32_pro_ord_inu');

  $c_inhuma_1_end = count_by_type_1_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_1_1_end = count_by_type_1_1_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_1_2_end = count_by_type_1_2_end($date1,$date2,'32_pro_ord_inu');

  $c_inhuma_2_end = count_by_type_2_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_2_1_end = count_by_type_2_1_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_2_2_end = count_by_type_2_2_end($date1,$date2,'32_pro_ord_inu');

  $c_inhuma_3_end = count_by_type_3_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_3_1_end = count_by_type_3_1_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_3_2_end = count_by_type_3_2_end($date1,$date2,'32_pro_ord_inu');

  //$c_inhuma_atend   = count_by_inhuma_atend($date1,$date2,$us_data,'32_pro_ord_inu');
  //$inhumation_o     = find_report_data_inhuma_open_print($date1,$date2,$us_data);
  //$inhumation_at    = find_report_data_inhuma_atend_print($date1,$date2,$us_data);
  //$see_users        = find_nameuser($us_data);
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
<span class="glyphicon-panel glyphicon-dashboard"></span>
<span>Reporte del dia <?php echo read_dateofftime($date1);?> a <?php echo read_dateofftime($date2);?></span>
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
  <?php if($c_inhuma_add['total'] === '0'): //Mostrar si hay Equipos Agregados?>
  <table class="table">
    <td style="width: 30%;">
      <h1>Sin datos que Mostrar</h1>
    </td>
  </table>
  <?php endif; //Equip?>

<form enctype="multipart/form-data">
  <table style="width: 100%;" class="table table-bordered table-striped">
    <thead>
      <tr>
      <th class="text-center" style="width: 50%;"><h4>Tramites Ingresados<h4></th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td class="text-center">
          <p class="form-view"><?php echo remove_junk($c_inhuma_add['total']);?></p>
        </td>
      </tr>
    </tbody>
  </table>

  <table style="width: 100%;" class="table table-bordered table-striped">
    <thead>
    </thead>
    <tbody>
      <tr>
        <td class="text-center">
          <table style="width: 100%;" class="table table-striped">
            <thead>
            <tr>
            <th colspan="2" class="text-center" style="width: 50%;"><h4>Sin Categoria: <?php echo remove_junk($c_inhuma_0['total']);?><h4></th>
            </tr>
            </thead>
            <tbody>
            <tr>
              <td class="text-center">
                <table style="width: 100%;" class="table table-bordered">
                  <thead>
                  <tr>
                  <th class="text-center" style="width: 50%;"><h4>Muerte Fetal<h4></th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr>
                    <td class="text-center">
                      <p class="form-view"><?php echo remove_junk($c_inhuma_0_1['total']);?></p>
                    </td>
                  </tr>
                  </tbody>
                </table>
              </td>
              <td class="text-center">
                <table style="width: 100%;" class="table table-bordered">
                <thead>
                <tr>
                <th class="text-center" style="width: 50%;"><h4>Fallecimiento<h4></th>
                </tr>
                </thead>
                <tbody>
                <tr>
                  <td class="text-center">
                    <p class="form-view"><?php echo remove_junk($c_inhuma_0_2['total']);?></p>
                  </td>
                </tr>
                </tbody>
                </table>
              </td>
            </tr>
            </tbody>
          </table>
        </td>
        <td class="text-center">
          <table style="width: 100%;" class="table table-striped">
            <thead>
              <tr>
              <th colspan="2" class="text-center" style="width: 50%;"><h4>Defuncion Natural: <?php echo remove_junk($c_inhuma_1['total']);?><h4></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">
                  <table style="width: 100%;" class="table table-bordered">
                    <thead>
                    <tr>
                    <th class="text-center" style="width: 50%;"><h4>Muerte Fetal<h4></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td class="text-center">
                        <p class="form-view"><?php echo remove_junk($c_inhuma_1_1['total']);?></p>
                      </td>
                    </tr>
                    </tbody>
                  </table>
                </td>
                <td class="text-center">
                  <table style="width: 100%;" class="table table-bordered">
                  <thead>
                  <tr>
                  <th class="text-center" style="width: 50%;"><h4>Fallecimiento<h4></th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr>
                    <td class="text-center">
                      <p class="form-view"><?php echo remove_junk($c_inhuma_1_2['total']);?></p>
                    </td>
                  </tr>
                  </tbody>
                  </table>
                </td>
              </tr>
            </tbody>
          </table>
        </td>
        <td class="text-center">
          <table style="width: 100%;" class="table table-striped">
            <thead>
              <tr>
              <th colspan="2" class="text-center" style="width: 50%;"><h4>Traslado Nacional e Internacional: <?php echo remove_junk($c_inhuma_2['total']);?><h4></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">
                  <table style="width: 100%;" class="table table-bordered">
                    <thead>
                    <tr>
                    <th class="text-center" style="width: 50%;"><h4>Muerte Fetal<h4></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td class="text-center">
                        <p class="form-view"><?php echo remove_junk($c_inhuma_2_1['total']);?></p>
                      </td>
                    </tr>
                    </tbody>
                  </table>
                </td>
                <td class="text-center">
                  <table style="width: 100%;" class="table table-bordered">
                  <thead>
                  <tr>
                  <th class="text-center" style="width: 50%;"><h4>Fallecimiento<h4></th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr>
                    <td class="text-center">
                      <p class="form-view"><?php echo remove_junk($c_inhuma_2_2['total']);?></p>
                    </td>
                  </tr>
                  </tbody>
                  </table>
                </td>
              </tr>
            </tbody>
          </table>
        </td>
        <td class="text-center">
          <table style="width: 100%;" class="table table-striped">
              <thead>
                <tr>
                <th colspan="2" class="text-center" style="width: 50%;"><h4>CODE: <?php echo remove_junk($c_inhuma_3['total']);?><h4></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="text-center">
                    <table style="width: 100%;" class="table table-bordered">
                      <thead>
                      <tr>
                      <th class="text-center" style="width: 50%;"><h4>Muerte Fetal<h4></th>
                      </tr>
                      </thead>
                      <tbody>
                      <tr>
                        <td class="text-center">
                          <p class="form-view"><?php echo remove_junk($c_inhuma_3_1['total']);?></p>
                        </td>
                      </tr>
                      </tbody>
                    </table>
                  </td>
                  <td class="text-center">
                    <table style="width: 100%;" class="table table-bordered">
                    <thead>
                    <tr>
                    <th class="text-center" style="width: 50%;"><h4>Fallecimiento<h4></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td class="text-center">
                        <p class="form-view"><?php echo remove_junk($c_inhuma_3_2['total']);?></p>
                      </td>
                    </tr>
                    </tbody>
                    </table>
                  </td>
                </tr>
              </tbody>
          </table>
        </td>
      </tr>
    </tbody>
  </table>

  <table style="width: 100%;" class="table table-bordered table-striped">
    <thead>
      <tr>
      <th class="text-center" style="width: 50%;"><h4>Tramites que se les ingreso el Folio de Formato<h4></th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td class="text-center">
          <p class="form-view"><?php echo remove_junk($c_inhuma_end['total']);?></p>
        </td>
      </tr>
    </tbody>
  </table>

  <table style="width: 100%;" class="table table-bordered table-striped">
    <thead>
    </thead>
    <tbody>
      <tr>
        <td class="text-center">
          <table style="width: 100%;" class="table table-striped">
            <thead>
            <tr>
            <th colspan="2" class="text-center" style="width: 50%;"><h4>Sin Categoria: <?php echo remove_junk($c_inhuma_0_end['total']);?><h4></th>
            </tr>
            </thead>
            <tbody>
            <tr>
              <td class="text-center">
                <table style="width: 100%;" class="table table-bordered">
                  <thead>
                  <tr>
                  <th class="text-center" style="width: 50%;"><h4>Muerte Fetal<h4></th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr>
                    <td class="text-center">
                      <p class="form-view"><?php echo remove_junk($c_inhuma_0_1_end['total']);?></p>
                    </td>
                  </tr>
                  </tbody>
                </table>
              </td>
              <td class="text-center">
                <table style="width: 100%;" class="table table-bordered">
                <thead>
                <tr>
                <th class="text-center" style="width: 50%;"><h4>Fallecimiento<h4></th>
                </tr>
                </thead>
                <tbody>
                <tr>
                  <td class="text-center">
                    <p class="form-view"><?php echo remove_junk($c_inhuma_0_2_end['total']);?></p>
                  </td>
                </tr>
                </tbody>
                </table>
              </td>
            </tr>
            </tbody>
          </table>
        </td>
        <td class="text-center">
          <table style="width: 100%;" class="table table-striped">
            <thead>
              <tr>
              <th colspan="2" class="text-center" style="width: 50%;"><h4>Defuncion Natural: <?php echo remove_junk($c_inhuma_1_end['total']);?><h4></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">
                  <table style="width: 100%;" class="table table-bordered">
                    <thead>
                    <tr>
                    <th class="text-center" style="width: 50%;"><h4>Muerte Fetal<h4></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td class="text-center">
                        <p class="form-view"><?php echo remove_junk($c_inhuma_1_1_end['total']);?></p>
                      </td>
                    </tr>
                    </tbody>
                  </table>
                </td>
                <td class="text-center">
                  <table style="width: 100%;" class="table table-bordered">
                  <thead>
                  <tr>
                  <th class="text-center" style="width: 50%;"><h4>Fallecimiento<h4></th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr>
                    <td class="text-center">
                      <p class="form-view"><?php echo remove_junk($c_inhuma_1_2_end['total']);?></p>
                    </td>
                  </tr>
                  </tbody>
                  </table>
                </td>
              </tr>
            </tbody>
          </table>
        </td>
        <td class="text-center">
          <table style="width: 100%;" class="table table-striped">
            <thead>
              <tr>
              <th colspan="2" class="text-center" style="width: 50%;"><h4>Traslado Nacional e Internacional: <?php echo remove_junk($c_inhuma_2_end['total']);?><h4></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">
                  <table style="width: 100%;" class="table table-bordered">
                    <thead>
                    <tr>
                    <th class="text-center" style="width: 50%;"><h4>Muerte Fetal<h4></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td class="text-center">
                        <p class="form-view"><?php echo remove_junk($c_inhuma_2_1_end['total']);?></p>
                      </td>
                    </tr>
                    </tbody>
                  </table>
                </td>
                <td class="text-center">
                  <table style="width: 100%;" class="table table-bordered">
                  <thead>
                  <tr>
                  <th class="text-center" style="width: 50%;"><h4>Fallecimiento<h4></th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr>
                    <td class="text-center">
                      <p class="form-view"><?php echo remove_junk($c_inhuma_2_2_end['total']);?></p>
                    </td>
                  </tr>
                  </tbody>
                  </table>
                </td>
              </tr>
            </tbody>
          </table>
        </td>
        <td class="text-center">
          <table style="width: 100%;" class="table table-striped">
              <thead>
                <tr>
                <th colspan="2" class="text-center" style="width: 50%;"><h4>CODE: <?php echo remove_junk($c_inhuma_3_end['total']);?><h4></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="text-center">
                    <table style="width: 100%;" class="table table-bordered">
                      <thead>
                      <tr>
                      <th class="text-center" style="width: 50%;"><h4>Muerte Fetal<h4></th>
                      </tr>
                      </thead>
                      <tbody>
                      <tr>
                        <td class="text-center">
                          <p class="form-view"><?php echo remove_junk($c_inhuma_3_1_end['total']);?></p>
                        </td>
                      </tr>
                      </tbody>
                    </table>
                  </td>
                  <td class="text-center">
                    <table style="width: 100%;" class="table table-bordered">
                    <thead>
                    <tr>
                    <th class="text-center" style="width: 50%;"><h4>Fallecimiento<h4></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td class="text-center">
                        <p class="form-view"><?php echo remove_junk($c_inhuma_3_2_end['total']);?></p>
                      </td>
                    </tr>
                    </tbody>
                    </table>
                  </td>
                </tr>
              </tbody>
          </table>
        </td>
      </tr>
    </tbody>
  </table>





  <table>
    <td class="text-center" style="width: 40%;">
    </td>
    <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </td>
  </table>
</form>

</div>
</div>
</div>

</div>
<?php include_once('layouts/footer.php'); ?>
