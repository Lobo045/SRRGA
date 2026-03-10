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
      $comp_redaccion = '<p style="text-align: left;"><span style="font-size: 13px;">de '.$doc_comp[0]['edad_prom1'].' años de edad de Nacionalidad '.$doc_comp[0]['nacio_prom1'].' de Estado Civil '.$all_estado_civil[$doc_comp[0]['ecvil_prom1']].' de profesión u oficio '.$all_ocupacion[$doc_comp[0]['prof_prom1']].' y con el domicilio en '.$doc_comp[0]["domi_prom1"].' con el debido respeto comparezco y expongo:</span></p>';
  }else{
    $is_moreThanOne = TRUE;
      $comp_redaccion = '<p style="text-align: left;"><span style="font-size: 13px;">de '.$doc_comp[0]['edad_prom1'].' y '.$doc_comp[0]['edad_prom2'].' años de edad respectivamente de Nacionalidad '.$doc_comp[0]['nacio_prom1'].' y '.$doc_comp[0]['nacio_prom2'].' 
                          respectivamente de Estado Civil '.$all_estado_civil[$doc_comp[0]['ecvil_prom1']].' y '.$all_estado_civil[$doc_comp[0]['ecvil_prom2']].' respectivamente de profesión u oficio '.$all_ocupacion[$doc_comp[0]['prof_prom1']].' y '.$all_ocupacion[$doc_comp[0]['prof_prom2']].' respectivamente y con el domicilio en '.$doc_comp[0]["domi_prom1"].' y '.$doc_comp[0]["domi_prom2"].' 
                          respectivamente con el debido respeto comparezco y expongo:</span></p>';
  }
  $comp_answer = $doc_info[0]['promueve'];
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

$temp_fecha = substr($doc_info[0]['last_move'],0,10);
$fechaArray = explode("-", $temp_fecha);

$doc_year = $fechaArray[0];
$doc_month = (int)$fechaArray[1];
$doc_day = $fechaArray[2];

$doc_montday = $meses[$doc_month];

$doc_fecha_hoy = $doc_day.' de '.$doc_montday.' de '.$doc_year;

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


//User id reg
$uc = ¤_lookup_user_by_id($doc_info[0]['id_user_reg']);
$uc_name = "{$uc[0][0]} {$uc[0][1]} {$uc[0][2]} {$uc[0][3]}";

$textarea_content = htmlspecialchars($doc_info[0]['wrong']);

$line_breaks_count = substr_count($textarea_content, "\n");


if (trim($textarea_content) === '') {
    $total_lines = 0;
} else {
    $total_lines = count(explode("\n", $textarea_content)); 
}

//Codigo de "debe decir"
$doc_correciones = ¤_get_correcion($doc_id);
$lenght = count($doc_correciones);
$total_lines = $lenght;
for ($i = 0; $i < $lenght; $i++){
    $wrong .= $doc_correciones[$i]['tipo']." ".$doc_correciones[$i]['quedo']." ".$doc_correciones[$i]['error'];
    $e_wrong .= $doc_correciones[$i]['tipo']." ".$doc_correciones[$i]['quedo']." ".$doc_correciones[$i]['error']." ".$doc_correciones[$i]['decir']." ".$doc_correciones[$i]['correcion'].'. ';
    $correcion .= $doc_correciones[$i]['tipo']." ".$doc_correciones[$i]['decir']." ".$doc_correciones[$i]['correcion'];
    $e_correcion .= $doc_correciones[$i]['tipo']." ".$doc_correciones[$i]['decir']." ".$doc_correciones[$i]['correcion']." ".$doc_correciones[$i]['quedo']." ".$doc_correciones[$i]['error'].". ";
    $debe_decir .= $doc_correciones[$i]['correcion'];

    if($i === $lenght-1){
    }else{
        $wrong .= "\n";
        $correcion .= "\n";
        $debe_decir .= "\n";
    }
};

$count = $lenght;

$decir = explode("\n", $debe_decir);

$debe = explode("\n", $wrong);

$palabras = '';
foreach ($debe as $palabra){
 $palabras .= "<li>{$palabra}</li>";
};

$palabras_1 = '';
foreach ($wrong as $palabra){
 $palabras_1 .= "<li>{$palabra}</li>";
};

$doc_name = $uc[0]['username'].$doc_info[0]['id'].$doc;

  if($doc === '1'){
      include ('docs\na\¤-View_helper_total_1.php');
      $style = $style;
      $html = $html;
  }elseif($doc === '2'){
      include ('docs\na\¤-View_helper_total_2.php');
      $style = $style;
      $html = $html;
  }elseif($doc === '3'){
      include ('docs\na\¤-View_helper_total_3.php');
      $style = $style;
      $html = $html;
  }elseif($doc === '4'){
      include ('docs\na\¤-View_helper_total_4.php');
      $style = $style;
      $html = $html;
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