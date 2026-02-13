<?php
  require_once('includes/load.php');
  $current_time = time(); 
  $user = current_user();
  $page_title = 'Boleta';
  $id = $_GET['data'];

  $results =	$db_2->query("SELECT * FROM servi559_registrocivil.g_table WHERE id='$id'");

  foreach ($results as $row){
  $data_1           = $row['id'];
  $data_2           = $row['g_m_temp'];
  $data_3           = $row['g_mail'];
  $data_4           = $row['g_tinhu'];
  $data_5           = $row['g_name_f'];
  $data_6           = $row['g_appat_f'];
  $data_7           = $row['g_apmat_f'];
  $data_8           = $row['g_marital_f'];
  $data_9           = date("d/m/Y", strtotime($row["g_date_def"]));
  $data_10          = $row['g_cert'];
  $data_11          = $row['g_photo'];
  $data_12          = $row['g_name'];
  $data_13          = $row['g_appat'];
  $data_14          = $row['g_apmat'];
  $data_15          = $row['g_phone'];
  //$data_16        = $row['g_coment'];
  $data_17          = $row['g_term_1'];
  $data_18          = $row['g_term_2'];
  $data_19          = $row['g_relationship'];
  $data_20          = $row['g_folio'];

  $qr_data = 'NombreDifunto:'.$data_5.''.$data_6.''.$data_7.'folio:'.$data_20.'OFICIAL 10 DEL REGISTRO CIVIL-LIC. JUSTO LUIS BARAGAN HERNANDEZ';
  }
  
  page_require_level(9);
  $date = make_date();
?>

<!doctype html>
<html lang="en-US">
 <head>
   <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
   <title><?php echo date("dmYgis");?></title>
   <script type="text/javascript" src="libs/js/qrious.js"></script>
   

<style>
  @font-face {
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

    .img-s2 {
      height: 190px;
      width: 190px;
    }

    .img-QR {
      height: 200px;
      width: 200px;
      display: block;
      margin-left: auto;
      margin-right: auto;
    }

    .head {
      top: 5%;
      width: 100%;
      padding-bottom: 140px;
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
      line-height: 1.1;
      color: inherit;
    }


    .text-center{
      text-align:center;
    }

    .text-justify{
      text-align: justify;
      line-height: 1.5;
    }

    .text-left
    {
      text-align: left;
      line-height: 2;
    }
    
    .title {
      top: 100px;
      width: 100%;
      position: absolute;
      font-size: 20pt;
      padding-left: 25%;
    }

    .body-1 {
      top: 250px;
      padding-left: 27px;
      width: 95%;
      position: absolute;
      font-size: 15pt;
      text-align: justify;
      line-height: 0.2;
    }

    .signature-1 {
      top: 510px;
      width: 100%;
      position: absolute;
      font-size: 11pt;
      line-height: 0.2;
    }

    .signature-2 {
      top: 500px;
      width: 100%;
      position: absolute;
      font-size: 11pt;
      line-height: 0.2;
    }

    .signature-3 {
      top: 500px;
      width: 100%;
      position: absolute;
      font-size: 11pt;
      line-height: 0.2;
    }

</style>

</head>
<?php //<body onload="setTimeout('window.close()',501), setTimeout('window.print()',500)">?>
<body>

  <?php if($row): ?>
    <div class="page-break">
      <div class='title text-center'>
      <table>
        <td>
        <p style="font-size: 40px" class='text-center'>BOLETA DE <?php if($data_4 === 'Inhumado')  {echo 'INHUMACIÓN';} elseif($data_4 === 'Cremado'){echo 'CREMACIÓN';}?></p></div>
        </td>
      </table>
      </div>

<div class='head'>
  <div class='pull-left'>
  <h1><img class="img-1" src=".\libs\images\rep\rc-logo-rep-3.png" alt="RGA"></h1>
  </div>
  <div class='pull-right'>
    <h1><img class="img-3" src=".\libs\images\rep\escudo-nl2.svg" alt="RGA"></h1>
  </div>
</div>      

<div class="body-1">
<table>
  <td class="text-left" style="width: 100%;">
    <p class='text-justify'>Con el fin de cumplir con lo preceptuado en los artículos 348 de la ley general de salud y 117 del código civil del estado.</p>
    <p class='text-justify'>Sírvase dar <b style="font-size: 24px"><?php if($data_4 === 'Inhumado')  {echo 'Inhumación';} elseif($data_4 === 'Cremado'){echo 'Cremación';}?></b> de <b style="font-size: 24px"><?php echo mb_strtoupper($data_5,'UTF-8');?> <?php echo mb_strtoupper($data_6,'UTF-8');?> <?php echo mb_strtoupper($data_7,'UTF-8');?></b>, cuya defunción fue certificada con el número: <b style="font-size: 24px"><?php echo remove_junk($data_10);?></b>, con fecha de defunción: <b style="font-size: 24px"><?php echo remove_junk($data_9);?></b>, de estado civil <b style="font-size: 24px"><?php echo remove_junk($data_8);?></b>.</p>

      <?php
      //ID: <u>&nbsp;<b><?php echo remove_junk($data_1);?X></b>&nbsp;</u>
      //Marca de Tiempo: <u>&nbsp;<b><x?php echo remove_junk($data_2);?x></b>&nbsp;</u>,
      //Correo: <u>&nbsp;<b><x?php echo remove_junk($data_3);?x></b>&nbsp;</u>,
      //Destino: <u>&nbsp;<b><x?php echo remove_junk($data_4);?x></b>&nbsp;</u>,
      //Datos Difunto: <u>&nbsp;<b><x?php echo remove_junk($data_5);?x> <?php echo remove_junk($data_6);?x> <x?php echo remove_junk($data_7);?x></b>&nbsp;</u>,
      //Estado Civil: <u>&nbsp;<b><x?php echo remove_junk($data_8);?x></b>&nbsp;</u>,
      //Fecha de Defuncion: <u>&nbsp;<b><x?php echo remove_junk($data_9);?x></b>&nbsp;</u>,
      //Certificado: <u>&nbsp;<b><x?php echo remove_junk($data_10);?x></b>&nbsp;</u>,
      //Dir <u>&nbsp;<b><x?php echo remove_junk($data_11);?x></b>&nbsp;</u>,
      //Nombre de la persona que presenta solicitud: <u>&nbsp;<b><x?php echo remove_junk($data_12);?x> <x?php echo remove_junk($data_13);?x> <x?php echo remove_junk($data_14);?x></b>&nbsp;</u>,
      //Telefono: <u>&nbsp;<b><x?php echo remove_junk($data_15);?x></b>&nbsp;</u>,
      //Termino 1: <u>&nbsp;<b><x?php echo remove_junk($data_17);?x></b>&nbsp;</u>,
      //Termino 2: <u>&nbsp;<b><x?php echo remove_junk($data_18);?x></b>&nbsp;</u>,
      //Parentesco: <u>&nbsp;<b><x?php echo remove_junk($data_19);?x></b>&nbsp;</u>
      ?>

    <p class='text-justify'>El solicitante del presente documento es <b style="font-size: 24px"><?php echo mb_strtoupper($data_12,'UTF-8');?> <?php echo mb_strtoupper($data_13,'UTF-8');?> <?php echo mb_strtoupper($data_14,'UTF-8');?></b>, siendo <b style="font-size: 24px"><?php echo remove_junk($data_19);?></b>.</p>
    <p class='text-justify' style="font-size: 24px">Para validar su información puede ingresar a la siguiente enlace:</p>
      <a href="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo remove_junk($data_11);?>"><p class='text-justify' style="font-size: 19px">https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo remove_junk($data_11);?></p></a>
    <p class="pull-right">Trámite Gratuito</p>
    </div>

<div class='signature-1'>    
  <table class="table"><?PHP//?>
    <tr>
      <td class="text-center" style="width: 65%;">
      </td>
      <td class="text-center" style="width: 13%;">
        <p class='text-center'><img class='img-s2' src="libs/signature/sello.png" alt='N/A'></p>
        <p style="font-size: 19px">Sello</p>
      </td>
    </tr>
  </table>
</div>

<div class='signature-2'>    
  <table class="table"><?PHP//?>
    <tr>
      <td class="text-center" style="width: 10%;">
      </td>
      <td class="text-center" style="width: 30%;">
        <p class='text-center'><img class='img-s' src="libs/signature/OF10MTY.png" alt='N/A'></p>
        <p style="font-size: 19px">EL C. OFICIAL 10 DEL REGISTRO CIVIL; DOY FE</p>
        <p style="font-size: 19px">LIC. JUSTO LUIS BARAGAN HERNANDEZ</p>
      </td>
      <td class="text-center" style="width: 10%;">
      </td>
    </tr>
  </table>
</div>

<div class='signature-3'>    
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

<?php else: $session->msg("d", "No se encontraron Datos. ");
  redirect('g-control_data', false);
  endif;
?>

</body>
</div>
</html>


<?php if(isset($db)) { $db->db_disconnect(); } ?>
