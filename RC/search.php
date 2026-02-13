<?php
  $page_title = 'Busqueda';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
?>

<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-th"></span><span>Buscar Solicitud</span></strong>
  </div>
  <div class="panel-body">
  <form method="post" action="Ajax.php" autocomplete="off" id="sug-form">
        <div class="form-group">
          <div class="input-group">
            <span class="input-group-btn">
              <button id="search" type="submit" class="btn-search btn-primary"><span class="glyphicon-btn-s glyphicon-search"></span> Buscar</button>
            </span>
            <input type="text" id="sug_input" class="form-control" name="title"  placeholder="Buscar por el nombre o Apellidos del Registrado">
         </div>
         <button id="result" class="list-group"></button>
        </div>

        <form method="post" action="search.php">
         <table class="table table-bordered">
           <thead>
            <th class="text-center"> Solicitud No.:</th>
            <th class="text-center"> tipo de Acta:</th>
            <th class="text-center"> Nombre:</th>
            <th class="text-center"> Fecha Nacimiento:</th>
            <th class="text-center"> Cadena:</th>
            <th class="text-center"> Ingreso:</th>
            <th class="text-center"> Estado:</th>
            <th class="text-center"> Acciones:</th>
           </thead>
             <tbody  id="product_info"> </tbody>
         </table>
       
  </form>
  </div>

</div></div></div>

<?php include_once('layouts/footer.php'); ?>
