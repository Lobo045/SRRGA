<?php //Arreglado el 26/04/2022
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
    $req_dates = array('fetch-month','fetch-year');
    validate_fields($req_dates);

    if(empty($errors)):
      $fetch_month    = remove_junk($db->escape($_POST['fetch-month']));
      $fetch_year     = remove_junk($db->escape($_POST['fetch-year']));
      $date1          = $fetch_year."-".$fetch_month."-01 00:00:00";
      $date2          = $fetch_year."-".$fetch_month."-31 00:00:00";
      $start_date     = remove_junk($db->escape($_POST['start-date']));
      $end_date       = remove_junk($db->escape($_POST['end-date']));
      $c_actpronum    = count_by_procces_add($date1,$date2,$usfix,'act_process');
      $c_actpronumt   = count_by_procces_total($date1,$date2,$usfix,'act_process');
      $results        = find_act_ingres($urank,$usfix,$dept,$date1,$date2);
      $results_2      = find_ing_acts($urank,$usfix,$dept,$date1,$date2);
      $results_3      = find_ing_cap($urank,$usfix,$dept,$date1,$date2); // Cap
    else:
      $session->msg("d", $errors);
      redirect('report_solicitudes.php', false);
    endif;

  } else {
    $session->msg("d", "Select dates");
    redirect('report_solicitudes.php', false);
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

      @page :footer {
        display: none
      }
 
      @page :header {
        display: none
      }

      /* No Imprimir Encabezados o pie de Páginas */
      @page { 
        margin-top: 70px ;
        margin-bottom: 70px;
      }

      html,body{
      font-size: 12pt;
      font-family: "Branding SF Medium";
      -webkit-print-color-adjust: exact;
      width: 980px;
      }
      
      .page-break 
      {
        page-break-inside:avoid;
      }
      .page-break-2
      {
        page-break-after:always;
      }
    }

      .body-head{
      margin: 40px 0;
      text-align: center;
      padding-left: 10px;
      padding-right: 10px;
      }

      .body-head h1,.body-head strong{
      padding: 10px 20px;
      display: block;}
      .body-head h1{
      margin: 0;
      border-bottom: 1px solid #212121;}

      .body-head-2{
      margin: 40px 0;
      text-align: center;
      border-bottom: 0px solid #212121;}
      

    div {
      border-radius: 5px;
    }

    img {
      vertical-align: middle;
      border: 0;
      height: 140px;
      width: 290px;
      float: left !important;
    }

    .h4, .h5, .h6, h4, h5, h6 {
    margin-top: 10px;
    margin-bottom: 10px;
    }

    .col-md-1, .col-md-10, .col-md-11, .col-md-12, .col-md-2, .col-md-3, .col-md-4, .col-md-5, .col-md-6, .col-md-7, .col-md-8, .col-md-9 {
    float: left;
    }

    .col-lg-1, .col-lg-10, .col-lg-11, .col-lg-12, .col-lg-2, .col-lg-3, .col-lg-4, .col-lg-5, .col-lg-6, .col-lg-7, .col-lg-8, .col-lg-9, .col-md-1, .col-md-10, .col-md-11, .col-md-12, .col-md-2, .col-md-3, .col-md-4, .col-md-5, .col-md-6, .col-md-7, .col-md-8, .col-md-9, .col-sm-1, .col-sm-10, .col-sm-11, .col-sm-12, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-xs-1, .col-xs-10, .col-xs-11, .col-xs-12, .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-7, .col-xs-8, .col-xs-9 {
    position: relative;
    min-height: 1px;
    padding-right: 15px;
    padding-left: 15px;
    }


    .body-head,table.table thead tr th,table tbody tr td,table tfoot tr td{
    border: 1px solid #212121;}
    
    
    .body-head h1,table thead tr th,table tfoot tr td{
    background-color: #d9d8d8 !important;
    print-color-adjust: exact; 
    }
    /* Titulos en Body */
    
    .pull-right {
    float: right !important;
    }
    
    tfoot{
    color:#000;
    text-transform: uppercase;
    font-weight: 500;}
    .text-center
    {
      text-align:center;
      font-weight: 700;
    }

    .panel-body
    {
      padding:0px;
      /* display:inline-block; */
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
    /*------Table------*/
      table{
        max-width:100%;
        width:100%;
        margin-left: auto;
        margin-right: auto;
        border: 1px solid #848383;
        margin-top: 200.;
      }
      /* Titulos en Body */
      table tr th{
        background: #e3e3e3 !important;
        print-color-adjust: exact;
      }
      table thead tr th{
      text-align: center;
      border: 0px solid #ededed;
      margin-top: 20mm;
      }
      table tbody tr td{
      vertical-align: middle;
      text-align: center;
      }
      .table-striped {
        border-radius: 10px 10px 0px 0px;
      }
      table.Info tr th,table.Info tr:first-child td{
        border-top: 0px solid #bbb;
      }
      /* top-left border-radius */
      table tr:first-child th:first-child,table.Info tr:first-child td:first-child{
        border-top-left-radius: 10px;
      }
      /* top-right border-radius */
      table tr:first-child th:last-child,table.Info tr:first-child td:last-child{
        border-top-right-radius: 10px;
      }
      .table .table{
        background-color:#fff
      }
      .table>tbody>tr>td,.table>tbody>tr>th,.table>tfoot>tr>td,.table>tfoot>tr>th,.table>thead>tr>td,.table>thead>tr>th{ 
        padding-left: 3px;
        padding-right: 3px;
        padding-top: 3px;
        padding-bottom: 3px;
        margin-bottom: 20mm;
      }
      .table-bordered > tbody > tr > td, .table-bordered > tbody > tr > th, .table-bordered > tfoot > tr > td, .table-bordered > tfoot > tr > th {
        border: 1px solid #8a8a8a;
      }
    /*------Table------*/
  </style>

</head>
<body onload="setTimeout('window.close()',501), setTimeout('window.print()',500)">
  <?php if($results): ?>
    <div class="page-break col-md-12">

<?php if($dept === '1'): //Sistemas?>
  <div class="body-head pull-right">
    <h1>Reporte Movimientos</h1>
    <p>Fecha de Impresion:<?php echo date("d/m/Y  g:i a");?></p>
    <p>Impreso por: <?php echo remove_junk(ucfirst($user['name'])); ?></p>
  </div>

  <div class="body-head pull-left">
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
            if (remove_junk($c_act['tip_det_act']) === '3') echo'<span>Corrección</span>';
            elseif (remove_junk($c_act['tip_det_act']) === '2') echo'<span>Captura</span>';
            elseif (remove_junk($c_act['tip_det_act']) === '1') echo'<span>General</span>';
            elseif (remove_junk($c_act['tip_det_act']) === '0') echo'<span>General</span>';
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
            if (remove_junk($result['tip_det_act']) === '3') echo'<span>Corrección</span>';
            elseif (remove_junk($result['tip_det_act']) === '2') echo'<span>Captura</span>';
            elseif (remove_junk($result['tip_det_act']) === '1') echo'<span>General</span>';
            elseif (remove_junk($result['tip_det_act']) === '0') echo'<span>General</span>';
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
  <div class="body-head pull-right">
    <h3>Reporte Actas Ingresadas</h3>
    <p>Fecha de Impresion:<?php echo date("d/m/Y  g:i a");?></p>
    <p>Impreso por: <?php echo remove_junk(ucfirst($user['name'])); ?></p>
  </div>

  <div class="body-head pull-left" class="page-break">
    <h3><img src=".\libs\images\rep\rc-logo-rep-3.png" alt="RGA" height="140" width="270"></h3>
    </h1><strong>Reporte de <?php echo date_mouth($fetch_month);?> <?php echo read_dateyear($fetch_year);?></strong></h1>
  </div>

  <div class="panel-body">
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
          <td class="text-center"><?php echo remove_junk($result['nom_reg']);?> <?php echo remove_junk($result['apepat_reg']);?><?php echo remove_junk($result['apemat_reg']); ?></td>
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
  <div class="body-head pull-right">
    <h1>Reporte Movimientos</h1>
    <p>Fecha de Impresion:<?php echo date("d/m/Y  g:i a");?></p>
    <p>Impreso por: <?php echo remove_junk(ucfirst($user['name'])); ?></p>
  </div>

  <div class="body-head pull-left">
    <h1>
    <h3><img src=".\libs\images\rep\rc-logo-rep-3.png" alt="RGA" height="140" width="270"></h3>
    </h1>
    </h1><strong>Reporte de <?php echo date_mouth($fetch_month);?> <?php echo read_dateyear($fetch_year);?></strong></h1>
  </div>

  <div class="panel-body">
  </div>

  <table class="table">
    <thead>
      <tr>
        <th class="text-center">Total:</th>
      </tr>
    </thead>
    <?php foreach ($c_actpronumt as $c_act):?>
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
