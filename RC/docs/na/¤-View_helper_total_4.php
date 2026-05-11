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
      .footer {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 5%; 
      }
      ";
    $html = '
      <!doctype html>
      <html lang="en-US">
        <head>

      <style>'.$style.'</style>

      </head>
          <body>

      <div style="padding: 2rem 3rem 0 3rem; font-size: 13px;">
        <p><strong>GOBIERNO DEL ESTADO</strong></p>
        <p><strong>DE NUEVO LEÓN</strong></p>
        <p>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;"><br></p>

        <p style="text-align: right;"><strong>EXPEDIENTE No. '.$doc_info[0]["no_exp"].'</strong></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;">Monterrey, N.L., a '.$doc_fecha_hoy.'</p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: left;"><br></p>
        <p style="text-align: right;"><br></p>
        <p>Téngase por recibido el anterior escrito del C. '.$comp_answer.' promoviendo Jucio Administrvio
            de Aclaracion de Acta, Mismo que se admite en la via y forma legal propuesta. Fórmese expediente y
            regístrarse como corresponde el libro de gobierno.</p>
        <p>Asimismo, en su oportunidad dictase la resolución correspondiente.</p>
        <p><br></p>
        <p><br></p>
        <p><br></p>
        <p><br></p>
        <p><br></p>
        <p>Así y con fundamento en el artículo 137 del Código Civil en vigor, lo acordó y fórma el
            '.$doc_info[0]['director'].', DIRECTOR DEL REGISTRO CIVIL EN EL ESTADO .- DOY FE.</p>
        <p><br></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right; font-size: 8px;" >ELABORO: '. $uc[0][0].'2026</p>
      </div>

      </body>
      </html>
    ';
 ?>
