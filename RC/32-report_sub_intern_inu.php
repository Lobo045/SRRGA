<?php
  $page_title = 'Reporte Movimientos';
  require_once('includes/load.php');
  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user         = current_user();
  $urank        = remove_junk(ucfirst($user['user_level']));
  $dept         = remove_junk(ucfirst($user['user_dept']));
  $all_user_32  = find_user_for_report_inhuma('users');
  $year         = date("Y");
  $syear        = fetch_rep_act();
  $select       = $_GET['select'];
?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>



  <div class="col-md-8"><div class="panel panel-default"><div class="panel-headingop clearfix">
    <strong><span class="glyphicon-panel glyphicon-print"></span><span>Reporte Proceso</span></strong>
      <div class="pull-right"> 
      </div>
    </div>

    <div class="panel-body">
      <form class="clearfix" method="post" action="32-report_sub_intern_imp_a" target="_blank">
        <table>
          <td class="text-center" style="width: 30%;">
            <label class="control-label">Fecha Inicial:</label>
            <input type="date" class="form-control" name="start-date" placeholder="From" min="1800-01-01" max="2050-01-01" autocomplete="off" require>
          </td>
          <td class="text-center" style="width: 5%;">
          <p>a</p>
          </td>
          <td class="text-center" style="width: 30%;">
            <label class="control-label">Fecha Final:</label>
            <input type="date" class="form-control" name="end-date" placeholder="To" min="1800-01-01" max="2050-01-01" autocomplete="off" require>
          </td>
        </table>
        <table>
          <td class="text-center" style="width: 20%;">
          <button type="submit" name="submit" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-book"></span>Generar Reporte</button>
          </td>
        </table>
      </form>
    </div>

  </div></div></div>


<?php include_once('layouts/footer.php'); ?>
