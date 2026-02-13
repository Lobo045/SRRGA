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
 $year         = date("Y");
 page_require_level(5);
?>

<?php
 if(isset($_POST['submit'])){
 $req_dates = array('start-date');
 validate_fields($req_dates);
 if(empty($errors)):
    $start_date = remove_junk($db->escape($_POST['start-date']));
    $end_date   = remove_junk($db->escape($_POST['end-date']));
    $date1      = date("Y-m-d", strtotime($start_date));
    $date2      = date("Y-m-d", strtotime($end_date));
    $date1      = $date1.' 00:00:00';
    $date2      = $date2.' 23:59:59';
 else:
 $session->msg("d", $errors);
 redirect('32-control_intern_inu', false);
 endif;
 } else {
 $session->msg("d", "Select dates");
 redirect('32-control_intern_inu', false);
 }
?>

<?php
  $results = table_d($date1,$date2);
  function table_d($date1,$date2)
  {
    global $db;
    $sql  =" SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',";
    $sql  .=" a.pro_death,a.pro_tip_mortuary,a.pro_cert,a.us_add,a.first_mov,a.last_mov,concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usadd',a.fetch_delivery,a.pro_turn,a.pro_section,a.pro_foja,a.pro_nacta,a.pro_sex,a.pro_ec,a.pro_code,a.pro_us_attend,a.attend_mov,a.pro_fol_int";
    $sql  .=" FROM 32_pro_ord_inu_2 a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.pro_mun";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.pro_solu";
    $sql  .=" WHERE (a.pro_solu IN ('4') AND a.active='1' AND a.attend_mov BETWEEN '{$date1}' AND '{$date2}')";
    $sql  .=" ORDER BY attend_mov ASC;";
    return find_by_sql($sql);
  }
?>

<!doctype html>
<html>

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <title><?php echo date("dmYgis");?></title>
  <style>
    @media print 
    {
      /* No Imprimir Encabezados o pie de Páginas */
      @page { 
        margin-top: 0; 
        margin-bottom: 0;
      }

      html,body{
        margin: 0;
        padding: 0;
      }

      .page-break{
        /*page-break-before:always;*/
        width: auto;
        margin: auto;
        width: 980px;
        margin: 0 auto;
      }

      .sale-head{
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
      border-bottom: 1px solid #212121;}

      .sale-head-2{
      margin: 40px 0;
      text-align: center;
      border-bottom: 0px solid #212121;}
    }

    .form-view {
    background-color: #cccccc;
    padding-top: 7px;
    padding-bottom: 7px;
    border-radius: 10px;
    margin-top: 0px;
    }

    div {
      border-radius: 5px;
    }

    img {
      vertical-align: middle;
      border: 0;
      height: 140px;
      width: 290px;
      float: left !important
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


    .sale-head,table.table thead tr th,table tbody tr td,table tfoot tr td{
    border: 1px solid #212121;}
    
    
    .sale-head h1,table thead tr th,table tfoot tr td{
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
        margin-top: 10px;
        margin-bottom: 10px:
      }
      /* Titulos en Body */
      table tr th{
        background: #e3e3e3 !important;
        print-color-adjust: exact;
      }
      table thead tr th{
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
      }
      .table-bordered > tbody > tr > td, .table-bordered > tbody > tr > th, .table-bordered > tfoot > tr > td, .table-bordered > tfoot > tr > th {
        border: 1px solid #8a8a8a;
      }
    /*------Table------*/
  </style>
</head>

<body onload="setTimeout('window.close()',501), setTimeout('window.print()',500)">
  <div class="page-break col-md-12">
  <div class="sale-head pull-right">

  <?php if(read_dateofftime($date1) === read_dateofftime($date2)): ?>
  <h2>Reporte de <?php echo read_dateofftime($date1);?></h2>
  <?php elseif(read_dateofftime($date1) <> read_dateofftime($date2)): ?>
  <h2>Reporte de <?php echo read_dateofftime($date1);?> a <?php echo read_dateofftime($date2);?></h2>
  <?php endif; ?>

  <p>Fecha de Impresion: <?php echo date("d/m/Y  g:i a");?></p>
  <p>Impreso por: <?php echo remove_junk(ucfirst($user['name'].' '.$user['ap_pat'].' '.$user['ap_mat'])); ?></p>
  </div>
  <div class="sale-head-2 pull-left">
  <h1><img src=".\libs\images\rep\rc-logo-rep-3.png" alt="RGA"><img src=".\libs\images\rep\rc-logo-rep-2.png" alt="RGA" style="height:10px; width:10px;"></h1>
  </div>
  <div class="panel-body">
  </div>

  <table class="table table-bordered table-striped" >
      <thead>
      <tr>
      <th class="text-center">#</th>
      <th class="text-center">Nombre Difunto:</th>
      <th class="text-center">Certificado:</th>
      <th class="text-center">Folio:</th>
      <th class="text-center">Foja:</th>
      <th class="text-center">Acta:</th>
      <?php if($vista === 'NO'): ?>
      <th class="text-center">Sexo:</th>
      <th class="text-center">CODE:</th>
      <?php endif; ?>
      <th class="text-center">U.Ingreso:</th>
      <th class="text-center">F.Ingreso:</th>
      <th class="text-center">U.Atiende:</th>
      <th class="text-center">F.Atiende:</th>
      </tr>
      </thead>
      <tbody>
          <?php foreach ($results as $inhum):?>
          <tr>
          <td class="text-center"><?php echo count_id();?></td>
          <td class="text-center"><?php echo remove_junk($inhum['namedif']);?></td>
          <td class="text-center"><?php echo remove_junk($inhum['pro_cert']);?></td>
          <td class="text-center"><?php echo remove_junk($inhum['pro_fol_int']);?></td>
          <td class="text-center"><?php echo remove_junk($inhum['pro_foja']);?></td>
          <td class="text-center"><?php echo remove_junk($inhum['pro_nacta']);?></td>
          <?php if($vista === 'NO'): ?>
          <td class="text-center">
          <?php if($inhum['pro_sex'] === '' || IS_NULL($inhum['pro_sex'])) echo "N/A";?>
          <?php if($inhum['pro_sex'] === '1') echo "Hombre"; ?>
          <?php if($inhum['pro_sex'] === '2') echo "Mujer"; ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['pro_code']);?></td>
          <?php endif; ?>
          <td class="text-center"><?php echo remove_junk($inhum['usadd']);?></td>
          <td class="text-center"><?php echo read_date($inhum['first_mov']); ?></td>
          <td class="text-center"><?php $user_act = find_table_n_foreach('users',$inhum['pro_us_attend']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
          <td class="text-center"><?php echo read_date($inhum['attend_mov']); ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      </table>

  </form>
</body>
</html>
<?php if(isset($db)) { $db->db_disconnect(); } ?>
