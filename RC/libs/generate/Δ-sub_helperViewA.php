<?php
  // $sign           = remove_junk(ucfirst($user['sign_image']));
  // $sign           = $sign.'.png';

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

  //Si solo hay un concepto se borra el numero 
  if($data_20 == 1){
      $data_200 = " ";
  }else{
    $data_200 = " {$data_20}";
  }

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

    .pull-left {
      float: left !important;
    }

    .pull-right {
      float: right !important;
      font-family: 'Branding SF', sans-serif;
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
        font-family: 'Branding', sans-serif;
        font-weight: 500; 
    }

    .body-2 {
      width: 100%;
      position: relative;
        font-family: 'Branding SF', sans-serif;
        font-weight: 500; 
      text-align: justify;
    }
    
    .intro {
      line-height: 0.2;
    }

    .t-letter {
      font-family: 'Branding SF W05 Bold';
    }

    .signature {
      top: 20%;
      width: 100%;
      position: relative;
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
        font-family: 'Branding SF', sans-serif;
        font-weight: 1000; 

    }

    .end-2 {
      font-family: 'Branding SF SemiLight';
      /* font-size: 8pt; */
        font-family: 'Branding SF', sans-serif;
        font-weight: 500; 
    }
    b{
        font-family: 'Branding SF', sans-serif;
        font-weight: 1000; 
    }
</style>
<?php if($select_type1 == 1 ): ?>
  <div class="border">
    <div class='head'>
      <div class='pull-left'>
        <h1><img class='img-1' src="<?php echo $nombreImagen_1 ?>" alt='N/A'><img class='img-2'
            src="<?php echo $nombreImagen_2 ?>" alt='RGA'></h1>
      </div>
      <div class='pull-right'>
        <h1><img class='img-3' src="<?php echo $nombreImagen_3 ?>" alt='N/A'></h1>
        <p> </p>
        <p> </p>
        <p>Control:
          <?php echo $data_id_int ?>
        </p>
      </div>
    </div>
    <div class='body-1'>
      <table>
        <td>
          <p class='intro'>A LA C. COORDINADORA JURÍDICA DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>AL C. COORDINADOR DE ATENCIÓN AL USUARIO DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>AL C. COORDINADOR DE OFICIAÍAS DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
        </td>
      </table>
    </div>
    <div class='body-2'>
      <table>
        <td>
          <p class='text-justify'>En atención a la solicitud presentada por
            <?php echo $data_11_f ?> <b class='t-letter'>
              <?php echo $data_us_applicant ?>
            </b> en esta Dirección, misma por la que peticiona el exento de pago de derechos por el concepto de<b
              class='t-letter'>
              <?php echo $data_200?> 
            </b><b class='t-letter'>
              <?php echo $data_4_t?>
            </b> al respecto, se solicita lo siguiente:
          </p>
          <p class='text-justify'>Para el efecto de realizar con transparencia una correcta aplicación del subsidio
            otorgado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, esta Dirección General
            solicita la validación y visto bueno de la solicitud remitida por el solicitante, particularmente para que sea
            otorgado el subsidio.</p>
          <p class='text-justify'>1.- La Coordinación de Oficialías, analice que se cumpla con los requisitos registrales
            en caso de ser solicitada una inscripción. En caso de ser solicitado algún trámite que no sea considerado
            legalmente una inscripción de acta, valore el impacto del servicio frente a las oficialías del Estado y en
            cualquier caso valide dando visto bueno para tal efecto.</p>
          <p class='text-justify'>2.- La Coordinación de Atención al Usuario, valide la identidad del solicitante con el
            servicio peticionado y otorgue el visto bueno y confirme que el subsidio se pueda generar.</p>
          <p class='text-justify'>3.- La Coordinación Jurídica, fundamente legalmente a fin de que otorgue su visto bueno
            para proporcionar el exento de pago de derechos en base a las manifestaciones expresadas por el solicitante, y
            de ser procedente valide el subsidio.</p>
          <p class='text-justify'>Lo anterior es necesario para generar seguridad Jurídica y administrativa, de no contar
            con los vistos buenos y validación de las tres coordinaciones, el suscrito Director del Registro Civil no
            exentara las peticiones presentadas a esta Dirección.</p>
          <p class='text-justify'>Sin otro particular, me despido de Usted agradeciendo las atenciones y a espera de su
            valiosa dictaminación en el ámbito de su competencia administrativa.</p>
          <p></p>
          <p></p>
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
            <?php echo $texto = mb_strtoupper($useradd_t)?>
          </p>
          <p class='text-center'>
            <?php echo$texto = mb_strtoupper($userposition_t)?> DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE
            NUEVO LEÓN
          </p>
          <p class='text-center'>
            <?php echo $date_ofi ?>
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
<?php elseif($select_type1 == 2 ): ?>
  <div class="border">
    <div class='head'>
      <div class='pull-left'>
        <h1><img class='img-1' src="<?php echo $nombreImagen_1 ?>" alt='N/A'><img class='img-2'
            src="<?php echo $nombreImagen_2 ?>" alt='RGA'></h1>
      </div>
      <div class='pull-right'>
        <h1><img class='img-3' src="<?php echo $nombreImagen_3 ?>" alt='N/A'></h1>
        <p> </p>
        <p> </p>
        <p>Control:
          <?php echo $data_id_int ?>
        </p>
      </div>
    </div>
    <div class='body-1'>
      <table>
        <td>
          <p class='intro'>A LA C. COORDINADORA JURÍDICA DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>AL C. COORDINADOR DE ATENCIÓN AL USUARIO DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>AL C. COORDINADOR DE OFICIAÍAS DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
        </td>
      </table>
    </div>
    <div class='body-2'>
      <table>
        <td>
          <p class='text-justify'>En atencion a la solicitud presentada por
            <?php echo $data_11_f?><b class='t-letter'>
              <?php echo $data_us_applicant?>,
              <?php echo $data_9?>
            </b><b class='t-letter'>
              <?php echo $data_depende?>
            </b>con el número de oficio <b class='t-letter'>
              <?php echo $data_12?>
            </b> en esta Dirección, misma por la que peticiona<b class='t-letter'>
              <?php echo $data_us_sub?>
            </b> el exento de pago de derechos por el concepto de <b class='t-letter'>
              <?php echo $data_200?> 
            </b><b class='t-letter'>
              <?php echo $data_4_t?>
            </b> al respecto, se solicita lo siguiente:
          </p>
          <p class='text-justify'>Para el efecto de realizar con transparencia una correcta aplicación del subsidio
            otorgado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, esta Dirección General
            solicita la validación y visto bueno de la solicitud remitida por el solicitante, particularmente para que sea
            otorgado el subsidio.</p>
          <p class='text-justify'>1.- La Coordinación de Oficialías, analice que se cumpla con los requisitos registrales;
            en caso de ser solicitada una inscripción. En caso de ser solicitado algún trámite que no sea considerado
            legalmente una inscripción de acta, valore el impacto del servicio frente a las oficialías del Estado y en
            cualquier caso valide dando visto bueno para tal efecto.</p>
          <p class='text-justify'>2.- La Coordinación de Atención al Usuario, valide la identidad del solicitante con el
            servicio peticionado y otorgue el visto bueno y confirme que el subsidio se pueda generar.</p>
          <p class='text-justify'>3.- La Coordinación Jurídica, fundamente legalmente a fin de que otorgue su visto bueno
            para proporcionar el exento de pago de derechos en base a las manifestaciones expresadas por el solicitante, y
            de ser procedente valide el subsidio.</p>
          <p class='text-justify'>Lo anterior es necesario para generar seguridad jurídica y administrativa, de no contar
            con los vistos buenos y validación de las tres coordinaciones, el suscrito Director del Registro Civil no
            exentara las peticiones presentadas a esta Dirección.</p>
          <p class='text-justify'>Así mismo, en atención a que la solicitud es realizada por una Institución Pública, se
            solicita el apoyo e intervención del Enlace Interinstitucional de esta Dirección General, para el efecto de
            que se realice las gestiones internas correspondientes para la validación de la petición institucional, que
            cumpla con los requisitos y la elaboración de la respectiva contestación como parte de la colaboración con
            nuestro Director General del Registro Civil del Estado.</p>
          <p class='text-justify'>Sin otro particular, me despido de Usted agradeciendo las atenciones y a la espera de su
            valiosa dictaminación en el ámbito de su competencia administrativa.</p>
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
            <?php echo $texto = mb_strtoupper($useradd_t)?>
          </p>
          <p class='text-center'>
            <?php echo$texto = mb_strtoupper($userposition_t)?> DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE
            NUEVO LEÓN
          </p>
          <p class='text-center'>
            <?php echo $date_ofi ?>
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
<?php elseif($select_type1 == 3 ): ?>
  <div class="border">
    <div class='head'>
      <div class='pull-left'>
        <h1><img class='img-1' src="<?php echo $nombreImagen_1 ?>" alt='N/A'><img class='img-2'
            src="<?php echo $nombreImagen_2 ?>" alt='RGA'></h1>
      </div>
      <div class='pull-right'>
        <h1><img class='img-3' src="<?php echo $nombreImagen_3 ?>" alt='N/A'></h1>
        <p> </p>
        <p> </p>
        <p>Control:
          <?php echo $data_id_int ?>
        </p>
      </div>
    </div>
    <div class='body-1'>
      <table>
        <td>
          <p class='intro'>A LA C. COORDINADORA JURÍDICA DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>AL C. COORDINADOR DE ATENCIÓN AL USUARIO DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>AL C. COORDINADOR DE OFICIAÍAS DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
        </td>
      </table>
    </div>
        <div class='body-2'>
          <table>
            <td>
            <p class='text-justify'>En atencion a la solicitud presentada por <?php echo $data_11_f?><b class='t-letter'><?php echo $data_us_applicant?>, <?php echo $data_9?></b><b class='t-letter'><?php echo $data_depende?></b><b class='t-letter'><?php echo $data_us_par?></b> a esta Dirección misma por la que peticiona el exento de pago de derechos por concepto de <b class='t-letter'><?php echo $data_200?></b> <b class='t-letter'><?php echo $data_4_t?> a causa de la enfermedad denominada SARS-CoV-2(COVID-19)</b> correspondiente al mes de <b class='t-letter'><?php echo $date_mouth?> del <?php echo $date_year?></b> al respecto, se solicita lo siguiente:</p>
            <p class='text-justify'>Para el efecto de realizar con transparencia una correcta aplicación  del subsidio otorgado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, esta Dirección General solicita la validación y visto bueno de la solicitud remitida por el solicitante, particularmente para que sea otorgado el subsidio.</p>
            <p class='text-justify'>1.- La Coordinación de Oficialías, analice que se cumpla con los requisitos registrales en caso de ser solicitada una inscripción. En caso de ser solicitado algún trámite que no sea considerado legalmente una inscripción de acta, valore el impacto del servicio frente a las oficialías del Estado y en cualquier caso valide dando visto bueno para tal efecto.</p>
            <p class='text-justify'>2.- La Coordinación de Atención al Usuario, valide la identidad del solicitante con el servicio peticionado y otorgue el visto bueno confirme que el subsidio se pueda generar.</p>
            <p class='text-justify'>3.- La Coordinación Jurídica, fundamente legalmente a fin de que otorgue su visto bueno para proporcionar el exento de pago de derechos en base a las manifestaciones expresadas por el solicitante, y de ser procedente valide el subsidio.</p>
            <p class='text-justify'>Lo anterior es necesario para generar seguridad Jurídica y administrativa, de no contar con los vistos buenos y validación de las tres coordinaciones, el suscrito Director del Registro Civil no exentara las peticiones presentadas a esta Dirección.</p>
            <p class='text-justify'>Sin otro particular, me despido de Usted agradeciendo las atenciones y a espera de su valiosa dictaminación en el ámbito de su competencia administrativa.</p>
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
            <?php echo $texto = mb_strtoupper($useradd_t)?>
          </p>
          <p class='text-center'>
            <?php echo$texto = mb_strtoupper($userposition_t)?> DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE
            NUEVO LEÓN
          </p>
          <p class='text-center'>
            <?php echo $date_ofi ?>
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
<?php elseif($select_type1 == 4 ): ?>
  <div class="border">
    <div class='head'>
      <div class='pull-left'>
        <h1><img class='img-1' src="<?php echo $nombreImagen_1 ?>" alt='N/A'><img class='img-2'
            src="<?php echo $nombreImagen_2 ?>" alt='RGA'></h1>
      </div>
      <div class='pull-right'>
        <h1><img class='img-3' src="<?php echo $nombreImagen_3 ?>" alt='N/A'></h1>
        <p> </p>
        <p> </p>
        <p>Control:
          <?php echo $data_id_int ?>
        </p>
      </div>
    </div>
    <div class='body-1'>
      <table>
        <td>
          <p class='intro'>A LA C. COORDINADORA JURÍDICA DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>AL C. COORDINADOR DE ATENCIÓN AL USUARIO DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>AL C. COORDINADOR DE OFICIAÍAS DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
        </td>
      </table>
    </div>
        <div class='body-2'>
          <table>
            <td>
            <p class='text-justify'>En atencion a la solicitud presentada a esta Dirección por <?php echo $data_11_f?><b class='t-letter'><?php echo $data_us_applicant?>, <?php echo $data_9?></b> con el número de oficio <b class='t-letter'><?php echo $data_12?></b>, en el que solicita el exento de pago de derechos por el concepto de <b class='t-letter'><?php echo $data_200?></b> <b class='t-letter'><?php echo $data_4_t?></b> registradas en el mes de <b class='t-letter'><?php echo $date_mouth?> del <?php echo $date_year?></b>, en el módulo adscrito a dicha oficialía; al respecto, se solicita lo siguiente:</p>
            <p class='text-justify'>Para el efecto de realizar con transparencia una correcta aplicación  del subsidio otorgado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, esta Dirección General solicita la validación y visto bueno de la solicitud remitida por el solicitante, particularmente para que sea otorgado el subsidio.</p>
            <p class='text-justify'>1.- La Coordinación de Oficialías, analice que se cumpla con los requisitos registrales en caso de ser solicitada una inscripción. En caso de ser solicitado algún trámite que no sea considerado legalmente una inscripción de acta, valore el impacto del servicio frente a las oficialías del Estado y en cualquier caso valide dando visto bueno para tal efecto.</p>
            <p class='text-justify'>2.- La Coordinación de Atención al Usuario, valide la identidad del solicitante con el servicio peticionado y otorgue el visto bueno y confirme que el subsidio se pueda generar.</p>
            <p class='text-justify'>3.- La Coordinación Jurídica, fundamente legalmente a fin de que otorgue su visto bueno para proporcionar el exento de pago de derechos en base a las manifestaciones expresadas por el solicitante, y de ser procedente valide el subsidio.</p>
            <p class='text-justify'>Lo anterior es necesario para generar seguridad Jurídica y administrativa, de no contar con los vistos buenos y validación de las tres coordinaciones, el suscrito Director del Registro Civil no exentara las peticiones presentadas a esta Dirección.</p>
            <p class='text-justify'>Sin otro particular, me despido de Usted agradeciendo las atenciones y a espera de su valiosa dictaminación en el ámbito de su competencia administrativa.</p>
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
            <?php echo $texto = mb_strtoupper($useradd_t)?>
          </p>
          <p class='text-center'>
            <?php echo$texto = mb_strtoupper($userposition_t)?> DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE
            NUEVO LEÓN
          </p>
          <p class='text-center'>
            <?php echo $date_ofi ?>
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
<?php elseif($select_type1 == 5 ): ?>
  <div class="border">
    <div class='head'>
      <div class='pull-left'>
        <h1><img class='img-1' src="<?php echo $nombreImagen_1 ?>" alt='N/A'><img class='img-2'
            src="<?php echo $nombreImagen_2 ?>" alt='RGA'></h1>
      </div>
      <div class='pull-right'>
        <h1><img class='img-3' src="<?php echo $nombreImagen_3 ?>" alt='N/A'></h1>
        <p> </p>
        <p> </p>
        <p>Control:
          <?php echo $data_id_int ?>
        </p>
      </div>
    </div>
    <div class='body-1'>
      <table>
        <td>
          <p class='intro'>A LA C. COORDINADORA JURÍDICA DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>AL C. COORDINADOR DE ATENCIÓN AL USUARIO DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>AL C. COORDINADOR DE OFICIAÍAS DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
        </td>
      </table>
    </div>
        <div class='body-2'>
          <table>
            <td>
            <p class='text-justify'>En atencion a la solicitud presentada por <?php echo $data_11_f?><b class='t-letter'><?php echo $data_us_applicant?>, <?php echo $data_9?></b><b class='t-letter'><?php echo $data_depende?></b>con el número de oficio <b class='t-letter'><?php echo $data_12?></b> en esta Dirección, misma por la que peticiona el exento de pago de derechos por el concepto de <b class='t-letter'><?php echo $data_200?></b> <b class='t-letter'><?php echo $data_4_t?></b> al respecto, se solicita lo siguiente:</p>
            <p class='text-justify'>Para el efecto de realizar con transparencia una correcta aplicación  del subsidio otorgado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, esta Dirección General solicita la validación y visto bueno de la solicitud remitida por el solicitante, particularmente para que sea otorgado el subsidio.</p>
            <p class='text-justify'>1.- La Coordinación de Oficialías, analice que se cumpla con los requisitos registrales en caso de ser solicitada una inscripción. En caso de ser solicitado algún trámite que no sea considerado legalmente una inscripción de acta, valore el impacto del servicio frente a las oficialías del Estado y en cualquier caso valide dando visto bueno para tal efecto.</p>
            <p class='text-justify'>2.- La Coordinación de Atención al Usuario, valide la identidad del solicitante con el servicio peticionado y otorgue el visto bueno y confirme que el subsidio se pueda generar.</p>
            <p class='text-justify'>3.- La Coordinación Jurídica, fundamente legalmente a fin de que otorgue su visto bueno para proporcionar el exento de pago de derechos en base a las manifestaciones expresadas por el solicitante, y de ser procedente valide el subsidio.</p>
            <p class='text-justify'>Lo anterior es necesario para generar seguridad Jurídica y administrativa, de no contar con los vistos buenos y validación de las tres coordinaciones, el suscrito Director del Registro Civil no exentara las peticiones presentadas a esta Dirección.</p>
            <p class='text-justify'>Sin otro particular, me despido de Usted agradeciendo las atenciones y a espera de su valiosa dictaminación en el ámbito de su competencia administrativa.</p>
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
            <?php echo $texto = mb_strtoupper($useradd_t)?>
          </p>
          <p class='text-center'>
            <?php echo$texto = mb_strtoupper($userposition_t)?> DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE
            NUEVO LEÓN
          </p>
          <p class='text-center'>
            <?php echo $date_ofi ?>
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
<?php elseif($select_type1 == 6 ): ?>
  <div class="border">
    <div class='head'>
      <div class='pull-left'>
        <h1><img class='img-1' src="<?php echo $nombreImagen_1 ?>" alt='N/A'><img class='img-2'
            src="<?php echo $nombreImagen_2 ?>" alt='RGA'></h1>
      </div>
      <div class='pull-right'>
        <h1><img class='img-3' src="<?php echo $nombreImagen_3 ?>" alt='N/A'></h1>
        <p> </p>
        <p> </p>
        <p>Control:
          <?php echo $data_id_int ?>
        </p>
      </div>
    </div>
    <div class='body-1'>
      <table>
        <td>
          <p class='intro'>A LA C. COORDINADORA JURÍDICA DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>AL C. COORDINADOR DE ATENCIÓN AL USUARIO DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>AL C. COORDINADOR DE OFICIAÍAS DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
        </td>
      </table>
    </div>
        <div class='body-2'>
          <table>
            <td>
            <p class='text-justify'>En atención a la solicitud presentada por <?php echo $data_11_f?><b class='t-letter'><?php echo $data_us_applicant?>, <?php echo $data_9?></b> en esta Dirección, misma por la que peticiona el exento de pago de derechos por el concepto de <b class='t-letter'><?php echo $data_200?></b> <b class='t-letter'><?php echo $data_4_t?></b>  al respecto, se solicita lo siguiente:</p>
            <p class='text-justify'>Para el efecto de realizar con transparencia una correcta aplicación  del subsidio otorgado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, esta Dirección General solicita la validación y visto bueno de la solicitud remitida por el solicitante, particularmente para que sea otorgado el subsidio.</p>
            <p class='text-justify'>1.- La Coordinación de Oficialías, analice que se cumpla con los requisitos registrales en caso de ser solicitada una inscripción. En caso de ser solicitado algún trámite que no sea considerado legalmente una inscripción de acta, valore el impacto del servicio frente a las oficialías del Estado y valide en cualquier caso dando visto bueno para tal efecto.</p>
            <p class='text-justify'>2.- La Coordinación de Atención al Usuario, valide la identidad del solicitante con el servicio peticionado y otorgue el visto bueno y confirme que el subsidio se pueda generar.</p>
            <p class='text-justify'>3.- La Coordinación Jurídica, fundamente legalmente a fin de que otorgue su visto bueno para proporcionar el exento de pago de derechos en base a las manifestaciones expresadas por el solicitante, y de ser procedente valide el subsidio.</p>
            <p class='text-justify'>Lo anterior es necesario para generar seguridad Jurídica y administrativa, de no contar con los vistos buenos y validación de las tres coordinaciones, el suscrito Director del Registro Civil no exentara las peticiones presentadas a esta Dirección.</p>
            <p class='text-justify'>Sin otro particular, me despido de Usted agradeciendo las atenciones y a espera de su valiosa dictaminación en el ámbito de su competencia administrativa.</p>
            <p></p>
            <p></p>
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
            <?php echo $texto = mb_strtoupper($useradd_t)?>
          </p>
          <p class='text-center'>
            <?php echo$texto = mb_strtoupper($userposition_t)?> DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE
            NUEVO LEÓN
          </p>
          <p class='text-center'>
            <?php echo $date_ofi ?>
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
<?php elseif($select_type1 == 7 ): ?>
  <div class="border">
    <div class='head'>
      <div class='pull-left'>
        <h1><img class='img-1' src="<?php echo $nombreImagen_1 ?>" alt='N/A'><img class='img-2'
            src="<?php echo $nombreImagen_2 ?>" alt='RGA'></h1>
      </div>
      <div class='pull-right'>
        <h1><img class='img-3' src="<?php echo $nombreImagen_3 ?>" alt='N/A'></h1>
        <p> </p>
        <p> </p>
        <p>Control:
          <?php echo $data_id_int ?>
        </p>
      </div>
    </div>
    <div class='body-1'>
      <table>
        <td>
          <p class='intro'>A LA C. COORDINADORA JURÍDICA DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>AL C. COORDINADOR DE ATENCIÓN AL USUARIO DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>AL C. COORDINADOR DE OFICIAÍAS DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
        </td>
      </table>
    </div>
        <div class='body-2'>
          <table>
            <td>
            <p class='text-justify'>En atencion a la solicitud presentada por <?php echo $data_11_f?><b class='t-letter'><?php echo $data_us_applicant?>, <?php echo $data_9?></b><b class='t-letter'><?php echo $data_depende?></b>con el número de oficio <b class='t-letter'><?php echo $data_12?></b> en esta Dirección, misma por la que peticiona<b class='t-letter'><?php echo $data_us_sub?></b> el exento de pago de derechos por el concepto de <b class='t-letter'><?php echo $data_200?></b> <b class='t-letter'><?php echo $data_4_t?></b> al respecto, se solicita lo siguiente:</p>
            <p class='text-justify'>Para el efecto de realizar con transparencia una correcta aplicación del subsidio otorgado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, esta Dirección General solicita la validación y visto bueno de la solicitud remitida por el solicitante, particularmente para que sea otorgado el subsidio.</p>
            <p class='text-justify'>1.- La Coordinación de Oficialías, analice que se cumpla con los requisitos registrales; en caso de ser solicitada una inscripción. En caso de ser solicitado algún trámite que no sea considerado legalmente una inscripción de acta, valore el impacto del servicio frente a las oficialías del Estado y en cualquier caso valide dando visto bueno para tal efecto.</p>
            <p class='text-justify'>2.- La Coordinación de Atención al Usuario, valide la identidad del solicitante con el servicio peticionado y otorgue el visto bueno y confirme que el subsidio se pueda generar.</p>
            <p class='text-justify'>3.- La Coordinación Jurídica, fundamente legalmente a fin de que otorgue su visto bueno para proporcionar el exento de pago de derechos en base a las manifestaciones expresadas por el solicitante, y de ser procedente valide el subsidio.</p>
            <p class='text-justify'>Lo anterior es necesario para generar seguridad jurídica y administrativa, de no contar con los vistos buenos y validación de las tres coordinaciones, el suscrito Director del Registro Civil no exentara las peticiones presentadas a esta Dirección.</p>
            <p class='text-justify'>Así mismo, en atención a que la solicitud es realizada por una Institución Pública, se solicita el apoyo e intervención del Enlace Interinstitucional de esta Dirección General, para el efecto de que se realice las gestiones internas correspondientes para la validación de la petición institucional, que cumpla con los requisitos y la elaboración de la respectiva contestación como parte de la colaboración con nuestro Director General del Registro Civil del Estado.</p>
            <p class='text-justify'>Sin otro particular, me despido de Usted agradeciendo las atenciones y a la espera de su valiosa dictaminación en el ámbito de su competencia administrativa.</p>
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
            <?php echo $texto = mb_strtoupper($useradd_t)?>
          </p>
          <p class='text-center'>
            <?php echo$texto = mb_strtoupper($userposition_t)?> DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE
            NUEVO LEÓN
          </p>
          <p class='text-center'>
            <?php echo $date_ofi ?>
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
<?php endif ?>