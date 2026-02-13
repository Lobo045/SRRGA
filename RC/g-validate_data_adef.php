<?php  defined('SITE_ROOT'); ?>
<script type="text/javascript" src="libs/js/qrious.js"></script>
<?php
 
  $page_title = 'Validar documentos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);

  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $area  = remove_junk(ucfirst($user['user_dept']));

  $data_id          = $_GET['data'];
  $date             = make_date(); //Fecha
  $Month            = date('m');
  $Year             = date('Y');

  $doc_sub_reply    = find_by_id('g_table_adef',(int)$_GET['data']);
  $data_1           = $doc_sub_reply['id'];
  $data_2           = $doc_sub_reply['g_m_temp'];
  $data_3           = $doc_sub_reply['g_mail'];
  $data_4           = $doc_sub_reply['g_tinhu'];
  $data_5           = $doc_sub_reply['g_name_f'];
  $data_6           = $doc_sub_reply['g_appat_f'];
  $data_7           = $doc_sub_reply['g_apmat_f'];
  $data_8           = $doc_sub_reply['g_marital_f'];
  $data_9           = $doc_sub_reply['g_date_def'];
  $data_10          = $doc_sub_reply['g_cert'];
  $data_11          = $doc_sub_reply['g_photo'];
  $data_12          = $doc_sub_reply['g_name'];
  $data_13          = $doc_sub_reply['g_appat'];
  $data_14          = $doc_sub_reply['g_apmat'];
  $data_15          = $doc_sub_reply['g_phone'];
  //$data_16          = $doc_sub_reply['g_coment'];
  $data_17          = $doc_sub_reply['g_term_1'];
  $data_18          = $doc_sub_reply['g_term_2'];
  $data_19          = $doc_sub_reply['g_relationship'];
  $data_20          = $doc_sub_reply['g_folio'];
  $data_21          = $doc_sub_reply['fecha_registro'];

  $data_22          = $doc_sub_reply['funeraria'];
  $data_23          = $doc_sub_reply['panteon'];
  $data_24          = $doc_sub_reply['crematorio'];

  $data_25          = $doc_sub_reply['fecha_nacimiento_difunto'];
  $data_26          = $doc_sub_reply['hora_defuncion_certificada'];
  $data_27          = $doc_sub_reply['lugar_defuncion'];
  $data_28          = $doc_sub_reply['causa_de_muerte'];
  $data_29          = $doc_sub_reply['pais_nacimiento_finado'];
  $data_30          = $doc_sub_reply['entidad_nacimiento_finado'];
  $data_31          = $doc_sub_reply['lugar_nacimiento'];
  $data_32          = $doc_sub_reply['genero'];
  $g_v_dl           = '1';
  $qr_data          = 'NombreDifunto:'.$data_5.'/'.$data_6.'/'.$data_7.'/folio:'.$data_20.'/Sexo:'.$data_32.'/EstadoCivil:'.$data_8.'/FechaNacimiento:'.$data_25.'/LugarNacimiento:'.$data_31.'/Certificado:'.$data_10.'/FechaDefuncion:'.$data_9.'/Hora:'.$data_26.'/Lugar:'.$data_27.'/Fecha:'.$data_22.'/Destino:'.$data_4.'/CausaDeceso:'.$data_28.'/NombreDeclarante:'.$data_12.'/'.$data_13.'/'.$data_14.'/Parentesco:'.$data_19.'/OFICIAL 10 DEL REGISTRO CIVIL:LIC. JUSTO LUIS BARAGAN HERNANDEZ';
  $ecry_data        = openssl_encrypt($qr_data,CIPV_C,ENCK_C);
?>

<?php
  if(isset($_POST['g-validate_data_adef'])){
  $req_fields = array();
   validate_fields($req_fields);
  if(empty($errors)){

    $data_01        = remove_junk($results['id']);
    $Month          = date('m');
    $Year           = date('Y');
    $query          = "UPDATE rc_rep.g_table_adef SET ";
    $query         .="g_v_dl='{$g_v_dl}',g_v_code ='{$ecry_data}',g_v_us='{$usfix}',g_v_date='{$date}'";
    $query         .=" WHERE (id ='{$data_id}');";
    if($db->query($query)){
      $session->msg('s',"Datos validados por el usuario");
      redirect('g-view_doc_adef?data='.$data_id, false);
    } else {
      $session->msg('d',' Lo siento, falló la validacion, intente de nuevo.');
      redirect('g-view_doc_adef?data='.$data_id, false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('g-view_doc_adef?data='.$data_id,false);
  }
 }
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
    <form method="post" action="g-validate_data_adef?data=<?php echo $data_id?>" class="clearfix">
    <table class="table">
      <tr>
        <th class="text-center" style="width: 2%;">Datos recibidos:</th>
      </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label>Identificador:</label>
          <p class="form-view"><?php echo $data_1?></p>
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
          <p class="form-view"><?php echo $data_4?></p>
        </td>
        <td class="text-center" style="width: 20%;">
          <label>Nombre del Finado:</label>
          <p class="form-view"><?php echo $data_5?> <?php echo $data_6?> <?php echo $data_7?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label>Estado Civil:</label>
          <p class="form-view"><?php echo $data_8?></p>
        </td>
      </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
   
        <td class="text-center" style="width: 10%;">
          <label>Fecha Finado:</label>
          <p class="form-view"><?php echo date("d/m/Y", strtotime($data_9));?></p>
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
            <label>Destino de <?php if($data_4 === 'Inhumado')  {echo 'Inhumación';} elseif($data_4 === 'Cremado'){echo 'Cremación';}?></label>
            <p class="form-view"><?php if($data_4 === 'Inhumado')  {echo $data_23;} elseif($data_4 === 'Cremado'){echo $data_24;}?></p>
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
        <td class="text-center" style="width: 10%;">
          <label>Teléfono:</label>
          <p class="form-view"><?php echo $data_15?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label>Correo:</label>
          <p class="form-view"><?php echo $data_3?></p>
        </td>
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


      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Datos:</th>
        </tr>
      </table>

      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <label>Fecha de nacimiento del difunto:</label>
            <p class="form-view"><?php if (empty($data_25)) {echo 'Sin Fecha';} else {echo date("d/m/Y", strtotime($data_25));}?></p>
          </td>

          <td class="text-center" style="width: 10%;">
            <label>Hora defunción certificada:</label>
            <p class="form-view"><?php if (empty($data_26)) {echo 'Sin Hora';} else {echo $data_26;}?></p>
          </td>
          <td class="text-center" style="width: 10%;">
            <label>Lugar de defunción:</label>
            <p class="form-view"><?php if (empty($data_27)) {echo 'Sin Lugar';} else {echo $data_27;}?></p>
          </td>
        </tr>
      </table>

      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <label>Causa de Muerte:</label>
            <p class="form-view"><?php if (empty($data_28)) {echo 'Sin Causa';} else {echo $data_28;}?></p>
          </td>
        </tr>
      </table>

      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <label>País de nacimiento de finado:</label>
            <p class="form-view"><?php if (empty($data_29)) {echo 'Sin País';} else {echo $data_29;}?></p>
          </td>
          <td class="text-center" style="width: 10%;">
            <label>Entidad de nacimiento de finado:</label>
            <p class="form-view"><?php if (empty($data_30)) {echo 'Sin Entidad';} else {echo $data_30;}?></p>
          </td>
          <td class="text-center" style="width: 10%;">
            <label>Lugar de nacimiento de finado:</label>
            <p class="form-view"><?php if (empty($data_31)) {echo 'Sin Lugar';} else {echo $data_31;}?></p>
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

      <?php  if($area_see === '1'): ?>
      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label>Original:</label>
          <p class="form-view"><?php echo $qr_data?></p>
        </td>
      </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label>Encriptado:</label>
          <p class="form-view"><?php echo $ecry_data?></p>
        </td>
      </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label>Desencriptado:</label>
          <p class="form-view"><?php echo $decry_data?></p>
        </td>
      </tr>
      </table>
      <?php endif?>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
        <a class="btn btn-info" target="_blank" href="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_11?>"><span class="glyphicon-btn-s glyphicon-search"></span> Ver Archivo</a>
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
           <button type="submit" name="g-validate_data_adef" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-check"></span>Validar</button>
          </td>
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
    <div align="center"><h1>Validando Documentación</h1></div>
    <div align="center"><p><img src="libs\images\loader\preloader.gif" width="100" height="100" alt="Charge"></p></div>
    </div>

    <div class="modal-footer">

    </div>

  </div></div></div></div>
<?php //Fin Modal ?>

<?php include_once('layouts/footer.php'); ?>
