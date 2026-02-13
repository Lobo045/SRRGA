<?php //Arreglado el 19/04/2022 solo cuenta con arreglo para Captura
require_once('includes/load.php');
$current_time = time(); 
$user = current_user();
$page_title = 'Reporte';
$results = '';
$see_names = find_name('2');
$usfix = remove_junk(ucfirst($user['id']));
$urank = remove_junk(ucfirst($user['user_level']));
$dept = remove_junk(ucfirst($user['user_dept']));
  // Checkin What level user has permission to view this page
   page_require_level(9);
?>
<?php
  if(isset($_POST['submit'])){
    $req_dates = array('rep-fech-day');
    validate_fields($req_dates);

    if(empty($errors)):
      $date_day    = remove_junk($db->escape($_POST['rep-fech-day']));
      $date_day_2    = date($db->escape($_POST['rep-fech-day']));
      $fetch_year     = remove_junk($db->escape($_POST['fetch-year']));
      $date1          = $date_day_2 ." 00:00:00";
      $date2          = $date_day_2 ." 23:59:59";
      $c_actpronum    = count_by_procces_d_perday($date1,$date2,$usfix,'act_process');
      $c_actpronumd   = count_by_procces_perday($date1,$date2,$usfix,'act_process');
      $results        = find_act_ingres($urank,$usfix,$dept,$date1,$date2);
      $results_2      = find_ing_acts($urank,$usfix,$dept,$date1,$date2);
      $results_3      = find_ing_perday($urank,$usfix,$dept,$date1,$date2); // Cap
    else:
      $session->msg("d", $errors);
      redirect('report_global_user', false);
    endif;

  } else {
    $session->msg("d", "Se requiere especificar Fecha o fechas.");
    redirect('report_global_user', false);
  }
?>
<!doctype html>
<html lang="en-US">
 <head>
   <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
   <title><?php echo date("dmYgis");?></title>
   <link rel="stylesheet" href="libs/css/report.css"/>
    <link rel="stylesheet" href="libs/css/bootstrap.min.css"/>
   
<style>
@media print 
{
  html,body{
  font-size: 15pt;
  margin: 0;
  padding: 0;}
  .page-break {
  /*page-break-before:always;*/
  width: auto;
  margin: auto;}
  }
  .page-break{
  width: 980px;
  margin: 0 auto;
  }
  .sale-head{
  margin: 40px 0;
  text-align: center;}
  .sale-head h1,.sale-head strong{
  padding: 10px 20px;
  display: block;}
  .sale-head h1{
  margin: 0;
  border-bottom: 1px solid #212121;}
  .table{
   max-width:100%;
  border-spacing:0;
  border-collapse:collapse;}
  table tr th{
  background: rgb(117, 170, 177);
  }
  table.Info tr th,table.Info tr:first-child td{
  border-top: 0px solid #bbb;
  }
  /* top-left border-radius */
  table tr:first-child th:first-child,
  table.Info tr:first-child td:first-child {
  border-top-left-radius: 10px;
  }
  /* top-right border-radius */
  table tr:first-child th:last-child,
  table.Info tr:first-child td:last-child {
  border-top-right-radius: 10px;
  }

  /* bottom-left border-radius */
  .table tr:last-child td:first-child {
    border-bottom-left-radius: 10px;
  }
  /* bottom-right border-radius */
  table tr:last-child td:last-child {
  border-bottom-right-radius: 10px;
  }
  table{
    width:100%;
    border-spacing:0;
    border-collapse:collapse;
    margin-left: auto;
    margin-right: auto;
    margin-top: 20px;
  }
   .table .table{
        background-color:#fff
      }
   .table>tbody>tr>td,.table>tbody>tr>th,.table>tfoot>tr>td,.table>tfoot>tr>th,.table>thead>tr>td,.table>thead>tr>th
  { padding-left: 3px;
    padding-right: 3px;
    padding-top: 3px;
    padding-bottom: 3px;}
   .table>thead:first-child>tr:first-child>th{
   font-size: 10pt;
   /*border-top: 0px solid #000;*/
  }
   table thead tr th {
   text-align: center;
   border: 0px solid #ededed;}
   table tbody tr td{
   vertical-align: middle;
   text-align: center;}
   .sale-head,table.table thead tr th,table tbody tr td,table tfoot tr td{
   font-size: 12pt;
   border: 1px solid #212121;}
   .sale-head h1,table thead tr th,table tfoot tr td{
   background-color: #f8f8f8;}
   tfoot{
   color:#000;
   text-transform: uppercase;
   font-weight: 500;}
   .text-center
  {
    text-align:center;
    font-size: 13px;
    font-weight: 700;
  }

  .panel-body
  {
    padding:0px;
    display:inline-block;
    width: 100%;
    padding: 5px;
  }

  textarea{
  width:100%;
  direction:ltr ;
  display:block;
  max-width:100%;
  line-height:1.5;
  padding:15px 15px 30px;
  border-radius:8px;
  border:1px solid rgb(167, 167, 167);
  font:13px Tahoma, cursive;
  box-shadow:0 4px 6px rgba(0,0,0,0.1);
  resize: none;
  overflow:auto;
  outline: none
}
</style>

</head>
<body onload="setTimeout('window.close()',501), setTimeout('window.print()',500)">
  <?php if($results): ?>
    <div class="page-break col-md-12">

<?php if($dept === '1'): //Sistemas?>
  <div class="sale-head pull-right">
    <h1>Reporte Movimientos</h1>
    <p>Fecha de Impresion:<?php echo date("d/m/Y  g:i a");?></p>
    <p>Impreso por: <?php echo remove_junk(ucfirst($user['name'])); ?></p>
  </div>

  <div class="sale-head pull-left">
    <h1>
    <img src=".\libs\images\rep\rc-logo-rep-1.png" alt="RGA" height="140" width="270">
    <img src=".\libs\images\rep\rc-logo-rep-2.png" alt="RGA" height="100" width="100">
    </h1>
    </h1><strong>Reporte de <?php echo date_mouth($date_day);?> <?php echo read_dateyear($fetch_year);?></strong></h1>
  </div>

  <div class="panel-body">
  </div>

  <table class="table">
    <thead>
      <tr>
        <th class="text-center">Tipo:</th>
        <th class="text-center">Total:</th>
      </tr>
    </thead>
    <?php foreach ($c_actpronum as $c_act):?>
    <tbody>
      <tr>
        <td class="text-center"> 
          <?php 
          if (remove_junk($c_act['tip_det_act']) === '3')
          echo'<span>Corrección</span>';
          elseif (remove_junk($c_act['tip_det_act']) === '2')
          echo'<span>Captura</span>';
          elseif (remove_junk($c_act['tip_det_act']) === '1')
          echo'<span>General</span>';
          elseif (remove_junk($c_act['tip_det_act']) === '0')
          echo'<span>General</span>';
          ?>
        </td>
        <td class="text-center"> <?php echo remove_junk($c_act['COUNT(*)']); ?></td>
      </tr>
    </tbody>
    <?php endforeach; ?>
  </table>

  <table class="table">
    <thead>
      <tr>
        <th class="text-center" style="width: 1%;">#</th>
        <th class="text-center" style="width: 5%;">Tipo Tramite:</th>
        <th class="text-center" style="width: 5%;">Tipo de Acta:</th>
        <th class="text-center" style="width: 5%;">Nombre de Acta:</th>
        <th class="text-center" style="width: 5%;">Fecha de Nacimiento:</th>
        <th class="text-center" style="width: 5%;">Solicita:</th>
        <th class="text-center" style="width: 5%;">Ingreso:</th>
        <!--<th>Cantidad total</th>-->
        <!--<th>TOTAL</th>-->
      </tr>
    </thead>
    <tbody>
      <?php foreach($results as $result): ?>
      <tr>
        <td class="text-center"><?php echo count_id();?></td>
        <td class="text-center"> 
          <?php 
            if (remove_junk($result['tip_det_act']) === '3')
            echo'<span>Corrección</span>';
            elseif (remove_junk($result['tip_det_act']) === '2')
            echo'<span>Captura</span>';
            elseif (remove_junk($result['tip_det_act']) === '1')
            echo'<span>General</span>';
            elseif (remove_junk($result['tip_det_act']) === '0')
            echo'<span>General</span>';
          ?>
        </td>
        <td class="text-center"> <?php echo remove_junk($result['act_name']);?> </td>
        <td class="text-center"><?php echo remove_junk($result['nom_reg']);?> 
                                <?php echo remove_junk($result['apepat_reg']);?>
                                <?php echo remove_junk($result['apemat_reg']); ?></td>
        <td class="text-center"> <?php echo read_dateofftime($result['fechnac_reg']); ?></td>
        <td class="text-center"> <?php echo remove_junk($result['nameus']); ?></td>
        <td class="text-center"> <?php echo read_date($result['first_mov']); ?></td>
        <!--<td class="text-center"><X?php echo remove_junk($result['total_sales']);?></td>-->
        <!--<td class="text-center"><X?php echo remove_junk($result['total_saleing_price']);?></td>-->
      </tr>
      <?php endforeach; ?>
        </tbody>
        <!--<tfoot>
         <tr class="text-center">
           <td colspan="4"></td>
           <td colspan="1"> Total </td>
           <td> $
           <X?php echo number_format(@total_price($results)[0], 2);?>
          </td>
         </tr>
         <tr class="text-center">
           <td colspan="4"></td>
           <td colspan="1">Utilidad</td>
           <td> $<X?php echo number_format(@total_price($results)[1], 2);?></td>
         </tr>
        </tfoot> -->
        
  </table>
  </div>
<?php endif;?>


<?php if($dept === '4'): //Atencion al Usuario?>
  <div class="sale-head pull-right">
    <h1>Reporte Actas Ingresadas</h1>
    <p>Fecha de Impresion:<?php echo date("d/m/Y  g:i a");?></p>
    <p>Impreso por: <?php echo remove_junk(ucfirst($user['name'])); ?></p>
  </div>

  <div class="sale-head pull-left">
    <h1>
    <img src=".\libs\images\rep\rc-logo-rep-1.png" alt="RGA" height="140" width="270">
    <img src=".\libs\images\rep\rc-logo-rep-2.png" alt="RGA" height="100" width="100">
    </h1>
    </h1><strong>Reporte de <?php echo date_mouth($fetch_month);?> <?php echo read_dateyear($fetch_year);?></strong></h1>
  </div>

  <div class="panel-body">
  </div>

  <table class="table">
    <thead>
      <tr>
        <th class="text-center">Tipo:</th>
        <th class="text-center">Total:</th>
      </tr>
    </thead>
    <?php foreach ($c_actpronum as $c_act):?>
    <tbody>
      <tr>
        <td class="text-center"> 
          <?php 
          if (remove_junk($c_act['tip_det_act']) === '3')
          echo'<span>Corrección</span>';
          elseif (remove_junk($c_act['tip_det_act']) === '2')
          echo'<span>Captura</span>';
          elseif (remove_junk($c_act['tip_det_act']) === '1')
          echo'<span>General</span>';
          elseif (remove_junk($c_act['tip_det_act']) === '0')
          echo'<span>General</span>';
          ?>
        </td>
        <td class="text-center"> <?php echo remove_junk($c_act['COUNT(*)']); ?></td>
      </tr>
    </tbody>
    <?php endforeach; ?>
  </table>

  <table class="table">
    <thead>
      <tr>
        <th class="text-center" style="width: 1%;">#</th>
        <th class="text-center" style="width: 5%;">Tipo Tramite:</th>
        <th class="text-center" style="width: 5%;">Tipo de Acta:</th>
        <th class="text-center" style="width: 5%;">Nombre de Acta:</th>
        <th class="text-center" style="width: 5%;">Fecha de Nacimiento:</th>
        <th class="text-center" style="width: 5%;">Ingresa:</th>
        <th class="text-center" style="width: 5%;">Ingreso:</th>
        <!--<th>Cantidad total</th>-->
        <!--<th>TOTAL</th>-->
      </tr>
    </thead>
    <tbody>
      <?php foreach($results_2 as $result): ?>
      <tr>
        <td class="text-center"><?php echo count_id();?></td>
        <td class="text-center"> 
          <?php 
            if (remove_junk($result['tip_det_act']) === '3')
            echo'<span>Corrección</span>';
            elseif (remove_junk($result['tip_det_act']) === '2')
            echo'<span>Captura</span>';
            elseif (remove_junk($result['tip_det_act']) === '1')
            echo'<span>General</span>';
            elseif (remove_junk($result['tip_det_act']) === '0')
            echo'<span>General</span>';
          ?>
        </td>
        <td class="text-center"> <?php echo remove_junk($result['act_name']);?> </td>
        <td class="text-center"><?php echo remove_junk($result['nom_reg']);?> 
                                <?php echo remove_junk($result['apepat_reg']);?>
                                <?php echo remove_junk($result['apemat_reg']); ?></td>
        <td class="text-center"> <?php echo read_dateofftime($result['fechnac_reg']); ?></td>
        <td class="text-center"> <?php echo remove_junk($result['nameus']); ?></td>
        <td class="text-center"> <?php echo read_date($result['first_mov']); ?></td>
        <!--<td class="text-center"><X?php echo remove_junk($result['total_sales']);?></td>-->
        <!--<td class="text-center"><X?php echo remove_junk($result['total_saleing_price']);?></td>-->
      </tr>
      <?php endforeach; ?>
        </tbody>
        <!--<tfoot>
         <tr class="text-center">
           <td colspan="4"></td>
           <td colspan="1"> Total </td>
           <td> $
           <X?php echo number_format(@total_price($results)[0], 2);?>
          </td>
         </tr>
         <tr class="text-center">
           <td colspan="4"></td>
           <td colspan="1">Utilidad</td>
           <td> $<X?php echo number_format(@total_price($results)[1], 2);?></td>
         </tr>
        </tfoot> -->
        
  </table>
  </div>
<?php endif;?>

<?php if($dept === '20'): //Sistemas?>
  <div class="sale-head pull-right">
    <h1>Reporte por Dia</h1>
    <p>Fecha de Impresion:<?php echo date("d/m/Y  g:i a");?></p>
    <p>Impreso por: <?php echo remove_junk(ucfirst($user['name'])); ?></p>
  </div>

  <div class="sale-head pull-left">
    <h1>
    <img src=".\libs\images\rep\rc-logo-rep-1.png" alt="RGA" height="140" width="270">
    <img src=".\libs\images\rep\rc-logo-rep-2.png" alt="RGA" height="100" width="100">
    </h1>
    </h1><strong>Reporte de <?php echo read_dateofftime($date_day);?></strong></h1>
  </div>

  <div class="panel-body">
  </div>

  <table class="table">
    <thead>
      <tr>
        <th class="text-center">Total de solicitudes solucionadas:</th>
      </tr>
    </thead>
    <?php foreach ($c_actpronumd as $c_act):?>
    <tbody>
      <tr>
        <td class="text-center"> <?php echo remove_junk($c_act['COUNT(*)']); ?></td>
      </tr>
    </tbody>
    <?php endforeach; ?>
  </table>

  <table class="table">
    <thead>
      <tr>
        <th class="text-center">Tipo:</th>
        <th class="text-center">Total:</th>
      </tr>
    </thead>
    <?php foreach ($c_actpronum as $c_act):?>
    <tbody>
      <tr>
        <td class="text-center"> 
          <?php 
          if (remove_junk($c_act['tip_det_act']) === '3')
          echo'<span>Corrección</span>';
          elseif (remove_junk($c_act['tip_det_act']) === '2')
          echo'<span>Captura</span>';
          elseif (remove_junk($c_act['tip_det_act']) === '1')
          echo'<span>General</span>';
          elseif (remove_junk($c_act['tip_det_act']) === '0')
          echo'<span>General</span>';
          ?>
        </td>
        <td class="text-center"> <?php echo remove_junk($c_act['COUNT(*)']); ?></td>
      </tr>
    </tbody>
    <?php endforeach; ?>
  </table>

  <table class="table">
    <thead>
      <tr>
        <th class="text-center" style="width: 1%;">#</th>
        <th class="text-center" style="width: 5%;">Tipo Tramite:</th>
        <th class="text-center" style="width: 5%;">Tipo de Acta:</th>
        <th class="text-center" style="width: 5%;">Nombre de Acta:</th>
        <th class="text-center" style="width: 5%;">Fecha de Nacimiento:</th>
        <th class="text-center" style="width: 5%;">Solicita:</th>
        <th class="text-center" style="width: 5%;">Ingreso:</th>
        <!--<th>Cantidad total</th>-->
        <!--<th>TOTAL</th>-->
      </tr>
    </thead>
    <tbody>
      <?php foreach($results_3 as $result): ?>
      <tr>
        <td class="text-center"><?php echo count_id();?></td>
        <td class="text-center"> 
          <?php 
            if (remove_junk($result['tip_det_act']) === '3')
            echo'<span>Corrección</span>';
            elseif (remove_junk($result['tip_det_act']) === '2')
            echo'<span>Captura</span>';
            elseif (remove_junk($result['tip_det_act']) === '1')
            echo'<span>General</span>';
            elseif (remove_junk($result['tip_det_act']) === '0')
            echo'<span>General</span>';
          ?>
        </td>
        <td class="text-center"> <?php echo remove_junk($result['act_name']);?> </td>
        <td class="text-center"><?php echo remove_junk($result['nom_reg']);?> 
                                <?php echo remove_junk($result['apepat_reg']);?>
                                <?php echo remove_junk($result['apemat_reg']); ?></td>
        <td class="text-center"> <?php echo read_dateofftime($result['fechnac_reg']); ?></td>
        <td class="text-center"> <?php echo remove_junk($result['nameus']); ?></td>
        <td class="text-center"> <?php echo read_date($result['first_mov']); ?></td>
        <!--<td class="text-center"><X?php echo remove_junk($result['total_sales']);?></td>-->
        <!--<td class="text-center"><X?php echo remove_junk($result['total_saleing_price']);?></td>-->
      </tr>
      <?php endforeach; ?>
        </tbody>
        <!--<tfoot>
         <tr class="text-center">
           <td colspan="4"></td>
           <td colspan="1"> Total </td>
           <td> $
           <X?php echo number_format(@total_price($results)[0], 2);?>
          </td>
         </tr>
         <tr class="text-center">
           <td colspan="4"></td>
           <td colspan="1">Utilidad</td>
           <td> $<X?php echo number_format(@total_price($results)[1], 2);?></td>
         </tr>
        </tfoot> -->
        
  </table>
  </div>
<?php endif;?>

  <?php
    else:
        $session->msg("d", "No se encontraron Datos. ");
        redirect('report_log.php', false);
     endif;
  ?>
</body>
</html>
<?php if(isset($db)) { $db->db_disconnect(); } ?>
