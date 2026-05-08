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
    $font = "13px";
  }elseif($total_lines > 10 && $total_lines <= 17){
    $font = "12px";
  }elseif($total_lines > 17){
    $font = "11px";
  }


?>

<?php
$doc_total =
"
<style>
    .border{
      border-style: solid;
      border-top: 3rem solid white; 
      border-right: 2.5rem solid white; 
      border-left: 2.5rem solid white;
      /* border-style: solid;
      border-color: white;
      border-width: 40px; */
    }

    .text-center{
      text-align:center;
    }

    .text-justify{
      text-align: justify;
    }
    
    .img-1 {
      height: 150px;
      width: 300px;
    }

    .img-2 {
      height: 5px;
      width: 5px;
    }

    .img-3 {
      height: 165px;
      width: 140px;
      margin-top: -15px;
      display: block;
      margin-left: auto;
      margin-right: 0; 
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

    .pull-left1 {
      float: left !important;
    }

    .pull-right1 {
      float: right !important;
      font-size: 105%;      
      font-family: 'Branding', Light;
      font-weight: 500; 
    }

    .head {
      top: 1%;
      width: 100%;
      position: relative;
    }

    .body-1 {
      width: 100%;
      position: relative;
      font-size: 100%;      
        font-family:  Arial, sans-serif;
        font-weight: 500; 
    }

    .body-2 {
      width: 100%;
      position: relative;
      font-size: 120%;      
        font-family: 'Branding', Light;
        font-weight: 500; 
      text-align: justify;
    }
    
    .intro {
      line-height: 0.2;
    }

    .t-letter {
      font-family: 'Branding', Light;
    }

    .signature {
      top: 20%;
      width: 100%;
      position: relative;
      font-size: 105%;
      line-height: 0.2;
    }

    .signature-img {
      overflow: visible; 
        top: 0; 
        height: 0; 
      position: sticky;
    }

    .background-img {
      position: sticky;
      height: 0; 
      overflow: visible;
    }

    .footer-1 {
      top: 20%;
      width: 100%;
      position: relative;
      line-height: 0.01;
    }

    .footer-2 {
      top: 20%;
      width: 100%;
      position: relative;
      line-height: 0.01;
    }

    .end-1 {
      font-family: 'Blatant Bold';
      font-size: 95%;      
        font-family: 'Branding', sans-serif;
        font-weight: 1000; 

    }

    .end-2 {
      font-family: 'Branding SF SemiLight';
      /* font-size: 8pt; */
      font-size: 95%;      
        font-family: 'Branding', sans-serif;
        font-weight: 500; 
    }
    b{
        font-size: 105%;      
        font-family: 'Branding', Bold;
        font-weight: 1000; 
    }
  hr {
    height: 1px;
    border: none;
    background-color: #333; /* Sets the line color */
    width: 100%; /* Sets the line width */
    margin: auto; /* Centers the line */
  }
    .text_area {
    display:inline-block;
    border: solid 1px #000;
    min-height:10px;
    width: 75%;
  }
<style>
    .border{
      border-style: solid;
      border-top: 3rem solid white; 
      border-right: 2.5rem solid white; 
      border-left: 2.5rem solid white;
      /* border-style: solid;
      border-color: white;
      border-width: 40px; */
    }

    .text-center{
      text-align:center;
    }

    .text-justify{
      text-align: justify;
    }
    
    .img-1 {
      height: 150px;
      width: 300px;
    }

    .img-2 {
      height: 5px;
      width: 5px;
    }

    .img-3 {
      height: 165px;
      width: 140px;
      margin-top: -15px;
      display: block;
      margin-left: auto;
      margin-right: 0; 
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

    .pull-left1 {
      float: left !important;
    }

    .pull-right1 {
      float: right !important;
      font-size: 105%;      
      font-family: 'Branding', Light;
      font-weight: 500; 
    }

    .head {
      top: 1%;
      width: 100%;
      position: relative;
    }

    .body-1 {
      width: 100%;
      position: relative;
      font-size: 100%;      
        font-family:  Arial, sans-serif;
        font-weight: 500; 
    }

    .body-2 {
      width: 100%;
      position: relative;
      font-size: 120%;      
        font-family: 'Branding', Light;
        font-weight: 500; 
      text-align: justify;
    }
    
    .intro {
      line-height: 0.2;
    }

    .t-letter {
      font-family: 'Branding', Light;
    }

    .signature {
      top: 20%;
      width: 100%;
      position: relative;
      font-size: 105%;
      line-height: 0.2;
    }

    .signature-img {
      overflow: visible; 
        top: 0; 
        height: 0; 
      position: sticky;
    }

    .background-img {
      position: sticky;
      height: 0; 
      overflow: visible;
    }

    .footer-1 {
      top: 20%;
      width: 100%;
      position: relative;
      line-height: 0.01;
    }

    .footer-2 {
      top: 20%;
      width: 100%;
      position: relative;
      line-height: 0.01;
    }

    .end-1 {
      font-family: 'Blatant Bold';
      font-size: 95%;      
        font-family: 'Branding', sans-serif;
        font-weight: 1000; 

    }

    .end-2 {
      font-family: 'Branding SF SemiLight';
      /* font-size: 8pt; */
      font-size: 95%;      
        font-family: 'Branding', sans-serif;
        font-weight: 500; 
    }
    b{
        font-size: 105%;      
        font-family: 'Branding', Bold;
        font-weight: 1000; 
    }
  hr {
    height: 1px;
    border: none;
    background-color: #333; /* Sets the line color */
    width: 100%; /* Sets the line width */
    margin: auto; /* Centers the line */
  }
    .text_area {
    display:inline-block;
    border: solid 1px #000;
    min-height:10px;
    width: 75%;
  }
    .under {
      text-decoration: underline;
      text-decoration-color: black;
      text-decoration-style: solid;
      text-decoration-thickness: 1px;
      text-underline-offset: 5px;
    }
</style>

  <div class='body-1' style='padding: 3rem 5rem 3rem 6rem'>
    <p style='text-align: center;'><strong><span style='font-size: 18px;'>E S T A D O S U N I D O S M E X I C A
          N O S</span></strong></p>
    <p style='text-align: center;'><strong>ESTADO DE NUEVO LEÓN</strong></p>
    <p style='text-align: center;'><strong><span style='font-size: 15px;'>DIRECCIÓN GENERAL DEL Registro Civil EN EL
          ESTADO</span></strong></p>
    <p style='text-align: right;'><strong>EXPEDIENTE No. ".$doc_info[0]['no_exp']."</strong></p>
    <p style='text-align: right;'><br></p>
    <p style='text-align: right;'><span style='font-size: 19px;'>Monterrey, N. L., a ".$doc_fecha_hoy ."</span></p>
    
    <p style='text-align: left;'><br></p>
    <span class='under' >Con el anteriro escrito y certificación del acta de Registro Civil que acompaña se tiene a ".$comp_answer ."</span>
    <hr><br>
    <hr><br>
      
    <p><span style='font-size: 19px;'>instaurando el Procedimiento Administrativo de Aclaración, cuyo expediente se
        cita al rubro, a que se centrae el segundo párrafo del artículo 137 del Código Civil vigente en el
        Estado, respecto del acta de ".$actos[$doc_info[0]['acto']] ." número ".$doc_info[0]['acta'] .", levantada con fecha de ".$dateArray .", 
        ante el C. Oficial ".$doc_info[0]['oficialia'] ."
        del Registro Civil del Municipio de ".$doc_info[0]['municipio'] .", NUEVO LEÓN.</span></p> 
    <p style='text-align: center;'><span style='font-size: 19px;'><strong>C O N S I D E R A N D O</strong></span></p>
    <p style='text-align: left;'><span style='font-size: 19px;'><strong>PRIMERO:</strong>En primer término, de
        autos se advierte que la parte promovente acredita su legitimidad para promover el presente juicio de
        aclaración, con el acta cuya enmienda solicita, al tenor del artículo 136 del Código Civil y artículo
        9 del código de procedimientos Civiles, ambos en vigor en el estado.</span></p>
    <p style='text-align: left;'><span style='font-size: 19px;'><strong>SEGUNDO:</strong>De conformidad con lo
        dispuesto por el segundo párrafo del artículo 137 del Código Civil vigente en el Estado, artículos 11, en especial las fracciones:
        VI y VII, 45.46.47.48,49 y demás relativos de la ley de Registro Civil en el estado de Nuevo León, 
        aclaración de las Actas del Registro Civil procede cuando en la inscripción respectiva existan errores
        mecanográficos u ortográficos manifiestos, entendiéndose por estos los que se desprendan
        fehacientemente de la sola lectura de la inscripción correspondiente, para cuyo efecto dichos casos se
        tramitan ante esta Dirección General del Registro Civil.</span></p>
    <p style='text-align: left;'><span style='font-size: 19px;'><strong>TERCERO:</strong> En la especie, el promovente
        solicita la aclaración del acta mencionada, aduciendo:</span></p>
    <p style='text-align: left;'><span style='font-size: 19px;'>".$doc_info[0]['wrong'].";para lo cual acompaña(ron)
        las siguientes pruebas:</span></p>
        <span style='font-size: 19px;'>".$doc_info[0]['pruebas']."</span></p>

        <p><span style='font-size: 19px;'>Que a fin de resolver lo anterior se trajo a la vista el
            documento público base de la acción y de su lectura se observa la irregularidad que se discute, en efecto
            debe de estresarse a la magnificación de la parte interesada que se considera de buena fe, puesto que
            solamente al interesado(s) compete la correcta estructuración de ducha acta y mientras no exista prueba en
            contrario, así debe concederse la aclaración solicitada, por lo que es de resolverse y se
            resuelve:</span></p>
    <p style='text-align: left;'><span style='font-size: 19px;'>Procede la aclaración de acta del estado civil
        solicitada por el compareciente.</span></p>
    <p style='text-align: left;'><span style='font-size: 19px;'><strong>SEGUNDO</strong>: Aclárese el acta de
        ".$actos[$doc_info[0]['acto']] ." número ".$doc_info[0]['acta'] .", de fecha de ".$dateArray .", 
        levantada ante la fe del C. Oficial ".$doc_info[0]['oficialia'] ." del
        Registro Civil del Municipio de '".$doc_info[0]['municipio'].", NUEVO LEÓN' a fin de que en la misma se asiente:
        ".$doc_info[0]['correction'].", como aparece actualmente.</span></p>
    <p style='text-align: left;'><span style='font-size: 19px;'><strong>TERCERO</strong>: Remítase copia de esta resolución al
        C. Oficial del Registro Civil mencionado, a fin que la cumpla en sus términos, procediéndose
        además, a la aclaración en el ejemplar del área de archivo a cargo de esta Dirección
        General, como fundamento en lo dispuesto por el artículo 138 del Código Civil del Estado en
        vigor.</span></p>
    <p style='text-align: left;'><span style='font-size: 19px;'>CUARTO: Así lo resolvió y firma el C. DIRECTOR
        GENERAL DEL REGISTRO CIVIL EN EL ESTADO, DOY FE.</span></p>
    <p style='text-align: left;'><br></p>
    <p style='text-align: center;'><span style='font-size: 19px;'>".$doc_info[0]['director']."</span></p>
    <p style='text-align: right;'><span style='font-size: 10px;'>ELABORO: ". $uc[0][0]."2026</span></p>
  </div>
  ";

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
    margin-bottom: 1px;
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
        <p style="text-align: right;"><br></p>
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

        <p style="margin"><span style="font-size: '.$font.';">  <strong style="padding-left: 10px">PRIMERO:</strong>En primer término, de
            autos se advierte que la parte promovente acredita su legitimidad para promover el presente juicio de
            aclaración, con el acta cuya enmienda solicita, al tenor del artículo 136 del Código Civil y artículo
            9 del código de procedimientos Civiles, ambos en vigor en el Estado.<br>

            <strong style="padding-left: 10px">SEGUNDO:</strong> De conformidad con lo
            dispuesto por el segundo párrafo del artículo 137 del Código Civil vigente en el Estado, artículos 11, en especial las fracciones:
            VI y VII, 45.46.47.48,49 y demás relativos de la ley de Registro Civil en el estado de Nuevo León, la
            aclaración de las Actas del Registro Civil procede cuando en la inscripción respectiva existan errores
            mecanográficos u ortográficos manifiestos, entendiéndose por estos los que se desprendan
            fehacientemente de la sola lectura de la inscripción correspondiente, para cuyo efecto dichos casos se
            tramitan ante esta Dirección General del Registro Civil.<br><br>
            <strong style="padding-left: 10px">TERCERO:</strong> En la especie, el promovente solicita la aclaración del acta mencionada, aduciendo:<br>
            '. $doc_info[0]['wrong'] .'; para lo cual acompaña(ron) las siguientes pruebas:<br>
            '.$doc_info[0]['pruebas'].'<br><br>
            Que a fin de resolver lo anterior se trajo a la vista el
            documento público base de la acción y de su lectura se observa la irregularidad que se discute, en efecto
            debe de estresarse a la magnificación de la parte interesada que se considera de buena fe, puesto que
            solamente al interesado(s) compete la correcta estructuración de ducha acta y mientras no exista prueba en
            contrario, así debe concederse la aclaración solicitada, por lo que es de resolverse y se
            resuelve:</span></p>

        <p style="padding-left: 15%"><span style="text-align: center; font-size: '.$font.';">Procede la aclaración de acta del estado civil
            solicitada por el compareciente.</span><br></p>

        <p><span style="font-size: '.$font.';"><strong>SEGUNDO</strong>:  <span style="padding-left: 10px">Aclárese el acta de
            '.$actos[$doc_info[0]['acto']].' número '.$doc_info[0]['acta'].', de fecha '.$dateArray.',
            levantada ante la fe del C. Oficial '.$doc_info[0]['oficialia'].' del
            Registro Civil del Municipio de '.$doc_info[0]['municipio'].', NUEVO LEÓN a fin de que en la misma se asiente:
            '.$doc_info[0]['correction'].' como aparece actualmente.</span></span><br>

        <span style="font-size: '.$font.';"><strong>TERCERO</strong>:  <span style="padding-left: 10px">Remítase copia de esta resolución al
            C. Oficial del Registro Civil mencionado, a fin que la cumpla en sus términos, procediéndose
            además, a la aclaración en el ejemplar del área de archivo a cargo de esta Dirección
            General, como fundamento en lo dispuesto por el artículo 138 del Código Civil del Estado en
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
