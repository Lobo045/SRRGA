<?php  defined('SITE_ROOT'); ?>
<script type="text/javascript" src="libs/js/qrious.js"></script>
<?php
 
  $page_title = 'Editar Datos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page

  page_require_level(9);

  $data_id          = $_GET['data'];
  $date             = make_date(); //Fecha
  //$Month            = date('m');
  //$Year             = date('Y');

  $doc_sub_reply    = find_by_id('g_table_adef',(int)$_GET['data']);
  $data_01           = $doc_sub_reply['id'];
  $data_02           = $doc_sub_reply['g_m_temp'];
  $data_03           = $doc_sub_reply['g_mail'];
  $data_04           = $doc_sub_reply['g_tinhu'];
  $data_05           = $doc_sub_reply['g_name_f'];
  $data_06           = $doc_sub_reply['g_appat_f'];
  $data_07           = $doc_sub_reply['g_apmat_f'];
  $data_08           = $doc_sub_reply['g_marital_f'];
  $data_09           = $doc_sub_reply['g_date_def'];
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

  $data_22          = $doc_sub_reply['funeraria'];

  if($data_04 === 'Inhumado') 
  {$data_destiny  = $doc_sub_reply['panteon'];} 
  elseif($data_04 === 'Cremado') 
  {$data_destiny = $doc_sub_reply['crematorio'];}



  $data_25          = $doc_sub_reply['fecha_nacimiento_difunto'];
  $data_26          = $doc_sub_reply['hora_defuncion_certificada'];
  $data_27          = $doc_sub_reply['lugar_defuncion'];
  $data_28          = $doc_sub_reply['causa_de_muerte'];
  $data_29          = $doc_sub_reply['pais_nacimiento_finado'];
  $data_30          = $doc_sub_reply['entidad_nacimiento_finado'];
  $data_31          = $doc_sub_reply['lugar_nacimiento'];
  $data_32          = $doc_sub_reply['genero'];




  $data_t_00        = $doc_sub_reply['g_transfer'];
  $data_t_01        = $doc_sub_reply['g_date_regi'];
  $data_t_02        = $doc_sub_reply['g_no_ofi'];
  $data_t_03        = $doc_sub_reply['g_no_book'];
  $data_t_04        = $doc_sub_reply['g_no_cert'];
  $data_t_05        = $doc_sub_reply['g_location'];
  $data_t_06        = $doc_sub_reply['g_municipality'];
  $data_t_07        = $doc_sub_reply['g_entity_fed'];


  $qr_data = 'NombreDifunto:'.$data_05.''.$data_06.''.$data_07.'folio:'.$data_20.'';


?>

<?php
  if(isset($_POST['g-edit_data_adef'])){
  $req_fields = array();
   validate_fields($req_fields);
  if(empty($errors)){
    //$Month          = date('m');
    //$Year           = date('Y');
    //$new_name       = randString(8).'0'.'.pdf';
    //$dir            = "uploads/docs/INHU/Data-I"."/".$Year."/".$Month;
    //$name           = "$new_name";

    $data_04M = remove_junk($db->escape($_POST['data_04'])); //Inhumado o Cremado
    $data_05M = remove_junk($db->escape($_POST['data_05'])); //Nombre de Finado
    $data_06M = remove_junk($db->escape($_POST['data_06'])); //Apellido Paterno Finado
    $data_07M = remove_junk($db->escape($_POST['data_07'])); //Apellido Materno Finado
    $data_10M = remove_junk($db->escape($_POST['data_10'])); //Certificado
  
    $data_12M = remove_junk($db->escape($_POST['data_12'])); //Nombre de Familiar
    $data_13M = remove_junk($db->escape($_POST['data_13'])); //Apellido Paterno Familiar
    $data_14M = remove_junk($db->escape($_POST['data_14'])); //Apellido Materno Familiar
    $data_15M = remove_junk($db->escape($_POST['data_15'])); //Telefono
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
  
    $data_03M = remove_junk($db->escape($_POST['data_03'])); //Correo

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


    $data_25M = remove_junk($db->escape($_POST['data_25']));
    $data_26M = remove_junk($db->escape($_POST['data_26']));
    $data_27M = remove_junk($db->escape($_POST['data_27']));
    $data_28M = remove_junk($db->escape($_POST['data_28']));
    $data_29M = remove_junk($db->escape($_POST['data_29']));
    $data_30M = remove_junk($db->escape($_POST['data_30']));
    $data_31M = remove_junk($db->escape($_POST['data_31']));
    $data_32M = remove_junk($db->escape($_POST['data_32']));
    
    $query  = "UPDATE g_table SET ";
    $query .="g_mail='{$data_03M}',g_tinhu='{$data_04M}',g_name_f='{$data_05M}',g_appat_f='{$data_06M}',g_apmat_f='{$data_07M}',g_cert='{$data_10M}',g_name='{$data_12M}',g_appat='{$data_13M}',g_apmat='{$data_14M}',g_relationship='{$data_19M}',g_phone ='{$data_15M}',file_stat ='1',g_transfer='{$data_t_00M}',g_date_regi='{$data_t_01M}',g_no_ofi='{$data_t_02M}',g_no_book='{$data_t_03M}',g_no_cert='{$data_t_04M}',g_location='{$data_t_05M}',g_municipality='{$data_t_06M}',g_entity_fed='{$data_t_07M}',funeraria='{$data_22M}',panteon='{$data_23M}',crematorio='{$data_24M}',fecha_nacimiento_difunto='{$data_25M}',hora_defuncion_certificada='{$data_26M}',lugar_defuncion='{$data_27M}',causa_de_muerte='{$data_28M}',pais_nacimiento_finado='{$data_29M}',entidad_nacimiento_finado='{$data_30M}',lugar_nacimiento='{$data_31M}',genero='{$data_32M}'";
    $query  .=" WHERE (id ='{$data_01}')";

    //$query  = "UPDATE g_table SET";
    //$query .="id='{$data_1}',g_m_temp='{$data_2}',g_mail='{$data_3}',g_tinhu='{$data_4}',g_name_f='{$data_5}',g_appat_f='{$data_6}',g_apmat_f='{$data_7}',g_marital_f='{$data_8}',g_date_def='{$data_9}',g_cert='{$data_10}',g_photo='{$data_11}',g_appat='{$data_12}',g_apmat='{$data_13}',g_relationship='{$data_14}',g_phone ='{$data_15}',g_term_1='{$data_17}',g_term_2='{$data_18}',file_name ='{$new_name}',file_dir ='{$dir}',file_stat ='1'";
    //$query  .=" WHERE (id ='{$data_id}');";
    if($db->query($query)){

      //include ('libs\generate\g-generate.php');

      //if (!file_exists($new_name)) {
        //mkdir($dir, 0777, true);
      //}
      //$bytes = file_put_contents($dir."/".$name, $contenido);
      $session->msg('s',"Datos validados por el usuario");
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
    <form method="post" action="g-edit_data_adef?data=<?php echo $data_id?>" class="clearfix">
      
    <?PHP if($vista ==='x'):?>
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
      </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label>Estado Civil:</label>
          <p class="form-view"><?php echo $data_08?></p>
        </td>

      </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label class="control-label">Funeraria:</label>
          <input type="text" class="form-control" name="data_22" value="<?php echo $data_22; ?>">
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
    <?PHP endif?>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label>Folio:</label>
          <p class="form-view"><?php echo $data_20?></p>
        </td>
      </tr>
      </table>

    <?PHP//Datos Inicio?>
      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Inicio:</th>
        </tr>
      </table>

      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">CURP:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_curp">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">No Oficialia Registro:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_no_ofi_reg">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Libro No:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_no_lib_reg">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Acta No:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_no_acto_reg">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Foja No:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_no_foj_reg">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Localidad:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_location_reg">
          </td>
        </tr>
      </table>

      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Fecha de Registro:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_date_reg">
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Municipio:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_municipality_reg (Monterrey)">
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Entidad Federativa:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_state_fed_reg">
          </td>
        </tr>
      </table>
    <?PHP//Datos Inicio?>

    <?PHP//Datos Finado?>
      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Datos Finado:</th>
        </tr>
      </table>

      <table class="table"><?PHP//?>
        <tr>
        <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Genero:</label></label>
            <input type="text" class="form-control text-center" name="data_32" value="<?php if (empty($data_31)) {echo 'Sin Genero';} else {echo $data_32;}?>">
          </td>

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
            <label for="name" class="control-label">Estado Civil:</label></label>
            <input type="text" class="form-control text-center" name="data_08" value="<?php echo $data_08?>">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Nacionalidad Finado:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_nationality_f">
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Edad Finado:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_age_f">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Fecha de nacimiento del difunto:</label>
            <input type="date" class="form-control text-center"  name="data_25" value="<?php echo $data_25?>" min="1800-01-01" max="2050-01-01" required>
          </td>
        </tr>
      </table>

      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Domicilio Finado:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_home_place_f">
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Localidad Finado:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_home_location_f">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Municipio:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_home_municipality_f">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Entidad o Estado:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_home_state_f">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">País:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_home_country_f">
          </td>
        </tr>
      </table>
    <?PHP//Datos Finado?>

    <?PHP//Lugar de Nacimiento Finado?>
      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Datos Lugar de Nacimiento:</th>
        </tr>
      </table>

      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Localidad de nacimiento de finado:</label></label>
            <input type="text" class="form-control text-center" name="data_31" value="<?php if (empty($data_31)) {echo 'Sin Lugar';} else {echo $data_31;}?>">
          </td>
        
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Municipio de Nacimiento:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_municipality_birth">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Entidad de nacimiento de finado:</label></label>
            <input type="text" class="form-control text-center" name="data_30" value="<?php echo $data_30; ?>">
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">País de Nacimiento de Finado:</label></label>
            <input type="text" class="form-control text-center" name="data_29" value="<?php echo $data_29; ?>">
          </td>
        </tr>
      </table>
    <?PHP//Lugar de Nacimiento Finado?>

    <?PHP//Cónyuge?>
      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Cónyuge:</th>
        </tr>
      </table>

      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Nombre de Cónyuge:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_spouse_name">
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Apellido Paterno de Cónyuge:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_spouse_app_pat">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Apellido Materno de Cónyuge:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_spouse_app_mat">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Nacionalidad de Cónyuge:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_spouse_nationality">
          </td>
        </tr>
      </table>
    <?PHP//Cónyuge?>

    <?PHP//Datos de Padres?>
      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Padres:</th>
        </tr>
      </table>

      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Nombre de Padre:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_father_name">
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Apellido Paterno del Padre:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_father_app_pat">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Apellido Materno del Padre:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_father_app_mat">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Nacionalidad del Padre:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_father_nationality">
          </td>
        </tr>
      </table>

      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Nombre de la Madre:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_mother_name">
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Apellido Paterno de la Madre:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_mother_app_pat">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Apellido Materno de la Madre:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_mother_app_mat">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Nacionalidad de la Madre:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_mother_nationality">
          </td>
        </tr>
      </table>
    <?PHP//Datos de Padres?>

    <?PHP//Datos de Defunción?>
      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Datos de Defunción:</th>
        </tr>
      </table>

      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Fecha de Defunción:</label>
            <input type="date" class="form-control text-center"  name="data_09" value="<?php echo $data_09?>" min="1800-01-01" max="2050-01-01" required>
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Hora Defunción:</label></label>
            <input type="text" class="form-control text-center" name="data_26" value="<?php echo $data_26; ?>">
          </td>
    
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Lugar de defunción:</label></label>
            <input type="text" class="form-control text-center" name="data_27" value="<?php echo $data_27; ?>">
          </td>

          <td class="text-center" style="width: 10%;">
            <label class="control-label">No. Certificado:</label>
            <input type="text" class="form-control form-number-01 text-center" name="data_10" value="<?php echo $data_10; ?>">
          </td>
        </tr>
      </table>

      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 10%;">
          <label>Destino del Cadáver:</label>
          <p class="form-view"><?php if($data_04 === 'Inhumado'): ?>
              <input type="radio" name="data_04" value="Inhumado" Checked><label for="data_04">Inhumado</label>
              <input type="radio" name="data_04" value="Cremado"><label for="data_04">Cremado</label>
            <?php endif ?>
            <?php if($data_04 === 'Cremado'): ?>
              <input type="radio" name="data_04" value="Inhumado"><label for="data_04">Inhumado</label>
              <input type="radio" name="data_04" value="Cremado" Checked><label for="data_04">Cremado</label>
            <?php endif ?>
          </td></p>
          <td class="text-center" style="width: 10%;">
            <label class="control-label">Nombre del Lugar:</label>
            <input type="text" class="form-control" name="data_destiny" value="<?php echo $data_destiny;?>">
          </td>

          <td class="text-center" style="width: 10%;">
            <label class="control-label">Ubicación:</label>
            <input type="text" class="form-control" name="x" value="g_place_address">
          </td>
        </tr>
      </table>

      <table class="table">
        <tr>
          <td class="text-center" style="width: 10%;">
            <label class="control-label">Orden No:</label>
            <input type="text" class="form-control" name="x" value="g_no_order">
          </td>

          <td class="text-center" style="width: 10%;">
            <label class="control-label">Lugar de Fallecimiento:</label>
            <input type="text" class="form-control" name="x" value="g_place_death">
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Causa de Muerte:</label></label>
            <input type="text" class="form-control text-center" name="data_28" value="<?php echo $data_28; ?>">
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Tipo de defunción:</label></label>
            <input type="text" class="form-control text-center" name="data_28" value="g_type_death">
          </td>
        </tr>
      </table>
    <?PHP//Datos de Defunción?>

    <?PHP//Medico?>
      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Datos de Medico:</th>
        </tr>
      </table>

      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Nombre de la Madre:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_medic_name">
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Apellido Paterno de la Madre:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_medic_app_pat">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Apellido Materno de la Madre:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_medic_app_mat">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">No. Cedula Profesional:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_medic_professional_id">
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="name" class="control-label">Domicilio:</label></label>
            <input type="text" class="form-control text-center" name="data_x" value="g_medic_place">
          </td>
        </tr>
      </table>
    <?PHP//Medico?>

    <?PHP//Declarante?>
      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Declarante:</th>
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
            <label for="name" class="control-label">Edad:</label>
            <input type="text" class="form-control" name="data_x" value="g_age_declarant">
          </td>
        </tr>
      </table>

      <table class="table">
        <tr>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Nacionalidad:</label>
            <input type="text" class="form-control" name="data_x" value="g_nationality_declarant">
          </td>

          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Parentesco:</label>
            <input type="text" class="form-control" name="data_19" value="<?php echo $data_19; ?>">
          </td>

          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Domicilio:</label>
            <input type="text" class="form-control" name="data_x" value="g_place_declarant">
          </td>
        </tr>
      </table>

      <table class="table"><?PHP// Telefono y Correo?>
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
    <?PHP//Declarante?>

    <?PHP//Testigo 1?>
      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Testigo 1:</th>
        </tr>
      </table>

      <table class="table">
        <tr>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Nombre Testigo 1:</label>
            <input type="text" class="form-control" name="data_x" value="g_name_witness_1">
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Apellido Paterno:</label>
            <input type="text" class="form-control" name="data_x" value="g_appat_witness_1">
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Apellido Materno:</label>
            <input type="text" class="form-control" name="data_x" value="g_apmat_witness_1">
          </td>

          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Edad:</label>
            <input type="text" class="form-control" name="data_x" value="g_age_witness_1">
          </td>
        </tr>
      </table>

      <table class="table">
        <tr>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Nacionalidad:</label>
            <input type="text" class="form-control" name="data_x" value="g_nationality_witness_1">
          </td>

          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Parentesco:</label>
            <input type="text" class="form-control" name="data_x" value="g_relationship_witness_1">
          </td>

          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Domicilio:</label>
            <input type="text" class="form-control" name="data_x" value="g_place_witness_1">
          </td>
        </tr>
      </table>
    <?PHP//Testigo 1?>

    <?PHP//Testigo 2?>
      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Testigo 2:</th>
        </tr>
      </table>

      <table class="table">
        <tr>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Nombre Testigo 2:</label>
            <input type="text" class="form-control" name="data_x" value="g_name_witness_1">
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Apellido Paterno:</label>
            <input type="text" class="form-control" name="data_x" value="g_appat_witness_1">
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Apellido Materno:</label>
            <input type="text" class="form-control" name="data_x" value="g_apmat_witness_1">
          </td>

          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Edad:</label>
            <input type="text" class="form-control" name="data_x" value="g_age_witness_1">
          </td>
        </tr>
      </table>

      <table class="table">
        <tr>
          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Nacionalidad:</label>
            <input type="text" class="form-control" name="data_x" value="g_nationality_witness_1">
          </td>

          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Parentesco:</label>
            <input type="text" class="form-control" name="data_x" value="g_relationship_witness_1">
          </td>

          <td class="text-center" style="width: 20%;">
            <label for="name" class="control-label">Domicilio:</label>
            <input type="text" class="form-control" name="data_x" value="g_place_witness_1">
          </td>
        </tr>
      </table>
    <?PHP//Testigo 2?>

      <table class="table"><?PHP//?>
        <tr>
          <td class="text-center" style="width: 10%;">
          <a class="btn btn-info" target="_blank" href="https://serviciosdgrc1.mx/PrecapturaInhumacion/<?php echo $data_11?>"><span class="glyphicon-btn-s glyphicon-search"></span> Ver Archivo</a>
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
           <button type="submit" name="g-edit_data_adef" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-edit"></span>Editar los datos</button>
          </td>
        </tr>
      </Table>
    </form>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
