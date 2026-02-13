<?php
  $page_title = 'Reporte Movimientos';
  require_once('includes/load.php');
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

  <?php // Botones ?>
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-headingop clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-list-alt"></span>
  <span>Menu</span>
  </strong>
  </div>
    <div class="panel-body">
      <a href="32-report_inhu?select=1" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Reporte por Dia Vista</a>
      <a href="32-report_inhu?select=2" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-print"></span>Reporte por Dia Impresion</a>
      <a href="32-report_inhu?select=3" class="btn btn-primary"><span class="glyphicon-btn-xl  glyphicon-eye-open"></span>Reporte por tipo</a>
      <a href="32-report_inhu?select=4" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-print"></span>Reporte por Dia Impresion</a>
      <a href="32-control_data_inhumation" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control</a>
    </div>
  </div>
  </div>

<?php if($select === '1'): //Select 1?>
  <div class="col-md-8"><div class="panel panel-default"><div class="panel-headingop clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Reporte Diario Ordenes de Inhumacion</span></strong>
    <div class="pull-right"> 
    </div>
  </div>
  <div class="panel-body">
    <form class="clearfix" method="post" action="32-report_user_vista_a">
      <table>
        <td class="text-center">
        <label class="control-label">Usuario de Reporte:</label>
        <select class="form-control" name="us-assign" required>
        <option value="">Seleccionar Usuario Activo en Depto</option>
        <?php  foreach ($all_user_32 as $capt): ?>
        <option  value="<?php echo (int)$capt['id']; ?>" <?php if($act_sol['us_assign'] === $capt['id']): echo "Selected"; endif; ?> >
        <?php echo $capt['name'] ?> <?php echo $capt['ap_pat'] ?> <?php echo $capt['ap_mat'] ?></option>
        <?php endforeach; ?>
        </select>
        </td>
      </table>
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
<?php endif; //Select 1?>

<?php if($select === '2'): //Select 2?>
  <div class="col-md-8"><div class="panel panel-default"><div class="panel-headingop clearfix">
    <strong><span class="glyphicon-panel glyphicon-print"></span><span>Reporte Proceso</span></strong>
      <div class="pull-right"> 
      </div>
    </div>

    <div class="panel-body">
      <form class="clearfix" method="post" action="32-report_user_imp_a" target="_blank">
        <table>
          <td class="text-center">
            <label class="control-label">Usuario de Reporte:</label>
            <select class="form-control" name="us-assign" required>
            <option value="">Seleccionar Usuario Activo en Depto</option>
            <?php  foreach ($all_user_32 as $capt): ?>
            <option  value="<?php echo (int)$capt['id']; ?>" <?php if($act_sol['us_assign'] === $capt['id']): echo "Selected"; endif; ?> >
            <?php echo $capt['name'] ?> <?php echo $capt['ap_pat'] ?> <?php echo $capt['ap_mat'] ?></option>
            <?php endforeach; ?>
            </select>
          </td>
        </table>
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
<?php endif; //Select 2?>

<?php if($select === '3'): //Select 3?>
  <div class="col-md-8"><div class="panel panel-default"><div class="panel-headingop clearfix">
    <strong><span class="glyphicon-panel glyphicon-eye-open"></span><span>Reporte por Tipo</span></strong>
      <div class="pull-right"> 
      </div>
    </div>

    <div class="panel-body">
      <form class="clearfix" method="post" action="32-report_user_vista_b">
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
<?php endif; //Select 3?>

<?php if($select === '4'): //Select 4?>
  <div class="col-md-8"><div class="panel panel-default"><div class="panel-headingop clearfix">
    <strong><span class="glyphicon-panel glyphicon-print"></span><span>Reporte Proceso</span></strong>
      <div class="pull-right"> 
      </div>
    </div>

    <div class="panel-body">
      <form class="clearfix" method="post" action="32-report_user_imp_b" target="_blank">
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
<?php endif; //Select 4?>

<?php include_once('layouts/footer.php'); ?>
