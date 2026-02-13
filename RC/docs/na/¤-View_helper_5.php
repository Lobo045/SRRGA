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
  <p>OTRO SÍ: EN RELACIÓN A LA SOLICTUD ADMINISTRATIVA DE ACLARACIÓN RESUELTA AL ANVERSO, ES DE APLICARSE TAMBIÉN COMO FUNDAMENTO DE LA MISMA LO DISPUESTO POR LOS ARTÍCULOS 11, EN ESPECIAL LAS FRACCIONES: VI YVII 45,
    46,47,48,49 T DEMÁS RELATIVOS DE LA LEY DE REGISTRO CIVIL EN EL ESTADO DE NUEVO LEÓN.
  </p>
  <p><br></p>
  <p><br></p>
  <p><br></p>
  <p><br></p>
  <p><br></p>
  <p class="text-center" >LIC. ABELARDO GARCÍA GONZÁLEZ</p>
  <p class="text-center" >DIRECTOR GENERAL DEL REGISTRO CIVIL EN EL ESTADO</p>
  <p style="text-align: right;"><br></p>
  <p style="text-align: right;"><br></p>
  <p style="text-align: right;"><br></p>
  <p style="text-align: right;"><br></p>
  <p style="text-align: right;"><br></p>
</div>