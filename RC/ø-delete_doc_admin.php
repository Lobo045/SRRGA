<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $all_photo    = find_all('media');
  //$recent_doc = find_recent_product_added('4');
  $all_tip      = find_all('tip_enc');
  $usermod      = $_SESSION["user_id"];
  $doc          = (int)$_GET['id'];
  $sub          = $_GET['sub'];
  $docs_view    = docs_table_view_i('d_cont_doc',$doc);
  $user         = current_user();
  $prueba       = '2';

  $meses = ["","Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
  $id          = (int)$_GET['data'];
  $doc_A     = find_by_id_ø($id);

  // $id             = remove_junk(ucfirst($doc_A[0]['id']));
  $data_day       = remove_junk(ucfirst($doc_A[0]['data_day']));
  $data_month     = remove_junk(ucfirst($doc_A[0]['data_month']));
  $monthName      = $meses[$data_month];
  $data_year      = remove_junk(ucfirst($doc_A[0]['data_year']));
  $ofi_asun       = remove_junk(ucfirst($doc_A[0]['ofi_asun']));
  $ofi_num        = remove_junk(ucfirst($doc_A[0]['ofi_num']));
  $ofi_per        = remove_junk(ucfirst($doc_A[0]['ofi_per']));
  $ofi_reg        = remove_junk(ucfirst($doc_A[0]['ofi_reg']));
  $ofi_pues       = remove_junk(ucfirst($doc_A[0]['ofi_pues']));
  $sign           = remove_junk(ucfirst($doc_A[0]['sign']));
  $file_path      = remove_junk(ucfirst($doc_A[0]['file_path']));
  $select_type    = remove_junk($doc_A[0]['select_type']);


  $id_atn         = remove_junk(ucfirst($doc_A[0]['id_atn']));

  $info_users     = search_informatica();

  $Day            = date('d');
  $Month          = date('m');
  $Year           = date('Y');
    
?>

<?php // Update
if(isset($_POST['ø-delete_doc_admin'])){
    $comment = remove_junk($db->escape($_POST['comment']));
    // if(file_exists($dir_sub)){unlink($dir_sub); $file_name_sub = 'empty';}
    // $req_fields     = array('check');
    // $check          = remove_junk($db->escape($_POST['check']));
    $date           = make_date();
    $query          = "UPDATE va_doc SET";
    $query         .=" ofi_ans = 9, ofi_comment = '{$comment}', last_mov = current_timestamp()";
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

<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<form method="post" action="ø-delete_doc_admin?id=<?php echo($id) ?>" enctype="multipart/form-data" class="clearfix">
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
      <table class="table">
        <tr><th class="text-center" style="width: 100%;"></th></tr>  
        <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>  
    </table>
    <table class="table">
            <!-- <td class="text-center"  style="width: 40%;">
      </td> -->
            <td class="text-center"  style="width: 20%;"></td>
  </table>
    <table class="table">
      <tr>
      <td>
      <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="comment" placeholder="Comentarios (opcional)" rows="3" cols="130" maxlength="750" autocomplete="off"><?php echo remove_junk($ent_edit['rep_ent']);?></textarea>
      </td>
      </tr>
    </table>
    </table> 
    </form>

    <table class="table">
          <tr><th class="text-center" style="width: 30%;">Oficios :</th></tr>
    </table> 

      <table class="table">
        <td class="text-center" style="width: 10%;"></td>
        
        <td class="text-center" style="width: 10%;">
        <label>Archivo Oficio Uno:</label>
        <p class="form-view">
          <a href="ø-view_doc?data=<?php echo $id; ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>
        <td class="text-center" style="width: 10%;"></td>
        
        <td class="text-center" style="width: 10%;">
        <label>Archivo Oficio Dos:</label>
        <p class="form-view">
          <a href="ø-view_docB?data=<?php echo $id; ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>

            <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
      <button type="submit" name="ø-delete_doc_admin" id="ipadm" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-alert"></span>inhabilitar</button>
      </td>
    </table>
      </table>
    

  </div></div></div></div>
<?php include_once('layouts/footer.php'); ?>