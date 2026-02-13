<?php  defined('SITE_ROOT'); ?>
<script type="text/javascript" src="libs/js/qrious.js"></script>
<?php
  $page_title = 'Vista de datos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $data_id          = $_GET['data'];
  $id_decry         = spec_cha_d($data_id);
  $doc_sub_reply    = find_by_id('g_table',(int)$id_decry);
  if(!$doc_sub_reply){
    $session->msg("d","No se encuentran los datos solicitados.");
    redirect('g-control_data_local');
  }
  include_once('g-a-data.php');
?>

<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
  <div class="row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<div class="row">
<div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-level-up"></span>
      <span>Datos boleta</span>
    </strong>
    <div class="pull-right">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
    </div>
    </div>
    <form method="post" action="g-generate_doc?data=<?php echo $id_decry?>" class="clearfix">
    <table class="table">
      <tr>
        <th class="text-center" style="width: 2%;">Datos recibidos:</th>
      </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label>Identificador:</label>
          <p class="form-view"><?php echo $data_01?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label>Fecha de Ingreso:</label>
          <p class="form-view"><?php echo read_date($data_21)?></p>
        </td>

        <td class="text-center" style="width: 10%;">
          <label>Fecha de Validacion:</label>
          <p class="form-view"><?php echo read_date($data__fetch_v)?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label>Tipo:</label>
          <p class="form-view"><?php if($data_t_00 === '0')  {echo 'Normal';} if(is_null($data_t_00))  {echo 'Normal';} elseif($data_t_00 === '1'){echo 'Traslado';}?></p>
        </td>
      </tr>
      </table>

      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Datos del difunto:</th>
        </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label>El Cuerpo sera:</label>
          <p class="form-view"><?php echo $data_04?></p>
        </td>
        <td class="text-center" style="width: 20%;">
          <label>Nombre del Finado:</label>
          <p class="form-view"><?php echo $data_05?> <?php echo $data_06?> <?php echo $data_07?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label>Estado Civil:</label>
          <p class="form-view"><?php echo $data_08?></p>
        </td>
      </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
   
        <td class="text-center" style="width: 10%;">
          <label>Fecha Finado:</label>
          <p class="form-view"><?php echo date("d/m/Y", strtotime($data_09));?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label>Certificado:</label>
          <p class="form-view"><?php echo $data_10?></p>
        </td>
      </tr>
      </table>

      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Datos de Destino:</th>
        </tr>
      </table>

      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 20%;">
            <label>Funeraria:</label>
            <p class="form-view"><?php echo $data_22?></p>
          </td>
          <td class="text-center" style="width: 20%;">
            <label>Destino de <?php if($data_04 === 'Inhumado')  {echo 'Inhumación';} elseif($data_04 === 'Cremado'){echo 'Cremación';}?></label>
            <p class="form-view"><?php if($data_04 === 'Inhumado')  {echo $data_23;} elseif($data_04 === 'Cremado'){echo $data_24;}?></p>
          </td>
        </tr>
      </table>

      <?php if($data_t_00 === '1'):?>
      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Traslado:</th>
        </tr>
      </table>

      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <label>Fecha Registro:</label>
            <p class="form-view"><?php echo date("d/m/Y", strtotime($data_t_01));?></p>
          </td>
          <td class="text-center" style="width: 10%;">
            <label>Oficialia No.:</label>
            <p class="form-view"><?php echo $data_t_02?></p>
          </td>
          <td class="text-center" style="width: 10%;">
            <label>Libro No.:</label>
            <p class="form-view"><?php echo $data_t_03?></p>
          </td>
          <td class="text-center" style="width: 10%;">
            <label>Acta No.:</label>
            <p class="form-view"><?php echo $data_t_04?></p>
          </td>
        </tr>
      </table>
      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <label>Entidad Federativa:</label>
            <p class="form-view"><?php echo $data_t_07?></p>
          </td>
          <td class="text-center" style="width: 10%;">
            <label>Municipio o Delegación:</label>
            <p class="form-view"><?php echo $data_t_06?></p>
          </td>
          <td class="text-center" style="width: 10%;">
            <label>Localidad:</label>
            <p class="form-view"><?php echo $data_t_05?></p>
          </td>
        </tr>
      </table>
      <?php endif ?>

      <table class="table">
      <tr>
        <th class="text-center" style="width: 2%;">Datos de la persona que presenta:</th>
      </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label>Nombre que Presenta:</label>
          <p class="form-view"><?php echo $data_12?> <?php echo $data_13?> <?php echo $data_14?></p>
        </td>
        <?php if($vista === 'No'): //Oculto?>
        <td class="text-center" style="width: 10%;">
          <label>Teléfono:</label>
          <p class="form-view"><?php echo $data_15?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label>Correo:</label>
          <p class="form-view"><?php echo $data_03?></p>
        </td>
        <?php endif;?>
      </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
        </td>
        <td class="text-center" style="width: 10%;">
          <label>Parentesco:</label>
          <p class="form-view"><?php echo $data_19?></p>
        </td>
        <td class="text-center" style="width: 10%;">
        </td>
      </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
        </td>
        <td class="text-center" style="width: 10%;">
          <label>Folio:</label>
          <p class="form-view"><?php echo $data_20?></p>
        </td>
        <td class="text-center" style="width: 10%;">
        </td>
      </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
      <td class="text-center" style="width: 10%;">
        <?php if($view === 'No'):?>
        <a class="btn btn-info" target="_blank" href="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_011?>"><span class="glyphicon-btn-s glyphicon-search"></span> Certificado</a>
        <a class="btn btn-info" target="_blank" href="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_033?>"><span class="glyphicon-btn-s glyphicon-search"></span> INE Difunto Frontal</a>
        <a class="btn btn-info" target="_blank" href="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_035?>"><span class="glyphicon-btn-s glyphicon-search"></span> INE Difunto Reverso</a>
        <a class="btn btn-info" target="_blank" href="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_034?>"><span class="glyphicon-btn-s glyphicon-search"></span> INE Familiar Frontal</a>
        <a class="btn btn-info" target="_blank" href="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_036?>"><span class="glyphicon-btn-s glyphicon-search"></span> INE Familiar Reverso</a>
        <?php endif;?>
        <a class="btn btn-info" href="g-view_images?data=<?php echo $data_id;?>"><span class="glyphicon-btn-s glyphicon-search"></span> Revisar Documentación</a>
        </td>
      </tr>
      </table>

      

      <Table class="table">
        <tr>
          <td class="text-center" style="width: 60%;">
          </td>

          <td class="text-center" style="width: 1%;">
            <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          </td>

          <td class="text-center" style="width: 1%;">
            <a class="btn btn-warning" href="g-edit_data?data=<?php echo $data_id?>"><span class="glyphicon-btn-xl glyphicon-edit"></span> Editar</a>
          </td>

          <td class="text-center" style="width: 1%;">
            <a class="btn btn-info" href="g-data_print?data=<?php echo $data_id?>" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span> Imprimir</a>
          </td>
          <?php  if($vista === 'x'): ?>
          <td class="text-center" style="width: 1%;">
            <button type="submit" name="g-generate_doc" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-file"></span>Generar</button>
          </td>
          <?php endif?>
        </tr>
      </Table>
    </form>
  </div>
</div>


<?PHP//div Modal Carga?>
  <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
    <div class="modal-header">
      <h3 class="modal-title" id="ModalbuttonLabel">
      <strong><span class="glyphicon glyphicon-alert"></span>  <span>Espere un Momento</span></strong>
      </h3>
    </div>
    <div class="modal-body">
    <div align="center"><h1>Generando Vista Previa</h1></div>
    <div align="center"><p><img src="libs\images\loader\preloader.gif" width="100" height="100" alt="Charge"></p></div>
    </div>

    <div class="modal-footer">

    </div>

  </div></div></div></div>
<?php //Fin Modal ?>

<?php include_once('layouts/footer.php'); ?>
