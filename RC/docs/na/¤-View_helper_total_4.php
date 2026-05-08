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
    <p><strong>GOBIERNO DEL ESTADO</strong></p>
    <p><strong>DE NUEVO LEÓN</strong></p>
    <p>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
    <p style='text-align: right;'><strong>EXPEDIENTE No. ".$doc_info[0]['no_exp']."</strong></p>
    <p style='text-align: right;'><br></p>
    <p style='text-align: right;'>Monterrey, N.L., a ".$doc_fecha_hoy ."</p>
    <p style='text-align: right;'><br></p>
    <p style='text-align: right;'><br></p>
    <p style='text-align: right;'><br></p>
    <p style='text-align: right;'><br></p>
    <p style='text-align: left;'><br></p>
    <p style='text-align: right;'><br></p>
    <p>Téngase por recibido el escrito del C. ".$comp_answer ." promoviendo Jucio Administrvio
        de Aclaracion de Acta, mismo que se admite en la via y forma legal propuesta. Fórmese expediente y
        regístrarse como corresponde el libro de gobierno</p>
    <p>Asimismo, en su oportunidad dictase la resolución correspondiente.</p>
    <p><br></p>
    <p><br></p>
    <p><br></p>
    <p><br></p>
    <p><br></p>
    <p>Así y con fundamento en el artículo 137 del Código Civil en vigor, lo acordó y fórma el
        ".$doc_info[0]['director'].", DIRECTOR DEL REGISTRO CIVIL EN EL ESTADO .- DOY FE.</p>
    <p><br></p>
    <p style='text-align: right;'><br></p>
    <p style='text-align: right;'><br></p>
    <p style='text-align: right;'><br></p>
    <p style='text-align: right;'><br></p>
    <p style='text-align: right;'><br></p>
    <p style='text-align: right;'>ELABORO: ". $uc[0][0]."2026</p>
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
