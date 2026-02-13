<?php
  $page_title = 'Reporte Movimientos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $urank = remove_junk(ucfirst($user['user_level']));
  $dept = remove_junk(ucfirst($user['user_dept']));
  $all_uscap = find_user_for_report_cap('users');
  $year = date("Y");
  $syear = fetch_rep_act();
  $select = $_GET['select'];
?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<?php if($dept === '1'): //Sistemas Indice?>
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
      <a href="report_global_user?select=1" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Reporte por Dia Vista</a>
      <a href="report_global_user?select=2" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-print"></span>Reporte por Dia Impresion</a>
      <a href="report_global_user?select=3" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Reporte Mensual Vista</a>
      <a href="report_global_user?select=4" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-print"></span>Reporte Mensual Impresion</a>
    </div>
  </div>
  </div>

  <?php if($select === '1'): //Select 1?>
    <div class="col-md-6">
    <div class="panel panel-default">
    <div class="panel-headingop clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-list-alt"></span>
    <span>Reporte Diario Vista</span>
    </strong>
    <div class="pull-right"> 
    </div>
    </div>
    <div class="panel-body" style="padding:5%;">
    
    <form class="clearfix" method="post" action="report_user_vista_a">
      <div class="form-group">
      <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
      <td class="text-center" style="width: 20%;">
      <label class="control-label">Usuario de Reporte:</label>
      <select class="form-control" name="us-assign" required>
      <option value="">Seleccionar Usuario</option>
      <?php  foreach ($all_uscap as $capt): ?>
      <option  value="<?php echo (int)$capt['id']; ?>" <?php if($act_sol['us_assign'] === $capt['id']): echo "Selected"; endif; ?> >
      <?php echo $capt['name'] ?> <?php echo $capt['ap_pat'] ?> <?php echo $capt['ap_mat'] ?></option>
      <?php endforeach; ?>
      </select>
      </td>

      <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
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

    <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
    <td class="text-center" style="width: 20%;">
    <button type="submit" name="submit" class="btn btn-primary" target="_blank">Reporte</button>
    </td>
    </table >
    </div>
    </form>
    </div>
    </div>
    </div>
  <?php endif; //Select 1?>

  <?php if($select === '2'): //Select 2?>
    <div class="col-md-6">
    <div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong>
        <span class="glyphicon-panel glyphicon-print"></span>
          <span>Reporte Proceso</span>
        </strong>
        <div class="pull-right"> 
        </div>
      </div>

      <div class="panel-body" style="padding:5%;">
      <form class="clearfix" method="post" action="report_user_imp_a" target="_blank">
    <?php if($uaenc === '1'): //Nivel Administrador?>
        <div class="form-group">
        <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
        <td class="text-center" style="width: 20%;">
        <label class="control-label">Usuario de Reporte:</label>
        <select class="form-control" name="us-assign" required>
        <option value="">Seleccionar Usuario</option>
        <?php  foreach ($all_uscap as $capt): ?>
        <option  value="<?php echo (int)$capt['id']; ?>" <?php if($act_sol['us_assign'] === $capt['id']): echo "Selected"; endif;?>>
        <?php echo $capt['name'] ?> <?php echo $capt['ap_pat'] ?> <?php echo $capt['ap_mat'] ?></option>
        <?php endforeach; ?>
        </select>
        </td>
    <?php endif;?>

    <?php if($uaenc === '5'): //Nivel Operador?>
      <div class="form-group">
      <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
      <td class="text-center" style="width: 20%;">
      <label class="control-label">Usuario de Reporte:</label>
      <select class="form-control" name="us-assign" required>
      <option value="">Seleccionar Usuario</option>
      <?php  foreach ($all_uscap as $capt): ?>
      <option  value="<?php echo (int)$capt['id']; ?>" <?php if($act_sol['us_assign'] === $capt['id']): echo "Selected"; endif;?>>
      <?php echo $capt['name'] ?> <?php echo $capt['ap_pat'] ?> <?php echo $capt['ap_mat'] ?></option>
      <?php endforeach; ?>
      </select>
      </td>
    <?php endif;?>

    <?php if($uaenc === '6'): //Nivel Supervisor?>
      <div class="form-group">
      <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
      <td class="text-center" style="width: 20%;">
      <label class="control-label">Usuario de Reporte:</label>
      <select class="form-control" name="us-assign" required>
      <option value="">Seleccionar Usuario</option>
      <?php  foreach ($all_uscap as $capt): ?>
      <option  value="<?php echo (int)$capt['id']; ?>" <?php if($act_sol['us_assign'] === $capt['id']): echo "Selected"; endif; ?> >
      <?php echo $capt['name'] ?> <?php echo $capt['ap_pat'] ?> <?php echo $capt['ap_mat'] ?></option>
      <?php endforeach; ?>
      </select>
      </td>
    <?php endif;?>

    <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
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

    <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
    <td class="text-center" style="width: 20%;">
    <button type="submit" name="submit" class="btn btn-primary" target="_blank">Reporte</button>
    </td>
    </table >
    </div>
    </form>
    </div>
    </div>
    </div>
  <?php endif; //Select 2?>

  <?php if($select === '3'): //Select 3?>
    <div class="col-md-6">
    <div class="panel panel-default">
    <div class="panel-headingop clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-list-alt"></span>
    <span>Reporte Proceso Vista</span>
    </strong>
    <div class="pull-right"> 
    </div>
    </div>
    <div class="panel-body" style="padding:5%;">
    <form class="clearfix" method="post" action="report_user_vista_b.php">

    <?php if($uaenc === '1'): //Nivel Administrador?>
      <div class="form-group">
      <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
      <td class="text-center" style="width: 20%;">
      <label class="control-label">Usuario de Reporte:</label>
      <select class="form-control" name="us-assign" required>
      <option value="">Seleccionar Usuario</option>
      <?php  foreach ($all_uscap as $capt): ?>
      <option  value="<?php echo (int)$capt['id']; ?>" <?php if($act_sol['us_assign'] === $capt['id']): echo "Selected"; endif; ?> >
      <?php echo $capt['name'] ?> <?php echo $capt['ap_pat'] ?> <?php echo $capt['ap_mat'] ?></option>
      <?php endforeach; ?>
      </select>
      </td>
    <?php endif;?>

    <?php if($uaenc === '5'): //Nivel Operador?>
      <div class="form-group">
      <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
      <td class="text-center" style="width: 20%;">
      <label class="control-label">Usuario de Reporte:</label>
      <select class="form-control" name="us-assign" required>
      <option value="">Seleccionar Usuario</option>
      <?php  foreach ($all_uscap as $capt): ?>
      <option  value="<?php echo (int)$capt['id']; ?>" <?php if($act_sol['us_assign'] === $capt['id']): echo "Selected"; endif; ?> >
      <?php echo $capt['name'] ?> <?php echo $capt['ap_pat'] ?> <?php echo $capt['ap_mat'] ?></option>
      <?php endforeach; ?>
      </select>
      </td>
    <?php endif;?>

    <?php if($uaenc === '6'): //Nivel Supervisor?>
      <div class="form-group">
      <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
      <td class="text-center" style="width: 20%;">
      <label class="control-label">Usuario de Reporte:</label>
      <select class="form-control" name="us-assign" required>
      <option value="">Seleccionar Usuario</option>
      <?php  foreach ($all_uscap as $capt): ?>
      <option  value="<?php echo (int)$capt['id']; ?>" <?php if($act_sol['us_assign'] === $capt['id']): echo "Selected"; endif; ?> >
      <?php echo $capt['name'] ?> <?php echo $capt['ap_pat'] ?> <?php echo $capt['ap_mat'] ?></option>
      <?php endforeach; ?>
      </select>
      </td>
    <?php endif;?>

    <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
      <div class="form-group">
      <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
      <td class="text-center" style="width: 20%;">
      <label class="control-label">Mes de Reporte:</label>
      <select class="form-control" name="mounth" required>
        <option value="">Seleccionar Mes</option>
        <option  value="1">01-Enero</option>
        <option  value="2">02-Febrero</option>
        <option  value="3">03-Marzo</option>
        <option  value="4">04-Abril</option>
        <option  value="5">05-Mayo</option>
        <option  value="6">06-Junio</option>
        <option  value="7">07-Julio</option>
        <option  value="8">08-Agosto</option>
        <option  value="9">09-Septiembre</option>
        <option  value="10">10-Octubre</option>
        <option  value="11">11-Noviembre</option>
        <option  value="12">12-Diciembre</option>
      </select>
      </td>
      <td class="text-center" style="width: 20%;">
      <label class="control-label">Año:</label>
      <select class="form-control" name="fetch-year" required>
      <option value="">Seleccionar Año</option>
      <?php  foreach ($syear as $sy): ?>
      <option  value="<?php echo $sy['yearfech'] ?>">
      <?php echo $sy['yearfech'] ?><?php echo $sy['id'] ?></option>
      <?php endforeach; ?>
      </select>
      </td>
    </table >

    <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
    <td class="text-center" style="width: 20%;">
    <button type="submit" name="submit" class="btn btn-primary" target="_blank">Reporte</button>
    </td>
    </table >
    </div>
    </form>
    </div>
    </div>
    </div>
  <?php endif; //Select 3?>

  <?php if($select === '4'): //Select 4?>
    <div class="col-md-6">
    <div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong>
        <span class="glyphicon-panel glyphicon-print"></span>
          <span>Reporte Proceso</span>
        </strong>
        <div class="pull-right"> 
        </div>
      </div>

      <div class="panel-body" style="padding:5%;">
      <form class="clearfix" method="post" action="report_user_imp_b" target="_blank">
    <?php if($uaenc === '1'): //Nivel Administrador?>
        <div class="form-group">
        <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
        <td class="text-center" style="width: 20%;">
        <label class="control-label">Usuario de Reporte:</label>
        <select class="form-control" name="us-assign" required>
        <option value="">Seleccionar Usuario</option>
        <?php  foreach ($all_uscap as $capt): ?>
        <option  value="<?php echo (int)$capt['id']; ?>" <?php if($act_sol['us_assign'] === $capt['id']): echo "Selected"; endif;?>>
        <?php echo $capt['name'] ?> <?php echo $capt['ap_pat'] ?> <?php echo $capt['ap_mat'] ?></option>
        <?php endforeach; ?>
        </select>
        </td>
    <?php endif;?>

    <?php if($uaenc === '5'): //Nivel Operador?>
      <div class="form-group">
      <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
      <td class="text-center" style="width: 20%;">
      <label class="control-label">Usuario de Reporte:</label>
      <select class="form-control" name="us-assign" required>
      <option value="">Seleccionar Usuario</option>
      <?php  foreach ($all_uscap as $capt): ?>
      <option  value="<?php echo (int)$capt['id']; ?>" <?php if($act_sol['us_assign'] === $capt['id']): echo "Selected"; endif;?>>
      <?php echo $capt['name'] ?> <?php echo $capt['ap_pat'] ?> <?php echo $capt['ap_mat'] ?></option>
      <?php endforeach; ?>
      </select>
      </td>
    <?php endif;?>

    <?php if($uaenc === '6'): //Nivel Supervisor?>
      <div class="form-group">
      <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
      <td class="text-center" style="width: 20%;">
      <label class="control-label">Usuario de Reporte:</label>
      <select class="form-control" name="us-assign" required>
      <option value="">Seleccionar Usuario</option>
      <?php  foreach ($all_uscap as $capt): ?>
      <option  value="<?php echo (int)$capt['id']; ?>" <?php if($act_sol['us_assign'] === $capt['id']): echo "Selected"; endif; ?> >
      <?php echo $capt['name'] ?> <?php echo $capt['ap_pat'] ?> <?php echo $capt['ap_mat'] ?></option>
      <?php endforeach; ?>
      </select>
      </td>
    <?php endif;?>

    <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
      <div class="form-group">
      <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
      <td class="text-center" style="width: 20%;">
      <label class="control-label">Mes de Reporte:</label>
      <select class="form-control" name="date" required>
        <option value="">Seleccionar Mes</option>
        <option  value="1">01-Enero</option>
        <option  value="2">02-Febrero</option>
        <option  value="3">03-Marzo</option>
        <option  value="4">04-Abril</option>
        <option  value="5">05-Mayo</option>
        <option  value="6">06-Junio</option>
        <option  value="7">07-Julio</option>
        <option  value="8">08-Agosto</option>
        <option  value="9">09-Septiembre</option>
        <option  value="10">10-Octubre</option>
        <option  value="11">11-Noviembre</option>
        <option  value="12">12-Diciembre</option>
      </select>
      </td>
      <td class="text-center" style="width: 20%;">
      <label class="control-label">Año:</label>
      <select class="form-control" name="fetch-year" required>
      <option value="">Seleccionar Año</option>
      <?php  foreach ($syear as $sy): ?>
      <option  value="<?php echo $sy['yearfech'] ?>">
      <?php echo $sy['yearfech'] ?><?php echo $sy['id'] ?></option>
      <?php endforeach; ?>
      </select>
      </td>
    </table >

    <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
    <td class="text-center" style="width: 20%;">
    <button type="submit" name="submit" class="btn btn-primary" target="_blank">Reporte</button>
    </td>
    </table >
    </div>
    </form>
    </div>
    </div>
    </div>
  <?php endif; //Select 4?>

<?php endif; ?>

<?php if($dept === '4'): //Depto Atencion al publico?>
  <div class="col-md-6">
  <div class="panel panel-default">
  <div class="panel-headingop clearfix">
  <strong>
  <img class="img-tittle" src=".\libs\css\img\B\note.png">
  <span>Reporte de Movimientos Solicitudes</span>
  </strong>
  </div>
  
  <form class="clearfix" method="post" action="report_solicitudfech.php" target="_blank">
    <table class="table">
    <td><label class="form-label">Seleccione el Mes y el Año</label></td>
    </table>


    <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
  <td class="text-center" style="width: 20%;">
  <label class="control-label">Mes de Reporte:</label>
  <select class="form-control" name="fetch-month" required>
  <option value="">Seleccionar Mes</option>
  <option  value="1">01-Enero</option>
  <option  value="2">02-Febrero</option>
  <option  value="3">03-Marzo</option>
  <option  value="4">04-Abril</option>
  <option  value="5">05-Mayo</option>
  <option  value="6">06-Junio</option>
  <option  value="7">07-Julio</option>
  <option  value="8">08-Agosto</option>
  <option  value="9">09-Septiembre</option>
  <option  value="10">10-Octubre</option>
  <option  value="11">11-Noviembre</option>
  <option  value="12">12-Diciembre</option>
  </select>
  </td>
  <td class="text-center" style="width: 20%;">
  <label class="control-label">Año:</label>
  <select class="form-control" name="fetch-year" required>
  <option value="">Seleccionar Año</option>
  <?php  foreach ($syear as $sy): ?>
  <option  value="<?php echo $sy['yearfech'] ?>">
  <?php echo $sy['yearfech'] ?><?php echo $sy['id'] ?></option>
  <?php endforeach; ?>
  </select>
  </td>
  </table >

    <table class="table">
    <td class="text-center" style="width: 20%;">
    <button type="submit" name="submit" class="btn btn-primary" target="_blank">Reporte</button>
    </td>
    </table >
  </form>
  </div>
  </div>
  </div>
<?php endif;?>

<?php if($dept === '20'): //Depto Captura?>
  <div class="col-md-5">
  <div class="panel panel-default">
  <div class="panel-headingop clearfix">
  <strong>
  <img class="img-tittle" src=".\libs\css\img\B\note.png">
  <span>Reporte de Movimientos Solicitudes por Dia</span>
  </strong>
  </div>
  
  <form class="clearfix" method="post" action="report_solicitudfech_b.php" target="_blank">
    <table class="table">
    <td><label class="form-label">Seleccione el dia</label></td>
    </table>

    <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
    <td class="text-center" style="width: 5%;">
  <label for="rep-fech-day" class="control-label">Fecha de reporte:</label>
  <input type="date" class="form-control" name="rep-fech-day" placeholder="Fecha de Registro" min="2019-01-01" max="2050-01-01" autocomplete="off" required>
  </td>
  </table >

    <table class="table">
    <td class="text-center" style="width: 20%;">
    <button type="submit" name="submit" class="btn btn-primary" target="_blank">Generar</button>
    </td>
    </table >
  </form>
  </div>
  </div>
  </div>

  <div class="col-md-5">
  <div class="panel panel-default">
  <div class="panel-headingop clearfix">
  <strong>
  <img class="img-tittle" src=".\libs\css\img\B\note.png">
  <span>Reporte de Movimientos Solicitudes por Mes</span>
  </strong>
  </div>
  
  <form class="clearfix" method="post" action="report_solicitudfech.php" target="_blank">
    <table class="table">
    <td><label class="form-label">Seleccione el Mes y el Año</label></td>
    </table>

    <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
  <td class="text-center" style="width: 20%;">
  <label class="control-label">Mes de Reporte:</label>
  <select class="form-control" name="fetch-month" >
  <option value="">Seleccionar Mes</option>
  <option  value="1">01-Enero</option>
  <option  value="2">02-Febrero</option>
  <option  value="3">03-Marzo</option>
  <option  value="4">04-Abril</option>
  <option  value="5">05-Mayo</option>
  <option  value="6">06-Junio</option>
  <option  value="7">07-Julio</option>
  <option  value="8">08-Agosto</option>
  <option  value="9">09-Septiembre</option>
  <option  value="10">10-Octubre</option>
  <option  value="11">11-Noviembre</option>
  <option  value="12">12-Diciembre</option>
  </select>
  </td>
  <td class="text-center" style="width: 20%;">
  <label class="control-label">Año:</label>
  <select class="form-control" name="fetch-year" required>
  <option value="">Seleccionar Año</option>
  <?php  foreach ($syear as $sy): ?>
  <option  value="<?php echo $sy['yearfech'] ?>">
  <?php echo $sy['yearfech'] ?><?php echo $sy['id'] ?></option>
  <?php endforeach; ?>
  </select>
  </td>
  </table >

  <table class="table">
  <td class="text-center" style="width: 20%;">
  <button type="submit" name="submit" class="btn btn-primary" target="_blank">Reporte</button>
  </td>
  </table >
  </form>
  </div>
  </div>
  </div>
  
<?php endif;?>

<?php include_once('layouts/footer.php'); ?>
