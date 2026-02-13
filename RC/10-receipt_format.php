<?php
require_once('includes/load.php');
date_default_timezone_set('America/Monterrey');
$current_time = time(); 
$user = current_user();
$page_title = 'Recibo de Formatos';
$results = assign_form_view('rc_format_process',(int)$_GET['id']);

page_require_level(9);
?>


<!doctype html>
<html lang="en-US">
 <head>
   <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
   <title><?php echo date("dmYgis");?></title>

   
<style>
  @media print 
  {
    html {
      font-family: sans-serif;
    }
    html,body{
      font-size: 10pt;
      margin: 0;
      padding: 0;
      font-family: sans-serif;
      -webkit-text-size-adjust: 100%;
      -ms-text-size-adjust: 100%;
    }
    .page-break{
      /*page-break-before:always;*/
      width: auto;
      margin: auto;
    }
    }

    .h1, h1 {
      font-size: 36px;
    }
    .h1, .h2, .h3, .h4, .h5, .h6, h1, h2, h3, h4, h5, h6{
      font-family: inherit;
      font-weight: 500;
      line-height: 1.1;
      color: inherit;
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
    .page-break{
      width: 980px;
      margin: 0 auto;
    }
    .pull-right {
      float: right !important;
    }
    .pull-left {
      float: left !important;
    }

    .form-control {
      display: block;
      height: 34px;
      padding: 6px 12px;
      line-height: 1.42857143;
      color: #555;
      background-image: none;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-shadow: inset 0 1px 1px rgba(0,0,0,.075);
      transition: border-color ease-in-out .15s,box-shadow ease-in-out .15s;
    }

    .form-control::placeholder {
      color: #999;
      opacity: 1;
    }
    .form-control[disabled], .form-control[readonly], fieldset[disabled] .form-control {
      background-color: #eee;
      opacity: 1;
    }

    .sale-head{
      margin: 40px 0;
      text-align: center;
    }
    .sale-head h1,.sale-head strong{
      padding: 10px 20px;
      display: block;
    }
    .sale-head h1{
      margin: 0;
      border-bottom: 1px solid #212121;
    }
  
    table tr th{
      border-top: 1px solid #212121;
      border-left: 1px solid #212121;
      border-right: 1px solid #212121;
      background: rgb(162, 162, 162);
    }
    table.Info tr th,table.Info tr:first-child td{
      border-top: 1px solid #bbb;
    }
    /* top-left border-radius */
    table tr:first-child th:first-child,
    table.Info tr:first-child td:first-child{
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
    background-color: transparent;
  }
   .table .table{
        background-color:#fff
      }
   .table>tbody>tr>td,.table>tbody>tr>th,.table>tfoot>tr>td,.table>tfoot>tr>th,.table>thead>tr>td,.table>thead>tr>th{
    padding-left: 3px;
    padding-right: 3px;
    padding-top: 3px;
    padding-bottom: 3px;}
    
   .table>thead:first-child>tr:first-child>th{
   font-size: 13pt;
   border-top: 1px solid #000;}
   table thead tr th {
   text-align: center;
   border: 0px solid #ededed;}
   table tbody tr td{
   vertical-align: middle;
   text-align: center;}
   .sale-head,table.table thead tr th,table tbody tr td,table tfoot tr td{
   font-size: 11pt;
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
    font-size: 17px;
    font-weight: 700;
  }

  label {
    display: inline-block;
    max-width: 100%;
    margin-bottom: 5px;
    font-weight: 700;
  }

  .panel-body
  {
    padding:0px;
    display:inline-block;
    width: 100%;
    padding: 5px;
  }

  input{
    width: 80%;
    display: block;
    margin:auto;
    direction:ltr ;
    display:block;
    max-width:100%;
    line-height:1.5;
    padding:15px 15px 30px;
    border-radius:8px;
    border:1px solid rgb(167, 167, 167);
    font:13px Tahoma, cursive;
    box-shadow:0 4px 6px rgba(0,0,0,0.1);
    overflow:auto;
    outline: none
  }

  textarea{
  width: 96.5%;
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

  .div-contents{
    margin-top: 20px;
    margin-bottom: 20px;
  }
  .label-table{
    font-size: 15pt !important;
  }
</style>

</head>
<body onload="setTimeout('window.close()',501), setTimeout('window.print()',500)">

  <?php if($results): ?>
    <div class="page-break col-md-12">
       <div class="sale-head pull-right">
       <h1>Recibo de Formas Oficiales</h1>
          <p>Fecha de Impresion:<?php echo date("d/m/Y  g:i a");?></p>
          <p>Entrega: <?php echo remove_junk(ucfirst($user['name'])); ?> <?php echo remove_junk(ucfirst($user['ap_pat'])); ?> <?php echo remove_junk(ucfirst($user['ap_mat'])); ?></p>
          <p>Code:<?php echo date("dmYgis");?></p>
       </div>
       <div class="sale-head pull-left">
            <h1>
              <img src=".\libs\images\rep\rc-logo-rep-1.png" alt="RGA" height="140" width="270">
              <img src=".\libs\images\rep\rc-logo-rep-2.png" alt="RGA" height="100" width="100">
            </h1>
       </div>
       <div class="panel-body">
       </div>

<div class="div-contents">
<table class="table ">
<tr>
  <td class="text-center" style="width: 10%;">
    <p>Recibi del almacen de la Dirección general del Registro Civil y para uso propio de la ubicacion <?php echo remove_junk($results['place']);?> para uso propio a mi cargo a nombre de <?php echo remove_junk($results['usenc']);?>, lo siguiente:</p> 
  </td>
</tr>
</table>
</div > <!-- div-contents -->


<?php //Definicion de Actas Entrega y Excluidas
  $condition      =  $_GET['id']; 
  $cont_form_1    =  count_forms_norm($condition);
  $cont_form_exc  =  count_forms_exc($condition);

  $cont_form_2  =  count_forms_other($condition);
  $result_1	    =  view_format_norm($condition);
  
  $result_exc	  =  view_format_exc($condition);
  $result_2	    =  view_format_other($condition);
  $result_3	    =  view_format_final($condition);
  $result_4	    =  sum_format_final($condition);
  $result_4_exc	    =  sum_format_final_exc($condition);
?>

<div class="div-contents"> 
  <table class="table">
  <tr><th class="text-center"><h3>Folios Asignados:</h3></th></tr>
  </table>
  </tr>
  </table>

  <table class="table table-bordered table-striped">
    <thead>
    <tr>
    <th class="text-center label-table" style="width: 1%;">#</th>
    <th class="text-center label-table" style="width: 10%;">T. Formato:</th>
    <th class="text-center label-table" style="width: 10%;">Rango de Folios:</th>
    <th class="text-center label-table" style="width: 1%;">Total:</th>
    </tr>
    </thead>
    <tbody>
    <?php 
    foreach ($cont_form_1 as $cont):
    $cont_data = remove_junk($cont['COUNT(*)']);
    endforeach;
    if($cont_data > 0){
    $n =  1;
    foreach ($result_1 as $val):
    ?>
    <?php 
    $format     = remove_junk($val['format_entr']);
    $blbuc      = block_button_cancel($condition,$format); 
    ?>

    <tr>
    <td class="text-center"><?php echo $n++; ?></td>
    <td class="text-center">
      <span class="label"><?php echo remove_junk($val['format_name'])?></span>
    </td>
    <td class="text-center"> <?php echo remove_junk($val['ra1_entr']); ?> a <?php echo remove_junk($val['ra2_entr']); ?></td>
    <td class="text-center"> <?php echo remove_junk($val['format_delive']); ?></td>
    </td>
    </tr>

    </tr>
    <?php endforeach;?>		

    <?php 
    }else{?>

    <tr>
    <td colspan="13" align="center"><strong>No se han asignado folios</strong></td>
    </tr>
    <?php } ?>
    </tbody>
    </table> 
</div > <!-- div-contents -->

<div class="div-contents">
  <table class="table table-bordered table-striped">
  <thead>
  <tr>
  <th class="text-center" style="width: 5%;">Total de folios asignados:</th>
  </tr>
  </thead>
  <tbody>
  <?php 
  foreach ($cont_form_1 as $cont):
  $cont_data = remove_junk($cont['COUNT(*)']);
  endforeach;
  if($cont_data > 0){
  $n =  1;
  foreach ($result_4 as $val):
  ?>
  <tr>
  <td class="text-center"> <?php echo remove_junk($val['Total']); ?></td>
  </td>
  </tr>
  </tr>
  <?php endforeach;?>	
  <?php 
  }else{?>
  <tr>
  <td colspan="13" align="center"><strong>No se han Asignado Formatos</strong></td>
  </tr>
  <?php } ?>
  </tbody>
  </table> 
</div > <!-- div-contents -->

<div class="div-contents"> 
  <table class="table">
  <tr><th class="text-center"><h3>Folios Excluidas:</h3></th></tr>
  </table>
  </tr>
  </table>

  <table class="table table-bordered table-striped">
    <thead>
    <tr>
    <th class="text-center label-table" style="width: 1%;">#</th>
    <th class="text-center label-table" style="width: 10%;">T. Formato:</th>
    <th class="text-center label-table" style="width: 10%;">Estado:</th>
    <th class="text-center label-table" style="width: 5%;">Folio:</th>
    <th class="text-center label-table" style="width: 1%;">Total:</th>
    </tr>
    </thead>
    <tbody>
    <?php 
    foreach ($cont_form_exc as $cont):
    $cont_data = remove_junk($cont['COUNT(*)']);
    endforeach;
    if($cont_data > 0){
    $n =  1;
    foreach ($result_exc as $val):
    ?>
    <?php 
    $format     = remove_junk($val['format_entr']);
    $blbuc      = block_button_cancel($condition,$format); 
    ?>

    <tr>
    <td class="text-center"><?php echo $n++; ?></td>
    <td class="text-center"><?php echo remove_junk($val['format_name'])?></span></td>
    <td class="text-center"> <?php echo remove_junk($val['name_tipo']); ?></td>
    <td class="text-center"> <?php echo remove_junk($val['ra1_entr']); ?></td>
    <td class="text-center"> <?php echo remove_junk($val['format_delive']); ?></td>
    </td>
    </tr>

    </tr>
    <?php endforeach;?>		

    <?php 
    }else{?>

    <tr>
    <td colspan="13" align="center"><strong>No se han asignado formatos</strong></td>
    </tr>
    <?php } ?>
    </tbody>
    </table> 
</div > <!-- div-contents -->

<div class="div-contents">
  <table class="table table-bordered table-striped">
  <thead>
  <tr>
  <th class="text-center" style="width: 5%;">Total de folios excluidos:</th>
  </tr>
  </thead>
  <tbody>
  <?php 
  foreach ($cont_form_1 as $cont):
  $cont_data = remove_junk($cont['COUNT(*)']);
  endforeach;
  if($cont_data > 0){
  $n =  1;
    foreach ($result_4_exc as $val_2):
  ?>
  <tr>
  <td class="text-center"> <?php echo remove_junk($val_2['Total']); ?></td>
  </td>
  </tr>
  </tr>
  <?php endforeach;?>		
  <?php 
  }else{?>
  <tr>
  <td colspan="13" align="center"><strong>No se han Asignado folios</strong></td>
  </tr>
  <?php } ?>
  </tbody>
  </table> 
</div > <!-- div-contents -->

<div class="div-contents">
  <table class="table table-bordered table-striped">
  <thead>
  <tr>
  <th class="text-center" style="width: 5%;">Total de folios para entrega:</th>
  </tr>
  </thead>
  <tbody>

  <tr>
  <td class="text-center"> <?php echo remove_junk($val['Total']-$val_2['Total']); ?></td>
  </td>
  </tr>
  </tr>
  </tbody>
  </table> 
</div > <!-- div-contents -->

<div class="div-contents">
<table class="table">
<tr><th class="text-center" style="width: 30%;">Firma</th></tr>
<tr>
<td align = "center">
<textarea readonly="readonly" disabled="true" placeholder="Firma del Oficial a cargo" rows="2" cols="130" maxlength="300" autocomplete="off" required>Code:<?php echo date("dmYgis");?>, Lugar: <?php echo remove_junk($results['place']);?>, Se le entrega a: <?php echo remove_junk($results['usenc']);?>, No. Folios de entrega: <?php echo remove_junk($val['Total']-$val_2['Total']); ?>, Persona que entrega: <?php echo remove_junk(ucfirst($user['name'])); ?> <?php echo remove_junk(ucfirst($user['ap_pat'])); ?> <?php echo remove_junk(ucfirst($user['ap_mat'])); ?>.</textarea>
</td>
</tr>
</table>
</div > <!-- div-contents -->


</div>
  <?php
    else:
        $session->msg("d", "No se encontraron Datos. ");
        redirect('rev_solicitud.php', false);
     endif;
  ?>
</body>
</html>
<?php if(isset($db)) { $db->db_disconnect(); } ?>
