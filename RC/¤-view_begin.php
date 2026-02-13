<?php
  $page_title = 'Subir Documento';
  require_once('includes/load.php');
  include_once('layouts/header.php');
    use Dompdf\Dompdf;

  // include_once('ø-a-data.php');
  // $all_origin  = find_table_dept('pi_origin','list','ASC',$area);
  $actos = ["NACIMIENTO","MATRIMONIO","DIVORCIO","DEFUNCION","RECONOCIMIENTO"];
  $doc_id = $_GET['id'];
  
  $data_forum = ¤_view_one_data_by_id($doc_id);

    $select_type = $_GET['select_type'];
  $doc_info = ¤_view_total_data($doc_id);

  $actos = ["","NACIMIENTO","MATRIMONIO","DIVORCIO"];
  $all_dep = ["Seleccionar Dependencia","Por sus Propios Derechos","Patria Potestad","Por Poder","Conyuge Superstite","Presunto Heredero","En representación de","Albecea"];
  $all_ocupacion = ["No Especifica","No trabja","Actividad Agropecuaria","Estudiante","Empleado","Jubilado","Ministro","Profecionista","Otra Actividad"];
  $all_estado_civil = ["No Especifica","Soltero(a)", "Casado(a)", "Divorciado(a)"];

  $output_types = $doc_info[0]['pruebas'];

  $Day            = date('d');
  $Month          = (int)date('m');
  $Year           = date('Y');

  $montday = $meses[$Month];


  $fecha_hoy = $Day.' de '.$montday.' de '.$Year;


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

?>

<?php
if (isset($_POST['submit'])) {

    ?>
    <script>
      console.log("wefquiwehfqweuhfpqweuhf")
    </script>
    <?php

    $data_name_doc        = remove_junk($db->escape($_POST['data-doc-name']));
    $fileUpload     = $_FILES['file_upload'];

    $Day            = date('d');
    $Month          = date('m');
    $Year           = date('Y');

    $dir_i          = "uploads/docs/¤/Data-A"."/".$Year."/".$Month; 
    $new_name       = randString(8).'0';
    $name           = "$new_name.pdf";  // Queremos que se guarde como pdf SIEMPRE 
    $filePath       = "$dir_i/$name";

    $sign           = remove_junk(ucfirst($user['sign_image']));
    $sign           = $sign.'.png';
    $select_type    = 0;

    if (!file_exists($dir_i)) {
      mkdir($dir_i, 0777, true);
    }

    if ($fileUpload['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($fileUpload['name'], PATHINFO_EXTENSION));

        if ($ext === 'pdf') {
            if (move_uploaded_file($fileUpload['tmp_name'], $filePath)) {
                $session->msg('s', "Documento PDF agregado exitosamente.");
            } else {
                $session->msg('d', "Error al subir el documento PDF.");
                    redirect('ø-control_data_requests', false);

                
            }
          ///Si el archvio no es pdf usamos dom pdf para guardarlo
        } elseif (in_array($ext, ['jpg', 'jpeg', 'png'])) {
    $imageData = base64_encode(file_get_contents($fileUpload['tmp_name']));
    $src = 'data:image/' . $ext . ';base64,' . $imageData;
    $html = '<html><body style="text-align:center;">
                <img src="' . $src . '" style="max-width:100%;max-height:100%;" />
             </body></html>';
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    file_put_contents($filePath, $dompdf->output());

    $session->msg('s', "Imagen convertida y guardada como PDF exitosamente.");
    } else {
            $session->msg('d', "Tipo de archivo no soportado. Solo PDF o imágenes.");
                                redirect('ø-control_data_requests', false);

        }

    } else {
        $session->msg('d', "Error al subir el archivo.");
            redirect('ø-control_data_requests', false);
      
    }

    // DB Insert
    global $db;
    $sql = "INSERT INTO rc_jucio_docs(id_juicio, file_path, doc_name, doc_type) VALUES 
    ($doc_id, '{$dir_i}', '{$name}', '{$data_name_doc}');";
    $db->query($sql);

    redirect('ø-control_data_requests', false);
}


?>

<div class="panel-body">
    <div class="row">
        <div id="div1" class="col-md-12">
            <?php echo display_msg($msg); ?>
        </div>
        <div id="div2" class="col-md-12"></div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-format-neutral clearfix">
                <strong><span class="glyphicon-panel glyphicon-list-alt"></span> <span>Agregar Datos</span></strong>
                <div class="pull-right">

                </div>
            </div>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Datos de inicio:</th>
                </tr>
            </table>

            <table class="table">

                <td class="text-center" style="width: 30%;">
                    <label for="data-01" class="control-label">CURP</label>
                    <input value=' <?php print_r($data_forum[0]['curp'])?>' onKeyUp="this.value =
                    this.value.toUpperCase();" type="text" class="form-control" name="data-01" placeholder="CURP"
                    title="CURP" data-toggle="tooltip" maxlength="60" disabled>
                </td>
                <td class="text-center" style="width: 3%;"></td>
                <td class="text-center" style="width: 30%;">
                    <label for="data-02" class="control-label">No. Acta</label>
                    <input value=' <?php print_r($data_forum[0]['acta'])?>' type="text" class="form-control"
                    name="data-02" placeholder="Numero de Acta" title="Numero de acta" data-toggle="tooltip"
                    maxlength="60" disabled>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 30%;">
                    <label for="data-03" class="control-label">Nombre de Persona:</label>
                    <input value=' <?php print_r($data_forum[0]['nom'])?>' onKeyUp="this.value =
                    this.value.toUpperCase();" type="text" class="form-control" name="data-03" placeholder="Nombre
                    separado por un espacio" title="Nombre de la Persona" data-toggle="tooltip" maxlength="500"
                    disabled>
                </td>
                <td class="text-center" style="width: 5%;"></td>
                <td class="text-center" style="width: 30%;">
                    <label for="data-04">Apellido Paterno:</label>
                    <input value=' <?php print_r($data_forum[0]['ap_pat'])?>' onKeyUp="this.value =
                    this.value.toUpperCase();" type="text" class="form-control" name="data-04" placeholder="Apellido
                    Paterno de la Persona" title="Apellido Paterno:" data-toggle="tooltip" maxlength="500" disabled>
                </td>
                <td class="text-center" style="width: 5%;">
                </td>
                <td class="text-center" style="width: 30%;">
                    <label for="data-05">Apellido Materno:</label>
                    <input value=' <?php print_r($data_forum[0]['ap_mat'])?>' onKeyUp="this.value =
                    this.value.toUpperCase();" type="text" class="form-control" name="data-05" placeholder="Apellido
                    Materno de la Persona" title="Apellido Materno:" data-toggle="tooltip" maxlength="60" disabled>
                </td>
                <td class="text-center" style="width: 5%;"></td>

                <table class="table">
                    <td class="text-center" style="width: 3%;"></td>

                    <td class="text-center" style="width: 20%;">
                        <label for="act-ofi" class="control-label">Acto:</label>
                        <select class="form-control" name="data-06" disabled>
                            <option value="">
                                <?php echo $actos[($data_forum[0]['acto'])]?>
                            </option>
                        </select>
                    </td>
                    <td class="text-center" style="width: 3%;"></td>

                </table>
            </table>

                </tbody>

            </table>

        <table class="table">
                <tr>

                    <td class="text-left" style="width: 5%;">
                    </td>

                </tr>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Vista previa de Oficios:</th>
                </tr>
            </table>

            <table class="table">
                <tr>
                    <td class="text-left" style="width: 5%;">
                        <a id="button1" href="¤-view_doc?select_type=1&id=<?php echo $doc_id ?>"
                            class="btn btn-primary svg_helper">
                              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M5.825 22q-.75 0-1.25-.55T4.2 20.175q.425-1.8 1.575-3.225t2.875-2.225q-.8-.725-1.225-1.687T7 11q0-1.35.663-2.5T9.5 6.675q-.25-.375-.375-.8T9 5q0-1.25.875-2.125T12 2t2.125.875T15 5q0 .45-.125.875t-.375.8q1.175.675 1.838 1.825T17 11q0 1.075-.437 2.038t-1.238 1.687q1.725.8 2.875 2.225t1.575 3.225q.175.725-.325 1.275t-1.275.55z"/>
                              </svg>
                            <span class="text">Documento 1</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button2" href="¤-view_doc?select_type=2&id=<?php echo $doc_id ?>"
                            class="btn btn-primary svg_helper">
                              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M7 22q-.825 0-1.412-.587T5 20v-2q0-.575.3-1.037t.8-.738L11 13.75V12l-3.475 1.725q-.3.15-.625.225t-.65.075q-.775 0-1.463-.4t-1.062-1.15q-.35-.675-.3-1.437T3.9 9.625L7 5l-.975-1.45q-.35-.5-.05-1.025t.9-.525H11q3.325 0 5.663 2.325T19 10v10q0 .825-.587 1.413T17 22z"/>
                              </svg>
                            <span class="text">Documento 2</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button3" href="¤-view_doc?select_type=3&id=<?php echo $doc_id ?>"
                            class="btn btn-primary svg_helper">
                              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M13 22v-8.875q0-.5.038-1.012t.412-.863q1.1-1.05 2.513-1.65T19 9q1.65 0 2.825 1.175T23 13v5q0 1.65-1.175 2.825T19 22zm-8 0q-1.65 0-2.825-1.175T1 18v-5q0-1.65 1.175-2.825T5 9t3.088.625t2.537 1.7q.35.35.363.825t.012.975V22zm7-12.125q-.575-.575-1.237-1.05T9.375 8q.35-.3.763-.513T11 7.15V6H8V4h3V1h2v3h3v2h-3v1.125q.475.125.875.35t.75.525q-.725.35-1.388.825T12 9.875"/>
                              </svg>
                            <span class="text">Documento 3</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button4" href="¤-view_doc?select_type=4&id=<?php echo $doc_id ?> "
                            class="btn btn-primary svg_helper">
                              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M3 22v-4q0-.825.588-1.412T5 16h1.3l.55-4H4v-2h16v2h-2.85l.55 4H19q.825 0 1.413.588T21 18v4zM6.45 8.5L5 2q.825.625 1.7 1.175t1.925.55q1 0 1.838-.513T12 2q.7.7 1.538 1.213t1.837.512q1.05 0 1.925-.55T19 2l-1.425 6.5z"/>
                              </svg>
                            <span class="text">Documento 4</span>
                        </a>
                    </td>
                    <td class="text-left" style="width: 5%;">
                        <a id="button4" href="¤-view_doc?select_type=5&id=<?php echo $doc_id ?> "
                            class="btn btn-primary svg_helper">
                              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M3 22v-4q0-.825.588-1.412T5 16h1.3l.55-4H4v-2h16v2h-2.85l.55 4H19q.825 0 1.413.588T21 18v4zM6.45 8.5L5 2q.825.625 1.7 1.175t1.925.55q1 0 1.838-.513T12 2q.7.7 1.538 1.213t1.837.512q1.05 0 1.925-.55T19 2l-1.425 6.5z"/>
                              </svg>
                            <span class="text">Documento 5</span>
                        </a>
                    </td>
                </tr>
            </table>

            <table class="table">
                <td class="text-center" style="width: 40%;"></td>
                <td class="text-center" style="width: 5%;">
                    <a class="btn btn-danger" onclick="history.go(-1);"><span
                            class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                </td>

            </table>

        </div>
    </div>
</div>
</div>


<?php include_once('layouts/footer.php'); ?>