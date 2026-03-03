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

  $palabras = '';
  foreach ($debe as $palabra){
  $palabras .= "<li>{$palabra}</li>";
  };

  $palabras_1 = '';
  foreach ($decir as $palabra){
  $palabras_1 .= "<li>{$palabra}</li>";
  };

  if($total_lines > 0 && $total_lines <= 10){
    $font = "10px";
  }elseif($total_lines > 10 && $total_lines <= 20){
    $font = "9px";
  }elseif($total_lines > 20){
    $font = "8px";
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
      text-align: justify;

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
</style>
<div class='body-1' style='padding: 3rem 5rem 3rem 6rem'>
<p style='text-align: center;'><strong><span style='font-size: 14px;'>GOBIERNO DEL ESTADO DE NUEVO
            LEÓN&nbsp;</span></strong></p>
<p style='text-align: center;'><span style='font-size: 14px;'><strong>DIRECCIÓN GENERAL DEL REGISTRO
            CIVIL</strong></span></p>
<p style='text-align: center;'><strong><span style='font-size: 12px;'>MARGINAL DE ACLARACIÓN</span></strong></p>
<p style='text-align: left;'><span style='font-size: 14px;'>Por resolución del C. LIC. ABELARDO GARICA GONZALEZ
        Director General del Registro Civil en el Estado, en el Exp. No. ".$doc_info[0]['no_exp'].", de fecha ".$fecha_hoy .",
        referente al jucio Administrativo de ACLARACION, promovido por ".$comp_answer ." en
        cuyo SEGUNDO PUNTO RESOLUTIVO ACLARA &nbsp;el acta de ".$actos[$doc_info[0]['acto']] ." a nombre de ".$doc_info[0]['municipio'] ." inscrita bajo
        el No. ".$doc_info[0]['acta'] ." de fecha de ".$dateArray ."; levanta por el C. Oficial ".$doc_info[0]['oficialia'] ." 
        del Registro Civil de ".$doc_info[0]['municipio'] .", N.L. a fin de que se asiente como sigue:&nbsp;</span></p>
<table style='width: 100%;'>
    <tbody>
        <tr>
            <td style='width: 50%; text-align: center;'>DICE</td>
            <td style='width: 40%; text-align: center;'>DEBE DECIR:</td>
        </tr>
        <tr>
            <td style='width: 60%; font-size: 12px'>".$palabras."</td>
            <td style='width: 40%; font-size: 12px'><ul>".$palabras_1."</ul>
            </td>
        </tr>
    </tbody>
</table>
  <p style='text-align: right;'><span style='font-size: 11px;'>Monterrey N.L. ".$fecha_hoy ."</span></p>
  <p style='text-align: right;'><span style='font-size: 11px;'>LIC. ABELARDO GARICA GONZALEZ</span></p>
  <p style='text-align: right;'><span style='font-size: 11px;'>DIRECTOR GENERAL DEL REGISTRO CIVIL</span></p>
  <p style='text-align: right;'><span style='font-size: 11px;'>DIRECCION</span></p>
  <p style='text-align: right;'><br></p>
  <p style='text-align: left;'><span style='font-size: 11px;'>ELABORO: ". $uc[0][0]."2026</span></p>
  <p style='text-align: left;'><br></p>
  <hr>
<p style='text-align: left;'><span style='font-size: 14px;'>Por resolución del C. LIC. ABELARDO GARICA GONZALEZ
        Director General del Registro Civil en el Estado, en el Exp. No. ".$doc_info[0]['no_exp'].", de fecha ".$fecha_hoy .",
        referente al jucio Administrativo de ACLARACION, promovido por ".$comp_answer ." en
        cuyo SEGUNDO PUNTO RESOLUTIVO ACLARA &nbsp;el acta de ".$actos[$doc_info[0]['acto']] ." a nombre de ".$doc_info[0]['municipio'] ." inscrita bajo
        el No. ".$doc_info[0]['acta'] ." de fecha de ".$dateArray ."; levanta por el C. Oficial ".$doc_info[0]['oficialia'] ." 
        del Registro Civil de ".$doc_info[0]['municipio'] .", N.L. a fin de que se asiente como sigue:&nbsp;</span></p>
<table style='width: 100%;'>
    <tbody>
        <tr>
            <td style='width: 50%; text-align: center;'>DICE</td>
            <td style='width: 40%; text-align: center;'>DEBE DECIR:</td>
        </tr>
        <tr>
            <td style='width: 60%; font-size: 12px'>
              ".$palabras."
            </td>
            <td style='width: 40%; font-size: 12px'>
            <ul>
              ".$palabras_1."
              </ul>
            </td>
        </tr>
    </tbody>
</table>
  <p style='text-align: right;'><span style='font-size: 11px;'>Monterrey N.L. ".$fecha_hoy ."</span></p>
  <p style='text-align: right;'><span style='font-size: 11px;'>LIC. ABELARDO GARICA GONZALEZ</span></p>
  <p style='text-align: right;'><span style='font-size: 11px;'>DIRECTOR GENERAL DEL REGISTRO CIVIL</span></p>
  <p style='text-align: right;'><span style='font-size: 11px;'>DIRECCION</span></p>
  <p style='text-align: right;'><br></p>
  <p style='text-align: left;'><span style='font-size: 11px;'>ELABORO: ". $uc[0][0]."2026</span></p>
  <p style='text-align: left;'><br></p>
  <hr>
</div>
  ";

    $style = "
      html {
        font-family: Arial, sans-serif;;
        font-style: normal;
        font-weight: lighter;
        text-align: justify;
      }
    @page {
      size: legal;
    } 



      .text-center{
        text-align:center;
      }

      .text-justify{
        text-align: justify;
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
        width: 100%;
      }
      p {
        line-height: 1.25;
        margin-bottom: 1px; 
      }
        p + p {
      margin-top: .5em;
      } 
      ";
    $html = '
      <!doctype html>
      <html lang="en-US">
        <head>

      <style>'.$style.'</style>

      </head>
          <body>

      <div style="padding: 0 6% 0 6%">
        <p style="text-align: center;"><strong><span style="font-size: 12px;">GOBIERNO DEL ESTADO DE NUEVO
                    LEÓN&nbsp;</span></strong></p>
        <p style="text-align: center;"><span style="font-size: 12px;"><strong>DIRECCIÓN GENERAL DEL REGISTRO
                    CIVIL</strong></span></p>
        <p style="text-align: center; text-align: CENTER;"><strong><span style="font-size: 12px;">MARGINAL DE ACLARACIÓN</span></strong></p>
        <p style="text-align: justify;"><span style="font-size: 12px;">Por resolución del C. LIC. ABELARDO GARICA GONZALEZ
                Director General del Registro Civil en el Estado, en el Exp. No. '.$doc_info[0]["no_exp"].', de fecha de '.$fecha_hoy.',
                referente al jucio Administrativo de ACLARACION, promovido por '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"] .' '. $all_dep[$doc_info[0]["prom"]] .' en
                cuyo SEGUNDO PUNTO RESOLUTIVO ACLARA &nbsp;el acta de '.$actos[$doc_info[0]['acto']].' a nombre de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"] .' inscrita bajo
                el No. '.$doc_info[0]['acta'].', de fecha '.$dateArray.'; levanta por el C. Oficial '.$doc_info[0]['oficialia'].' del Registro Civil de Monterrey, N.L. a
                fin de que se asiente como sigue:&nbsp;</span></p>
                <br>
        <table style="width: 100%; font-size: 8px;">
            <tbody>
                <tr>
                    <td style="width: 50%; text-align: center;">DICE</td>
                    <td style="width: 40%; text-align: center;">DEBE DECIR:</td>
                </tr>
                <tr>
                    <td style="width: 60%; font-size: '.$font.';">'.$palabras.'</td>
                    <td style="width: 40%; font-size: '.$font.';">'.$palabras_1.'</td>
                </tr>
            </tbody>
        </table>
          <div style="text-align: right; font-size: 9px;" >
            <p style="text-align: left;">Se hace la presente Anotación Marginal de conformidad con 
            el Artículo 138 del Código Civil del Estado de Nuevo León en vigor. DOY FÉ</p>
            <p style="text-align: right;">Monterrey N.L. '.$fecha_hoy.'</p>
            <p style="text-align: right;">LIC. ABELARDO GARICA GONZALEZ</p>
            <p style="text-align: right;">DIRECTOR GENERAL DEL REGISTRO CIVIL</p>
            <p style="text-align: right;">DIRECCIÓN</p>
            <p style="text-align: right;"><br></p>
            <p style="text-align: left;">ELABORO: '. $uc[0][0].'2026</p>
            <p style="text-align: left;"><br></p>
          </div>
          <hr>
        <p style="text-align: justify;"><span style="font-size: 12px;">Por resolución del C. LIC. ABELARDO GARICA GONZALEZ
                Director General del Registro Civil en el Estado, en el Exp. No. '.$doc_info[0]["no_exp"].', de fecha de '.$fecha_hoy.',
                referente al jucio Administrativo de ACLARACION, promovido por '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"] .' '. $all_dep[$doc_info[0]["prom"]] .' en
                cuyo SEGUNDO PUNTO RESOLUTIVO ACLARA &nbsp;el acta de '.$actos[$doc_info[0]['acto']].' a nombre de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"] .' inscrita bajo
                el No. '.$doc_info[0]['acta'].', de fecha '.$dateArray.'; levanta por el C. Oficial '.$doc_info[0]['oficialia'].' del Registro Civil de Monterrey, N.L. a
                fin de que se asiente como sigue:&nbsp;</span></p>
                <br>
        <table style="width: 100%; font-size: 8px;">
            <tbody>
                <tr>
                    <td style="width: 50%; text-align: center;">DICE</td>
                    <td style="width: 40%; text-align: center;">DEBE DECIR:</td>
                </tr>
                <tr>
                    <td style="width: 60%; font-size: '.$font.';">'.$palabras.'</td>
                    <td style="width: 40%; font-size: '.$font.';">'.$palabras_1.'</td>
                </tr>
            </tbody>
        </table>
          <div style="text-align: right; font-size: 9px;" >
            <p style="text-align: left;">Se hace la presente Anotación Marginal de conformidad con 
            el Artículo 138 del Código Civil del Estado de Nuevo León en vigor. DOY FÉ</p>
            <p style="text-align: right;">Monterrey N.L. '.$fecha_hoy.'</p>
            <p style="text-align: right;">LIC. ABELARDO GARICA GONZALEZ</p>
            <p style="text-align: right;">DIRECTOR GENERAL DEL REGISTRO CIVIL</p>
            <p style="text-align: right;">LIBRO</p>
            <p style="text-align: right;"><br></p>
            <p style="text-align: left;">ELABORO: '. $uc[0][0].'2026</p>
            <p style="text-align: left;"><br></p>
          </div>
          <hr>
          <p><br></p>
      </div>

      </body>
      </html>'
?>
