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
  $data = $_GET['data'];

  if(isset($_SESSION["32_info"])){
    if($_SESSION["32_info"] === '1'){
        redirect('32-print_receipt?data='.$data, false);
    }elseif($_SESSION["32_info"] === '2'){
        redirect('32-print_receipt_new?data='.$data, false);
    }
  }  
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
      <span>Seleccionar Tipo de Formato:</span>
      </strong>
    </div>
    <div class="panel-body">
      <a href="32-print_receipt?data=<?php echo $data ?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span> Formato Original </a>
      <a href="32-print_receipt_new?data=<?php echo $data ?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span> Formato Nuevo </a>
    </div>
  </div>
</div></div>
<?php endif; ?>


<?php include_once('layouts/footer.php'); ?>
