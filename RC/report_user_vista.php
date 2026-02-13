<?php
 require_once('includes/load.php');
 $current_time = time(); 
 $user         = current_user();
 $page_title   = 'Reporte vista Por Usuario';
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
  if ($urank === '5')
  redirect('home.php',false);
  elseif ($urank === '4')
  echo'';
  elseif ($urank === '3')
  echo'';
  elseif ($urank === '2')
  echo'';
  elseif ($urank === '1')
  echo'';
  else
  redirect('home.php',false);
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
 $c_brigasist      = count_by_idbrigasist($date1,$date2,$us_atend,'brig_asist');
 $c_call           = count_by_idcall($date1,$date2,$us_atend,'call_process');
 $c_actpronum      = count_by_procces($date1,$date2,$us_atend,'act_process');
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




<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-headingop clearfix">
<strong>
<img class="img-tittle" src=".\libs\css\img\B\note.png">
<span>Reporte de <?php echo date_mouth($date1 );?> <?php echo read_dateyear($date1 );?> (Sistemas-Captura) </span>
<?php foreach ($see_users as $see_user): ?>
  <span>De: <?php echo remove_junk(ucfirst($see_user['name'])); ?> <?php echo remove_junk(ucfirst($see_user['ap_pat'])); ?><?php echo remove_junk(ucfirst($see_user['ap_mat'])); ?></span>
      <?php endforeach; ?>
</strong>
<div class="pull-right"> 
</div>
</div>
<div class="panel-body">


<body>
<?php if($results): ?>
<?php if($c_actproact['total'] === '0'): //Mostrar si hay Solicitudes Atendidas?>
<?php if($c_brigasist['total'] === '0'): //Mostrar si hay Brigadas Asistidas?>
<?php if($c_support['total'] === '0'): //Mostrar si hay Soportes Asistidas?>
<?php if($c_call['total'] === '0'): //Mostrar si hay Llamadas Atendidas?>
<?php if($c_equip['total'] === '0'): //Mostrar si hay Equipos Agregados?>
<?php if($c_actingress_a['total'] === '0'): //Actas Ingresadas?>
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


<form enctype="multipart/form-data">

<table style="width: 100%;" class="table table-bordered table-striped">
<thead>
  <tr>
  <th class="text-center" style="width: 50%;"><h4>Total de Tramites<h4></th>
  </tr>
</thead>
<tbody>
  <tr>
    <td class="text-center">
    <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($c_actproact['total'] + $c_brigasist['total'] + $c_equip['total'] + $c_support['total'] + $c_call['total'] + $c_actingress_a['total']);?>">
    </td>
  </tr>
</tbody>
</table>


<?php if($c_actproact['total'] <> '0'): //Mostrar si hay Solicitudes Atendidas?>



<table style="width: 100%;" class="table table-bordered table-striped">
  <thead>
    <tr>
    <th class="text-center" style="width: 50%;"><h4>Solicitudes de SIRABI, Total: (<?php echo remove_junk($c_actproresact['total'] + $c_actprocerract['total']);?>)<h4></th>
    </tr>
  </thead>
  <tbody>
    <tr>
    <td class="text-center">
    <label  class="control-label">Resueltos:</label>
      <input readonly="readonly" disabled="true" type="text" class="form-control text-center"  placeholder="Apellido Materno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($c_actproresact['total']);?>">
      <label class="control-label">Cerrados:</label>
      <input readonly="readonly" disabled="true" type="text" class=" form-control text-center" placeholder="Fecha de Nacimiento" autocomplete="off" value="<?php echo remove_junk($c_actprocerract['total']);?>">
    </td>
    </tr>
  </tbody>
</table>

<table style="width: 100%;" class="table table-striped">
  <thead>
  <th class="text-center" style="width: 20%;"><h4><h4></th>
  <th class="text-center" style="width: 20%;"><h4>Detallado por tipo de Acta Atendido<h4></th>
  <th class="text-center" style="width: 20%;"><h4><h4></th>
  </thead>

  <tbody>
    <tr>
      <td class="text-center">
      <label  class="control-label text-center">Solicitudes de Nacimiento:</label>
      <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($c_actnacact['total']);?>">
      </td>
      <td class="text-center">
      <label  class="control-label text-center">Solicitudes de Defuncion:</label>
      <input readonly="readonly" disabled="true" type="text" class="form-control text-center"  placeholder="Apellido Materno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($c_actnacdef['total']);?>">
      </td>
      <td class="text-center" style="width: 10%;">
      <label class="control-label text-center">Solicitudes de Matrimonio:</label>
      <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Fecha de Nacimiento" autocomplete="off" value="<?php echo remove_junk($c_actnacmatri['total']);?>">
      </td>
    </tr>

    <tr>
    </tr>

    <tr>
      <td class="text-center" style="width: 10%;">
      <label class="control-label text-center">Solicitudes de Divorcio:</label>
      <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Fecha de Nacimiento" autocomplete="off" value="<?php echo remove_junk($c_actnacdivor['total']);?>">
      </td>
      <td class="text-center" style="width: 10%;">
      <label class="control-label text-center">Solicitudes de Reconocimiento:</label>
      <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Fecha de Nacimiento" autocomplete="off" value="<?php echo remove_junk($c_actrecon['total']);?>">
      </td>
      <td class="text-center" style="width: 10%;">
      <label class="control-label text-center">Solicitudes de Adopcion:</label>
      <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Adopcion" autocomplete="off" value="<?php echo remove_junk($c_actadop['total']);?>">
      </td>
    </tr>

  </tbody>
</table>



<table style="width: 100%;" class="table table-striped">
  <thead>
  <th class="text-center">Por Tipo de Solicitud (Como fue Solicitada):</th>
  </thead>

<tbody>
<tr>
<td class="text-center"> 

<table style="width: 100%;" class="table table-striped">
  <thead>
  <th class="text-center">Tipo:</th>
  <th class="text-center">Total:</th>
  </thead>

  <tbody>
  <?php foreach ($c_actpronum as $c_act):?>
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
  <?php endforeach; ?>
  <tr>
  </tr>
  </tbody>
</table>

</td> 
</tr>
</tbody>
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
<?php endif;   //Mostrar si hay Solicitudes Atendidas?>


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


  <table style="width: 100%;" class="table table-striped">
  <thead>
  <th class="text-center" style="width: 20%;"><h4><h4></th>
  <th class="text-center" style="width: 20%;"><h4>Total de Soportes: (<?php echo remove_junk($c_support['total']);?>)<h4></th>
  <th class="text-center" style="width: 20%;"><h4><h4></th>
  <th class="text-center" style="width: 20%;"><h4><h4></th>
  </thead>

  <tbody>
    <tr>
    <td class="text-center" style="width: 10%;">
     <label  class="control-label">Llamada Oficialia:</label>
     <input readonly="readonly" disabled="true" type="text" class="form-control text-center"  placeholder="Soporte" maxlength="40" autocomplete="off" value="<?php echo remove_junk($c_support_1['total']);?>">
     </td>
     <td class="text-center" style="width: 10%;">
     <label  class="control-label">Llamada Interna:</label>
     <input readonly="readonly" disabled="true" type="text" class="form-control text-center"  placeholder="Soporte" maxlength="40" autocomplete="off" value="<?php echo remove_junk($c_support_2['total']);?>">
     </td>
     <td style="width: 10%;">
     <label class="control-label">Presencial Oficialia:</label>
     <input readonly="readonly" disabled="true" type="text" class=" form-control text-center" placeholder="Soporte" autocomplete="off" value="<?php echo remove_junk($c_support_3['total']);?>">
     </td>
     <td class="text-center" style="width: 10%;">
     <label class="control-label">Presencial Interno:</label>
     <input readonly="readonly" disabled="true" type="text" class=" form-control text-center" placeholder="Soporte" autocomplete="off" value="<?php echo remove_junk($c_support_4['total']);?>">
     </td>
    </tr>
  </tbody>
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

<table style="width: 100%;" class="table table-bordered table-striped">
<thead>
  <tr>
  <th class="text-center" style="width: 50%;"><h4>Equipos Ingresados este Mes para Control Interno de Inventario de Sistemas: </h4></th>
  </tr>
</thead>
<tbody>
  <tr>
    <td class="text-center">
    <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Equipos" autocomplete="off" value="<?php echo remove_junk($c_equip['total']);?>">
    </td>
  </tr>
</tbody>
</table>
<?php endif;                         //Mostrar si hay Equipos Ingresados?>


<div class="div-conten">
<?php if($c_call['total'] <> '0'): //Mostrar si hay Llamadas Atendidas?>
<div class="div-int">
<table style="width: 100%;" class="table table-bordered table-striped">
<thead>
<tr>
<th class="text-center"><h4>(llamadas) No. Llamadas Atendidas: </h4></th>
</tr>
</thead>
<tbody>
<tr>
<td class="text-center">
<input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Brigadas" autocomplete="off" value="<?php echo remove_junk($c_call['total']);?>">
</td>
</tr>
</tbody>
</table>
</div>
<?php endif; //Mostrar si hay Llamadas Atendidas?>

<?php if($c_actingress_a['total'] <> '0'): //Mostrar si hay Llamadas Atendidas?>
<div class="div-int">
<table style="width: 100%;" class="table table-bordered table-striped" >
<thead>
<tr>
<th class="text-center"><h4>Solicitudes de actas Ingresadas en el Sistema: </h4></th>
</tr>
</thead>
<tbody>
<tr>
<td class="text-center">
<input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="solicitudes" autocomplete="off" value="<?php echo remove_junk($c_actingress_a['total']);?>">
</td>
</tr>
</tbody>
</table>
</div>
<?php endif; //Mostrar si hay Actas Ingresadas?>

</div>


</div>

<?php
 else:
 $session->msg("d", "No se encontraron Datos. ");
 redirect('report_global_a', false);
 endif;
?>
           
  <table>
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
  <button class="btn btn-danger" onclick="history.go(-1); return false;"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</button>
  </td>
  </table>
  </form>

    </div>
  </div>
</div>


</div>
<?php include_once('layouts/footer.php'); ?>
