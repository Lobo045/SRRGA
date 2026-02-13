<?php
  require_once('includes/load.php');
  date_default_timezone_set('America/Monterrey');
  page_require_level(9);
  $current_time     = time(); 
  $user             = current_user();
  $page_title       = 'Solicitud';
  $data_id          = $_GET['data'];
  $id_decry         = spec_cha_d($data_id);
  $results          = find_by_idact('p_archive',$id_decry);
  $see_names        = find_name('2');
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
?>

<!doctype html>
<html lang="en-US">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <title><?php echo date("dmYgis");?></title>
  <style>
    @media print 
    {
      html{
        font-family: sans-serif;
      }
      html,body{
        font-size: 15pt;
        margin-top: 40px;
        padding: 0px;
        font-family: sans-serif;
      }
      .page-break{
        /*page-break-before:always;*/
        width: auto;
        margin: auto;
      }
      /* No Imprimir Encabezados o pie de Páginas */
      @page{ 
        margin-top: 0; 
        margin-bottom: 0;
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
      margin: 0;
    }
    p{
      margin: 05px;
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
      margin: 0px 0;
      text-align: center;
      border-bottom: 0px solid #212121;
    }
    .sale-head h1,.sale-head strong{
      padding: 01px 05px;
      display: block;
    }
    .sale-head h1{
      margin: 0;
      border-bottom: 0px solid #212121;
    }
    table tr th{
      border-top: 1px solid #212121;
      border-left: 1px solid #212121;
      border-right: 1px solid #212121;
      background: rgb(162, 162, 162);
      print-color-adjust: exact;
    }
    table.Info tr th,table.Info tr:first-child td{
      border-top: 0px solid #bbb;
    }
    /* top-left border-radius */
    table tr:first-child th:first-child,table.Info tr:first-child td:first-child{
      border-top-left-radius: 10px;
    }
    /* top-right border-radius */
    table tr:first-child th:last-child,table.Info tr:first-child td:last-child {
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
      /*padding-top: 3px;
      padding-bottom: 3px;*/
    }
    .table>thead:first-child>tr:first-child>th{
      font-size: 16pt;
      border-top: 1px solid #000;
    }
    table thead tr th {
      text-align: center;
      border: 1px solid #ededed;
    }
    table tbody tr td{
      vertical-align: middle;
      text-align: center;
    }
    .sale-head,table.table thead tr th,table tbody tr td,table tfoot tr td{
      font-size: 15pt;
      border: 0px solid #212121;
    }
    .sale-head h1,table thead tr th,table tfoot tr td{
      background-color: #f8f8f8;
    }
    tfoot{
      color:#000;
      text-transform: uppercase;
      font-weight: 500;
    }
    .text-center{
      text-align:center;
      font-size: 17px;
      font-weight: 700;
    }
    label{
      display: inline-block;
      max-width: 100%;
      margin-bottom: 5px;
      font-weight: 700;
    }
    .panel-body{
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
      margin-top: 05px;
      margin-bottom: 05px;
    }
    .label-table{
      font-size: 15pt !important;
    }
    .text-justify{
      text-align: justify;
    }
  </style>
</head>
<body onload="setTimeout('window.close()',501), setTimeout('window.print()',500)">

  <?php if($results): ?>
    <div class="page-break col-md-12">
      <div class="sale-head pull-right">
        <h1>Solicitud Archivo</h1>
        <p>Imprime: <?php echo remove_junk(ucfirst($user['name'])); ?> <?php echo remove_junk(ucfirst($user['ap_pat']));?> <?php echo remove_junk(ucfirst($user['ap_mat']));?></u></p>
        <p>Fecha de Impresion: <?php echo date("d/m/Y  g:i a");?></u></p>
      </div>
      <div class="sale-head pull-left">
        <h1>
        <img src=".\libs\images\rep\rc-logo-rep-3.png" alt="RGA" height="150" width="300">
        </h1>
      </div>
    </div>

  <div class="page-break col-md-12"><?php //<div class="panel-body">?>
    <div class="div-contents"><?php //Pie Pagina?>
      <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
          <p>Hoja de Solicitud a archivo.</u></p> 
        </td>
      </tr>
      </table>
    </div ><?php //Pie Pagina?>


    <div class="div-contents">
      <table class="table">
      <tr><th class="text-center"><h3>Datos Solicitados:</h3></th></tr>
      </table>
      </tr>
      </table>



      <table class="table">
      <td class="text-center-ar" style="width: 10%;">
        <label class="control-label">No. Solicitud:</label>
        <p class="form-view"><u><?php echo remove_junk($results['id']);?></u></p>
      </td>
      <?php foreach ($f_tenc as $tenc): ?>
        <td class="text-center-ar" style="width: 20%;">
        <label class="control-label text-center-ar">Origen:</label>
        <p class="form-view"><u><?php echo remove_junk($tenc['name_tip']);?></u></p>
        </td>
      <?php endforeach; ?>

      <?php foreach ($f_tact as $tact): ?>
        <td class="text-center-ar" style="width: 20%;">
        <label class="control-label text-center-ar">Tipo de Acta:</label>
        <p class="form-view"><u><?php echo remove_junk($tact['act_name']);?></u></p>
        </td>
      <?php endforeach; ?>

      <?php foreach ($f_acto as $acto): ?>
        <td class="text-center-ar" style="width: 25%;">
        <label class="control-label text-center-ar">Tipo de Acto:</label>
        <p class="form-view"><u><?php echo remove_junk($acto['tip_toname']);?></u></p>
        </td>
      <?php endforeach; ?>
    </table>

    <table class="table">
      <td class="text-center-ar" style="width: 10%;">
        <label for="fech-reg" class="control-label">Fecha Solicitado:</label>
        <p class="form-view"><u><?php echo read_date($results['a_first_mov']);?></u></p>
      </td>
      <td class="text-center-ar" style="width: 10%;">
      <label class="control-label">Solicitado:</label>
          <p class="form-view"><u><?php $a_see_users_2 = find_nameuser($results['a_us_add']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?></u></p>
        </td>
        <td class="text-center-ar" style="width: 10%;">
          <label class="control-label">Departamento:</label> 
          <p class="form-view"><u><?php $a_see_depto_2 = find_namearea($results['a_us_are']); foreach ($a_see_depto_2 as $asd2): echo remove_junk($asd2['area_name']); endforeach;?></u></p>
        </td>
      </td>
    </table>

    <table class="table">
      <tr><th class="text-center-ar" style="width: 100%;">Detalle de Acta</th></tr>
    </table>

    <table class="table">
      <?php if($results['tip_act'] === '1'):?>
        <tr>
          <td class="text-center-ar" style="width: 10%;">
            <label class="control-label">Nombre de registrado</label>
            <p class="form-view"><u><?php echo remove_junk($results['nom_reg']);?> <?php echo remove_junk($results['apepat_reg']);?> <?php echo remove_junk($results['apemat_reg']);?></u></p>
          </td>
          
          <td class="text-center-ar" style="width: 10%;">
            <label class="control-label">Fecha de Nacimiento</label>
            <p class="form-view"><u><?php echo read_dateofftime($results['fechnac_reg']);?></u></p>
          </td>
        </tr>

      <?php elseif($results['tip_act'] === '2'):?>
        <tr>
          <td class="text-center-ar" style="width: 10%;">
            <label class="control-label">Nombre del Difunto</label>
            <p class="form-view"><u><?php echo remove_junk($results['nom_reg']);?> <?php echo remove_junk($results['apepat_reg']);?> <?php echo remove_junk($results['apemat_reg']);?></u></p>
          </td>
        </tr>
        <?php elseif($results['tip_act'] === '3'): ?>
          <tr>
            <td class="text-center-ar" style="width: 10%;">
              <label class="control-label">Nombre de Conyugue 1</label>
              <p class="form-view"><u><?php echo remove_junk($results['nom_reg']);?> <?php echo remove_junk($results['apepat_reg']);?> <?php echo remove_junk($results['apemat_reg']);?></u></p>
            </td>
            <td class="text-center-ar" style="width: 10%;">
              <label class="control-label">Nombre de Conyugue 2</label>
              <p class="form-view"><u><?php echo remove_junk($results['nom_reg2']);?> <?php echo remove_junk($results['apepat_reg2']);?> <?php echo remove_junk($results['apemat_reg2']);?></u></p>
            </td>
          </tr>

        <?php elseif($results['tip_act'] === '4'): ?>
          <tr>
            <td class="text-center-ar" style="width: 10%;">
              <label class="control-label">Nombre de Conyugue 1</label>
              <p class="form-view"><u><?php echo remove_junk($results['nom_reg']);?> <?php echo remove_junk($results['apepat_reg']);?> <?php echo remove_junk($results['apemat_reg']);?></u></p>
            </td>
            <td class="text-center-ar" style="width: 10%;">
              <label class="control-label">Nombre de Conyugue 2</label>
              <p class="form-view"><u><?php echo remove_junk($results['nom_reg2']);?> <?php echo remove_junk($results['apepat_reg2']);?> <?php echo remove_junk($results['apemat_reg2']);?></u></p>
            </td>
          </tr>
      <?php endif;?>
    </table>

    <table class="table">
      <tr>
        <td class="text-center-ar" style="width: 5%;">
          <label  class="control-label">No Acta</label>
          <p class="form-view"><u><?php echo remove_junk($results['no_act']);?></u></p>
        </td>
        <td class="text-center-ar" style="width: 5%;">
          <label  class="control-label">Libro:</label>
          <p class="form-view"><u><?php echo remove_junk($results['lib_act']);?></u></p>
        </td>
        <td class="text-center-ar" style="width: 10%;">
          <label  class="control-label">Fecha de Registro</label>
          <p class="form-view"><u><?php echo read_dateofftime($results['fechreg_act']);?></u></p>
        </td>

        <td class="text-center-ar" style="width: 5%;">
          <label class="control-label">Año de Registro</label>
          <p class="form-view"><u><?php echo remove_junk($results['anreg_act']);?></u></p>
        </td>
        <td class="text-center-ar" style="width: 5%;">
          <label class="control-label">Oficialía</label>
          <p class="form-view"><u><?php echo remove_junk($results['ofi_act']);?></u></p>
        </td>

        <?php foreach ($f_munic as $munic): ?>
          <td class="text-center-ar" style="width: 10%;">
          <label class="control-label text-center-ar">Municipio de Registro:</label>
          <p class="form-view"><u><?php echo remove_junk($munic['name']);?></u></p>
          </td>
        <?php endforeach; ?>
      </tr>
    </table>

    <table class="table">
      <tr><th class="text-center-ar-ar" style="width: 30%;">Solicitud:</th></tr>
      <tr>
      <td align = "center">
        <p class="form-view"><u><?php if(empty(read_date($results['a_det_req']))) echo 'Sin Observaciones'; else echo remove_junk($results['a_det_req']);?></u></p>
      </td>
      </tr>
    </table>

  <?php else:
    $session->msg("d", "No se encontraron Datos. ");
    redirect('Ψ-requests', false);
  endif;?>
</body>
</html>
<?php if(isset($db)) { $db->db_disconnect(); } ?>
