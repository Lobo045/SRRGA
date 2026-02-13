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
  $nombreImagen_SF = "libs/images/sig/No-Sign.png";
  $imagenBase64_SF = "data:image/png;base64," . base64_encode(file_get_contents($nombreImagen_SF));
  //Si solo hay un concepto se borra el numero 
  if($data_20 == 1){
      $data_200 = " ";
  }else{
    $data_200 = " {$data_20}";
  }


  //La redaccion por default de Cordinacion de Oficaias es muy larga y la procesamos aqui en la aplicacion. (pasa como null en MYsql)
  if($area1 == 18 && $redaccion === ''){
    $redaccion = "de trámite, considerando que no existe inconveniente registral para la materialización <b class='t-letter'><?php echo $data_4_t?></b> a las que hace referencia el solicitante, sin prejuicio de que a consideración de un tercero pueda someterse a los procedimientos establecidos por los artículos 134 y 135 del Código Civil para el Estado de Nuevo León, dejando bajo responsabilidad estricta del Oficial la elaboración de las respectivas anotaciones marginales lo cual será vigilado bajo el procedimiento respectivo";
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

      <?php if($file_type_rep === '1' || $file_type_rep == '2' || $file_type_rep == ''):?>
        <div class='background-img'>    
        <table align='center'>
          <td>
            <p class='text-center'><img class='img-6' src="<?php  print_r($nombreImagen_b) ?>" alt='N/A'></p>
          </td>
        </table>
        </div>
      <?php endif ?>
  <div class='border'>

    <div class='head'>
    <div class='pull-left'>
      <h1><img class='img-1' src="<?php  print_r($nombreImagen_1) ?>"  alt='N/A'><img class='img-2' src="<?php print_r($nombreImagen_2) ?>" alt='RGA'></h1>
    </div>
    <div class='pull-right'>
      <h1><img class='img-3' src="<?php  print_r($nombreImagen_3) ?>" alt='N/A'></h1>
      <p> </p>
      <p> </p>
      <p class='body-1'>Control: <?php echo $data_id_int; ?> </p>
    </div>
    </div>

    <div class='body-1'>
      <table>
        <td>
          <p class='intro'>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
          <p class='intro'>DEL ESTADO DE NUEVO LEÓN</p>
          <p class='intro'>P R E S E N T E.-</p>
        </td>
      </table>
    </div>

    <?php if($select_type1 == 1 or $select_type1 == 2 or $select_type1 == 3 or $select_type1 == 6):?>
      <?php if($area1 == 21):?>
        <div class='body-2'>
        <table>
          <td>
            <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<b class='t-letter'><?php echo $data_200 ?></b><b class='t-letter'><?php echo $data_4_t ?></b> presentada por <?php echo $data_11_f ?> <b class='t-letter'><?php echo $data_us_applicant ?></b> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
            <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <b class='t-letter'>No. de Oficio <?php echo $NoOficioFinal?></b>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, <?php echo $redaccion?>, apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
            <p class='text-justify'>Así mismo se funda en los artículos 188 de la Constitucion Politica del estado Libre y Soberano de Nuevo León, artículos 18 Apartado A, Fracción III, y 24, fracciones VI y XXXV de la Ley Orgánica de la Administración Pública del Estado de Nuevo León, así como lo dispuesto por el artículo 41 fracción III del Código Fiscal para el Estado de Nuevo León y el artículo 4 fracciones VI, XLI y XLII del Reglamento Interior de la Secretaría de Finanzas y Tesoreía Deneral del Estado. Por lo que queda a su facultad discrecional decretar la procedencia o improcedencia de dicha petición en los términos de los artículos 8 y 11 fracción Ide la Ley del Registro Civil para el Estado de Nuevo León, así como lo previsto por el artículo 41 fracciones II y XV del Reglamento Interior de la Secretaría General de Gobierno.</p>
            <p class='text-justify'>Sin otro particular quedo de Usted reiterando el compromiso institucional que se tiene con la dependencia que representamos.</p>
          <p></p>
          </td>
        </table>
        </div>
        <?php elseif($area1 == 18): ?>
        <div class='body-2'>
          <table>
            <td>
            <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<b class='t-letter'><?php echo $data_200?></b><b class='t-letter'><?php echo $data_4_t?></b> presentada por <?php echo $data_11_f?> <b class='t-letter'><?php echo $data_us_applicant?></b> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
            <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación <?php echo $redaccion?>.</p>
            <p class='text-justify'>Sin otro particular quedo de Usted reiterando el compromiso institucional que se tiene con la dependencia que representamos.</p>
            <p></p>
            </td>
          </table>
        </div>
        <?php elseif($area1 == 4): ?>
          <div class='body-2'>
            <table>
              <td>
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de<b class='t-letter'><?php echo $data_200?></b><b class='t-letter'><?php echo $data_4_t?></b> presentada por <?php echo $data_11_f?> <b class='t-letter'><?php echo $data_us_applicant?></b> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los actos y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, <?php echo $redaccion?>.</p>
              <p class='text-justify'>Sin otro particular quedo de Usted reiterando el compromiso institucional que se tiene con la dependencia que representamos.</p>
              <p></p>
              </td>
            </table>
          </div>
        <?php endif ?>
      <?php elseif($select_type1 == 4): ?>
        <?php if($area1 == 21):?>
          <div class='body-2'>
            <table>
              <td>
              <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de el concepto de<b class='t-letter'><?php echo $data_200?></b><b class='t-letter'><?php echo $data_4_t?></b> registradas en el mes de <b class='t-letter'><?php echo $date_mouth?> del <?php echo $date_year?></b>, en el módulo adscrito al <b class='t-letter'><?php echo $data_9?></b>, misma que fue presentada en dicha Dirección al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <b class='t-letter'>No. de Oficio <?php echo $NoOficioFinal?></b>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, <?php echo $redaccion?>, apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
              <p class='text-justify'>Así mismo se funda en los artículos 188 de la Constitucion Politica del estado Libre y Soberano de Nuevo León, artículos 18 Apartado A, Fracción III, y 24, fracciones VI y XXXV de la Ley Orgánica de la Administración Pública del Estado de Nuevo León, así como lo dispuesto por el artículo 41 fracción III del Código Fiscal para el Estado de Nuevo León y el artículo 4 fracciones VI, XLI y XLII del Reglamento Interior de la Secretaría de Finanzas y Tesoreía Deneral del Estado. Por lo que queda a su facultad discrecional decretar la procedencia o improcedencia de dicha petición en los términos de los artículos 8 y 11 fracción Ide la Ley del Registro Civil para el Estado de Nuevo León, así como lo previsto por el artículo 41 fracciones II y XV del Reglamento Interior de la Secretaría General de Gobierno.</p>
              <p class='text-justify'>Sin otro particular quedo de Usted reiterando el compromiso institucional que se tiene con la dependencia que representamos.</p>
              <p></p>
              <p></p>
              </td>
            </table>
          </div>
        <?php elseif($area1 == 18): ?>
          <div class='body-2'>
            <table>
              <td>
            <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de el concepto de<b class='t-letter'><?php echo $data_200?></b><b class='t-letter'><?php echo $data_4_t?></b> registradas en el mes de <b class='t-letter'><?php echo $date_mouth?> del <?php echo $date_year?></b>, en el módulo adscrito al <b class='t-letter'><?php echo $data_9?></b>, misma que fue presentada en dicha Dirección al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su validación <?php echo $redaccion?>.</p>
              <p class='text-justify'>Sin otro particular quedo de Usted reiterando el compromiso institucional que se tiene con la dependencia que representamos.</p>
              <p></p>
              </td>
            </table>
          </div>
        <?php elseif($area1 == 4): ?>
          <div class='body-2'>
            <table>
              <td>
            <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de el concepto de<b class='t-letter'><?php echo $data_200?></b><b class='t-letter'><?php echo $data_4_t?></b> registradas en el mes de <b class='t-letter'><?php echo $date_mouth?> del <?php echo $date_year?></b>, en el módulo adscrito al <b class='t-letter'><?php echo $data_9?></b>, misma que fue presentada en dicha Dirección al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
              <p class='text-justify'>Al observar la solicitud así como sus anexos, el suscrito tiene a bien emitir su valoración, para tal efecto a la luz del principio de la buena fe que rige los actos y procedimientos de naturaleza administrativa, expreso que la solicitud cuenta con la identificacion correspondiente, lo cual en suma a la manifestación expresa del solicitante, <?php echo $redaccion?>.</p>
              <p class='text-justify'>Sin otro particular quedo de Usted reiterando el compromiso institucional que se tiene con la dependencia que representamos.</p>
              <p></p>
              </td>
            </table>
          </div>
        <?php endif ?>
      <?php elseif($select_type1 == 5): ?>

      <?php elseif($select_type1 == 7): ?>
        
          <div class='body-2'>
          <table>
            <td> 
            <p class='text-justify'>En atención a la solicitud de exento de pago de derechos por el concepto de <b class='t-letter'><?php echo $data_20?></b><b class='t-letter'> Inscripción de acta de defunción</b> presentada por <?php echo $data_11_f?> <b class='t-letter'><?php echo $data_us_applicant?></b> en dicha Dirección, al respecto, en el ámbito de la esfera competencial de esta Coordinación, se informa:</p>
            <p class='text-justify'>Al observar la solicitud así como sus anexos, la suscrita expresa que observando la manifestación por el solicitante, se considera que aplica como fundamento el <b class='t-letter'>No. de Oficio <?php echo $NoOficioFinal?></b>, mismo que fue proporcionado por la Secretaría de Finanzas y Tesorería General del Estado de Nuevo León, por el concepto de inscripción de actas de defunción que sean solicitadas por autoridades de la Fiscalía General de Justicia del Estado de Nuevo León respecto al fallecimiento de una persona no identificada o identificada no reclamada, apoyo que bajo su consideración puede ser brindado en atención a la atribución que le concede la referida Secretaría y en atención a las expresiones que ha presentado el solicitante.</p>
            <p class='text-justify'>Así mismo se funda en los artículos 188 de la Constitucion Politica del estado Libre y Soberano de Nuevo León, artículos 18 Apartado A, Fracción III, y 24, fracciones VI y XXXV de la Ley Orgánica de la Administración Pública del Estado de Nuevo León, así como lo dispuesto por el artículo 41 fracción III del Código Fiscal para el Estado de Nuevo León y el artículo 4 fracciones VI, XLI y XLII del Reglamento Interior de la Secretaría de Finanzas y Tesoreía Deneral del Estado. Por lo que queda a su facultad discrecional decretar la procedencia o improcedencia de dicha petición en los términos de los artículos 8 y 11 fracción Ide la Ley del Registro Civil para el Estado de Nuevo León, así como lo previsto por el artículo 41 fracciones II y XV del Reglamento Interior de la Secretaría General de Gobierno.</p>
            <p class='text-justify'>Sin otro particular quedo de Usted reiterando el compromiso institucional que se tiene con la dependencia que representamos.</p>
            <p></p>
            <p></p>
            </td>
          </table>
        </div>

    <?php endif ?>

        <div class='signature-img'>    
          <table align='center'>
            <td>
              <p class='text-center'><img class='img-5' src="<?php  print_r($sign) ?>" alt='N/A'></p>
            </td>
          </table>
        </div>

        <div class='signature'>    
          <table >
            <td>
              <p class='text-center'>A T E N T A M E N T E</p>
              <p class='text-center'> </p><br>
              <p class='text-center'> </p><br>
              <p class='text-center'><?php echo $texto = mb_strtoupper( $useradd_t); ?></p>
              <p class='text-center'><?php echo $texto = mb_strtoupper( $userposition_t); ?> DE LA DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL ESTADO DE NUEVO LEÓN</p>
              <p class='text-center'><?php echo $date_ofi; ?></p>
              </td>
          </table>
        </div>
    
    
        <div class='footer-1'>
          <table align='center'>
            <td>
              <p class='text-center'><img class='img-4' src="libs\images\rep\rc-logo-rep-footer.svg" alt='N/A'></p>
            </td>
          </table>
        </div>

        <div class='footer-2'>
          <table align='center'>
            <td>
              <p class='end-1 text-center'>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
              <p class='end-1 text-center'>SUBSECRETARÍA DE ASUNTOS JURÍDICOS Y ATENCIÓN CIUDADANA</p>
              <p class='end-2 text-center'>www.nl.gob.mx | Tel. 8120332880 / 2020338435</p>
              <p class='end-2 text-center'>Pabellón Ciudadano Piso 3, Washington 2000, Obrera, Monterrey, Nuevo León, C.P.64010</p>
              <p class='end-2 text-center'>@gobiernodenuevoleon</p>
            </td>
          </table>
</div>
</div>