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
  <p style="text-align: center;"><strong><span style="font-size: 18px;">E S T A D O S &nbsp;U N I D O S &nbsp;M E X I C A
        N O S</span></strong></p>
  <p style="text-align: center;"><strong>ESTADO DE NUEVO LEÓN</strong></p>
  <p style="text-align: center;"><strong><span style="font-size: 15px;">DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL
        ESTADO</span></strong></p>
  <p style="text-align: right;"><strong>EXPEDIENTE No. <?php echo $doc_info[0]["no_exp"]?></strong></p>
  <p style="text-align: right;"><br></p>
  <p style="text-align: right;"><span style="font-size: 19px;">Monterrey, N. L., a <?php echo $fecha_hoy ?></span></p>
  
  <p style="text-align: left;"><br></p><u>
  Con el anteriro escrito y certificación del acta de registro civil que acompaña se tiene a <?php echo $comp_answer ?></u>
  <hr><br>
  <hr><br>
  <hr><br>
  <hr><br>
    
  <p><span style="font-size: 19px;">instaurando el Procedimiento Administrativo de Aclaración, cuyo expediente se
      cita al rubro, a que se centrae el segundo párrafo del articulo 137 del Código Civil vigente en el
      Estado, respecto del acta de <?php echo $actos[$doc_info[0]['acto']] ?> numero <?php echo $doc_info[0]['acta'] ?>, levantada con fecha de <?php echo $dateArray ?>, 
      ante el C. Oficial <?php echo $doc_info[0]['oficialia'] ?>
       del Registro Civil del Municipio de <?php echo $doc_info[0]['municipio'] ?>, NUEVO LEÓN.&nbsp;</span></p> 
  <p style="text-align: center;"><span style="font-size: 19px;"><strong>C O N S I D E R A N D O</strong></span></p>
  <p style="text-align: left;"><span style="font-size: 19px;"><strong>PRIMERO:&nbsp;</strong>En primer término, de
      autos se advierte que la parte promovente acredita su legitimidad para promover el presente juicio de
      aclaración, con el acta cuya enmienda solicita, al tenor del articulo 136 del código civil y articulo
      9 del código de procedimientos civiles, ambos en vigor en el estado.&nbsp;</span></p>
  <p style="text-align: left;"><span style="font-size: 19px;"><strong>SEGUNDO:&nbsp;</strong>De conformidad con lo
      dispuesto por el segundo párrafo del articulo 137 del Código Civil vigente en el Estado, articulos 11, en especial las fracciones:
      VI y VII, 45.46.47.48,49 y demas relativos de la ley de registro civil en el estado de Nuevo León, 
      aclaración de las Actas del Registro Civil procede cuando en la inscripción respectiva existan errores
      mecanográficos u ortográficos manifiestos, entendiéndose por estos los que se desprendan
      fehacientemente de la sola lectura de la inscripción correspondiente, para cuyo efecto dichos casos se
      tramitan ante esta Dirección General del Registro Civil.</span></p>
  <p style="text-align: left;"><span style="font-size: 19px;"><strong>TERCERO:</strong> En la especie, el promovente
      solicita la aclaración del acta mencionada, aduciendo:</span></p>
  <p style="text-align: left;"><span style="font-size: 19px;"><?php echo $debe_decir ?>.</span></p>
      
  <p style="text-align: left;"><span style="font-size: 19px;">para lo cual acompaña(ron)
      las siguientes pruebas:&nbsp;</span></p>
  <p style="text-align: left;"><span style="font-size: 19px;"><?php echo $output_types ?></span></p>
  <p style="text-align: left;"><span style="font-size: 19px;">Que a fin de resolver lo anterior se trajo a la vista el
      documento publico base de la acción y de su lectura se observa la irregularidad que se discute, en efecto
      debe de estresarse a la magnificación de la parte interesada que se considera de buena fe, puesto que
      solamente al interesado(s) compete la correcta estructuración de ducha acta y mientras no exista prueba en
      contrario, así debe concederse la aclaración solicitada, por lo que es de resolverse y se
      resuelve:&nbsp;</span></p>
  <p style="text-align: left;"><span style="font-size: 19px;">Procede la aclaración de acta del estado civil
      solicitada por el compareciente.</span></p>
  <p style="text-align: left;"><span style="font-size: 19px;"><strong>SEGUNDO</strong>: Aclárese el acta de
      <?php echo $actos[$doc_info[0]['acto']] ?> numero <?php echo $doc_info[0]['acta'] ?>, de fecha de <?php echo $dateArray ?>, 
      levantada ante la fe del C. Oficial <?php echo $doc_info[0]['oficialia'] ?> del
      Registro Civil del Municipio &nbsp;de '<?php echo $doc_info[0]['municipio'] ?>, NUEVO LEÓN' a fin de que en la misma se asiente:
      <?php echo $debe_decir ?>, como aparece actualmente.&nbsp;</span></p>
  <p style="text-align: left;"><span style="font-size: 19px;"><strong>TERCERO</strong>: Remítase copia de esta resolición al
      C. Oficial del Registo Civil mencionado, a fin que la cumpla en sus términos, procediéndose
      además, a la aclaración en el ejemplar del área de aricho a carco de esta Dirección
      General, como funadmento en la dispuesto por artículo 138 del Código Civil del Estado en
      vigor.&nbsp;</span></p>
  <p style="text-align: left;"><span style="font-size: 19px;">CUARTO: Así lo resolvió y firma el C. DIRECTOR
      GENERAL DEL REGISTRO CIVIL EN EL ESTADO, DOY FE.&nbsp;</span></p>
  <p style="text-align: left;"><br></p>
  <p style="text-align: center;"><span style="font-size: 19px;">LIC. ABELARDO GARICA GONZALEZ</span></p>
  <p style="text-align: right;"><span style="font-size: 10px;">ELABORO: <?php echo $uc[0][0]?></span></p>
</div>