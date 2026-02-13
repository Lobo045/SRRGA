<?php
  $page_title = 'Invalidar';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $all_typedoc  = find_allactive('d_type_doc');
  $user         = current_user();
  $area         = remove_junk(ucfirst($user['user_dept']));
  $useradd      = $_SESSION["user_id"];
  $data         = (int)$_GET['data'];
  $doc          = (int)$_GET['doc'];
  $docs_view    = invalidate_doc_view('d_sub_cont_doc',$doc);

  $results_sub      = find_table_n_foreach('d_sub_cont_doc',$doc);
  $id_pdf            = remove_junk(ucfirst($results_sub['pdf_id']));

  if($id_pdf != NULL){
    $pdf_result        = Δ_table_sql($id_pdf );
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
  }
?>

<?php 
if($docs_view['doc_sol'] == 4 || $docs_view['doc_sol'] == 6 ){echo'';}
elseif ($docs_view['doc_sol'] <> 4 || $docs_view['doc_sol'] <> 6 )
{$session->msg('d','No se puede invalidar el documento.'); 
  redirect('Δ-control_data_requests',false);}
?>

<?php 
  $fetch_last = read_date($docs_view['last_mov']);
  $d_us_add = find_connect_active('users',$docs_view['us_add']); foreach ($d_us_add as $usad): 
  $us_cord = remove_junk($usad['user_per']).' '.($usad['name']).' '.($usad['ap_pat']).' '.($usad['ap_mat']);
  endforeach;
          
  $d_us_area = find_connect_active('user_area',$docs_view['file_dept_assign']); foreach ($d_us_area as $usare): 
  $us_are = remove_junk($usare['area_name']);
  endforeach;

  $data_text = 'Se invalida el oficio de esta petición a '.$us_cord.' del área '.$us_are.' con fecha de Movimiento de '.$fetch_last.' por un error presente, favor de revisar y validar el documento nuevamente.';
?>

<?php // Update
if(isset($_POST['Δ-invalidate_doc?data='.$data.'&doc='.$doc.''])){
  if(empty($errors)){
    $req_fields     = array('check');
    $check          = remove_junk($db->escape($_POST['check']));
    $data_01        = $data;
    $data_02        = $data_text;
    $date           = make_date();
    $query          = "UPDATE d_sub_cont_doc SET";
    $query         .=" file_type_rep='1',doc_sol='1',visible='0',active='1'";
    $query         .=" WHERE id ='{$doc}' AND active='1' AND doc_sol IN ('4','6')";
    $result         = $db->query($query);
    if($result && $db->affected_rows() === 1){
        $insert_data = insert_invalidate($data_01,$data_02,$date,$useradd,$area,'1');
        $session->msg('s',"Documento Invalidado.");
        redirect('Δ-reply_doc?data='.$data, false);
        } else {
          $session->msg('d','Error en Invalidar.');
          redirect('Δ-reply_doc?data='.$data, false);
        }
    } else{
      $session->msg("d", $errors);
      redirect('Δ-reply_doc?data='.$data, false);
  }
}
?>

<!-- Codigo Revision Final 04/10/2018-->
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
      <strong><strong><span class="glyphicon glyphicon-remove-circle"></span> <span>Invalidar Oficio</span></strong>
      <div class="pull-right">
          <?php if($id_pdf != NULL): ?>
            <a id="downloadBtn" data-toggle="modal" data-target="#loadingModal" class="btn btn-success"><span class="glyphicon-btn-xl glyphicon-download"></span>Descargar</a>
          <?php endif ?>
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
    </div>

<form action="Δ-invalidate_doc?data=<?php echo $data; ?>&doc=<?php echo $doc; ?>" method="POST" enctype="multipart/form-data">   
  <table class="table"><?php//"?>
    <tr>
      <th class="text-center" style="width: 2%;">Oficio:</th>
    </tr>
  </table>

  <div class="panel-body">
    <?php if($id_pdf == NULL): ?>
    <div class="pdf-view-div">
        <embed src= "<?php echo remove_junk($docs_view['file_dir']);?>/<?php echo remove_junk($docs_view['file_name']);?>">
    </div>
    <?php else: ?>
    <div class="pdfhtml-view-div">
    <?php
      include ('libs\generate\Δ-sub_helperViewB.php');
    ?>
    </div>
    <?php endif ?>
  </div>


  <table class="table">
    <td class="text-center" style="width: 40%;"></td>
    <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </td>
    <td class="text-center" style="width: 5%;">
      <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-alert"></span>Invalidar</button>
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
    <h4>Desea invalidar el documento?</h4>
    <p>El documento presente será regresado al coordinador para su revisión.</p>
    <table class="table table-striped">
      <tr>
        <td class="text-center" style="width: 5%;">
          <label for="check" class="control-label">Si, invalidar el Oficio:</u></label>
          <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="check" value='1'>
        </td>
      </tr>
    </table>
    <table class="table"><?PHP//Nombre?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Respuesta Automática:</label>
          <p class="form-view"><?php echo $data_text;?></p>
        </td>
      </tr>
    </table>
  </div>

  <div class="modal-footer">
    <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Cancelar</button>
    <button type="submit" name="Δ-invalidate_doc?data=<?php echo $data; ?>&doc=<?php echo $doc; ?>" id="ipadm" disabled class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-arrow-right"></span>Continuar</button>
  </div>

</div></div></div></div>
<?php //Fin Modal ?>

</form>


  </div></div></div>

    <div id="loadingModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h3 class="modal-title" id="ModalbuttonLabel">
          <strong><span class="glyphicon glyphicon-alert"></span> <span>Espere un Momento</span></strong>
        </h3>
      </div>

      <div class="modal-body text-center">
        <h1>Generando PDF</h1>
        <p><img src="libs/images/loader/preloader.gif" width="100" height="100" alt="Cargando"></p>
      </div>

      <div class="modal-footer"></div>

    </div>
  </div>
</div>

    <script>
        document.getElementById("downloadBtn").addEventListener("click", function() {
            // Show the modal
            document.getElementById("loadingModal").style.display = "flex";

            window.location.href = "Δ-generate_pdf_2?doc=<?php echo($doc) ?>";
            
            setTimeout(() => {
                $('#loadingModal').modal('hide');
            }, 5000);
        });
    </script>



<?php include_once('layouts/footer.php'); ?>
