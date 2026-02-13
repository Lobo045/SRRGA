
<?php
  $page_title = 'Lista de Estados';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  $all_state = find_allactive('state');
   page_require_level(2);

?>
<?php include_once('layouts/header.php'); ?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Listado de estados de la República Mexicana</span></strong>
  </div>
  <div class="panel-body">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th class="text-center" style="width: 1px;">No.</th>
          <th class="text-center" style="width: 40%;">Estados</th>
          <th class="text-center" style="width: 30%;"> Fecha Captura </th>
          <th class="text-center" style="width: 30%;"> Ultimo Movimiento </th>
        </tr>
      </thead>
      <tbody>
        <?php?>
        <?php  foreach ($all_state as $state): ?>
          <tr>
            <td class="text-center"><?php echo count_id();?></td>
            <td class="text-center"> <?php echo remove_junk($state['state_name']); ?></td>
            <td class="text-center"> <?php echo read_date($state['first_mov']); ?></td>
            <td class="text-center"> <?php echo read_date($state['last_mov']); ?></td>
        <?php endforeach; ?>
        </tr>
      </tbody>
    </table>
  </div>
</div></div></div>
<?php include_once('layouts/footer.php'); ?>
