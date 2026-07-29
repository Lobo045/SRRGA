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
        <p style="text-align: justify;"><span style="font-size: 12px;">Por resolución del '.$doc_info[0]['director'].'
                Director General del Registro Civil en el Estado, en el Exp. No. '.$doc_info[0]["no_exp"].', de fecha de '. $doc_fecha_hoy.',
                referente al jucio Administrativo de ACLARACIÓN, promovido por '.$comp_answer .' en
                cuyo SEGUNDO PUNTO RESOLUTIVO ACLARA &nbsp;el acta de '.$actos[$doc_info[0]['acto']].' a nombre de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"] .' inscrita bajo
                el No. '.$doc_info[0]['acta'].', de fecha '.$dateArray.'; levantada por el C. Oficial '.$doc_info[0]['oficialia'].' del Registro Civil de '.$doc_info[0]['municipio'] .', N.L. a
                fin de que se asiente como sigue:&nbsp;</span></p>
                <br>
        <table style="width: 100%; font-size: 8px;">
            <tbody>
                <tr>
                    <td style="width: 50%; text-align: center;"><b>DICE</b></td>
                    <td style="width: 40%; text-align: center;"><b>DEBE DECIR:</b></td>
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
            <p style="text-align: right;">Monterrey N.L. '.$doc_fecha_hoy.'</p>
            <p style="text-align: right;">'.$doc_info[0]['director'].'</p>
            <p style="text-align: right;">DIRECTOR GENERAL DEL REGISTRO CIVIL</p>
            <p style="text-align: right;">DIRECCIÓN</p>
            <p style="text-align: right;"><br></p>
            <p style="text-align: left;">ELABORO: '. $uc[0][0].'2026</p>
            <p style="text-align: left;"><br></p>
          </div>
          <hr>
        <p style="text-align: justify;"><span style="font-size: 12px;">Por resolución del '.$doc_info[0]['director'].'
                Director General del Registro Civil en el Estado, en el Exp. No. '.$doc_info[0]["no_exp"].', de fecha de '.$doc_fecha_hoy.',
                referente al jucio Administrativo de ACLARACIÓN, promovido por '. $comp_answer .' en
                cuyo SEGUNDO PUNTO RESOLUTIVO ACLARA &nbsp;el acta de '.$actos[$doc_info[0]['acto']].' a nombre de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"] .' inscrita bajo
                el No. '.$doc_info[0]['acta'].', de fecha '.$dateArray.'; levantada por el C. Oficial '.$doc_info[0]['oficialia'].' del Registro Civil de '.$doc_info[0]['municipio'] .', N.L. a
                fin de que se asiente como sigue:&nbsp;</span></p>
                <br>
        <table style="width: 100%; font-size: 8px;">
            <tbody>
                <tr>
                    <td style="width: 50%; text-align: center;"><b>DICE</b></td>
                    <td style="width: 40%; text-align: center;"><b>DEBE DECIR:</b></td>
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
            <p style="text-align: right;">Monterrey N.L. '.$doc_fecha_hoy.'</p>
            <p style="text-align: right;">'.$doc_info[0]['director'].'</p>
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
