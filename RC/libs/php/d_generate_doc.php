<?php
 require_once('./../includes/load.php');
//include_once  "../../libs/composer/vendor/autoload.php";
//use Dompdf\Dompdf;
//use Dompdf\Options;

//Getting image
$nombreImagen_1 = "../../libs/images/rep/rc-logo-rep-3.png";
$imagenBase64_1 = "data:image/png;base64," . base64_encode(file_get_contents($nombreImagen_1));
$nombreImagen_2 = "../../libs/images/rep/rc-logo-rep-2.png";
$imagenBase64_2 = "data:image/png;base64," . base64_encode(file_get_contents($nombreImagen_2));
$nombreImagen_3 = "../../libs/images/rep/escudo-nl2.svg";
$imagenBase64_3 = "data:image/svg;base64," . base64_encode(file_get_contents($nombreImagen_3));

$HTML = "
  <!doctype html>
  <html lang='en-US'>
    <head>
  <style>

  html {
    font-family: 'Branding SF Medium';
  }

  .text-center{
    text-align:center;
  }

  p
  {
    font-size: 10pt;
  }
  
  .img-1 {
    height: 100px;
    width: 190px;
    margin-bottom: -40px;
  }

  .img-2 {
    height: 10px;
    width: 10px;
  }

  .img-3 {
    height: 140px;
    width: 120px;
    margin-top: -15px;
    margin-bottom: -40px;
  }

  div { 
    border: 1px outset red;
  }

  .pull-left {
    float: left !important;
  }

  .pull-right {
    float: right !important;
  }

  .head {
    width: 100%;
    padding-bottom: 140px;
    position: absolute;
  }

  .body {
    top: 160px;
    width: 100%;
    position: absolute;
  }
  
  .intro {
    line-height: 0.2;
  }

  .text-center
  {
    text-align:center;
  }

  .signature {
    top: 650px;
    width: 100%;
    position: absolute;
  }

  .footer {
    top: 850px;
    width: 100%;
    position: absolute;
  }

  .end-1 {
    line-height: 0.2;
    font-family: 'Branding SF Medium';
    font-weight: bold;
    font-size: 10pt;
  }

  .end-2 {
    line-height: 0.2;
    font-size: 8pt;
  }

  </style>
  
  </head>

  <body>
    <div class='head'>
      <div class='pull-left'>
        <h1><img class='img-1' src=".$imagenBase64_1." alt='N/A'><img class='img-2' src=".$imagenBase64_2." alt='RGA'></h1>
      </div>
      <div class='pull-right'>
        <h1><img class='img-3' src=".$imagenBase64_3." alt='N/A'></h1>
      </div>
    </div>  

    <div class='body'>
      <table>
        <td>
        <p class='intro'>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
        <p class='intro'>DEL ESTADO DE NUEVO LEÓN</p>
        <p class='intro'>PRESENTE.-</p>
        <p></p>

        <p>.</p>

        </td>
      </table>
    </div>

    <div class='signature'>    
      <table align='center'>
        <td>
          <p class='end-1 text-center'>ATENTAMENTE</p>
          <br/>
          <p class='end-1 text-center'> Monterrey, Nuevo León a <u>&nbsp;<b></b>&nbsp;</u>.</p>
          </td>
      </table>
    </div>


    <div class='footer'>
      <table align='center'>
        <td>
          <p class='end-1 text-center'><b>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</b></p>
          <p class='end-1 text-center'><b>CORDINACION ESPECIFICO</b></p>
          <p class='end-2 text-center'>www.nl.gob.mx | Tel. 0000000000 / 0000000000</p>
          <p class='end-2 text-center'>Pabellón Ciudadano Piso 3, Washington 2000, Obrera, Monterrey, Nuevo León, C.P.64010</p>
          <p class='end-2 text-center'>@gobiernodenuevoleon</p>
        </td>
      </table>
    </div>
  </body>
  </html>
";

$fontDirectory = '../../libs/css/front/BSFM';
$options = new Options();
$options->setChroot($fontDirectory);
$dompdf = new Dompdf($options);
$dompdf->getFontMetrics()->registerFont(
  //['family' => 'Branding SF Medium','style' => 'normal', 'weight' => 'normal', 'variant' => 'normal'],//
  ['family' => 'Branding SF Medium','style' => 'normal', 'weight' => 'normal', 'variant' => 'normal'],
  $fontDirectory . '/Branding-SF-Medium.ttf'
);
$dompdf->loadHTML($HTML);
$dompdf->render();
$contenido = $dompdf->output();
$nombreDelDocumento = "../../uploads/Prueba-PDF/Prueba.pdf";
$bytes = file_put_contents($nombreDelDocumento, $contenido);
?>