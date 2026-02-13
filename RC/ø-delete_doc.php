<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $all_photo    = find_all('media');
  //$recent_doc = find_recent_product_added('4');
  $all_tip      = find_all('tip_enc');
  $usermod      = $_SESSION["user_id"];
  $doc          = (int)$_GET['doc'];
  $prueba       = '2';

  $meses = ["","Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
  $doc          = (int)$_GET['data'];
  $doc_A     = find_by_id_ø($doc);

  $data_day           = remove_junk(ucfirst($doc_A[0]['data_day']));
  $data_month         = remove_junk(ucfirst($doc_A[0]['data_month']));
  $monthName          = $meses[$data_month];
  $data_year          = remove_junk(ucfirst($doc_A[0]['data_year']));
  $ofi_asun           = remove_junk(ucfirst($doc_A[0]['ofi_asun']));
  $ofi_num            = remove_junk(ucfirst($doc_A[0]['ofi_num']));
  $ofi_per            = remove_junk(ucfirst($doc_A[0]['ofi_per']));
  $ofi_reg            = remove_junk(ucfirst($doc_A[0]['ofi_reg']));
  $ofi_pues           = remove_junk(ucfirst($doc_A[0]['ofi_pues']));
  $sign               = remove_junk(ucfirst($doc_A[0]['sign']));
  $id_user               = remove_junk(ucfirst($doc_A[0]['id_user']));
  $select_type               = remove_junk(ucfirst($doc_A[0]['select_type']));
  $file_path               = remove_junk(ucfirst($doc_A[0]['file_path']));



  $user = get_user_byid_ø($id_user);
  $name                = remove_junk(ucfirst($user[0]['name']));
  $last1                = remove_junk(ucfirst($user[0]['ap_pat']));
  $last2                = remove_junk(ucfirst($user[0]['ap_mat']));
  $fullName           = strtoupper($name." ".$last1." ".$last2);
?>

<?php // Update
if(isset($_POST['ø-delete_doc'])){
    // if(file_exists($dir_sub)){unlink($dir_sub); $file_name_sub = 'empty';}
    // $req_fields     = array('check');
    // $check          = remove_junk($db->escape($_POST['check']));
    $date           = make_date();
    $query          = "UPDATE va_doc SET";
    $query         .=" ofi_ans = NULL, last_mov = current_timestamp()";
    $query         .=" WHERE id ='{$doc}'";
    $result         = $db->query($query);
    if($result && $db->affected_rows() === 1){
        $session->msg('s',"Documento Inhabilitado.");
        redirect('ø-control_data_requests_admin', false);
        } else {
          $session->msg('d','Error en Inhabilitar.');
          redirect('ø-control_data_requests_admin', false);
        }
    } 
  //   else{
  //     $session->msg("d", $errors);
  //     redirect('ø-control_data_requests',false);
  // }
?>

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

<!-- Codigo Revision Final 04/10/2018-->
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>


  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-heading">
      <strong><strong><span class="glyphicon glyphicon-paperclip"></span> <span>Inhabilitar</span></strong>
    </div>

<form action="ø-delete_doc?data=<?php echo($doc) ?>" method="POST" enctype="multipart/form-data">   
  <table class="table"><?php//"?>
    <tr>
      <th class="text-center" style="width: 2%;">Oficio.</th>
    </tr>
  </table>

  <?php if($select_type === '3'): ?>
    
  <table class="table"><?PHP//"?>
  <tr>
    <td class="text-center" style="width: 50%;">
      <div class="panel-body">
        <div class="pdf-view-div">
        <embed src= "<?php echo $file_path?>">
        </div>
   
      </div>
  </tr>
  </table>

  <table class="table">
    <td class="text-center" style="width: 40%;"></td>
    <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </td>
    <!-- <td class="text-center" style="width: 5%;">
      <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-alert"></span>inhabilitar</button>
      </td> -->
    <td class="text-center" style="width: 5%;">
      <button type="submit" name="ø-delete_doc" id="ipadm" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-alert"></span>inhabilitar</button>
    </td>
  </table>
  <?php else: ?>

  <table class="table"><?PHP//"?>
  <tr>
    <td class="text-center" style="width: 50%;">
    <div class="panel-body">
        <div class="pdfhtml-view-div">
          <?php
            include ('libs\generate\ø-View_helper.php');
          ?>
        </div>
   
      </div>
  </tr>
  </table>

  <table class="table">
    <td class="text-center" style="width: 40%;"></td>
    <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </td>
    <!-- <td class="text-center" style="width: 5%;">
      <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-alert"></span>inhabilitar</button>
      </td> -->
    <td class="text-center" style="width: 5%;">
      <button type="submit" name="ø-delete_doc" id="ipadm" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-alert"></span>inhabilitar</button>
    </td>
  </table>
  <?php endif ?>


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
    <button type="submit" name="ø-delete_doc" id="ipadm" disabled class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-arrow-right"></span>Continuar</button>
  </div>

</div></div></div></div>
<?php //Fin Modal ?>

</form>