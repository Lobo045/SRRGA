<?php  
defined('SITE_ROOT'); ?>
<?php
 
  $page_title = 'Generar Oficio Vista Previa';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page

  page_require_level(9);
  $user             = current_user();
  $useradd          = $_SESSION["user_id"];
  $us_name          = remove_junk(ucfirst($user['name'],$user['ap_pat'],$user['ap_mat']));
  $urank            = remove_junk(ucfirst($user['user_level']));
  $area             = remove_junk(ucfirst($user['user_dept']));
  $uaenc            = remove_junk(ucfirst($user['user_enc']));
  $results          = join_Δ_table_o_edit('D_cont_doc',(int)$_GET['data'],'1'); //Reviusar ya que este no cuenta con Type
  $results_insert   = data_Δ_incert((int)$_GET['data']);

  $id               = remove_junk($results['id']);
  $all_depto        = find_allactive('user_area');
  $data_id          = $_GET['data'];
  $useradd          = $_SESSION["user_id"];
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
  $data_9           = $doc_sub_reply['data_position'];
  $data_11          = $doc_sub_reply['data_submitted'];
  $data_12          = $doc_sub_reply['no_ofi_dep'];
  $data_13          = $doc_sub_reply['mounth_doc'];
  $data_14          = $doc_sub_reply['year_doc'];
  $data_20          = $doc_sub_reply['data_service_n'];
  $data_21          = $doc_sub_reply['data_depen'];
  //Numero de oficio 
  $data_22          = $doc_sub_reply['no_ofi_dep'];


  $data_15          = $doc_sub_reply['data_submitted_sub'];
  $data_16          = $doc_sub_reply['data_per_sub'];
  $data_17          = $doc_sub_reply['data_name_sub'];
  $data_18          = $doc_sub_reply['data_appat_sub'];
  $data_19          = $doc_sub_reply['data_apmat_sub'];


  $data_4_NO        = $doc_sub_reply['no_ofi'];
  // $data_4_NS        = $doc_sub_reply['no_ofi'];
  $select_type      = $doc_sub_reply['data_type'];
  $data_id_int      = $doc_sub_reply['data_id_int'];        //No Control
  $block_button     = count_block_rev_sub_data_Δ('d_sub_cont_doc',$id,$area,$useradd);

  $reply_log    = join_Δ_table_log_contr((int)$_GET['data']);
  $fecha_mod    = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-15 min'));


  if($results['no_ofi'] <= 6){
    if($results['data_year'] === '2026'){
      $temp = get_sub_nums(remove_junk($results['no_ofi'])); 
      $NoSubsidio = $temp[0]['ofi_num'];
    }else{
      $NoSubsidio = $sql_NoOficio[$results['no_ofi']];
    }
  }else{
    $NoSubsidio = $results['no_ofi'];
  }

?>

<?php foreach ($reply_log as $datec): $date_incert = read_date_24h($datec['last_mov']); endforeach;
  $log_secure = join_Δ_log_table((int)$_GET['data'],$useradd,$area);
  $date_log   = make_date();
  if($log_secure['COUNT(*)'] === '0'){
    $log_view = insert_log_Δ($id,$useradd,$area,'1',$date_log);
  }
  else{
    if($date_incert < $fecha_mod){
      $count_add  = ($log_secure['count_log'] + 1); 
      $log_view   = update_log_Δ($id,$useradd,$area,$count_add,'1',$date_log);}
  }
?>

<?php //Bloqueo Oficio Presentado
  if ($block_button['file_type_rep'] === NULL || $block_button['file_type_rep'] === '0'){
    echo'';
  }
  else {
    $session->msg('d','El oficio ya ha sido presentado.');
    redirect('Δ-control_sub_data_requests', false);
  }
?>

<?php
  if(isset($_POST['Δ-rev_sub_doc_data'])){
      global $db; 
  $req_fields = array();
   validate_fields($req_fields);
  if(empty($errors)){
    $us_name        = remove_junk($user['name'], $user['ap_pat'],$user['ap_mat']);
    //$data_01      = remove_junk($db->escape($_POST['data-1']));
    $type_doc       = remove_junk($results['file_type_doc']);             // Subsidios / Oficios
    $depto_assig    = remove_junk($results_insert['file_dept_assign']);   //Depto Asignado
    $data_04        = NULL;         //No Oficio se deja NULL no se usa de momento
    $data_02        = NULL;         //Descripcion de Respuesta
    $data_03        = remove_junk($results['id']);                        //Identificador
    $Month          = date('m');
    $Year           = date('Y');
    $new_name       = randString(8).'0'.'.pdf';
    $dir            = "uploads/docs/S/Data-R"."/".$Year."/".$Month;
    $name           = "$new_name";
    $visible_doc    = "0";
    

    //if($data_01 === '1'){//Rechazado Subsidios / Oficios
      //$data_04        = '5';
      //$data_15        = '5';//Solucion fuera de la copia
      //$depto_assig    = '0';
    //}
    //else{//Aceptado
      //$data_04        = '2';
      //$data_15        = '2';//Solucion fuera de la copia
      //$depto_assig    = remove_junk($results_insert['file_dept_assign']);
    //}

    include ('libs\generate\Δ-helper_file_2.php');

    $sql  = "INSERT INTO d_sub_cont_pdf (id_doc, file_type_doc, nombre_pdf , select_type, area, data_id_int, userposition_t, useradd_t, data_20, data_4_t, data_11_f, data_us_applicant, NoOficioFinal, redaccion, date_mouth, date_year, data_9, date_ofi, sign, foto1, foto2, foto3, foto4)";
    $sql .= "VALUES ($id,1, '{$new_name}', {$select_type}, $area, '{$data_id_int}', '{$userposition_t}', '{$useradd_t}', '{$data_20}', '{$data_4_t}', '{$data_11_f}', '{$data_us_applicant}','{$NoOficioFinal}','{$redaccion}', '{$date_mouth}','{$date_year}','{$data_9}','{$date_ofi}','{$sign}','{$nombreImagen_1}','{$nombreImagen_2}','{$nombreImagen_3}', '{$nombreImagen_4}');";
    $db->query($sql);

    $temp = latest_sub_pdf();
    $idpdf = (int)$temp[0][0];

    $query  = "INSERT INTO d_sub_cont_doc (";
    $query .="id_sub,file_des_rep,doc_sol,us_add,first_mov,last_mov,file_dept_assign,file_type_doc,active,file_name,file_type,file_dir,file_name_int,file_type_rep,visible,pdf_id";
    $query .=") VALUES ("; 
    $query .="'{$data_03}','{$data_02}','2','{$useradd}','{$date}','{$date}','{$area}','{$type_doc}','1','{$new_name}','application/pdf','{$dir}','{$data_04}','2','{$visible_doc}', {$idpdf}";
    $query .=")"; 
    if($db->query($query)){

      if (!file_exists($new_name)) {
        mkdir($dir, 0777, true);
      }
      $bytes = file_put_contents($dir."/".$name, $contenido);
      //$insert_data = insert_data_Δ($data_01,$data_02,$data_03,$data_04,$useradd,$date);
      $session->msg('s',"Documento vista previa generado");
      redirect('Δ-rev_sub_data?data='.$data_id, false);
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
      <strong><span class="glyphicon-panel glyphicon-copy"></span><span>Generar oficio vista previa <?php print_r($idpdf) ?></span></strong>
    </div>
    <form method="post" action="Δ-rev_sub_doc_data?data=<?php echo $id?>" class="clearfix">
      <table class="table"><?php//Titulo de Suscrito"?>
      <tr>
        <th class="text-center" style="width: 2%;">Nota: <?php print_r($ofi[0]["ofi_num"])?></th>
      </tr>
      </table>

      <table class="table"><?PHP//Nombre Suscrito"?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <p class="form-view">Se va a generar una vista previa del documento para esta peticion, el oficio no sera valido y no presentara la firma hasta que valide que sean los datos correctos, una vez generado busque el oficio Vista Previa en Oficios de Contestación para revisar el documento.</p>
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
            <button type="submit" name="Δ-rev_sub_doc_data" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-file"></span>Generar</button>
          </td>
        </tr>
      </Table>
    </form>
  </div>
</div></div>


<?PHP//div Modal Carga?>
  <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
    <div class="modal-header">
      <h3 class="modal-title" id="ModalbuttonLabel">
      <strong><span class="glyphicon glyphicon-alert"></span>  <span>Espere un Momento</span></strong>
      </h3>
    </div>
    <div class="modal-body">
    <div align="center"><h1>Generando PDF</h1></div>
    <div align="center"><p><img src="libs\images\loader\preloader.gif" width="100" height="100" alt="Charge"></p></div>
    </div>

    <div class="modal-footer">

    </div>

  </div></div></div></div>
<?php //Fin Modal ?>

<?php include_once('layouts/footer.php'); ?>
