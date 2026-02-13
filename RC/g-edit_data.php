<?php  defined('SITE_ROOT'); ?>
<script type="text/javascript" src="libs/js/qrious.js"></script>
<?php
 
  $page_title = 'Editar Boleta';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $data_id          = $_GET['data'];
  $id_decry         = spec_cha_d($data_id);
  $doc_sub_reply = find_by_id('g_table',$id_decry);
  if(!$doc_sub_reply){
    $session->msg("d","No se encuentran los datos solicitados.");
    redirect('g-control_data_local');
  }
  include_once('g-a-data.php');
?>

<?php
  if(isset($_POST['g-edit_data'])){
  $req_fields = array();
   validate_fields($req_fields);
  if(empty($errors)){
    $data_04M = remove_junk($db->escape($_POST['data_04'])); //Inhumado o Cremado
    $data_05M = remove_junk($db->escape($_POST['data_05'])); //Nombre de Finado
    $data_06M = remove_junk($db->escape($_POST['data_06'])); //Apellido Paterno Finado
    $data_07M = remove_junk($db->escape($_POST['data_07'])); //Apellido Materno Finado
    $data_10M = remove_junk($db->escape($_POST['data_10'])); //Certificado
    $data_12M = remove_junk($db->escape($_POST['data_12'])); //Nombre de Familiar
    $data_13M = remove_junk($db->escape($_POST['data_13'])); //Apellido Paterno Familiar
    $data_14M = remove_junk($db->escape($_POST['data_14'])); //Apellido Materno Familiar
    //$data_15M = remove_junk($db->escape($_POST['data_15'])); //Telefono
    $data_19M = remove_junk($db->escape($_POST['data_19'])); //Parentesco
    $data_22M = remove_junk($db->escape($_POST['data_22']));
    if($data_04M === 'Inhumado'){
      $data_23M = remove_junk($db->escape($_POST['data_destiny'])); //panteon
      $data_24M = 'No Aplica'; //Crematorio
    }
    elseif($data_04M === 'Cremado'){
      $data_23M = 'No Aplica'; //panteon
      $data_24M = remove_junk($db->escape($_POST['data_destiny'])); //Crematorio
    }
    //$data_03M = remove_junk($db->escape($_POST['data_03'])); //Correo
    $data_t_00M   = remove_junk($db->escape($_POST['traslado_00']));
    if($data_t_00M === '1')
    {
      $data_t_00M = '1';
      $data_t_01M = remove_junk($db->escape($_POST['traslado_01']));
      $data_t_02M = remove_junk($db->escape($_POST['traslado_02']));
      $data_t_03M = remove_junk($db->escape($_POST['traslado_03']));
      $data_t_04M = remove_junk($db->escape($_POST['traslado_04']));
      $data_t_05M = remove_junk($db->escape($_POST['traslado_05']));
      $data_t_06M = remove_junk($db->escape($_POST['traslado_06']));
      $data_t_07M = remove_junk($db->escape($_POST['traslado_07']));
    }
    elseif(empty($data_t_00M) || is_null($data_t_00M) || $data_t_00M ==='0')
    {
      $data_t_00M = '0';
      $data_t_01M = NULL;
      $data_t_02M = NULL;
      $data_t_03M = NULL;
      $data_t_04M = NULL;
      $data_t_05M = NULL;
      $data_t_06M = NULL;
      $data_t_07M = NULL;
    }

    $query  = "UPDATE g_table SET ";
    $query .="g_tinhu='{$data_04M}',g_name_f='{$data_05M}',g_appat_f='{$data_06M}',g_apmat_f='{$data_07M}',g_cert='{$data_10M}',g_name='{$data_12M}',g_appat='{$data_13M}',g_apmat='{$data_14M}',g_relationship='{$data_19M}',file_stat ='1',g_transfer='{$data_t_00M}',g_date_regi='{$data_t_01M}',g_no_ofi='{$data_t_02M}',g_no_book='{$data_t_03M}',g_no_cert='{$data_t_04M}',g_location='{$data_t_05M}',g_municipality='{$data_t_06M}',g_entity_fed='{$data_t_07M}',funeraria='{$data_22M}',panteon='{$data_23M}',crematorio='{$data_24M}'";
    $query  .=" WHERE (id ='{$data_01}')";

    //$query  = "UPDATE g_table SET ";
    //$query .="g_mail='{$data_03M}',g_tinhu='{$data_04M}',g_name_f='{$data_05M}',g_appat_f='{$data_06M}',g_apmat_f='{$data_07M}',g_cert='{$data_10M}',g_name='{$data_12M}',g_appat='{$data_13M}',g_apmat='{$data_14M}',g_relationship='{$data_19M}',g_phone ='{$data_15M}',file_stat ='1',g_transfer='{$data_t_00M}',g_date_regi='{$data_t_01M}',g_no_ofi='{$data_t_02M}',g_no_book='{$data_t_03M}',g_no_cert='{$data_t_04M}',g_location='{$data_t_05M}',g_municipality='{$data_t_06M}',g_entity_fed='{$data_t_07M}',funeraria='{$data_22M}',panteon='{$data_23M}',crematorio='{$data_24M}'";
    //$query  .=" WHERE (id ='{$data_01}')";
    if($db->query($query)){
      $session->msg('s',"Datos Actualizados.");
      redirect('g-control_data_local', false);
    } else {
      $session->msg('d',' Lo siento, falló la edición, intente de nuevo.');
      redirect('g-control_data', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('g-control_data',false);
  }
 }
?>

<?php include_once('layouts/header.php'); ?>

<script>
    document.querySelector(".form-number-01").addEventListener("keypress", function (evt)
  {
    if (evt.which !=8 && evt.which && evt.which < 48 || evt.which > 57)
    {evt.preventDefault();}
  });
  function enabled_1(value){
    if(value==true){
      document.getElementById("traslado_01").disabled=false;
      document.getElementById("traslado_02").disabled=false;
      document.getElementById("traslado_03").disabled=false;
      document.getElementById("traslado_04").disabled=false;
      document.getElementById("traslado_05").disabled=false;
      document.getElementById("traslado_06").disabled=false;
      document.getElementById("traslado_07").disabled=false;
    }
    else if(value==false){
      document.getElementById("traslado_01").disabled=true;
      document.getElementById("traslado_02").disabled=true;
      document.getElementById("traslado_03").disabled=true;
      document.getElementById("traslado_04").disabled=true;
      document.getElementById("traslado_05").disabled=true;
      document.getElementById("traslado_06").disabled=true;
      document.getElementById("traslado_07").disabled=true;
    }
  }

</script>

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
    <form method="post" action="g-edit_data?data=<?php echo $data_id?>" class="clearfix">
      <table class="table">
      <tr>
        <th class="text-center" style="width: 2%;">Datos iniciales:</th>
      </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label>Identificador:</label>
          <p class="form-view"><?php echo $data_01?></p>
        </td>

        <td class="text-center" style="width: 10%;">
          <label>Marca de Tiempo:</label>
          <p class="form-view"><?php echo read_dateofftime($data_02)?></p>
        </td>

        <td class="text-center" style="width: 10%;">
          <label>El Cuerpo sera:</label>
            <?php if($data_04 === 'Inhumado'): ?>
              <input type="radio" name="data_04" value="Inhumado" Checked><label for="data_04">Inhumado</label>
              <input type="radio" name="data_04" value="Cremado"><label for="data_04">Cremado</label>
            <?php endif ?>
            <?php if($data_04 === 'Cremado'): ?>
              <input type="radio" name="data_04" value="Inhumado"><label for="data_04">Inhumado</label>
              <input type="radio" name="data_04" value="Cremado" Checked><label for="data_04">Cremado</label>
            <?php endif ?>

        </td>

      </tr>
      </table>

      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Datos del difunto:</th>
        </tr>
      </table>

      <table class="table">
        <tr>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Nombre Finado:</label>
            <input type="text" class="form-control" name="data_05" value="<?php echo $data_05; ?>">
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Apellido Paterno:</label>
            <input type="text" class="form-control" name="data_06" value="<?php echo $data_06; ?>">
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Apellido Materno:</label>
            <input type="text" class="form-control" name="data_07" value="<?php echo $data_07; ?>">
          </td>
        </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label>Estado Civil:</label>
          <p class="form-view"><?php echo $data_08?></p>
        </td>

        <td class="text-center" style="width: 10%;">
          <label>Fecha Finado:</label>
          <p class="form-view"><?php echo read_dateofftime($data_09)?></p>
        </td>

        <td class="text-center" style="width: 10%;">
          <label class="control-label">No. Certificado:</label>
          <input type="text" class="form-control form-number-01" name="data_10" value="<?php echo $data_10; ?>">
        </td>
      </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label class="control-label">Funeraria:</label>
          <input type="text" class="form-control" name="data_22" value="<?php echo $data_22; ?>">
        </td>

        <td class="text-center" style="width: 10%;">
          <label class="control-label">Lugar de Destino:</label>
          <input type="text" class="form-control" name="data_destiny" value="<?php echo $data_destiny;?>">
        </td>
      </tr>
      </table>

      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Traslado:</th>
        </tr>
      </table>


      <table class="table">
        <tr>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Traslado:</label>
            <input onchange="enabled_1(this.checked);" type="checkbox" id="traslado_00" name="traslado_00" <?php if($data_t_00 === "1"): echo "Checked"; endif; ?> value='1' title="Si es Traslado favor de habilitar esta opción para escribir los datos." data-toggle="tooltip">
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Fecha de Registro:</label>
            <input type="date" class="form-control" id="traslado_01" name="traslado_01" value="<?php echo read_dateofftime($data_t_01)?>" min="1800-01-01" max="2050-01-01" required <?php if ($data_t_00 === "0" || empty($data_t_00) || is_null($data_t_00)): echo "disabled"; endif; ?>>
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Oficialía:</label>
            <input type="text" class="form-control form-number-02" id="traslado_02" name="traslado_02" value="<?php echo $data_t_02?>" required <?php if ($data_t_00 === "0" || empty($data_t_00) || is_null($data_t_00)): echo "disabled"; endif; ?>>
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Libro:</label>
            <input type="text" class="form-control form-number-03" id="traslado_03" name="traslado_03" value="<?php echo $data_t_03?>" required <?php if ($data_t_00 === "0" || empty($data_t_00) || is_null($data_t_00)): echo "disabled"; endif; ?>>
          </td>
        </tr>
      </table>



      <table class="table">
        <tr>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Acta No.:</label>
            <input type="text" class="form-control form-number-04" id="traslado_04" name="traslado_04" value="<?php echo $data_t_04?>" required <?php if ($data_t_00 === "0" || empty($data_t_00) || is_null($data_t_00)): echo "disabled"; endif; ?>>
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Entidad Federativa:</label>
            <input type="text" class="form-control" id="traslado_07" name="traslado_07" value="<?php echo $data_t_07?>" required <?php if ($data_t_00 === "0" || empty($data_t_00) || is_null($data_t_00)): echo "disabled"; endif; ?>>
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Municipio o delegación:</label>
            <input type="text" class="form-control" id="traslado_06" name="traslado_06" value="<?php echo $data_t_06?>" required <?php if ($data_t_00 === "0" || empty($data_t_00) || is_null($data_t_00)): echo "disabled"; endif; ?>>
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Localidad:</label>
            <input type="text" class="form-control" id="traslado_05" name="traslado_05" value="<?php echo $data_t_05?>" required <?php if ($data_t_00 === "0" || empty($data_t_00) || is_null($data_t_00)): echo "disabled"; endif; ?>>
          </td>
        </tr>
      </table>





      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Datos de la persona que presenta:</th>
        </tr>
      </table>

      <table class="table">
        <tr>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Nombre:</label>
            <input type="text" class="form-control" name="data_12" value="<?php echo $data_12; ?>">
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Apellido Paterno:</label>
            <input type="text" class="form-control" name="data_13" value="<?php echo $data_13; ?>">
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Apellido Materno:</label>
            <input type="text" class="form-control" name="data_14" value="<?php echo $data_14; ?>">
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Parentesco:</label>
            <input type="text" class="form-control" name="data_19" value="<?php echo $data_19; ?>">
          </td>
        </tr>
      </table>

      <?php if($vista === 'No'): //Oculto?>
      <table class="table">
        <tr>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Telefono:</label>
            <input type="text" class="form-control form-number-05" name="data_15" value="<?php echo $data_15; ?>">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Correo:</label></label>
            <input type="text" class="form-control" name="data_03" value="<?php echo $data_03; ?>">
          </td>
        </tr>
      </table>

      <?php endif; ?>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label>Folio:</label>
          <p class="form-view"><?php echo $data_20?></p>
        </td>
      </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <a class="btn btn-info" href="g-view_images?data=<?php echo $data_id;?>"><span class="glyphicon-btn-s glyphicon-search"></span> Revisar Documentación</a>
        </td>
      </tr>
      </table>

<?php if($data_x === '1'):?>
      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <img alt="Código QR" id="codigo">
          <button id="btnDescargar">Descargar QR</button>
          <a class="btn btn-info" target="_blank" href="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_11?>">Abrir Archivo</a>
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
          <td class="text-center" style="width: 60%;">
          </td>
          <td class="text-center" style="width: 1%;">
            <button class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</button>
          </td>
          <td class="text-center" style="width: 1%;">
           <button type="submit" name="g-edit_data" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-edit"></span>Editar los datos</button>
          </td>
        </tr>
      </Table>
    </form>
  </div>
</div>
<script type="text/javascript" src="libs/js/g-forms.js"></script>
<?php include_once('layouts/footer.php'); ?>
