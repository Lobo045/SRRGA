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
        <p class='intro'><?php print_r($ofi_num) ?> </p>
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
    <?php if($select_type === '1'): ?>
        <div class='body-2'>
          <table>
            <td>
            <p class='text-justify'>Por medio del presente, le solicito de la manera más atenta a, la cancelación en el sistema y/o base de datos de esta dirección General del Registro Civil, que se hayan generado del <b> <?php echo $ofi_ver ?> </b> Número <b> <?php echo $ofi_ver_num ?> </b> de fecha <b> <?php echo $fecha ?> </b>, inscrita ante la <b> <?php echo $ofi_reg ?> </b> en el Municipio de <b> <?php echo $ofi_reg_mun ?> </b>, Nuevo León.</b></p>
            <p class='text-justify'>Lo anterior, debido por un error involuntario, se duplicó dicho documento en el sistema, anexado a la presente petición por parte del Oficial correspondiente.</p>
            <p class='text-justify'>Sin otro particular quedo de usted, para cualquier duda o aclaración al respecto.</p>
            </td>
          </table>
        </div>
    <?php elseif($select_type === '2'): ?>
        <div class='body-2'>
          <table>
            <td>
            <p class='text-justify'>Por medio del presente, le solicito de la manera más atenta, la habilitación de la clave de acceso al sistema SID, para el <b> <?php echo $ofi_reg ?> </b> del Registro Civil en el Municipio de <b> <?php echo $ofi_reg_mun ?> </b>, Nuevo León, lo anterior solo y exclusivamente para la impresión y corrección del acta en el sistema y/o base de datos de esta Dirección General del Registro Civil, del <b> <?php echo $ofi_ver ?> </b>, Con número <b> <?php echo $ofi_ver_num ?> </b> de fecha <b> <?php echo $fecha ?> </b>, inscrita ante dicha oficialía.</p>
            <p class='text-justify'>Lo anterior en virtud de que, debido a que fue imposible finalizarlo, dejando el acta en cuestión sin puntos resolutivos, anexado a la presente petición por parte de la Oficial correspondiente.</p>
            <p class='text-justify'>Sin otro particular quedo de usted, para cualquier duda o aclaración al respecto.</p>

            </td>
          </table>
        </div>
    <?php elseif($select_type === '3'): ?>
        <!-- <div class='body-2'>
          <table>
            <td>
            <p class='text-justify'>Por medio del presente, le solicito de la manera más atenta, la habilitación de la clave de acceso al sistema SID, para el <?php echo $ofi_reg ?> del Registro Civil en el Municipio de <?php echo $ofi_reg_mun ?>, Nuevo León, lo anterior solo y exclusivamente para la impresión y corrección del acta en el sistema y/o base de datos de esta Dirección General del Registro Civil, del <?php echo $ofi_ver ?>, Con número <?php echo $ofi_ver_num ?> de fecha <?php echo $fecha ?>, inscrita ante dicha oficialía.</p>
            <p class='text-justify'>Lo anterior en virtud de que, debido a que fue imposible finalizarlo, dejando el acta en cuestión sin puntos resolutivos, anexado a la presente petición por parte de la Oficial correspondiente.</p>
            <p class='text-justify'>Sin otro particular quedo de usted, para cualquier duda o aclaración al respecto.</p>

            </td>
          </table>
        </div> -->
    <?php endif ?>

    <div class='signature'>
      <div class='signature-img'>
        <!-- <table align='center'>
          <td>
            <p class='text-center'><img class='img-5' src="<?php echo $imagenBase64_5 ?>" alt='N/A'></p>
          </td>
        </table> -->
      </div>
      <table align='center'>
        <td>
          <p class='text-center'>A T E N T A M E N T E</p>
          <p class='text-center'> </p><br>
          <p class='text-center'> </p><br>
          <p class='text-center'>
            <p class='text-center'><img class='img-5' src="<?php echo($imagenBase64_5) ?>" alt=' '></p>
          </p>
          <p class='text-center'>
            Monterrey, Nuevo León, <?php echo $fecha_hoy ?> 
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
          <p class='end-1 text-center'>LIC. SANDRA MARISOL MORENO MORENO</p>
          <p class='end-1 text-center'>DIRECCIÓN JURIDICA DE LA DIRECCION GENERAL</p>
          <p class='end-1 text-center'>DEL REGISTRO CIVIL EN EL ESTADO</p>
          <p class='end-2 text-center'>www.nl.gob.mx | Tel. 8120332880 / 2020338435</p>
          <p class='end-2 text-center'>Pabellón Ciudadano, planta baja, Washington 2000, Obrera, Monterrey, Nuevo León,
            C.P.64010</p>
          <p class='end-2 text-center'>@gobiernodenuevoleon</p>
        </td>
      </table>
    </div>
  </div>