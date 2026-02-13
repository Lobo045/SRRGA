<script language="JavaScript" type="text/javascript" src=".\libs\css\ajax.js"></script>

<?php //Configuracion y Datos
  //Configuracion de la Pagina
  $page_title = 'Solicitudes';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  page_require_level(9);
  //Configuracion de Datos Generales
  $user = current_user();
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $usfix = remove_junk(ucfirst($user['id']));
  $urank = remove_junk(ucfirst($user['user_level']));
  $area= remove_junk(ucfirst($user['user_dept']));
  $uarea = remove_junk(ucfirst($user['user_dept']));
  $uaenc2 = remove_junk(ucfirst($user['user_level']));
  $userid = remove_junk(ucfirst($user['id']));
  $tip_def = $_GET['tip'];
?>

<div class="panel-body"><!--Div Correcto -->
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>


<?php if(empty($tip_def)):?>
<?php // Botones ?>
<div class="row"><div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-collapse-down"></span>
      <span>Seleccionar Tipo de deceso:</span>
      </strong>
    </div>
    <div class="panel-body">
    <form action="32-add_data_menu?tip=<?php echo $tip_def; ?>" method="POST" enctype="multipart/form-data">
      <a href="32-add_data_menu?tip=1" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Muerte Fetal</a>
      <a href="32-add_data_menu?tip=2" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Fallecimiento</a>
      <a href="32-add_data_menu?tip=3" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Miembro Corporal</a>
      <a href="32-add_data_menu?tip=5" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Nacional</a>
      <a href="32-add_data_menu?tip=6" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Internacional</a>


      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </form>
    </div>
  </div>
</div></div>
<?php endif; ?>

<?php if(isset($tip_def)):?>

<?php // Botones ?>
<div class="row"><div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-transfer"></span>
      <span>Seleccionar Tipo de Tramite:</span>
      </strong>
    </div>
    <div class="panel-body">
      <?php if($tip_def === '6'): ?>
      <a href="32-add_data_def?tip=<?php echo $tip_def; ?>&pro=3" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Defuncion Proceso Normal</a>
      <?php else: ?>
      <a href="32-add_data_def?tip=<?php echo $tip_def; ?>&pro=1" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Defuncion Proceso Normal</a>
      <?php endif ?>

      <?php if($prueba = '0'):?>
        <a href="32-add_data_def?tip=<?php echo $tip_def; ?>&pro=2" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Traslado Nacional</a>
        <a href="32-add_data_def?tip=<?php echo $tip_def; ?>&pro=3" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Traslado Internacional</a>
        <a href="32-add_data_def?tip=<?php echo $tip_def; ?>&pro=4" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>CODES's</a>
        <?php endif; ?>
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </div>
  </div>
</div></div>
<?php endif; ?>



<?php include_once('layouts/footer.php'); ?>
