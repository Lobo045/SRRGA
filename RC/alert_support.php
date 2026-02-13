<?php
  $page_title = 'Solicitudes';
  require_once('includes/load.php');
   page_require_level(9);
?>


<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>
  <div class="row">
  <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>
          <img class="img-tittle" src=".\libs\css\img\B\note.png">
            <span>Estado</span>
         </strong>
</div>

<div>

<form class="clearfix" method="post">
<table class="table" style="width: 80%; display:block;">
<td>
    <div class="panel-body">
    <div class="col-md-5">
    <div class="input-group">
    <a href=".\support.php" class="btn btn-info"><img class="img-botton" src=".\libs\css\img\W\note.png">Atender Soporte</a>
    </div>
    </div>
    </div>
  </td>
  </table>
</form >

<table class="table" style="width: 80%; display:block;">
<iframe src="stat_support" height="100%" width="100%" align="middle" style="border:none;"></iframe>
</td>

</table>
</div>
</div>
    </div>
  </div>
  </div>
  <?php include_once('layouts/footer.php'); ?>
