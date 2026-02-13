<?php
require_once('includes/load.php');
date_default_timezone_set('America/Monterrey');
$current_time = time(); 
$user = current_user();
$page_title = 'Solicitud';
$results = find_by_idact('act_process',(int)$_GET['id']);
$see_names = find_name('2');
$usfix = remove_junk(ucfirst($user['id']));
$uaenc = remove_junk(ucfirst($user['user_enc']));
$urank = remove_junk(ucfirst($user['user_level']));
$area  = remove_junk(ucfirst($user['user_dept']));
$all_tact = find_allactive('tip_act');
$all_munact = find_allactive('municipality');
$all_oact = find_allactive('tip_enc');
$all_eact = find_allactive('status_sol');
$all_pact = find_allactive('priority');
$all_user = find_allactive('users');
$useradd = $_SESSION["user_id"];
$urank = remove_junk(ucfirst($user['user_level']));
$area  = remove_junk(ucfirst($user['user_dept']));
$usname = remove_junk(ucfirst($results['us_add']));
$see_users = find_nameuser($usname);
$usname2 = remove_junk(ucfirst($results['us_atend']));
$see_users2 = find_nameuser($usname2);
$usname3 = remove_junk(ucfirst($results['us_mod']));
$see_users3 = find_nameuser($usname3);
page_require_level(9);
?>

<?php  
$d_tenc = $results['tip_enc'];
$f_tenc = find_tabla_id('tip_enc',$d_tenc); 

$d_tact = $results['tip_act'];
$f_tact = find_tabla_id('tip_act',$d_tact); 

$d_acto = $results['tip_acto'];
$f_acto = find_tabla_id('tip_acto',$d_acto); 

$d_prio = $results['prio_act'];
$f_prio = find_tabla_id('priority',$d_prio); 

$d_munic = $results['mun_act'];
$f_munic = find_tabla_id('municipality',$d_munic); 

$d_stat = $results['solu_act'];
$f_stat = find_tabla_id('status_sol',$d_stat);


  if($area === '4' || $area === '24' || $area === '25'){
    if($results['us_are'] === $area){ 
      //OK
    }
    else{
      $session->msg('d','No es el Área que solicita la petición.');
      redirect('solicitud', false);}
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
        margin-top: 0px ;
        margin-bottom: 0px;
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


       <div class="body-head pull-right">
       <h1>Solicitud No: <?php echo remove_junk($results['id']);?></h1>
          <p>Fecha de Impresion:<?php echo date("d/m/Y  g:i a");?></p>
          <p>Impreso por: <?php echo remove_junk(ucfirst($user['name'])); ?> <?php echo remove_junk(ucfirst($user['ap_pat'])); ?></p>
       </div>


       
       <div class="body-head pull-left" class="page-break">
        <h3><img src=".\libs\images\rep\rc-logo-rep-3.png" alt="RGA" height="140" width="270"></h3>
      </div>
       <div class="panel-body">
       </div>
<table class="table">
<?php foreach ($f_tenc as $tenc): ?>
<td class="text-center" style="width: 20%;">
  <label class="control-label text-center">Origen:</label>
        <input readonly="readonly" disabled="true" type="text" class="text-center form-control" placeholder="Origen" maxlength="40" autocomplete="off" value="<?php echo remove_junk($tenc['name_tip']);?>" required>
</td>
<?php endforeach; ?>

<?php foreach ($f_tact as $tact): ?>
<td class="text-center" style="width: 20%;">
  <label class="control-label text-center">Tipo de Acta:</label>
        <input readonly="readonly" disabled="true" type="text" class="text-center form-control" placeholder="Tipo de Acta" maxlength="40" autocomplete="off" value="<?php echo remove_junk($tact['act_name']);?>" required>
</td>
<?php endforeach; ?>

<?php foreach ($f_acto as $acto): ?>
<td class="text-center" style="width: 25%;">
  <label class="control-label text-center">Tipo de Acto:</label>
        <input readonly="readonly" disabled="true" type="text" class="text-center form-control" placeholder="Tipo de Acto" maxlength="40" autocomplete="off" value="<?php echo remove_junk($acto['tip_toname']);?>" required>
</td>
<?php endforeach; ?>
</table>



<table class="table">
<?php foreach ($f_prio as $prio): ?>
<td class="text-center" style="width: 15%;">
  <label class="control-label text-center">Prioridad:</label>
        <input readonly="readonly" disabled="true" type="text" class="text-center form-control" placeholder="Prioridad" maxlength="40" autocomplete="off" value="<?php echo remove_junk($prio['prio_name']);?>" required>
</td>
<?php endforeach; ?>

<td class="text-center" style="width: 20%;">
<label for="fech-reg" class="control-label">Ingresado:</label>
<input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-reg" placeholder="Resuelto" maxlength="200" autocomplete="off" value="<?php echo read_date($results['first_mov']);?>">
</td>

<td class="text-center" style="width: 20%;">
<label class="control-label">Ingresado por:</label>
<?php foreach ($see_users as $see_user): ?>
        <input readonly="readonly" disabled="true" type="text" class="text-center form-control" placeholder="Usuario que Ingreso" maxlength="40" autocomplete="off" value="<?php echo remove_junk($see_user['name']);?> <?php echo remove_junk($see_user['ap_pat']);?>" required>
<?php endforeach; ?>
</td>

</table>




<?php if($results['tip_act'] === '1'): ?>
<table class="table">
 <tr>
  <td style="width: 10%;">
  <label class="control-label">Nombre de registrado</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results['nom_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label for="sa-apat" class="control-label">Apellido Paterno</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" name="sa-apat" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results['apepat_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label  class="control-label">Apellido Materno</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center"  placeholder="Apellido Materno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results['apemat_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label class="control-label">Fecha de Nacimiento</label>
  <input readonly="readonly" disabled="true" type="text" class="datepicker form-control text-center" placeholder="Fecha de Nacimiento" autocomplete="off" value="<?php echo read_dateofftime($results['fechnac_reg']);?>" required>
  </td>
 </tr>
 </table>

<?php elseif($results['tip_act'] === '2'): //Mostrar si es Divorcio?>
<table class="table">
 <tr>
  <td style="width: 10%;">
  <label class="control-label">Nombre del Fallecido</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results['nom_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label for="sa-apat" class="control-label">Apellido Paterno</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" name="sa-apat" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results['apepat_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label  class="control-label">Apellido Materno</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center"  placeholder="Apellido Materno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results['apemat_reg']);?>" required>
  </td>
 </tr>
 </table>

<?php elseif($results['tip_act'] === '3'): //Mostrar si es Matrimonio?>
  <table class="table">
 <tr>
  <td style="width: 10%;">
  <label class="control-label">Cónyuge 1</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results['nom_reg']);?> <?php echo remove_junk($results['apepat_reg']);?> <?php echo remove_junk($results['apemat_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label class="control-label">Cónyuge 2</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results['nom_reg2']);?> <?php echo remove_junk($results['apepat_reg2']);?> <?php echo remove_junk($results['apemat_reg2']);?>" required>
  </td>
 </tr>
 </table>

 <?php elseif($results['tip_act'] === '4'): //Mostrar si es Divorcio?>
<table class="table">
 <tr>
  <td style="width: 10%;">
  <label class="control-label">Divorciante 1</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results['nom_reg']);?> <?php echo remove_junk($results['apepat_reg']);?> <?php echo remove_junk($results['apemat_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label class="control-label">Divorciante 2</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results['nom_reg2']);?> <?php echo remove_junk($results['apepat_reg2']);?> <?php echo remove_junk($results['apemat_reg2']);?>" required>
  </td>
 </tr>
 </table>

<?php elseif($results['tip_act'] === '5'): //Mostrar si es Reconocimiento?>
<table class="table">
 <tr>
  <td style="width: 10%;">
  <label class="control-label">Nombre de Reconocido</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results['nom_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label for="sa-apat" class="control-label">Apellido Paterno</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" name="sa-apat" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results['apepat_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label  class="control-label">Apellido Materno</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center"  placeholder="Apellido Materno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results['apemat_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label class="control-label">Fecha de Nacimiento</label>
  <input readonly="readonly" disabled="true" type="text" class="datepicker form-control text-center" placeholder="Fecha de Nacimiento" autocomplete="off" value="<?php echo read_dateofftime($results['fechnac_reg']);?>" required>
  </td>
 </tr>
 </table>

<?php elseif($results['tip_act'] === '6'): //Mostrar si es Adoptado?>
<table class="table">
 <tr>
  <td style="width: 10%;">
  <label class="control-label">Nombre de Adoptado</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" placeholder="Nombre" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results['nom_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label for="sa-apat" class="control-label">Apellido Paterno</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center" name="sa-apat" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results['apepat_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label  class="control-label">Apellido Materno</label>
        <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control text-center"  placeholder="Apellido Materno" maxlength="40" autocomplete="off" value="<?php echo remove_junk($results['apemat_reg']);?>" required>
  </td>
  <td style="width: 10%;">
  <label class="control-label">Fecha de Nacimiento</label>
  <input readonly="readonly" disabled="true" type="text" class="datepicker form-control text-center" placeholder="Fecha de Nacimiento" autocomplete="off" value="<?php echo read_dateofftime($results['fechnac_reg']);?>" required>
  </td>
 </tr>
 </table>

<?php endif;?>

 <table class="table">

<tr>
<td style="width: 10%;">
  <label  class="control-label">No Acta</label>
  <input readonly="readonly" disabled="true" type="text" class="form-control text-center"  placeholder="No Acta" max="3000" autocomplete="off" value="<?php echo remove_junk($results['no_act']);?>" required>
  </td>
  <td style="width: 10%;">
  <label  class="control-label">Libro:</label>
  <input readonly="readonly" disabled="true" type="text" class="form-control text-center"  placeholder="Libro" max="200" autocomplete="off" value="<?php echo remove_junk($results['lib_act']);?>" required>
  </td>
  <td style="width: 10%;">
  <label  class="control-label">Fecha de Registro</label>
  <input readonly="readonly" disabled="true" type="text" class="datepicker form-control text-center"  placeholder="Fecha de Registro" autocomplete="off" value="<?php echo read_dateofftime($results['fechreg_act']);?>" required>
  </td>
</tr>
</table>


<table class="table ">


<tr>
  <td class="text-center" style="width: 10%;">
    <label class="control-label text-center">Año:</label>
    <input readonly="readonly" disabled="true" type="text" class="text-center form-control" placeholder="Año" max="2050" autocomplete="off" value="<?php echo remove_junk($results['anreg_act']);?>" required>
  </td>
  <td class="text-center" style="width: 10%;">
  <label class="control-label text-center">Oficialía:</label>
  <input readonly="readonly" disabled="true" type="text" class="text-center form-control" placeholder="Seleccionar Oficialía" max="3000" autocomplete="off" value="<?php echo remove_junk($results['ofi_act']);?>" required>
  </td>


<?php foreach ($f_munic as $munic): ?>
  <td class="text-center" style="width: 10%;">
    <label class="control-label text-center">Municipio:</label>
          <input readonly="readonly" disabled="true" type="text" class="text-center form-control" placeholder="Prioridad" maxlength="40" autocomplete="off" value="<?php echo remove_junk($munic['name']);?>" required>
  </td>
<?php endforeach; ?>


<td class="text-center" style="width: 10%;">
<label class="control-label text-center">CURP:</label>
    <input readonly="readonly" disabled="true" onKeyUp="this.value = this.value.toUpperCase();" type="text" class="text-center form-control" placeholder="Ingrese el CURP" maxlength="18" autocomplete="off" value="<?php echo remove_junk($results['curp_act']);?>" required>
</td>
</tr>
</table>

<table class="table ">
<tr><th class="text-center" style="width: 30%;">Detalle de Solicitud</th></tr>
<tr>
<td align = "center">
<textarea readonly="readonly" disabled="true" placeholder="Escriba el Detalle de la Solicitud" rows="2" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($results['rep_act']);?></textarea>
</td>
</tr>
</table>

<table class="table">
<tr><th class="text-center" style="width: 30%;">Respuesta:</th></tr>
<tr>
<td align = "center">
<textarea readonly="readonly" disabled="true" placeholder="Sin Respuesta" rows="2" cols="130" maxlength="300" autocomplete="off" required><?php echo remove_junk($results['det_sol_act']);?></textarea>
</td>
</tr>
</table>

<table class="table">
<td class="text-center" style="width: 15%;">
<label for="act-cade" class="control-label">Cadena:</label>
<input type="text" class="form-control text-center" name="act-cade" placeholder="Escriba la Cadena de SIDEA" autocomplete="off" value="<?php echo remove_junk($results['cad_act']);?>" required>
</td>

<td class="text-center" style="width: 10%;">
<label for="act-est" class="control-label">Seleccionar Estado:</label>
<select class="form-control text-center" name="act-est" required>
<option value="">Estado</option>
<?php  foreach ($all_eact as $eact): ?>
<option  value="<?php echo (int)$eact['id']; ?>" <?php if($results['solu_act'] === $eact['id']): echo "Selected"; endif; ?> >
<?php echo $eact['name_tipo'] ?></option>
<?php endforeach; ?>
</select>
</td>

<td class="text-center" style="width: 10%;">
<label for="fech-sol" class="control-label">Atendido el:</label>
<input readonly="readonly" disabled="true" type="text" class="text-center form-control text-center" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php echo read_date($results['fech_atend']);?>">
</td>

<?php if($user['user_level'] === '1'): ?>
<td class="text-center" style="width: 10%;">
<label for="fech-sol" class="control-label">Atendio:</label>
<?php foreach ($see_users2 as $see_user2): ?>
<input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php if (remove_junk(ucfirst($results['us_atend'])) === '0') echo 'No Atendido'; elseif(remove_junk(ucfirst($results['us_atend'])) <> '0') echo remove_junk($see_user2['name']);?>">
<?php endforeach; ?>
</td>

<?php elseif($user['user_level'] === '2'): ?>
<td class="text-center" style="width: 10%;">
<label for="fech-sol" class="control-label">Atendio:</label>
<?php foreach ($see_users2 as $see_user2): ?>
<input readonly="readonly" disabled="true" type="text" class="text-center form-control" name="fech-sol" placeholder="No Atendido" maxlength="200" autocomplete="off" value="<?php if (remove_junk(ucfirst($results['us_atend'])) === '0') echo 'No Atendido'; elseif(remove_junk(ucfirst($results['us_atend'])) <> '0') echo remove_junk($see_user2['name']);?>">
<?php endforeach; ?>
</td>

<?php elseif($user['user_level'] === '3'): ?>

<?php endif;?>
</table>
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
