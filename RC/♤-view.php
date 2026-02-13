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

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

    <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span> <span>Agregar Datos</span></strong>
    <div class="pull-right">
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
    </div>
    </div>


    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de Ingreso:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 30%;">
        <label for="data-02" class="control-label">Fecha Del Registro:</label>
          <input type="text" name="data-date" value="<?php print_r($doc_info[0]['date'])?>" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" title="Fecha del Evento " data-toggle="tooltip" disabled>
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-02" class="control-label">Hora de Inicio:</label>
        <input type="time" name="data-time_start" value="<?php print_r($doc_info[0]['start'])?>" class="form-control text-center" title="Hora de Inicio" data-toggle="tooltip" disabled>
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-01" class="control-label">Hora de Final:</label>
        <input type="time" name="data-time_end" value="<?php print_r($doc_info[0]['end'])?>" class="form-control text-center" title="Hora de Final" data-toggle="tooltip" disabled>
      </td>
    </table>

    <table class="table">
      </td>
      <td class="text-center" style="width: 70%;">
        <label for="data-06" class="control-label"> Lugar:</label>
        <input type="text" class="form-control" value="<?php print_r($doc_info[0]['place'])?>" name="data-place" placeholder="Dirección del Lugar" title="Dirección del Evento" data-toggle="tooltip" maxlength="255" disabled>
      </td>

          <td class="text-center" style="width: 30%;">
            <label for="data30" class="control-label">Municipio:</label>
            <select onClick='setMunicipios()' id="state" onChange='setMunicipios()' type="number" class="form-control" name="data30" placeholder="Seleccionar Municipio" max="200" autocomplete="off" disabled>
          <option value="">Seleccionar Municipio</option>
          <?php  foreach ($municipios as $muni): ?>
          <?php if($muni['id'] === $doc_info[0]['municipio']): ?>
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
        <input onKeyUp="this.value = this.value.toUpperCase();" value="<?php print_r($doc_info[0]['dep_conv'])?>" type="text" class="form-control" name="data-conv" placeholder="Nombre de Dependencia" title="" data-toggle="tooltip" maxlength="60" disabled>
      </td>


      <td class="text-center" style="width: 10%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-03">Servicio Solicitado:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" value="<?php print_r($doc_info[0]['service'])?>" type="text" class="form-control" name="data-serv" placeholder="Servicios que se estan solicitando" title="" data-toggle="tooltip" maxlength="500" disabled>
      </td>
      <td class="text-center" style="width: 2%;"></td>
    </table>

    <table class="table">
      </td>
      <td class="text-center" style="width: 10%;"></td>

      <td class="text-center" style="width: 30%;">
        <label for="data-06" class="control-label">Emisor De VoBo:</label>
        <input type="text" class="form-control" name="data-voBo" value="<?php print_r($doc_info[0]['e_vobo'])?>" placeholder="Emisor de VoBo." title="" data-toggle="tooltip" maxlength="60" disabled>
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
                    autocomplete="off" name="data-comment" disabled><?php echo $comment_reg ?></textarea>
            </td>
      <td class="text-center" style="width: 10%;"></td>

      <?php if($doc_info[0]['time_type'] === '10'):
        $doc_info_ans = ♤_get_by_id_ans($id);

        if($doc_info_ans[0]['comment_ans'] != ''){
          $comment_info_1 = ♤_get_by_id_comment($doc_info_ans[0]['comment_ans']);
          $comment_ans = $comment_info_1[0]['comment'];
        }
        ?>

        <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos De Brigada:</th></tr>
    </table>

    <table class="table">

      <td class="text-center" style="width: 40%;">
          <input type="hidden" name="data-id_og" value="<?php echo $id; ?>">   

          <label for="act-ofi" class="control-label">Numero de Folios que se Llevaron:</label>
          <textarea
              onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
              onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
              type="text" placeholder="Sin datos." rows="5" cols="120" maxlength="500"
              autocomplete="off" name="data-fol_take" disabled><?php print_r($doc_info_ans[0]['total_fol'])?></textarea>
      </td>
            <td class="text-center" style="width: 10%;"></td>

            <td class="text-center" style="width: 40%;">
                <label for="data-per_take" class="control-label">Personas que Asistieron:</label>
                <textarea
                    onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                    onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                    type="text" placeholder="Sin datos." rows="5" cols="120" maxlength="500"
                    autocomplete="off" name="data-per_take" disabled><?php print_r($doc_info_ans[0]['total_per'])?></textarea>
            </td>
    </table>

    <table class="table">


      <td class="text-center" style="width: 40%;">
        <label for="data-06" class="control-label">No. De folios que se utilizaron:</label>
        <input type="text" class="form-control" value="<?php print_r($doc_info_ans[0]['no_fol'])?>" name="data-fol_num" placeholder="Numero de personas que asisten" title="Asunto" data-toggle="tooltip" maxlength="50" disabled>
      </td>
      <td class="text-center" style="width: 10%;">      </td>

      <td class="text-center" style="width: 40%;">
        <label for="data-06" class="control-label">No. Personas que Asisten:</label>
        <input type="text" class="form-control" value="<?php print_r($doc_info_ans[0]['no_per'])?>" name="data-per_num" placeholder="Numero de personas que asisten" title="Asunto" data-toggle="tooltip" maxlength="50" disabled>
      </td>
    </table>
    <table class="table">
      <td class="text-center" style="width: 10%;"></td>
            <td class="text-center" style="width: 80%;">
                <label for="act-ofi" class="control-label">Commentarios:</label>
                <textarea
                    onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                    onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;"
                    type="text" placeholder="Sin datos." rows="2" cols="120" maxlength="500"
                    autocomplete="off" name="data-comment" disabled><?php echo $comment_ans ?></textarea>
            </td>
      <td class="text-center" style="width: 10%;"></td>

    </table>

      <?php endif;?>
      
      <div class="panel-heading">
        <strong><span class="glyphicon glyphicon-link"></span><span>Oficio subido</span></strong>
      </div>
      <div class="panel-body">
        <div class="pdf-view-div">
            <embed src= "<?php echo remove_junk($doc_info[0]['file_path_reg']);?>/<?php echo remove_junk($docs_view['file_name_i']);?>">
        </div>
      </div>
  </div></div></div></div>
    

<?php include_once('layouts/footer.php'); ?>