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
 $results = find_report_fechuser($date1,$date2,'%');
 else:
 $session->msg("d", $errors);
 redirect('report_global_user.php', false);
 endif;
 } else {
 $session->msg("d", "Select dates");
 redirect('report_global_user.php', false);
 }
?>

<?php
  $c_inhuma_add     = count_by_inhuma_add_b($date1,$date2,'32_pro_ord_inu');
  $inhumation_o     = find_report_data_inhuma_open_print_b($date1,$date2);

  $c_inhuma_add = count_by_total($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_0 = count_by_type_0($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_0_1 = count_by_type_0_1($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_0_2 = count_by_type_0_2($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_0_3 = count_by_type_0_3($date1,$date2,'32_pro_ord_inu');

  $c_inhuma_1 = count_by_type_1($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_1_1 = count_by_type_1_1($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_1_2 = count_by_type_1_2($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_1_3 = count_by_type_1_3($date1,$date2,'32_pro_ord_inu');

  $c_inhuma_2 = count_by_type_2($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_2_1 = count_by_type_2_1($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_2_2 = count_by_type_2_2($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_2_3 = count_by_type_2_3($date1,$date2,'32_pro_ord_inu');

  $c_inhuma_3 = count_by_type_3($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_3_1 = count_by_type_3_1($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_3_2 = count_by_type_3_2($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_3_3 = count_by_type_3_3($date1,$date2,'32_pro_ord_inu');

  $c_inhuma_end = count_by_total_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_0_end = count_by_type_0_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_0_1_end = count_by_type_0_1_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_0_2_end = count_by_type_0_2_end($date1,$date2,'32_pro_ord_inu');

  $c_inhuma_1_end = count_by_type_1_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_1_1_end = count_by_type_1_1_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_1_2_end = count_by_type_1_2_end($date1,$date2,'32_pro_ord_inu');

  $c_inhuma_2_end = count_by_type_2_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_2_1_end = count_by_type_2_1_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_2_2_end = count_by_type_2_2_end($date1,$date2,'32_pro_ord_inu');

  $c_inhuma_3_end = count_by_type_3_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_3_1_end = count_by_type_3_1_end($date1,$date2,'32_pro_ord_inu');
  $c_inhuma_3_2_end = count_by_type_3_2_end($date1,$date2,'32_pro_ord_inu');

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
        margin-top: 20mm;
        margin-bottom: 20mm;
      }

      html,body{
      font-size: 12pt;
      font-family: "Branding SF Medium";
      -webkit-print-color-adjust: exact; 
      }
      .page-break 
      {
      /*page-break-before:always;*/
      width: 980px;}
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
  <h2>Reporte de <?php echo read_dateofftime($date1);?> a <?php echo read_dateofftime($date2);?></h2>
  <p>Fecha de Impresion:<?php echo date("d/m/Y  g:i a");?></p>
  <p>Impreso por: <?php echo remove_junk(ucfirst($user['name'])); ?></p>
  </div>
  <div class="sale-head-2 pull-left">
  <h1><img src=".\libs\images\rep\rc-logo-rep-3.png" alt="RGA"><img src=".\libs\images\rep\rc-logo-rep-2.png" alt="RGA" style="height:10px; width:10px;"></h1>
  </div>
  <div class="panel-body">
  </div>

  <?php if($c_inhuma_add['total'] === '0'): //Mostrar si hay Equipos Agregados?>
    <table class="table">
      <td style="width: 30%;">
        <h1>Sin datos que Mostrar</h1>
      </td>
    </table>
  <?php endif; //Equip?>
  <form enctype="multipart/form-data">
    <table style="width: 100%;" class="table table-bordered table-striped">
      <thead>
        <tr>
        <th class="text-center" style="width: 50%;"><h4>Total de Tramites Ingresadas<h4></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="text-center">
            <p class="form-view"><?php echo remove_junk($c_inhuma_add['total']);?></p>
          </td>
        </tr>
      </tbody>
    </table>



  <table style="width: 100%;" class="table table-bordered table-striped">
    <thead>
    </thead>
    <tbody>
      <tr>
        <?php if($c_inhuma_0['total'] <> '0'): //Sin Categoria?>
        <td class="text-center">
          <table style="width: 100%;" class="table table-striped">
            <thead>
            <tr>
            <th colspan="3" class="text-center" style="width: 50%;"><h4>Sin Categoria (Tramites Ingresados antes del 04/08/2023): <?php echo remove_junk($c_inhuma_0['total']);?><h4></th>
            </tr>
            </thead>
            <tbody>
            <tr>
              <?php if($c_inhuma_0_1['total'] <> '0'): //Muerte Fetal?>
              <td class="text-center">
                <table style="width: 100%;" class="table table-bordered">
                  <thead>
                  <tr>
                  <th class="text-center" style="width: 50%;"><h4>Muerte Fetal<h4></th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr>
                    <td class="text-center">
                      <p class="form-view"><?php echo remove_junk($c_inhuma_0_1['total']);?></p>
                    </td>
                  </tr>
                  </tbody>
                </table>
              </td>
              <?php endif; //Muerte Fetal?>

              <?php if($c_inhuma_0_2['total'] <> '0'): //Fallecimiento?>
              <td class="text-center">
                <table style="width: 100%;" class="table table-bordered">
                <thead>
                <tr>
                <th class="text-center" style="width: 50%;"><h4>Fallecimiento<h4></th>
                </tr>
                </thead>
                <tbody>
                <tr>
                  <td class="text-center">
                    <p class="form-view"><?php echo remove_junk($c_inhuma_0_2['total']);?></p>
                  </td>
                </tr>
                </tbody>
                </table>
              </td>
              <?php endif; //Fallecimiento?>

              <?php if($c_inhuma_0_3['total'] <> '0'): //Miembro Corporal?>
              <td class="text-center">
                <table style="width: 100%;" class="table table-bordered">
                  <thead>
                    <tr>
                    <th class="text-center" style="width: 50%;"><h4>Miembro Corporal<h4></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td class="text-center">
                        <p class="form-view"><?php echo remove_junk($c_inhuma_0_3['total']);?></p>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </td>
              <?php endif; //Miembro Corporal?>

            </tr>
            </tbody>
          </table>
        </td>
        <?php endif; //Sin Categoria?>

        <?php if($c_inhuma_1['total'] <> '0'): //Defuncion Proceso Normal?>
        <td class="text-center">
          <table style="width: 100%;" class="table table-striped">
            <thead>
              <tr>
              <th colspan="3" class="text-center" style="width: 50%;"><h4>Defuncion Proceso Normal: <?php echo remove_junk($c_inhuma_1['total']);?><h4></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <?php if($c_inhuma_1_1['total'] <> '0'): //Muerte Fetal?>
                <td class="text-center">
                  <table style="width: 100%;" class="table table-bordered">
                    <thead>
                    <tr>
                    <th class="text-center" style="width: 50%;"><h4>Muerte Fetal<h4></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td class="text-center">
                        <p class="form-view"><?php echo remove_junk($c_inhuma_1_1['total']);?></p>
                      </td>
                    </tr>
                    </tbody>
                  </table>
                </td>
                <?php endif; //Muerte Fetal?>

                <?php if($c_inhuma_1_2['total'] <> '0'): //Fallecimiento?>
                <td class="text-center">
                  <table style="width: 100%;" class="table table-bordered">
                    <thead>
                    <tr>
                    <th class="text-center" style="width: 50%;"><h4>Fallecimiento<h4></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td class="text-center">
                        <p class="form-view"><?php echo remove_junk($c_inhuma_1_2['total']);?></p>
                      </td>
                    </tr>
                    </tbody>
                  </table>
                </td>
                <?php endif; //Fallecimiento?>
                
                <?php if($c_inhuma_1_3['total'] <> '0'): //Miembro Corporal?>
                <td class="text-center">
                  <table style="width: 100%;" class="table table-bordered">
                    <thead>
                    <tr>
                    <th class="text-center" style="width: 50%;"><h4>Miembro Corporal<h4></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td class="text-center">
                        <p class="form-view"><?php echo remove_junk($c_inhuma_1_3['total']);?></p>
                      </td>
                    </tr>
                    </tbody>
                  </table>
                </td>
                <?php endif; //Miembro Corporal?>
              </tr>
            </tbody>
          </table>
        </td>
        <?php endif; //Defuncion Proceso Normal?>
      </tr>
    </tbody>
  </table>


  <table style="width: 100%;" class="table table-bordered table-striped">
    <thead>
    </thead>
    <tbody>
      <tr>
        <?php if($c_inhuma_2['total'] <> '0'): //Traslado Nacional e Internacional?>
        <td class="text-center">
          <table style="width: 100%;" class="table table-striped">
            <thead>
              <tr>
              <th colspan="3" class="text-center" style="width: 50%;"><h4>Traslado Nacional e Internacional: <?php echo remove_junk($c_inhuma_2['total']);?><h4></th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <?php if($c_inhuma_2_1['total'] <> '0'): //Muerte Fetal?>
                <td class="text-center">
                  <table style="width: 100%;" class="table table-bordered">
                    <thead>
                    <tr>
                    <th class="text-center" style="width: 50%;"><h4>Muerte Fetal<h4></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td class="text-center">
                        <p class="form-view"><?php echo remove_junk($c_inhuma_2_1['total']);?></p>
                      </td>
                    </tr>
                    </tbody>
                  </table>
                </td>
                <?php endif; //Muerte Fetal?>

                <?php if($c_inhuma_2_2['total'] <> '0'): //Fallecimiento?>
                <td class="text-center">
                  <table style="width: 100%;" class="table table-bordered">
                  <thead>
                  <tr>
                  <th class="text-center" style="width: 50%;"><h4>Fallecimiento<h4></th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr>
                    <td class="text-center">
                      <p class="form-view"><?php echo remove_junk($c_inhuma_2_2['total']);?></p>
                    </td>
                  </tr>
                  </tbody>
                  </table>
                </td>
                <?php endif; //Fallecimiento?>

                <?php if($c_inhuma_2_3['total'] <> '0'): //Miembro Corporal?>
                <td class="text-center">
                  <table style="width: 100%;" class="table table-bordered">
                    <thead>
                    <tr>
                    <th class="text-center" style="width: 50%;"><h4>Miembro Corporal<h4></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td class="text-center">
                        <p class="form-view"><?php echo remove_junk($c_inhuma_2_3['total']);?></p>
                      </td>
                    </tr>
                    </tbody>
                  </table>
                </td>
                <?php endif; //Miembro Corporal?>
              </tr>
            </tbody>
          </table>
        </td>
        <?php endif; //Traslado Nacional e Internacional?>

        <?php if($c_inhuma_3['total'] <> '0'): //CODE?>
        <td class="text-center">
          <table style="width: 100%;" class="table table-striped">
              <thead>
                <tr>
                <th colspan="3" class="text-center" style="width: 50%;"><h4>CODE: <?php echo remove_junk($c_inhuma_3['total']);?><h4></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <?php if($c_inhuma_3_1['total'] <> '0'): //Muerte Fetal?>
                  <td class="text-center">
                    <table style="width: 100%;" class="table table-bordered">
                      <thead>
                      <tr>
                      <th class="text-center" style="width: 50%;"><h4>Muerte Fetal<h4></th>
                      </tr>
                      </thead>
                      <tbody>
                      <tr>
                        <td class="text-center">
                          <p class="form-view"><?php echo remove_junk($c_inhuma_3_1['total']);?></p>
                        </td>
                      </tr>
                      </tbody>
                    </table>
                  </td>
                  <?php endif; //Muerte Fetal?>

                  <?php if($c_inhuma_3_2['total'] <> '0'): //Fallecimiento?>
                  <td class="text-center">
                    <table style="width: 100%;" class="table table-bordered">
                    <thead>
                    <tr>
                    <th class="text-center" style="width: 50%;"><h4>Fallecimiento<h4></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td class="text-center">
                        <p class="form-view"><?php echo remove_junk($c_inhuma_3_2['total']);?></p>
                      </td>
                    </tr>
                    </tbody>
                    </table>
                  </td>
                  <?php endif; //Fallecimiento?>

                  <?php if($c_inhuma_3_3['total'] <> '0'): //Miembro Corporal?>
                  <td class="text-center">
                    <table style="width: 100%;" class="table table-bordered">
                      <thead>
                      <tr>
                      <th class="text-center" style="width: 50%;"><h4>Miembro Corporal<h4></th>
                      </tr>
                      </thead>
                      <tbody>
                      <tr>
                        <td class="text-center">
                          <p class="form-view"><?php echo remove_junk($c_inhuma_3_3['total']);?></p>
                        </td>
                      </tr>
                      </tbody>
                    </table>
                  </td>
                  <?php endif; //Miembro Corporal?>
                </tr>
              </tbody>
          </table>
        </td>
        <?php endif; //CODE?>
      </tr>
    </tbody>
  </table>


    <?php if($c_inhuma_add ['total'] <> '0'): //Mostrar si hay Solicitudes?>
      <table style="width: 100%;" class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center" style="width: 50%;"><h4>Solicitudes Ingresadas:</h4></th>
          </tr>
        </thead>
        <tbody>
          <td class="text-center">
            <table class="table table-bordered table-striped" >
              <thead>
                <tr>
                  <th class="text-center">#</th>
                  <th class="text-center">Tramite:</th>
                  <th class="text-center">Nombre Ingresado:</th>
                  <th class="text-center">Nombre Difunto:</th>
                  <th class="text-center">Tipo Difunto:</th>
                  <th class="text-center">Certificado:</th>
                  <th class="text-center">Folio Formato:</th>
                  <th class="text-center">Tipo Lugar:</th>
                  <th class="text-center">Fecha de Ingreso:</th>
                </tr>
              </thead>
              <tbody>
                  <?php foreach ($inhumation_o as $inhum):?>
                  <tr>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> 
                    <?php 
                     if($inhum['pro_type_procedure'] === '0')
                     echo'<span class="label label-danger">Sin Tipo de Tramite</span>';
                      if($inhum['pro_type_procedure'] === '1')
                      echo'<span class="label label-danger">Defuncion Proceso Normal</span>';
                      if($inhum['pro_type_procedure'] === '2')
                      echo'<span class="label label-danger">Traslado Nacional e Internacional</span>';
                      if($inhum['pro_type_procedure'] === '3')
                      echo'<span class="label label-danger">CODE´s</span>';
                    ?>
                  </td>
                  <td class="text-center"><?php echo remove_junk($inhum['namereg']); ?></td>

                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($inhum['pro_death']) === '0')
                    echo'<span class="label label-danger">(N/A)</span>';
                    if (remove_junk($inhum['pro_death']) <> '0')
                    echo remove_junk($inhum['namedif']);
                    ?>
                  </td>

                  <td class="text-center"> 
                    <?php 
                    if (remove_junk($inhum['pro_death']) === '0')
                    echo'<span class="label label-danger">(N/A)</span>';
                    if (remove_junk($inhum['pro_death']) === '1')
                    echo'<span class="label label-danger">Muerte Fetal</span>';
                    if (remove_junk($inhum['pro_death']) === '2')
                    echo'<span class="label label-info">Fallecimiento</span>';
                    if (remove_junk($inhum['pro_death']) === '3')
                    echo'<span class="label label-info">Miembro Corporal</span>';
                    if (remove_junk($inhum['pro_death']) === '5')
                    echo'<span class="label label-info">Fallecimiento Nacional</span>';
                    if (remove_junk($inhum['pro_death']) === '6')
                    echo'<span class="label label-info">Fallecimiento Internacional</span>';
                    ?>
                  </td>
                  <td class="text-center"> <?php echo remove_junk($inhum['pro_cert']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($inhum['pro_folio']); ?></td>
                  <td class="text-center"> 
                    <?php if (remove_junk($inhum['pro_tip_mortuary']) === '1')
                    echo'<span class="label label-info">Panteón</span>';
                    if (remove_junk($inhum['pro_tip_mortuary']) === '2')
                    echo'<span class="label label-danger">Crematorio</span>';?>
                  </td>
                  <td class="text-center"> <?php echo read_date($inhum['first_mov']); ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </td>
        </tbody>
      </table>
    <?php endif; //Mostrar si hay Solicitudes?>
  </form>
</body>
</html>
<?php if(isset($db)) { $db->db_disconnect(); } ?>
