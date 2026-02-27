<?php
require_once 'libs/composer/vendor/autoload.php';
  require_once('includes/load.php');

use Dompdf\Dompdf;
use Dompdf\Options;

  $doc    = $_GET['selectType'];
  $doc_id = $_GET['id'];


// Configure Dompdf
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

$doc_info = ¤_view_total_data($doc_id);
$idlog = $doc_info[0]['prom'];

$actos = ["","NACIMIENTO","MATRIMONIO","DIVORCIO"];
$all_dep = ["Seleccionar Dependencia","Por sus Propios Derechos","Patria Potestad","Por Poder","Conyuge Superstite","Presunto Heredero","En representación de","Albecea"];
$all_ocupacion = ["No Especifica","No trabja","Actividad Agropecuaria","Otra Actividad","Estudiante","Empleado","Jubilado","Ministro","Profecionista","Otra Actividad"];
$meses = ["","Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];

$all_estado_civil = ["No Especifica","Soltero(a)", "Casado(a)", "Divorciado(a)"];

$output_types = $doc_info[0]['pruebas'];

  $doc_comp = ¤_view_total_comp($doc_id);
  if( $doc_comp[0]['nom_prom2'] === NULL ||  $doc_comp[0]['nom_prom2'] === '' ||  $doc_comp[0]['nom_prom2'] === '0'){
    $is_moreThanOne = FALSE;
      $comp_name1 = "{$doc_comp[0]['nom_prom1']} {$doc_comp[0]['ap_pat_prom1']} {$doc_comp[0]['ap_mat_prom1']}";
      $comp_final_name = $comp_name1;
      $comp_redaccion = '<p style="text-align: left;"><span style="font-size: 13px;">de '.$doc_comp[0]['edad_prom1'].' años de edad de Nacionalidad '.$doc_comp[0]['nacio_prom1'].' de Estado Civil '.$all_estado_civil[$doc_comp[0]['ecvil_prom1']].' de profesión u oficio '.$all_ocupacion[$doc_comp[0]['prof_prom1']].' y con el domicilio en '.$doc_comp[0]["domi_prom1"].' con el debido respeto comparezco y expongo:</span></p>';
  }else{
    $is_moreThanOne = TRUE;
      $comp_name1 = "{$doc_comp[0]['nom_prom1']} {$doc_comp[0]['ap_pat_prom1']} {$doc_comp[0]['ap_mat_prom1']}";
      $comp_name2 = "{$doc_comp[0]['nom_prom2']} {$doc_comp[0]['ap_pat_prom2']} {$doc_comp[0]['ap_mat_prom2']}";
      $comp_final_name = $comp_name1.' y '.$comp_name2;
      $comp_redaccion = '<p style="text-align: left;"><span style="font-size: 13px;">de '.$doc_comp[0]['edad_prom1'].' y '.$doc_comp[0]['edad_prom2'].' años de edad respectivamente de Nacionalidad '.$doc_comp[0]['nacio_prom1'].' y '.$doc_comp[0]['nacio_prom2'].' 
                          respectivamente de Estado Civil '.$all_estado_civil[$doc_comp[0]['ecvil_prom1']].' y '.$all_estado_civil[$doc_comp[0]['ecvil_prom2']].' respectivamente de profesión u oficio '.$all_ocupacion[$doc_comp[0]['prof_prom1']].' y '.$all_ocupacion[$doc_comp[0]['prof_prom2']].' respectivamente y con el domicilio en '.$doc_comp[0]["domi_prom1"].' y '.$doc_comp[0]["domi_prom2"].' 
                          respectivamente con el debido respeto comparezco y expongo:</span></p>';
  }
    if($idlog === "1"){
      $comp_answer = $comp_final_name.' por '. $all_dep[$doc_info[0]["acto"]];
    }
    else if($idlog === "2"){
      $comp_answer = $comp_final_name.' quien(es) ejerce(n) la Patria Potestad sobre el(llos) menor(es) '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
    }
    else if($idlog === "3"){
      $comp_answer = $comp_final_name.' por poder de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
    }
    else if($idlog === "4"){
      $comp_answer = $comp_final_name.' conyuge supersite de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
    }
    else if($idlog === "5"){
      $comp_answer = $comp_final_name.' como presunto(s) heredero(s) de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
    }
    else if($idlog === "6"){
      $comp_answer = $comp_final_name.' En reprecentación de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
    }else if($idlog === "7"){
      $comp_answer = $comp_final_name.' como albacea de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"];
    }
if($is_moreThanOne){ 
  $id_decry = $doc_info[0]['id_binnacle_rc'];
  $docs_view    = find_by_id('s_binnacle_rc',$id_decry);

  $signature = '<p style="text-align: right;"><br></p>
        <p style="text-align: center; font-size: 13px;">__________________________________ &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
              &nbsp; &nbsp; &nbsp; &nbsp;__________________________________</p>
            <p style="text-align: center;"><span style="font-size: 11px;"><strong>Nombre&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                  &nbsp; &nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Firma</strong> </span></p>
        <p style="text-align: right;"><br></p>
            <p style="text-align: center; font-size: 13px;">__________________________________ &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
              &nbsp; &nbsp; &nbsp; &nbsp;__________________________________</p>
            <p style="text-align: center;"><span style="font-size: 11px;"><strong>Nombre&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                  &nbsp; &nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Firma</strong> </span></p>';
}else{
    $signature = '<p style="text-align: right;"><br></p>
              <p style="text-align: center; font-size: 13px;">__________________________________ &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                &nbsp; &nbsp; &nbsp; &nbsp;__________________________________</p>
              <p style="text-align: center;"><span style="font-size: 11px;"><strong>Nombre&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                    &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                    &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                    &nbsp; &nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                    &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Firma</strong> </span></p>';
}

$Day            = date('d');
$Month          = (int)date('m');
$Year           = date('Y');
$montday = $meses[$Month];


$fecha_hoy = $Day.' de '.$montday.' de '.$Year;

$dateArray='';
if($doc_info[0]['acto'] === '1'){
  $date = $doc_info[0]['fech_reg'];
  $fechaArray = explode("-", $date);

  $dateArray = $fechaArray[0].' de '. $meses[(int)$fechaArray[1]].' del '. $fechaArray[2];
}else{
  $date = $doc_info[0]['fech_reg'];
  $fechaArray = explode("-", $date);

  $dateArray = $fechaArray[2].' de '. $meses[(int)$fechaArray[1]].' del '. $fechaArray[0];
}

//Codigo de "debe decir"
$decir = explode("\n", $doc_info[0]['debe_decir']);

$debe = explode("\n", $doc_info[0]['wrong']);

$count = substr_count($doc_info[0]['wrong'], "\n");

$debe_decir = $doc_info[0]['wrong'];

for ($i=0; $i < $count; $i++) { 
  $search = "\n";
  $replace = " el cual debe decir '{$decir[$i]}'. ";

  $debe_decir = preg_replace('/' . preg_quote($search, '/') . '/', $replace, $debe_decir, 1);
}
  $search = ";";
  $replace = " el cual debe decir '{$decir[$i]}'";

  $debe_decir = preg_replace('/' . preg_quote($search, '/') . '/', $replace, $debe_decir, 1);



//User id reg
$uc = ¤_lookup_user_by_id($doc_info[0]['id_user_reg']);
$uc_name = "{$uc[0][0]} {$uc[0][1]} {$uc[0][2]} {$uc[0][3]}";

$textarea_content = htmlspecialchars($doc_info[0]['wrong']);

// Count the number of newline characters (\n)
$line_breaks_count = substr_count($textarea_content, "\n");

// The number of lines is the number of breaks plus one (if there's content)
// or simply the count of breaks if you only want "skips". 
// If the text is empty, count should be 0.
if (trim($textarea_content) === '') {
    $total_lines = 0;
} else {
    // This gives the total number of lines, assuming a final newline might be present or absent
    $total_lines = count(explode("\n", $textarea_content)); 
}


$palabras = '';
foreach ($debe as $palabra){
 $palabras .= "<li>{$palabra}</li>";
};

$palabras_1 = '';
foreach ($decir as $palabra){
 $palabras_1 .= "<li>{$palabra}</li>";
};

$doc_name = $uc[0]['username'].$doc_info[0]['id'].$doc;

  if($doc === '1' and $total_lines <= 10){
    $style = "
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


    @page {
      size: legal;
    } 

    .footer {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 25%; 
    }


    ";
    $html = '
      <!doctype html>
      <html lang="en-US">
        <head>

      <style>'.$style.'</style>

      </head>
          <body>

      <div style="padding: 1rem 1rem 0 4rem">
          <p style="text-align: center;"><strong><span style="font-size: 13px;">DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL
                ESTADO</span></strong></p>
          <p style="text-align: left;"><strong><span style="font-size: 13px;">C. DIRECTOR GENERAL DEL REGISTRO CIVIL EN EL
                ESTADO.</span></strong></p>
          <div style="font-size: 11px;">
            <br><u>'.$comp_answer.'</u><hr>
            <br><hr>
            <br><hr>
          </div>'.$comp_redaccion.'
          <p style="text-align: left;"><span style="font-size: 13px;"> &nbsp; &nbsp; &nbsp; Con el presente escrito y copia certificada del Acta
              del Registro Civil que acompaño, solicito se tramite el Procedimiento de Aclaración a que &nbsp;se
              contrae el segundo párrafo del Artículo 137 del Código civil vigente en el Estado, respecto del
              Acta(s) del Estado Civil.&nbsp;</span></p>
          <p style="text-align: left; margin-left: 5%; "><span style="font-size: 13px;">Apoyan mi solicitud de los siguientes
              hechos:&nbsp;</span></p>


          <div style="font-size: 11.5px; margin-left: 5%; margin-right: 5%; ">
            <p style="text-align: center;"><span > H E C H O S: </span></p>
            <p style="text-align: left;  "><span >I. Con fecha '.$dateArray.', queda incrita el acta de '.$actos[$doc_info[0]['acto']].' numero '.$doc_info[0]['acta'].', levantada por el oficial
                  '.$doc_info[0]['oficialia'].', del Registro Civil del Municipio de '.$doc_info[0]['municipio'].', NUEVO LEON, en la cual aparecen siguientes errores
                involuntarios:</span></p>
            <p style="text-align: left; "><br></p>
            <div style="text-align: left; ">
              <div class="text_area">
              <div style="font-size:11.5px; white-space:pre-wrap; ">'.htmlspecialchars($doc_info[0]['wrong']).'</div>
              </div>
            </div>
            <p><br></p>
            <p><br></p>
            <div style=" "><span>II. En el acta de referencia la
                información correcta debe de ser:&nbsp;</span></div>
            <div style="text-align: left;  ">
              <div class="text_area">
              <div style="font-size:11.5px; white-space:pre-wrap; ">'.htmlspecialchars($doc_info[0]['correction']).'</div>
              </div>
            </div>
          </div>
          
          <div>
            <p style="text-align: center; font-size: 13px; padding: 3rem 0 0 0">D E R E C H O S:</p>
            <p style="text-align: center; margin-left: 15%; margin-right: 15%; font-size: 13px;">Se adjunta(n) a la solicitud los siguentes
              documentos:</p>
            <p style="text-align: center; margin-left: 15%; margin-right: 15%; font-size: 13px;">'.$output_types.'</p>
          </div>

          <div class="footer">
          <p style="text-align: left; font-size: 13px; margin-left: 5%; margin-right: 5%;"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Con fundamento en el precepto legal invocado y en las disposiciones conducentes del
            reglamento respectivo, solcito se tenga recibida mi promoción con el documento(s) público(s) que
            exhibió y se dicte la resolución que corresponda.&nbsp;</p>
          <p style="text-align: center; font-size: 13px;"><strong>&quot;PROTESTO LO NECESARIO&quot;</strong></p>
          <p style="text-align: center; font-size: 13px;">Monterrey, N.L. a '.$fecha_hoy.'</p>'.$signature.'
          <p style="text-align: right;"><span style="font-size: 11px;">ELABORO: '.$uc[0]['username'].'
                 &nbsp; &nbsp;
              </span></p>
              </div>
        </div>

      </body>
      </html>
    ';
  }elseif($doc === '1' and $total_lines > 10){
    $style = "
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


    @page {
      size: legal;
    } 

    .footer {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 25%; 
    }


    ";
    $html = '
      <!doctype html>
      <html lang="en-US">
        <head>

      <style>'.$style.'</style>

      </head>
          <body>

      <div style="padding: 1rem 1rem 0 4rem">
          <p style="text-align: center;"><strong><span style="font-size: 13px;">DIRECCIÓN GENERAL DEL REGISTRO CIVIL EN EL
                ESTADO</span></strong></p>
          <p style="text-align: left;"><strong><span style="font-size: 13px;">C. DIRECTOR GENERAL DEL REGISTRO CIVIL EN EL
                ESTADO.</span></strong></p>
          <div style="font-size: 11px;">
            <br><u>'.$comp_answer.'</u><hr>
            <br><hr>
          </div>'.$comp_redaccion.'
          <p style="text-align: left;"><span style="font-size: 13px;"> &nbsp; &nbsp; &nbsp; Con el presente escrito y copia certificada del Acta
              del Registro Civil que acompaño, solicito se tramite el Procedimiento de Aclaración a que &nbsp;se
              contrae el segundo párrafo del Artículo 137 del Código civil vigente en el Estado, respecto del
              Acta(s) del Estado Civil.&nbsp;</span></p>
          <p style="text-align: left; margin-left: 5%; "><span style="font-size: 13px;">Apoyan mi solicitud de los siguientes
              hechos:&nbsp;</span></p>


          <div style="font-size: 11.5px; margin-left: 2.5%; margin-right: 2.5%; ">
            <p style="text-align: center;"><span >H E C H O S:'.$total_lines.'</span></p>
            <p style="text-align: left;  "><span >I. Con fecha '.$dateArray.', queda incrita el acta de '.$actos[$doc_info[0]['acto']].' numero '.$doc_info[0]['acta'].', levantada por el oficial
                  '.$doc_info[0]['oficialia'].', del Registro Civil del Municipio de '.$doc_info[0]['municipio'].', NUEVO LEON, en la cual aparecen siguientes errores
                involuntarios:</span></p>
            <p style="text-align: left; ">
            <div style="text-align: left; ">
              <div class="text_area">
              <div style="font-size:9px; white-space:pre-wrap; ">'.htmlspecialchars($doc_info[0]['wrong']).'</div>
              </div>
            </div>
            <p><br></p>
            <div style=" "><span>II. En el acta de referencia la
                información correcta debe de ser:&nbsp;</span></div>
            <div style="text-align: left;  ">
              <div class="text_area">
              <div style="font-size:9px; white-space:pre-wrap; ">'.htmlspecialchars($doc_info[0]['correction']).'</div>
              </div>
            </div>
          </div>
          
          <div>
            <p style="text-align: center; font-size: 13px; padding:  0 0 0">D E R E C H O S:</p>
            <p style="text-align: center; margin-left: 15%; margin-right: 15%; font-size: 13px;">Se adjunta(n) a la solicitud los siguentes
              documentos:</p>
            <p style="text-align: center; margin-left: 15%; margin-right: 15%; font-size: 13px;">'.$output_types.'</p>
          </div>

          <div class="footer">
          <p style="text-align: left; font-size: 13px; margin-left: 5%; margin-right: 5%;"> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Con fundamento en el precepto legal invocado y en las disposiciones conducentes del
            reglamento respectivo, solcito se tenga recibida mi promoción con el documento(s) público(s) que
            exhibió y se dicte la resolución que corresponda.&nbsp;</p>
          <p style="text-align: center; font-size: 13px;"><strong>&quot;PROTESTO LO NECESARIO&quot;</strong></p>
          <p style="text-align: center; font-size: 13px;">Monterrey, N.L. a '.$fecha_hoy.'</p>'.$signature.'
          <p style="text-align: right;"><span style="font-size: 11px;">ELABORO: '.$uc[0]['username'].'
                 &nbsp; &nbsp;
              </span></p>
              </div>
        </div>

      </body>
      </html>
    ';  
  }elseif($doc === '2'){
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
      height: 25%; 
    }

      ";
    $html = '
      <!doctype html>
      <html lang="en-US">
        <head>

      <style>'.$style.'</style>

      </head>
          <body>

      <div style="padding: 1rem 8% 0 8%">
        <p style="text-align: center;"><strong><span style="font-size: 15px;">E S T A D O S &nbsp;U N I D O S &nbsp;M E X I C A
              N O S</span></strong></p>
        <p style="text-align: center;"><span style="font-size: 13px;"><strong>ESTADO DE NUEVO LEÓN</strong></span></p>
        <p style="text-align: center;"><span style="font-size: 13px;"><strong>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</span></strong></span></p>
        <p style="text-align: right; font-size: 11px"><strong>EXPEDIENTE No. '.$doc_info[0]["no_exp"].'</strong></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;"><span style="font-size: 13px;">Monterrey, N. L., a '.$fecha_hoy.'</span></p>
        <div style="font-size: 11px">
        <br>
        <u>Con el anteriror escrito y certificación del acta de registro civil que acompaña se tiene a '. $comp_answer .'</u>
        <hr><br>
        <hr><br>
        <hr>
        </div>
        <p><span style="font-size: 13px;">instaurado el Procedimiento Administrativo de Aclaración, cuyo expediente se
            cita al rubro, a que se centrae el segundo párrafo del articulo 137 del Código Civil vigente en el
            Estado , respecto del acta de '.$actos[$doc_info[0]['acto']].' numero '.$doc_info[0]['acta'].', levantada con fecha '.$dateArray.',
            ante el C. Oficial '.$doc_info[0]['oficialia'].' del Registro Civil del Municipio de '.$doc_info[0]['municipio'].', NUEVO LEÓN.&nbsp;</span></p>

        <p style="text-align: center;"><span style="font-size: 13px;"><strong>C O N S I D E R A N D O</strong></span></p>

        <p><span style="font-size: 13px;">&nbsp; &nbsp; <strong>PRIMERO:&nbsp;</strong>En primer término, de
            autos se advierte que la parte promovente acredita su legitimidad para promover el presente juicio de
            aclaración, con el acta cuya enmienda solicita, al tenor del articulo 136 del código civil y articulo
            9 del código de procedimientos civiles, ambos en vigor en el estado.&nbsp;</span></p>  

       <p><span style="font-size: 13px;">&nbsp; &nbsp; <strong>SEGUNDO:&nbsp;</strong>De conformidad con lo
            dispuesto por el segundo párrafo del articulo 137 del Código Civil vigente en el Estado, articulos 11, en especial las fracciones:
            VI y VII, 45.46.47.48,49 y demas relativos de la ley de registro civil en el estado de Nuevo León, la
            aclaración de las Actas del Registro Civil procede cuando en la inscripción respectiva existan errores
            mecanográficos u ortográficos manifiestos, entendiéndose por estos los que se desprendan
            fehacientemente de la sola lectura de la inscripción correspondiente, para cuyo efecto dichos casos se
            tramitan ante esta Dirección General del Registro Civil.</span></p>

        <p><span style="font-size: 13px;">&nbsp; &nbsp; <strong>TERCERO:</strong> En la especie, el promovente
            solicita la aclaración del acta mencionada, aduciendo:</span><br>

        <p style="text-align: left;"><span style="font-size: 13px;">'. $debe_decir .' para lo cual acompaña(ron)
            las siguientes pruebas:&nbsp;</span></p>

        <span style="font-size: 13px;">'.$output_types.'.-</span></p>

        <p><span style="font-size: 13px;">Que a fin de resolver lo anterior se trajo a la vista el
            documento publico base de la acción y de su lectura se observa la irregularidad que se discute, en efecto
            debe de estresarse a la magnificación de la parte interesada que se considera de buena fe, puesto que
            solamente al interesado(s) compete la correcta estructuración de ducha acta y mientras no exista prueba en
            contrario, así debe concederse la aclaración solicitada, por lo que es de resolverse y se
            resuelve:&nbsp;</span></p>

        <p style="text-align: center; font-size: 13px;">Procede la aclaración de acta del estado civil
            solicitada por el compareciente.</span></p>

        <p><span style="font-size: 13px;"><strong>SEGUNDO</strong>: &nbsp; Aclárese el acta de
            '.$actos[$doc_info[0]['acto']].' numero '.$doc_info[0]['acta'].', de fecha &apos;'.$dateArray.',&apos;, 
            levantada ante la fe del C. Oficial '.$doc_info[0]['oficialia'].' del
            Registro Civil del Municipio &nbsp;de &apos;'.$doc_info[0]['municipio'].', NUEVO LEÓN&apos; a fin de que en la misma se asiente:
            '.$debe_decir.', como aparece actualmente.&nbsp;</span></p>

        <p><span style="font-size: 13px;"><strong>TERCERO</strong>: &nbsp; Remítase copia de esta resolición al
            C. Oficial del Registo Civil mencionado, a fin que la cumpla en sus términos, procediéndose
            además, a la aclaración en el ejemplar del área de aricho a carco de esta Dirección
            General, como funadmento en la dispuesto por artículo 138 del Código Civil del Estado en
            vigor.&nbsp;</span></p>
            
        <p><span style="font-size: 13px;"><strong>CUATRO</strong>:  &nbsp; Así lo resolvió y firma el C. DIRECTOR
            GENERAL DEL REGISTRO CIVIL EN EL ESTADO, DOY FE.&nbsp;</span></p>
        <p style="text-align: left;"><br></p>
        <p style="text-align: center;"><span style="font-size: 13px;">LIC. ABELARDO GARICA GONZALEZ</span></p>
        <p style="text-align: right;"><span style="font-size: 8px;">ELABORO: '.$uc[0][0].'</span></p>
      </div>

      </body>
      </html>
    ';
  }elseif($doc === '3'){
    $style = "
      html {
        font-family: Arial, sans-serif;;
        font-style: normal;
        font-weight: lighter;
        text-align: justify;
      }
    @page {
      size: legal;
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
      ";
    $html = '
      <!doctype html>
      <html lang="en-US">
        <head>

      <style>'.$style.'</style>

      </head>
          <body>

      <div style="padding: 0 6% 0 6%">
        <p style="text-align: center;"><strong><span style="font-size: 12px;">GOBIERNO DEL ESTADO DE NUEVO
                    LEÓN&nbsp;</span></strong></p>
        <p style="text-align: center;"><span style="font-size: 12px;"><strong>DIRECCIÓN GENERAL DEL REGISTRO
                    CIVIL</strong></span></p>
        <p style="text-align: center; text-align: CENTER;"><strong><span style="font-size: 12px;">MARGINAL DE ACLARACIÓN</span></strong></p>
        <p style="text-align: justify;"><span style="font-size: 12px;">Por resolución del C. LIC. ABELARDO GARICA GONZALEZ
                Director General del Registro Civil en el Estado, en el Exp. No. '.$doc_info[0]["no_exp"].', de fecha de '.$fecha_hoy.',
                referente al jucio Administrativo de ACLARACION, promovido por '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"] .' '. $all_dep[$doc_info[0]["prom"]] .' en
                cuyo SEGUNDO PUNTO RESOLUTIVO ACLARA &nbsp;el acta de '.$actos[$doc_info[0]['acto']].' a nombre de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"] .' inscrita bajo
                el No. '.$doc_info[0]['acta'].', de fecha '.$fecha_hoy.'; levanta por el C. Oficial '.$dateArray.' del Registro Civil de Monterrey, N.L. a
                fin de que se asiente como sigue:&nbsp;</span></p>
                <br>
        <table style="width: 100%; font-size: 8px;">
            <tbody>
                <tr>
                    <td style="width: 50%; text-align: center;">DICE</td>
                    <td style="width: 40%; text-align: center;">DEBE DECIR:</td>
                </tr>
                <tr>
                    <td style="width: 60%;">'.$palabras.'
                    </td>
                    <td style="width: 40%;">'.$palabras_1.'
                    </td>
                </tr>
            </tbody>
        </table>
          <div style="text-align: right; font-size: 9px;" >
            <p style="text-align: left;">Se hace la presente Anotación Marginal de conformidad con 
            el Artículo 138 del Código Civil del Estado de Nuevo León en vigor. DOY FÉ</p>
            <p style="text-align: right;">Monterrey N.L. '.$fecha_hoy.'</p>
            <p style="text-align: right;">LIC. ABELARDO GARICA GONZALEZ</p>
            <p style="text-align: right;">DIRECTOR GENERAL DEL REGISTRO CIVIL</p>
            <p style="text-align: right;">DIRECCIÓN</p>
            <p style="text-align: right;"><br></p>
            <p style="text-align: left;">ELABORO: '. $uc[0][0].'2026</p>
            <p style="text-align: left;"><br></p>
          </div>
          <hr>
        <p style="text-align: justify;"><span style="font-size: 12px;">Por resolución del C. LIC. ABELARDO GARICA GONZALEZ
                Director General del Registro Civil en el Estado, en el Exp. No. '.$doc_info[0]["no_exp"].', de fecha de '.$fecha_hoy.',
                referente al jucio Administrativo de ACLARACION, promovido por '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"] .' '. $all_dep[$doc_info[0]["prom"]] .' en
                cuyo SEGUNDO PUNTO RESOLUTIVO ACLARA &nbsp;el acta de '.$actos[$doc_info[0]['acto']].' a nombre de '. $doc_info[0]["nom"].' '.$doc_info[0]["ap_pat"].' '.$doc_info[0]["ap_mat"] .' inscrita bajo
                el No. '.$doc_info[0]['acta'].', de fecha '.$fecha_hoy.'; levanta por el C. Oficial '.$dateArray.' del Registro Civil de Monterrey, N.L. a
                fin de que se asiente como sigue:&nbsp;</span></p>
                <br>
        <table style="width: 100%; font-size: 8px;">
            <tbody>
                <tr>
                    <td style="width: 50%; text-align: center;">DICE</td>
                    <td style="width: 40%; text-align: center;">DEBE DECIR:</td>
                </tr>
                <tr>
                    <td style="width: 60%;">'.$palabras.'
                    </td>
                    <td style="width: 40%;">'.$palabras_1.'
                    </td>
                </tr>
            </tbody>
        </table>
          <div style="text-align: right; font-size: 9px;" >
            <p style="text-align: left;">Se hace la presente Anotación Marginal de conformidad con 
            el Artículo 138 del Código Civil del Estado de Nuevo León en vigor. DOY FÉ</p>
            <p style="text-align: right;">Monterrey N.L. '.$fecha_hoy.'</p>
            <p style="text-align: right;">LIC. ABELARDO GARICA GONZALEZ</p>
            <p style="text-align: right;">DIRECTOR GENERAL DEL REGISTRO CIVIL</p>
            <p style="text-align: right;">LIBRO</p>
            <p style="text-align: right;"><br></p>
            <p style="text-align: left;">ELABORO: '. $uc[0][0].'2026</p>
            <p style="text-align: left;"><br></p>
          </div>
          <hr>
          <p><br></p>
      </div>

      </body>
      </html>
    ';
  }elseif($doc === '4'){
    $style = "
      html {
        font-family: Arial, sans-serif;;
        font-style: normal;
        font-weight: lighter;
        text-align: justify;
      }
    @page {
      size: legal;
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
      ";
    $html = '
      <!doctype html>
      <html lang="en-US">
        <head>

      <style>'.$style.'</style>

      </head>
          <body>

      <div style="padding: 7% 12% 0 12%; font-size: 13px;">
        <p><strong>GOBIERNO DEL ESTADO&nbsp;</strong></p>
        <p><strong>DE NUEVO LEÓN</strong></p>
        <p>DIRECCIÓN GENERAL DEL REGISTRO CIVIL</p>
        <p style="text-align: right;"><strong>EXPEDIENTE No. '.$doc_info[0]["no_exp"].'</strong></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;">Monterrey, N.L., a 2 de Diciembre de 2025</p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: left;"><br></p>
        <p style="text-align: right;"><br></p>
        <p>Tengase por recibido el escrito del C. '.$comp_answer.' por sus Propios Derechso promoviendo Jucio Administrvio
            de Aclaracion de Acta, Mismo que se admite en la via y forma legal propuesta. Fórmese expediente y
            regístrarse como corresponde el libro de gobierno</p>
        <p>Asimismo, en su oportunidad dictase la resolución correspondiente.</p>
        <p><br></p>
        <p><br></p>
        <p><br></p>
        <p><br></p>
        <p><br></p>
        <p>Así y con fundamento en el artículo 137 del Código Civil en vigot, lo acordó y forma el
            C. LIC. ABELARDO GARCIA GONZALEZ, DIRECTOR DEL REGISTRO CIVIL EN EL ESTADO .- DOY FE.</p>
        <p><br></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right;"><br></p>
        <p style="text-align: right; font-size: 8px;">ELABORO: '. $uc[0][0].'2026&nbsp;</p>
      </div>

      </body>
      </html>
    ';
  }elseif($doc === '5'){
    $style = "
      html {
        font-family: Arial, sans-serif;;
        font-style: normal;
        font-weight: lighter;
        text-align: justify;
      }
    @page {
      size: legal;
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
      ";
    $html = '
      <!doctype html>
      <html lang="en-US">
        <head>

      <style>'.$style.'</style>

      </head>
          <body>

      <div style="padding: 7% 13% 0 13%; font-size: 13px;">
        <p> OTRO SÍ: EN RELACIÓN A LA SOLICTUD ADMINISTRATIVA DE ACLARACIÓN RESUELTA AL ANVERSO, ES DE APLICARSE TAMBIÉN COMO FUNDAMENTO DE LA MISMA LO DISPUESTO POR LOS ARTÍCULOS 11, EN ESPECIAL LAS FRACCIONES: VI YVII 45,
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

      </body>
      </html>
    ';
  }


$fontDirectory = 'libs\css\front\BSFM';
// Paper size & orientation
$dompdf->getFontMetrics()->registerFont(
//['family' => 'Branding SF Medium','style' => 'normal', 'weight' => 'bold', 'variant' => 'normal'],//
['family' => 'Branding SF Medium'],$fontDirectory. '/Branding-SF-Medium.ttf');
$dompdf->getFontMetrics()->registerFont(['family' => 'Branding SF W05 Bold','style' => 'normal', 'weight' => 'normal', 'variant' => 'normal'],$fontDirectory. '/Branding-SF-Bold.ttf');
$dompdf->getFontMetrics()->registerFont(['family' => 'Blatant Bold','style' => 'normal', 'weight' => 'normal', 'variant' => 'normal'],$fontDirectory. '/Blatant-Bold.ttf');
$dompdf->getFontMetrics()->registerFont(['family' => 'Branding SF Light','style' => 'normal', 'weight' => 'normal', 'variant' => 'normal'],$fontDirectory. '/Branding-SF-Light.ttf');
$dompdf->getFontMetrics()->registerFont(['family' => 'Branding SF SemiLight','style' => 'normal', 'weight' => 'normal', 'variant' => 'normal'],$fontDirectory. '/Branding-SF-Semilight.ttf');

$dompdf->loadhtml($html);
// $dompdf->setPaper('legal', 'portrait');
$dompdf->setPaper('letter', 'portrait');


// Render the PDF
$dompdf->render();
// Stream the file directly for download
$dompdf->stream($doc_name, ["Attachment" => false]);
exit;