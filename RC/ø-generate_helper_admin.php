<?php
require_once 'libs/composer/vendor/autoload.php';
  require_once('includes/load.php');

use Dompdf\Dompdf;
use Dompdf\Options;
  $meses = ["","Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];

  $doc          = (int)$_GET['doc'];
  $id_pdf            = $doc;

  $pdf_result            = ø_table_sql_pdf($id_pdf);
  $ofi_ans          =remove_junk(ucfirst($pdf_result[0]['ofi_ans']));
  $ofi_asun          = remove_junk(ucfirst($pdf_result[0]['ofi_asun']));
  $ofi_num           = remove_junk(ucfirst($pdf_result[0]['ofi_num']));
  $ofi_per      = remove_junk(ucfirst($pdf_result[0]['ofi_per']));
  $ofi_reg            = remove_junk(ucfirst($pdf_result[0]['ofi_reg']));
  $ofi_pues            = remove_junk(ucfirst($pdf_result[0]['ofi_pues']));
  $ofi_ver            = remove_junk(ucfirst($pdf_result[0]['ofi_ver']));
  $ofi_archUp            = remove_junk(ucfirst($pdf_result[0]['ofi_archUp']));

  
  $ofi_reg_mun        = remove_junk(ucfirst($pdf_result[0]['ofi_reg_mun']));
  $ofi_ver_num       = remove_junk(ucfirst($pdf_result[0]['ofi_ver_num']));
  $file_path      = remove_junk(ucfirst($pdf_result[0]['file_path']));
  $ofi_date      = remove_junk(ucfirst($pdf_result[0]['ofi_date']));

  $doc_date = explode("-",$ofi_date);


  $select_type        = remove_junk(ucfirst($pdf_result[0]['select_type']));



  $data_day           = remove_junk(ucfirst($pdf_result[0]['data_day']));
  $data_month             = remove_junk(ucfirst($pdf_result[0]['data_month']));
  $data_year             = remove_junk(ucfirst($pdf_result[0]['data_year']));
  $id_user         = remove_junk(ucfirst($pdf_result[0]['id_user']));
  $doc_name        = remove_junk($pdf_result[0]['doc_name']);

  $user = get_user_byid_ø($id_user);


  $sign                = remove_junk(ucfirst($user[0]['sign_image']));
  $sign              = strtolower($pdf_result[0]['sign']);
  $sign1              = "/". $sign ;


  $name                = remove_junk(ucfirst($user[0]['name']));
  $last1                = remove_junk(ucfirst($user[0]['ap_pat']));
  $last2                = remove_junk(ucfirst($user[0]['ap_mat']));
  $fullName           = strtoupper($name." ".$last1." ".$last2);

  $monthName          = $meses[$data_month];
  $monthName1         = $meses[(int)$doc_date[1]];

  $fecha1 = $doc_date[2]." de ".$monthName1." de ".$doc_date[0];
  $fecha = $data_day." de ".$monthName." de ".$data_year;

  // $sign           = $sign.'.png';
  $nombreImagen_b = "libs/images/pru/DNV.png";
  $imagenBase64_b = "data:image/png;base64," . base64_encode(file_get_contents($nombreImagen_b));
  $nombreImagen_1 = "libs/images/rep/rc-logo-rep-3.svg";
  $imagenBase64_1 = "data:image/svg;base64," . base64_encode(file_get_contents($nombreImagen_1));

  $nombreImagen_2 = "libs/images/rep/rc-logo-rep-2.svg";
  $imagenBase64_2 = "data:image/svg;base64," . base64_encode(file_get_contents($nombreImagen_2));

  $nombreImagen_3 = "libs/images/rep/escudo-nl2.svg";
  $imagenBase64_3 = "data:image/svg;base64," . base64_encode(file_get_contents($nombreImagen_3));

  $nombreImagen_4 = "libs/images/rep/rc-logo-rep-footer.svg";
  $imagenBase64_4 = "data:image/svg;base64," . base64_encode(file_get_contents($nombreImagen_4));

  $imagenBase64_5 = "data:image/png;base64," . base64_encode(file_get_contents($sign));


// Configure Dompdf
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);


  $style = "
    html {
      font-family: 'Branding SF Medium';
      font-style: normal;
      font-weight: lighter;
    }

    .text-center{
      text-align:center;
    }

    .text-justify{
      text-align: justify;
    }
    
    .img-1 {
      height: 90px;
      width: 180px;
      margin-bottom: -40px;
    }

    .img-2 {
      height: 5px;
      width: 5px;
    }

    .img-3 {
      height: 140px;
      width: 120px;
      margin-top: -15px;
      margin-bottom: -40px;
    }

    .img-4 {
      height: 35px;
      width: 30px;
    }

    .img-5 {
      height: 100px;
      width: 200px;
    }

    .img-6 {
      height: 1000px;
      width: 700px;
    }

    div {
    }

    .pull-left {
      float: left !important;
    }

    .pull-right {
      float: right !important;
      font-size: 8pt;
    }

    .head {
      top: 1%;
      width: 100%;
      padding-bottom: 140px;
      position: absolute;
    }

    .body-1 {
      top: 205px;
      width: 100%;
      position: absolute;
      font-size: 10pt;
    }

    .body-2 {
      top: 270px;
      width: 100%;
      position: absolute;
      font-size: 11pt;
      line-height: 0.8;
      text-align: justify;
    }
    
    .intro {
      line-height: 0.2;
    }

    .t-letter {
      font-family: 'Branding SF W05 Bold';
    }

    .signature {
      top: 740px;
      width: 100%;
      position: absolute;
      font-size: 9pt;
      line-height: 0.2;
    }

    .signature-img {
      top: 700px;
      width: 100%;
      position: absolute;
    }

    .background-img {
      top: 0px;
      width: 100%;
      position: absolute;
    }

    .footer-1 {
      top: 860px;
      width: 100%;
      position: absolute;
      line-height: 0.01;
    }

    .footer-2 {
      top: 910px;
      width: 100%;
      position: absolute;
      line-height: 0.01;
    }

    .end-1 {
      font-family: 'Blatant Bold';
      font-size: 9pt;
    }

    .end-2 {
      font-family: 'Branding SF SemiLight';
      font-size: 8pt;
    }
  ";
  $head = "
    <div class='head'>
      <div class='pull-left'>
        <h1>
          <img class='img-1' src=".$imagenBase64_1 ." alt='N/A'>
          <img class='img-2' src=". $imagenBase64_2 ." alt='RGA'>
        </h1>
      </div>
      <div class='pull-right'>
        <h1><img class='img-3' src='". $imagenBase64_3 ." alt='N/A'></h1>
        <p> </p>
        <p> </p>
        <p> </p>
        <p> </p>
        <p class='intro'>".$ofi_num." </p>
        <p> </p>
      </div>
      </div>
    </div>
  ";
  $body_1 = "
    <div class='body-1'>
      <table>
        <td>
          <p class='intro'>LIC. CARLOS ALBERTO ARANGO ZERTUCHE</p>
          <p class='intro'>COORDINADOR DE INFORMATICA DE LA DIRECCIÓN GENERAL </p>
          <p class='intro'>DEL REGISTRO CIVIL DEL ESTADO DE NUEVO LEÓN</p>
          <p class='intro'>PRESENTE.- </p>
        </td>
      </table>
    </div>
  ";

  if($select_type === '1'){
    $html = "
      <!doctype html>
      <html lang='en-US'>
        <head>

      <style>".$style."</style>

      </head>
    
      <body>
        ".$P1."

        ".$head."
    
        ".$body_1."

        <div class='body-2'>
          <table>
            <td>
            <p class='text-justify'>Por medio del presente, le solicito de la manera más atenta a, la cancelación en el sistema y/o base de datos de esta dirección General del Registro Civil, que se hayan generado del ".$ofi_ver." Número ".$ofi_ver_num." de fecha ".$fecha1.", inscrita ante la ".$ofi_reg." en el Municipio de ".$ofi_reg_mun.", Nuevo León.</b></p>
            <p class='text-justify'>Lo anterior, debido por un error involuntario, se duplicó dicho documento en el sistema, anexado a la presente petición por parte del Oficial correspondiente.</p>
            <p class='text-justify'>Sin otro particular quedo de usted, para cualquier duda o aclaración al respecto.</p>
            </td>
          </table>
        </div>

      <div class='signature-img'>    
        <table align='center'>
          <td>
              <p class='text-center'><img class='img-5' src=".$imagenBase64_5." alt='N/A'></p>
          </td>
        </table>
      </div>
      <div class='signature'>    
        <table align='center'>
          <td>
          <p class='text-center'>A T E N T A M E N T E</p>
          <p class='text-center'> </p><br>
          <p class='text-center'> </p><br>
          <p class='text-center'></p>
          <p class='text-center'>
            Monterrey, Nuevo León, ".$fecha."
          </p>
            </td>
        </table>
      </div>


    <div class='footer-1'>
      <table align='center'>
        <td>
          </p>
        </td>
      </table>
    </div>

    <div class='footer-2'>
      <table align='center'>
        <td>
          <p class='end-1 text-center'>LIC. SANDRA MARISOL MORENO MORENO</p>
          <p class='end-1 text-center'>DIRECCIÓN JURIDICA DE LA DIRECCION GENERAL</p>
          <p class='end-1 text-center'>DEL REGISTRO CIVIL EN EL ESTADO</p>
          <p class='end-2 text-center'>www.nl.gob.mx | Tel. 8120332880 / 2020338435</p>
          <p class='end-2 text-center'>Pabellón Ciudadano, planta baja, Washington 2000, Obrera, Monterrey, Nuevo León, C.P.64010</p>
          <p class='end-2 text-center'>@gobiernodenuevoleon</p>
        </td>
      </table>
    </div>
      </body>
      </html>
    ";
  }elseif($select_type === '2'){
    $html = "
      <!doctype html>
      <html lang='en-US'>
        <head>

      <style>".$style."</style>

      </head>
    
      <body>
        ".$P1."

        ".$head."
    
        ".$body_1."

        <div class='body-2'>
          <table>
            <td>
            <p class='text-justify'>Por medio del presente, le solicito de la manera más atenta, la habilitación de la clave de acceso al sistema SID, para el ".$ofi_reg." del Registro Civil en el Municipio de ".$ofi_reg_mun.", Nuevo León, lo anterior solo y exclusivamente para la impresión y corrección del acta en el sistema y/o base de datos de esta Dirección General del Registro Civil, del ".$ofi_ver.", Con número ".$ofi_ver_num." de fecha ".$fecha1.", inscrita ante dicha oficialía.</p>
            <p class='text-justify'>Lo anterior en virtud de que, debido a que fue imposible finalizarlo, dejando el acta en cuestión sin puntos resolutivos, anexado a la presente petición por parte de la Oficial correspondiente.</p>
            <p class='text-justify'>Sin otro particular quedo de usted, para cualquier duda o aclaración al respecto.</p>
            </td>
          </table>
        </div>

      <div class='signature-img'>    
        <table align='center'>
          <td>
              <p class='text-center'><img class='img-5' src=".$imagenBase64_5." alt='N/A'></p>
          </td>
        </table>
      </div>
      <div class='signature'>    
        <table align='center'>
          <td>
          <p class='text-center'>A T E N T A M E N T E</p>
          <p class='text-center'> </p><br>
          <p class='text-center'> </p><br>
          <p class='text-center'></p>
          <p class='text-center'>
            Monterrey, Nuevo León, ".$fecha."
          </p>
            </td>
        </table>
      </div>


    <div class='footer-1'>
      <table align='center'>
        <td>
          </p>
        </td>
      </table>
    </div>

    <div class='footer-2'>
      <table align='center'>
        <td>
          <p class='end-1 text-center'>LIC. SANDRA MARISOL MORENO MORENO</p>
          <p class='end-1 text-center'>DIRECCIÓN JURIDICA DE LA DIRECCION GENERAL</p>
          <p class='end-1 text-center'>DEL REGISTRO CIVIL EN EL ESTADO</p>
          <p class='end-2 text-center'>www.nl.gob.mx | Tel. 8120332880 / 2020338435</p>
          <p class='end-2 text-center'>Pabellón Ciudadano, planta baja, Washington 2000, Obrera, Monterrey, Nuevo León, C.P.64010</p>
          <p class='end-2 text-center'>@gobiernodenuevoleon</p>
        </td>
      </table>
    </div>
      </body>
      </html>
    ";
    }

  $fontDirectory = 'libs\css\front\BSFM';
// Paper size & orientation
  $dompdf->getFontMetrics()->registerFont(
    //['family' => 'Branding SF Medium','style' => 'normal', 'weight' => 'bold', 'variant' => 'normal'],//
    ['family' => 'Branding SF Medium'],$fontDirectory. '/Branding-SF-Medium.ttf');
  $dompdf->getFontMetrics()->registerFont(['family' => 'Branding SF W05 Bold','style' => 'normal', 'weight' => 'normal', 'variant' => 'normal'],$fontDirectory. '/Branding-SF-Bold.ttf');
  $dompdf->getFontMetrics()->registerFont(['family' => 'Blatant Bold','style' => 'normal', 'weight' => 'normal', 'variant' => 'normal'],$fontDirectory. '/Blatant-Bold.ttf');
  $dompdf->getFontMetrics()->registerFont(['family' => 'Branding SF Light','style' => 'normal', 'weight' => 'normal', 'variant' => 'normal'],$fontDirectory. '/Branding-SF-Light.ttf');
  $dompdf->getFontMetrics()->registerFont(['family' => 'Branding SF SemiLight','style' => 'normal', 'weight' => 'normal', 'variant' => 'normal'],$fontDirectory. '/Branding-SF-Semilight.ttf');
    
$dompdf->loadhtml($html);
// Render the PDF
$dompdf->render();
// Stream the file directly for download
$dompdf->stream($doc_name, ["Attachment" => true]);
exit;