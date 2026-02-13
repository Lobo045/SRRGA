<?php
require_once('includes/load.php');
date_default_timezone_set('America/Monterrey');
$current_time = time(); 
$user = current_user();
$page_title = 'Impresion Equipo';
$results = find_by_idequip('products',(int)$_GET['id']);
$find_mod_one = find_tabla_id('model',(int)$results['pro_mod']);
$find_mark_one = find_tabla_id('mark',(int)$results['pro_mark']);
$find_type_one = find_tabla_id('categories',(int)$results['categorie_id']);
$find_status_one = find_tabla_id_view('status',(int)$results['pro_stat']);
$find_assign_one = find_tabla_id('users',(int)$results['pro_asign']);
$find_place = find_tabla_id('places',(int)$results['pla_sub']);
$model = remove_junk($results['pro_mod']);
$modelpro = find_image($model);
$see_names = find_name('2');
$usfix = remove_junk(ucfirst($user['id']));
$uaenc = remove_junk(ucfirst($user['user_enc']));
$urank = remove_junk(ucfirst($user['user_level']));
$area  = remove_junk(ucfirst($user['user_dept']));
$all_munact = find_allactive('municipality');
$all_user = find_allactive('users');
$useradd = $_SESSION["user_id"];
$urank = remove_junk(ucfirst($user['user_level']));
$area  = remove_junk(ucfirst($user['user_dept']));
$usname = remove_junk(ucfirst($results['us_add']));
$usmod = remove_junk(ucfirst($results['us_mod']));
$usmod = find_nameuser($usmod);
$usassign = find_nameuser($results['pro_asign']);
$see_users = find_nameuser($usname);
page_require_level(9);
?>

<?php  
$d_tenc = $results['tip_enc'];
$f_tenc = find_tabla_id('tip_enc',$d_tenc); 

$d_tact = $results['tip_act'];
$f_tact = find_tabla_id('tip_act',$d_tact); 

$d_munic = $results['mun_act'];
$f_munic = find_tabla_id('municipality',$d_munic); 

$d_stat = $results['solu_act'];
$f_stat = find_tabla_id('status_sol',$d_stat); 
?>

<!doctype html>
<html lang="en-US">
 <head>
   <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
   <title><?php echo date("dmYgis");?></title>

   
<style>
  @media print{
    html,body{
      font-size: 10pt;
      margin: 0;
      padding: 0;
    } 

    .sale-head, table.table thead tr th, table tbody tr td, table tfoot tr td {
      font-size: 8pt;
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
    font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    font-weight: 400;
    overflow-x: hidden;
    overflow-y: auto;
    height: 100%;
    width: 100%;
    font-size: 15px;
    line-height: 1.5;
  }

  .img-logo {
    vertical-align: middle;
    border: 0;
    height: 160px;
    width: 300px;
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

  .form-control[disabled], fieldset[disabled] .form-control {
    cursor: not-allowed;
  }

  .form-control[disabled], .form-control[readonly], fieldset[disabled] .form-control {
    background-color: #eee;
    opacity: 1;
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

  .text-center {
    text-align: center;
    font-size: 14px;
    font-weight: 700;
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

  .h1, .h2, .h3, h1, h2, h3{
    margin-top: 20px;
    margin-bottom: 10px;
  }

  .h4, .h5, .h6, h4, h5, h6 {
    margin-top: 10px;
    margin-bottom: 10px;
  }

  .h1, .h2, .h3, .h4, .h5, .h6, h1, h2, h3, h4, h5, h6 {
    font-family: inherit;
    font-weight: 500;
    line-height: 1.1;
    color: inherit;
  }

  .h3, h3 {
    font-size: 24px;
  }

  .h4, h4 {
    font-size: 18px;
  }

  h2, h3 {
    page-break-after: avoid;
  }

  .col-lg-1, .col-lg-10, .col-lg-11, .col-lg-12, .col-lg-2, .col-lg-3, .col-lg-4, .col-lg-5, .col-lg-6, .col-lg-7, .col-lg-8, .col-lg-9, .col-md-1, .col-md-10, .col-md-11, .col-md-12, .col-md-2, .col-md-3, .col-md-4, .col-md-5, .col-md-6, .col-md-7, .col-md-8, .col-md-9, .col-sm-1, .col-sm-10, .col-sm-11, .col-sm-12, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-xs-1, .col-xs-10, .col-xs-11, .col-xs-12, .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-7, .col-xs-8, .col-xs-9 {
    position: relative;
    min-height: 1px;
    padding-right: 15px;
    padding-left: 15px;
  }

  .form-view {
    background-color: #eae8e8 !important; 
    padding-top: 7px;
    padding-bottom: 7px;
    border-radius: 10px;
    margin-top: 0px;
    print-color-adjust: exact;
  }

  .page-break{
    width: 980px;
    margin: 0 auto;
  }

  .sale-head {
    margin: 40px 0;
    text-align: center;
    padding-left: 10px;
    padding-right: 10px;
  }

    .sale-head h1,.sale-head strong{
    padding: 10px 20px;
    display: block;}
    .sale-head h1{
    margin: 0;
    border-bottom: 0px solid #212121;}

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
    border-spacing:0;
    margin-left: auto;
    margin-right: auto;
    margin-top: 20px;
    max-width: 100%;
    width: 100%;
    border: 0px solid #848383;
    margin-top: 10px;
  }
  .table .table{
    background-color:#fff
  }

  table tr th{
    background: #e3e3e3 !important;
    print-color-adjust: exact;
  }

   .table>tbody>tr>td,.table>tbody>tr>th,.table>tfoot>tr>td,.table>tfoot>tr>th,.table>thead>tr>td,.table>thead>tr>th
  { padding-left: 3px;
    padding-right: 3px;
    padding-top: 3px;
    padding-bottom: 3px;}
   .table>thead:first-child>tr:first-child>th{
   font-size: 9pt;
   border-top: 0px solid #000;}
   table thead tr th {
   text-align: center;
   border: 0px solid #ededed;}
   table tbody tr td{
   vertical-align: middle;
   text-align: center;}
   .sale-head,table.table thead tr th,table tbody tr td,table tfoot tr td{
   font-size: 8pt;
   border: 1px solid #646464;
  }

   .sale-head h1,table thead tr th,table tfoot tr td{
   background-color: #f8f8f8;}
   tfoot{
   color:#000;
   text-transform: uppercase;
   font-weight: 500;}
   .text-center
  {
    text-align:center;
    font-size: 11px;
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
</style>

</head>

<body onload="setTimeout('window.close()',501), setTimeout('window.print()',500)">
  <?php if($results): ?>
    <div class="page-break col-md-12">
       <div class="sale-head pull-right">
       <h3>C.B: <?php echo remove_junk($results['pro_code']);?></h3>
       <h4>C.I: <?php echo remove_junk($results['pro_code_int']);?></h4>
        <?php foreach ($usassign as $see_user): ?>
        <h4>Asignado: <?php echo remove_junk(ucfirst($see_user['name'])); ?> <?php echo remove_junk(ucfirst($see_user['ap_pat'])); ?> <?php echo remove_junk(ucfirst($see_user['ap_mat'])); ?></h4>
        <?php endforeach; ?>
        <h4>Estado del Equipo: 
        <?php  foreach ($find_status_one as $sta): ?>
        <?php echo remove_junk($sta['name_sta']);?>
        <?php endforeach; ?>
        </h4>   

          <p>Fecha de Impresion:<?php echo date("d/m/Y  g:i a");?></p>
          <p>Impreso por: <?php echo remove_junk(ucfirst($user['name'])); ?> <?php echo remove_junk(ucfirst($user['ap_pat'])); ?> <?php echo remove_junk(ucfirst($user['ap_mat'])); ?> <?php echo remove_junk(ucfirst($user['ap_pat'])); ?></p>
       </div>

      <div class="sale-head pull-left">
      <h1><img class="img-logo" src=".\libs\images\rep\rc-logo-rep-1.png" alt="RGA"><img class="img-logo" src=".\libs\images\rep\rc-logo-rep-2.png" alt="RGA" style="height:100px; width:100px;"></h1>
      </div>


       <div class="panel-body">
       </div>

<table class="table">
<tr>
<th class="text-center" style="width: 100%;"><h4>Registro de Equipo.</h4></th>
</tr>
<td>

<table class="table">
  <td class="text-center" style="width: 20%;">
    <label for="fech-reg" class="control-label">Ingresado:</label>
    <p class="form-view"><?php echo read_date($results['first_mov']);?></p>
  </td>

  <td class="text-center" style="width: 20%;">
    <label class="control-label">Ingresado por:</label>
    <?php foreach ($see_users as $see_user): ?>
    <p class="form-view"><?php echo remove_junk($see_user['name']);?> <?php echo remove_junk($see_user['ap_pat']);?></p>
    <?php endforeach; ?>
  </td>
</table>

<table class="table">
 <tr>
  <td style="width: 5%;">
  <label class="control-label">Codigo de Barras:</label>
    <p class="form-view"><?php echo remove_junk($results['pro_code']);?></p>
  </td>
  <td style="width: 10%;">
  <label class="control-label">Tipo de Equipo:</label>
    <?php  foreach ($find_type_one as $typ): ?>
      <p class="form-view"><?php echo remove_junk($typ['name_cat']);?></p>
    <?php endforeach; ?>
  </td>

  <td class="text-center" style="width: 15%;">
    <label for="Asignado">Asignado:</label>
    <?php  foreach ($find_assign_one as $aig): ?>
      <p class="form-view"><?php echo remove_junk($aig['name']);?> <?php echo remove_junk($aig['ap_pat']); ?> <?php echo remove_junk($aig['ap_mat']);?></p>
    <?php endforeach; ?>
  </td>

  <td class="text-center" style="width: 10%;">
    <label for="Area">Area:</label>
    <?php foreach ($find_assign_one as $asi): ?>
    <?php $find_area_one = find_tabla_id('user_area',(int)$asi['user_dept']);?>
    <?php foreach ($find_area_one as $are): ?>
      <p class="form-view"><?php echo remove_junk($are['area_name']);?></p>
    <?php endforeach; ?>
    <?php endforeach; ?>
  </td>
 </tr>
</table>

<table class="table">
  <tr>
    <td class="text-center" style="width: 25%;">
      <label for="ubic">Ubicacion:</label>
      <?php foreach ($find_place as $fpla): ?>
        <p class="form-view"><?php echo remove_junk($fpla['place']);?></p>
      <?php endforeach; ?>
    </td>
    <td class="text-center" style="width: 20%;">
      <label for="Mark">Marca:</label>
      <?php  foreach ($find_mark_one as $mar): ?>
        <p class="form-view"><?php echo remove_junk($mar['name_mark']);?></p>
      <?php endforeach; ?>
    </td>

    <td class="text-center" style="width: 20%;">
      <label for="Model">Modelo:</label>
      <?php  foreach ($find_mod_one as $mod): ?>
        <p class="form-view"><?php echo remove_junk($mod['name_mod']);?></p>
      <?php endforeach; ?>
    </td>

    <td class="text-center" style="width: 20%;">
    <label for="view-serial">N/S:</label>
      <p class="form-view"><?php echo remove_junk($results['pro_ser']);?></p>
    </td>
  </tr>
</table>

<table class="table ">
  <tr><th class="text-center" style="width: 30%;">Detalle del Equipo</th></tr>
  <tr>
  <td align = "center">
  <textarea readonly="readonly" disabled="true" placeholder="Sin Descripción" rows="2" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($results['pro_des']);?></textarea>
  </td>
  </tr>
</table>

</td>
</table>


<table class="table">
<tr>
<th class="text-center" style="width: 100%;"><h4>Imagen.</h4></th>
</tr>
<td class="text-center" style="width: 10%;">
  <table class="table">
    <td class="text-center" style="width: 10%;">
    <?php foreach ($modelpro as $pro):?>
    <?php if($pro['media_id'] === '0'): ?>
    <img src="uploads/models/no_image.jpg"  width="250" height="250">
    <?php else: ?>
    <img src="uploads/models/<?php echo ($pro['file_name']); ?>" width="250" height="250">
    <?php endif; ?>
    <?php endforeach; ?>
    </td>
  </table>
</td>
</table>

<table class="table">
<tr>
<th class="text-center" style="width: 100%;"><h4>Edición.</h4></th>
</tr>

<td>
<table class="table">
  <td class="text-center" style="width: 30%;">
  <label for="fech-sol" class="control-label">Fecha Modificacion:</label>
  <p class="form-view"><?php echo read_date($results['last_mov']);?></p>
</td>
<td class="text-center" style="width: 30%;">
  <label class="control-label">Modificado por:</label>
  <?php foreach ($usmod as $modus): ?>
    <p class="form-view"><?php echo remove_junk($modus['name']);?> <?php echo remove_junk($modus['ap_pat']);?></p>
  <?php endforeach; ?>
  </td>
</table>
</td>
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
