<?php
  $page_title = 'Solicitudes';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
   $user = current_user();
   $area  = remove_junk(ucfirst($user['user_dept']));
?>


<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
<div class="row">
<div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div>
</div>
</div>




  <div class="row">
  <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>
          <span class="glyphicon-panel glyphicon-th-list"></span>
            <span>Estado</span>
         </strong>
</div>

<div>

<form class="clearfix" method="post">
<table class="table" style="width: 80%; display:block;">
<td>
    <a href=".\solicitud.php" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-hand-right"></span>Atender</a>
  </td>
  </table>
</form >

<?php if($area === '1'): //Mostrar si el Departamento Sistemas?>
<table class="table" style="width: 80%; display:block;">
<iframe src="../RC/stat.php" height="100%" width="100%" align="middle" style="border:none;"></iframe>
</td>
</table>
<?php endif;?>

<?php if($area === '20'): //Mostrar si el Departamento Captura?>
<table class="table" style="width: 80%; display:block;">
<iframe src="../RC/stat-2.php" height="25%" width="100%" align="middle" style="border:none;"></iframe>
</td>
</table>
<?php endif;?>

</div>
</div>
    </div>
  </div>
  </div>
  <?php include_once('layouts/footer.php'); ?>
