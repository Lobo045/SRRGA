<?php
require_once('includes/load.php');
$current_time = time(); 
$user = current_user();
$page_title = 'Reporte Equipos';
$results = '';
$usfix        = remove_junk(ucfirst($user['id']));
$uaenc        = remove_junk(ucfirst($user['user_enc']));
$urank        = remove_junk(ucfirst($user['user_level']));
$area         = remove_junk(ucfirst($user['user_dept']));
$results      = find_filter_b($_REQUEST['F1'],$_REQUEST['F2'],$_REQUEST['F3'],$_REQUEST['F4'],$_REQUEST['F5'],$_REQUEST['F6']);
$count_find   = count_find_filter_b($_REQUEST['F1'],$_REQUEST['F2'],$_REQUEST['F3'],$_REQUEST['F4'],$_REQUEST['F5'],$_REQUEST['F6']);
page_require_level(9);
?>


<!doctype html>
<html lang="en-US">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title><?php echo date("dmYgis");?></title>
<link rel="stylesheet" href="libs/css/reports.css"/>
   
<style>
  @media print 
  {
    html,body
    {font-size: 10pt;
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

    .form-control {
    display: block;
    width: auto;
    height: 34px;
    padding: 6px 12px;
    line-height: 1.42857143;
    color: #555;
    background-color: #fff;
    background-image: none;
    border: 1px solid #ccc;
    border-radius: 4px;
    -webkit-box-shadow: inset 0 1px 1px rgba(0,0,0,.075);
    box-shadow: inset 0 1px 1px rgba(0,0,0,.075);
    -webkit-transition: border-color ease-in-out .15s,-webkit-box-shadow ease-in-out .15s;
    -o-transition: border-color ease-in-out .15s,box-shadow ease-in-out .15s;
    transition: border-color ease-in-out .15s,box-shadow ease-in-out .15s;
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
  table.Info tr th,
  table.Info tr:first-child td{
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
    width:95%;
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
    /* Quitar Linea Superior de tabla
   .table>thead:first-child>tr:first-child>th{
   font-size: 10pt;
   border-top: 0px solid #000;}
   table thead tr th {
   text-align: center;
   border: 0px solid #ededed;}
   */
   table tbody tr td{
   vertical-align: middle;
   text-align: center;}
   .sale-head,table.table thead tr th,table tbody tr td,table tfoot tr td{
   font-size: 8pt;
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
    font-size: 15px;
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
<div class="sale-head pull-right">
<h1>Equipos por Filtro</h1>
<p>Fecha de Impresion:<?php echo date("d/m/Y  g:i a");?></p>
<p>Impreso por: <?php echo remove_junk(ucfirst($user['name'])); ?></p>
</div>

<div class="sale-head pull-left">
<h1>
<img src=".\libs\images\rep\rc-logo-rep-1.png" alt="RGA" height="140" width="270">
<img src=".\libs\images\rep\rc-logo-rep-2.png" alt="RGA" height="100" width="100">
</h1>
<strong>
  Inventario de equipos por filtro
</strong>
</div>

<div class="panel-body">
  <table class="table table-bordered table-striped">
  <?php foreach ($count_find as $count):?>
    <td class="text-center"><p class="form-view">Equipos encontrados: <?php echo remove_junk($count['COUNT(*)']);?></p></td>
  <?php endforeach; ?>
  </table>

  <table class="table table-border">
    <thead>
      <tr>
      <th class="text-center" style="width: 1%;">No.:</th>
      <th class="text-center" style="width: 5%;">Estado:</th>
      <th class="text-center" style="width: 7%;">C.I:</th>
      <th class="text-center" style="width: 7%;">Codigo:</th>
      <th class="text-center" style="width: 10%;">Categoria:</th>
      <th class="text-center" style="width: 30%;">Descripcion:</th>
      <th class="text-center" style="width: 5%;">Marca:</th>
      <th class="text-center" style="width: 10%;">Modelo:</th>
      <th class="text-center" style="width: 10%;">N/S:</th>
      <th class="text-center" style="width: 10%;">Ubicado:</th>
      <th class="text-center" style="width: 10%;">Asignado:</th>
      <th class="text-center" style="width: 10%;">Fecha:</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach($results as $result): ?>
      <tr>
      <td class="text-center"><?php echo count_id();?></td>
      <td class="text-center"> <?php echo remove_junk($result['name_sta']); ?></td>
      <td class="text-center"> <?php echo remove_junk($result['pro_code_int']); ?></td>
      <td class="text-center"> <?php echo remove_junk($result['pro_code']); ?></td>
      <td class="text-center"> <?php echo remove_junk($result['name_cat']); ?></td>
      <td class="text-center"> <?php echo remove_junk($result['pro_code']); ?></td>
      <td class="text-center"> <?php echo remove_junk($result['name_mark']); ?></td>
      <td class="text-center"> <?php echo remove_junk($result['name_mod']); ?></td>
      <td class="text-center"> <?php echo remove_junk($result['pro_ser']); ?></td>
      <td class="text-center"> <?php echo remove_junk($result['place']); ?></td>
      <td class="text-center"> <?php echo remove_junk($result['usname']); ?></td>
      <td class="text-center"> <?php echo read_dateofftime($result['date']); ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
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
