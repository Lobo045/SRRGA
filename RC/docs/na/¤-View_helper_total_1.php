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

  if($total_lines > 0 && $total_lines <= 10){
    $font = "11px";
    $rem = "5rem";
  }elseif($total_lines > 10 && $total_lines <= 18){
    $font = "10px";
    $rem = "2rem";
  }elseif($total_lines > 18){
    $font = "9px";
    $rem = "0rem";
  }


?>

<?php
$doc_total =
"   <style>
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
        background-color: #333; 
        width: 100%; 
        margin: auto; 
      }
        .text_area {
        display:inline-block;
        border: solid 1px #000;
        min-height:10px;
        width: 75%;
      }
      .line-text {
        position: absolute;
        top: 5px;
        left: 10px;
        background: white;
        padding: 0 5px;
      }
      .under {
      text-decoration: underline;
      text-decoration-color: black;
      text-decoration-style: solid;
      text-decoration-thickness: 1px;
      text-underline-offset: 5px;
      }
    </style>  

  <div class='body-1' style='padding: 3rem 5rem 3rem 6rem'>
    <p style='text-align: center;'><strong><span style='font-size: 19px;'>DIRECCIóN GENERAL DEL REGISTRO CIVIL EN EL
          ESTADO</span></strong></p>
    <p style='text-align: left;'><strong><span style='font-size: 19px;'>C. DIRECTOR GENERAL DEL REGISTRO CIVIL EN EL
          ESTADO.</span></strong></p>
    <p style='text-align: left;'><span style='font-size: 19px;'><strong>Presente.-</strong></span></p>
    <span class='under'>".$comp_answer."</span><hr>
    <br>
    <hr>
    <br>
    <hr>
      ".$comp_redaccion."
    <p style='text-align: left; '><span style='font-size: 19px;'>    Con el presente escrito y copia certificada del Acta
        del Registro Civil que acompa&ntilde;o, solicito se tramite el Procedimiento de Aclaración a que se
        contrae el segundo p&aacute;rrafo del Art&iacute;culo 137 del Código Civil vigente en el Estado, respecto del
        Acta(s) del Estado Civil.</span></p>
    <p style='text-align: left; margin-left: 20px;'><span style='font-size: 19px;'>Apoyan mi solicitud de los siguientes
        hechos:</span></p>
    <p style='text-align: center;'><span style='font-size: 19px;'>H E C H O S:</span></p>
    <p style='text-align: left; margin-left: 20px;'><span style='font-size: 19px;'>I. Con fecha 
        ".$dateArray.", queda inscrita el acta de ".$actos[$doc_info[0]['acto']]." numero ".$doc_info[0]['acta'].", levantada por el oficial
          ".$doc_info[0]['oficialia'].", del Registro Civil del Municipio de ".$doc_info[0]['municipio'].", NUEVO LEON, en la cual aparecen siguientes errores
        involuntarios:</span></p>
    <p style='text-align: left; margin-left: 10%;'><br></p>
    <div class='text_area' style='margin-right:15%; margin-left:10%'>
      <div style='font-size:19px; white-space:pre-wrap; '>".($wrong)."</div>
    </div>
    <p><br></p>
    <p><br></p>
    <div style='margin-left: 10%; margin-right: 10%;'><span style='font-size: 19px;'>II. En el acta de referencia la información correcta debe de ser:</span></div>
    <div class='text_area' style='margin-right:15%; margin-left:10%'>
      <div style='font-size:19px; white-space:pre-wrap; '>".($correcion)."</div>
    </div>
    <p style='text-align: center; font-size: 19px;'>D E R E C H O S:</p>
    <p style='text-align: center; margin-left: 15%; margin-right: 15%; font-size: 19px;'>Se adjunta(n) a la solicitud los siguentes
      documentos:</p>
    <p style='text-align: right; margin-left: 15%; margin-right: 15%; font-size: 19px;'>
      ". $doc_info[0]['pruebas'] ."
    </p>
    <p style='text-align: left;'><br></p>
    <p style='text-align: left;'><br></p>
    <p style='text-align: left;'><br></p>
    <p style='text-align: left; font-size: 19px;'>  Con fundamento en el precepto legal invocado y en las disposiciones conducentes del
      reglamento respectivo, solicito se tenga recibida mi promoción con el documento(s) p&uacute;blico(s) que
      exhibió y se dicte la resolución que corresponda.</p>
    <p style='text-align: center; font-size: 19px;'><strong>&quot;PROTESTO LO NECESARIO&quot;</strong></p>
    <p style='text-align: center; font-size: 19px;'>Monterrey, N.L. a ".$doc_fecha_hoy."</p>
    <p style='text-align: center; font-size: 19px;'>__________________________________       
         __________________________________</p>
        <p style='text-align: center;'><span style='font-size: 11px;'><strong>Nombre     
                         
                         
                        
                    Firma</strong> </span></p>";

    if($is_moreThanOne){
    $doc_total .= "<p style='text-align: center; font-size: 19px;'>__________________________________       
         __________________________________</p>
    <p style='text-align: center;'><span style='font-size: 11px;'><strong>Nombre     
                         
                         
                        
                    Firma</strong> </span></p>
          <p style='text-align: right;'><span style='font-size: 11px;'>ELABORO: ". $uc[0][0]."2026
                         
      </span></p>
      </div>";
    }else{
    $doc_total .= "<p style='text-align: right;'><span style='font-size: 11px;'>ELABORO: ". $uc[0][0]."2026
                         
      </span></p>
  </div>";
    }

    $style = "
      @page {
        size: legal;
      } 

      html {
        font-family: Arial, sans-serif;;
        font-style: normal;
        font-weight: lighter;
        text-align: justify;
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
        height: 28%; 
      }
      .under {
        text-decoration: underline;
        text-decoration-color: black;
        text-decoration-style: solid;
        text-decoration-thickness: 1px;
        text-underline-offset: 5px;
      }
      ";
      
    $html = '
      <!doctype html>
      <html lang="en-US">
        <head>

      <style>'.$style.'</style>

      </head>
          <body>

      <div style="padding: 1rem 2rem 0 2rem">
          <p style="text-align: center;"><strong><span style="font-size: 13px;">DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL
                ESTADO</span></strong></p>
          <p style="text-align: left;"><strong><span style="font-size: 13px;">C. DIRECTOR GENERAL DEL REGISTRO CIVIL EN EL
                ESTADO.</span></strong></p>
          <p style="text-align: left; padding: .5rem 0 0 0"><strong><span style="font-size: 13px;">Presente .-</span></strong></p>

          <div style="font-size: 13px;">
            <span class="under">'.$comp_answer.'</span><hr>
            <br><hr>
          </div>'.$comp_redaccion.'
          <p style="text-align: left; text-indent: em;"><span style="font-size: 13px;">    Con el presente escrito y copia certificada del Acta
              del Registro Civil que acompaño, solicito se tramite el Procedimiento de Aclaración a que se
              contrae el segundo párrafo del Artículo 137 del Código Civil vigente en el Estado, respecto del
              Acta(s) del Estado Civil.</span></p>
          <p style="text-align: left; margin-left: 5%; "><span style="font-size: 13px;">Apoyan mi solicitud de los siguientes hechos:</span></p>


          <div style="font-size: 11.5px; margin-left: 2.5%; margin-right: 2.5%; ">
            <p style="text-align: center;"><span >H E C H O S:</span></p>
            <p style="text-align: left; margin-left: 5%; "><span >I. Con fecha '.$dateArray.', queda incrita el acta de '.$actos[$doc_info[0]['acto']].' numero '.$doc_info[0]['acta'].', levantada por el oficial
                  '.$doc_info[0]['oficialia'].', del Registro Civil del Municipio de '.$doc_info[0]['municipio'].', NUEVO LEON, en la cual aparecen siguientes errores
                involuntarios:</span></p>
            <p style="text-align: left; margin-left: 5%;">
            <div style="text-align: left; margin-left: 5%;">
            <p><br></p>
              <div class="text_area">
              <div style="font-size:'.$font.'; white-space:pre-wrap; ">'.$wrong.'</div>
              </div>
            </div>
            <p><br></p>
            <p><br></p>
            <div style="text-align: left; margin-left: 5%;"><span>II. En el acta de referencia la información correcta debe de ser:</span></div>
            <div style="text-align: left; margin-left: 5%; ">
              <div class="text_area">
              <div style="font-size:'.$font.'; white-space:pre-wrap; ">'.$correcion.'</div>
              </div>
            </div>
          </div>
          <div>
            <p style="text-align: center; font-size: 13px; padding: '.$rem.' 0 0 0">D E R E C H O:</p>
            <p style="text-align: center; margin-left: 15%; margin-right: 15%; font-size: 13px;">Se adjunta(n) a la solicitud los siguentes
              documentos:</p>
            <p style="text-align: left; margin-left: 7%; font-size: 13px;">'.$output_types.'</p>
          </div>

          <div class="footer">
          <p style="text-align: left; font-size: 13px; margin-left: 5%; margin-right: 5%;">      Con fundamento en el precepto legal invocado y en las disposiciones conducentes del
            reglamento respectivo, solicito se tenga recibida mi promoción con el documento(s) público(s) que
            exhibió y se dicte la resolución que corresponda.</p>
          <p style="text-align: center; font-size: 13px;"><strong>&quot;PROTESTO LO NECESARIO&quot;</strong></p>
          <p style="text-align: center; font-size: 13px;">Monterrey, N.L. a '.$doc_fecha_hoy.'</p>'.$signature.'
          <p style="text-align: right;"><span style="font-size: 11px;">ELABORO: '. $uc[0][0].'2026
                  
              </span></p>
              </div>
        </div>

      </body>
      </html>
    ';

?>
