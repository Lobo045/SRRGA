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
 $syear = fetch_rep_act()
?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="col-md-6">
  <div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong>
        <img class="img-tittle" src=".\libs\css\img\B\note.png">
        <span>Reporte Soporte </span>
      </strong>
      <div class="pull-right"> 
      </div>
    </div>

    <div class="panel-body" style="padding:5%;">
    <form class="clearfix" method="post" action="1-report_support_fech_user" target="_blank">

    <div class="form-group">
    <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
    <td class="text-center" style="width: 20%;">
    <label class="control-label">Usuario de Reporte:</label>
    <select class="form-control" name="us-assign">
    <option value="">Seleccionar Usuario</option>
    <option value="%">Todos</option>
    <?php  foreach ($all_uscap as $capt): ?>
    <option  value="<?php echo (int)$capt['id']; ?>" <?php if($act_sol['us_assign'] === $capt['id']): echo "Selected"; endif; ?> >
    <?php echo $capt['name'] ?> <?php echo $capt['ap_pat'] ?> <?php echo $capt['ap_mat'] ?></option>
    <?php endforeach; ?>
    </select>
    </td>


  <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
  <div class="form-group">
  <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
  <td class="text-center" style="width: 20%;">
  <label class="control-label">Mes de Reporte:</label>
  <select class="form-control" name="date" >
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
  <select class="form-control" name="fetch-year">
  <option value="">Seleccionar Año</option>
  <?php  foreach ($syear as $sy): ?>
  <option  value="<?php echo $sy['yearfech'] ?>">
  <?php echo $sy['yearfech'] ?><?php echo $sy['id'] ?></option>
  <?php endforeach; ?>
  </select>
  </td>
  </table>

  <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
  <td class="text-center" style="width: 20%;">
  <button type="submit" name="submit" class="btn btn-primary" target="_blank">Reporte</button>
  </td>
  </table >


<?php include_once('layouts/footer.php'); ?>
