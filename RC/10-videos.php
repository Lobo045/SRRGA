<script language="JavaScript" type="text/javascript" src=".\libs\css\ajax.js"></script>
<script src="../RC/libs/js/chart.js"></script>
<?php
  $page_title = 'Control Formatos (Oficialia)';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
  $user = current_user();
  $place = remove_junk(ucfirst($user['pla_us']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $usfix = remove_junk(ucfirst($user['id']));
  $config = find_by_id('user_conf',$usfix);
  $month = Date('Y-m');
  $select_type      = (int)$_GET['select_type'];
  $videolist = ['','videos\1_IngresoDePrimerFolio.mp4', 'videos\2_IngresarPorRango.mp4', 'videos\3_AgregarRegistrosRecientes.mp4', 'videos\5_FormatoHomologado.mp4', 'videos\6_FromatoHomologado_Pt2.mp4'];
  $videolistname = ['','1. Ingreso De Primer Numero de Folio', '2 Ingresar Por Rango (formato unico)', '3. Agregar Registros Recientes', '5. Registro De Formato Homologado ', '6. Registro De romatoHomologado_Pt2'];


?>
<?php include_once('layouts/header.php'); ?>
  
<div class="row">
  <div>
  <?php echo display_msg($msg); ?>
  </div>
</div>

    <div class="panel-body">


<div class="row">
<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-facetime-video"></span>
      <span><?php echo $videolistname[$select_type] ?></span>
      </strong>
      <div class="pull-right">
        <?php if($select_type-1 != 0): ?>
        <a href="10-videos?select_type=<?php echo $select_type -1 ?>" class="btn btn-success"><span class='glyphicon glyphicon-menu-left'>  </span>  Video Pasado</a>
        <?php endif ?>


        <?php if($select_type+1 != 6): ?>
        <a href="10-videos?select_type=<?php echo $select_type +1 ?>" class="btn btn-success"><span class='glyphicon glyphicon-menu-right'>  </span> Siguiente Video</a>

        <?php endif ?>
      <a value="Reload Page" href='10-control_reception_neo?select_type=1' class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-home"></span>Regresar al Menú</a>
    </div>
    </div>
    <div class="panel-body">

    <video width="auto" height="auto" style="margin-left:5%" controls>
      <source src="<?php echo $videolist[$select_type] ?>" type="video/mp4">
    Your browser does not support the video tag.
    </video> 

    </div>
  </div>
</div>
</div>

    <?php // Entrega para Formatos en Abiertas Usuario ?>


  
<?php include_once('layouts/footer.php'); ?>
