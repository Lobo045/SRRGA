<?php
require_once 'libs/composer/vendor/autoload.php';
  require_once('includes/load.php');

use Dompdf\Dompdf;
use Dompdf\Options;

  $meses = ["","Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
  $doc          = (int)$_GET['doc'];

  $doc_A              = find_by_id_ø($doc);

  $ofi_num           = remove_junk(ucfirst($doc_A[0]['ofi_num']));
  $ofi_ver           = remove_junk(ucfirst($doc_A[0]['ofi_ver']));
  $ofi_ver_num           = remove_junk(ucfirst($doc_A[0]['ofi_ver_num']));
  $ofi_date           = remove_junk(ucfirst($doc_A[0]['ofi_date']));
  $select_type        = remove_junk($doc_A[0]['select_type']);


  
  $fecha = $data_day." de ".$monthName." de ".$data_year;  $delimiter = "-";
  $data = explode($delimiter, $ofi_date);


  $fecha1 = $data[2]." de ".$meses[(int)$data[1]]." de ".$data[0];  

  $ofi_reg           = remove_junk(ucfirst($doc_A[0]['ofi_reg']));
  $ofi_reg_mun           = remove_junk(ucfirst($doc_A[0]['ofi_reg_mun']));


  // $data_month         = remove_junk(ucfirst($doc_A[0]['data_month']));

  $id_atn             = remove_junk(ucfirst($doc_A[0]['id_atn']));
  $doc_ans            = find_by_id_ans_ø($id_atn);

  $data_day           = remove_junk(ucfirst($doc_ans[0]['data_day']));
  $data_month         = remove_junk(ucfirst($doc_ans[0]['data_month']));
  $monthName          = $meses[$data_month];
  $data_year          = remove_junk(ucfirst($doc_ans[0]['data_year']));
  $respuesta          = remove_junk(ucfirst($doc_ans[0]['respuesta']));
  $mas_info           = remove_junk(ucfirst($doc_ans[0]['mas_info']));
  $ofi_doc            = remove_junk(ucfirst($doc_ans[0]['ofi_doc']));
  $puesto             = remove_junk(strtoupper($doc_ans[0]['puesto']));
  $id_user            = remove_junk(strtoupper($doc_ans[0]['id_user']));

  
  // $respuesta_1 = "data:image/svg;base64," . base64_encode(file_get_contents($respuesta));
  // $respuesta_1 =   $respuesta
  // $id_user           = remove_junk(ucfirst($doc_ans[0]['id_user']));
  $userInfo          = get_user_byid_ø($id_user);
  $name              = remove_junk(ucfirst($userInfo[0]['name']));
  $ap_pat            = remove_junk(ucfirst($userInfo[0]['ap_pat']));
  $ap_mat            = remove_junk(ucfirst($userInfo[0]['ap_mat']));
  $fullName          = strtoupper($name." ".$ap_pat." ".$ap_mat);
  $sign              = remove_junk($userInfo[0]['sign_image']).".png";

  // $name                = remove_junk(ucfirst($user[0]['name']));
  // $last1                = remove_junk(ucfirst($user[0]['ap_pat']));
  // $last2                = remove_junk(ucfirst($user[0]['ap_mat']));
  // $fullName           = strtoupper($name." ".$last1." ".$last2);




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

  $imagenBase64_5 = "data:image/png;base64,".base64_encode(file_get_contents($sign));

  $imagenBase64_6 = "data:image/png;base64," . base64_encode(file_get_contents($respuesta)); 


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
    max-width: 80%;
    height: auto;
    display: block;
    margin: 0 auto;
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
        <p class='intro'>Of. ".$ofi_doc."
        <p class='intro'>Monterrey, Nuevo León a  ".$fecha." </p>
      </div>
      </div>
    </div>
  ";
  $body_1 = "
    <div class='body-1'>
      <table>
        <td>
          <p class='intro'>LIC. SANDRA MARISOL MORENO MORENO</p>
          <p class='intro'>COORDINADORA JURÍDICA DE LA</p>
          <p class='intro'>DIRECCION GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>PRESENTE.- </p>
        </td>
      </table>
    </div>
  ";
if($select_type === '0'){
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
            <p class='text-justify'>Por medio del presente se procede a realizar lo solicito en oficio 1234567890, solicitando información de los Persona, Persona oficio remitido por el departamento jurídico de la dirección del registro civil y del cual se anexa imagen en él solicitan remitir información de algún acta de nacimiento de la antes mencionada.</b></p>
            <p class='text-justify'>información sobre hijos de Persona y/o Persona:</b></p>

            <p class='text-justify'><img class='img-6' src=".$imagenBase64_6." alt=' '></b></p>

            <p class='text-justify'>".$mas_info."</p>
            <p class='text-justify'>Sin otro particular quedo de Usted, para cualquier duda o aclaración al respecto.</p>

            </td>
          </table>
        </div>

      <div class='signature-img'>    
        <table align='center'>
          <td>
              <p class='text-center'><img class='img-5' src=".$imagenBase64_5." alt=' '></p>
          </td>
        </table>
      </div>
      <div class='signature'>    
        <table align='center'>
          <td>
            <p class='text-center'>A T E N T A M E N T E</p>
            <p class='text-center'></p>
            <p class='text-center'></p>
            <p class='text-center'>".$fullName." ".$puesto."</p>
            <p class='text-center'>".$ofi_pues." DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE NUEVO LEÓN</p>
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
          <p class='end-1 text-center'>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='end-1 text-center'>SUBSECRETARÍA DE ASUNTOS JURÍDICOS Y ATENCIÓN CIUDADANA</p>
          <p class='end-2 text-center'>www.nl.gob.mx | Tel. 8120332880 / 2020338435</p>
          <p class='end-2 text-center'>Pabellón Ciudadano Piso 3, Washington 2000, Obrera, Monterrey, Nuevo León,
            C.P.64010</p>
          <p class='end-2 text-center'>@gobiernodenuevoleon</p>
        </td>
      </table>
    </div>
      </body>
      </html>
    ";
}
if($select_type === '2'){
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
            <p class='text-justify'>Por medio de la presente se le da contestación al oficio ".$ofi_num." donde se le informa que se procedió a habilitar la clave de acceso al sistema SID para impresión y corrección de ".$ofi_ver." correspondiente a el acta No. ".$ofi_ver_num." de fecha de ".$fecha1." correspondiente a la ".$ofi_reg." de ".$ofi_reg_mun.".</b></p>
            <p class='text-justify'>Sin otro particular quedo de Usted, para cualquier duda o aclaración al respecto.</p>
            <p class='text-justify'><img class='img-6' src=".$imagenBase64_6." alt=' '></b></p>

            <p class='text-justify'>".$mas_info."</p>
            </td>
          </table>
        </div>

      <div class='signature-img'>    
        <table align='center'>
          <td>
              <p class='text-center'><img class='img-5' src=".$imagenBase64_5." alt=' '></p>
          </td>
        </table>
      </div>
      <div class='signature'>    
        <table align='center'>
          <td>
            <p class='text-center'>A T E N T A M E N T E</p>
            <p class='text-center'></p>
            <p class='text-center'></p>
            <p class='text-center'>".$fullName." ".$puesto."</p>
            <p class='text-center'>".$ofi_pues." DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE NUEVO LEÓN</p>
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
          <p class='end-1 text-center'>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='end-1 text-center'>SUBSECRETARÍA DE ASUNTOS JURÍDICOS Y ATENCIÓN CIUDADANA</p>
          <p class='end-2 text-center'>www.nl.gob.mx | Tel. 8120332880 / 2020338435</p>
          <p class='end-2 text-center'>Pabellón Ciudadano Piso 3, Washington 2000, Obrera, Monterrey, Nuevo León,
            C.P.64010</p>
          <p class='end-2 text-center'>@gobiernodenuevoleon</p>
        </td>
      </table>
    </div>
      </body>
      </html>
    ";
}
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
    
        <div class='body-2'>
          <table>
            <td>
            <p class='text-justify'>Por medio de la presente se le da contestación al oficio ".$ofi_num." donde se le informa que se procedió a inhabilitar la clave de acceso al sistema SID para impresión y corrección de ".$ofi_ver." correspondiente a el acta No. ".$ofi_ver_num." de fecha de ".$fecha1." correspondiente a la ".$ofi_reg." de ".$ofi_reg_mun.".</b></p>
            <p class='text-justify'>Sin otro particular quedo de Usted, para cualquier duda o aclaración al respecto.</p>
            <p class='text-justify'><img class='img-6' src=".$imagenBase64_6." alt=' '></b></p>

            <p class='text-justify'>".$mas_info."</p>
            </td>
          </table>
        </div>

      <div class='signature-img'>    
        <table align='center'>
          <td>
              <p class='text-center'><img class='img-5' src=".$imagenBase64_5." alt=' '></p>
          </td>
        </table>
      </div>
      <div class='signature'>    
        <table align='center'>
          <td>
            <p class='text-center'>A T E N T A M E N T E</p>
            <p class='text-center'></p>
            <p class='text-center'></p>
            <p class='text-center'>".$fullName." ".$puesto."</p>
            <p class='text-center'>".$ofi_pues." DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE NUEVO LEÓN</p>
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
          <p class='end-1 text-center'>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='end-1 text-center'>SUBSECRETARÍA DE ASUNTOS JURÍDICOS Y ATENCIÓN CIUDADANA</p>
          <p class='end-2 text-center'>www.nl.gob.mx | Tel. 8120332880 / 2020338435</p>
          <p class='end-2 text-center'>Pabellón Ciudadano Piso 3, Washington 2000, Obrera, Monterrey, Nuevo León,
            C.P.64010</p>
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