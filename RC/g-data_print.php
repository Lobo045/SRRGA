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
          /*page-break-before:always;*/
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
        top: 250px;
        padding-left: 27px;
        width: 95%;
        position: absolute;
        font-size: 15pt;
        text-align: justify;
        line-height: 0.2;
      }
      .body-1 {
        top: 260px;
        padding-left: 27px;
        width: 95%;
        position: absolute;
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
<body>

  <?php if($doc_sub_reply): ?>
    <div class="page-break">
      <div class='title text-center'>
      <table>
        <td>
          <p style="font-size: 40px" class='text-center'>BOLETA DE <?php if($data_04 === 'Inhumado')  {echo 'INHUMACIÓN';} elseif($data_04 === 'Cremado'){echo 'CREMACIÓN';}?></p></div>
        </td>
      </table>
      </div>

<div class='head'>
  <div class='pull-left'>
    <h1><img class="img-1" src=".\libs\images\rep\rc-logo-rep-3.png" alt="RGA"></h1>
  </div>
  <div class='pull-right'>
    <?php //<h1><img class="img-3" src=".\libs\images\rep\escudo-nl2.svg" alt="RGA"></h1>?>
  </div>
</div>

<div class='QRL'>
  <div class='pull-left'>
  <img class="img-qrl" src=".\libs\images\QRL\QRL.png" alt="RGA">
  </div>
</div>

<div class='Folio'>
  <table class='pull-right'>
    <tr>
      <td> 
        <p style="font-size: 24px">Folio: <?php echo $data_01;?></p>
      </td>
    </tr>
  </table>
</div>  

<div class="body-1">
<table>
  <td class="text-left" style="width: 100%;">
    <p>&nbsp;</p>
    <p class='text-justify'>Con el fin de cumplir con lo preceptuado en los artículos 348 de la Ley General de Salud y 117 del Código Civil del Estado.</p>
    <p class='text-justify'>Sírvase dar <b style="font-size: 24px"><?php if($data_04 === 'Inhumado')  {echo 'Inhumación';} elseif($data_04 === 'Cremado'){echo 'Cremación';}?></b> de <b style="font-size: 24px"><?php echo mb_strtoupper($data_05,'UTF-8');?> <?php echo mb_strtoupper($data_06,'UTF-8');?> <?php echo mb_strtoupper($data_07,'UTF-8');?></b>, cuya defunción fue certificada con el número: <b style="font-size: 24px"><?php echo remove_junk($data_10);?></b>, con fecha de defunción: <b style="font-size: 24px"><?php echo remove_junk($data_fetch);?></b>, de estado civil <b style="font-size: 24px"><?php echo remove_junk($data_08);?></b>.</p>
    <p class='text-justify'>El solicitante del presente documento es <b style="font-size: 24px"><?php echo mb_strtoupper($data_12,'UTF-8');?> <?php echo mb_strtoupper($data_13,'UTF-8');?> <?php echo mb_strtoupper($data_14,'UTF-8');?></b>, siendo <b style="font-size: 24px"><?php echo remove_junk($data_19);?></b>.</p>
    <p class='text-justify'>Nombre de la funeraria <b style="font-size: 24px"><?php echo mb_strtoupper($data_22,'UTF-8');?></b> con destino a <b style="font-size: 24px"><?php if($data_04 === 'Inhumado')  {echo mb_strtoupper($data_23,'UTF-8');} elseif($data_04 === 'Cremado'){echo mb_strtoupper($data_24,'UTF-8');}?></b></p>
      <?php if($data_t_00 === '1'):?>
    <table class="table border" style="width: 100%">
      <tbody>
        <tr>
          <td colspan="4" class="text-center border">
            <p>Traslado</p>
          </td>
        </tr>
        <tr>
          <td rowspan="2" class="text-center border">
            <label>Fecha de Registro</label>
            <p ><?php echo read_dateofftime($data_t_01)?></p>
          </td>

          <td class="text-center border">
            <label>Oficialía No</label>
            <p><?php echo $data_t_02;?></p>
          </td>
          <td class="text-center border">
            <label>Libro No.</label>
            <p><?php echo $data_t_03;?></p>
          </td>

          <td class="text-center border">
            <label>Acta No</label>
            <p><?php echo $data_t_04;?></p>
          </td>
        </tr>
        <tr>
          <td colspan="2" class="text-center border">
            <label>Municipio o Delegación</label>
            <p><?php echo $data_t_06;?></p>
          </td>
          <td class="text-center border">
            <label>Entidad Federativa</label>
            <p><?php echo $data_t_07;?></p>
          </td>
        </tr>
      <tbody>  
    </table>
  <?php endif ?>
    <p class='text-justify' style="font-size: 23px">Para validar su información puede ingresar a la siguiente enlace:</p>
    <a href="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo remove_junk($data_11);?>"><p class='text-justify' style="font-size: 19px">https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo remove_junk($data_11);?></p></a>
    </div>

<div class='signature-1'>    
<table>
<td>
    <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <img class="img-QR" alt="Código QR" id="codigo">
        </td>
        <script>
          new QRious({
            element: document.querySelector("#codigo"),
            value: "<?php echo $qr_data;?>", // La URL o el texto
            size: 200,
            backgroundAlpha: 0, // 0 para fondo transparente
            foreground: "#000000", // Color del QR
            level: "H", // Puede ser L,M,Q y H (L es el de menor nivel, H el mayor)
            });
        </script>
    </tr>
    </table>

</td>
</table>
</div>

<?php if($OLD === '1'):?>
<div class='firma-usuario'>    
  <table class="table"><?PHP//?>
    <tr>
      <td class="text-center" style="width: 10%;">
      </td>
      <td class="text-center" style="width: 13%;">
        <p class='text-center'><img class='img-firma-1' src="libs/signature/sello.png" alt='N/A'></p>
        <p style="font-size: 19px">Firma</p>
      </td>
      <td class="text-center" style="width: 10%;">
    </tr>
  </table>
</div>
<?php endif ?>

<div class='signature-2'>    
  <table class="table"><?PHP//?>
    <tr>
      <td class="text-center" style="width: 3%;">
      </td>
      <td class="text-center" style="width: 30%;">
        <p class='text-center'><img class='img-s' src="libs/signature/OF10MTY.png" alt='N/A'></p>
        <p style="font-size: 12px">EL C. OFICIAL 10 DEL REGISTRO CIVIL; DOY FE</p>
        <p style="font-size: 12px">LIC. JUSTO LUIS BARAGAN HERNANDEZ</p>
      </td>
      <td class="text-center" style="width: 10%;">
      </td>
    </tr>
  </table>
</div>

<?php if($OLD === '1'):?>
<div class='sello-1'>    
  <table class="table"><?PHP//?>
    <tr>
      <td class="text-center" style="width: 65%;">
      </td>
      <td class="text-center" style="width: 13%;">
        <p style="font-size: 19px" class='text-center'>Trámite Gratuito</p>
        <p class='text-center'><img class='img-sello-1' src="libs/signature/sello.png" alt='N/A'></p>
        <p style="font-size: 19px">Sello</p>
      </td>
    </tr>
  </table>
</div>
<?php endif ?>

<div class='sello-2'>    
  <table class="table"><?PHP//?>
      <td class="text-center" style="width: 45%;">
      </td>
      <td class="text-center" style="width: 5%;">
        <p style="font-size: 19px" class='text-center'>Trámite Gratuito</p>
        <p class='text-center'><img class='img-sello-1' src="libs/signature/sello.png" alt='N/A'></p>
        <p style="font-size: 19px">Sello</p>
      </td>
      <td class="text-center" style="width: 20%;">
      </td>
    </tr>
  </table>
</div>

<div class='sello-3'>    
  <table class="table"><?PHP//?>
      <td class="text-center" style="width: 35%;">
      </td>
      <td class="text-center" style="width: 5%;">
        <p class='text-center'><img class='img-sello-2' src="libs/signature/sello.png" alt='N/A'></p>
        <p style="font-size: 19px">Sello</p>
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
