<?php
  $page_title = 'Inhabilitar';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user           = current_user();
  $area_visible  = remove_junk(ucfirst($user['user_dept']));
  $usfix          = remove_junk(ucfirst($user['id']));
  $recent_model   = join_docs_table_recent_Δ();
  $all_typedoc    = find_allactive('d_type_doc');
  $usermod        = $_SESSION["user_id"];
  $doc_delete     = find_by_id('d_sub_cont_doc',(int)$_GET['data']);
  $doc_concept    = find_by_id('d_type_concept',(int)$doc_delete['concept']);
  $select_type    = $_GET['type'];
  $id             = remove_junk($doc_delete['id']);
  $file_dir_sub   = remove_junk($doc_delete['file_dir']);
  $file_name_sub  = remove_junk($doc_delete['file_name']);
  $dir_sub        = $file_dir_sub.'/'.$file_name_sub;

  $id_pdf            = $doc_delete["pdf_id"];

  if($id_pdf != NULL){
    $pdf_result        = Δ_table_sql($doc_delete["pdf_id"]);
    $area1              = remove_junk(ucfirst($pdf_result[0]['area']));
      $select_type1       = remove_junk(ucfirst($pdf_result[0]['select_type']));
      $data_id_int       = remove_junk(ucfirst($pdf_result[0]['data_id_int']));
      $userposition_t    = remove_junk(ucfirst($pdf_result[0]['userposition_t']));
      $useradd_t         = remove_junk(ucfirst($pdf_result[0]['useradd_t']));
      $data_20           = remove_junk(ucfirst($pdf_result[0]['data_20']));
      $data_4_t          = remove_junk(ucfirst($pdf_result[0]['data_4_t']));
      $data_11_f         = remove_junk(ucfirst($pdf_result[0]['data_11_f']));
      $data_us_applicant = remove_junk(ucfirst($pdf_result[0]['data_us_applicant']));
      $NoOficioFinal     = remove_junk(ucfirst($pdf_result[0]['NoOficioFinal']));
      $redaccion         = remove_junk(ucfirst($pdf_result[0]['redaccion']));
      $date_mouth        = remove_junk(ucfirst($pdf_result[0]['date_mouth']));
      $date_year         = remove_junk(ucfirst($pdf_result[0]['date_year']));
      $data_9            = remove_junk(ucfirst($pdf_result[0]['data_9']));
      $date_ofi          = remove_junk(ucfirst($pdf_result[0]['date_ofi']));
      $file_type_rep     = remove_junk(ucfirst($results_sub['file_type_rep']));

      $sign                   = remove_junk(ucfirst($pdf_result[0]['sign']));
      $nombreImagen_1         = remove_junk(ucfirst($pdf_result[0]['foto1']));
      $nombreImagen_2         = remove_junk(ucfirst($pdf_result[0]['foto2']));
      $nombreImagen_3         = remove_junk(ucfirst($pdf_result[0]['foto3']));
      $nombreImagen_4         = remove_junk(ucfirst($pdf_result[0]['foto4']));
  }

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

<?php 
if($doc_delete['us_add'] <> $usfix)
{
  $session->msg('d','No es el Usuario que Publico.'); 
  redirect('Δ-control_sub_data_requests',false);
}
elseif($doc_delete['doc_sol'] === '4')
{
  $session->msg('d','No se puede Inhabilitar ya que esta Publicada.'); 
  redirect('Δ-control_sub_data_requests',false);
}
elseif($doc_delete['doc_sol'] === '5')
{
  $session->msg('d','No se puede Inhabilitar ya que esta Publicada.'); 
  redirect('Δ-control_sub_data_requests',false);
}

elseif($doc_delete['visible'] === '1')
{
  $session->msg('d','No se puede Inhabilitar ya que esta Publicada.'); 
  redirect('Δ-control_sub_data_requests',false);
}
elseif($doc_delete['file_dept_assign'] <> $area_visible){
  $session->msg('d','No pertenece al Area asignada.'); 
  redirect('Δ-control_sub_data_requests',false);
}
elseif($doc_delete['file_dept_assign'] === $area_visible){echo'';}
elseif ($doc_delete['doc_sol'] === '2'){echo'';}
elseif ($doc_delete['doc_sol'] === '6'){echo'';}
elseif ($doc_delete['us_add'] === $usfix){echo'';}
?>

<?php // Update
if(isset($_POST['Δ-delete_doc?data='.$id.''])){
  if(empty($errors)){
    if(file_exists($dir_sub)){unlink($dir_sub); $file_name_sub = 'empty';}
    $req_fields     = array('check');
    $check          = remove_junk($db->escape($_POST['check']));
    $date           = make_date();
    $query          = "UPDATE d_sub_cont_doc SET";
    $query         .=" file_name='{$file_name_sub}',file_name='{$file_name_a}',us_disable='{$usermod}',fech_disable='{$date}',check_disable='{$check}',active='0'";
    $query         .=" WHERE id ='{$id}' AND active='1' AND doc_sol IN ('2','3','6')";
    $result         = $db->query($query);
    if($result && $db->affected_rows() === 1){
        $session->msg('s',"Documento Inhabilitado.");
        redirect('Δ-control_sub_data_requests', false);
        } else {
          $session->msg('d','Error en Inhabilitar.');
          redirect('Δ-control_sub_data_requests', false);
        }
    } else{
      $session->msg("d", $errors);
      redirect('Δ-control_sub_data_requests',false);
  }
}
?>

<!-- Codigo Revision Final 04/10/2018-->
<?php include_once('layouts/header.php'); ?>

<?php include_once('layouts/header.php'); ?>
<script>
		function habilitar1(value)
		{
			if(value==true)
			{
				// habilitamos
				document.getElementById("ipadm").disabled=false;
			}else if(value==false){
				// deshabilitamos
				document.getElementById("ipadm").disabled=true;
			}
		}
</script>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>


  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-heading">
      <strong><strong><span class="glyphicon glyphicon-paperclip"></span> <span>Inhabilitar</span></strong>
    </div>

<form action="Δ-delete_sub_doc?data=<?php echo $doc_delete['id']; ?>" method="POST" enctype="multipart/form-data">   
  <table class="table"><?php//"?>
    <tr>
      <th class="text-center" style="width: 2%;">Oficio.</th>
    </tr>
  </table>

  <table class="table"><?PHP//"?>
  <tr>
    <td class="text-center" style="width: 50%;">
    <div class="panel-body">
       <?php if($id_pdf != NULL): ?>
        <div class="pdfhtml-view-div">
          <?php   
            include ('libs\generate\Δ-sub_helperViewB.php');
          ?>
        </div>
         <?php else: ?>
        <div class="pdf-view-div">
            <embed src= "<?php echo remove_junk($doc_delete['file_dir']);?>/<?php echo remove_junk($doc_delete['file_name']);?>">
        </div>
        <?php endif ?>
      </div>
  </tr>
  </table>

  <table class="table">
    <td class="text-center" style="width: 40%;"></td>
    <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </td>
    <td class="text-center" style="width: 5%;">
      <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-alert"></span>inhabilitar</button>
      </td>
  </table>

<?PHP//div Modal Entrega?>
<div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
  <div class="modal-header">
    <h3 class="modal-title" id="ModalbuttonLabel">
    <strong><span class="glyphicon glyphicon-alert"></span>  <span>Atencion!</span></strong>
    </h3>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
    </button>
  </div>
  <div class="modal-body">
    <h4>Desea inhabilitar esta entrada?</h4>
    <p>Se eliminara el documento y la respuesta se Inhabilitara.</p>
    <table class="table table-striped">
      <tr>
        <td class="text-center" style="width: 5%;">
          <label for="check" class="control-label">Si, inhabilitar la entrada:</u></label>
          <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="check" value='1'>
        </td>
      </tr>
    </table>
  </div>

  <div class="modal-footer">
    <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Cancelar</button>
    <button type="submit" name="Δ-delete_doc?data=<?php echo $doc_delete['id']; ?>" id="ipadm" disabled class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-arrow-right"></span>Continuar</button>
  </div>

</div></div></div></div>
<?php //Fin Modal ?>

</form>


  </div></div></div>




<?php include_once('layouts/footer.php'); ?>
