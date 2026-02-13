<?php
 require_once('includes/load.php');
 $current_time = time(); 
 $user         = current_user();
 $page_title   = 'Reporte Tramites';
 $results      = '';
 $see_names    = find_name('2');
 $useradd      = $_SESSION["user_id"];
 $usfix        = remove_junk(ucfirst($user['id']));
 $uaenc        = remove_junk(ucfirst($user['user_enc']));
 $urank        = remove_junk(ucfirst($user['user_level']));
 $area         = remove_junk(ucfirst($user['user_dept']));
 $all_uscap    = find_alluserinsol('users');
 $year         = date("Y");
 page_require_level(5);
?>


<?php
 if(isset($_POST['submit'])){
 $req_dates = array('start-date');
 validate_fields($req_dates);

 if(empty($errors)):
    $start_date  = remove_junk($db->escape($_POST['start-date']));
    $end_date  = remove_junk($db->escape($_POST['end-date']));
    $date1  = date("Y-m-d", strtotime($start_date));
    $date2  = date("Y-m-d", strtotime($end_date));
    $date1  = $date1.' 00:00:00';
    $date2  = $date2.' 23:59:59';

  $us_atend    = remove_junk($db->escape($_POST['us-assign']));
 if($uaenc === '1'):
 {$us_atend = remove_junk($db->escape($_POST['us-assign']));} 
 
 elseif($uaenc === '4'):
 {$us_atend = $useradd;} 
 
 elseif ($uaenc === '5'):
 {$us_atend = remove_junk($db->escape($_POST['us-assign']));}
 
 elseif ($uaenc === '6'):
 {$us_atend  = remove_junk($db->escape($_POST['us-assign']));}
 endif;

 $results = find_report_fechuser($date1,$date2,$us_atend);
 else:
 $session->msg("d", $errors);
 redirect('report_global_user.php', false);
 endif;
 } else {
 $session->msg("d", "Select dates");
 redirect('report_global_user.php', false);
 }
?>

<?php //Consultas
 $c_actpro         = count_by_idfechusrep($date1,$date2,$us_atend,'act_process');
 $c_actproact      = count_by_idactfetchusrep($date1,$date2,$us_atend,'act_process');
 $c_actproopen     = count_by_idopenusrep($date1,$date2,$us_atend,'act_process');
 $c_actproopenact  = count_by_idactopenusrep($date1,$date2,$us_atend,'act_process');
 $c_actpropro      = count_by_idprocusrep($date1,$date2,$us_atend,'act_process');
 $c_actproproact   = count_by_idactprocusrep($date1,$date2,$us_atend,'act_process');
 $c_actprores      = count_by_idresusrep($date1,$date2,$us_atend,'act_process');
 $c_actproresact   = count_by_idactresusrep($date1,$date2,$us_atend,'act_process');
 $c_actproerr      = count_by_iderrusrep($date1,$date2,$us_atend,'act_process');
 $c_actproerract   = count_by_idacterrusrep($date1,$date2,$us_atend,'act_process');
 $c_actprocerr     = count_by_idcerrusrep($date1,$date2,$us_atend,'act_process');
 $c_actprocerract  = count_by_idactcerrusrep($date1,$date2,$us_atend,'act_process');
 $c_actnac         = count_by_idnacusrep($date1,$date2,$us_atend,'act_process');
 $c_actnacact      = count_by_idnacactusrep($date1,$date2,$us_atend,'act_process');
 $c_actdef         = count_by_iddefusrep($date1,$date2,$us_atend,'act_process');
 $c_actnacdef      = count_by_iddefactusrep($date1,$date2,$us_atend,'act_process');
 $c_actmatri       = count_by_idmatriusrep($date1,$date2,$us_atend,'act_process');
 $c_actnacmatri    = count_by_idmatriactusrep($date1,$date2,$us_atend,'act_process');
 $c_actdivor       = count_by_iddivorusrep($date1,$date2,$us_atend,'act_process');
 $c_actnacdivor    = count_by_iddivoractusrep($date1,$date2,$us_atend,'act_process');
 $c_actrecon       = count_by_idrecoactusrep($date1,$date2,$us_atend,'act_process');
 $c_actadop        = count_by_idadopactusrep($date1,$date2,$us_atend,'act_process');
 $c_call           = count_by_idcall($date1,$date2,$us_atend,'call_process');
 $c_actpronum      = count_by_procces($date1,$date2,$us_atend,'act_process');

$c_brigasist      = count_by_idbrigasist($date1,$date2,$us_atend,'brig_asist');
$c_brigasist_data = find_report_data_brig_asist_perday($date1,$date2,$us_atend);
 // Reporte Soporte
 $c_support        = count_by_idsupport($date1,$date2,$us_atend,'support_process');
 $c_support_1      = count_by_idsupport_1($date1,$date2,$us_atend,'support_process');
 $c_support_2      = count_by_idsupport_2($date1,$date2,$us_atend,'support_process');
 $c_support_3      = count_by_idsupport_3($date1,$date2,$us_atend,'support_process');
 $c_support_4      = count_by_idsupport_4($date1,$date2,$us_atend,'support_process');
  //Conteo Correcciones
  $c_actingress_a  = count_by_ingres_a($date1,$date2,$us_atend,'act_process');
  $c_actingress_b  = count_by_ingres_b($date1,$date2,$us_atend,'act_process');

 $c_categorie      = count_by_id('categories');
 $c_categorieact   = count_by_idact($date1,$date2,'categories');
 $c_log            = count_by_daylog($date1,$date2,'user_log');
 $c_logact         = count_by_mouthlog($date1,$date2,'user_log');
 $c_solday         = count_by_daylogusrep($date1,$date2,$us_atend,'act_process');
 $c_solmounth      = count_by_mouthlogusrep($date1,$date2,$us_atend,'act_process');
 $c_sol1           = count_by_sol1usrep($date1,$date2,$us_atend,'act_process');
 $c_sol2           = count_by_sol2usrep($date1,$date2,$us_atend,'act_process');
 $c_sol3           = count_by_sol3usrep($date1,$date2,$us_atend,'act_process');
 $c_sol4           = count_by_sol4usrep($date1,$date2,$us_atend,'act_process');
 $c_sol5           = count_by_sol5usrep($date1,$date2,$us_atend,'act_process');
 $c_sol6           = count_by_sol6usrep($date1,$date2,$us_atend,'act_process');
 $c_sol10          = count_by_sol10usrep($date1,$date2,$us_atend,'act_process');
 $c_book           = count_by_bookactsfech($date1,$date2,$us_atend,'book');
 $see_users = find_nameuser($us_atend);

 //Conteo de Equipos Agregados (543)
 $c_equip          = count_by_equipfech($date1,$date2,$us_atend,'products');
?>

<!doctype html>
<html>

 <head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <title><?php echo date("dmYgis");?></title>
   
  <style>
    @media print{
      html,body{
        font-size: 12pt;
        font-family: "Branding SF Medium";
        margin: 0;
        padding: 0;
      }
      label {
        display: inline-block;
        max-width: 100%;
        margin-bottom: 5px;
        font-weight: 700;
      }
      .page-break{
        /*page-break-before:always;*/
        width: auto;
        margin: auto;
        width: 980px;
        margin: 0 auto;
      }
    }
    div {
      border-radius: 5px;
    }
    body{
      font-family: "Branding SF Medium";
      font-weight: 400;
      overflow-x: hidden;
      overflow-y: auto;
      height: 100%;
      width: 100%;
      line-height: 1.5;
    }
    .img-logo-1 {
      vertical-align: middle;
      border: 0;
      height: 120px;
      width: 250px;
    }
    .img-logo-2 {
      vertical-align: middle;
      border: 0;
      height: 20px;
      width: 20px;
      float: right !important
    }
    .col-md-1, .col-md-10, .col-md-11, .col-md-12, .col-md-2, .col-md-3, .col-md-4, .col-md-5, .col-md-6, .col-md-7, .col-md-8, .col-md-9 {
      float: left;
    }
    .pull-right {
      float: right !important;
    }
    .pull-left {
      float: left !important;
    }
    .col-md-12 {
      width: 100%;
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
    tfoot{
    color:#000;
    text-transform: uppercase;
    font-weight: 500;
    }
    .panel-body{
      padding:0px;
      display:inline-block;
      width: 100%;
      padding: 5px;
    }

    /*------Body-Head------*/
      .body-head{
        margin-top: 60px;
        margin-left: -17px;
        text-align: center;
      }
      .body-head h1,.body-head strong{
        padding: 10px 20px;
        display: block;
      }
      .body-head h1{
        margin: 0;
        border-bottom: 1px solid #212121;
      }
      .body-head,table.table thead tr th,table tbody tr td,table tfoot tr td{
        border: 0px solid #212121;
      }
      .body-head h1,table thead tr th,table tfoot tr td{
      background-color: #f8f8f8;
      border: 0px solid #212121;
      }
    /*------Body-Head------*/

    /*------Text------*/
      b{
        font-size: 13pt;
      }
      h2, h3{
        page-break-after: avoid;
      }
      .h3, h3{
        font-size: 24px;
      }
      .h4, h4{
        font-size: 18px;
      }
      .h1, .h2, .h3, h1, h2, h3{
        margin-top: 20px;
        margin-bottom: 10px;
      }
      .h4, .h5, .h6, h4, h5, h6{
        margin-top: 10px;
        margin-bottom: 10px;
      }
      .h1, .h2, .h3, .h4, .h5, .h6, h1, h2, h3, h4, h5, h6 {
        font-family: inherit;
        font-weight: 500;
        line-height: 1.1;
        color: inherit;
      }
      .text-center{
        text-align:center;
      }
      .text-left{
        text-align: left;
        line-height: 2;
      }
    /*------Text------*/

    /*------Table------*/
      table{
        max-width:100%;
        width:100%;
        margin-left: auto;
        margin-right: auto;
        border: 1px solid #848383;
        margin-top: 10px;
        margin-bottom: 10px:
      }
      table tr th{
        background: #e3e3e3 !important;
        print-color-adjust: exact;
      }
      table thead tr th {
      text-align: center;
      border: 0px solid #ededed;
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
      .table>thead:first-child>tr:first-child>th{
        border-top: 0px solid #000;
      }
      /* top-left border-radius */
      table tr:first-child th:first-child,table.Info tr:first-child td:first-child {
        border-top-left-radius: 10px;
      }
      /* top-right border-radius */
      table tr:first-child th:last-child,table.Info tr:first-child td:last-child {
        border-top-right-radius: 10px;
      }
      .table .table{
        background-color:#fff
      }
      /* bottom-left border-radius */
      .table tr:last-child td:first-child{
        /*border-bottom-left-radius: 10px;*/
      }
      /* bottom-right border-radius */
      .table tr:last-child td:last-child {
        /*border-bottom-right-radius: 10px;*/
      }
      .table>tbody>tr>td,.table>tbody>tr>th,.table>tfoot>tr>td,.table>tfoot>tr>th,.table>thead>tr>td,.table>thead>tr>th{
        padding-left: 3px;
        padding-right: 3px;
        padding-top: 3px;
        padding-bottom: 3px;
      }
      .table-bordered > tbody > tr > td, .table-bordered > tbody > tr > th, .table-bordered > tfoot > tr > td, .table-bordered > tfoot > tr > th {
        border: 1px solid #8a8a8a;
      }
    /*------Table------*/

    /*------Sale------*/
      .sale-head {
        margin: 40px 0;
        text-align: center;
        padding-left: 10px;
        padding-right: 10px;
      }
      .sale-head h1,.sale-head strong{
        padding: 10px 20px;
        display: block;
      }
      .sale-head h1{
        margin: 0;
        border-bottom: 0px solid #212121;
      }
      .sale-head,table.table thead tr th,table tbody tr td,table tfoot tr td{
      border: 1px solid #646464;
      }
      .sale-head h1,table thead tr th,table tfoot tr td{
      background-color: #f8f8f8;
      }
    /*------Sale------*/

    /*------Form------*/
      textarea{
        -webkit-box-sizing: border-box;
        -moz-box-sizing: border-box;
        box-sizing: border-box;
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
      .text-center{
        text-align:center;
        font-weight: 700;
      }
      .form-view {
        background-color: #eae8e8 !important; 
        padding-top: 7px;
        padding-bottom: 7px;
        border-radius: 10px;
        margin-top: 0px;
        margin-bottom: 0px;
        print-color-adjust: exact;
      }
      .form-control {
        -webkit-box-sizing: border-box;
        -moz-box-sizing: border-box;
        box-sizing: border-box;
        display: block;
        width: 100%;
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
      .form-control[disabled], .form-control[readonly], fieldset[disabled] .form-control {
        background-color: #eee;
        opacity: 1;
      }
      .form-control[disabled], fieldset[disabled] .form-control {
        cursor: not-allowed;
      }
      input {
        line-height: normal;
      }
      button, input, select, textarea {
        font-family: inherit;
        font-size: inherit;
        line-height: inherit;
      }
      button, input, optgroup, select, button {
        overflow: visible;
      }
    /*------Form------*/
  </style>
  
 </head>

<body onload="setTimeout('window.close()',501), setTimeout('window.print()',500)">
 <?php if($results): ?>
   <div class="page-break col-md-12">
    <div class="sale-head pull-right">
      <h2>Reporte de <?php echo read_dateofftime($date1);?> a <?php echo read_dateofftime($date2);?></h2>
      <?php foreach ($see_users as $see_user): ?>
      <h3>De: <?php echo remove_junk(ucfirst($see_user['name'])); ?> <?php echo remove_junk(ucfirst($see_user['ap_pat'])); ?><?php echo remove_junk(ucfirst($see_user['ap_mat'])); ?></h3>
      <?php endforeach; ?>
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

    <table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th class="text-center" style="width: 100%;"><h4>Registro de Tramites por Usuario.</h4></th>
    </tr>
  </thead>
  <tbody>
    <td class="text-center">
    <?php if($c_actproact['total'] === '0'): //Mostrar si hay Solicitudes Atendidas?>
<?php if($c_brigasist['total'] === '0'): //Mostrar si hay Brigadas Asistidas?>
<?php if($c_support['total'] === '0'): //Mostrar si hay Soportes Asistidas?>
<?php if($c_call['total'] === '0'): //Mostrar si hay Llamadas Atendidas?>
<?php if($c_equip['total'] === '0'): //Mostrar si hay Equipos Agregados?>
<table class="table table-bordered">
<td style="width: 30%;">
<h1>Sin datos que Mostrar</h1>
</td>
</table>
<?php endif; //Solicitudes?>
<?php endif; //Brigadas?>
<?php endif; //Soportes?>
<?php endif; //Llamadas?>
<?php endif; //Equip?>


<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th class="text-center"><h4>Total de Tramites:</h4></th>
    </tr>
  </thead>
  <tbody>
    <td class="text-center">
      <p class="form-view"><?php echo remove_junk($c_actproact['total'] + $c_brigasist['total'] + $c_equip['total'] + $c_support['total'] + $c_call['total']) + $c_actingress_a['total'];?></p>
     </td>
  </tbody>
</table>

<?php if($c_actproact['total'] <> '0'): //Mostrar si hay Solicitudes Atendidas?>
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th class="text-center"><h4>Solicitudes atendidas en SIRABI, Total:</h4></th>
        <th class="text-center"><h4>Resueltos:</h4></th>
        <th class="text-center"><h4>Cerrados:</h4></th>
      </tr>
    </thead>
    <tbody>
      <td class="text-center">
        <p class="form-view"><?php echo remove_junk($c_actproresact['total'] + $c_actprocerract['total']);?></p>
      </td>
      <td class="text-center">
        <p class="form-view"><?php echo remove_junk($c_actproresact['total']);?></p>
      </td>
      <td class="text-center">
        <p class="form-view"><?php echo remove_junk($c_actprocerract['total']);?></p>
      </td>
  </table>


  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th class="text-center">(SIRABI) Detalle por Tipo:</th>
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
  <table  class="table table-bordered table-striped">
    <thead>
      <tr>
        <th class="text-center">(SIRABI) Detalle por Tipo de ACTA de las Solicicitudes:</th>
      </tr> 
    </thead>
    <tbody>
      <tr>
        <td style="width: 10%;">
            <table class="table table-bordered">
            <tr>
            <td style="width: 10%;">
            <label  class="control-label">Solicitudes de Nacimiento:</label>
              <p class="form-view"><?php echo remove_junk($c_actnacact['total']);?></p>
            </td>
            <td style="width: 10%;">
            <label  class="control-label">Solicitudes de Defuncion:</label>
              <p class="form-view"><?php echo remove_junk($c_actnacdef['total']);?></p>
            </td>
            <td style="width: 10%;">
            <label class="control-label">Solicitudes de Matrimonio:</label>
              <p class="form-view"><?php echo remove_junk($c_actnacmatri['total']);?></p>
            </td>
            </tr>
            <tr>
            <td style="width: 10%;">
            <label class="control-label">Solicitudes de Divorcio:</label>
              <p class="form-view"><?php echo remove_junk($c_actnacdivor['total']);?></p>
            </td>
            <td style="width: 10%;">
            <label class="control-label">Solicitudes de Reconocimiento:</label>
              <p class="form-view"><?php echo remove_junk($c_actrecon['total']);?></p>
            </td>
            <td style="width: 10%;">
            <label class="control-label">Solicitudes de Adopcion:</label>
              <p class="form-view"><?php echo remove_junk($c_actadop['total']);?></p>
            </td>
            </tr>
            </table>
            </td>
            </tr>
          <tbody>    
        </table>
      </td>
      </td>
    </tbody>
  </table>
<?php // Codigo Oculto de Detalle de origen
  //<table class="table table-bordered">
  //<tr>
  //<td style="width: 10%;">
  //<label  class="control-label">Detalle por Origen Total: (<X?php echo remove_junk($c_sol1['total'] + $c_sol2['total'] + $c_sol3['total'] + $c_sol4['total'] + $c_sol5['total'] + $c_sol6['total'] + $c_sol7['total'] + $c_sol10['total']);?X>) y Desglose:</label>
  //
  //<table class="table table-bordered">
  //<tr>
  //<td style="width: 10%;">
  //<label  class="control-label">Llamadas:</label>
  //<input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<X?php echo remove_junk($c_sol1['total']);?X>">
  //</td>
  //<td style="width: 10%;">
  //<label  class="control-label">Usuario Presente:</label>
  //<input readonly="readonly" disabled="true" type="text" class="form-control text-center"  placeholder="Apellido Materno" maxlength="40" autocomplete="off" value="<X?php echo remove_junk($c_sol2['total']);?X>">
  //</td>
  //<td style="width: 10%;">
  //<label class="control-label">Oficialia:</label>
  //<input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Fecha de Nacimiento" autocomplete="off" value="<X?php echo remove_junk($c_sol3['total']);?X>">
  //</td>
  //<td style="width: 10%;">
  //<label class="control-label">Relaciones Exteriores:</label>
  //<input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Fecha de Nacimiento" autocomplete="off" value="<X?php echo remove_junk($c_sol4['total']);?X>">
  //</td>
  //</tr>
  //</table>
  //<table class="table table-bordered">
  //<tr>
  //<td style="width: 10%;">
  //<label class="control-label">ACTAMEX:</label>
  //<input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Fecha de Nacimiento" autocomplete="off" value="<X?php echo remove_junk($c_sol5['total']);?X>">
  //</td>
  //<td style="width: 10%;">
  //<label class="control-label">Interno:</label>
  //<input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Fecha de Nacimiento" autocomplete="off" value="<X?php echo remove_junk($c_sol6['total']);?X>">
  //</td>
  //<td style="width: 10%;">
  //<label class="control-label">Otros:</label>
  //<input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Fecha de Nacimiento" autocomplete="off" value="<X?php echo remove_junk($c_sol10['total']);?X>">
  //</td>
  //</tr>
  //</table>
  //</table>
?>
<?php endif;                            //Mostrar si hay Solicitudes Atendidas?>
<?php if($c_brigasist['total'] <> '0'): //Mostrar si hay Brigadas Asistidas?>
    <table style="width: 100%;" class="table table-bordered table-striped">
      <thead>
      <tr>
      <th class="text-center" style="width: 50%;"><h4>Brigadas Asistidas:</h4> </th>
      </tr>
      </thead>
      <tbody>
        <td class="text-center">
          <table class="table table-bordered table-striped" >
            <thead>
            <p class="form-view"><?php echo remove_junk($c_brigasist['total']);?></p>
            <tr>
              <th class="text-center">#</th>
              <th class="text-center">Brigada:</th>
              <th class="text-center">Fecha de Evento:</th>
              <th class="text-center">Municipio de Evento:</th>
              <th class="text-center">Fecha de Ingreso:</th>
            </tr>
            </thead>
            <tbody>
                <?php foreach ($c_brigasist_data as $cbd):?>
                <tr>
                <td class="text-center"> <?php echo count_id();?></td>
                <td class="text-center"><?php echo remove_junk($cbd['brig_descrip']); ?></td>
                <td class="text-center"><?php echo read_dateofftime($cbd['brig_dat']); ?></td>
                <td class="text-center"><?php echo remove_junk($cbd['munic']); ?></td>
                <td class="text-center"> <?php echo read_date($cbd['first_mov']); ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </td>
      </tbody>
    </table>
<?php endif;                            //Mostrar si hay Brigadas Asistidas?>
<?php if($c_support['total'] <> '0'): //Mostrar si hay Soportes Asistidas?>
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th class="text-center"><h4>Soportes:</h4></th>
      </tr>
    </thead>
    <tbody>
      <td class="text-center">
        <p class="form-view"><?php echo remove_junk($c_support['total']);?></p>
        <table class="table table-bordered">
          <tr>
          <td style="width: 10%;">
            <label  class="control-label">Llamada Oficialia:</label>
            <p class="form-view"><?php echo remove_junk($c_support_1['total']);?></p>
          </td>
          <td style="width: 10%;">
            <label  class="control-label">Llamada Interna:</label>
            <p class="form-view"><?php echo remove_junk($c_support_2['total']);?></p>
          </td>
          <td style="width: 10%;">
            <label class="control-label">Presencial Oficialia:</label>
            <p class="form-view"><?php echo remove_junk($c_support_3['total']);?></p>
          </td>
          <td style="width: 10%;">
            <label class="control-label">Presencial Interno:</label>
            <p class="form-view"><?php echo remove_junk($c_support_4['total']);?></p>
          </td>
          </tr>
        </table>
    </td>
    </tbody>
  </table>
<?php endif;                          //Mostrar si hay Soportes Asistidas?>
<?php if($area === '0'): //Solo Mostrar si es Administrador (Revision)?>
 <?php if($c_book['total'] <> '0'): //Mostrar si hay Actas de Libros?>
  <table class="table table-bordered">
  <tr>
  <td style="width: 10%;">
  <label  class="control-label"><h4>(Libros) Total: (<?php echo remove_junk($c_book['total']);?>)</h4></label>
  <table class="table table-bordered">
  <tr>
  <?php foreach ($c_book as $fb):
   $id = remove_junk($fb['id']);
   $fcont = count_book_actsfech($date1,$date2,$us_atend,'book_acts');
  ?>
  <?php foreach ($fcont as $fb2):?>
  <td style="width: 10%;">
  <label  class="control-label">Pendiente:</label>
  <input readonly="readonly" disabled="true" type="text" class="form-control text-center"  placeholder="Soporte" maxlength="40" autocomplete="off" value="<?php echo remove_junk($fb2['total']);?>">
  </td>
  <?php endforeach;?>
  <?php endforeach;?>
  </tr>
  </table>
  </td>
  </tr>
  </table>
 <?php endif; //Mostrar si hay Actas de Libros?>
<?php endif;             //Solo Mostrar si es Administrador (Revision)?>
<?php if($c_equip ['total'] <> '0'): //Mostrar si hay Equipos Ingresados?>


  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th class="text-center"><h4>Equipos Ingresados este Mes para Control Interno de Inventario:</h4></th>
      </tr>
    </thead>
    <tbody>
      <td class="text-center">
        <p class="form-view"><?php echo remove_junk($c_equip['total']);?></p>
      </td>
    </tbody>
  </table>
<?php endif;                         //Mostrar si hay Equipos Ingresados?>
<?php if($c_actingress_a['total'] <> '0'): //Mostrar si hay Llamadas Atendidas?>


  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th class="text-center"><h4>Actas Ingresadas en el Sistema:</h4></th>
      </tr>
    </thead>
    <tbody>
      <td class="text-center">
        <p class="form-view"><?php echo remove_junk($c_actingress_a['total']);?></p>
        <table class="table table-bordered table-striped" >
        <thead>
        <tr>
          <th class="text-center" style="width: 5%;">Acto:</th>
          <th class="text-center" style="width: 5%;">Tipo:</th>
          <th class="text-center" style="width: 5%;">Total:</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($c_actingress_b as $cab):?>
        <tr>
        <td class="text-center"> <?php echo remove_junk($cab['act_name']); ?></td>
        <td class="text-center"> <?php echo remove_junk($cab['civil_name']); ?></td>
        <td class="text-center"> <?php echo remove_junk($cab['Total']); ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
        </tr>
        </tbody>
        </table>
      </td>
    </tbody>
  </table>
<?php endif; //Mostrar si hay Actas Ingresadas?>
<?php if($c_call['total'] <> '0'): //Mostrar si hay Llamadas Atendidas?>
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th class="text-center"><h4>No. Llamadas externas o de oficialia atendida:</h4></th>
      </tr>
    </thead>
    <tbody>
      <td class="text-center">
        <p class="form-view"><?php echo remove_junk($c_call['total']);?></p>
      </td>
    </tbody>
  </table>
<?php endif;                       //Mostrar si hay Llamadas Atendidas?>

</div>

<?php
 else:
 $session->msg("d", "No se encontraron Datos. ");
 redirect('rev_solicitud.php', false);
 endif;
?>
    </td>
  </tbody>
</table>

</body>
</html>
<?php if(isset($db)) { $db->db_disconnect(); } ?>
