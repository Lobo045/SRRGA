<?php
  $nombreImagen_b = 'libs/images/pru/DNV.png';
  $imagenBase64_b = 'data:image/png;base64,' . base64_encode(file_get_contents($nombreImagen_b));
  $nombreImagen_1 = 'libs/images/rep/rc-logo-rep-3.svg';
  $imagenBase64_1 = 'data:image/svg;base64,' . base64_encode(file_get_contents($nombreImagen_1));
  $nombreImagen_2 = 'libs/images/rep/rc-logo-rep-2.svg';
  $imagenBase64_2 = 'data:image/svg;base64,' . base64_encode(file_get_contents($nombreImagen_2));
  $nombreImagen_3 = 'libs/images/rep/escudo-nl2.svg';
  $imagenBase64_3 = 'data:image/svg;base64,' . base64_encode(file_get_contents($nombreImagen_3));
  $nombreImagen_4 = 'libs/images/rep/rc-logo-rep-footer.svg';
  $imagenBase64_4 = 'data:image/svg;base64,' . base64_encode(file_get_contents($nombreImagen_4));
  $imagenBase64_5 = 'data:image/png;base64,' . base64_encode(file_get_contents($sign));
  $fecha = $data_day.' de '.$monthName.' de '.$data_year;

  if($total_lines > 0 && $total_lines <= 10){
    $font = "14px";
  }elseif($total_lines > 10 && $total_lines <= 17){
    $font = "13px";
  }elseif($total_lines > 17){
    $font = "12px";
  }


?>

<?php
    $style = "
    html {
      font-family: Arial, sans-serif;;
      font-style: normal;
      font-weight: lighter;
      text-align: justify;
    }

    .text-center{
      text-align:center;
    }

    .text-justify{
      text-align: justify;
    }

    p {
    margin-bottom: 0px;
    }

    hr {
      height: 1px;
      border: none;
      background-color: #333; 
      width: 100%; 
      margin: auto;
    }
    .text_area {
      display:inline-block;
      border: solid 1px #000;
      min-height:10px;
      width: 100%;
    }

    @page {
      size: legal;
    } 

    .p-noM {
      margin: 0;
      padding: 0;
    }



    .under {
      text-decoration: underline;
      text-decoration-color: black;
      text-decoration-style: solid;
      text-decoration-thickness: 1px;
      text-underline-offset: 5px;
    }

    ";
    $html = '
      <!doctype html>
      <html lang="en-US">
        <head>

      <style>'.$style.'</style>

      </head>
          <body>

      <div style="padding: 1rem 2rem 0 2rem">
        <p style="text-align: center;"><strong><span style="font-size: 15px;">E S T A D O S U N I D O S M E X I C A
              N O S</span></strong></p>
        <p style="text-align: center;"><span style="font-size: '.$font.';"><strong>ESTADO DE NUEVO LEÓN</strong></span></p>
        <p style="text-align: center;"><span style="font-size: '.$font.';"><strong>DIRECCIÓN GENERAL DEL Registro Civil</span></strong></span></p>
        <p style="text-align: right; font-size: 11px"><strong>EXPEDIENTE No. '.$doc_info[0]["no_exp"].'</strong></p>
        <p style="text-align: right;"><span style="font-size: '.$font.';">Monterrey, N. L., a '.$doc_fecha_hoy.'</span></p>
        <div style="font-size: 11px">
        <br>
        <span class="under"> Con el anteriror escrito y certificación del acta de Registro Civil que acompaña se tiene a '. $comp_answer .'</span>
        <hr><br>
        <hr>
        </div>
        <p><span style="font-size: '.$font.';">insaturando el Procedimiento Administrativo de Aclaración, cuyo expediente se
            cita al rubro, a que se centrae el segundo párrafo del artículo 137 del Código Civil vigente en el
            Estado , respecto del acta de '.$actos[$doc_info[0]['acto']].' número '.$doc_info[0]['acta'].', levantada con fecha '.$dateArray.',
            ante el C. Oficial '.$doc_info[0]['oficialia'].' del Registro Civil del Municipio de '.$doc_info[0]['municipio'].', NUEVO LEÓN.</span></p>
            
        <p style="text-align: center;"><span style="font-size: '.$font.';"><strong>C O N S I D E R A N D O</strong></span></p>

        <p class="p-noM" style="margin"><span style="font-size: '.$font.';">  <strong style="padding-left: 10px">PRIMERO:</strong>En primer término, de
            autos se advierte que la parte promovente acredita su legitimidad para promover el presente juicio de
            aclaración, con el acta cuya enmienda solicita, al tenor del artículo 136 del Código Civil y artículo
            9 del código de procedimientos Civiles, ambos en vigor en el Estado.<br>

            <strong style="padding-left: 10px">SEGUNDO:</strong> De conformidad con lo
            dispuesto por el segundo párrafo del artículo 137 del Código Civil vigente en el Estado, artículos 11, en especial las fracciones:
            VI y VII, 45.46.47.48,49 y demás relativos de la Ley de Registro Civil en el Estado de Nuevo León, la
            aclaración de las Actas del Registro Civil procede cuando en la inscripción respectiva existan errores
            mecanográficos u ortográficos manifiestos, entendiéndose por estos los que se desprendan
            fehacientemente de la sola lectura de la inscripción correspondiente, para cuyo efecto dichos casos se
            tramitarán ante esta Dirección General del Registro Civil.<br>
            <strong style="padding-left: 10px">TERCERO:</strong> En la especie, el promovente solicita la aclaración del acta mencionada, aduciendo:<br>
            '. $doc_info[0]['wrong'] .'; para lo cual acompaña(ron) las siguientes pruebas:<br>
            '.$doc_info[0]['pruebas'].'<br>
            Que a fin de resolver lo anterior se trajo a la vista el
            documento público base de la acción y de su lectura se observa la irregularidad que se discute, en efecto
            debe de estarse a la manifestación de la parte interesada que se considera de buena fe, puesto que
            solamente al interesado(s) compete la correcta estructuración de dicha acta y mientras no exista prueba en
            contrario, así debe concederse la aclaración solicitada, por lo que es de resolverse y se
            resuelve:</span></p>
            <p class="p-noM" style="text-align: right;"><span style="font-size: '.$font.';">Procede la aclaración de acta del estado civil
            solicitada por el compareciente.</span></p>

        <p class="p-noM"><span style="font-size: '.$font.';"><strong>SEGUNDO</strong>:  <span style="padding-left: 10px">Aclárese el acta de
            '.$actos[$doc_info[0]['acto']].' número '.$doc_info[0]['acta'].', de fecha '.$dateArray.',
            levantada ante la fe del C. Oficial '.$doc_info[0]['oficialia'].' del
            Registro Civil del Municipio de '.$doc_info[0]['municipio'].', NUEVO LEÓN a fin de que en la misma se asiente:
            '.$doc_info[0]['correction'].' como aparece actualmente.</span></span><br>

        <span style="font-size: '.$font.';"><strong>TERCERO</strong>:  <span style="padding-left: 10px">Remítase copia de esta resolución al
            C. Oficial del Registro Civil mencionado, a fin que la cumpla en sus términos, procediéndose
            además, a la aclaración en el ejemplar del área de archivo a cargo de esta Dirección
            General, con fundamento en lo dispuesto por el artículo 138 del Código Civil del Estado en
            vigor.</span></span><br></p>
            <span style="font-size: '.$font.';"><strong>CUARTO</strong>:   <span style="padding-left: 10px">Así lo resolvió y firma el C. DIRECTOR
            GENERAL DEL REGISTRO CIVIL EN EL ESTADO, DOY FE.</span></span></p>
        <p style="text-align: left;"><br></p>
        <p style="text-align: center;"><span style="font-size: '.$font.';">'.$doc_info[0]['director'].'</span></p>
        <p style="text-align: right;"><span style="font-size: 8px;">ELABORO: '. $uc[0][0].'2026</span></p>
      </div>

      </body>
      </html>
    ';

?>
