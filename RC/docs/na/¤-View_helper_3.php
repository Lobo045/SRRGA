<?php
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
  $fecha = $data_day." de ".$monthName." de ".$data_year;
  ?>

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
<div class='body-1' style="padding: 3rem 5rem 3rem 6rem">
<p style="text-align: center;"><strong><span style="font-size: 14px;">GOBIERNO DEL ESTADO DE NUEVO
            LEÓN&nbsp;</span></strong></p>
<p style="text-align: center;"><span style="font-size: 14px;"><strong>DIRECCIÓN GENERAL DEL REGISTRO
            CIVIL</strong></span></p>
<p style="text-align: center;"><strong><span style="font-size: 12px;">MARGINAL DE ACLARACIÓN</span></strong></p>
<p style="text-align: left;"><span style="font-size: 14px;">Por resolución del C. LIC. ABELARDO GARICA GONZALEZ
        Director General del Registro Civil en el Estado, en el Exp. No. 4735/2025, de fecha <?php echo $fecha_hoy ?>,
        referente al jucio Administrativo de ACLARACION, promovido por <?php echo $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"] .' '. $all_dep[$doc_info[0]["prom"]] ?> en
        cuyo SEGUNDO PUNTO RESOLUTIVO ACLARA &nbsp;el acta de <?php echo $actos[$doc_info[0]['acto']] ?> a nombre de <?php echo $doc_info[0]['municipio'] ?> inscrita bajo
        el No. <?php echo $doc_info[0]['acta'] ?> de fecha de <?php echo $dateArray ?>; levanta por el C. Oficial <?php echo $doc_info[0]['oficialia'] ?> 
        del Registro Civil de <?php echo $doc_info[0]['municipio'] ?>, N.L. a fin de que se asiente como sigue:&nbsp;</span></p>
<table style="width: 100%;">
    <tbody>
        <tr>
            <td style="width: 50%; text-align: center;">DICE</td>
            <td style="width: 40%; text-align: center;">DEBE DECIR:</td>
        </tr>
        <tr>
            <td style="width: 60%; font-size: 12px">
              <?php foreach ($debe as $palabra): ?>
                <li><?php echo $palabra ?></li>
              <?php endforeach ?>
            </td>
            <td style="width: 40%; font-size: 12px">
            <ul>
              <?php foreach ($decir as $palabra): ?>
                <li><?php echo $palabra ?></li>
              <?php endforeach ?>
              </ul>
            </td>
        </tr>
    </tbody>
</table>
  <p style="text-align: right;"><span style="font-size: 11px;">Monterrey N.L. <?php echo $fecha_hoy ?></span></p>
  <p style="text-align: right;"><span style="font-size: 11px;">LIC. ABELARDO GARICA GONZALEZ</span></p>
  <p style="text-align: right;"><span style="font-size: 11px;">DIRECTOR GENERAL DEL REGISTRO CIVIL</span></p>
  <p style="text-align: right;"><span style="font-size: 11px;">DIRECCION</span></p>
  <p style="text-align: right;"><br></p>
  <p style="text-align: left;"><span style="font-size: 11px;">ELABORO: <?php echo $uc[0][0]?></span></p>
  <p style="text-align: left;"><br></p>
  <hr>
<p style="text-align: left;"><span style="font-size: 14px;">Por resolución del C. LIC. ABELARDO GARICA GONZALEZ
        Director General del Registro Civil en el Estado, en el Exp. No. 4735/2025, de fecha <?php echo $fecha_hoy ?>,
        referente al jucio Administrativo de ACLARACION, promovido por <?php echo $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"] .' '. $all_dep[$doc_info[0]["prom"]]  ?> en
        cuyo SEGUNDO PUNTO RESOLUTIVO ACLARA &nbsp;el acta de <?php echo $actos[$doc_info[0]['acto']] ?> a nombre de <?php echo $doc_info[0]['municipio'] ?> inscrita bajo
        el No. <?php echo $doc_info[0]['acta'] ?> de fecha de <?php echo $dateArray ?>; levanta por el C. Oficial <?php echo $doc_info[0]['oficialia'] ?> 
        del Registro Civil de <?php echo $doc_info[0]['municipio'] ?>, N.L. a fin de que se asiente como sigue:&nbsp;</span></p>
<table style="width: 100%;">
    <tbody>
        <tr>
            <td style="width: 50%; text-align: center;">DICE</td>
            <td style="width: 40%; text-align: center;">DEBE DECIR:</td>
        </tr>
        <tr>
            <td style="width: 60%; font-size: 12px">
              <?php foreach ($debe as $palabra): ?>
                <li><?php echo $palabra ?></li>
              <?php endforeach ?>
            </td>
            <td style="width: 40%; font-size: 12px">
            <ul>
              <?php foreach ($decir as $palabra): ?>
                <li><?php echo $palabra ?></li>
              <?php endforeach ?>
              </ul>
            </td>
        </tr>
    </tbody>
</table>
  <p style="text-align: right;"><span style="font-size: 11px;">Monterrey N.L. <?php echo $fecha_hoy ?></span></p>
  <p style="text-align: right;"><span style="font-size: 11px;">LIC. ABELARDO GARICA GONZALEZ</span></p>
  <p style="text-align: right;"><span style="font-size: 11px;">DIRECTOR GENERAL DEL REGISTRO CIVIL</span></p>
  <p style="text-align: right;"><span style="font-size: 11px;">DIRECCION</span></p>
  <p style="text-align: right;"><br></p>
  <p style="text-align: left;"><span style="font-size: 11px;">ELABORO: <?php echo $uc[0][0]?></span></p>
  <p style="text-align: left;"><br></p>
  <hr>
</div>