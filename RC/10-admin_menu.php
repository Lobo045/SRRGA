<?php defined('SITE_ROOT'); ?>
<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user             = current_user();
  $all_categories   = find_all('categories');
  $all_photo        = find_all('media');
  //$recent_doc     = find_recent_product_added('4');
  $recent_doc       = join_docs_table_recent_Δ();
  $all_tip          = find_all('tip_enc');
  $all_concept      = find_d_type_concept('1');
  // $ofi_active      = find_d_type_ofi();
  $all_depend       = find_all_A_O('d_dependencies','dep_name','ASC');
  $all_typedoc      = find_allactive('d_type_doc');
  $useradd          = $_SESSION["user_id"];
  $usposition       = remove_junk(ucfirst($user['user_carg']));
  $select_type      = $_GET['select'];
  $area             = remove_junk(ucfirst($user['user_dept']));

  $turn = auto_turn_Δ('1');// 1: Subcidio
  $trn = $turn['data_turn'];

  $year_input   = date('Y');
  $year_input_1 = ($year_input-1);
  $year_input_2 = ($year_input-2);
  $year_input_3 = ($year_input-3);
  $year_input_4 = ($year_input-4);

  $ofi_active = Δ_get_active_ofi();
  $ofi_active    = $ofi_active;
  
  // $ofi_active  = ["","DT-PF-55/2025","DT-PF-56/2025","DT-PF-57/2025","DT-PF-58/2025","DT-PF-59/2025","DT-PF-60/2025"];
  // $sql_NameOfi = ["","AUTORIDADES","DIRECCIÓN","DIF","BRIGADAS Y MATRIMONIOS COLECTIVOS","AUSENCIA POR DESAPARICION","SEMEFO"];

?>

<?php
    if(isset($_POST['10-admin_control_total'])){
    $req_fields   = array('data-1','data-2');
    validate_fields($req_fields);
    if(empty($errors)){
    $data_1 = remove_junk($db->escape($_POST['data-1'])); //Nombre de Asunto
    $data_2 = remove_junk($db->escape($_POST['data-2'])); //Descripción
    $data_3 = remove_junk($db->escape($_POST['data-3'])); //Numero Oficio

    $data_5 = remove_junk($db->escape($_POST['data-5'])); //Titulo
    $data_6 = remove_junk($db->escape($_POST['data-6'])); //Nombre
    $data_7 = remove_junk($db->escape($_POST['data-7'])); //Apmat
    $data_8 = remove_junk($db->escape($_POST['data-8'])); //Appat
    $data_10 = '0'; //Fecha de Oficio
    $data_11 = remove_junk($db->escape($_POST['data-11'])); // El o LA

    $data_22_check = remove_junk($db->escape($_POST['data-22'])); // Data Check 1
    if(empty(remove_junk($db->escape($_POST['data-22'])))){
      $data_22 = '1'; // Data Check 1 Opcion particular Obligatorio
    }
    if($data_22_check === '1'){
      $data_22 = remove_junk($db->escape($_POST['data-22'])); // Data Check 1
    }

    if($select_type === '1'){
      $data_4 = remove_junk($db->escape($_POST['data-4'])); //Concepto
      $data_9 = NULL;
      $data_12 = NULL;
      $data_13 = remove_junk($db->escape($_POST['data-13'])); // Mes
      $data_14 = remove_junk($db->escape($_POST['data-14'])); // Año
      $data_15 = NULL; // El o LA Sub
      $data_16 = NULL; // Titulo Sub
      $data_17 = NULL; // Nombre Sub
      $data_18 = NULL; // Apellido Pat Sub
      $data_19 = NULL; // Apellido Mat Sub
      $data_20 = remove_junk($db->escape($_POST['data-20'])); // Cantidad de Subsidios
      $data_21 = NULL; // Dependencias
    }
    if($select_type === '2'){
      $data_4 = remove_junk($db->escape($_POST['data-4'])); //Concepto
      $data_9 = remove_junk($db->escape($_POST['data-9'])); //Puesto del Particular
      $data_12 = remove_junk($db->escape($_POST['data-12']));
      $data_13 = remove_junk($db->escape($_POST['data-13'])); // Mes
      $data_14 = remove_junk($db->escape($_POST['data-14'])); // Año
      $data_15 = remove_junk($db->escape($_POST['data-15'])); // El o LA Sub
      $data_16 = remove_junk($db->escape($_POST['data-16'])); // Titulo Sub
      $data_17 = remove_junk($db->escape($_POST['data-17'])); // Nombre Sub
      $data_18 = remove_junk($db->escape($_POST['data-18'])); // Apellido Pat Sub
      $data_19 = remove_junk($db->escape($_POST['data-19'])); // Apellido Mat Sub
      $data_20 = remove_junk($db->escape($_POST['data-20'])); // Cantidad de Subsidios
      $data_21 = remove_junk($db->escape($_POST['data-21'])); // Dependencias
    }
    if($select_type === '3'){
      $data_4 = '2'; //Concepto
      $data_9 = remove_junk($db->escape($_POST['data-9']));
      $data_12 = remove_junk($db->escape($_POST['data-12']));
      $data_13 = remove_junk($db->escape($_POST['data-13'])); // Mes
      $data_14 = remove_junk($db->escape($_POST['data-14'])); // Año
      $data_15 = remove_junk($db->escape($_POST['data-15'])); // El o LA Sub
      $data_16 = remove_junk($db->escape($_POST['data-16'])); // Titulo Sub
      $data_17 = remove_junk($db->escape($_POST['data-17'])); // Nombre Sub
      $data_18 = remove_junk($db->escape($_POST['data-18'])); // Apellido Pat Sub
      $data_19 = remove_junk($db->escape($_POST['data-19'])); // Apellido Mat Sub
      $data_20 = remove_junk($db->escape($_POST['data-20'])); // Cantidad de Subsidios
      $data_21 = remove_junk($db->escape($_POST['data-21'])); // Dependencias
    }
    if($select_type === '4'){
      $data_4 = '2'; //Concepto
      $data_9 = remove_junk($db->escape($_POST['data-9']));
      $data_12 = remove_junk($db->escape($_POST['data-12']));
      $data_13 = remove_junk($db->escape($_POST['data-13'])); // Mes
      $data_14 = remove_junk($db->escape($_POST['data-14'])); // Año
      $data_15 = NULL; // El o LA Sub
      $data_16 = NULL; // Titulo Sub
      $data_17 = NULL; // Nombre Sub
      $data_18 = NULL; // Apellido Pat Sub
      $data_19 = NULL; // Apellido Mat Sub
      $data_20 = remove_junk($db->escape($_POST['data-20'])); // Cantidad de Subsidios
      $data_21 = '1'; // Dependencias
    }
    if($select_type === '5'){//Matrimonios Colectivos
      $data_4 = '3'; //Concepto
      $data_9 = remove_junk($db->escape($_POST['data-9'])); //Puesto del Particular
      $data_12 = remove_junk($db->escape($_POST['data-12'])); // No Oficio Dependencia
      $data_13 = remove_junk($db->escape($_POST['data-13'])); // Mes
      $data_14 = remove_junk($db->escape($_POST['data-14'])); // Año
      $data_15 = NULL; // El o LA Sub
      $data_16 = NULL; // Titulo Sub
      $data_17 = NULL; // Nombre Sub
      $data_18 = NULL; // Apellido Pat Sub
      $data_19 = NULL; // Apellido Mat Sub
      $data_20 = remove_junk($db->escape($_POST['data-20'])); // Cantidad de Subsidios
      $data_21 = remove_junk($db->escape($_POST['data-21'])); // Dependencias
    }
    if($select_type === '6'){
      $data_4 = remove_junk($db->escape($_POST['data-4'])); //Concepto
      $data_9 = remove_junk($db->escape($_POST['data-9'])); //Puesto del Particular
      $data_12 = NULL; //Oficio dependencia
      $data_13 = remove_junk($db->escape($_POST['data-13'])); // Mes
      $data_14 = remove_junk($db->escape($_POST['data-14'])); // Año
      $data_15 = NULL; // El o LA Sub
      $data_16 = NULL; // Titulo Sub
      $data_17 = NULL; // Nombre Sub
      $data_18 = NULL; // Apellido Pat Sub
      $data_19 = NULL; // Apellido Mat Sub
      $data_20 = remove_junk($db->escape($_POST['data-20'])); // Cantidad de Subsidios
      $data_21 = NULL; // Dependencias
    }
    if($select_type === '7'){
      $data_4 = remove_junk($db->escape($_POST['data-4'])); //Concepto
      $data_9 = remove_junk($db->escape($_POST['data-9'])); //Puesto del Particular
      $data_12 = remove_junk($db->escape($_POST['data-12'])); //No Oficio Dependencia
      $data_13 = remove_junk($db->escape($_POST['data-13'])); // Mes
      $data_14 = remove_junk($db->escape($_POST['data-14'])); // Año
      $data_15 = remove_junk($db->escape($_POST['data-15'])); // El o LA Sub
      $data_16 = remove_junk($db->escape($_POST['data-16'])); // Titulo Sub
      $data_17 = remove_junk($db->escape($_POST['data-17'])); // Nombre Sub
      $data_18 = remove_junk($db->escape($_POST['data-18'])); // Apellido Pat Sub
      $data_19 = remove_junk($db->escape($_POST['data-19'])); // Apellido Mat Sub
      $data_20 = remove_junk($db->escape($_POST['data-20'])); // Cantidad de Subsidios
      $data_21 = remove_junk($db->escape($_POST['data-21'])); // Dependencias
    }
    $data_23 = ($trn+1);//Turno


    $data_24 = NULL; // Cadena-1
    $data_25 = NULL; // Cadena-2


    $m_tdoc         = '1'; //Tipo Docuemnto
    $us_name        = remove_junk($user['name'], $user['ap_pat'],$user['ap_mat']);
    $date           = make_date(); //Fecha
    $date_g         = date_full($date);
    $Month          = date('m');
    $Year           = date('Y');
    $concept_abb    = find_data_incert('d_type_concept',$data_4);//Busqueda para Incertar
    $c_abb          = $concept_abb['con_name_abb'];
    $data_id_int    = "S/".$c_abb."/".$data_23."/".$Year; //Numero de Oficio Automatico
    $new_name       = randString(8).'0'.'.pdf';
    $dir_i          = "uploads/docs/S/Data-i"."/".$Year."/".$Month;
    $dir_A          = "uploads/docs/S/Data-A";
    $name           = "$new_name";

    if (!file_exists($dir_A."/".$Year."/".$Month)) {
    mkdir($dir_A."/".$Year."/".$Month, 0777, true);?>
<script>
console.log("No existe el directriro <?php echo $dir_Anew ?>")
</script>
<?php
    }

    include('libs\generate\Δ-helper_file_1.php');

    global $db;
    $sql  = "INSERT INTO d_cont_pdf (nombre_pdf, select_type, useradd_t, userposition_t, data_id_int, date_ofi, data_4_t, data_9, data_11_f, data_12, data_20, data_us_applicant, data_depende, data_us_sub, data_us_par, date_mouth, date_year, sign, foto1, foto2, foto3, foto4 ";
    $sql .=") VALUES (";
    $sql .=" '{$new_name}', {$select_type}, '{$useradd_t}', '{$userposition_t}', '{$data_id_int}', '{$date_ofi}', '{$data_4_t}', '{$data_9}', '{$data_11_f}', '{$data_12}', {$data_20}, '{$data_us_applicant}', '{$data_depende}', '{$data_us_sub}', '{$data_us_par}', '{$date_mouth}', '{$date_year}','{$sign}','{$nombreImagen_1}','{$nombreImagen_2}','{$nombreImagen_3}', '{$nombreImagen_4}');";
    $db->query($sql);

    $temp = Δ_latest_pdf();
    $idpdf = (int)$temp[0][0];

    $docs = new Docs();
    //$docs->upload_docs_Δ_a($_FILES['file_upload'],$data_1,$date,$usermod);
    $docs->upload_docs_Δ_a($_FILES['file_upload'],$data_id_int,$Month,$Year,$data_1,$data_2,$data_3,$data_4,$data_5,$data_6,$data_7,$data_8,'1',$m_tdoc,$useradd,$date,'1',$dir_i,$name,'application/pdf',$data_9,$select_type,$area,$data_10,$data_11,$data_12,$data_13,$data_14,$data_15,$data_16,$data_17,$data_18,$data_19,$data_20,$data_21,$data_22,$data_23,$dir_A,$data_24,$data_25,$idpdf);
    $docs->process_docs_Δ_a();
    $session->msg('s',"Documento generado");

    $temp = Δ_latest_doc();
    $newDoc = (int)$temp[0][0];
    redirect('Δ-reply_doc?data='.$newDoc,false);
  } else{
   $session->msg("d", $errors);
    redirect('10-admin_control_total',false);
  }
 }

?>

<?php include_once('layouts/header.php'); ?>

<script>
function habilitar1(value) {
    if (value == true) {
        // habilitamos
        document.getElementById("data-u-1").disabled = false;
    } else if (value == false) {
        // deshabilitamos
        document.getElementById("data-u-1").disabled = true;
    }
    if (value == true) {
        // habilitamos
        document.getElementById("data-u-2").disabled = false;
    } else if (value == false) {
        // deshabilitamos
        document.getElementById("data-u-2").disabled = true;
    }
    if (value == true) {
        // habilitamos
        document.getElementById("data-u-3").disabled = false;
    } else if (value == false) {
        // deshabilitamos
        document.getElementById("data-u-3").disabled = true;
    }
    if (value == true) {
        // habilitamos
        document.getElementById("data-u-4").disabled = false;
    } else if (value == false) {
        // deshabilitamos
        document.getElementById("data-u-4").disabled = true;
    }
    if (value == true) {
        // habilitamos
        document.getElementById("data-u-5").disabled = false;
    } else if (value == false) {
        // deshabilitamos
        document.getElementById("data-u-5").disabled = true;
    }
}
</script>

<div class="panel-body">
    <div class="row">
        <div class="col-md-12">
            <?php echo display_msg($msg);?>
        </div>
    </div>
</div>



<?php if(IS_NULL($select_type)): ?>
<div class="panel-body">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-headingop clearfix">
                    <strong>
                        <span class="glyphicon-panel glyphicon-th-list"></span>
                        <span>Folios</span>
                    </strong>
                </div>
                <div class="panel-body">

                    <a href="10-admin_control_total?select_type=0&data30=0&data19=0&start_date=0&end_date=0&help=1"
                        class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span> Ver
                        Folios por fecha</a>
                    <a href="10-admin_control_total?select_type=0&data30=0&data19=0&start_date=0&end_date=0&help=2"
                        class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Ver Folios
                        por rango</a>
                    <a href="10-admin_control_total?select_type=0&data30=0&data19=0&start_date=0&end_date=0&help=4"
                        class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Ver
                        Pagos</a>
                    <a href="10-admin_delete_log" class="btn btn-warning"><span
                            class="glyphicon-btn-xl glyphicon-list-alt"></span>Historial de Borrados</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="panel-body">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-headingop clearfix">
                    <strong>
                        <span class="glyphicon-panel glyphicon-inbox"></span>
                        <span>Remesas</span>
                    </strong>
                </div>
                <div class="panel-body">
                    <a href="10-admin_control_total?select_type=0&data30=0&data19=0&start_date=0&end_date=0&help=3"
                        class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Ver
                        Remesas Entregadas y Restantes</a>
                    <a href="10-control_rem" class="btn btn-primary"><span
                            class="glyphicon-btn-xl glyphicon-search"></span>Buscar Remesas</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>

<form method="post" action="10-admin_control_total?select=<?php echo remove_junk($select_type); ?>"
    enctype="multipart/form-data" class="clearfix">
    <?php if($select_type === '1'): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-format-neutral clearfix">
                    <strong><span class="glyphicon glyphicon-home"></span> <span>Inicio de Solicitud</span></strong>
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
                        <label for="data-1">Asunto:</label>
                        <input type="text" class="form-control" name="data-1" placeholder="asunto"
                            title="Titulo para esta Solicitud (Limite 40 caracteres)." data-toggle="tooltip"
                            maxlength="40" required>
                    </td>
                    <td class="text-center" style="width: 5%;">
                        <div id="result-data-1"></div>
                    </td>

                    <td class="text-center" style="width: 20%;"></td>
                </table>

                <table class="table">
                    <tr>
                        <th class="text-center" style="width: 30%;">
                            <p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p>
                        </th>
                    </tr>
                    <td class="text-center" style="width: 30%;">
                        <textarea
                            onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                            onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                            type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120"
                            maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio."
                            data-toggle="tooltip" required></textarea>
                    </td>
                    </tr>
                </table>

                <table class="table">
                    <tr>
                        <th class="text-center" style="width: 30%;">Adjuntar archivo escaneado: (Debe ser Documento PDF
                            y menos de 150MB de peso)</th>
                    </tr>
                </table>
                <table class="table">
                    <td class="text-center" style="width: 20%;"></td>
                    <td class="text-center" style="width: 30%;">
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-btn"><label class="btn-search btn-primary"><span
                                            class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input
                                            type="file" name="file_upload" style="display: none;"
                                            required></label></span>
                                <input type="text" class="form-control" readonly>
                            </div>
                    </td>
                    <td class="text-center" style="width: 20%;"></td>
                </table>

                <table class="table">
                    <tr>
                        <th class="text-center" style="width: 30%;">Datos de Oficio:</th>
                    </tr>
                </table>

                <table class="table">
                    <td class="text-center" style="width: 10%;">
                        <label for="data-3">No. Subsidio:</label>
                        <!-- <input type="text" class="form-control" name="data-3" placeholder="No." title="Numero de oficio de subsidio." data-toggle="tooltip" required> -->
                        <select class="form-control" name="data-3" placeholder="Seleccionar" max="200" required>
                            <option value="">[Seleccionar]</option>
                            <?php $i = 0; while ($i < count($ofi_active)):?>
                            <option value="<?php echo $ofi_active[$i]["id"] ?>">
                                <?php print_r($ofi_active[$i]["ofi_num"]); ?>
                                <?php echo "[".$ofi_active[$i]["ofi_name"]."]"; 
            $i++?>
                            </option>
                            <?php endwhile; ?>
                            ?>
                        </select>
                    </td>
                    <td class="text-center" style="width: 20%;"></td>
                </table>

                <table class="table">
                    <td class="text-center" style="width: 5%;">
                        <label for="data-20">Cantidad:</label>
                        <input type="text" class="form-control form-number text-center" name="data-20" placeholder="No."
                            title="Cantidad de Subsidios solicitados." data-toggle="tooltip" required>
                    </td>

                    <td class="text-center" style="width: 10%;">
                        <label for="data-4" class="control-label">Concepto:</label>
                        <select class="form-control" name="data-4" placeholder="Seleccionar" max="200" required>
                            <option value="">[Seleccionar]</option>
                            <?php  foreach ($all_concept as $concept): ?>
                            <option value="<?php echo (int)$concept['id'] ?>">
                                <?php echo $concept['con_name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td class="text-center" style="width: 5%;">
                        <label for="data-11" class="control-label">Mes:</label>
                        <select class="form-control" name="data-13" placeholder="Seleccionar"
                            title="Correspondiente al Mes del Oficio" data-toggle="tooltip" required>
                            <option value="">[Seleccionar]</option>
                            <option value="1">[01] - Enero</option>
                            <option value="2">[02] - Febrero</option>
                            <option value="3">[03] - Marzo</option>
                            <option value="4">[04] - Abril</option>
                            <option value="5">[05] - Mayo</option>
                            <option value="6">[06] - Junio</option>
                            <option value="7">[07] - Julio</option>
                            <option value="8">[08] - Agosto</option>
                            <option value="9">[09] - Septiembre</option>
                            <option value="10">[10] - Octubre</option>
                            <option value="11">[11] - Noviembre</option>
                            <option value="12">[12] - Diciembre</option>
                        </select>
                    </td>

                    <td class="text-center" style="width: 5%;">
                        <label for="data-11" class="control-label">Año:</label>
                        <select class="form-control" name="data-14" placeholder="Seleccionar"
                            title="Correspondiente al Año del Oficio" data-toggle="tooltip" required>
                            <option value="">[Seleccionar]</option>
                            <option value="<?php echo $year_input_4 ?>"><?php echo $year_input_4 ?></option>
                            <option value="<?php echo $year_input_3 ?>"><?php echo $year_input_3 ?></option>
                            <option value="<?php echo $year_input_2 ?>"><?php echo $year_input_2 ?></option>
                            <option value="<?php echo $year_input_1 ?>"><?php echo $year_input_1 ?></option>
                            <option value="<?php echo $year_input ?>"><?php echo $year_input ?></option>
                        </select>
                    </td>
                </table>

                <table class="table">
                    <td class="text-center" style="width: 5%;">
                        <label for="data-11" class="control-label">Por:</label>
                        <select class="form-control" name="data-11" placeholder="Seleccionar"
                            title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required>
                            <option value="">[Seleccionar]</option>
                            <option value="1">El (Hombre)</option>
                            <option value="2">La (Mujer)</option>
                        </select>
                    </td>
                    <td class="text-center" style="width: 5%;">
                        <label for="data-5">Titulo:</label>
                        <input type="text" class="form-control" name="data-5" placeholder="Ejemplo: Lic./C./Ing."
                            title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”"
                            data-toggle="tooltip" required>
                    </td>
                    <td class="text-center" style="width: 10%;">
                        <label for="data-6">Nombre del Particular:</label>
                        <input type="text" class="form-control" name="data-6" placeholder="Nombre:" required>
                    </td>
                    <td class="text-center" style="width: 10%;">
                        <label for="data-7">Apellido Paterno:</label>
                        <input type="text" class="form-control" name="data-7" placeholder="Apellido Paterno" required>
                    </td>
                    <td class="text-center" style="width: 10%;">
                        <label for="data-8">Apellido Materno:</label>
                        <input type="text" class="form-control" name="data-8" placeholder="Apellido Materno" required>
                    </td>
                </table>

                <table class="table">
                    <td class="text-center" style="width: 40%;"></td>
                    <td class="text-center" style="width: 5%;">
                        <a class="btn btn-danger" onclick="history.go(-1);"><span
                                class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                    </td>
                    <td class="text-center" style="width: 5%;">
                        <button type="submit" name="10-admin_control_total" class="btn btn-accept"
                            <?php //id="waside" onclick="button_add(true)"?>><span
                                class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
                    </td>
                </table>

            </div>
        </div>
    </div>
    </div>
</form>
<?php endif;?>

<?php if($select_type === '2'): ?>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-format-neutral clearfix">
                <strong><span class="glyphicon glyphicon-home"></span> <span>Inicio de Solicitud</span></strong>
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
                    <label for="data-1">Asunto:</label>
                    <input type="text" class="form-control" name="data-1" placeholder="asunto"
                        title="Titulo para esta Solicitud (Limite 40 Letras)." data-toggle="tooltip" maxlength="40"
                        required>
                </td>
                <td class="text-center" style="width: 20%;"></td>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">
                        <p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p>
                    </th>
                </tr>
                <td class="text-center" style="width: 30%;">
                    <textarea
                        onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                        onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                        type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120"
                        maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio."
                        data-toggle="tooltip" required></textarea>
                </td>
                </tr>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Adjuntar archivo escaneado: (Debe ser Documento PDF y
                        menos de 150MB de peso)</th>
                </tr>
            </table>
            <table class="table">
                <td class="text-center" style="width: 20%;"></td>
                <td class="text-center" style="width: 30%;">
                    <div class="form-group">
                        <div class="input-group">
                            <span class="input-group-btn"><label class="btn-search btn-primary"><span
                                        class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input
                                        type="file" name="file_upload" style="display: none;" required></label></span>
                            <input type="text" class="form-control" readonly>
                        </div>
                </td>
                <td class="text-center" style="width: 20%;"></td>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Datos de Oficio:</th>
                </tr>
            </table>

            <table class="table">
                <td class="text-center" style="width: 10%;">
                    <label for="data-3">No. Subsidio:</label>
                    <!-- <input type="text" class="form-control" name="data-3" placeholder="No." title="Numero de oficio de subsidio." data-toggle="tooltip" required> -->
                    <select class="form-control" name="data-3" placeholder="Seleccionar" max="200" required>
                        <option value="">[Seleccionar]</option>
                        <?php $i = 0; while ($i < count($ofi_active)):?>
                        <option value="<?php echo $ofi_active[$i]["id"] ?>">
                            <?php print_r($ofi_active[$i]["ofi_num"]); ?>
                            <?php echo "[".$ofi_active[$i]["ofi_name"]."]"; 
            $i++?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </td>
                <td class="text-center" style="width: 20%;"></td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 5%;">
                    <label for="data-12">No Oficio Dependencia:</label>
                    <input type="text" class="form-control" name="data-12" placeholder="No."
                        title="Identificador o Numero proporcionado por la dependencia que solicita."
                        data-toggle="tooltip" required>
                </td>
                <td class="text-center" style="width: 1%;">
                    <label for="data-20">Cantidad:</label>
                    <input type="text" class="form-control form-number text-center" name="data-20" placeholder="No."
                        title="Cantidad de Subsidios solicitados." data-toggle="tooltip" required>
                </td>

                <td class="text-center" style="width: 10%;">
                    <label for="data-4" class="control-label">Concepto:</label>
                    <select class="form-control" name="data-4" placeholder="Seleccionar" max="200" required>
                        <option value="">[Seleccionar]</option>
                        <?php  foreach ($all_concept as $concept): ?>
                        <option value="<?php echo (int)$concept['id'] ?>">
                            <?php echo $concept['con_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Mes:</label>
                    <select class="form-control" name="data-13" placeholder="Seleccionar"
                        title="Correspondiente al Mes del Oficio" data-toggle="tooltip" required>
                        <option value="">[Seleccionar]</option>
                        <option value="1">[01] - Enero</option>
                        <option value="2">[02] - Febrero</option>
                        <option value="3">[03] - Marzo</option>
                        <option value="4">[04] - Abril</option>
                        <option value="5">[05] - Mayo</option>
                        <option value="6">[06] - Junio</option>
                        <option value="7">[07] - Julio</option>
                        <option value="8">[08] - Agosto</option>
                        <option value="9">[09] - Septiembre</option>
                        <option value="10">[10] - Octubre</option>
                        <option value="11">[11] - Noviembre</option>
                        <option value="12">[12] - Diciembre</option>
                    </select>
                </td>

                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Año:</label>
                    <select class="form-control" name="data-14" placeholder="Seleccionar"
                        title="Correspondiente al Año del Oficio" data-toggle="tooltip" required>
                        <option value="">[Seleccionar]</option>
                        <option value="<?php echo $year_input_4 ?>"><?php echo $year_input_4 ?></option>
                        <option value="<?php echo $year_input_3 ?>"><?php echo $year_input_3 ?></option>
                        <option value="<?php echo $year_input_2 ?>"><?php echo $year_input_2 ?></option>
                        <option value="<?php echo $year_input_1 ?>"><?php echo $year_input_1 ?></option>
                        <option value="<?php echo $year_input ?>"><?php echo $year_input ?></option>
                    </select>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Por:</label>
                    <select class="form-control" name="data-11" placeholder="Seleccionar"
                        title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required>
                        <option value="">[Seleccionar]</option>
                        <option value="1">El (Hombre)</option>
                        <option value="2">La (Mujer)</option>
                    </select>
                </td>
                <td class="text-center" style="width: 5%;">
                    <label for="data-5">Titulo:</label>
                    <input type="text" class="form-control" name="data-5" placeholder="Ejemplo: Lic./C./Ing."
                        title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”"
                        data-toggle="tooltip" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-6">Nombre del Particular:</label>
                    <input type="text" class="form-control" name="data-6" placeholder="Nombre:" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-7">Apellido Paterno:</label>
                    <input type="text" class="form-control" name="data-7" placeholder="Apellido Paterno" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-8">Apellido Materno:</label>
                    <input type="text" class="form-control" name="data-8" placeholder="Apellido Materno" required>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 20%;">
                    <label for="data-9">Puesto Particular:</label>
                    <input type="text" class="form-control" name="data-9" placeholder="Puesto" maxlength="150"
                        title="Titulo o Puesto del particular que presenta la solicitud (Limite 150 Letras)."
                        data-toggle="tooltip" required>
                </td>

                <td class="text-center" style="width: 40%;">
                    <label for="data-21" class="control-label">Dependencia:</label>
                    <select class="form-control" name="data-21" placeholder="Seleccionar" max="200" required>
                        <?PHP //required?>
                        <option value="">[Seleccionar]</option>
                        <?php  foreach ($all_depend as $depend): ?>
                        <option value="<?php echo (int)$depend['id'] ?>">
                            <?php echo $depend['dep_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </table>


            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Datos Usuario Subsidiado:</th>
                </tr>
            </table>

            <table class="table table-striped">
                <td class="text-center" style="width: 5%;">
                    <label for="data-22" class="control-label">Habilite si hay 1 Usuario Subsidiado:</u></label>
                    <input onchange="habilitar1(this.checked);"
                        title="Si cuenta con mas subsidios en la misma peticion no habilite esta opcion"
                        data-toggle="tooltip" type="checkbox" id="check" name="data-22" value='1'>
                </td>
                <td class="text-center" style="width: 5%;">
                    <label for="data-15" class="control-label">Por:</label>
                    <select class="form-control" id="data-u-1" name="data-15" placeholder="Seleccionar"
                        title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required disabled>
                        <option value="">[Seleccionar]</option>
                        <option value="1">El (Hombre)</option>
                        <option value="2">La (Mujer)</option>
                    </select>
                </td>
                <td class="text-center" style="width: 5%;">
                    <label for="data-16">Titulo:</label>
                    <input type="text" class="form-control" id="data-u-2" name="data-16"
                        placeholder="Ejemplo: Lic./C./Ing."
                        title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”"
                        data-toggle="tooltip" required disabled>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-17">Nombre del Particular:</label>
                    <input type="text" class="form-control" id="data-u-3" name="data-17" placeholder="Nombre:" required
                        disabled>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-18">Apellido Paterno:</label>
                    <input type="text" class="form-control" id="data-u-4" name="data-18" placeholder="Apellido Paterno"
                        required disabled>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-19">Apellido Materno:</label>
                    <input type="text" class="form-control" id="data-u-5" name="data-19" placeholder="Apellido Materno"
                        required disabled>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 40%;"></td>
                <td class="text-center" style="width: 5%;">
                    <a class="btn btn-danger" onclick="history.go(-1);"><span
                            class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                </td>
                <td class="text-center" style="width: 5%;">
                    <button type="submit" name="10-admin_control_total" class="btn btn-accept"
                        <?php //id="waside" onclick="button_add(true)"?>><span
                            class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
                </td>
            </table>
        </div>
    </div>
</div>
</div>
</form>
<?php endif;?>

<?php if($select_type === '3'): ?>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-format-neutral clearfix">
                <strong><span class="glyphicon glyphicon-bell"></span> <span>Solicitud por defunción SARS-CoV-2
                        (COVID-19)</span></strong>
                <div class="pull-right">

                </div>
            </div>
            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Datos de inicio:</th>
                </tr>
            </table>
            <table class="table">
                <td class="text-center" style="width: 10%;">
                    <label for="data-1">Asunto:</label>
                    <input type="text" class="form-control" name="data-1" placeholder="asunto"
                        title="Titulo para esta Solicitud (Limite 40 Letras)." data-toggle="tooltip" maxlength="40"
                        required>
                </td>
                <td class="text-center" style="width: 10%;"></td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-4">Concepto:</label>
                    <p class="form-view">Inscripcion de Defuncion</p>
                </td>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">
                        <p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p>
                    </th>
                </tr>
                <td class="text-center" style="width: 30%;">
                    <textarea
                        onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                        onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                        type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120"
                        maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio."
                        data-toggle="tooltip" required></textarea>
                </td>
                </tr>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Adjuntar archivo escaneado: (Debe ser Documento PDF y
                        menos de 150MB de peso)</th>
                </tr>
            </table>
            <table class="table">
                <td class="text-center" style="width: 20%;"></td>
                <td class="text-center" style="width: 30%;">
                    <div class="form-group">
                        <div class="input-group">
                            <span class="input-group-btn"><label class="btn-search btn-primary"><span
                                        class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input
                                        type="file" name="file_upload" style="display: none;" required></label></span>
                            <input type="text" class="form-control" readonly>
                        </div>
                </td>
                <td class="text-center" style="width: 20%;"></td>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Datos de Oficio:</th>
                </tr>
            </table>

            <table class="table">
                <td class="text-center" style="width: 10%;">
                    <label for="data-3">No. Subsidio:</label>
                    <!-- <input type="text" class="form-control" name="data-3" placeholder="No." title="Numero de oficio de subsidio." data-toggle="tooltip" required> -->
                    <select class="form-control" name="data-3" placeholder="Seleccionar" max="200" required>
                        <option value="">[Seleccionar]</option>
                        <?php $i = 0; while ($i < count($ofi_active)):?>
                        <option value="<?php echo $ofi_active[$i]["id"] ?>">
                            <?php print_r($ofi_active[$i]["ofi_num"]); ?>
                            <?php echo "[".$ofi_active[$i]["ofi_name"]."]"; 
            $i++?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </td>
                <td class="text-center" style="width: 20%;"></td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 10%;">
                    <label for="data-12">No Oficio Dependencia:</label>
                    <input type="text" class="form-control" name="data-12" placeholder="No."
                        title="Identificador o Numero proporcionado por la dependencia que solicita."
                        data-toggle="tooltip" required>
                </td>
                <td class="text-center" style="width: 5%;">
                    <label for="data-20">Cantidad:</label>
                    <input type="text" class="form-control form-number" name="data-20" placeholder="No."
                        title="Cantidad de Subsidios solicitados." data-toggle="tooltip" required>
                </td>

                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Mes:</label>
                    <select class="form-control" name="data-13" placeholder="Seleccionar"
                        title="Correspondiente al Mes del Oficio" data-toggle="tooltip" required>
                        <option value="">[Seleccionar]</option>
                        <option value="1">[01] - Enero</option>
                        <option value="2">[02] - Febrero</option>
                        <option value="3">[03] - Marzo</option>
                        <option value="4">[04] - Abril</option>
                        <option value="5">[05] - Mayo</option>
                        <option value="6">[06] - Junio</option>
                        <option value="7">[07] - Julio</option>
                        <option value="8">[08] - Agosto</option>
                        <option value="9">[09] - Septiembre</option>
                        <option value="10">[10] - Octubre</option>
                        <option value="11">[11] - Noviembre</option>
                        <option value="12">[12] - Diciembre</option>
                    </select>
                </td>

                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Año:</label>
                    <select class="form-control" name="data-14" placeholder="Seleccionar"
                        title="Correspondiente al Año del Oficio" data-toggle="tooltip" required>
                        <option value="">[Seleccionar]</option>
                        <option value="<?php echo $year_input_4 ?>"><?php echo $year_input_4 ?></option>
                        <option value="<?php echo $year_input_3 ?>"><?php echo $year_input_3 ?></option>
                        <option value="<?php echo $year_input_2 ?>"><?php echo $year_input_2 ?></option>
                        <option value="<?php echo $year_input_1 ?>"><?php echo $year_input_1 ?></option>
                        <option value="<?php echo $year_input ?>"><?php echo $year_input ?></option>
                    </select>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Por:</label>
                    <select class="form-control" name="data-11" placeholder="Seleccionar"
                        title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required>
                        <option value="">[Seleccionar]</option>
                        <option value="1">El (Hombre)</option>
                        <option value="2">La (Mujer)</option>
                    </select>
                </td>
                <td class="text-center" style="width: 5%;">
                    <label for="data-5">Titulo:</label>
                    <input type="text" class="form-control" name="data-5" placeholder="Ejemplo: Lic./C./Ing."
                        title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”"
                        data-toggle="tooltip" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-6">Nombre del Particular:</label>
                    <input type="text" class="form-control" name="data-6" placeholder="Nombre:" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-7">Apellido Paterno:</label>
                    <input type="text" class="form-control" name="data-7" placeholder="Apellido Paterno" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-8">Apellido Materno:</label>
                    <input type="text" class="form-control" name="data-8" placeholder="Apellido Materno" required>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 20%;">
                    <label for="data-9">Puesto Particular:</label>
                    <input type="text" class="form-control" name="data-9" placeholder="Puesto" maxlength="150"
                        title="Titulo o Puesto del particular que presenta la solicitud (Limite 150 Letras)."
                        data-toggle="tooltip" required>
                </td>

                <td class="text-center" style="width: 40%;">
                    <label for="data-21" class="control-label">Dependencia:</label>
                    <select class="form-control" name="data-21" placeholder="Seleccionar" max="200" required>
                        <?PHP //required?>
                        <option value="">[Seleccionar]</option>
                        <?php  foreach ($all_depend as $depend): ?>
                        <option value="<?php echo (int)$depend['id'] ?>">
                            <?php echo $depend['dep_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </table>


            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Datos Usuario:</th>
                </tr>
            </table>

            <table class="table table-striped">
                <td class="text-center" style="width: 5%;">
                    <label for="data-22" class="control-label">Habilite si hay 1 Usuario Subsidiado:</u></label>
                    <input onchange="habilitar1(this.checked);"
                        title="Si cuenta con mas subsidios en la misma peticion no habilite esta opcion"
                        data-toggle="tooltip" type="checkbox" id="check" name="data-22" value='1'>
                </td>
                <td class="text-center" style="width: 5%;">
                    <label for="data-15" class="control-label">Por:</label>
                    <select class="form-control" id="data-u-1" name="data-15" placeholder="Seleccionar"
                        title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required disabled>
                        <option value="">[Seleccionar]</option>
                        <option value="1">El (Hombre)</option>
                        <option value="2">La (Mujer)</option>
                    </select>
                </td>
                <td class="text-center" style="width: 5%;">
                    <label for="data-16">Titulo:</label>
                    <input type="text" class="form-control" id="data-u-2" name="data-16"
                        placeholder="Ejemplo: Lic./C./Ing."
                        title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”"
                        data-toggle="tooltip" required disabled>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-17">Nombre del Particular:</label>
                    <input type="text" class="form-control" id="data-u-3" name="data-17" placeholder="Nombre:" required
                        disabled>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-18">Apellido Paterno:</label>
                    <input type="text" class="form-control" id="data-u-4" name="data-18" placeholder="Apellido Paterno"
                        required disabled>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-19">Apellido Materno:</label>
                    <input type="text" class="form-control" id="data-u-5" name="data-19" placeholder="Apellido Materno"
                        required disabled>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 40%;"></td>
                <td class="text-center" style="width: 5%;">
                    <a class="btn btn-danger" onclick="history.go(-1);"><span
                            class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                </td>
                <td class="text-center" style="width: 5%;">
                    <button type="submit" name="10-admin_control_total" class="btn btn-accept"
                        <?php //id="waside" onclick="button_add(true)"?>><span
                            class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
                </td>
            </table>
        </div>
    </div>
</div>
</div>
</form>
<?php endif;?>

<?php if($select_type === '4'): ?>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-format-neutral clearfix">
                <strong><span class="glyphicon glyphicon-bell"></span> <span>Solicitud subsidio modulos</span></strong>
                <div class="pull-right">

                </div>
            </div>
            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Datos de inicio:</th>
                </tr>
            </table>
            <table class="table">
                <td class="text-center" style="width: 10%;">
                    <label for="data-1">Asunto:</label>
                    <input type="text" class="form-control" name="data-1" placeholder="asunto"
                        title="Titulo para esta Solicitud (Limite 40 Letras)." data-toggle="tooltip" maxlength="40"
                        required>
                </td>
                <td class="text-center" style="width: 10%;"></td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-4">Concepto:</label>
                    <p class="form-view">Inscripcion de Defuncion</p>
                </td>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">
                        <p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p>
                    </th>
                </tr>
                <td class="text-center" style="width: 30%;">
                    <textarea
                        onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                        onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                        type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120"
                        maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio."
                        data-toggle="tooltip" required></textarea>
                </td>
                </tr>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Adjuntar archivo escaneado: (Debe ser Documento PDF y
                        menos de 150MB de peso)</th>
                </tr>
            </table>
            <table class="table">
                <td class="text-center" style="width: 20%;"></td>
                <td class="text-center" style="width: 30%;">
                    <div class="form-group">
                        <div class="input-group">
                            <span class="input-group-btn"><label class="btn-search btn-primary"><span
                                        class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input
                                        type="file" name="file_upload" style="display: none;" required></label></span>
                            <input type="text" class="form-control" readonly>
                        </div>
                </td>
                <td class="text-center" style="width: 20%;"></td>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Datos de Oficio:</th>
                </tr>
            </table>

            <table class="table">
                <td class="text-center" style="width: 10%;">
                    <label for="data-3">No. Subsidio:</label>
                    <!-- <input type="text" class="form-control" name="data-3" placeholder="No." title="Numero de oficio de subsidio." data-toggle="tooltip" required> -->
                    <select class="form-control" name="data-3" placeholder="Seleccionar" max="200" required>
                        <option value="">[Seleccionar]</option>
                        <?php $i = 0; while ($i < count($ofi_active)):?>
                        <option value="<?php echo $ofi_active[$i]["id"] ?>">
                            <?php print_r($ofi_active[$i]["ofi_num"]) ?>
                            <?php echo "[".$ofi_active[$i]["ofi_name"]."]"; 
            $i++?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </td>
                <td class="text-center" style="width: 20%;"></td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 5%;">
                    <label for="data-20">Cantidad:</label>
                    <input type="text" class="form-control form-number" name="data-20" placeholder="No."
                        title="Cantidad de Subsidios solicitados." data-toggle="tooltip" required>
                </td>

                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Mes:</label>
                    <select class="form-control" name="data-13" placeholder="Seleccionar"
                        title="Correspondiente al Mes del Oficio" data-toggle="tooltip" required>
                        <option value="">[Seleccionar]</option>
                        <option value="1">[01] - Enero</option>
                        <option value="2">[02] - Febrero</option>
                        <option value="3">[03] - Marzo</option>
                        <option value="4">[04] - Abril</option>
                        <option value="5">[05] - Mayo</option>
                        <option value="6">[06] - Junio</option>
                        <option value="7">[07] - Julio</option>
                        <option value="8">[08] - Agosto</option>
                        <option value="9">[09] - Septiembre</option>
                        <option value="10">[10] - Octubre</option>
                        <option value="11">[11] - Noviembre</option>
                        <option value="12">[12] - Diciembre</option>
                    </select>
                </td>

                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Año:</label>
                    <select class="form-control" name="data-14" placeholder="Seleccionar"
                        title="Correspondiente al Año del Oficio" data-toggle="tooltip" required>
                        <option value="">[Seleccionar]</option>
                        <option value="<?php echo $year_input_4 ?>"><?php echo $year_input_4 ?></option>
                        <option value="<?php echo $year_input_3 ?>"><?php echo $year_input_3 ?></option>
                        <option value="<?php echo $year_input_2 ?>"><?php echo $year_input_2 ?></option>
                        <option value="<?php echo $year_input_1 ?>"><?php echo $year_input_1 ?></option>
                        <option value="<?php echo $year_input ?>"><?php echo $year_input ?></option>
                    </select>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Por:</label>
                    <select class="form-control" name="data-11" placeholder="Seleccionar"
                        title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required>
                        <option value="">[Seleccionar]</option>
                        <option value="1">El (Hombre)</option>
                        <option value="2">La (Mujer)</option>
                    </select>
                </td>
                <td class="text-center" style="width: 5%;">
                    <label for="data-5">Titulo:</label>
                    <input type="text" class="form-control" name="data-5" placeholder="Ejemplo: Lic./C./Ing."
                        title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”"
                        data-toggle="tooltip" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-6">Nombre del Particular:</label>
                    <input type="text" class="form-control" name="data-6" placeholder="Nombre:" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-7">Apellido Paterno:</label>
                    <input type="text" class="form-control" name="data-7" placeholder="Apellido Paterno" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-8">Apellido Materno:</label>
                    <input type="text" class="form-control" name="data-8" placeholder="Apellido Materno" required>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 10%;">
                    <label for="data-9">Puesto del Solicitante:</label>
                    <input type="text" class="form-control" name="data-9" placeholder="Puesto" maxlength="150"
                        title="Puesto del particular que presenta la solicitud Ejemplo: 'Oficial 10° del Registro Civil' (Limite 150 Letras)."
                        data-toggle="tooltip" value="Titular en la Oficialia" required>
                </td>

                <td class="text-center" style="width: 10%;">
                    <label class="control-label">Dependencia:</label>
                    <p class="form-view">Dirección General del Registro Civil en el Estado de Nuevo León</p>
                </td>

                <td class="text-center" style="width: 10%;">
                    <label for="data-12">No Oficio entregado</label>
                    <input type="text" class="form-control" name="data-12" placeholder="No."
                        title="Identificador o Numero proporcionado por el Solicitante." data-toggle="tooltip" required>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 40%;"></td>
                <td class="text-center" style="width: 5%;">
                    <a class="btn btn-danger" onclick="history.go(-1);"><span
                            class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                </td>
                <td class="text-center" style="width: 5%;">
                    <button type="submit" name="10-admin_control_total" class="btn btn-accept"
                        <?php //id="waside" onclick="button_add(true)"?>><span
                            class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
                </td>
            </table>
        </div>
    </div>
</div>
</div>
</form>
<?php endif;?>

<?php if($select_type === '5'): ?>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-format-neutral clearfix">
                <strong><span class="glyphicon glyphicon-home"></span> <span>Matrimonios Colectivos</span></strong>
                <div class="pull-right">

                </div>
            </div>
            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Datos de inicio:</th>
                </tr>
            </table>
            <table class="table">
                <td class="text-center" style="width: 10%;">
                    <label for="data-1">Asunto:</label>
                    <input type="text" class="form-control" name="data-1" placeholder="asunto"
                        title="Titulo para esta Solicitud (Limite 40 Letras)." data-toggle="tooltip" maxlength="40"
                        required>
                </td>
                <td class="text-center" style="width: 10%;"></td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-4">Concepto:</label>
                    <p class="form-view">Inscripcion de Matrimonio</p>
                </td>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">
                        <p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p>
                    </th>
                </tr>
                <td class="text-center" style="width: 30%;">
                    <textarea
                        onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                        onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                        type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120"
                        maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio."
                        data-toggle="tooltip" required></textarea>
                </td>
                </tr>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Adjuntar archivo escaneado: (Debe ser Documento PDF y
                        menos de 150MB de peso)</th>
                </tr>
            </table>
            <table class="table">
                <td class="text-center" style="width: 20%;"></td>
                <td class="text-center" style="width: 30%;">
                    <div class="form-group">
                        <div class="input-group">
                            <span class="input-group-btn"><label class="btn-search btn-primary"><span
                                        class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input
                                        type="file" name="file_upload" style="display: none;" required></label></span>
                            <input type="text" class="form-control" readonly>
                        </div>
                </td>
                <td class="text-center" style="width: 20%;"></td>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Datos de Oficio:</th>
                </tr>
            </table>

            <table class="table">
                <td class="text-center" style="width: 10%;">
                    <label for="data-3">No. Subsidio:</label>
                    <!-- <input type="text" class="form-control" name="data-3" placeholder="No." title="Numero de oficio de subsidio." data-toggle="tooltip" required> -->
                    <select class="form-control" name="data-3" placeholder="Seleccionar" max="200" required>
                        <option value="">[Seleccionar]</option>
                        <?php $i = 0; while ($i < count($ofi_active)):?>
                        <option value="<?php echo $ofi_active[$i]["id"] ?>">
                            <?php print_r($ofi_active[$i]["ofi_num"]); ?>
                            <?php echo "[".$ofi_active[$i]["ofi_name"]."]"; 
            $i++?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </td>
                <td class="text-center" style="width: 20%;"></td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 5%;">
                    <label for="data-12">No Oficio Dependencia:</label>
                    <input type="text" class="form-control" name="data-12" placeholder="No."
                        title="Identificador o Numero proporcionado por la dependencia que solicita."
                        data-toggle="tooltip" required>
                </td>
                <td class="text-center" style="width: 1%;">
                    <label for="data-20">Cantidad:</label>
                    <input type="text" class="form-control form-number text-center" name="data-20" placeholder="No."
                        title="Cantidad de Subsidios solicitados." data-toggle="tooltip" required>
                </td>

                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Mes:</label>
                    <select class="form-control" name="data-13" placeholder="Seleccionar"
                        title="Correspondiente al Mes del Oficio" data-toggle="tooltip" required>
                        <option value="">[Seleccionar]</option>
                        <option value="1">[01] - Enero</option>
                        <option value="2">[02] - Febrero</option>
                        <option value="3">[03] - Marzo</option>
                        <option value="4">[04] - Abril</option>
                        <option value="5">[05] - Mayo</option>
                        <option value="6">[06] - Junio</option>
                        <option value="7">[07] - Julio</option>
                        <option value="8">[08] - Agosto</option>
                        <option value="9">[09] - Septiembre</option>
                        <option value="10">[10] - Octubre</option>
                        <option value="11">[11] - Noviembre</option>
                        <option value="12">[12] - Diciembre</option>
                    </select>
                </td>

                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Año:</label>
                    <select class="form-control" name="data-14" placeholder="Seleccionar"
                        title="Correspondiente al Año del Oficio" data-toggle="tooltip" required>
                        <option value="">[Seleccionar]</option>
                        <option value="<?php echo $year_input_4 ?>"><?php echo $year_input_4 ?></option>
                        <option value="<?php echo $year_input_3 ?>"><?php echo $year_input_3 ?></option>
                        <option value="<?php echo $year_input_2 ?>"><?php echo $year_input_2 ?></option>
                        <option value="<?php echo $year_input_1 ?>"><?php echo $year_input_1 ?></option>
                        <option value="<?php echo $year_input ?>"><?php echo $year_input ?></option>
                    </select>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Por:</label>
                    <select class="form-control" name="data-11" placeholder="Seleccionar"
                        title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required>
                        <option value="">[Seleccionar]</option>
                        <option value="1">El (Hombre)</option>
                        <option value="2">La (Mujer)</option>
                    </select>
                </td>
                <td class="text-center" style="width: 5%;">
                    <label for="data-5">Titulo:</label>
                    <input type="text" class="form-control" name="data-5" placeholder="Ejemplo: Lic./C./Ing."
                        title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”"
                        data-toggle="tooltip" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-6">Nombre del Particular:</label>
                    <input type="text" class="form-control" name="data-6" placeholder="Nombre:" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-7">Apellido Paterno:</label>
                    <input type="text" class="form-control" name="data-7" placeholder="Apellido Paterno" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-8">Apellido Materno:</label>
                    <input type="text" class="form-control" name="data-8" placeholder="Apellido Materno" required>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 20%;">
                    <label for="data-9">Puesto Particular:</label>
                    <input type="text" class="form-control" name="data-9" placeholder="Puesto" maxlength="150"
                        title="Titulo o Puesto del particular que presenta la solicitud (Limite 150 Letras)."
                        data-toggle="tooltip" required>
                </td>

                <td class="text-center" style="width: 40%;">
                    <label for="data-21" class="control-label">Dependencia:</label>
                    <select class="form-control" name="data-21" placeholder="Seleccionar" max="200" required>
                        <?PHP //required?>
                        <option value="">[Seleccionar]</option>
                        <?php  foreach ($all_depend as $depend): ?>
                        <option value="<?php echo (int)$depend['id'] ?>">
                            <?php echo $depend['dep_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 40%;"></td>
                <td class="text-center" style="width: 5%;">
                    <a class="btn btn-danger" onclick="history.go(-1);"><span
                            class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                </td>
                <td class="text-center" style="width: 5%;">
                    <button type="submit" name="10-admin_control_total" class="btn btn-accept"
                        <?php //id="waside" onclick="button_add(true)"?>><span
                            class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
                </td>
            </table>
        </div>
    </div>
</div>
</div>
</form>
<?php endif;?>

<?php if($select_type === '6'): ?>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-format-neutral clearfix">
                <strong><span class="glyphicon glyphicon-home"></span> <span>Subsidio Organizacion
                        Particular</span></strong>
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
                    <label for="data-1">Asunto:</label>
                    <input type="text" class="form-control" name="data-1" placeholder="asunto"
                        title="Titulo para esta Solicitud (Limite 40 Letras)." data-toggle="tooltip" maxlength="40"
                        required>
                </td>
                <td class="text-center" style="width: 20%;"></td>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">
                        <p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p>
                    </th>
                </tr>
                <td class="text-center" style="width: 30%;">
                    <textarea
                        onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                        onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                        type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120"
                        maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio."
                        data-toggle="tooltip" required></textarea>
                </td>
                </tr>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Adjuntar archivo escaneado: (Debe ser Documento PDF y
                        menos de 150MB de peso)</th>
                </tr>
            </table>
            <table class="table">
                <td class="text-center" style="width: 20%;"></td>
                <td class="text-center" style="width: 30%;">
                    <div class="form-group">
                        <div class="input-group">
                            <span class="input-group-btn"><label class="btn-search btn-primary"><span
                                        class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input
                                        type="file" name="file_upload" style="display: none;" required></label></span>
                            <input type="text" class="form-control" readonly>
                        </div>
                </td>
                <td class="text-center" style="width: 20%;"></td>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Datos de Oficio:</th>
                </tr>
            </table>

            <table class="table">
                <td class="text-center" style="width: 10%;">
                    <label for="data-3">No. Subsidio:</label>
                    <!-- <input type="text" class="form-control" name="data-3" placeholder="No." title="Numero de oficio de subsidio." data-toggle="tooltip" required> -->
                    <select class="form-control" name="data-3" placeholder="Seleccionar" max="200" required>
                        <option value="">[Seleccionar]</option>
                        <?php $i = 0; while ($i < count($ofi_active)):?>
                        <option value="<?php echo $ofi_active[$i]["id"] ?>">
                            <?php print_r($ofi_active[$i]["ofi_num"]); ?>
                            <?php echo "[".$ofi_active[$i]["ofi_name"]."]"; 
            $i++?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </td>
                <td class="text-center" style="width: 20%;"></td>
            </table>

            <table class="table">
                <?php //No Oficio Dependencia (data-12) ?>
                <td class="text-center" style="width: 1%;">
                    <label for="data-20">Cantidad:</label>
                    <input type="text" class="form-control form-number text-center" name="data-20" placeholder="No."
                        title="Cantidad de Subsidios solicitados." data-toggle="tooltip" required>
                </td>

                <td class="text-center" style="width: 10%;">
                    <label for="data-4" class="control-label">Concepto:</label>
                    <select class="form-control" name="data-4" placeholder="Seleccionar" max="200" required>
                        <option value="">[Seleccionar]</option>
                        <?php  foreach ($all_concept as $concept): ?>
                        <option value="<?php echo (int)$concept['id'] ?>">
                            <?php echo $concept['con_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Mes:</label>
                    <select class="form-control" name="data-13" placeholder="Seleccionar"
                        title="Correspondiente al Mes del Oficio" data-toggle="tooltip" required>
                        <option value="">[Seleccionar]</option>
                        <option value="1">[01] - Enero</option>
                        <option value="2">[02] - Febrero</option>
                        <option value="3">[03] - Marzo</option>
                        <option value="4">[04] - Abril</option>
                        <option value="5">[05] - Mayo</option>
                        <option value="6">[06] - Junio</option>
                        <option value="7">[07] - Julio</option>
                        <option value="8">[08] - Agosto</option>
                        <option value="9">[09] - Septiembre</option>
                        <option value="10">[10] - Octubre</option>
                        <option value="11">[11] - Noviembre</option>
                        <option value="12">[12] - Diciembre</option>
                    </select>
                </td>

                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Año:</label>
                    <select class="form-control" name="data-14" placeholder="Seleccionar"
                        title="Correspondiente al Año del Oficio" data-toggle="tooltip" required>
                        <option value="">[Seleccionar]</option>
                        <option value="<?php echo $year_input_4 ?>"><?php echo $year_input_4 ?></option>
                        <option value="<?php echo $year_input_3 ?>"><?php echo $year_input_3 ?></option>
                        <option value="<?php echo $year_input_2 ?>"><?php echo $year_input_2 ?></option>
                        <option value="<?php echo $year_input_1 ?>"><?php echo $year_input_1 ?></option>
                        <option value="<?php echo $year_input ?>"><?php echo $year_input ?></option>
                    </select>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Por:</label>
                    <select class="form-control" name="data-11" placeholder="Seleccionar"
                        title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required>
                        <option value="">[Seleccionar]</option>
                        <option value="1">El (Hombre)</option>
                        <option value="2">La (Mujer)</option>
                    </select>
                </td>
                <td class="text-center" style="width: 5%;">
                    <label for="data-5">Titulo:</label>
                    <input type="text" class="form-control" name="data-5" placeholder="Ejemplo: Lic./C./Ing."
                        title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”"
                        data-toggle="tooltip" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-6">Nombre del Particular :</label>
                    <input type="text" class="form-control" name="data-6" placeholder="Nombre:" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-7">Apellido Paterno:</label>
                    <input type="text" class="form-control" name="data-7" placeholder="Apellido Paterno" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-8">Apellido Materno:</label>
                    <input type="text" class="form-control" name="data-8" placeholder="Apellido Materno" required>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 20%;">
                    <label for="data-9">Puesto Organizacion Particular:</label>
                    <input type="text" class="form-control" name="data-9" placeholder="Puesto" maxlength="150"
                        title="Titulo o Puesto del particular que presenta la solicitud (Limite 150 Letras)."
                        data-toggle="tooltip" required>
                </td>
                <?php //Dependencia (data-21) ?>
            </table>


            <?php //Habilita (data-22) ?>
            <?php //Por El o ella (data-15) ?>
            <?php //Titulo: (data-16) ?>

            <?php //Nombre: (data-17) ?>
            <?php //Apellido: (data-18) ?>
            <?php //Materno: (data-19) ?>

            <?php //<table class="table">
        //<td class="text-center" style="width: 20%;"></td>
          //<td class="text-center" style="width: 20%;">
          //<p class="form-view">
            //<label for="data-10" class="control-label">Mostrar fecha en oficio?:</u></label>
           // <br>
            //<input type="radio" name="data-10" value="1" required>Si
            //<br>
            //<input type="radio" name="data-10" value="0" >No
        //</p>
        //</td>
        //<td class="text-center" style="width: 20%;"></td>
    //</table>?>

            <table class="table">
                <td class="text-center" style="width: 40%;"></td>
                <td class="text-center" style="width: 5%;">
                    <a class="btn btn-danger" onclick="history.go(-1);"><span
                            class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                </td>
                <td class="text-center" style="width: 5%;">
                    <button type="submit" name="10-admin_control_total" class="btn btn-accept"
                        <?php //id="waside" onclick="button_add(true)"?>><span
                            class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
                </td>
            </table>
        </div>
    </div>
</div>
</div>
</form>
<?php endif;?>

<?php if($select_type === '7'): ?>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-format-neutral clearfix">
                <strong><span class="glyphicon glyphicon-home"></span> <span>Inicio de Solicitud</span></strong>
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
                    <label for="data-1">Asunto:</label>
                    <input type="text" class="form-control" name="data-1" placeholder="asunto"
                        title="Titulo para esta Solicitud (Limite 40 Letras)." data-toggle="tooltip" maxlength="40"
                        required>
                </td>
                <td class="text-center" style="width: 20%;"></td>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">
                        <p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p>
                    </th>
                </tr>
                <td class="text-center" style="width: 30%;">
                    <textarea
                        onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                        onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                        type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120"
                        maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio."
                        data-toggle="tooltip" required></textarea>
                </td>
                </tr>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Adjuntar archivo escaneado: (Debe ser Documento PDF y
                        menos de 150MB de peso)</th>
                </tr>
            </table>
            <table class="table">
                <td class="text-center" style="width: 20%;"></td>
                <td class="text-center" style="width: 30%;">
                    <div class="form-group">
                        <div class="input-group">
                            <span class="input-group-btn"><label class="btn-search btn-primary"><span
                                        class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input
                                        type="file" name="file_upload" style="display: none;" required></label></span>
                            <input type="text" class="form-control" readonly>
                        </div>
                </td>
                <td class="text-center" style="width: 20%;"></td>
            </table>

            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Datos de Oficio:</th>
                </tr>
            </table>

            <table class="table">
                <td class="text-center" style="width: 10%;">
                    <label for="data-3">No. Subsidio:</label>
                    <!-- <input type="text" class="form-control" name="data-3" placeholder="No." title="Numero de oficio de subsidio." data-toggle="tooltip" required> -->
                    <select class="form-control" name="data-3" placeholder="Seleccionar" max="200" required>
                        <option value="">[Seleccionar]</option>
                        <?php $i = 0; while ($i < count($ofi_active)):?>
                        <option value="<?php echo $ofi_active[$i]["id"] ?>">
                            <?php print_r($ofi_active[$i]["ofi_num"]); ?>
                            <?php echo "[".$ofi_active[$i]["ofi_name"]."]"; 
            $i++?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </td>
                <td class="text-center" style="width: 20%;"></td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 5%;">
                    <label for="data-12">No Oficio Dependencia:</label>
                    <input type="text" class="form-control" name="data-12" placeholder="No."
                        title="Identificador o Numero proporcionado por la dependencia que solicita."
                        data-toggle="tooltip" required>
                </td>
                <td class="text-center" style="width: 1%;">
                    <label for="data-20">Cantidad:</label>
                    <input type="text" class="form-control form-number text-center" name="data-20" placeholder="No."
                        title="Cantidad de Subsidios solicitados." data-toggle="tooltip" required>
                </td>

                <td class="text-center" style="width: 10%;">
                    <label for="data-4" class="control-label">Concepto:</label>
                    <select class="form-control" name="data-4" placeholder="Seleccionar" max="200" required>
                        <option value="">[Seleccionar]</option>
                        <option value="27"> Inscripción de acta de defunción</option>
                    </select>
                </td>
                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Mes:</label>
                    <select class="form-control" name="data-13" placeholder="Seleccionar"
                        title="Correspondiente al Mes del Oficio" data-toggle="tooltip" required>
                        <option value="">[Seleccionar]</option>
                        <option value="1">[01] - Enero</option>
                        <option value="2">[02] - Febrero</option>
                        <option value="3">[03] - Marzo</option>
                        <option value="4">[04] - Abril</option>
                        <option value="5">[05] - Mayo</option>
                        <option value="6">[06] - Junio</option>
                        <option value="7">[07] - Julio</option>
                        <option value="8">[08] - Agosto</option>
                        <option value="9">[09] - Septiembre</option>
                        <option value="10">[10] - Octubre</option>
                        <option value="11">[11] - Noviembre</option>
                        <option value="12">[12] - Diciembre</option>
                    </select>
                </td>

                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Año:</label>
                    <select class="form-control" name="data-14" placeholder="Seleccionar"
                        title="Correspondiente al Año del Oficio" data-toggle="tooltip" required>
                        <option value="">[Seleccionar]</option>
                        <option value="<?php echo $year_input_4 ?>"><?php echo $year_input_4 ?></option>
                        <option value="<?php echo $year_input_3 ?>"><?php echo $year_input_3 ?></option>
                        <option value="<?php echo $year_input_2 ?>"><?php echo $year_input_2 ?></option>
                        <option value="<?php echo $year_input_1 ?>"><?php echo $year_input_1 ?></option>
                        <option value="<?php echo $year_input ?>"><?php echo $year_input ?></option>
                    </select>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 5%;">
                    <label for="data-11" class="control-label">Por:</label>
                    <select class="form-control" name="data-11" placeholder="Seleccionar"
                        title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required>
                        <option value="">[Seleccionar]</option>
                        <option value="1">El (Hombre)</option>
                        <option value="2">La (Mujer)</option>
                    </select>
                </td>
                <td class="text-center" style="width: 5%;">
                    <label for="data-5">Titulo:</label>
                    <input type="text" class="form-control" name="data-5" placeholder="Ejemplo: Lic./C./Ing."
                        title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”"
                        data-toggle="tooltip" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-6">Nombre del Particular:</label>
                    <input type="text" class="form-control" name="data-6" placeholder="Nombre:" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-7">Apellido Paterno:</label>
                    <input type="text" class="form-control" name="data-7" placeholder="Apellido Paterno" required>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-8">Apellido Materno:</label>
                    <input type="text" class="form-control" name="data-8" placeholder="Apellido Materno" required>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 20%;">
                    <label for="data-9">Puesto Particular:</label>
                    <input type="text" class="form-control" name="data-9" placeholder="Puesto" maxlength="150"
                        title="Titulo o Puesto del particular que presenta la solicitud (Limite 150 Letras)."
                        data-toggle="tooltip" required>
                </td>

                <td class="text-center" style="width: 40%;">
                    <label for="data-21" class="control-label">Dependencia:</label>
                    <select class="form-control" name="data-21" placeholder="Seleccionar" max="200" required>
                        <?PHP //required?>
                        <option value="">[Seleccionar]</option>
                        <?php  foreach ($all_depend as $depend): ?>
                        <option value="<?php echo (int)$depend['id'] ?>">
                            <?php echo $depend['dep_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </table>


            <table class="table">
                <tr>
                    <th class="text-center" style="width: 30%;">Datos Usuario Subsidiado:</th>
                </tr>
            </table>

            <table class="table table-striped">
                <td class="text-center" style="width: 5%;">
                    <label for="data-22" class="control-label">Habilite si hay 1 Usuario Subsidiado:</u></label>
                    <input onchange="habilitar1(this.checked);"
                        title="Si cuenta con mas subsidios en la misma peticion no habilite esta opcion"
                        data-toggle="tooltip" type="checkbox" id="check" name="data-22" value='1'>
                </td>
                <td class="text-center" style="width: 5%;">
                    <label for="data-15" class="control-label">Por:</label>
                    <select class="form-control" id="data-u-1" name="data-15" placeholder="Seleccionar"
                        title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required disabled>
                        <option value="">[Seleccionar]</option>
                        <option value="1">El (Hombre)</option>
                        <option value="2">La (Mujer)</option>
                    </select>
                </td>
                <td class="text-center" style="width: 5%;">
                    <label for="data-16">Titulo:</label>
                    <input type="text" class="form-control" id="data-u-2" name="data-16"
                        placeholder="Ejemplo: Lic./C./Ing."
                        title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”"
                        data-toggle="tooltip" required disabled>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-17">Nombre del Particular:</label>
                    <input type="text" class="form-control" id="data-u-3" name="data-17" placeholder="Nombre:" required
                        disabled>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-18">Apellido Paterno:</label>
                    <input type="text" class="form-control" id="data-u-4" name="data-18" placeholder="Apellido Paterno"
                        required disabled>
                </td>
                <td class="text-center" style="width: 10%;">
                    <label for="data-19">Apellido Materno:</label>
                    <input type="text" class="form-control" id="data-u-5" name="data-19" placeholder="Apellido Materno"
                        required disabled>
                </td>
            </table>

            <table class="table">
                <td class="text-center" style="width: 40%;"></td>
                <td class="text-center" style="width: 5%;">
                    <a class="btn btn-danger" onclick="history.go(-1);"><span
                            class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                </td>
                <td class="text-center" style="width: 5%;">
                    <button type="submit" name="10-admin_control_total" class="btn btn-accept"
                        <?php //id="waside" onclick="button_add(true)"?>><span
                            class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
                </td>
            </table>
        </div>
    </div>
</div>
</div>
</form>
<?php endif;?>


<?php include_once('layouts/footer.php'); ?>