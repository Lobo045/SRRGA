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
        <p class='intro'>Monterrey, Nuevo León a  <?php echo $fecha ?> </p>
        <p class='intro'>Asunto:  <?php echo $ofi_asun ?></p>
        <p class='intro'>Oficio numero: <?php echo $ofi_num ?>
        </p>
      </div>
    </div>
    <div class='body-1'>
      <table>
        <td>
          <p class='intro'>LIC. CARLOS ALBERTO ARANGO ZERTUCHE</p>
          <p class='intro'>COORDINADOR DE INFORMATICA DE LA DIRECCIÓN GENERAL </p>
          <p class='intro'>DEL REGISTRO CIVIL DEL ESTADO DE NUEVO LEÓN</p>
          <p class='intro'>PRESENTE.- </p>
        </td>
      </table>
    </div>
        <div class='body-2'>
          <table>
            <td>
            <p class='text-justify'>Por medio del presente, me permito solicitar el valioso apoyo del área a su digno cargo, a fin de verificar la existencia de <b><?php echo $ofi_ver ?></b> registrados a nombre de <b><?php echo $ofi_per ?></b>, en cumplimiento a lo requerido mediante oficio remitido por <b><?php echo $ofi_reg ?></b>.</p>
            <?php if($ofi_archUp !== ''): ?>
            <p class='text-justify'>En seguimiento a lo anterior, se informa que durante la búsqueda realizada se localizaron <b><?php echo $ofi_archUp ?></b> a nombre de la persona citada, mismas que se anexan a la presente solicitud como soporte de prueba para la búsqueda correspondiente.</p>
            <?php endif ?>
            <p class='text-justify'>Por lo anterior, de la manera más atenta se solicita a esa Coordinación su valioso apoyo para realizar una búsqueda aún más exhaustiva, a fin de dar cumplimiento puntual al requerimiento judicial citado.</p>
            <p class='text-justify'>Agradezco de antemano la atención prestada a la presente solicitud. Sin otro particular, quedo de usted, reiterándole las seguridades de mi más atenta y distinguida consideración.</p>

            </td>
          </table>
        </div>

    <div class='signature'>
      <div class='signature-img'>
        <table align='center'>
          <td>
            <p class='text-center'><img class='img-5' src="<?php echo $imagenBase64_5 ?>" alt='N/A'></p>
          </td>
        </table>
      </div>
      <table align='center'>
        <td>
          <p class='text-center'>A T E N T A M E N T E</p>
          <p class='text-center'> </p><br>
          <p class='text-center'> </p><br>
          <p class='text-center'>
            <?php echo($user_in[0]['name'].' '.$user_in[0]['ap_pat'].' '.$user_in[0]['ap_mat']);?>
          </p>
          <p class='text-center'>
            <?php echo $ofi_pues ?> ADSCRITO A LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL DEL ESTADO
          </p>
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
          <p class='end-1 text-center'>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='end-1 text-center'>SUBSECRETARÍA DE ASUNTOS JURÍDICOS Y ATENCIÓN CIUDADANA</p>
          <p class='end-2 text-center'>www.nl.gob.mx | Tel. 8120332880 / 2020338435</p>
          <p class='end-2 text-center'>Pabellón Ciudadano Piso 3, Washington 2000, Obrera, Monterrey, Nuevo León,
            C.P.64010</p>
          <p class='end-2 text-center'>@gobiernodenuevoleon</p>
        </td>
      </table>
    </div>
  </div>