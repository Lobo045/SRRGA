<?php  
defined('SITE_ROOT'); ?>
<?php
 
  $page_title = 'Asignacion';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page

  page_require_level(9);
  $user             = current_user();
  $useradd          = $_SESSION["user_id"];
  $us_name          = remove_junk(ucfirst($user['name'],$user['ap_pat'],$user['ap_mat']));
  $urank            = remove_junk(ucfirst($user['user_level']));
  $area             = remove_junk(ucfirst($user['user_dept']));
  $uaenc            = remove_junk(ucfirst($user['user_enc']));


  $results_1          = find_by_id('d_sub_cont_doc',(int)$_GET['data']);
  $results_2          = join_Δ_table_o_edit('D_cont_doc',$results_1['id_sub']);


  $results_insert   = data_Δ_incert((int)$_GET['data']);
  $id               = remove_junk($results_2['id']);
  $all_depto        = find_allactive('user_area');

  $data_id          = $_GET['data'];

  $useradd          = $_SESSION["user_id"];
  $user             = current_user();
  $usposition       = remove_junk(ucfirst($user['user_carg']));
  $date             = make_date(); //Fecha
  $date_g           = date_full($date);
  $Month            = date('m');
  $Year             = date('Y');

  $doc_sub_reply    = find_by_id('D_cont_doc',(int)$_GET['data']);
  $data_4           = $doc_sub_reply['concept'];
  $data_5           = $doc_sub_reply['data_per'];
  $data_6           = $doc_sub_reply['data_name'];
  $data_7           = $doc_sub_reply['data_appat'];
  $data_8           = $doc_sub_reply['data_apmat'];
  $data_4_NO        = $doc_sub_reply['no_ofi'];
  $block_button     = count_block_rev_sub_data_Δ('d_sub_cont_doc',$id,$area);


  // Log Vistas q
  if(is_null($_POST['Δ-edit_sub_doc_data'])){
    $date_log   = make_date();
    $log_secure = join_Δ_log_table((int)$_GET['data'],$useradd,$area);
    if($log_secure['COUNT(*)'] === '0'){
      $log_view = insert_log_Δ($id,$useradd,$area,'1',$date_log);
    } else {
      $count_add = ($log_secure['count_log'] + 1);
      $log_view = update_log_Δ($id,$useradd,$area,$count_add,'1',$date_log);
    }
  }
?>

<?php 
//Bloqueo Oficio Presentado
  //if ($block_button['file_type_rep'] === NULL || $block_button['file_type_rep'] === '0'){
  //  echo'';
  //}
  //else {
  //  $session->msg('d','El oficio ya ha sido presentado.');
  //  redirect('Δ-control_sub_data_requests', false);
  //}
?>

<?php
  if(isset($_POST['Δ-edit_sub_doc_data'])){
  $req_fields = array('data-2');
   validate_fields($req_fields);
  if(empty($errors)){
    $us_name        = remove_junk($user['name'], $user['ap_pat'],$user['ap_mat']);
    //$data_01      = remove_junk($db->escape($_POST['data-1']));
    $type_doc       = remove_junk($results_2['file_type_doc']);             // Subsidios / Oficios
    $depto_assig    = remove_junk($results_insert['file_dept_assign']);   //Depto Asignado
    $data_04        = NULL;         //No Oficio se deja NULL no se usa de momento
    $data_02        = remove_junk($db->escape($_POST['data-2']));         //Descripcion de Respuesta
    $data_03        = remove_junk($results_2['id']);                        //Identificador
    $Month          = date('m');
    $Year           = date('Y');
    $dir            = remove_junk($results_1['file_dir']);
    $name           = remove_junk($results_1['file_name']);
    $visible_doc    = "1";
    

    //if($data_01 === '1'){//Rechazado Subsidios / Oficios
      //$data_04        = '5';
      //$data_15        = '5';//Solucion fuera de la copia
      //$depto_assig    = '0';
    //}
    //else{//Aceptado
      //$data_04        = '2';
      //$data_15        = '2';//Solucion fuera de la copia
      //$depto_assig    = remove_junk($results_2_insert['file_dept_assign']);
    //}


    $query  = "UPDATE d_sub_cont_doc SET";
    $query .=" id_sub='{$data_03}',file_des_rep='{$data_02}',doc_sol='4',us_add='{$useradd}',first_mov='{$date}',last_mov='{$date}',file_dept_assign='{$area}',file_type_doc='{$type_doc}',active='1',file_name='{$name}',file_type='application/pdf',file_dir='{$dir}',file_type_rep='1',visible='{$visible_doc}'";
    $query .=" WHERE id ='$data_id'";
    if($db->query($query)){

      include ('libs\generate\Δ-generate_doc_2.php');

      if (!file_exists($name)) {
        mkdir($dir, 0777, true);
      }
      $bytes = file_put_contents($dir."/".$name, $contenido);
      //$insert_data = insert_data_Δ($data_01,$data_02,$data_03,$data_04,$useradd,$date);
      $session->msg('s',"Documento Liberado");
      redirect('Δ-rev_sub_data?data='.$id, false);
    } else {
      $session->msg('d',' Lo siento, falló el registro.');
      redirect('Δ-control_sub_data_requests', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('Δ-control_sub_data_requests',false);
  }
 }
?>

<?php include_once('layouts/header.php'); ?>

<script>
	function habilitar1(value){
		if(value==true)
		{// habilitamos
    document.getElementById("ipadm").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("ipadm").disabled=true;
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

<div class="row"><div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-heading">
      <strong><span class="glyphicon-panel glyphicon-thumbs-up"></span><span>Liberar</span></strong>
    </div>
    <form method="post" action="Δ-edit_sub_doc_data?data=<?php echo $data_id?>" class="clearfix">
      <table class="table"><?php//Titulo de Suscrito"?>
      <tr>
        <th class="text-center" style="width: 2%;">Datos de Archivo.</th>
      </tr>
      </table>

      <table class="table"><?PHP//Nombre Suscrito"?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Nombre de documento:</label>
          <p class="form-view"><?php echo remove_junk($results_2['name_mod']);?></p>
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">No. Oficio:</label>
          <p class="form-view"><?php echo remove_junk($results_2['no_ofi']);?></p>
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Fecha de Ingreso:</label>
          <p class="form-view"><?php echo read_date($results_2['first_mov']);?></p>
        </td>
      </tr>
      </table>

      <table class="table">
        <tr>
          <td class="text-center" style="width: 10%;">
            <label for="data-13" class="control-label">Descripcion</label>
            <p class="form-view"><?php echo remove_junk($results_2['file_des']);?></p>
          </td>
        </tr>
      </table>

      <table class="table">
        <tr>
          <td class="text-center" style="width: 10%;">
            <label for="data-13" class="control-label">Datos</label>
            <p class="form-view"><?php echo remove_junk($results_1['file_dir']);?></p>
          </td>
          <td class="text-center" style="width: 10%;">
            <label for="data-13" class="control-label">Datos</label>
            <p class="form-view"><?php echo remove_junk($results_1['file_name']);?></p>
          </td>
        </tr>
      </table>

      <table class="table"><?php//Titulo de Familiar"?>
      <tr>
        <th class="text-center" style="width: 2%;">Documento (NOTA: Si es correcto la informacion al liberar el archivo se sube con el formato completo.)</th>
      </tr>
      </table>

      <table class="table"><?php//Titulo de Familiar"?>
      <tr>
      <div class="panel-body">
        <div class="pdf-view-div">
          <embed src= "<?php echo remove_junk($results_1['file_dir']);?>/<?php echo remove_junk($results_1['file_name']);?>">
        </div>
      </div>
      </tr>
      </table>

      <table class="table"><?php//Titulo de Familiar"?>
      <tr>
        <th class="text-center" style="width: 2%;">Respuesta.</th>
      </tr>
      </table>

      <?php if ($results_2['file_type_doc'] === '2'): // Boton Vista Subcidio/Oficios?>
        <Table class="table">
        <td class="text-center" style="width: 20%;">
          <label for="data-1">Respuesta:</label>
          <select class="form-control" name="data-1" required>
          <option value="">Selecciona</option>
          <option value="1">Rechazar</option>
          <option value="2">Aceptar</option>
          </select>
        </td>
        </Table>
      <?php endif; ?>

      <Table class="table">
        <td class="text-center" style="width: 20%;">
          <label for="data-2" class="control-label">Descripción (Maximo 1,000 Caracteres): <span id="counted">Conteo</span></label>
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-2" placeholder="Sin datos." rows="2" cols="120" maxlength="1000" autocomplete="off" required></textarea>
        </td>
      </Table>

      <Table class="table">
        <tr>
          <td class="text-center" style="width: 60%;">
          </td>
          <td class="text-center" style="width: 1%;">
            <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          </td>
          <td class="text-center" style="width: 1%;">
            <button type="submit" name="Δ-edit_sub_doc_data" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-share-alt"></span>Liberar</button>
          </td>
        </tr>
      </Table>
    </form>
  </div>
</div></div>

<?php include_once('layouts/footer.php'); ?>
