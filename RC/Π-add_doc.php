<?php
  $page_title = 'Subir Documento';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Π-a-data.php');
  page_require_level(9);
  $all_origin  = find_table_dept('pi_origin','list','ASC',$area);
?>

<?php
    if(isset($_POST['submit'])){
    $req_fields   = array('data-01','data-02');
    validate_fields($req_fields);
    if(empty($errors)){
    $data_01 = remove_junk($db->escape($_POST['data-01'])); //Nombre de Asunto
    $data_02 = remove_junk($db->escape($_POST['data-02'])); //Descripción
    $data_03 = remove_junk($db->escape($_POST['data-03'])); // No. Oficio
    $data_04 = remove_junk($db->escape($_POST['data-04'])); // Titular
    $data_05 = remove_junk($db->escape($_POST['data-05'])); // Nombre Particular
    $data_06 = remove_junk($db->escape($_POST['data-06'])); // Apellido Parterno Particular
    $data_07 = remove_junk($db->escape($_POST['data-07'])); // Apellido Materno Particular
    $data_08 = remove_junk($db->escape($_POST['data-08'])); // Dependencia
    $data_09 = remove_junk($db->escape($_POST['data-09'])); // Limite
    $data_19 = "uploads/docs/gene/I/".$area; //Antes $data_03
    $data_20 = make_date(); //Fecha Antes $data_07
    $record  = encri_d_form(date("dmYgis"));
    $Month   = date('m');
    $Year    = date('Y');
    $turn    = auto_turn_Π();
    $trn     = $turn['data_turn'];
    $nturn   = ($trn+1);//Turno
    $data_id_int    = "SDGRC/".$nturn."/".$Month."/".$Year; //Numero de Oficio Automatico

    $docs = new Docs_Π();
    //$docs->upload_docs_Π_i($_FILES['file_upload'],$data_01,$data_02,$data_03,$data_07,$usdata,$area,$record);
    $docs->upload_docs_Π_i($_FILES['file_upload'],$data_01,$data_02,$data_19,$data_20,$usdata,$area,$record,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09,$data_id_int,$nturn,$Month,$Year);
    if($docs->process_docs_Π_i()){
      $log = log_Π($id_decry,'1',encri_d_form('Se Agrega archivo.'),$usdata,$area,$date,$date,'1',$record);
      $session->msg('s',"Documento agregado exitosamente. ");
      redirect('Π-control_data_requests', false);
    } else {
      $session->msg('d',' Lo siento, registro falló. '.join($docs->errors).' ');
      redirect('Π-add_doc', false);
    }
  } else{
   $session->msg("d", $errors);
    redirect('Π-add_doc',false);
  }
 }

?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<form method="post" action="Π-add_doc" enctype="multipart/form-data" class="clearfix">
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span> <span>Agregar Datos</span></strong>
    <div class="pull-right">

    </div>
    </div>
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
    </table>
    <table class="table">
      <td class="text-center" style="width: 5%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-01">Asunto:</label>
        <input type="text" class="form-control" name="data-01" placeholder="Asunto" title="Asunto del documento (Limite 40 caracteres)." data-toggle="tooltip" maxlength="40" required>
      </td>
      <td class="text-center" style="width: 5%;">
      </td>
      <td class="text-center" style="width: 30%;">
        <label for="data-03">Oficio:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-03" placeholder="No. Oficio" title="Numero de Oficio (Limite 40 caracteres)." data-toggle="tooltip" maxlength="40" required>
      </td>
      <td class="text-center" style="width: 5%;"></td>
    </table> 

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos 2:</th></tr>
    </table>
    <table class="table">
    <td class="text-center" style="width: 10%;">
      <label for="data-04">Titulo:</label>
      <input type="text" class="form-control" name="data-04" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip" required>
      </td>
      <td class="text-center" style="width: 20%;">
        <label for="data-05">Nombre Particular:</label>
        <input type="text" class="form-control" name="data-05" placeholder="Nombre" title="Limite 40 caracteres" data-toggle="tooltip" maxlength="40" required>
      </td>
      <td class="text-center" style="width: 20%;">
        <label for="data-06">Apellido Parterno Particular:</label>
        <input type="text" class="form-control" name="data-06" placeholder="Apellido Paterno" title="Limite 40 caracteres" data-toggle="tooltip" maxlength="40" required>
      </td>
      <td class="text-center" style="width: 20%;">
        <label for="data-07">Apellido Materno Particular:</label>
        <input type="text" class="form-control" name="data-07" placeholder="Apellido Materno" title="Limite 40 caracteres" data-toggle="tooltip" maxlength="40" required>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 20%;"></td>
      <td class="text-center" style="width: 40%;">
        <label for="data-08" class="control-label">Origen</label>
        <select class="form-control" name="data-08" placeholder="Seleccionar" placeholder="Origen del documento" title="Origen a la que pertenece el documento." data-toggle="tooltip" required> <?PHP //required?>
        <option value="">[Seleccionar]</option>
        <option value="0">N/A</option>
        <?php  foreach ($all_origin as $depend): ?>
        <option value="<?php echo (int)$depend['id']?>">
        <?php echo decri_d_form($depend['dep_name'])?></option>
        <?php endforeach; ?>
        </select>
      </td>
      <td class="text-center" style="width: 20%;"></td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 20%;"></td>
      <td class="text-center" style="width: 20%;">
      <label for="data-09" class="control-label">Fecha Limite:</label>
      <input type="date" class="form-control" name="data-09" placeholder="Fecha límite de Atención" title="Fecha límite de Atención" data-toggle="tooltip" min="1800-01-01" max="2050-01-01" autocomplete="off" required>
      </td>
      <td class="text-center" style="width: 20%;"></td>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 1000)</p></th></tr>
      <td class="text-center" style="width: 30%;">
      <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-02" placeholder="Escriba la Descripción" rows="2" cols="120" maxlength="300" title="Descripción." data-toggle="tooltip" required></textarea>
      </td>
      </tr>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Adjuntar archivo escaneado: (Debe ser Documento PDF y menos de 150MB de peso)</th></tr>
    </table>
    <table class="table">
    <td class="text-center" style="width: 20%;"></td>
      <td class="text-center"  style="width: 30%;">
        <div class="form-group"><div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input type="file" name="file_upload" style="display: none;" required></label></span>
            <input type="text" class="form-control" disabled readonly>
        </div>
      </td>
      <td class="text-center" style="width: 20%;"></td>
    </table> 

    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-disk"></span>Guardar</button>
      </td>
    </table>

    </div></div></div></div>
    </form>


<?php include_once('layouts/footer.php'); ?>