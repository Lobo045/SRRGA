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
  <p style="text-align: center;"><strong><span style="font-size: 19px;">DIRECCI&Oacute;N GENERAL DEL REGISTRO CIVIL EN EL
        ESTADO</span></strong></p>
  <p style="text-align: left;"><strong><span style="font-size: 19px;">C. DIRECTOR GENERAL DEL REGISTRO CIVIL EN EL
        ESTADO.</span></strong></p>
  <p style="text-align: left;"><span style="font-size: 19px;"><strong>Presente.-</strong></span></p>
  <?php if($idlog === "2"): ?>
  <?php echo remove_junk(decri_d_form($docs_view['nom_reg']).' '.decri_d_form($docs_view['apepat_reg']).' '.decri_d_form($docs_view['apemat_reg'])).' '. $all_dep[$doc_info[0]["prom"]]?><hr>
  <?php else: ?>
  <?php echo $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"] .' '. $all_dep[$doc_info[0]["prom"]] ?><hr>
  <?php endif;?>

  <br>
  <hr>
  <br>
  <hr>
  <p style="text-align: left;"><span style="font-size: 19px;">de <?php echo $doc_info[0]['edad'] ?> años de edad de Nacionalidad MEXICANA,
      de Estado Civil <?php echo $all_estado_civil[$doc_info[0]['e_civil']] ?> de profesión u oficio <?php echo $all_estado_civil[$doc_info[0]['ocupa']] ?></span></p>
  <p style="text-align: left;"><span style="font-size: 19px;">y con el domicilio en 
    <?php echo $doc_info[0]['domicilio_prom1'] ?> con el debido respeto comparezco y expongo:</span></p>
  <p style="text-align: left;"><span style="font-size: 19px;">&nbsp;Con el presente escrito y copia certificada del Acta
      del Registro Civil que acompa&ntilde;o, solicito se tramite el Procedimiento de Aclaraci&oacute;n a que &nbsp;se
      contrae el segundo p&aacute;rrafo del Art&iacute;culo 137 del C&oacute;digo civil vigente en el Estado, respecto del
      Acta(s) del Estado Civil.&nbsp;</span></p>
  <p style="text-align: left; margin-left: 20px;"><span style="font-size: 19px;">Apoyan mi solicitud de los siguientes
      hechos:&nbsp;</span></p>
  <p style="text-align: center;"><span style="font-size: 19px;">H E C H O S:</span></p>
  <p style="text-align: left; margin-left: 10%; margin-right: 10%;"><span style="font-size: 19px;">I. Con fecha 
      <?php echo $dateArray ?>, queda inscrita el acta de <?php echo $actos[$doc_info[0]['acto']] ?> numero <?php echo $doc_info[0]['acta'] ?>, levantada por el oficial
        <?php echo $doc_info[0]['oficialia'] ?>, del Registro Civil del Municipio de <?php echo $doc_info[0]['municipio'] ?>, NUEVO LEON, en la cual aparecen siguientes errores
      involuntarios:</span></p>
  <p style="text-align: left; margin-left: 10%;"><br></p>
  <div class="text_area" style="margin-right:15%; margin-left:10%">
    <div style="font-size:19px; white-space:pre-wrap; "><?php echo htmlspecialchars($doc_info[0]['wrong']); ?>
    </div>
  </div>
  <p><br></p>
  <p><br></p>
  <div style="margin-left: 10%; margin-right: 10%;"><span style="font-size: 19px;">II. En el acta de referencia la
      informaci&oacute;n correcta debe de ser:&nbsp;</span></div>
  <div class="text_area" style="margin-right:15%; margin-left:10%">
    <div style="font-size:19px; white-space:pre-wrap; "><?php echo htmlspecialchars($doc_info[0]['correction']); ?>
    </div>
  </div>
  <p style="text-align: center; font-size: 19px;">D E R E C H O S:</p>
  <p style="text-align: center; margin-left: 15%; margin-right: 15%; font-size: 19px;">Se adjunta(n) a la solicitud los siguentes
    documentos:</p>
  <p style="text-align: center; margin-left: 15%; margin-right: 15%; font-size: 19px;">
    <?php print_r( $doc_info[0]['pruebas'] ) ?>
  </p>
  <p style="text-align: left;"><br></p>
  <p style="text-align: left;"><br></p>
  <p style="text-align: left;"><br></p>
  <p style="text-align: left; font-size: 19px;"> &nbsp; Con fundamento en el precepto legal invocado y en las disposiciones conducentes del
    reglamento respectivo, solcito se tenga recibida mi promoci&oacute;n con el documento(s) p&uacute;blico(s) que
    exhibi&oacute; y se dicte la resoluci&oacute;n que corresponda.&nbsp;</p>
  <p style="text-align: center; font-size: 19px;"><strong>&quot;PROTESTO LO NECESARIO&quot;</strong></p>
  <p style="text-align: center; font-size: 19px;">Monterrey, N.L. a 2 de Diciembre de 2025</p>
  <p style="text-align: center; font-size: 19px;">__________________________________ &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
    &nbsp; &nbsp; &nbsp; &nbsp;__________________________________</p>

  <?php if($idlog === "2"): ?>
  <p style="text-align: center;"><span style="font-size: 11px;"><strong>Nombre&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
        &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
        &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
        &nbsp; &nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
        &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Firma</strong> </span></p>
  <p style="text-align: center; font-size: 19px;">__________________________________ &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
    &nbsp; &nbsp; &nbsp; &nbsp;__________________________________</p>
  <p style="text-align: center;"><span style="font-size: 11px;"><strong>Nombre&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
        &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
        &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
        &nbsp; &nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
        &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Firma</strong> </span></p>
  <?php endif;?>

  <p style="text-align: right;"><span style="font-size: 11px;">ELABORO: <?php echo $uc[0][0] ?>
        &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
      </span></p>
</div>
