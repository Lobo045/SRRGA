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
  </div>
</div>
<div class="row">

  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading clearfix">
        <strong>
          <span class="glyphicon-panel glyphicon-search"></span>
          <span>Buscar Documento</span>
       </strong>

       <div class="pull-right">
       <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
      </div>
      <div class="panel-body">

    <form method="post" action="Δ-search_sub_doc_js.php" autocomplete="off" id="sug-form-sub-doc">
        <div class="form-group">
          <div class="input-group">
            <span class="input-group-btn">
            
            <button type="submit" class="btn-search btn-primary"><span class="glyphicon-btn-s glyphicon-search"></span> Buscar</button>
          
          </span>
            <input style="width: 20%"; type="text" id="sug_input_sub_doc" class="form-control" name="title"  placeholder="Ingresar Control Interno">
         </div>
         <button id="result-sub-doc" class="list-group"></button>
        </div>
    </form>

        <form method="post" action="Δ-search_sub_doc">
         <table class="table table-bordered table-striped">
           <thead>
            <th class="text-center" style="width: 1%;">#</th>
            <th class="text-center" style="width: 10%;">No Interno:</th>
            <th class="text-center" style="width: 1%;">Tipo:</th>
            <th class="text-center" style="width: 20%;">Concepto:</th>
            <th class="text-center" style="width: 20%;">Nombre de Asunto:</th>
            <th class="text-center" style="width: 10%;">Ingresa:</th>
          <?php if($vista === 'Si'):?>
            <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
            <th class="text-center" style="width: 10%;">Fecha de Ultimo Mov:</th>
          <?php endif;?>
            <th class="text-center" style="width: 1%;">Estatus:</th>
            <th class="text-center" style="width: 20%;">Acciones:</th>
           </thead>
             <tbody  id="pro_info_doc"> </tbody>
         </table>
       </form>
      </div>
    </div>
  </div>

</div>

<?php include_once('layouts/footer.php'); ?>
