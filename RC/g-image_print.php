<?php
  require_once('includes/load.php');
  $current_time = time(); 
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $page_title = 'Boleta';
  $id = $_GET['data'];
  $id_decry = spec_cha_d($id);
  $results =	$db->query("SELECT * FROM g_table WHERE id='$id_decry'");
  foreach ($results as $doc_sub_reply){include_once('g-a-data.php');}
  page_require_level(9);
?>

<!doctype html>
<html lang="en-US">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <title>Impresión de Boleta<?php //echo date("dmYgis");?></title>
  <link href="uploads/img/LogoR.png" rel="icon" type="image/png" />
  <script type="text/javascript" src="libs/js/qrious.js"></script>
  <style>
    @font-face 
    {
      font-family: 'Branding SF Medium';
      src: url('libs/css/front/BSFM/Branding-SF-Medium.ttf') format('truetype');
    }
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
          font-family: "Branding SF Medium";
        }
        .page-break{
          page-break-before: always;   
          width: auto;
          margin: auto;
          width: 980px;
          margin: 0 auto;
        }
        .border{
          border: 1px solid black;
          border-collapse: collapse;
          line-height: 0.5 !important;
          padding-top: 10px !important;
        }
      }
      

      .img-1 {
        height: 90px;
        width: 180px;
      }

      .img-3 {
        height: 140px;
        width: 120px;
        margin-top: -15px;
        margin-bottom: -40px;
      }

      .img-s {
        height: 150px;
        width: 150px;
      }

      .img-sello-1 {
        height: 190px;
        width: 190px;
      }

      .img-firma-1 {
        height: 70px;
        width: 250px;
      }

      .img-sello-2 {
        height: 240px;
        width: 190px;
      }

      .img-QR {
        height: 200px;
        width: 200px;
        display: block;
        margin-left: auto;
        margin-right: auto;
      }

      .img-qrl {
        height: 120px;
        width: 120px;
      }

      .head {
        top: 5%;
        width: 100%;
        padding-bottom: 140px;
        position: absolute;
      }

      .QRL {
        top: 14%;
        width: 100%;
        padding-left: 28px;
        position: absolute;
      }

      .pull-left {
        float: left !important;
      }

      .pull-right {
        float: right !important;
      }
      .h1, h1 {
        font-size: 36px;
      }
      .h1, .h2, .h3, .h4, .h5, .h6, h1, h2, h3, h4, h5, h6 {
        font-family: inherit;
        font-weight: 500;
        line-height: 1.0;
        color: inherit;
      }
      .text-center{
        text-align:center;
      }
      .text-justify{
        text-align: justify;
        line-height: 1.4;
      }
      .text-left
      {
        text-align: left;
        line-height: 1.6;
      }
      .title {
        top: 100px;
        width: 100%;
        position: absolute;
        font-size: 20pt;
        padding-left: 25%;
      }
      .Folio {
        top: 70px;
        padding-left: 27px;
        width: 95%;
        /*position: absolute;*/
        font-size: 15pt;
        text-align: justify;
        line-height: 0.2;
      }
      .body-1 {
        top: 130px;
        padding-left: 27px;
        width: 95%;
        /*position: absolute;*/
        font-size: 15pt;
        text-align: justify;
        line-height: 0.2;
      }

      .body-2 {
        /*top: 1700px;*/
        padding-top: 100px;
        padding-left: 27px;
        width: 95%;
        /*position: absolute;*/
        font-size: 15pt;
        text-align: justify;
        line-height: 0.2;
      }

      .signature-1 {
        top: 750px;
        width: 100%;
        position: absolute;
        font-size: 11pt;
        line-height: 0.2;
      }
      .signature-2 {
        top: 720px;
        width: 100%;
        position: absolute;
        font-size: 11pt;
        line-height: 0.8 !important;
      }
      .firma-usuario {
        top: 610px;
        width: 100%;
        position: absolute;
        font-size: 11pt;
        line-height: 0.8 !important;
      }
      .sello-1 {
        top: 720px;
        width: 100%;
        position: absolute;
        font-size: 11pt;
        line-height: 0.2 !important;
      }
      .sello-2 {
        top: 720px;
        width: 100%;
        position: absolute;
        font-size: 11pt;
        line-height: 0.2 !important;
      }
      .sello-3 {
        top: 685px;
        width: 100%;
        position: absolute;
        font-size: 11pt;
        line-height: 0.2 !important;
      }
      .border{
          border: 1px solid black;
          border-collapse: collapse;
          line-height: 0.5 !important;
          padding-top: 10px !important;
          padding-bottom: 0px !important;
        }

      p{
        padding: 0px !important;
        margin-top: 10px !important;
        margin-bottom: 10px !important;
      }
  </style>
</head>

<?php //<body onload="setTimeout('window.close()',501), setTimeout('window.print()',500)">?>
<body onload="setTimeout('window.close()',501), setTimeout('window.print()',500)">

<?php if($doc_sub_reply): ?>

<div class="body-1">
<table class='pull-right' style="padding-top: 80px;">
  <tr>
    <td> <p style="font-size: 24px">Folio: <?php echo $data_01;?></p></td>
  </tr>
</table>
<table class="table"><?PHP//?>
    <tr>
      <th class="text-center" style="width: 2%; padding-bottom: 10px;">Certificado:</th>
    </tr>
    <tr>
      <td class="text-center">
        <a class="text-center"><img src="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_11?>" width="900px" height="1200px" /></a>
      </td>
    </tr>
  </table>
</div>

<div class="body-2" style="page-break-after: always; padding-top: 80px;">
<table class='pull-right'>
  <tr>
    <td> <p style="font-size: 24px">Folio: <?php echo $data_01;?></p></td>
  </tr>
</table>
  <table class="table"><?PHP//?>
    <tr>
      <th class="text-center" style="width: 2%; padding-bottom: 10px; padding-top: 20px;">INE Difunto Frontal:</th>
      <th class="text-center" style="width: 2%; padding-bottom: 10px; padding-top: 20px;">INE Difunto Reverso:</th>
    </tr>
    <tr>
      <td class="text-center" style="width: 10%;">
        <a class="text-center"><img src="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_33?>" width="450px" height="450px" /></a>
      </td>
      <td class="text-center" style="width: 10%;">
        <a class="text-center"><img src="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_35?>" width="450px" height="450px" /></a>
      </td>
    </tr>
  </table>

  <table class="table"><?PHP//?>
    <tr>
      <th class="text-center" style="width: 2%; padding-bottom: 10px; padding-top: 20px;">INE Familiar Frontal:</th>
      <th class="text-center" style="width: 2%; padding-bottom: 10px; padding-top: 20px;">INE Familiar Reverso:</th>
    </tr>
    <tr>
      <td class="text-center" style="width: 10%;">
        <a class="text-center"><img src="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_34?>" width="450px" height="450px" /></a>
      </td>
      <td class="text-center" style="width: 10%;">
        <a class="text-center"><img src="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_36?>" width="450px" height="450px" /></a>
      </td>
    </tr>
  </table>
</div>


<?php else: $session->msg("d", "No se encontraron Datos. ");
  redirect('g-control_data', false);
  endif;
?>

</body>
</div>
</html>


<?php if(isset($db)) { $db->db_disconnect(); } ?>
