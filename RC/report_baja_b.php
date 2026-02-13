<?php
require_once('includes/load.php');
date_default_timezone_set('America/Monterrey');
$current_time = time(); 
$user = current_user();
$page_title = 'Solicitud';
$results = find_by_baja($_GET['fech']);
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
        font-size: 13pt;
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
       border-bottom: 1px solid #7a7a7a;
     }
     
    
     .table{
       border: 1px solid #7a7a7a;
      }

     .table>thead:first-child>tr:first-child>th{
        font-size: 12pt;
      }
      table thead tr th {
       text-align: center;
     }table tbody tr td{
       vertical-align: middle;
       text-align: center;
     }.sale-head,table.table thead tr th,table tbody tr td,table tfoot tr td{
        font-size: 10pt;
        border: 1px solid #7a7a7a;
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
  <?php //-----------if($results): ?>
    <div class="page-break col-md-12">


       <div class="sale-head pull-right">
       <h1>Dia de Baja: <?php echo $_GET['fech'];?></h1>
          <p>Fecha de Impresion:<?php echo date("d/m/Y  g:i a");?></p>
          <p>Impreso por: <?php echo remove_junk(ucfirst($user['name'])); ?> <?php echo remove_junk(ucfirst($user['ap_pat'])); ?></p>
       </div>


       
       <div class="sale-head pull-left">
            <h1>
            <img src=".\libs\images\rep\rc-logo-rep-1.png" alt="RGA" height="140" width="270">
            <img src=".\libs\images\rep\rc-logo-rep-2.png" alt="RGA" height="100" width="100">
            </h1>


       </div>
       <div class="panel-body">
       
       </div>
<table>
              <tr>
                <th class="text-center" style="width: 1%;">No.:</th>
                <th class="text-center" style="width: 1%;">Inventario:</th>
                <th class="text-center" style="width: 1%;">Codigo:</th>
                <th class="text-center" style="width: 5%;">Descripcion:</th>
                <th class="text-center" style="width: 1%;">Marca:</th>
                <th class="text-center" style="width: 5%;">Modelo:</th>
                <th class="text-center" style="width: 5%;">Serie:</th>
                <th class="text-center" style="width: 5%;">Fecha Agregado:</th>
              </tr>

                  <?php foreach ($results as $product):?>
                <tr>
                  <td class="text-center"><?php echo count_id();?></td>
                  <td class="text-center"></td>
                  <td class="text-center"> <?php echo remove_junk($product['pro_code']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['name_cat']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['name_mark']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['name_mod']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['pro_ser']); ?></td>
                  <td class="text-center"> <?php echo read_date($product['date']); ?></td>
                </tr>
              <?php endforeach; ?>
</table>

    </div>
  <?php
    //else:
      //  $session->msg("d", "No se encontraron Datos. ");
        //redirect('rev_solicitud.php', false);
     //endif;
  ?>
</body>
</html>
<?php //if(isset($db)) { $db->db_disconnect(); } ?>
