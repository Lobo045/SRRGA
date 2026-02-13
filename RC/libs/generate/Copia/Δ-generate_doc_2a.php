<?php
  use Dompdf\Dompdf;
  use Dompdf\Options;
  $sign       = remove_junk(ucfirst($user['sign_image']));
  $sign       = $sign.'.png';
  $concept    = find_concept_Δ($data_4);
  $useraddt   = find_user_Δ($useradd);          foreach ($useraddt as $ust):  $useradd_t      =  remove_junk($ust['usadd']); endforeach;
  $position   = find_position_Δ($usposition);   foreach ($position as $pos):  $userposition_t =  remove_junk($pos['us_enc']); endforeach;
  $dependencies   = find_connect_active('d_dependencies',$data_21);   
  foreach ($dependencies as $depend):  
    $data_21_submitted  =  remove_junk($depend['submitted']);
    $data_name_dep      =  remove_junk($depend['dep_name']);
  endforeach;
  $date_ofi_old ='Monterrey, Nuevo León a '.$date_g.'.';
  $date_ofi ='';
  $date_mouth = date_mouth('2023-'.$data_13.'-01 12:00:00');
  $date_year = read_dateyear($data_14.'-01-01 12:00:00');
  foreach ($concept as $con):
    if($data_20 <= '1'){
      $data_20 = ' ';
      $data_4_t =  remove_junk($con['con_name']);
    }
    if($data_20 > '1'){
      $data_20 =' '.$data_20.' ';
      $data_4_t =  remove_junk($con['con_name_plural']);
    }
  endforeach;

  $sql_NoOficio = ["","DT-PF-55/2025","DT-PF-56/2025","DT-PF-57/2025","DT-PF-58/2025","DT-PF-59/2025","DT-PF-60/2025"];
  $trimNoOfi = trim($data_4_NO);
  if($trimNoOfi<=6){
    $NoOficioFinal = $sql_NoOficio[$trimNoOfi];
  }
  foreach ($sql_NoOficio as $key => $noOfi) {
    if($trimNoOfi === $noOfi){
      $NoOficioFinal = $trimNoOfi;
    }
  }

  $data_21_d = remove_junk($depend['dep_name']);
  if($data_21_submitted === '0'){$data_dependence ='';}
  if($data_21_submitted === '1'){$data_dependence ='del '.$data_name_dep.'';}
  if($data_21_submitted === '2'){$data_dependence ='de la '.$data_name_dep.'';}
  if($data_21_submitted === '3'){$data_dependence ='en la '.$data_name_dep.'';}

  if($data_11 === '1'){$data_11_f ='el';}
  if($data_11 === '2'){$data_11_f ='la';}

  if(empty($data_9)){$data_position ='';}//Posision
  if(isset($data_9)){$data_position =' '.$data_9.' ';}

  $data_us_applicant = ' '.$data_5.' '.$data_6.' '.$data_7.' '.$data_8.''.$data_position.''.$data_dependence.'';


  $data_15_submitted  =  $data_15;
  if($data_15_submitted === '0'){$data_us_par ='';}
  if($data_15_submitted === '1'){$data_us_par =' y solicitado por el '.$data_16.' '.$data_17.' '.$data_18.' '.$data_19.'';}//Nombre de que presenta la Solicitud
  if($data_15_submitted === '2'){$data_us_par =' y solicitado por la '.$data_16.' '.$data_17.' '.$data_18.' '.$data_19.'';}

  //Getting image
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
  $nombreImagen_SF = "libs/images/sig/No-Sign.png";
  $imagenBase64_SF = "data:image/png;base64," . base64_encode(file_get_contents($nombreImagen_SF));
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
  //4:Atencion al Usuario
  //18:Cordinacion de Oficialias
  //21:Juridico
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
  //Datos Visibles
  if($visible_doc === '0'){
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
              <p class='text-center'><img class='img-5' src=".$imagenBase64_SF." alt='N/A'></p>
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
  if($visible_doc === '1'){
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
  if($select_type === '1'){//1: Particular
    if($area === '21'){//21: Juridico (personas de escasos recursos)
      if($trimNoOfi === $sql_NoOficio[3] || $trimNoOfi === "3"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por concepto solicitados a través del Sistema para el Desarollo Integral del la Familia del estado de Nuevo Leon (DIF), asi como los diversos DIF Municipales, apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
      }else if($trimNoOfi === $sql_NoOficio[5] || $trimNoOfi === "5"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por concepto de Inscripción de Actas de Inscripción de Sentencias relativas a la Declaración Judicial de Ausencia y/o Presunción de Muerte, apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
      }else if($trimNoOfi === $sql_NoOficio[4] || $trimNoOfi === "4"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, para personas que lo soliciten en los programas de brigadas y matrimonios colectivos realizados por el Poder Ejecutivo del Estado de Nuevo León, el Poder Judicial del Estado de Nuevo León, los Municipios del Estado de Nuevo León, apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
      else{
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por el concepto de personas de escasos recursos, apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
    if($area === '18'){//18: Coordinación de Oficialias 	
      if($data_4 === '8' || $data_4 === '9'){//Rectificacion, Aclaracion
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación respecto al impacto registral frente a las Oficialías, al efecto, se considera que no existe inconveniente registral para la tramitación del procedimiento solicitado, dejando bajo responsabilidad estricta del Oficial la adhesión de las respectivas anotaciones en su Libro, lo cual será vigilado bajo el procedimiento respectivo.</p>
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
      elseif($data_4 === '11'){// Inscripciones de acta de nacimiento extemporáneo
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación respecto al impacto registral frente a las Oficialías, al efecto, se considera que no existe inconveniente registral para la tramitación del procedimiento solicitado, dejando bajo responsabilidad estricta del Oficial el cumplimiento de la resolución administrativa que emita la Dirección General del Registro Civil del Estado de Nuevo León para la inscripción extemporánea del Acta de Nacimiento, así mismo integre el respectivo apéndice conforme al artículo 45 del Código Civil para el Estado de Nuevo León.</p>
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
      elseif($data_4 === '12' || $data_4 === '18' || $data_4 === '19' || $data_4 === '22' || $data_4 === '23' || $data_4 === '24'){//Constancia Inexistencia, Solteria, Estado Civil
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación respecto al impacto registral frente a las Oficialías, al efecto, se considera que no existe inconveniente registral para la elaboración de la respectiva constancia, para su elaboración se podrán apoyar en cualquier momento de la información realizada por Oficialías y la base de datos de la Dirección General del Registro Civil del Estado que integra dichos actos.</p>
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
      elseif($data_4 === '10' || $data_4 === '13' || $data_4 === '14' || $data_4 === '15' || $data_4 === '16' || $data_4 === '21' || $data_4 === '25'){//Anotacion Marginal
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación respecto al impacto registral frente a las Oficialías, al efecto, se considera que no existe inconveniente registral para la elaboración de las anotaciones marginales, incluso ello servirá para la seguridad jurídica en la información del archivo de las Oficialías.</p>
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
      else{// Respuesta Generica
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación de trámite, considerando que no existe inconveniente registral para la materialización <a class='t-letter'>".$data_4_t."</a> a las que hace referencia el solicitante, sin prejuicio de que a consideración de un tercero pueda someterse a los procedimientos establecidos por los artículos 134 y 135 del Código Civil para el Estado de Nuevo León, dejando bajo responsabilidad estricta del Oficial la elaboración de las respectivas anotaciones marginales lo cual será vigilado bajo el procedimiento respectivo.</p>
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
    if($area === '4'){//4: Atencion al Usuario
      if($trimNoOfi === $sql_NoOficio[2] || $trimNoOfi === "2"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los acto y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, sirve para considerar que las peticiones son realizadas por ciudadanos que no cuentan con recursos económicos.</p>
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
      ";}if($trimNoOfi === $sql_NoOficio[3] || $trimNoOfi === "3"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los acto y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, srive para considerar que las peticiones son solicitadas con la finalidad de apoyar a familias de escasos recursos y extrema necesidad.</p>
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
      ";}else if($trimNoOfi === $sql_NoOficio[4] || $trimNoOfi === "4"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los acto y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, sirve para considerar que las peticiones son realizadas por ciudadanos que no cuentan con recursos económicos, para personas que lo soliciten en los programas de brigadas y matrimonios colectivos realizados por el Poder Ejecutivo del Estado de Nuevo León, el Poder Judicial del Estado de Nuevo León, los Municipios del Estado de Nuevo León.</p>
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
      ";}else{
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los acto y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, sirve para considerar que las peticiones son realizadas por ciudadanos que no cuentan con recursos económicos, por concepto de Inscripción de Actas de Inscripción de Sentencias relativas a la Declaración Judicial de Ausencia y/o Presunción de Muerte, lo anterior cuando sean ordenadas por el Poder Judicial en los Procedimientos de Declaración de Ausencia por Desaparición.</p>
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
  }
  if($select_type === '2'){//1: Dependencia
    if($area === '21'){//21: Juridico (por el concepto en el cual la peticíon sea solicitada por la Autoridad Pública del Estado apoyo que bajo su consideración puede se brindado en atención)
            if($trimNoOfi === $sql_NoOficio[3] || $trimNoOfi === "3"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por concepto solicitados a través del Sistema para el Desarollo Integral del la Familia del estado de Nuevo Leon (DIF), asi como los diversos DIF Municipales, apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
      ";}else if($trimNoOfi === $sql_NoOficio[5] || $trimNoOfi === "5"){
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
            <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a>, con No. de oficio <a class='t-letter'>".$data_12."</a> misma que fue presentada en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Cordinación, se informa:</p>
            <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación del solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por concepto de inscripción de Actas de inscripción de sentencias relativas a la Declaración Judicial de Ausencia y/o Presunción de Muerte, apoyo que bajo su consideración puede se brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
      }else if($trimNoOfi === $sql_NoOficio[4] || $trimNoOfi === "4"){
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
            <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a>, con No. de oficio <a class='t-letter'>".$data_12."</a> misma que fue presentada en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Cordinación, se informa:</p>
            <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación del solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, para personas que lo soliciten en los programas de brigadas y matrimonios colectivos realizados por el Poder Ejecutivo del Estado de Nuevo León, el Poder Judicial del Estado de Nuevo León, los Municipios del Estado de Nuevo León, apoyo que bajo su consideración puede se brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
      }else{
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
            <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a>, con No. de oficio <a class='t-letter'>".$data_12."</a> misma que fue presentada en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Cordinación, se informa:</p>
            <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación del solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por el concepto en el cual la peticíon sea solicitada por la Autoridad Pública del Estado, apoyo que bajo su consideración puede se brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
    if($area === '18'){//18: Coordinación de Oficialias 	
      if($data_4 === '8' || $data_4 === '9'){//Rectificacion, Aclaracion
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a>, con No. de oficio <a class='t-letter'>".$data_12."</a> misma que fue presentada en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación respecto al impacto registral frente a las Oficialías, al efecto, se considera que no existe inconveniente registral para la tramitación del procedimiento solicitado, dejando bajo responsabilidad estricta del Oficial la adhesión de las respectivas anotaciones en su Libro, lo cual será vigilado bajo el procedimiento respectivo.</p>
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
      elseif($data_4 === '11'){// Inscripciones de acta de nacimiento extemporáneo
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a>, con No. de oficio <a class='t-letter'>".$data_12."</a> misma que fue presentada en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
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
      elseif($data_4 === '12' || $data_4 === '18' || $data_4 === '19' || $data_4 === '22' || $data_4 === '23' || $data_4 === '24'){//Constancia Inexistencia, Solteria, Estado Civil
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación respecto al impacto registral frente a las Oficialías, al efecto, se considera que no existe inconveniente registral para la elaboración de la respectiva constancia, para su elaboración se podrán apoyar en cualquier momento de la información realizada por Oficialías y la base de datos de la Dirección General del Registro Civil del Estado que integra dichos actos.</p>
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
      elseif($data_4 === '10' || $data_4 === '13' || $data_4 === '14' || $data_4 === '15' || $data_4 === '16' || $data_4 === '21' || $data_4 === '25'){//Anotacion Marginal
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación respecto al impacto registral frente a las Oficialías, al efecto, se considera que no existe inconveniente registral para la elaboración de las anotaciones marginales, incluso ello servirá para la seguridad jurídica en la información del archivo de las Oficialías.</p>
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
      else{// Respuesta Generica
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a>, con No. de oficio <a class='t-letter'>".$data_12."</a> misma que fue presentada en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación de trámite, considerando que no existe inconveniente registral para la materialización <a class='t-letter'>".$data_4_t."</a> a las que hace referencia el solicitante, sin prejuicio de que a consideración de un tercero pueda someterse a los procedimientos establecidos por los artículos 134 y 135 del Código Civil para el Estado de Nuevo León, dejando bajo responsabilidad estricta del Oficial la elaboración de las respectivas anotaciones marginales lo cual será vigilado bajo el procedimiento respectivo.</p>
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
    if($area === '4'){//4: Atencion al Usuario
      if($trimNoOfi === $sql_NoOficio[2] || $trimNoOfi === "2"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los acto y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, sirve para considerar que las peticiones son realizadas por ciudadanos que no cuentan con recursos económicos, por el concepto de personas de escasos recursos.</p>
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
      ";}
      if($trimNoOfi === $sql_NoOficio[3] || $trimNoOfi === "3"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los acto y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, srive para considerar que las peticiones son solicitadas con la finalidad de apoyar a familias de escasos recursos y extrema necesidad.</p>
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
            }else{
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a>, con No. de oficio <a class='t-letter'>".$data_12."</a> misma que fue presentada en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los actos y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, sirve para considerar que las peticiones son realizadas por Autoridad Pública.</p>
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
  }
  if($select_type === '3'){//3: Covid
    if($area === '21'){//21: Juridico (por el concepto en el cual la peticíon sea solicitada por la Autoridad Pública del Estado apoyo que bajo su consideración puede se brindado en atención)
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> a causa de la enfermedad denomidada SARS-CoV-2(Covid-19) correspondiente al mes de <a class='t-letter'>".$date_mouth." del ".$date_year."; presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a><a class='t-letter'>".$data_us_par."</a>, con No. de oficio <a class='t-letter'>".$data_12."</a> misma que fue presentada en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Cordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación del solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por el concepto en el cual la peticíon sea solicitada por la Autoridad Pública del Estado apoyo que bajo su consideración puede se brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
    if($area === '18'){//18: Coordinación de Oficialias 	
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a><a class='t-letter'>".$data_us_par."</a>,con No. de oficio <a class='t-letter'>".$data_12."</a> misma que fue presentada en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación de trámite, considerando que no existe inconveniente registral para la materialización <a class='t-letter'>".$data_4_t."</a> a las que hace referencia el solicitante, sin prejuicio de que a consideración de un tercero pueda someterse a los procedimientos establecidos por los artículos 134 y 135 del Código Civil para el Estado de Nuevo León, dejando bajo responsabilidad estricta del Oficial la elaboración de las respectivas anotaciones marginales lo cual será vigilado bajo el procedimiento respectivo.</p>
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
    if($area === '4'){//4: Atencion al Usuario
      if($trimNoOfi === $sql_NoOficio[2] || $trimNoOfi === "2"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los acto y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, sirve para considerar que las peticiones son realizadas por ciudadanos que no cuentan con recursos económicos, por el concepto de personas de escasos recursos.</p>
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
      ";}
      if($trimNoOfi === $sql_NoOficio[3] || $trimNoOfi === "3"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los acto y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, srive para considerar que las peticiones son solicitadas con la finalidad de apoyar a familias de escasos recursos y extrema necesidad.</p>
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
    } else{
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a><a class='t-letter'>".$data_us_par."</a>,con No. de oficio <a class='t-letter'>".$data_12."</a> misma que fue presentada en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los actos y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, sirve para considerar que las peticiones son realizadas por la Autoridad Pública.</p>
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
  }
  if($select_type === '4'){//4: Modulo 10
    if($area === '21'){//21: Juridico (personas de escasos recursos)
            if($trimNoOfi === $sql_NoOficio[3] || $trimNoOfi === "3"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> registradas en el mes de <a class='t-letter'>".$date_mouth." del ".$date_year."</a>, en el módulo adscrito al <a class='t-letter'>".$data_9."</a>, misma que fue presentada en dicha Dirección al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por concepto solicitados a través del Sistema para el Desarollo Integral del la Familia del estado de Nuevo Leon (DIF), asi como los diversos DIF Municipales, apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
      ";}if($trimNoOfi === $sql_NoOficio[5] || $trimNoOfi === "5"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> registradas en el mes de <a class='t-letter'>".$date_mouth." del ".$date_year."</a>, en el módulo adscrito al <a class='t-letter'>".$data_9."</a>, misma que fue presentada en dicha Dirección al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación del solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por el concepto de de Inscripción de Actas de Inscripción de Sentencias relativas a la Declaración Judicial de Ausencia y/o Presunción de Muerte, apoyo que bajo su consideración puede se brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
      } else if($trimNoOfi === $sql_NoOficio[4] || $trimNoOfi === "4"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> registradas en el mes de <a class='t-letter'>".$date_mouth." del ".$date_year."</a>, en el módulo adscrito al <a class='t-letter'>".$data_9."</a>, misma que fue presentada en dicha Dirección al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación del solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, para personas que lo soliciten en los programas de brigadas y matrimonios colectivos realizados por el Poder Ejecutivo del Estado de Nuevo León, el Poder Judicial del Estado de Nuevo León, los Municipios del Estado de Nuevo León, apoyo que bajo su consideración puede se brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
      ";}
      else{$HTML = "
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> registradas en el mes de <a class='t-letter'>".$date_mouth." del ".$date_year."</a>, en el módulo adscrito al <a class='t-letter'>".$data_9."</a>, misma que fue presentada en dicha Dirección al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación del solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por el concepto de personas de escasos recursos, apoyo que bajo su consideración puede se brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
      ";}
    }
    if($area === '18'){//18: Coordinación de Oficialias 	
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> registradas en el mes de <a class='t-letter'>".$date_mouth." del ".$date_year."</a>, en el módulo adscrito al <a class='t-letter'>".$data_9."</a>, misma que fue presentada en dicha Dirección al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación de trámite, considerando que no existe inconveniente registral para la materialización <a class='t-letter'>".$data_4_t."</a> a las que hace referencia el solicitante, sin prejuicio de que a consideración de un tercero pueda someterse a los procedimientos establecidos por los artículos 134 y 135 del Código Civil para el Estado de Nuevo León, dejando bajo responsabilidad estricta del Oficial la elaboración de las respectivas anotaciones marginales lo cual será vigilado bajo el procedimiento respectivo.</p>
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
    if($area === '4'){//4: Atencion al Usuario
      if($trimNoOfi === $sql_NoOficio[2] || $trimNoOfi === "2"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> registradas en el mes de <a class='t-letter'>".$date_mouth." del ".$date_year."</a>, en el módulo adscrito al <a class='t-letter'>".$data_9."</a>, misma que fue presentada en dicha Dirección al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los acto y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, sirve para considerar que las peticiones son realizadas por ciudadanos que no cuentan con recursos económicos, por el concepto de personas de escasos recursos.</p>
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
      ";}
      if($trimNoOfi === $sql_NoOficio[3] || $trimNoOfi === "3"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> registradas en el mes de <a class='t-letter'>".$date_mouth." del ".$date_year."</a>, en el módulo adscrito al <a class='t-letter'>".$data_9."</a>, misma que fue presentada en dicha Dirección al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los acto y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, srive para considerar que las peticiones son solicitadas con la finalidad de apoyar a familias de escasos recursos y extrema necesidad.</p>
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
      ";}else{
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> registradas en el mes de <a class='t-letter'>".$date_mouth." del ".$date_year."</a>, en el módulo adscrito al <a class='t-letter'>".$data_9."</a>, misma que fue presentada en dicha Dirección al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los actos y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, sirve para considerar que las peticiones son realizadas por la Autoridad Pública.</p>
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
  }
  if($select_type === '5'){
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
  if($select_type === '6'){//1: Particular Organizacion
    if($area === '21'){//21: Juridico (personas de escasos recursos)
            if($trimNoOfi === $sql_NoOficio[3] || $trimNoOfi === "3"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por concepto solicitados a través del Sistema para el Desarollo Integral del la Familia del estado de Nuevo Leon (DIF), asi como los diversos DIF Municipales, apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
      }if($trimNoOfi === $sql_NoOficio[5] || $trimNoOfi === "5"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f."<a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>".$data_22."Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por el concepto de Inscripción de Actas de Inscripción de Sentencias relativas a la Declaración Judicial de Ausencia y/o Presunción de Muerte, apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
      }else if($trimNoOfi === $sql_NoOficio[4] || $trimNoOfi === "4"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f."<a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>".$data_22."Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, para personas que lo soliciten en los programas de brigadas y matrimonios colectivos realizados por el Poder Ejecutivo del Estado de Nuevo León, el Poder Judicial del Estado de Nuevo León, los Municipios del Estado de Nuevo León, apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
      else{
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f."<a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>".$data_22."Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por el concepto de personas de escasos recursos, apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
    if($area === '18'){//18: Coordinación de Oficialias 	
      if($data_4 === '8' || $data_4 === '9'){//Rectificacion, Aclaracion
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f."<a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación respecto al impacto registral frente a las Oficialías, al efecto, se considera que no existe inconveniente registral para la tramitación del procedimiento solicitado, dejando bajo responsabilidad estricta del Oficial la adhesión de las respectivas anotaciones en su Libro, lo cual será vigilado bajo el procedimiento respectivo.</p>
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
      elseif($data_4 === '11'){// Inscripciones de acta de nacimiento extemporáneo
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f."<a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación respecto al impacto registral frente a las Oficialías, al efecto, se considera que no existe inconveniente registral para la tramitación del procedimiento solicitado, dejando bajo responsabilidad estricta del Oficial el cumplimiento de la resolución administrativa que emita la Dirección General del Registro Civil del Estado de Nuevo León para la inscripción extemporánea del Acta de Nacimiento, así mismo integre el respectivo apéndice conforme al artículo 45 del Código Civil para el Estado de Nuevo León.</p>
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
      elseif($data_4 === '12' || $data_4 === '18' || $data_4 === '19' || $data_4 === '22' || $data_4 === '23' || $data_4 === '24'){//Constancia Inexistencia, Solteria, Estado Civil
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f."<a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación respecto al impacto registral frente a las Oficialías, al efecto, se considera que no existe inconveniente registral para la elaboración de la respectiva constancia, para su elaboración se podrán apoyar en cualquier momento de la información realizada por Oficialías y la base de datos de la Dirección General del Registro Civil del Estado que integra dichos actos.</p>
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
      elseif($data_4 === '10' || $data_4 === '13' || $data_4 === '14' || $data_4 === '15' || $data_4 === '16' || $data_4 === '21' || $data_4 === '25'){//Anotacion Marginal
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f."<a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación respecto al impacto registral frente a las Oficialías, al efecto, se considera que no existe inconveniente registral para la elaboración de las anotaciones marginales, incluso ello servirá para la seguridad jurídica en la información del archivo de las Oficialías.</p>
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
      else{// Respuesta Generica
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
                <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f."<a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
                <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación de trámite, considerando que no existe inconveniente registral para la materialización <a class='t-letter'>".$data_4_t."</a> a las que hace referencia el solicitante, sin prejuicio de que a consideración de un tercero pueda someterse a los procedimientos establecidos por los artículos 134 y 135 del Código Civil para el Estado de Nuevo León, dejando bajo responsabilidad estricta del Oficial la elaboración de las respectivas anotaciones marginales lo cual será vigilado bajo el procedimiento respectivo.</p>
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
    if($area === '4'){//4: Atencion al Usuario
      if($trimNoOfi === $sql_NoOficio[2] || $trimNoOfi === "2"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los acto y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, sirve para considerar que las peticiones son realizadas por ciudadanos que no cuentan con recursos económicos.</p>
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
      ";}
      if($trimNoOfi === $sql_NoOficio[3] || $trimNoOfi === "3"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los acto y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, srive para considerar que las peticiones son solicitadas con la finalidad de apoyar a familias de escasos recursos y extrema necesidad.</p>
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
      ";}
      else if($trimNoOfi === $sql_NoOficio[4] || $trimNoOfi === "4"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f."<a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los acto y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, sirve para considerar que las peticiones son realizadas por ciudadanos que no cuentan con recursos económicos, para personas que lo soliciten en los programas de brigadas y matrimonios colectivos realizados por el Poder Ejecutivo del Estado de Nuevo León, el Poder Judicial del Estado de Nuevo León, los Municipios del Estado de Nuevo León.</p>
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
      }else{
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f."<a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los acto y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, sirve para considerar que las peticiones son realizadas por ciudadanos que no cuentan con recursos económicos, por concepto de Inscripción de Actas de Inscripción de Sentencias relativas a la Declaración Judicial de Ausencia y/o Presunción de Muerte, lo anterior cuando sean ordenadas por el Poder Judicial en los Procedimientos de Declaración de Ausencia por Desaparición.</p>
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
  }
  if($select_type === '7'){//1: Dependencia
    if($area === '21'){//21: Juridico(por el concepto de inscripción de actas de defunción que sean solicitadas por autoridades de la Fiscalía General de Justicia del Estado de Nuevo León respecto al fallecimiento de una persona no identificada o identificada no reclamada)
            if($trimNoOfi === $sql_NoOficio[3] || $trimNoOfi === "3"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <a class='t-letter'>No. de Oficio ".$NoOficioFinal."</a>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por concepto solicitados a través del Sistema para el Desarollo Integral del la Familia del estado de Nuevo Leon (DIF), asi como los diversos DIF Municipales, apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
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
      ";}else{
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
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
    if($area === '18'){//18: Coordinación de Oficialias 	
      if($data_4 === '8' || $data_4 === '9'){//Rectificacion, Aclaracion (fallecimiento de una persona no identificada)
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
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
      elseif($data_4 === '11'){// Inscripciones de acta de nacimiento extemporáneo (fallecimiento de una persona no identificada)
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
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
      elseif($data_4 === '12' || $data_4 === '18' || $data_4 === '19' || $data_4 === '22' || $data_4 === '23' || $data_4 === '24'){//Constancia Inexistencia, Solteria, Estado Civil (fallecimiento de una persona no identificada)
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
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
      elseif($data_4 === '10' || $data_4 === '13' || $data_4 === '14' || $data_4 === '15' || $data_4 === '16' || $data_4 === '21' || $data_4 === '25'){//Anotacion Marginal (fallecimiento de una persona no identificada)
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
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
      else{// Respuesta Generica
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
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
    if($area === '4'){//4: Atencion al Usuario (fallecimiento de una persona no identificada)
      if($trimNoOfi === $sql_NoOficio[2] || $trimNoOfi === "2"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los acto y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, sirve para considerar que las peticiones son realizadas por ciudadanos que no cuentan con recursos económicos, por el concepto de personas de escasos recursos.</p>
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
      ";}
      else if($trimNoOfi === $sql_NoOficio[3] || $trimNoOfi === "3"){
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los acto y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, srive para considerar que las peticiones son solicitadas con la finalidad de apoyar a familias de escasos recursos y extrema necesidad.</p>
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
      ";}
      else{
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
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<a class='t-letter'>".$data_20."</a><a class='t-letter'>".$data_4_t."</a> presentada por ".$data_11_f." <a class='t-letter'>".$data_us_applicant."</a> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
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
  }



  $fontDirectory = 'libs/css/front/BSFM';
  $options = new Options();
  $options->setChroot($fontDirectory);
  $dompdf = new Dompdf($options);
  $dompdf->getFontMetrics()->registerFont(
    //['family' => 'Branding SF Medium','style' => 'normal', 'weight' => 'bold', 'variant' => 'normal'],//
    ['family' => 'Branding SF Medium'],$fontDirectory. '/Branding-SF-Medium.ttf');
  $dompdf->getFontMetrics()->registerFont(['family' => 'Branding SF W05 Bold','style' => 'normal', 'weight' => 'normal', 'variant' => 'normal'],$fontDirectory. '/Branding-SF-Bold.ttf');
  $dompdf->getFontMetrics()->registerFont(['family' => 'Blatant Bold','style' => 'normal', 'weight' => 'normal', 'variant' => 'normal'],$fontDirectory. '/Blatant-Bold.ttf');
  $dompdf->getFontMetrics()->registerFont(['family' => 'Branding SF Light','style' => 'normal', 'weight' => 'normal', 'variant' => 'normal'],$fontDirectory. '/Branding-SF-Light.ttf');
  $dompdf->getFontMetrics()->registerFont(['family' => 'Branding SF SemiLight','style' => 'normal', 'weight' => 'normal', 'variant' => 'normal'],$fontDirectory. '/Branding-SF-Semilight.ttf');
  $dompdf->loadHTML($HTML);
  $dompdf->render();
  $contenido  = $dompdf->output();
?>