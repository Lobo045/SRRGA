<?php
  $page_title = 'Subir Documento';
  require_once('includes/load.php');
  include_once('layouts/header.php');
    use Dompdf\Dompdf;

  $id = $_GET['id'];
  $doc_info = ♤_get_by_id($id);
  $municipios = lookup_municipios();
  if($doc_info[0]['comment_reg'] != ''){
    $comment_info = ♤_get_by_id_comment($doc_info[0]['comment_reg']);
    $comment_reg = $comment_info[0]['comment'];
  } 

?>

<?php
if (isset($_POST['♤-edit_entry?id='.$id])) {

    $user           = current_user();
    $user_id        = remove_junk(ucfirst($user["id"]));

    $data_00        = remove_junk($db->escape($_POST['data-id']));
    $data_01        = remove_junk($db->escape($_POST['data-date']));
    $data_02        = remove_junk($db->escape($_POST['data-time_start']));
    $data_03        = remove_junk($db->escape($_POST['data-time_end']));
    $data_04        = remove_junk($db->escape($_POST['data-place']));
    $data_05        = remove_junk($db->escape($_POST['data-conv']));
    $data_06        = remove_junk($db->escape($_POST['data-serv']));
    $data_07        = remove_junk($db->escape($_POST['data-voBo']));
    $data_08        = remove_junk($db->escape($_POST['data-comment']));
    $data_81        = remove_junk($db->escape($_POST['data-comment_text']));
    $data_09        = remove_junk($db->escape($_POST['data-mun']));

    if($data_08 != ''){
        ?>
        <script>
          console.log('data_81: <?php echo $data_81 ?>')
        </script>
        <?php
        global $db;
        $sql1 = "UPDATE 11_brig_comment SET comment = '{$data_81}' WHERE id = {$data_08};";
        $db->query($sql1);
          $addToQuerry = '';

    }else{
      if($data_81 != ''){
      global $db;
        $sql2 = "INSERT INTO 11_brig_comment (id_user_reg, comment) VALUES ({$user_id}, '{$data_81}');";
        $db->query($sql2);
        $temp = ♤_get_top_comment_id();
        $top_id = $temp[0]['id'];
        $addToQuerry = "comment_reg = ".$top_id.",";

      }else{
        $addToQuerry = '';
      }
    }

    // DB Insert
    global $db;
    $sql = "UPDATE 11_brig SET date = '{$data_01}', start = '{$data_02}', end = '{$data_03}', place = '{$data_04}', dep_conv = '{$data_05}', service = '{$data_06}', e_vobo = '{$data_07}', $addToQuerry municipio = '{$data_09}' WHERE id = $data_00;";
    $db->query($sql);

    $session->msg('s', "Solicitud editada exitosamente");

    redirect('♤-main_menu', false);
}


?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<form method="post" action="♤-edit_entry?id=<?php echo $id ?>" enctype="multipart/form-data" class="clearfix">
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span> <span>Agregar Datos <?php print_r($doc_info[0]['municipio'])?> </span></strong>
    <div class="pull-right">

    </div>
    </div>


    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de Ingreso:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 30%;">
        <input type="hidden" name="data-id" value="<?php echo $id; ?>">
        <label for="data-02" class="control-label">Fecha Del Registro:</label>
          <input type="date" name="data-date" value="<?php print_r($doc_info[0]['date'])?>" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" title="Fecha del Evento " data-toggle="tooltip" >
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-02" class="control-label">Hora de Inicio:</label>
        <input type="time" name="data-time_start" value="<?php print_r($doc_info[0]['start'])?>" class="form-control text-center" title="Hora de Inicio" data-toggle="tooltip" >
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-01" class="control-label">Hora de Final:</label>
        <input type="time" name="data-time_end" value="<?php print_r($doc_info[0]['end'])?>" class="form-control text-center" title="Hora de Final" data-toggle="tooltip" >
      </td>
    </table>

    <table class="table">
      </td>
      <td class="text-center" style="width: 70%;">
        <label for="data-06" class="control-label"> Lugar:</label>
        <input type="text" class="form-control" value="<?php print_r($doc_info[0]['place'])?>" name="data-place" placeholder="Dirección del Lugar" title="Dirección del Evento" data-toggle="tooltip" maxlength="255" required>
      </td>

          <td class="text-center" style="width: 30%;">
            <label for="data30" class="control-label">Municipio:</label>
            <select onClick='setMunicipios()' id="state" onChange='setMunicipios()' type="number" class="form-control" name="data-mun" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
          <option value="">Seleccionar Municipio</option>
          <?php  foreach ($municipios as $muni): ?>
          <?php if($muni['id'] == $doc_info[0]['municipio']): ?>
          <option value="<?php echo (int)$muni['id'] ?>" selected>
            <script>setMunicipios()</script>
          <?php else: ?>
          <option value="<?php echo (int)$muni['id'] ?>">
          <?php endif ?>
          <?php echo $muni['name'] ?> (<?php echo $muni['id'] ?>)</option>
          <?php endforeach; ?>
          </select>
          </td>
    </table>

    <table class="table">
      </td>
      <td class="text-center" style="width: 2%;"></td>

      <td class="text-center" style="width: 30%;">
        <label for="data-06" class="control-label">Dependencia que Convoca:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" value="<?php print_r($doc_info[0]['dep_conv'])?>" type="text" class="form-control" name="data-conv" placeholder="Nombre de Dependencia" title="" data-toggle="tooltip" maxlength="60" >
      </td>


      <td class="text-center" style="width: 10%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-03">Servicio Solicitado:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" value="<?php print_r($doc_info[0]['service'])?>" type="text" class="form-control" name="data-serv" placeholder="Servicios que se estan solicitando" title="" data-toggle="tooltip" maxlength="500" >
      </td>
      <td class="text-center" style="width: 2%;"></td>
    </table>

    <table class="table">
      </td>
      <td class="text-center" style="width: 10%;"></td>

      <td class="text-center" style="width: 30%;">
        <label for="data-06" class="control-label">Emisor De VoBo:</label>
        <input type="text" class="form-control" name="data-voBo" value="<?php print_r($doc_info[0]['e_vobo'])?>" placeholder="Emisor de VoBo." title="" data-toggle="tooltip" maxlength="60" >
      </td>
      <td class="text-center" style="width: 10%;"></td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;"></td>
            <td class="text-center" style="width: 80%;">
                <label for="act-ofi" class="control-label">Commentarios:</label>
                <textarea
                    onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                    onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                    type="text" placeholder="Sin datos." rows="2" cols="120" maxlength="500"
                    autocomplete="off" name="data-comment_text"><?php print_r($comment_reg)?></textarea>
            </td>
                    <input type="hidden" name="data-comment" value="<?php print_r($doc_info[0]['comment_reg'])?>">

      <td class="text-center" style="width: 10%;"></td>

        <!-- <table class="table">
      <tr><th class="text-center" style="width: 30%;">Adjuntar Oficio Escaneado: (Debe ser Documento PDF y menos de 150MB de peso)</th></tr>
    </table>
    <table class="table">
    <td class="text-center" style="width: 20%;"></td>
      <td class="text-center"  style="width: 30%;">
        <div class="form-group"><div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input type="file" name="file_upload" style="display: none;" required></label></span>
            <input type="text" class="form-control" readonly>
        </div>
      </td>
      <td class="text-center" style="width: 20%;"></td>
    </table>  -->

    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="♤-edit_entry?id=<?php echo $id ?>" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-disk"></span>Generar</button>
      </td>
    </table>



    

    </div></div></div></div>
</form>


<?php include_once('layouts/footer.php'); ?>