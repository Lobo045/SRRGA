<?php  defined('SITE_ROOT'); ?>
<script type="text/javascript" src="libs/js/qrious.js"></script>
<?php
 
  $page_title = 'Imágenes para Comprobación';
  require_once('includes/load.php');
  require_once(LIB_PATH_INC.'connect_2.php');
  require_once(LIB_PATH_INC.'database-2.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $data_id          = $_GET['data'];
  $id_decry         = spec_cha_d($data_id);
  $doc_sub_reply    = find_by_id_2('g_table',$id_decry);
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

<div class="row"><div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-picture"></span>
      <span>Imagenes</span>
    </strong>
    <div class="pull-right">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      <?php $validate_data  = find_by_id('g_table',(int)$doc_sub_reply['id']);  $data_v = $validate_data['id'];?>
      <?php if (empty($data_v)):?> 
      <a class="btn btn-disabled" target="_blank" title="Se requiere validar para imprimir las imágenes." data-toggle="tooltip"><span class="glyphicon-btn-xl glyphicon-print"></span> Imprimir</a>
      <?php endif;?>
      <?php if (isset($data_v)):?> 
      <a class="btn btn-info" href="g-image_print?data=<?php echo $data_id?>" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span> Imprimir</a>
      <?php endif;?>
    </div>
  </div>
  <form method="post" action="g-generate_doc?data=<?php echo $data_id?>" class="clearfix">
    <table class="table"><?PHP//?>
      <tr>
        <th class="text-center" style="width: 2%;">Certificado:</th>
      </tr>
      <tr>
        <td class="text-center">
          <a class="text-center"><img src="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_11?>" width="100%" height="100%" /></a>
        </td>
      </tr>
    </table>

    <table class="table"><?PHP//?>
      <tr>
        <th class="text-center" style="width: 2%;">INE Difunto Frontal:</th>
        <th class="text-center" style="width: 2%;">INE Difunto Reverso:</th>
      </tr>
      <tr>
        <td class="text-center" style="width: 10%;">
          <a class="text-center"><img src="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_33?>" width="100%" height="100%" /></a>
        </td>
        <td class="text-center" style="width: 10%;">
          <a class="text-center"><img src="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_35?>" width="100%" height="100%" /></a>
        </td>
      </tr>
    </table>

    <table class="table"><?PHP//?>
      <tr>
        <th class="text-center" style="width: 2%;">INE Familiar Frontal:</th>
        <th class="text-center" style="width: 2%;">INE Familiar Reverso:</th>
      </tr>
      <tr>
        <td class="text-center" style="width: 10%;">
          <a class="text-center"><img src="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_34?>" width="100%" height="100%" /></a>
        </td>
        <td class="text-center" style="width: 10%;">
          <a class="text-center"><img src="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_36?>" width="100%" height="100%" /></a>
        </td>
      </tr>
    </table>

    <?php if($data_x === '1'):?>
      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <img alt="Código QR" id="codigo"><button id="btnDescargar">Descargar QR</button><a class="btn btn-info" target="_blank" href="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_11?>">Abrir Archivo</a>
            <script>
              const $imagen = document.querySelector("#codigo"),
              $boton = document.querySelector("#btnDescargar");
              new QRious({
                element: document.querySelector("#codigo"),
                value: "<?php echo $qr_data?>", // La URL o el texto
                size: 200,
                backgroundAlpha: 1, // 0 para fondo transparente
                foreground: "#000000", // Color del QR
                level: "H", // Puede ser L,M,Q y H (L es el de menor nivel, H el mayor)
              });
                $boton.onclick = () => {
                const enlace = document.createElement("a");
                enlace.href = $imagen.src;
                enlace.download = "Código QR generado";
                enlace.click();
              }
            </script>
          </td>
        </tr>
      </table>
    <?php endif ?>

    <Table class="table">
      <tr>
        <td class="text-center" style="width: 60%;"></td>
          <td class="text-center" style="width: 1%;">
            <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          </td>
          <?php
            //<td class="text-center" style="width: 1%;">
            //<button type="submit" name="g-generate_doc" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-file"></span>Generar</button>
            //</td>
            //?>
      </tr>
    </Table>
  </form>
</div></div>

<?php include_once('layouts/footer.php'); ?>
