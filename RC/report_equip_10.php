<?php
require_once('includes/load.php');
$current_time = time(); 
$user = current_user();
$page_title = 'Reporte Equipos';
$results = '';
$see_names = find_name('2');
$usfix = remove_junk(ucfirst($user['id']));
$uaenc = remove_junk(ucfirst($user['user_enc']));
$urank = remove_junk(ucfirst($user['user_level']));
$area  = remove_junk(ucfirst($user['user_dept']));
$results = join_equipdown_10();
page_require_level(9);
?>


<!doctype html>
<html lang="en-US">
 <head>
   <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
   <title><?php echo date("dmYgis");?></title>
   <link rel="stylesheet" href="libs/css/report.css"/>
    <link rel="stylesheet" href="libs/css/bootstrap.min.css"/>
   
   <style>
   @media print {
     html,body{
        font-size: 9.5pt;
        margin: 0;
        padding: 0;
     }.page-break {
       /*page-break-before:always;*/
       width: auto;
       margin: auto;
      }
    }
    .page-break{
      width: 980px;
      margin: 0 auto;
    }
     .sale-head{
       margin: 40px 0;
       text-align: center;
     }.sale-head h1,.sale-head strong{
       padding: 10px 20px;
       display: block;
     }.sale-head h1{
       margin: 0;
       border-bottom: 1px solid #212121;
     }.table>thead:first-child>tr:first-child>th{
        font-size: 12pt;
       border-top: 1px solid #000;
      }
      table thead tr th {
       text-align: center;
       border: 1px solid #ededed;
     }table tbody tr td{
       vertical-align: middle;
       text-align: center;
     }.sale-head,table.table thead tr th,table tbody tr td,table tfoot tr td{
        font-size: 12pt;
        border: 1px solid #212121;
     }.sale-head h1,table thead tr th,table tfoot tr td{
       background-color: #f8f8f8;
     }tfoot{
       color:#000;
       text-transform: uppercase;
       font-weight: 500;
     }
   </style>
</head>
<body onload="setTimeout('window.close()',501), setTimeout('window.print()',500)">
  <?php if($results): ?>
    <div class="page-break col-md-12">

       <div class="sale-head pull-right">
       <h1>En Proceso de Baja</h1>
          <p>Fecha de Impresion:<?php echo date("d/m/Y  g:i a");?></p>
          <p>Impreso por: <?php echo remove_junk(ucfirst($user['name'])); ?></p>
       </div>

       <div class="sale-head pull-left">
      <h3>
        <img src=".\libs\images\rep\rc-logo-rep-1.png" alt="RGA" height="140" width="270">
        <img src=".\libs\images\rep\rc-logo-rep-2.png" alt="RGA" height="100" width="100">
      </h3>
      </div>

       <div class="panel-body">
       </div>

       <table class="table">
        <tr>
        <th class="text-center" style="width: 100%;"><h4>Registro de equipo en proceso de entrega para baja.</h4></th>
        </tr>
        </table>

      <table class="table table-border">
        <thead>
          <tr>
                <th class="text-center" style="width: 1%;">No.:</th>
                <th class="text-center" style="width: 7%;">C.B:</th>
                <th class="text-center" style="width: 7%;">C.I:</th>
                <th class="text-center" style="width: 10%;">Categoria:</th>
                <th class="text-center" style="width: 30%;">Descripcion:</th>
                <th class="text-center" style="width: 5%;">Marca:</th>
                <th class="text-center" style="width: 10%;">Modelo:</th>
                <th class="text-center" style="width: 10%;">N/S:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($results as $result): ?>
           <tr>
                <td class="text-center"><?php echo count_id();?></td>
                <td class="text-center"> <?php echo remove_junk($result['3357RGA']); ?></td>
                <td class="text-center"> <?php echo remove_junk($result['pro_code_int']); ?></td>
                <td class="text-center"> <?php echo remove_junk($result['4257RGA']); ?></td>
                <td class="text-center"> <?php echo remove_junk($result['11764RGA']); ?></td>
                <td class="text-center"> <?php echo remove_junk($result['5782RGA']); ?></td>
                <td class="text-center"> <?php echo remove_junk($result['6971RGA']); ?></td>
                <td class="text-center"> <?php echo remove_junk($result['7818RGA']); ?></td>

          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  <?php
    else:
        $session->msg("d", "No se encontraron Datos. ");
        redirect('product.php', false);
     endif;
  ?>
</body>
</html>
<?php if(isset($db)) { $db->db_disconnect(); } ?>
