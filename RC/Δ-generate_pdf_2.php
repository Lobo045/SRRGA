<?php
require 'libs\composer\vendor\autoload.php';
require_once('includes/load.php');

use Dompdf\Dompdf;
use Dompdf\Options;

  $doc          = (int)$_GET['doc'];
  $results_sub      = find_table_n_foreach('d_sub_cont_doc',$doc);
  $id_pdf            = remove_junk(ucfirst($results_sub['pdf_id']));

  $pdf_result        = Δ_table_sql($id_pdf);
  $area              = remove_junk(ucfirst($pdf_result[0]['area']));
  $nombre_pdf        = remove_junk(ucfirst($pdf_result[0]['nombre_pdf']));
  $select_type       = remove_junk(ucfirst($pdf_result[0]['select_type']));
  $data_id_int       = remove_junk(ucfirst($pdf_result[0]['data_id_int']));
  $userposition_t    = remove_junk(ucfirst($pdf_result[0]['userposition_t']));
  $useradd_t         = remove_junk(ucfirst($pdf_result[0]['useradd_t']));
  $data_20           = remove_junk(ucfirst($pdf_result[0]['data_20']));
  $data_4_t          = remove_junk(ucfirst($pdf_result[0]['data_4_t']));
  $data_11_f         = remove_junk(ucfirst($pdf_result[0]['data_11_f']));
  $data_us_applicant = remove_junk(ucfirst($pdf_result[0]['data_us_applicant']));
  $NoOficioFinal     = remove_junk(ucfirst($pdf_result[0]['NoOficioFinal']));
  $redaccion         = remove_junk(ucfirst($pdf_result[0]['redaccion']));
  $date_mouth        = remove_junk(ucfirst($pdf_result[0]['date_mouth']));
  $date_year         = remove_junk(ucfirst($pdf_result[0]['date_year']));
  $data_9            = remove_junk(ucfirst($pdf_result[0]['data_9']));
  $date_ofi          = remove_junk(ucfirst($pdf_result[0]['date_ofi']));
  $visible_doc       = remove_junk(ucfirst($results_sub['file_type_rep']));

  $sign                   = remove_junk(ucfirst($pdf_result[0]['sign']));
  $nombreImagen_1         = remove_junk(ucfirst($pdf_result[0]['foto1']));
  $nombreImagen_2         = remove_junk(ucfirst($pdf_result[0]['foto2']));
  $nombreImagen_3         = remove_junk(ucfirst($pdf_result[0]['foto3']));
  $nombreImagen_4         = remove_junk(ucfirst($pdf_result[0]['foto4']));

  //Si solo hay un concepto se borra el numero 
  if($data_20 == 1){
      $data_200 = "";
  }else{
    $data_200 = " {$data_20}";
  }



  // $file_type_rep     = remove_junk(ucfirst($results_sub['file_type_rep']));

  // $user           = current_user();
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

  //La redaccion por default de Cordinacion de Oficaias es muy larga y la procesamos aqui en la aplicacion. (pasa como null en MySQL)
  if($area === '18' && $redaccion === ''){
    $redaccion = "de trámite, considerando que no existe inconveniente registral para la materialización <b class='t-letter'>".$data_4_t."</b> a las que hace referencia el solicitante, sin prejuicio de que a consideración de un tercero pueda someterse a los procedimientos establecidos por los artículos 134 y 135 del Código Civil para el Estado de Nuevo León, dejando bajo responsabilidad estricta del Oficial la elaboración de las respectivas anotaciones marginales lo cual será vigilado bajo el procedimiento respectivo";
  }

  // $select_type = '1';
  // $area ='21';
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

  $head = "<div class='head'>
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
  $body_1 = "<div class='body-1'>
    <table>
      <td>
        <p class='intro'>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
        <p class='intro'>DEL ESTADO DE NUEVO LEÓN</p>
        <p class='intro'>P R E S E N T E.-</p>
      </td>
    </table>
    </div>
  ";
  $footer_2 = "<div class='footer-2'>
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
  ";
  if($visible_doc == 0 || $visible_doc == 2){
    $P1 = "
      <div class='background-img'>    
      <table align='center'>
        <td>
          <p class='text-center'><img class='img-6' src=".$imagenBase64_b." alt='N/A'></p>
        </td>
      </table>
      </div>
    ";
    $S1 = "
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
            <p class='text-center'></p>
            <p class='text-center'></p>
            <p class='text-center'> Vista previa pendiente de firmar y liberar</p>
            <p class='text-center'>".$texto = mb_strtoupper($userposition_t)." DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE NUEVO LEÓN</p>
            </td>
        </table>
      </div>
    ";
  }
  if($visible_doc == 1 || $visible_doc == 4){
    $P1 = "";
    
    $S1 = "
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
            <p class='text-center'></p>
            <p class='text-center'></p>
            <p class='text-center'>".$texto = mb_strtoupper($useradd_t)."</p>
            <p class='text-center'>".$texto = mb_strtoupper($userposition_t)." DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE NUEVO LEÓN</p>
            </td>
        </table>
      </div>
    ";
  }
    //Datos Visibles
    if($select_type ==='1'|| $select_type ==='2'|| $select_type ==='3'|| $select_type === '6'){
      if($area ==='21'){//21: Juridico (personas de escasos recursos)
                $HTML = "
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_200."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, ".$redaccion.", apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
                <p class='text-justify'>Así mismo se funda en los artículos 188 de la Constitucion Politica del estado Libre y Soberano de Nuevo León, artículos 18 Apartado A, Fracción III, y 24, fracciones VI y XXXV de la Ley Orgánica de la Administración Pública del Estado de Nuevo León, así como lo dispuesto por el artículo 41 fracción III del Código Fiscal para el Estado de Nuevo León y el artículo 4 fracciones VI, XLI y XLII del Reglamento Interior de la Secretaría de Finanzas y Tesoreía Deneral del Estado. Por lo que queda a su facultad discrecional decretar la procedencia o improcedencia de dicha petición en los términos de los artículos 8 y 11 fracción Ide la Ley del Registro Civil para el Estado de Nuevo León, así como lo previsto por el artículo 41 fracciones II y XV del Reglamento Interior de la Secretaría General de Gobierno.</p>
                <p class='text-justify'>Sin otro particular quedo de Usted reiterando el compromiso institucional que se tiene con la dependencia que representamos.</p>
                <p></p>
                <p></p>
                </td>
              </table>
            </div>

            ".$S1."

            <div class='footer-1'>
              <table align='center'>
                <td>
                  <p class='text-center'><img class='img-4' src=".$imagenBase64_4." alt='N/A'></p>
                </td>
              </table>
            </div>

            ".$footer_2."
          </body>
          </html>
        ";
      } 
      else if($area === '4'){//4: Atencion al Usuario
        $HTML = "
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_200."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los actos y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, ".$redaccion.".</p>
                <p class='text-justify'>Sin otro particular quedo de Usted reiterando el compromiso institucional que se tiene con la dependencia que representamos.</p>
                <p></p>
                </td>
              </table>
            </div>

            ".$S1."

            <div class='footer-1'>
              <table align='center'>
                <td>
                  <p class='text-center'><img class='img-4' src=".$imagenBase64_4." alt='N/A'></p>
                </td>
              </table>
            </div>

            ".$footer_2."
          </body>
          </html>
        ";
      }
      else if($area === '18'){
        $HTML = "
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_200."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación ".$redaccion.".</p>
                <p class='text-justify'>Sin otro particular quedo de Usted reiterando el compromiso institucional que se tiene con la dependencia que representamos.</p>
                <p></p>
                </td>
              </table>
            </div>

            ".$S1."

            <div class='footer-1'>
              <table align='center'>
                <td>
                  <p class='text-center'><img class='img-4' src=".$imagenBase64_4." alt='N/A'></p>
                </td>
              </table>
            </div>

            ".$footer_2."
          </body>
          </html>
        ";
      }
    }
    elseif ($select_type === '4') {
      if($area ==='21'){//21: Juridico (personas de escasos recursos)
                $HTML = "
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de el concepto de<a class='t-letter'>".$data_200."</a><a class='t-letter'>".$data_4_t."</a> registradas en el mes de <a class='t-letter'>".$date_mouth." del ".$date_year."</a>, en el módulo adscrito al <a class='t-letter'>".$data_9."</a>, misma que fue presentada en dicha Dirección al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, ".$redaccion.", apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
                <p class='text-justify'>Así mismo se funda en los artículos 188 de la Constitucion Politica del estado Libre y Soberano de Nuevo León, artículos 18 Apartado A, Fracción III, y 24, fracciones VI y XXXV de la Ley Orgánica de la Administración Pública del Estado de Nuevo León, así como lo dispuesto por el artículo 41 fracción III del Código Fiscal para el Estado de Nuevo León y el artículo 4 fracciones VI, XLI y XLII del Reglamento Interior de la Secretaría de Finanzas y Tesoreía Deneral del Estado. Por lo que queda a su facultad discrecional decretar la procedencia o improcedencia de dicha petición en los términos de los artículos 8 y 11 fracción Ide la Ley del Registro Civil para el Estado de Nuevo León, así como lo previsto por el artículo 41 fracciones II y XV del Reglamento Interior de la Secretaría General de Gobierno.</p>
                <p class='text-justify'>Sin otro particular quedo de Usted reiterando el compromiso institucional que se tiene con la dependencia que representamos.</p>
                <p></p>
                <p></p>
                </td>
              </table>
            </div>

            ".$S1."

            <div class='footer-1'>
              <table align='center'>
                <td>
                  <p class='text-center'><img class='img-4' src=".$imagenBase64_4." alt='N/A'></p>
                </td>
              </table>
            </div>

            ".$footer_2."
          </body>
          </html>
        ";
      } 
      else if($area === '4'){//4: Atencion al Usuario
        $HTML = "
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de el concepto de<a class='t-letter'>".$data_200."</a><a class='t-letter'>".$data_4_t."</a> registradas en el mes de <a class='t-letter'>".$date_mouth." del ".$date_year."</a>, en el módulo adscrito al <a class='t-letter'>".$data_9."</a>, misma que fue presentada en dicha Dirección al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los actos y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, ".$redaccion.".</p>
                <p class='text-justify'>Sin otro particular quedo de Usted reiterando el compromiso institucional que se tiene con la dependencia que representamos.</p>
                <p></p>
                </td>
              </table>
            </div>

            ".$S1."

            <div class='footer-1'>
              <table align='center'>
                <td>
                  <p class='text-center'><img class='img-4' src=".$imagenBase64_4." alt='N/A'></p>
                </td>
              </table>
            </div>

            ".$footer_2."
          </body>
          </html>
        ";
      }
      else if($area === '18'){
        $HTML = "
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de el concepto de<a class='t-letter'>".$data_200."</a><a class='t-letter'>".$data_4_t."</a> registradas en el mes de <a class='t-letter'>".$date_mouth." del ".$date_year."</a>, en el módulo adscrito al <a class='t-letter'>".$data_9."</a>, misma que fue presentada en dicha Dirección al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación ".$redaccion.".</p>
                <p class='text-justify'>Sin otro particular quedo de Usted reiterando el compromiso institucional que se tiene con la dependencia que representamos.</p>
                <p></p>
                </td>
              </table>
            </div>

            ".$S1."

            <div class='footer-1'>
              <table align='center'>
                <td>
                  <p class='text-center'><img class='img-4' src=".$imagenBase64_4." alt='N/A'></p>
                </td>
              </table>
            </div>

            ".$footer_2."
          </body>
          </html>
        ";
      }
    }
    else if($select_type === '5'){//Matrimonio coletivo
      $HTML = "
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
              <p class='text-justify'>no valide este oficio, Favor de contactar con Dirección, no se cuenta con la redacción de respuesta para esta petición por parte de los coordinadores.</p>
              <p></p>
              <p></p>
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

          ".$footer_2."
        </body>
        </html>
      ";
    }
    else if($select_type === '7'){//1: SEMEFO
      if($area ==='21'){//21: Juridico(fallecimiento de una persona no identificada)
        $HTML = "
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_200."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por el concepto de inscripción de actas de defunción que sean solicitadas por autoridades de la Fiscalía General de Justicia del Estado de Nuevo León respecto al fallecimiento de una persona no identificada o identificada no reclamada, apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
                <p class='text-justify'>Así mismo se funda en los artículos 188 de la Constitucion Politica del estado Libre y Soberano de Nuevo León, artículos 18 Apartado A, Fracción III, y 24, fracciones VI y XXXV de la Ley Orgánica de la Administración Pública del Estado de Nuevo León, así como lo dispuesto por el artículo 41 fracción III del Código Fiscal para el Estado de Nuevo León y el artículo 4 fracciones VI, XLI y XLII del Reglamento Interior de la Secretaría de Finanzas y Tesoreía Deneral del Estado. Por lo que queda a su facultad discrecional decretar la procedencia o improcedencia de dicha petición en los términos de los artículos 8 y 11 fracción Ide la Ley del Registro Civil para el Estado de Nuevo León, así como lo previsto por el artículo 41 fracciones II y XV del Reglamento Interior de la Secretaría General de Gobierno.</p>
                <p class='text-justify'>Sin otro particular quedo de Usted reiterando el compromiso institucional que se tiene con la dependencia que representamos.</p>
                <p></p>
                <p></p>
                </td>
              </table>
            </div>

            ".$S1."

            <div class='footer-1'>
              <table align='center'>
                <td>
                  <p class='text-center'><img class='img-4' src=".$imagenBase64_4." alt='N/A'></p>
                </td>
              </table>
            </div>

            ".$footer_2."
          </body>
          </html>
        ";
      }
      if($area === '4'){//4: Atencion al Usuario (fallecimiento de una persona no identificada)
        $HTML = "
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_200."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por el concepto de inscripción de actas de defunción que sean solicitadas por autoridades de la Fiscalía General de Justicia del Estado de Nuevo León respecto al fallecimiento de una persona no identificada o identificada no reclamada, apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
                <p class='text-justify'>Así mismo se funda en los artículos 188 de la Constitucion Politica del estado Libre y Soberano de Nuevo León, artículos 18 Apartado A, Fracción III, y 24, fracciones VI y XXXV de la Ley Orgánica de la Administración Pública del Estado de Nuevo León, así como lo dispuesto por el artículo 41 fracción III del Código Fiscal para el Estado de Nuevo León y el artículo 4 fracciones VI, XLI y XLII del Reglamento Interior de la Secretaría de Finanzas y Tesoreía Deneral del Estado. Por lo que queda a su facultad discrecional decretar la procedencia o improcedencia de dicha petición en los términos de los artículos 8 y 11 fracción Ide la Ley del Registro Civil para el Estado de Nuevo León, así como lo previsto por el artículo 41 fracciones II y XV del Reglamento Interior de la Secretaría General de Gobierno.</p>
                <p class='text-justify'>Sin otro particular quedo de Usted reiterando el compromiso institucional que se tiene con la dependencia que representamos.</p>
                <p></p>
                <p></p>
                </td>
              </table>
            </div>

            ".$S1."

            <div class='footer-1'>
              <table align='center'>
                <td>
                  <p class='text-center'><img class='img-4' src=".$imagenBase64_4." alt='N/A'></p>
                </td>
              </table>
            </div>

            ".$footer_2."
          </body>
          </html>
        ";
      }
      else if($area === '18'){
        $HTML = "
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_200."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por el concepto de inscripción de actas de defunción que sean solicitadas por autoridades de la Fiscalía General de Justicia del Estado de Nuevo León respecto al fallecimiento de una persona no identificada o identificada no reclamada, apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
              <p class='text-justify'>Así mismo se funda en los artículos 188 de la Constitucion Politica del estado Libre y Soberano de Nuevo León, artículos 18 Apartado A, Fracción III, y 24, fracciones VI y XXXV de la Ley Orgánica de la Administración Pública del Estado de Nuevo León, así como lo dispuesto por el artículo 41 fracción III del Código Fiscal para el Estado de Nuevo León y el artículo 4 fracciones VI, XLI y XLII del Reglamento Interior de la Secretaría de Finanzas y Tesoreía Deneral del Estado. Por lo que queda a su facultad discrecional decretar la procedencia o improcedencia de dicha petición en los términos de los artículos 8 y 11 fracción Ide la Ley del Registro Civil para el Estado de Nuevo León, así como lo previsto por el artículo 41 fracciones II y XV del Reglamento Interior de la Secretaría General de Gobierno.</p>
              <p class='text-justify'>Sin otro particular quedo de Usted reiterando el compromiso institucional que se tiene con la dependencia que representamos.</p>
              <p></p>
              <p></p>
              </td>
            </table>
          </div>

            ".$S1."

            <div class='footer-1'>
              <table align='center'>
                <td>
                  <p class='text-center'><img class='img-4' src=".$imagenBase64_4." alt='N/A'></p>
                </td>
              </table>
            </div>

            ".$footer_2."
          </body>
          </html>
        ";
      }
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
    
$dompdf->loadhtml($HTML);
// Render the PDF
$dompdf->render();

// Stream the file directly for download
$dompdf->stream($nombre_pdf, ["Attachment" => true]);
exit;