<?php
  $page_title = 'Busqueda';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-6">
    <?php echo display_msg($msg); ?>
    <form method="post" action="search_equip_js.php" autocomplete="off" id="sug-form">
        <div class="form-group">
          <div class="input-group">
            <span class="input-group-btn">
              <button type="submit" class="btn btn-primary">Búsqueda por Serie</button>
            </span>
            <input type="text" id="sug_input2" class="form-control" name="title"  placeholder="Buscar Serie o Codigo">
         </div>
         <div id="result2" class="list-group"></div>
        </div>
    </form>
  </div>
</div>
<div class="row">

  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading clearfix">
        <strong>
          <img class="img-botton" src=".\libs\css\img\W\equip.png">
          <span>Busqueda de Equipos</span>
       </strong>

       <div class="pull-right">
       <a class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
      </div>
      </div>
      <div class="panel-body">
        <form method="post" action="search_equip.php">
         <table class="table table-bordered">
           <thead>
            <th class="text-center"> No.:</th>
            <th class="text-center"> Codigo:</th>
            <th class="text-center"> descripción:</th>
            <th class="text-center"> Serie:</th>
            <th class="text-center"> Ingreso:</th>
            <th class="text-center"> Ultima Mod:</th>
            <th class="text-center"> Acciones:</th>
           </thead>
             <tbody  id="pro_info2"> </tbody>
         </table>
       </form>
      </div>
    </div>
  </div>

</div>

<?php include_once('layouts/footer.php'); ?>
