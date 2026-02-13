<?php  defined('SITE_ROOT'); ?>
<script type="text/javascript" src="libs/js/qrious.js"></script>
<?php
 
  $page_title = 'Generar Oficio Vista Previa';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page

  page_require_level(9);

  $data_id          = $_GET['data'];
  $date             = make_date(); //Fecha
  $Month            = date('m');
  $Year             = date('Y');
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
      <span class="glyphicon-panel glyphicon-qrcode"></span>
      <span>Formulario de Ingreso</span>
    </strong>
    <div class="pull-right">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      <a href="https://serviciosdgrc1.mx/PrecapturaInhumacion/PreOrdenInhumacion.php" target="_blank" class="btn btn-info"><span class="glyphicon-btn-s glyphicon-plus-sign"></span> Abrir Formulario en PC</a>
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
    </div>
    </div>



      <table class="table"><?PHP//?>
      <thead>
				<tr>
          <th class="text-center" style="width: 2%;">Escanee el QR para abrir el formulario en el teléfono:</th>
        </tr>
      </thead>  
        <td class="text-center" style="width: 10%;">
          <img title="Escanee este codigo para abrir el formulario en su teléfono." data-toggle="tooltip" alt="Código QR" id="codigo">
          <script>
            const $imagen = document.querySelector("#codigo"),
			      $boton = document.querySelector("#btnDescargar");
            new QRious({
              element: document.querySelector("#codigo"),
              value: "https://serviciosdgrc1.mx/PrecapturaInhumacion/PreOrdenInhumacion.php", // La URL o el texto
              size: 300,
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

      <Table class="table">
        <tr>
          <td class="text-center" style="width: 60%;">
          </td>
          <td class="text-center" style="width: 1%;">
            <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          </td>
        </tr>
      </Table>

  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
