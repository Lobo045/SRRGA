<?php
 require_once('includes/load.php');
 $current_time = time(); 
 $user         = current_user();
 $page_title   = 'Reporte Movimientos';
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
 $req_dates = array('date');
 validate_fields($req_dates);

 if(empty($errors)):
 $start_date  = remove_junk($db->escape($_POST['date']));
 $fetch_year  = remove_junk($db->escape($_POST['fetch-year']));

 $date1       = $fetch_year."-".$start_date."-01 00:00:00";
 $end_date    = remove_junk($db->escape($_POST['date']));
 $date2       = $fetch_year."-".$end_date."-01 00:00:00";
 //$us_atend    = remove_junk($db->escape($_POST['us-assign']));
 if($uaenc === '1'):
 {$us_atend = remove_junk($db->escape($_POST['us-assign']));} 
 
 elseif($uaenc === '4'):
 {$us_atend = $useradd;} 
 
 elseif ($uaenc === '5'):
 {$us_atend = remove_junk($db->escape($_POST['us-assign']));}
 
 elseif ($uaenc === '6'):
 {$us_atend  = remove_junk($db->escape($_POST['us-assign']));}
 endif;

 $results = find_report_fechuserglob($date1,$date2);
 else:
 $session->msg("d", $errors);
 redirect('report_global_a.php', false);
 endif;
 } else {
 $session->msg("d", "Select dates");
 redirect('report_global_a.php', false);
 }
?>

<?php //Consultas
 $c_actpro         = count_by_idfechusrepglob($date1,$date2,'act_process');
 $c_actproact      = count_by_idactfetchusrepglob($date1,$date2,'act_process');
 $c_actproopen     = count_by_idopenusrepglob($date1,$date2,'act_process');
 $c_actproopenact  = count_by_idactopenusrepglob($date1,$date2,'act_process');
 $c_actpropro      = count_by_idprocusrepglob($date1,$date2,'act_process');
 $c_actproproact   = count_by_idactprocusrepglob($date1,$date2,'act_process');
 $c_actprores      = count_by_idresusrepglob($date1,$date2,'act_process');
 $c_actproresact   = count_by_idactresusrepglob($date1,$date2,'act_process');
 $c_actproerr      = count_by_iderrusrepglob($date1,$date2,'act_process');
 $c_actproerract   = count_by_idacterrusrepglob($date1,$date2,'act_process');
 $c_actprocerr     = count_by_idcerrusrepglob($date1,$date2,'act_process');
 $c_actprocerract  = count_by_idactcerrusrepglob($date1,$date2,'act_process');
 $c_actnac         = count_by_idnacusrepglob($date1,$date2,'act_process');
 $c_actnacact      = count_by_idnacactusrepglob($date1,$date2,'act_process');
 $c_actdef         = count_by_iddefusrepglob($date1,$date2,'act_process');
 $c_actnacdef      = count_by_iddefactusrepglob($date1,$date2,'act_process');
 $c_actmatri       = count_by_idmatriusrepglob($date1,$date2,'act_process');
 $c_actnacmatri    = count_by_idmatriactusrepglob($date1,$date2,'act_process');
 $c_actdivor       = count_by_iddivorusrepglob($date1,$date2,'act_process');
 $c_actnacdivor    = count_by_iddivoractusrepglob($date1,$date2,'act_process');
 $c_actrecon       = count_by_idrecoactusrepglob($date1,$date2,'act_process');
 $c_actadop        = count_by_idadopactusrepglob($date1,$date2,'act_process');
 $c_brigasist      = count_by_idbrigasistglob($date1,$date2,'brig_asist');
 $c_call           = count_by_idcallglob($date1,$date2,'call_process');
 $c_actpronum      = count_by_proccesglob($date1,$date2,'act_process');
 //Conteo Correcciones
$c_actingress_glob  = count_by_ingres_glob($date1,$date2,$us_atend,'act_process');
 // Reporte Soporte
 $c_support        = count_by_idsupportglob($date1,$date2,'support_process');
 $c_support_1      = count_by_idsupport_1glob($date1,$date2,'support_process');
 $c_support_2      = count_by_idsupport_2glob($date1,$date2,'support_process');
 $c_support_3      = count_by_idsupport_3glob($date1,$date2,'support_process');
 $c_support_4      = count_by_idsupport_4glob($date1,$date2,'support_process');

 //$c_book         = count_by_bookactsfechglob($date1,$date2,'book');

 //Conteo de Equipos Agregados (543)
 $c_equip          = count_by_equipfechglob($date1,$date2,'products');
?>

<!doctype html>
<html>

 <head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <title><?php echo date("dmYgis");?></title>
  <link rel="stylesheet" href="libs/css/report.css" />
  <link rel="stylesheet" href="libs/css/bootstrap.min.css"/>
   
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
   .table>thead:first-child>tr:first-child>th{
   font-size: 10pt;
   border-top: 0px solid #000;}
   table thead tr th {
   text-align: center;
   border: 0px solid #ededed;}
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
      <h1>Reporte de <?php echo date_mouth($date1 );
      //echo date('d') . ' de ' . ucfirst($mes) . ' del ' . date('Y');?> <?php echo read_dateyear($date1 );?></h1>
      <p>Fecha de Impresion:<?php echo date("d/m/Y  g:i a");?></p>
      <p>Impreso por: <?php echo remove_junk(ucfirst($user['name'])); ?></p>
    </div>
      
    <div class="sale-head pull-left">
    <h1>
    <img src=".\libs\images\rep\rc-logo-rep-1.png" alt="RGA" height="140" width="270">
    <img src=".\libs\images\rep\rc-logo-rep-2.png" alt="RGA" height="100" width="100">
    </h1>
     <strong>
     Total Depto Sistemas - Captura
     </strong>
    </div>

    <div class="panel-body">
    </div>


    <?php if($c_actproact['total'] === '0'): //Mostrar si hay Solicitudes Atendidas?>
    <?php if($c_brigasist['total'] === '0'): //Mostrar si hay Brigadas Asistidas?>
    <?php if($c_support['total'] === '0'): //Mostrar si hay Soportes Asistidas?>
    <?php if($c_call['total'] === '0'): //Mostrar si hay Llamadas Atendidas?>
    <?php if($c_equip['total'] === '0'): //Mostrar si hay Equipos Agregados?>
      <?php if($c_actingress_glob['total'] === '0'): //Actas Ingresadas?>
      <table class="table">
    <td style="width: 30%;">
    <h1>Sin datos que Mostrar</h1>
    </td>
    </table>
    <?php endif; //Actas Ingresadas?>
    <?php endif; //Solicitudes?>
    <?php endif; //Brigadas?>
    <?php endif; //Soportes?>
    <?php endif; //Llamadas?>
    <?php endif; //Equip?>


<table class="table">
<tr>
<td>
<label class="control-label"><h4>Total de Tramites:<h4></label>
<input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($c_actproact['total'] + $c_brigasist['total'] + $c_equip['total'] + $c_support['total'] + $c_call['total'] + $c_actingress_glob['total']);?>">
</td>
</tr>
</table>

<?php if($c_actproact['total'] <> '0'): //Mostrar si hay Solicitudes Atendidas?>
 <table class="table">

  <td style="width: 5%;">
  <label  class="control-label"><h4>Solicitudes de SIRABI, Total: <?php echo remove_junk($c_actproresact['total'] + $c_actprocerract['total']);?><h4></label>
  <table class="table">
</td>
 </table>

 <table class="table" >
  <thead>
    <caption><h4 class="text-center">(SIRABI) Solicitudes por Tipo, NOTA: El total de aqui debe ser igual que el total de Solicitudes.<h4></caption>  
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

 <?php // Codigo Oculto de Detalle de origen
  //<table class="table">
  //<tr>
  //<td style="width: 10%;">
  //<label  class="control-label">Detalle por Origen Total: (<X?php echo remove_junk($c_sol1['total'] + $c_sol2['total'] + $c_sol3['total'] + $c_sol4['total'] + $c_sol5['total'] + $c_sol6['total'] + $c_sol7['total'] + $c_sol10['total']);?X>) y Desglose:</label>
  //
  //<table class="table">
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
  //<table class="table">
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
 <table class="table">
  <tr>
   <td style="width: 10%;">
    <label  class="control-label"><h4>(Brigadas) No. Brigadas Asistidas: </h2></label>
    <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Brigadas" autocomplete="off" value="<?php echo remove_junk($c_brigasist['total']);?>">
   </td>
  </tr>
 </table>
<?php endif;                            //Mostrar si hay Brigadas Asistidas?>

<?php if($c_support['total'] <> '0'): //Mostrar si hay Soportes Asistidas?>
 <table class="table">
  <tr>
  <td style="width: 10%;">
   <label  class="control-label"><h4>(Soporte) Total: (<?php echo remove_junk($c_support['total']);?>)</h4></label>
   <table class="table">
    <tr>
     <td style="width: 10%;">
     <label  class="control-label">Llamada Oficialia:</label>
     <input readonly="readonly" disabled="true" type="text" class="form-control text-center"  placeholder="Soporte" maxlength="40" autocomplete="off" value="<?php echo remove_junk($c_support_1['total']);?>">
     </td>
     <td style="width: 10%;">
     <label  class="control-label">Llamada Interna:</label>
     <input readonly="readonly" disabled="true" type="text" class="form-control text-center"  placeholder="Soporte" maxlength="40" autocomplete="off" value="<?php echo remove_junk($c_support_2['total']);?>">
     </td>
     <td style="width: 10%;">
     <label class="control-label">Presencial Oficialia:</label>
     <input readonly="readonly" disabled="true" type="text" class=" form-control text-center" placeholder="Soporte" autocomplete="off" value="<?php echo remove_junk($c_support_3['total']);?>">
     </td>
     <td style="width: 10%;">
     <label class="control-label">Presencial Interno:</label>
     <input readonly="readonly" disabled="true" type="text" class=" form-control text-center" placeholder="Soporte" autocomplete="off" value="<?php echo remove_junk($c_support_4['total']);?>">
     </td>
    </tr>
   </table>
  </td>
  </tr>
 </table>
<?php endif;                          //Mostrar si hay Soportes Asistidas?>


<?php if($area === '0'): //Solo Mostrar si es Administrador (Revision)?>
 <?php if($c_book['total'] <> '0'): //Mostrar si hay Actas de Libros?>
  <table class="table">
  <tr>
  <td style="width: 10%;">
  <label  class="control-label"><h4>(Libros) Total: (<?php echo remove_junk($c_book['total']);?>)</h4></label>
  <table class="table">
  <tr>
  <?php foreach ($c_book as $fb):
   $id = remove_junk($fb['id']);
   $fcont = count_book_actsfech($date1,$date2,'book_acts');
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
 <table class="table">
 <tr>
 <td style="width: 100%;">
 <label  class="control-label"><h4>Equipos Ingresados este Mes para Control Interno de Inventario: </h2></label>
  <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Equipos" autocomplete="off" value="<?php echo remove_junk($c_equip['total']);?>">
 </td>
 </tr>
 </table>
<?php endif;                         //Mostrar si hay Equipos Ingresados?>

<?php if($c_call['total'] <> '0'): //Mostrar si hay Llamadas Atendidas?>
 <table class="table">
 <tr>
 <td style="width: 30%;">
 </td>
 <td style="width: 20%;">
 <label  class="control-label"><h4>(llamadas) No. Llamadas Atendidas: </h2></label>
 <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Brigadas" autocomplete="off" value="<?php echo remove_junk($c_call['total']);?>">
 </td>
 <td style="width: 30%;">
 </td>
 </tr>
 </table>
<?php endif;                       //Mostrar si hay Llamadas Atendidas?>

<?php if($c_actingress_glob['total'] <> '0'): //Mostrar si hay Llamadas Atendidas?>
<table class="table table-bordered table-striped" >
<thead>
<tr>
  <th class="text-center" style="width: 5%;">Solicitudes de actas Ingresadas en el Sistema: <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Solicitudes" maxlength="40" autocomplete="off" value="<?php echo remove_junk($c_actingress_glob['total']);?>"></th>
</tr>
</thead>
</table>
<?php endif;                       //Mostrar si hay Actas Ingresadas?>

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
