<?php
require_once 'libs/composer/vendor/autoload.php';
  require_once('includes/load.php');

use Dompdf\Dompdf;
use Dompdf\Options;

  $doc          = (int)$_GET['doc'];
  $id_pdf            = $doc;
  $user         =current_user();

  $pdf_result            = Δ_table_sql_pdf($id_pdf);
  $select_type          =remove_junk(ucfirst($pdf_result[0]['select_type']));
  $nombre_pdf          = remove_junk(ucfirst($pdf_result[0]['nombre_pdf']));
  $useradd_t           = remove_junk(ucfirst($pdf_result[0]['useradd_t']));
  $userposition_t      = remove_junk(ucfirst($pdf_result[0]['userposition_t']));
  $date_ofi            = remove_junk(ucfirst($pdf_result[0]['date_ofi']));
  $data_4_t            = remove_junk(ucfirst($pdf_result[0]['data_4_t']));
  $data_9              = remove_junk(ucfirst($pdf_result[0]['data_9']));
  $data_11_f           = remove_junk(ucfirst($pdf_result[0]['data_11_f']));
  $data_12             = remove_junk(ucfirst($pdf_result[0]['data_12']));
  $data_20             = remove_junk(ucfirst($pdf_result[0]['data_20']));
  $data_us_applicant   = remove_junk(ucfirst($pdf_result[0]['data_us_applicant']));
  $data_depende        = remove_junk(ucfirst($pdf_result[0]['data_depende']));
  $data_us_sub         = remove_junk(ucfirst($pdf_result[0]['data_us_sub']));
  $data_us_par         = remove_junk(ucfirst($pdf_result[0]['data_us_par']));
  $date_mouth          = remove_junk(ucfirst($pdf_result[0]['date_mouth']));
  $date_year           = remove_junk(ucfirst($pdf_result[0]['date_year']));
  $data_id_int         = remove_junk(ucfirst($pdf_result[0]['data_id_int']));

  $sign                = remove_junk(ucfirst($pdf_result[0]['sign']));
  // $nombreImagen_1         = remove_junk(ucfirst($pdf_result[0]['foto1']));
  // $nombreImagen_2         = remove_junk(ucfirst($pdf_result[0]['foto2']));
  // $nombreImagen_3         = remove_junk(ucfirst($pdf_result[0]['foto3']));
  // $nombreImagen_4         = remove_junk(ucfirst($pdf_result[0]['foto4']));
  

  //Si solo hay un concepto se borra el numero 
  if($data_20 == 1){
      $data_200 = " ";
  }else{
    $data_200 = " {$data_20}";
  }




  // $sign           = remove_junk(ucfirst($user['sign_image']));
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
      font-size: 9pt;
    }

    .body-2 {
      top: 270px;
      width: 100%;
      position: absolute;
      font-size: 10pt;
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
      <h1><img class='img-1' src=".$imagenBase64_1." alt='N/A'><img class='img-2' src=".$imagenBase64_2." alt='RGA'></h1>
    </div>
    <div class='pull-right'>
      <h1><img class='img-3' src=".$imagenBase64_3." alt='N/A'></h1>
      <p> </p>
      <p> </p>
      <p>Control: ".$data_id_int."</p>
    </div>
    </div>  
  ";
  $body_1 = "
    <div class='body-1'>
      <table>
        <td>
          <p class='intro'>A LA C. COORDINADORA JURÍDICA DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>AL C. COORDINADOR DE ATENCIÓN AL USUARIO DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>AL C. COORDINADOR DE OFICIAÍAS DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
        </td>
      </table>
    </div>
  ";
  if($prueba === '1'){//Prueba documento no valido
    $P1 = "
      <div class='background-img'>    
      <table align='center'>
        <td>
          <p class='text-center'><img class='img-6' src=".$imagenBase64_b." alt='N/A'></p>
        </td>
      </table>
      </div>";
  }
  if($select_type === '1'){//Particular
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
            <p class='text-justify'>En atención a la solicitud presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en esta Dirección, misma por la que peticiona el exento de pago de derechos por el concepto de <a class='t-letter'>".$data_200."</a> <a class='t-letter'>".$data_4_t."</a>;  al respecto, se solicita lo siguiente:</p>
            <p class='text-justify'>Para el efecto de realizar con transparencia una correcta aplicación del subsidio otorgado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, esta Dirección General solicita la validación y visto bueno de la solicitud remitida por el solicitante, particularmente para que sea otorgado el subsidio.</p>
            <p class='text-justify'>1.- La Coordinación de Oficialías, analice que se cumpla con los requisitos registrales en caso de ser solicitada una inscripción. En caso de ser solicitado algún trámite que no sea considerado legalmente una inscripción de acta, valore el impacto del servicio frente a las oficialías del Estado y en cualquier caso  valide dando visto bueno para tal efecto.</p>
            <p class='text-justify'>2.- La Coordinación de Atención al Usuario, valide la identidad del solicitante con el servicio peticionado y otorgue el visto bueno y confirme que el subsidio se pueda generar.</p>
            <p class='text-justify'>3.- La Coordinación Jurídica, fundamente legalmente a fin de que otorgue su visto bueno para proporcionar el exento de pago de derechos en base a las manifestaciones expresadas por el solicitante, y de ser procedente valide el subsidio.</p>
            <p class='text-justify'>Lo anterior es necesario para generar seguridad Jurídica y administrativa, de no contar con los vistos buenos y validación de las tres coordinaciones, el suscrito Director del Registro Civil no exentara las peticiones presentadas a esta Dirección.</p>
            <p class='text-justify'>Sin otro particular, me despido de Usted agradeciendo las atenciones y a espera de su valiosa dictaminación en el ámbito de su competencia administrativa.</p>
            <p></p>
            <p></p>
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
              <p class='text-center'> </p>
              <p class='text-center'> </p>
              <p class='text-center'>".$texto = mb_strtoupper($useradd_t)."</p>
              <p class='text-center'>".$texto = mb_strtoupper($userposition_t)." DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE NUEVO LEÓN</p>
              <p class='text-center'>".$date_ofi."</p>
              </td>
          </table>
        </div>
    
    
        <div class='footer-1'>
          <table align='center'>
            <td>
              <p class='text-center'><img class='img-4' src=".$imagenBase64_4." alt='N/A'></p>
            </td>
          </table>
        </div>

        <div class='footer-2'>
          <table align='center'>
            <td>
              <p class='end-1 text-center'>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
              <p class='end-1 text-center'>SUBSECRETARÍA DE ASUNTOS JURÍDICOS Y ATENCIÓN CIUDADANA</p>
              <p class='end-2 text-center'>www.nl.gob.mx | Tel. 8120332880 / 2020338435</p>
              <p class='end-2 text-center'>Pabellón Ciudadano Piso 3, Washington 2000, Obrera, Monterrey, Nuevo León, C.P.64010</p>
              <p class='end-2 text-center'>@gobiernodenuevoleon</p>
            </td>
          </table>
        </div>
      </body>
      </html>
    ";
  }
  else if($select_type === '2'){//Dependencia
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
            <p class='text-justify'>En atencion a la solicitud presentada por ".$data_11_f."<a class='t-letter'>".$data_us_applicant.", ".$data_9."</a><a class='t-letter'>".$data_depende."</a> con el número de oficio <a class='t-letter'>".$data_12."</a> en esta Dirección, misma por la que peticiona <a class='t-letter'>".$data_us_sub."</a> el exento de pago de derechos por el concepto de<a class='t-letter'>".$data_200."</a> <a class='t-letter'>".$data_4_t."</a>; al respecto, se solicita lo siguiente:</p>
            <p class='text-justify'>Para el efecto de realizar con transparencia una correcta aplicación del subsidio otorgado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, esta Dirección General solicita la validación y visto bueno de la solicitud remitida por el solicitante, particularmente para que sea otorgado el subsidio.</p>
            <p class='text-justify'>1.- La Coordinación de Oficialías, analice que se cumpla con los requisitos registrales; en caso de ser solicitada una inscripción. En caso de ser solicitado algún trámite que no sea considerado legalmente una inscripción de acta, valore el impacto del servicio frente a las oficialías del Estado y en cualquier caso valide dando visto bueno para tal efecto.</p>
            <p class='text-justify'>2.- La Coordinación de Atención al Usuario, valide la identidad del solicitante con el servicio peticionado y otorgue el visto bueno y confirme que el subsidio se pueda generar.</p>
            <p class='text-justify'>3.- La Coordinación Jurídica, fundamente legalmente a fin de que otorgue su visto bueno para proporcionar el exento de pago de derechos en base a las manifestaciones expresadas por el solicitante, y de ser procedente valide el subsidio.</p>
            <p class='text-justify'>Lo anterior es necesario para generar seguridad jurídica y administrativa, de no contar con los vistos buenos y validación de las tres coordinaciones, el suscrito Director del Registro Civil no exentara las peticiones presentadas a esta Dirección.</p>
            <p class='text-justify'>Así mismo, en atención a que la solicitud es realizada por una Institución Pública, se solicita el apoyo e intervención del Enlace Interinstitucional de esta Dirección General, para el efecto de que se realice las gestiones internas correspondientes para la validación de la petición institucional, que cumpla con los requisitos y la elaboración de la respectiva contestación como parte de la colaboración con nuestro Director General del Registro Civil del Estado.</p>
            <p class='text-justify'>Sin otro particular, me despido de Usted agradeciendo las atenciones y a la espera de su valiosa dictaminación en el ámbito de su competencia administrativa.</p>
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
              <p class='text-center'> </p>
              <p class='text-center'> </p>
              <p class='text-center'>".$texto = mb_strtoupper($useradd_t)."</p>
              <p class='text-center'>".$texto = mb_strtoupper($userposition_t)." DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE NUEVO LEÓN</p>
              <p class='text-center'>".$date_ofi."</p>
              </td>
          </table>
        </div>
    
    
        <div class='footer-1'>
          <table align='center'>
            <td>
              <p class='text-center'><img class='img-4' src=".$imagenBase64_4." alt='N/A'></p>
            </td>
          </table>
        </div>

        <div class='footer-2'>
          <table align='center'>
            <td>
              <p class='end-1 text-center'>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
              <p class='end-1 text-center'>SUBSECRETARÍA DE ASUNTOS JURÍDICOS Y ATENCIÓN CIUDADANA</p>
              <p class='end-2 text-center'>www.nl.gob.mx | Tel. 8120332880 / 2020338435</p>
              <p class='end-2 text-center'>Pabellón Ciudadano Piso 3, Washington 2000, Obrera, Monterrey, Nuevo León, C.P.64010</p>
              <p class='end-2 text-center'>@gobiernodenuevoleon</p>
            </td>
          </table>
        </div>
      </body>
      </html>
    ";
  }
  else if($select_type === '3'){//SARS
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
            <p class='text-justify'>En atencion a la solicitud presentada por ".$data_11_f."<a class='t-letter'>".$data_us_applicant.", ".$data_9."</a><a class='t-letter'>".$data_depende."</a><a class='t-letter'>".$data_us_par."</a> a esta Dirección misma por la que peticiona el exento de pago de derechos por concepto de<a class='t-letter'>".$data_200."</a> <a class='t-letter'>".$data_4_t." a causa de la enfermedad denominada SARS-CoV-2(COVID-19)</a> correspondiente al mes de <a class='t-letter'>".$date_mouth." del ".$date_year."</a>; al respecto, se solicita lo siguiente:</p>
            <p class='text-justify'>Para el efecto de realizar con transparencia una correcta aplicación del subsidio otorgado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, esta Dirección General solicita la validación y visto bueno de la solicitud remitida por el solicitante, particularmente para que sea otorgado el subsidio.</p>
            <p class='text-justify'>1.- La Coordinación de Oficialías, analice que se cumpla con los requisitos registrales en caso de ser solicitada una inscripción. En caso de ser solicitado algún trámite que no sea considerado legalmente una inscripción de acta, valore el impacto del servicio frente a las oficialías del Estado y en cualquier caso valide dando visto bueno para tal efecto.</p>
            <p class='text-justify'>2.- La Coordinación de Atención al Usuario, valide la identidad del solicitante con el servicio peticionado y otorgue el visto bueno confirme que el subsidio se pueda generar.</p>
            <p class='text-justify'>3.- La Coordinación Jurídica, fundamente legalmente a fin de que otorgue su visto bueno para proporcionar el exento de pago de derechos en base a las manifestaciones expresadas por el solicitante, y de ser procedente valide el subsidio.</p>
            <p class='text-justify'>Lo anterior es necesario para generar seguridad Jurídica y administrativa, de no contar con los vistos buenos y validación de las tres coordinaciones, el suscrito Director del Registro Civil no exentara las peticiones presentadas a esta Dirección.</p>
            <p class='text-justify'>Sin otro particular, me despido de Usted agradeciendo las atenciones y a espera de su valiosa dictaminación en el ámbito de su competencia administrativa.</p>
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
              <p class='text-center'> </p>
              <p class='text-center'> </p>
              <p class='text-center'>".$texto = mb_strtoupper($useradd_t)."</p>
              <p class='text-center'>".$texto = mb_strtoupper($userposition_t)." DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE NUEVO LEÓN</p>
              <p class='text-center'>".$date_ofi."</p>
              </td>
          </table>
        </div>
    
    
        <div class='footer-1'>
          <table align='center'>
            <td>
              <p class='text-center'><img class='img-4' src=".$imagenBase64_4." alt='N/A'></p>
            </td>
          </table>
        </div>

        <div class='footer-2'>
          <table align='center'>
            <td>
              <p class='end-1 text-center'>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
              <p class='end-1 text-center'>SUBSECRETARÍA DE ASUNTOS JURÍDICOS Y ATENCIÓN CIUDADANA</p>
              <p class='end-2 text-center'>www.nl.gob.mx | Tel. 8120332880 / 2020338435</p>
              <p class='end-2 text-center'>Pabellón Ciudadano Piso 3, Washington 2000, Obrera, Monterrey, Nuevo León, C.P.64010</p>
              <p class='end-2 text-center'>@gobiernodenuevoleon</p>
            </td>
          </table>
        </div>
      </body>
      </html>
    ";
  }
  else if($select_type === '4'){//Modulo 10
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
            <p class='text-justify'>En atencion a la solicitud presentada a esta Dirección por ".$data_11_f."<a class='t-letter'>".$data_us_applicant.", ".$data_9."</a> con el número de oficio <a class='t-letter'>".$data_12."</a>, en el que solicita el exento de pago de derechos por el concepto de<a class='t-letter'>".$data_200."</a> <a class='t-letter'>".$data_4_t."</a> registradas en el mes de <a class='t-letter'>".$date_mouth." del ".$date_year."</a>, en el módulo adscrito a dicha oficialía; al respecto, se solicita lo siguiente:</p>
            <p class='text-justify'>Para el efecto de realizar con transparencia una correcta aplicación  del subsidio otorgado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, esta Dirección General solicita la validación y visto bueno de la solicitud remitida por el solicitante, particularmente para que sea otorgado el subsidio.</p>
            <p class='text-justify'>1.- La Coordinación de Oficialías, analice que se cumpla con los requisitos registrales en caso de ser solicitada una inscripción. En caso de ser solicitado algún trámite que no sea considerado legalmente una inscripción de acta, valore el impacto del servicio frente a las oficialías del Estado y en cualquier caso valide dando visto bueno para tal efecto.</p>
            <p class='text-justify'>2.- La Coordinación de Atención al Usuario, valide la identidad del solicitante con el servicio peticionado y otorgue el visto bueno y confirme que el subsidio se pueda generar.</p>
            <p class='text-justify'>3.- La Coordinación Jurídica, fundamente legalmente a fin de que otorgue su visto bueno para proporcionar el exento de pago de derechos en base a las manifestaciones expresadas por el solicitante, y de ser procedente valide el subsidio.</p>
            <p class='text-justify'>Lo anterior es necesario para generar seguridad Jurídica y administrativa, de no contar con los vistos buenos y validación de las tres coordinaciones, el suscrito Director del Registro Civil no exentara las peticiones presentadas a esta Dirección.</p>
            <p class='text-justify'>Sin otro particular, me despido de Usted agradeciendo las atenciones y a espera de su valiosa dictaminación en el ámbito de su competencia administrativa.</p>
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
              <p class='text-center'> </p>
              <p class='text-center'> </p>
              <p class='text-center'>".$texto = mb_strtoupper($useradd_t)."</p>
              <p class='text-center'>".$texto = mb_strtoupper($userposition_t)." DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE NUEVO LEÓN</p>
              <p class='text-center'>".$date_ofi."</p>
              </td>
          </table>
        </div>
    
    
        <div class='footer-1'>
          <table align='center'>
            <td>
              <p class='text-center'><img class='img-4' src=".$imagenBase64_4." alt='N/A'></p>
            </td>
          </table>
        </div>

        <div class='footer-2'>
          <table align='center'>
            <td>
              <p class='end-1 text-center'>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
              <p class='end-1 text-center'>SUBSECRETARÍA DE ASUNTOS JURÍDICOS Y ATENCIÓN CIUDADANA</p>
              <p class='end-2 text-center'>www.nl.gob.mx | Tel. 8120332880 / 2020338435</p>
              <p class='end-2 text-center'>Pabellón Ciudadano Piso 3, Washington 2000, Obrera, Monterrey, Nuevo León, C.P.64010</p>
              <p class='end-2 text-center'>@gobiernodenuevoleon</p>
            </td>
          </table>
        </div>
      </body>
      </html>
    ";
  }
  else if($select_type === '5'){//Matrimonios Colectivos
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
            <p class='text-justify'>En atencion a la solicitud presentada por ".$data_11_f."<a class='t-letter'>".$data_us_applicant.", ".$data_9."</a><a class='t-letter'>".$data_depende."</a>con el número de oficio <a class='t-letter'>".$data_12."</a> en esta Dirección, misma por la que peticiona el exento de pago de derechos por el concepto de <a class='t-letter'>".$data_200."</a> <a class='t-letter'>".$data_4_t."</a>; al respecto, se solicita lo siguiente:</p>
            <p class='text-justify'>Para el efecto de realizar con transparencia una correcta aplicación del subsidio otorgado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, esta Dirección General solicita la validación y visto bueno de la solicitud remitida por el solicitante, particularmente para que sea otorgado el subsidio.</p>
            <p class='text-justify'>1.- La Coordinación de Oficialías, analice que se cumpla con los requisitos registrales en caso de ser solicitada una inscripción. En caso de ser solicitado algún trámite que no sea considerado legalmente una inscripción de acta, valore el impacto del servicio frente a las oficialías del Estado y en cualquier caso valide dando visto bueno para tal efecto.</p>
            <p class='text-justify'>2.- La Coordinación de Atención al Usuario, valide la identidad del solicitante con el servicio peticionado y otorgue el visto bueno y confirme que el subsidio se pueda generar.</p>
            <p class='text-justify'>3.- La Coordinación Jurídica, fundamente legalmente a fin de que otorgue su visto bueno para proporcionar el exento de pago de derechos en base a las manifestaciones expresadas por el solicitante, y de ser procedente valide el subsidio.</p>
            <p class='text-justify'>Lo anterior es necesario para generar seguridad Jurídica y administrativa, de no contar con los vistos buenos y validación de las tres coordinaciones, el suscrito Director del Registro Civil no exentara las peticiones presentadas a esta Dirección.</p>
            <p class='text-justify'>Sin otro particular, me despido de Usted agradeciendo las atenciones y a espera de su valiosa dictaminación en el ámbito de su competencia administrativa.</p>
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
              <p class='text-center'> </p>
              <p class='text-center'> </p>
              <p class='text-center'>".$texto = mb_strtoupper($useradd_t)."</p>
              <p class='text-center'>".$texto = mb_strtoupper($userposition_t)." DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE NUEVO LEÓN</p>
              <p class='text-center'>".$date_ofi."</p>
              </td>
          </table>
        </div>
    
    
        <div class='footer-1'>
          <table align='center'>
            <td>
              <p class='text-center'><img class='img-4' src=".$imagenBase64_4." alt='N/A'></p>
            </td>
          </table>
        </div>

        <div class='footer-2'>
          <table align='center'>
            <td>
              <p class='end-1 text-center'>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
              <p class='end-1 text-center'>SUBSECRETARÍA DE ASUNTOS JURÍDICOS Y ATENCIÓN CIUDADANA</p>
              <p class='end-2 text-center'>www.nl.gob.mx | Tel. 8120332880 / 2020338435</p>
              <p class='end-2 text-center'>Pabellón Ciudadano Piso 3, Washington 2000, Obrera, Monterrey, Nuevo León, C.P.64010</p>
              <p class='end-2 text-center'>@gobiernodenuevoleon</p>
            </td>
          </table>
        </div>
      </body>
      </html>
    ";
  }

  if($select_type === '6'){//Particular Organizacion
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
            <p class='text-justify'>En atención a la solicitud presentada por ".$data_11_f."<a class='t-letter'>".$data_us_applicant.", ".$data_9."</a> en esta Dirección, misma por la que peticiona el exento de pago de derechos por el concepto de <a class='t-letter'>".$data_200."</a> <a class='t-letter'>".$data_4_t."</a>;  al respecto, se solicita lo siguiente:</p>
            <p class='text-justify'>Para el efecto de realizar con transparencia una correcta aplicación del subsidio otorgado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, esta Dirección General solicita la validación y visto bueno de la solicitud remitida por el solicitante, particularmente para que sea otorgado el subsidio.</p>
            <p class='text-justify'>1.- La Coordinación de Oficialías, analice que se cumpla con los requisitos registrales en caso de ser solicitada una inscripción. En caso de ser solicitado algún trámite que no sea considerado legalmente una inscripción de acta, valore el impacto del servicio frente a las oficialías del Estado y valide en cualquier caso dando visto bueno para tal efecto.</p>
            <p class='text-justify'>2.- La Coordinación de Atención al Usuario, valide la identidad del solicitante con el servicio peticionado y otorgue el visto bueno y confirme que el subsidio se pueda generar.</p>
            <p class='text-justify'>3.- La Coordinación Jurídica, fundamente legalmente a fin de que otorgue su visto bueno para proporcionar el exento de pago de derechos en base a las manifestaciones expresadas por el solicitante, y de ser procedente valide el subsidio.</p>
            <p class='text-justify'>Lo anterior es necesario para generar seguridad Jurídica y administrativa, de no contar con los vistos buenos y validación de las tres coordinaciones, el suscrito Director del Registro Civil no exentara las peticiones presentadas a esta Dirección.</p>
            <p class='text-justify'>Sin otro particular, me despido de Usted agradeciendo las atenciones y a espera de su valiosa dictaminación en el ámbito de su competencia administrativa.</p>
            <p></p>
            <p></p>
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
              <p class='text-center'> </p>
              <p class='text-center'> </p>
              <p class='text-center'>".$texto = mb_strtoupper($useradd_t)."</p>
              <p class='text-center'>".$texto = mb_strtoupper($userposition_t)." DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE NUEVO LEÓN</p>
              <p class='text-center'>".$date_ofi."</p>
              </td>
          </table>
        </div>
    
    
        <div class='footer-1'>
          <table align='center'>
            <td>
              <p class='text-center'><img class='img-4' src=".$imagenBase64_4." alt='N/A'></p>
            </td>
          </table>
        </div>

        <div class='footer-2'>
          <table align='center'>
            <td>
              <p class='end-1 text-center'>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
              <p class='end-1 text-center'>SUBSECRETARÍA DE ASUNTOS JURÍDICOS Y ATENCIÓN CIUDADANA</p>
              <p class='end-2 text-center'>www.nl.gob.mx | Tel. 8120332880 / 2020338435</p>
              <p class='end-2 text-center'>Pabellón Ciudadano Piso 3, Washington 2000, Obrera, Monterrey, Nuevo León, C.P.64010</p>
              <p class='end-2 text-center'>@gobiernodenuevoleon</p>
            </td>
          </table>
        </div>
      </body>
      </html>
    ";
  }

  if($select_type === '7'){//Dependencia 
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
            <p class='text-justify'>En atencion a la solicitud presentada por ".$data_11_f."<a class='t-letter'>".$data_us_applicant.", ".$data_9."</a><a class='t-letter'>".$data_depende."</a>con el número de oficio <a class='t-letter'>".$data_12."</a> en esta Dirección, misma por la que peticiona<a class='t-letter'>".$data_us_sub."</a> el exento de pago de derechos por el concepto de<a class='t-letter'>".$data_200."</a> <a class='t-letter'>".$data_4_t."</a>; al respecto, se solicita lo siguiente:</p>
            <p class='text-justify'>Para el efecto de realizar con transparencia una correcta aplicación del subsidio otorgado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, esta Dirección General solicita la validación y visto bueno de la solicitud remitida por el solicitante, particularmente para que sea otorgado el subsidio.</p>
            <p class='text-justify'>1.- La Coordinación de Oficialías, analice que se cumpla con los requisitos registrales; en caso de ser solicitada una inscripción. En caso de ser solicitado algún trámite que no sea considerado legalmente una inscripción de acta, valore el impacto del servicio frente a las oficialías del Estado y en cualquier caso valide dando visto bueno para tal efecto.</p>
            <p class='text-justify'>2.- La Coordinación de Atención al Usuario, valide la identidad del solicitante con el servicio peticionado y otorgue el visto bueno y confirme que el subsidio se pueda generar.</p>
            <p class='text-justify'>3.- La Coordinación Jurídica, fundamente legalmente a fin de que otorgue su visto bueno para proporcionar el exento de pago de derechos en base a las manifestaciones expresadas por el solicitante, y de ser procedente valide el subsidio.</p>
            <p class='text-justify'>Lo anterior es necesario para generar seguridad jurídica y administrativa, de no contar con los vistos buenos y validación de las tres coordinaciones, el suscrito Director del Registro Civil no exentara las peticiones presentadas a esta Dirección.</p>
            <p class='text-justify'>Así mismo, en atención a que la solicitud es realizada por una Institución Pública, se solicita el apoyo e intervención del Enlace Interinstitucional de esta Dirección General, para el efecto de que se realice las gestiones internas correspondientes para la validación de la petición institucional, que cumpla con los requisitos y la elaboración de la respectiva contestación como parte de la colaboración con nuestro Director General del Registro Civil del Estado.</p>
            <p class='text-justify'>Sin otro particular, me despido de Usted agradeciendo las atenciones y a la espera de su valiosa dictaminación en el ámbito de su competencia administrativa.</p>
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
              <p class='text-center'> </p>
              <p class='text-center'> </p>
              <p class='text-center'>".$texto = mb_strtoupper($useradd_t)."</p>
              <p class='text-center'>".$texto = mb_strtoupper($userposition_t)." DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE NUEVO LEÓN</p>
              <p class='text-center'>".$date_ofi."</p>
              </td>
          </table>
        </div>
    
    
        <div class='footer-1'>
          <table align='center'>
            <td>
              <p class='text-center'><img class='img-4' src=".$imagenBase64_4." alt='N/A'></p>
            </td>
          </table>
        </div>

        <div class='footer-2'>
          <table align='center'>
            <td>
              <p class='end-1 text-center'>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
              <p class='end-1 text-center'>SUBSECRETARÍA DE ASUNTOS JURÍDICOS Y ATENCIÓN CIUDADANA</p>
              <p class='end-2 text-center'>www.nl.gob.mx | Tel. 8120332880 / 2020338435</p>
              <p class='end-2 text-center'>Pabellón Ciudadano Piso 3, Washington 2000, Obrera, Monterrey, Nuevo León, C.P.64010</p>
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
$dompdf->stream($nombre_pdf, ["Attachment" => true]);
exit;