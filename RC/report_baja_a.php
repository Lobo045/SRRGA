<?php
$page_title = 'Reporte Movimientos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $prueba = find_by_baja('products',$_GET['fech']);
  $urank = remove_junk(ucfirst($user['user_level']));
  $all_uscap = find_user_for_report_cap('users');
  $year = date("Y");
  $syear = fetch_rep()
?>

<?php 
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
        <span>Reporte de Movimientos</span>
      </strong>
      <div class="pull-right"> 
      </div>
    </div>

    <div class="panel-body" style="padding:5%;">



      <form class="clearfix" method="post" action="report_globalfech_user.php" target="_blank">
        <?php if($uaenc === '1'): //Nivel Administrador?>
          <div class="form-group">
                <table align = "center" class="table" style="border-collapse: collapse; width: 60%; display:block;">
                <td class="text-center" style="width: 20%;">
                  <label class="control-label">Usuario de Reporte:</label>
                  <select class="form-control" name="us-assign">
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
                  <select class="form-control" name="us-assign">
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
                  <select class="form-control" name="us-assign">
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
                    <select class="form-control" name="date" >
                    <option value="">Seleccionar Mes</option>
                    <option  value="1">Enero</option>
                    <option  value="2">Febrero</option>
                    <option  value="3">Marzo</option>
                    <option  value="4">Abril</option>
                    <option  value="5">Mayo</option>
                    <option  value="6">Junio</option>
                    <option  value="7">Julio</option>
                    <option  value="8">Agosto</option>
                    <option  value="9">Septiembre</option>
                    <option  value="10">Octubre</option>
                    <option  value="11">Noviembre</option>
                    <option  value="12">Diciembre</option>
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
                  
                </table >
                  <?PHP /*<table align = "center" class="table" style="width: 100%; display:block;">
                    <td><label class="form-label">Rango de fechas</label></td>
                    </table>
                        <div class="input-group">
                        <table align = "center" class="table table-bordered" style="border-collapse: collapse; width: 100%; display:block;">
                        <td class="text-center" style="width: 30%;">
                          <input type="date" class="form-control" name="start-date" placeholder="From" min="1800-01-01" max="2050-01-01" autocomplete="off" require>
                          </td>
                        <td class="text-center" style="width: 5%;">
                          <span class="input-group-addon">></span>
                        </td>
                          <td class="text-center" style="width: 30%;">
                          <input type="date" class="form-control" name="end-date" placeholder="To" min="1800-01-01" max="2050-01-01" autocomplete="off" require>
                          </td>
                          </div>
                        </table>
                      </div>
                      */
                  ?>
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

<div class="col-md-6">
  <div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong>
        <img class="img-tittle" src=".\libs\css\img\B\note.png">
        <span>Reporte de Movimientos</span>
      </strong>
      <div class="pull-right"> 
      </div>
    </div>

    <div class="panel-body" style="padding:5%;">

<?php foreach ($prueba as $prueb):?>
  <table class="table table-bordered table-striped">
			<thead>
				<tr>
        <th class="text-center" style="width: 1%;">#:</th>
          <th class="text-center" style="width: 1%;">Codigo:</th>
          <th class="text-center" style="width: 10%;">Estado:</th>
          <th class="text-center" style="width: 5%;">Imagen:</th>
          <th class="text-center" style="width: 10%;">Tipo:</th>
          <th class="text-center" style="width: 10%;">Marca:</th>
          <th class="text-center" style="width: 10%;">Modelo:</th>
          <th class="text-center" style="width: 10%;">N/S:</th>
          <th class="text-center" style="width: 5%;">Asignado:</th>
          <th class="text-center" style="width: 10%;">Acciones:</th>
				</tr>
			</thead>
			<tbody>
				<tr>
          <td><?php echo $n++; ?></td>
            <td class="text-center">  <?php echo remove_junk($prueb['pro_code']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($prueb['name_sta']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($prueb['name_cat']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($prueb['name_mark']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($prueb['name_mod']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($prueb['pro_ser']); ?></td>
            <td class="text-center"> <?php echo mb_strtoupper($prueb['usname']); ?> <?php echo mb_strtoupper($prueb['ap_pat']); ?> <?php echo mb_strtoupper($prueb['ap_mat']); ?></td>
            <td class="text-center">
            <div class="btn-group">
            <a href="view_product.php?id=<?php echo (int)$prueb['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
            <img class="img-minbot" src=".\libs\css\img\W\magni.png">
            </a>
            <a href="edit_product.php?id=<?php echo (int)$prueb['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
            <img class="img-minbot" src=".\libs\css\img\W\edit.png">
            </a>
          </td>
				</tr>
			</tbody>
		</table> 
    <?php endforeach; ?>
    </div>

  </div>
</div>


<?php include_once('layouts/footer.php'); ?>
