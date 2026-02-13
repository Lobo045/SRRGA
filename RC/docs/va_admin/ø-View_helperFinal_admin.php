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
  $delimiter = "-";
  $data = explode($delimiter, $ofi_date);


  $fecha = $data[2]." de ".$meses[(int)$data[1]]." de ".$data[0]; 
  $fecha = $data_day." de ".$meses[(int)$data_month]." de ".$data_year;  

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
        font-family: 'Branding', sans-serif;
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
</style>
  <div class="border">
    <div class='head'>
      <div class='pull-left1'>
        <h1>
          <img class='img-1' src="<?php echo $nombreImagen_1 ?>" alt='N/A'>
          <img class='img-2' src="<?php echo $nombreImagen_2 ?>" alt='RGA'>
        </h1>
      </div>
      <div class='pull-right1'>
        <h1><img class='img-3' src="<?php echo $nombreImagen_3 ?>" alt='N/A'></h1>
        <p> </p>
        <p class='intro'>Of. <?php echo $ofi_doc ?>
        <!-- <p class='intro'>Monterrey, Nuevo León a  <?php echo $fecha ?> </p> -->
        </p>
      </div>
    </div>
    <div class='body-1'>
      <table>
        <td>
          <p class='intro'>LIC. SANDRA MARISOL MORENO MORENO</p>
          <p class='intro'>COORDINADORA JURÍDICA DE LA</p>
          <p class='intro'>DIRECCION GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>PRESENTE.- </p>
        </td>
      </table>
    </div>
        <div class='body-2'>
          <table>
            <td>
            <?php if($select_type === '1'): ?>
            <p class='text-justify'>Por medio del presente se procede a realizar lo solicitado en oficio enviado por el oficial 4 de MONTERREY el cual trae fecha RECIBIDO del 17 del mes de JULIO del 2025, oficio del Dpto. Juridico CJ/132/2025 hacia informatica recibido el 24 de SEPTIEMBRE del 2025, para ejecutar lo solicitado, en el cual solicitan CANCELACION en Sistema de acta DIVORCIO 6 del 17 ENERO del 2022 ya que se duplico estando en el Sistema la 06 y 154 DEL 2021 quedando en el Sistema como la correcta la 154 a nombre de RICARDO LOERA GALLEGOS Y HILDA PATRICIA BLANCO CORONADO a continuation se detalla lo ejecutado de acuerdo a la solicitud. OFICIO LISTO --YA SE EJECUTO ya quedo el oficio.</p>
            <p class='text-justify'>Sobre el <?php print_r($ofi_ver)?> a Nombre de <?php print_r($ofi_per)?> y con los siguientes datos.</p>
            <p class='text-justify'><img src="<?php print_r($respuesta)?>" alt=""></b></p>
            <p class='text-justify'><?php print_r($mas_info)?></p>   
            <p class='text-justify'>Sin mas por el momento, solicitud lista.</p>

            
            
            <?php elseif($select_type === '2'): ?>
            <p class='text-justify'>Por medio del presente se procede a realizar lo solicitado en oficio enviado por el oficial 3 de GUADALUPE, N.L. el cual trae fecha del 8 del mes de Julio del 2024 recibido el 14 de Agosto del 2024, en el cual se solicitan HABILITAR CLAVE para modificación o impresión en Sistema de DIVORCIO de acta 145 del 1 de Julio del 2024 a nombre de PEDRO DAMIAN NAVARRO RODRIGUEZ y REBECA ALANIS MONTOYA a continuation se detalla lo ejecutado de acuerdo a la solicitud.</p>
            <p class='text-justify'>Sobre el <?php print_r($ofi_ver)?> a Nombre de <?php print_r($ofi_per)?> y con los siguientes datos.</p>
            <p class='text-justify'><img src="<?php print_r($respuesta)?>" alt=""></b></p>
            <p class='text-justify'><?php print_r($mas_info)?></p>
            <p class='text-justify'>Sin mas por el momento, solicitud lista.</p>



            <?php elseif($select_type === '3'): ?>
            <p class='text-justify'>Por medio del presente se procede a realizar lo solicitado por la coordinación Juridica para la revision del acta y verificar en Sistema SID si tiene alguna impresión o movimientos efectuados en sistema. A continuation se detallan los datos del acta a revision y lo encontrado de acuerdo a la solicitud.</p>
            <p class='text-justify'><img src="<?php print_r($respuesta)?>" alt=""></b></p>
            <p class='text-justify'><?php print_r($mas_info)?></p>
            <p class='text-justify'>Sin mas por el momento, solicitud lista.</p>
            <?php endif ?>

            <p class='text-justify'></p><br>
            <p class='text-justify'></p><br>
            <p class='text-justify'></p><br>
            <p class='text-justify'></p><br>
            <p class='text-justify'></p><br>
            <p class='text-justify'></p><br>
            <p class='text-justify'></p><br>
            </td>
          </table>
        </div>

    <div class='signature'>
      <div class='signature-img'>
        <table align='center'>
          <td>
            <p class='text-center'><img class='img-5' src="<?php echo($imagenBase64_5) ?>" alt=' '></p>
          </td>
        </table>
      </div>
      <table align='center'>
        <td>
          <p class='text-center'>A T E N T A M E N T E</p>
          <p class='text-center'> <?php print_r($fecha)?> </p><br>
          <p class='text-center'> </p><br>
          <p class='text-center'> </p><br>
          <p class='text-center'> <?php print_r($fullName)?> </p><br>
          <p class='text-center'> <?php print_r($puesto) ?> ADSCRITO A LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL DEL ESTADO</p><br>
        </td>
      </table>
    </div>


    <div class='footer-1'>
      <table align='center'>
        <td>
          <p class='text-center'><img class='img-4' src="<?php echo $nombreImagen_4?>" alt="<?php echo $imagenBase64_4?>">
          </p>
        </td>
      </table>
    </div>

    <div class='footer-2'>
      <table align='center'>
        <td>
          <p class='end-1 text-center'>DIRECCIÓN GENERAL DEL REGISTRO CIVIL <b class='end-2 text-center'> | rc.direccion@nuevoleon.gob.mx | www.nl.gob.mx/GeneraldeGobierno</b></p>
          <!-- <p class='end-1 text-center'>SUBSECRETARÍA DE ASUNTOS JURÍDICOS Y ATENCIÓN CIUDADANA</p> -->
          <!-- <p class='end-2 text-center'>www.nl.gob.mx | Tel. 8120332880 / 2020338435</p> -->

          <p class='end-2 text-center'>Pabellón Ciudadano Piso 3, Washington 2000, Obrera, Monterrey, Nuevo León,C.P.64010 | Tel. 81 2033 2880</p>
          <!-- <p class='end-2 text-center'>@gobiernodenuevoleon</p> -->
        </td>
      </table>
    </div>
  </div>