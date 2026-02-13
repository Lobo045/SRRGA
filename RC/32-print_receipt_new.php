<?php
  require_once('includes/load.php');

  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);

  $current_time = time(); 
  $user = current_user();
  $page_title = 'Boleta';
  $results = join_32_table_o_print('32_pro_ord_inu',$id_decry);

  if($results['pro_death'] === '5'){
    $results = join_32_table_o2_print('32_pro_ord_inu',$id_decry);
  }
  if($results['pro_death'] === '6'){
    $results = join_32_table_o3_print('32_pro_ord_inu',$id_decry);
  }

  $see_names = find_name('2');
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $all_tact = find_allactive('tip_act');
  $all_munact = find_allactive('municipality');
  $all_oact = find_allactive('tip_enc');
  $all_eact = find_allactive('status_sol');
  $all_pact = find_allactive('priority');
  $all_user = find_allactive('users');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $usname = remove_junk(ucfirst($results['us_add']));
  $see_users = find_nameuser($usname);
  $usname2 = remove_junk(ucfirst($results['us_attend']));
  $see_users2 = find_nameuser($usname2);
  $usname3 = remove_junk(ucfirst($results['us_mod']));
  $see_users3 = find_nameuser($usname3);
  page_require_level(9);

  $date = make_date();

  $_SESSION['32_info'] = '2';
?>

<?php  
$d_tenc = $results['tip_enc'];
$f_tenc = find_tabla_id('tip_enc',$d_tenc); 


?>


<!doctype html>
<html lang="en-US">
 <head>
   <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
   <title><?php echo date("dmYgis");?></title>

<style>
  @font-face {
    font-family: 'Branding SF Medium';
    src: url('libs/css/front/BSFM/Branding-SF-Medium.ttf') format('truetype');
  }

    @media print 
    {
      /* No Imprimir Encabezados o pie de Páginas */
      @page { 
        margin-top: 0; 
        margin-bottom: 0;
      }
      html,body{
        margin: 0;
        padding: 0;
      }
      .page-break{
        /*page-break-before:always;*/
        width: auto;
        margin: auto;
        width: 980px;
        margin: 0 auto;
      }
      .footer {
        font-size: 10pt;
      }
      
    }

    b {
      font-size: 15pt;
    }


    img {
      vertical-align: middle;
      border: 0;
      height: 90px;
      width: 180px;
      float: left !important
    }

    .img-1 {
      height: 90px;
      width: 180px;
    }

    .img-2 {
      height: 10px;
      width: 10px;
    }

    .img-3 {
      height: 150px;
      width: 150px;
    }

    .panel-body
    {
      font-size: 12pt;
      font-family: "Branding SF Medium";
      padding:0px;
      /* display:inline-block; */
      width: 100%;
      /* padding: 5px; */
      text-align: justify;
    }

    .pull-left {
      float: left !important;
    }

    .pull-right {
      float: right !important;
    }

    .h1, h1 {
      font-size: 28px;
    }

    .h1, .h2, .h3, .h4, .h5, .h6, h1, h2, h3, h4, h5, h6 {
      font-family: inherit;
      font-weight: 500;
      line-height: 1.5;
      color: inherit;
    }
    .form-control {
      display: block;
      width: auto;
      height: 34px;
      padding: 6px 12px;
      line-height: 1.5;
      color: #555;
      background-color: #fff;
      background-image: none;
      border: 1px solid #ccc;
      border-radius: 4px;
      -webkit-box-shadow: inset 0 1px 1px rgba(0,0,0,.075);
      box-shadow: inset 0 1px 1px rgba(0,0,0,.075);
      -webkit-transition: border-color ease-in-out .15s,-webkit-box-shadow ease-in-out .15s;
      -o-transition: border-color ease-in-out .15s,box-shadow ease-in-out .15s;
      transition: border-color ease-in-out .15s,box-shadow ease-in-out .15s;
    }

    .body-head{
      margin-top: 60px;
      margin-left: -17px;
      text-align: center;
    }
    .body-head h1,.body-head strong{
      padding: 10px 20px;
      display: block;}
      .body-head h1{
      margin: 0;
      }
      .table{
      max-width:100%;
      border-spacing:0;
      border-collapse:collapse;
      background-color: transparent;}
      table tr th{
      background: rgb(117, 170, 177);
    }
    table.Info tr th,table.Info tr:first-child td{
      border-top: 0px solid #bbb;
    }
    /* top-left border-radius */
    table tr:first-child th:first-child,table.Info tr:first-child td:first-child {
      border-top-left-radius: 10px;
    }
    /* top-right border-radius */
    table tr:first-child th:last-child,table.Info tr:first-child td:last-child {
      border-top-right-radius: 10px;
    }
    /* bottom-left border-radius */
    .table tr:last-child td:first-child {
      border-bottom-left-radius: 10px;
    }
    /* bottom-right border-radius */
    table tr:last-child td:last-child {
      border-bottom-right-radius: 10px;
    }
    table{
      width:100%;
      border-spacing:0;
      border-collapse:collapse;
      margin-top: 0px;
    }
    .table .table{
      background-color:#fff
    }
    .table>thead:first-child>tr:first-child>th{
    border-top: 0px solid #000;
    }
    table thead tr th{
    text-align: center;
    }

    table tbody tr td{
    vertical-align: middle;
    text-align: center;
    }
    td, th{
      padding: 0;
    }
    tfoot{
    color:#000;
    text-transform: uppercase;
    font-weight: 500;
    }
    .text-center
    {
      text-align:center;
    }
    .text-left
    {
      text-align: left;
      line-height: 1.5;
    }
    textarea{
      width:100%;
      direction:ltr ;
      display:block;
      max-width:100%;
      line-height:1.5;
      padding:15px 15px 30px;
      border-radius:8px;
      border:1px solid rgb(167, 167, 167); 
      box-shadow:0 4px 6px rgba(0,0,0,0.1);
      resize: none;
      overflow:auto;
      outline: none
    }
    
    .table-bordered{
      width: 40%;
    }

</style>

</head>
<body onload="setTimeout('window.close()',501), setTimeout('window.print()',500)">
  <?php if($results): ?>
    <div class="page-break">
      <div class="body-head pull-left">
        <h1><img class="img-1" src=".\libs\images\rep\rc-logo-rep-3.png" alt="RGA"> <?php //<img class="img-2" src=".\libs\images\rep\rc-logo-rep-2.png" alt="RGA" style="height:10px; width:10px;">?></h1>
        <table border="1" style="margin-left: 30px; margin-top: 120px; margin-bottom: 20px;" class="table table-bordered">
          <tr>
          <?php if($vista === 'No'): ?>
            <td><h2>Turno:</h2></td>
            <td><u style='font-size: 40px;'><?php echo remove_junk($results['pro_section']); ?>-<?php echo remove_junk($results['pro_turn']); ?></u></td>
          </tr>
          <?php endif; ?>
            <td><h2>Turno Defunción:</h2></td>
              <td><u style='font-size: 40px;'> <?php echo remove_junk($results['pro_turn']); ?> </u></td>
            </tr>
        </table>
      </div>
      <div class="body-head pull-right">
      <?php //<h1><img class="img-3" src=".\libs\images\rep\escudo-nl2.svg" alt=""></h1>?>
      </div>



<div class="panel-body">
<table>
  <!-- <td class="text-left" style="width: 100%;"> -->
  <td class="text-left" >

  <?php //if (remove_junk($results['pro_tip_mortuary']) === '1') echo'Inhumación'; if (remove_junk($results['pro_tip_mortuary']) === '2') echo'Cremación';?>
  <p>El Suscrito <u>&nbsp;<b><?php echo remove_junk($results['namereg']);?></b>&nbsp;</u> solicito a esta autoridad a su digno cargo boleta de inhumación y/o cremación para dar destino final al cuerpo de C. 
  <?php if($results['pro_death'] === '1'):?> <u>&nbsp;<b>Cuerpo Fetal</b>&nbsp;</u> <?php endif;?>
  <?php if($results['pro_death'] === '2' || $results['pro_death'] === '5' || $results['pro_death'] === '6'):?> <u>&nbsp;<b><?php echo remove_junk($results['namedif']);?></b>&nbsp;</u> <?php endif;?> según el certificado de defunción No. <u>&nbsp;<b><?php echo remove_junk($results['pro_cert']);?></b>&nbsp;</u> expedido por Secretaria de Salud.</p>
  <p>Así mismo manifiesto que cubrí la cantidad de $ <u>&nbsp;<b><?php echo remove_junk($results['pro_price']);?></b>&nbsp;</u> por el concepto de derechos de inscripción de acta de defunción.</p>
  <p>Nombre de la Funeraria:<u>&nbsp;<b><?php echo remove_junk($results['pro_mortuary']);?></b>&nbsp;</u> <?php if (remove_junk($results['pro_tip_mortuary']) === '1') echo'en el Panteón'; if (remove_junk($results['pro_tip_mortuary']) === '2') echo'en el Crematorio';?>  <u>&nbsp;<b><?php echo remove_junk($results['pro_name_pantheon']);?>
  <?php if($results['pro_death'] === '5'): ?>
      </b>&nbsp;</u> en el municipio de <u>&nbsp;<b><?php echo remove_junk($results['munic']);?></b>&nbsp;</u>, del estado de <u>&nbsp;<b><?php echo remove_junk($results['state']);?></b>&nbsp;</u></p>
  <?php elseif($results['pro_death'] === '6'): ?>
      </b>&nbsp;</u> en el Pais de <u>&nbsp;<b><?php echo remove_junk($results['state']);?></b>&nbsp;</u>, del estado de <u>&nbsp;<b><?php echo remove_junk($results['pais']);?></b>&nbsp;</u></p>
  <?php else: ?>
  </b>&nbsp;</u> en el municipio de <u>&nbsp;<b><?php echo remove_junk($results['munic']);?></b>&nbsp;</u>, N.L.</p>
  <?php endif ?>

  <p>En este momento me hacen entrega de la orden de Inhumación de C. 
  <?php if($results['pro_death'] === '1'):?> <u>&nbsp;<b>Cuerpo Fetal</b>&nbsp;</u> <?php endif;?>
  <?php if($results['pro_death'] === '2' || $results['pro_death'] === '5' || $results['pro_death'] === '6'):?> <u>&nbsp;<b><?php echo remove_junk($results['namedif']);?></b>&nbsp;</u> <?php endif;?> y se me informa que con lo anterior puedo retirarme para continuar mi duelo, en caso de ser mi deseo puedo esperar a partir de <u>&nbsp;<b><?php echo date_time($date);?></b>&nbsp;</u>, 30 minutos para que elaboren el Acta de defunción correspondiente.</p>
    <table class="table">
      <td class="text-center" style="width: 100%;">
      <p style="font-size: 11pt; margin-top: 0px;margin-bottom: 0px;">Desea esperar para concluir la elaboración del Registro de Defunción?</p>
      <p style="font-size: 20pt; margin-top: 0px;margin-bottom: 0px;">Si:▢ &nbsp; No:▢</p>
      </td>
    </td>
    </table>
    <table class="table">
      <td class="text-left" style="width: 100%;">
        <p><b><u>PARA EL CASO EN QUE HAYA MANIFESTADO QUE NO ESPERARÉ LA ELABORACIÓN DEL REGISTRO DE DEFUNCIÓN</u></b>, bajo protesta de decir verdad expreso y dejo constancia que el personal del Centro Estatal de Defunciones me ha 
          informado que debo comparecer a esta oficina a las _______ horas del día ____________________, para revisar, firmar y recibir materialmente el Registro de Defunción. </p>
        <p>En caso de no acudir en la fecha y hora mencionada, expreso mi consentimiento para que el Registro de Defunción sea autorizada e impresa de manera definitiva por la Oficialía del Registro Civil en turno, con base en esta declaración y demás documentos presentados, 
          y de contener errores de captura, soy consciente que deberé agotar el procedimiento jurídico que corresponda en los términos de disposiciones normativas vigentes que regulan el Registro Civil de Nuevo León.</p>
      </td>
    </table>
<?php 
//<table style="margin-top: 20px; margin-bottom: 50px;">
  //<tr>
    //<td>
      //<table border="1" class="table table-bordered">
        //<tr>
          //<x?php if($results['check_delivery'] === '0'): ?x>
          //<td><p><u>&nbsp;<b>Fecha de entrega HOY, <x?php echo date_full($results['fetch_delivery']);?x></b>&nbsp;</u></p></td>
          //<x?php endif;?x>
          //<x?php if($results['check_delivery'] === '1'): ?x>
          //<td><p><u>&nbsp;<b>Fecha de entrega: <x?php echo date_full($results['fetch_delivery']);?x></b>&nbsp;</u></p></td>
          //<x?php endif;?x>
          //<td><p>Espera? &nbsp; Si:▢ &nbsp; No:▢</p></td>
        //</tr>
      //</table>
    //</td>
    //</tr>
//</table>
?>

<table class="table" style="margin-bottom: 5%;">
  <td class="text-center" style="width: 100%;">
    <br/>
    <p> Firma de Conformidad: _________________________________________</p>
    <br/>
    <p> Monterrey, Nuevo León a <u>&nbsp;<b><?php echo date_full($date);?></b>&nbsp;</u>.</p>
  </td>
</table>

<table border="1" align="left" style="margin-bottom: 1%;" class="table-bordered footer">
  <tr><th>DEFUNCIONES INSCRIPCIÓN</th></tr>
  <tr><td class="text-left">Hora de Atencion: <?php echo date_time($date);?></td></tr>
  <tr><td class="text-left">Recepción de Dcto:</td></tr>
  <tr><td class="text-left">Boleta de Pago:</td></tr>
</table>
</div>

<?php else: $session->msg("d", "No se encontraron Datos. ");
  redirect('32-control_data_inhumation', false);
  endif;
?>

</body>
</div>
</html>


<?php
//include_once "libs/composer/vendor/autoload.php";

//use Dompdf\Dompdf;
//use Dompdf\Options;

//Getting image
//$nombreImagen_1 = "libs/images/rep/rc-logo-rep-3.png";
//$imagenBase64_1 = "data:image/png;base64," . base64_encode(file_get_contents($nombreImagen_1));
//$nombreImagen_2 = "libs/images/rep/rc-logo-rep-2.png";
//$imagenBase64_2 = "data:image/png;base64," . base64_encode(file_get_contents($nombreImagen_2));

$HTML = "
  <!doctype html>
  <html lang='en-US'>
    <head>
  <style>

  html {
    font-family: 'Branding SF Medium';
  }

  .text-center{
    text-align:center;
  }

  b {
    font-size: 13pt;
  }

  p
  {
    font-size: 10pt;
  }
  
  .img-1 {
    height: 90px;
    width: 180px;
  }

  .img-2 {
    height: 10px;
    width: 10px;
  }

  div { 
    border: 5px outset red;
  }

  .panel-body
  {
  }
  </style>
  
  </head>

  <body>

  <div>
    <img class='img-1' src=".$imagenBase64_1."><img class='img-2' src=".$imagenBase64_2.">
  </div>

  <div>
      <table>
        <td>
        <p>El Suscrito <u>&nbsp;<b>".$results['namereg']."</b>&nbsp;</u> 
        recibí gratuitamente la orden de <u>&nbsp;<b>".$results['pro_tip_mortuary']."</b>&nbsp;</u> para destino final de <u>&nbsp;<b>Muerte Fetal</b>&nbsp;</u>
        según el certificado de defunción No. <u>&nbsp;<b>".$results['pro_cert']."</b>&nbsp;</u> expedido por Secretaria de Salud.</p>
        <p> Así mismo cubrí la cantidad de $<u>&nbsp;<b>".$results['pro_price']."</b>&nbsp;</u> por el concepto de los derechos de la inscripción del acta de defunción del mismo.</p>
        <p>Nombre de funeraria: <u>&nbsp;<b>".$results['pro_mortuary']."</b>&nbsp;</u>, en el <u>&nbsp;<b>".$results['pro_tip_mortuary']."</b>&nbsp;</u> en el municipio de <u>&nbsp;<b>".$results['munic']."</b>&nbsp;</u>.</p>
        </td>
      </table>

  </div>
  <div>    
      <table align='center'>
        <td>
        <p> Firma:  _________________________________________</p>
        <br/>
        <p> Monterrey, Nuevo León a <u>&nbsp;<b>".date_full($date)."</b>&nbsp;</u>.</p>
        </td>
      </table>

  </div>
  <div>
      <table border='1' align='left' style='margin-top: 200px;'>
      <thead>
        <tr> <th class='text-center'>DEFUNCIONES INSCRIPCIÓN</th> </tr>
      </thead>
      <tbody>
        <tr> <td class='text-left'>TURNO:</td>                    </tr>
        <tr> <td class='text-left'>Registro de Incripcion:</td>   </tr>
        <tr> <td class='text-left'>Recepción de Dcto:</td>        </tr>
        <tr> <td class='text-left'>Boleta de Pago:</td>           </tr>
      </tbody>
      </table>

  </div>
    </body>
  </html>
";

//$fontDirectory = 'libs/css/front/BSFM';
//$options = new Options();
//$options->setChroot($fontDirectory);
//$dompdf = new Dompdf($options);
//$dompdf->getFontMetrics()->registerFont(
//  ['family' => 'Branding SF Medium','style' => 'Bold', 'weight' => 'normal', 'variant' => 'normal'],
//  $fontDirectory . '/Branding-SF-Medium.ttf'
//);


//$dompdf->loadHTML($HTML);
//$dompdf->render();
//$contenido = $dompdf->output();
//$nombreDelDocumento = "uploads/Prueba-PDF/Prueba.pdf";
//$bytes = file_put_contents($nombreDelDocumento, $contenido);

?>


<?php if(isset($db)) { $db->db_disconnect(); } ?>
