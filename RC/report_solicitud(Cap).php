<?php
$page_title = 'Reporte de Capturas';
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
  <div class="col-md-6">
    <div class="panel">
      <div class="panel-heading">
      </div>
      <div class="panel-body" style="padding:5%;">
          <form class="clearfix" method="post" action="report_solicitudfech(Cap).php" target="_blank">
            <div class="form-group">
            <table class="table">
            <td><h1>Reporte de Capturas Solucionadas o Cerradas</h1></td>
            </table>
            <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
            <td><label class="form-label">Rango de fechas</label></td>
            </table>
                <div class="input-group">
                <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
                <td class="text-center" style="width: 30%;">
                  <input type="date" class="form-control" name="start-date" placeholder="From" min="1800-01-01" max="2050-01-01" autocomplete="off" require>
                  </td>
                <td class="text-center" style="width: 5%;">
                  <span class="input-group-addon">></span>
                </td>
                  <td class="text-center" style="width: 30%;">
                  <input type="date" class="form-control" name="end-date" placeholder="To" min="1800-01-01" max="2050-01-01" autocomplete="off" require>
                  </td>
                </table>
                </div>
            </div>
            <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
            <div class="form-group">
            <td class="text-center" style="width: 20%;">
                 <button type="submit" name="submit" class="btn btn-primary" target="_blank">Reporte</button>
            </td>
            </div>
            </table >
          </form>
      </div>

    </div>
  </div>

</div>
<?php include_once('layouts/footer.php'); ?>
