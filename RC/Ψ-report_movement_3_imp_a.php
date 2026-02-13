<?php
 require_once('includes/load.php');
 include_once('Ψ-a-data.php');


 $current_time = time(); 
 $user         = current_user();
 $page_title   = 'Reporte Archivo';
 $results      = '';
 $see_names    = find_name('2');
 $useradd      = $_SESSION["user_id"];
 $usfix        = remove_junk(ucfirst($user['id']));
 $uaenc        = remove_junk(ucfirst($user['user_enc']));
 $urank        = remove_junk(ucfirst($user['user_level']));
 $area         = remove_junk(ucfirst($user['user_dept']));
 $all_uscap    = find_alluserinsol('users');
 $year         = date("Y");
 page_require_level(9);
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
 redirect('Ψ-report_movement_3', false);
 endif;
 } else {
 $session->msg("d", "Select dates");
 redirect('Ψ-report_movement_3', false);
 }
?>

<?php 
 
 $see_users = find_nameuser($us_atend);
 $solactop = Ψ_report_mov_perday_3($date1,$date2,$us_atend);

?>

<!doctype html>
<html>

 <head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <title><?php echo date("dmYgis");?></title>
   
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
        margin-top: 70px ;
        margin-bottom: 40px;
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
   <div>
      <div class="body-head pull-right page-break">
        <h2>Reporte de <?php echo read_dateofftime($date1);?> a <?php echo read_dateofftime($date2);?></h2>
        <?php foreach ($see_users as $see_user): ?>
      <?php if($us_atend === '%'): ?>
        <h3>Registro de todos los usuarios</h3>
        <?php else: ?>
        <h3>Del Usuario: <?php echo remove_junk(ucfirst($see_user['name'])); ?> <?php echo remove_junk(ucfirst($see_user['ap_pat'])); ?> <?php echo remove_junk(ucfirst($see_user['ap_mat'])); ?></h3>
        <?php endif; ?>
        <?php endforeach; ?>
        <p>Fecha de Impresion: <?php echo date("d/m/Y  g:i a");?></p>
        <p>Impreso por: <?php echo remove_junk(ucfirst($user['name'])); ?></p>
      </div>
        
      <div class="body-head pull-left" class="page-break">
        <h3><img src=".\libs\images\rep\rc-logo-rep-3.png" alt="RGA" height="140" width="270"></h3>
      </div>

    <div style="page-break-2">
      <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th class="text-center" style="width: 100%;"><h4>Registro de archivos por duplicidad Atendidos.</h4></th>
        </tr>
      </thead>
      </table>

      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Tipo de Acta:</th>
            <th class="text-center">Nombre:</th>
            <th class="text-center">Detalle:</th>
            <th class="text-center">Fecha:</th>
            <th class="text-center">Atendio:</th>
            <th class="text-center">Resolución:</th>
          </tr>
        </thead>
        <tbody>
            <?php foreach ($solactop as $reqsol):?>
            <tr>
              <td class="text-center"><?php echo count_id();?></td>
              <td class="text-center"><?php $type_act = find_table_n_foreach('tip_act',decri_d_form($reqsol['tip_act'])); ?><span style="background-color: <?php echo remove_junk($type_act['color_type']); ?>;" class="label"><?php echo remove_junk($type_act['act_name']); ?></span></td>
              <td class="text-center"><?php echo decri_d_form(remove_junk($reqsol['nom_reg'])); ?> <?php echo decri_d_form(remove_junk($reqsol['apepat_reg'])); ?> <?php echo decri_d_form(remove_junk($reqsol['apemat_reg'])); ?></td>
                <?php if(decri_d_form(remove_junk($reqsol['cad_select'])) === '1'):?>
                  <td class="text-center">Debe Prevalecer la cadena <?php echo decri_d_form(remove_junk($reqsol['cad_01'])); ?> y dar de baja la cadena <?php echo decri_d_form(remove_junk($reqsol['cad_02'])); ?></td>
                <?php elseif(decri_d_form(remove_junk($reqsol['cad_select'])) === '2'):?>
                  <td class="text-center">Debe Prevalecer la cadena <?php echo decri_d_form(remove_junk($reqsol['cad_02'])); ?> y dar de baja la cadena <?php echo decri_d_form(remove_junk($reqsol['cad_01'])); ?></td>
                <?php elseif(empty(decri_d_form(remove_junk($reqsol['cad_select'])))):?>
                  <td class="text-center">No Procede</td>
                <?php endif;?>
              <td class="text-center"> <?php echo read_date($reqsol['first_mov']); ?></td>
              <td class="text-center"><?php $user_act = find_table_n_foreach('users',$reqsol['us_add']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
              <td class="text-center"><?php $type_act = find_table_n_foreach('status_sol',$reqsol['solu_act']); ?><span class="label <?php echo remove_junk($type_act['label_type']); ?>"><?php echo remove_junk($type_act['name_tipo']); ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
      </table>
    </div>

  </div>
</body>


<?php
 endif;
?>

</html>
<?php if(isset($db)) { $db->db_disconnect(); } ?>
