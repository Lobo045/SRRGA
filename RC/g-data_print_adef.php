<?php
  require_once('includes/load.php');
  $current_time = time(); 

  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $area  = remove_junk(ucfirst($user['user_dept']));

  $page_title = 'Boleta';
  $id = $_GET['data'];

  $results =	$db->query("SELECT * FROM g_table_adef WHERE id='$id'");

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
  $data_21          = $row['fecha_registro'];

  $data_22          = $row['funeraria'];
  $data_23          = $row['panteon'];
  $data_24          = $row['crematorio'];

  $data_25          = $row['fecha_nacimiento_difunto'];
  $data_26          = $row['hora_defuncion_certificada'];
  $data_27          = $row['lugar_defuncion'];
  $data_28          = $row['causa_de_muerte'];
  $data_29          = $row['pais_nacimiento_finado'];
  $data_30          = $row['entidad_nacimiento_finado'];
  $data_31          = $row['lugar_nacimiento'];
  $data_32          = $row['genero'];

  $g_v_code         = $row['g_v_code'];
  $data_v_dl        = $row['g_v_dl'];

  $data_t_00        = $row['g_transfer'];
  $data_t_01        = $row['g_date_regi'];
  $data_t_02        = $row['g_no_ofi'];
  $data_t_03        = $row['g_no_book'];
  $data_t_04        = $row['g_no_cert'];
  $data_t_05        = $row['g_location'];
  $data_t_06        = $row['g_municipality'];
  $data_t_07        = $row['g_entity_fed'];

  }
  
  page_require_level(9);
  $date = make_date();
?>

<!doctype html>
<html lang="en-US">
 <head>
   <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
   <title>Impresión de Boleta<?php //echo date("dmYgis");?></title>
   <link href="uploads/img/LogoR.png" rel="icon" type="image/png" />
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
        width: 570px;
        margin: 10 auto;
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
      height: 120px;
      width: 100px;
    }

    .img-s2 {
      height: 160px;
      width: 160px;
    }

    .img-QR {
      height: 300px;
      width: 300px;
      display: block;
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
      line-height: 1.0;
      color: inherit;
    }

    .text-title{
      text-align:center;
      line-height: 0.7;
    }

    .text-center{
      text-align:center;
      line-height: 1.2;
    }

    .text-justify{
      text-align: justify;
      line-height: 1.4;
    }

    .text-left
    {
      text-align: left;
      line-height: 1.2;
    }
    
    .title {
      top: 137px;
      width: 105%;
      position: absolute;
      padding-left: 0%;
    }

    .body-1 {
      font-size: 16px;
      top: 230px;
      padding-left: 20px;
      width: 95%;
      position: absolute;
      text-align: justify;
    }

    table{
      width: 80%;
    }

    .table-inside{
      padding-bottom: 10px;
      width: 100%;
    }
  

    .border{
      border: 1.5px solid black;
      /*border-collapse: collapse;*/
      line-height: 0.0 !important;
      padding-top: 10px !important;
      padding-bottom: 0px !important;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
    }

    .border-td{
      border: 0px solid black;
      
    }

    .center {
      display: block;
      margin-left: auto;
      margin-right: auto;
    }

    .right {
      display: block;
      margin-left: 60%;
      margin-right: auto;
    }

    p{
      padding: 0px !important;
      margin-top: 3px !important;
      margin-bottom: 7px !important;
    }

    .text-tarea{
      line-height: 1.0 !important;
    }

    .border-sign{
      border-top: 0px solid black;
      border-bottom: 1.5px solid black;
      border-right: 1.5px solid black;
      border-left: 1.5px solid black;
      /*border-collapse: collapse;*/
      line-height: 0.0 !important;
      padding-top: 10px !important;
      padding-bottom: 0px !important;
      border-bottom-left-radius: 10px;
      border-bottom-right-radius: 10px;
    }

    .text-center-sign{
      font-size: 9px;
      text-align:center;
      line-height: 0.4;
    }

    .signature-1 {
      top: 870px;
      width: 100%;
      position: absolute;
      font-size: 09pt;
      line-height: 0.2;
    }

    .signature-2-1 {
      top: 920px;
      width: 100%;
      position: absolute;
      font-size: 09pt;
      line-height: 0.8 !important;
    }

    .signature-2-2 {
      top: 1000px;
      width: 100%;
      position: absolute;
      font-size: 09pt;
      line-height: 0.8 !important;
    }

    .signature-3 {
      top: 930px;
      width: 100%;
      position: absolute;
      font-size: 09pt;
      line-height: 0.2 !important;
    }

    .signature-4 {
      top: 950px;
      width: 100%;
      position: absolute;
      font-size: 09pt;
      line-height: 0.2 !important;
    }
</style>

</head>
<?php //<body onload="setTimeout('window.close()',501), setTimeout('window.print()',500)">?>
<body onload="setTimeout('window.close()',501), setTimeout('window.print()',500)">
<body>

  <?php if($row): ?>
    <div class="page-break">
      <div class='title text-title'>
      <table class="table">
        <td>
          <p style="font-size: 17px" class='text-title'>ESTADOS UNIDOS MEXICANOS</p>
          <p style="font-size: 17px" class='text-title'>ESTADO LIBRE Y SOBERANO DE NUEVO LEÓN</p>
          <p style="font-size: 17px" class='text-title'>REGISTRO DEL ESTADO</p>
        </td>
      </table>
      </div>


<?php if($VISTA === 'X'): ?>
<div class='head'>
  <div class='pull-left'>
  <h1><img class="img-1" src=".\libs\images\rep\rc-logo-rep-3.png" alt="RGA"></h1>
  </div>
  <div class='pull-right'>
    <h1><img class="img-3" src=".\libs\images\rep\escudo-nl2.svg" alt="RGA"></h1>
  </div>
</div> 
<?php endif ?>

<div class="body-1">
<?php if($VISTA === 'X'): ?>
<table class="table">
  <tr>
    <td class="text-center" style="width: 10%;"></td>
    <td class="text-center" style="width: 10%;"></td>
    <td class="text-center" style="width: 10%;"></td>
    <td class="text-center" style="width: 10%;"></td>
    <td class="text-center" style="width: 10%;"></td>
    <td class="text-center border-td" style="width: 10%; border-radius: 8px;"><p>CURP</p><p><u>_</u></p></td>
  </tr>
</table>
<?php endif ?>

<?php if($VISTA === 'X'): ?>
<table class="table border" >
  <tr>
    <td class="text-center border-td"><p>OFICIALÍA No.</p><p class="text-center"><u>_</u></p></td>
    <td class="text-center border-td"><p>LIBRO No.</p><p class="text-center"><u>_</u></p></td>
    <td class="text-center border-td"><p>ACTA No.</p><p class="text-center"><u>_</u></p></td>
    <td class="text-center border-td"><p>FOJA No.</p><p class="text-center"><u>_</u></p></td>
    <td class="text-center border-td"><p>LOCALIDAD</p><p class="text-center"><u>_</u></p></td>
    <td class="text-center border-td"><p>FECHA DE REGISTRO</p><p class="text-center"><u>_</u></p></td>
  </tr>
</table>
<?php endif ?>

<?php if($VISTA === 'X'): ?>
<table class="table border">
  <tr>
    <td class="text-center border-td" style="width: 10%;"><p>MUNICIPIO</p><p class="text-center"><u>_</u></p></td>
    <td class="text-center border-td" style="width: 10%;"><p>ENTIDAD FEDERATIVA</p><p class="text-center"><u>_</u></p></td>
  </tr>
</table>
<?php endif ?>

<table class="table border">
  <tr>
    <td class="text-center border-td" style="width: 10%;"><p>DATOS DE FINADO</p>
    <p>
    <table class="table-inside">
      <tr>
        <td class="text-left"><p>NOMBRE(S)</p><p><u><?php echo mb_strtoupper($data_5,'UTF-8');?></u></p></td>
        <td class="text-left"><p>PRIMER APELLIDO</p><p><u><?php echo mb_strtoupper($data_6,'UTF-8');?></u></p></td>
        <td class="text-left"><p>SEGUNDO APELLIDO</p><p><u><?php echo mb_strtoupper($data_7,'UTF-8');?></u></p></td>
      </tr>
    </table>
    <table class="table-inside" >
      <tr>
        <td class="text-left"><p>SEXO: <u><?php echo mb_strtoupper($data_32,'UTF-8');?></u></p></td>
        <td class="text-left"><p>EDO. CIVIL: <u><?php echo mb_strtoupper($data_8,'UTF-8');?></u></p></td>
        <?php if($VISTA === 'X'): ?>
        <td class="text-left"><p>NACIONALIDAD: <u>_</u></p></td>
        <td class="text-left"><p>EDAD: <u>_</u></p></td>
        <?php endif ?>
        <td class="text-left"><p>FECHA NAC. <u><?php echo read_dateofftime($data_25);?></u></p></td>
      </tr>
    </table>
    <?php if($VISTA === 'X'): ?>
    <table class="table-inside" >
      <tr>
        <td class="text-left"><p>DOMICILIO: <u>_</u></p></td>
      </tr>
    </table>
    <?php endif ?>
    <table class="table-inside" >
      <tr>
        <td class="text-left"><p>LUGAR DE NACIMIENTO: <u><?php echo mb_strtoupper($data_31,'UTF-8');?></u></p></td>
      </tr>
    </table>
    <table class="table-inside" >
      <tr>
        <?php if($VISTA === 'X'): ?>
        <td class="text-left"><p>LOCALIDAD: <u>_</u></p></td>
        <td class="text-left"><p>MUNICIPIO: <u>_  </u></p></td>
        <?php endif ?>
        <td class="text-left"><p>ENTIDAD: <u><?php echo mb_strtoupper($data_30);?></u></p></td>
        <td class="text-left"><p>PAÍS: <u><?php echo mb_strtoupper($data_29);?></u></p></td>
      </tr>
    </table>

    <?php if($VISTA === 'X'): ?>
      <table class="table-inside" >
        <tr>
          <td class="text-left"><p>NOMBRE DEL CONYUGE: <u>_</u></p></td>
          <td class="text-left"><p>NACIONALIDAD: <u>_</u></p></td>
        </tr>
        <tr>
          <td class="text-left"><p>NOMBRE DEL PADRE: <u>_</u></p></td>
          <td class="text-left"><p>NACIONALIDAD: <u>_</u></p></td>
        </tr>
        <tr>
          <td class="text-left"><p>NOMBRE DEL MADRE: <u>_</u></p></td>
          <td class="text-left"><p>NACIONALIDAD: <u>_</u></p></td>
        </tr>
      </table>
    <?php endif ?>
    
    <table class="table-inside" >
      <tr>
        <td class="text-left"><p>CERTIFICADO No: <u><?php echo remove_junk($data_10);?></u></p></td>
        <td class="text-left"><p>FECHA DE DEFUNCIÓN: <u><?php echo remove_junk($data_9);?></u></p></td>
        <td class="text-left"><p>HORA: <u><?php echo remove_junk($data_26);?></u></p></td>
      </tr>
    </table>
    <table class="table-inside" >
      <tr>
        <td class="text-left"><p>LUGAR: <u><?php echo mb_strtoupper($data_27);?></u></p></td>
      </tr>
    </table>

    <table class="table-inside" >
      <tr>
        <td class="text-left"><p>FUNERARIA: <u><?php echo mb_strtoupper($data_22,'UTF-8');?></u></p></td>
      </tr>
    </table>
    <table class="table-inside" >
      <tr>
        <td class="text-left"><p>DESTINO DEL CADÁVER: <u><?php if($data_4 === 'Inhumado')  {echo 'PANTEÓN';} elseif($data_4 === 'Cremado'){echo 'CREMACIÓN';}?></u></p></td>
      </tr>
    </table>

    <table class="table-inside" >
      <tr>
        <td class="text-left"><p>NOMBRE DE <?php if($data_4 === 'Inhumado')  {echo 'PANTEÓN';} elseif($data_4 === 'Cremado'){echo 'CREMATORIO';}?>: <u><?php if($data_4 === 'Inhumado')  {echo mb_strtoupper($data_23,'UTF-8');} elseif($data_4 === 'Cremado'){echo mb_strtoupper($data_24,'UTF-8');}?></u></p></td>
      </tr>
    </table>
    
    <?php if($VISTA === 'X'): ?>
      <table class="table-inside" >
        <tr>
          <td class="text-left"><p>UBICACIÓN: <u>_</u></p></td>
          <td class="text-left"><p>ORDEN: <u>_</u></p></td>
        </tr>
      </table>
    <?php endif ?>

    <table class="table-inside" >
      <?php if($VISTA === 'X'): ?>
      <tr>
        <td class="text-left"><p>DONDE FALLECIO: <u>_</u></p></td>
      </tr>
      <?php endif ?>
      <tr>
        <td class="text-left"><p>CAUSA DE MUERTE: </p><p><u class="text-tarea"><?php echo mb_strtoupper($data_28);?></u></p></td>
      </tr>
      <?php if($VISTA === 'X'): ?>
      <tr>
        <td class="text-left"><p>TIPO DE DEFUNCIÓN: <u>_</u></p></td>
      </tr>
      <tr>
        <td class="text-left"><p>NOMBRE DEL MÉDICO QUE CERTIFICO LA DEFUNCIÓN: <u>_</u></p></td>
      </tr>
      <tr>
        <td class="text-left"><p>No. DE CÉDULAR PROFISIONAL: <u>_</u></p></td>
      </tr>
      <tr>
        <td class="text-left"><p>DOMICILIO: <u>_</u></p></td>
      </tr>
      <?php endif ?>
    </table>
    <p>

    <p>DECLARANTE</p>
    <p>
      <table class="table-inside">
        <tr>
          <td class="text-left"><p>NOMBRE DE DECLARANTE: <u><?php echo mb_strtoupper($data_12,'UTF-8');?> <?php echo mb_strtoupper($data_13,'UTF-8');?> <?php echo mb_strtoupper($data_14,'UTF-8');?></u></p></td>
          <?php if($VISTA === 'X'): ?>
            <td class="text-left"><p>EDAD: <u>_</u></p></td>
          <?php endif ?>
        </tr>
      </table>
      <table class="table-inside">
        <tr>
          <td class="text-left"><p>PARENTESCO: <u><?php echo mb_strtoupper($data_19);?></u></p></td>
        </tr>
      </table>

      <?php if($VISTA === 'X'): ?>
        <table class="table-inside" >
          <tr>
            <td class="text-left"><p>NACIONALIDAD: <u>_</u></p></td>
            <td class="text-left"><p>PARENTESCO: <u>_</u></p></td>
          </tr>
        </table>
        <table class="table-inside" >
          <tr>
            <td class="text-left"><p>DOMICILIO: <u>_</u></p></td>
          </tr>
        </table>
      <?php endif ?>
    </p>

<?php if($VISTA === 'X'): ?>
    <p>TESTIGOS</p>
    <p>
      <table class="table-inside">
        <tr>
          <td class="text-left"><p>NOMBRE: <u>_</u></p></td>
          <td class="text-left"><p>NACIONALIDAD: <u>_</u></p></td>
          <td class="text-left"><p>EDAD: <u>_</u></p></td>
        </tr>
      </table>
      <table class="table-inside">
        <tr>
          <td class="text-left"><p>DOMICILIO: <u>_</u></p></td>
        </tr>
      </table>
    </p>
    <p>
      <table class="table-inside">
        <tr>
          <td class="text-left"><p>NOMBRE: <u>_</u></p></td>
          <td class="text-left"><p>NACIONALIDAD: <u>_</u></p></td>
          <td class="text-left"><p>EDAD: <u>_</u></p></td>
        </tr>
      </table>
      <table class="table-inside" >
        <tr>
          <td class="text-left"><p>DOMICILIO: <u>_</u></p></td>
        </tr>
      </table>
    </p>
<?php endif ?>

</td>
  </tr>
</table>


<table class="table border-sign">
  <th colspan="3"><p class="text-center">FIRMA</p></th>
  <tr> 
    <td class="text-center"><p><?php if($VISTA === 'X'): ?><p>____________________________</p> <p>TESTIGO</p><?php endif ?></td>
    <td class="text-center" style="width: 100%;"><p>____________________________</p> <p>DECLARANTE</p></td>
    <td class="text-center"><p><?php if($VISTA === 'X'): ?><p>____________________________</p> <p>TESTIGO</p><?php endif ?></td>
  </tr>
</table>

  


<div class='signature-1'>
  <table>
    <td>
            <img class="img-QR right" alt="Código QR" id="codigo">
            <p class='text-center'> </p>
          </td>
            <script>
              new QRious({
                element: document.querySelector("#codigo"),
                value: "<?php echo $g_v_code;?>", // La URL o el texto
                size: 200,
                backgroundAlpha: 0, // 0 para fondo transparente
                foreground: "#000000", // Color del QR
                level: "H", // Puede ser L,M,Q y H (L es el de menor nivel, H el mayor)
                });
            </script>
        </tr>

    </td>
  </table>
</div>

<div class='signature-2-1'>    
  <table class="table"><?PHP//?>
    <tr>
      <td class="text-center" style="width: 07%;">
      </td>
      <td class="text-center text-center-sign-of" style="width: 30%;">
        <p class='text-center'><img class='img-s' src="libs/signature/OF10MTY.png" alt='N/A'></p>
      </td>
      <td class="text-center" style="width: 10%;">
      </td>
    </tr>
  </table>
</div>

<div class='signature-2-2'>    
  <table class="table"><?PHP//?>
    <tr>
      <td class="text-center" style="width: 07%;">
      </td>
      <td class="text-center text-center-sign-of" style="width: 30%;">
        <p class='text-center'>_________________________________________</p>
        <p>EL C. OFICIAL 10 DEL REGISTRO CIVIL; DOY FE</p>
        <p >LIC. JUSTO LUIS BARAGAN HERNANDEZ</p>
      </td>
      <td class="text-center" style="width: 10%;">
      </td>
    </tr>
  </table>
</div>

<div class='signature-3'>    
  <table class="table"><?PHP//?>
    <tr>
      <td class="text-center-sign" style="width: 13%;">
        <p class='text-center'><img class='img-s2' src="libs/signature/sello.png" alt='N/A'></p>
      </td>
      <td class="text-center">
      </td>
    </tr>
  </table>
</div>

<div class='signature-4'>    
  <table class="table"><?PHP//?>
    <tr>
      <td class="text-center-sign" style="width: 24%;">
        <p>SELLO DE LA OFICIALÍA</p>
        <p>DEL REGISTRO DEL ESTADO</p>
        <p>FAMILIAR</p>
      </td>
      <td class="text-center">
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
