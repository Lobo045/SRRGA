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
  $user         = current_user();

  $meses = ["","Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
  $doc          = (int)$_GET['data'];
  $doc_A     = find_by_id_ø($doc);

  $id             = remove_junk(ucfirst($doc_A[0]['id']));
  $data_day       = remove_junk(ucfirst($doc_A[0]['data_day']));
  $data_month     = remove_junk(ucfirst($doc_A[0]['data_month']));
  $monthName      = $meses[$data_month];
  $data_year      = remove_junk(ucfirst($doc_A[0]['data_year']));
  $ofi_asun       = remove_junk(ucfirst($doc_A[0]['ofi_asun']));
  $ofi_num     = remove_junk(ucfirst($doc_A[0]['ofi_num']));
  $ofi_per      = remove_junk(ucfirst($doc_A[0]['ofi_per']));
  $ofi_reg       = remove_junk(ucfirst($doc_A[0]['ofi_reg']));
  $ofi_reg_mun        = remove_junk(ucfirst($doc_A[0]['ofi_reg_mun']));
  $ofi_pues        = remove_junk(ucfirst($doc_A[0]['ofi_pues']));
  $ofi_ver        = remove_junk(ucfirst($doc_A[0]['ofi_ver']));
  $ofi_ver_num       = remove_junk(ucfirst($doc_A[0]['ofi_ver_num']));
  $ofi_archUp           = remove_junk(ucfirst($doc_A[0]['ofi_archUp']));
  $file_path      = remove_junk(ucfirst($doc_A[0]['file_path']));
  $id_atn         = remove_junk(ucfirst($doc_A[0]['id_atn']));
  $select_type    =remove_junk($doc_A[0]['select_type']);
  $ofi_date    =remove_junk($doc_A[0]['ofi_date']);


  $ofi_archUp         = remove_junk(ucfirst($doc_A[0]['ofi_archUp']));
  $ofi_ver            = remove_junk(ucfirst($doc_A[0]['ofi_ver']));
  $ofi_reg_mun        = remove_junk(ucfirst($doc_A[0]['ofi_reg_mun']));
  $ofi_ver_num       = remove_junk(ucfirst($doc_A[0]['ofi_ver_num']));
  $ofi_archUp           = remove_junk(ucfirst($doc_A[0]['ofi_archUp']));
  $file_path      = remove_junk(ucfirst($doc_A[0]['file_path']));

  $info_users     = search_informatica();

  $inhum           = find_by_id_ans_ø($id_atn);
    
?>

<?php
if(isset($_POST['ø-reply_doc_ans2?data='.$id])){

  global $db;
  $sql1   =" UPDATE va_doc";
  $sql1  .=" SET ofi_ans = 10";
  $sql1  .=" WHERE id = {$doc};";
  $db->query($sql1);

  redirect('ø-control_data_requests_admin',false);
  }
?>

<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<form method="post" action="ø-reply_doc_ans2?data=<?php echo $id ?>" enctype="multipart/form-data" class="clearfix">
  <div class="row"><div class="col-md-12"><div class="panel panel-default">

      <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de Oficio:<?php echo($id) ?></th></tr>
    </table>

    <table class="table">
    <table class="table">
      <td class="text-center" style="width: 5%;">
        <label for="data-OfNum">Numero de oficio:</label>
        <text class="form-control text-center"><?php echo $ofi_num?></text>
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="data-Tipo">Tipo de Acta</label>
        <text class="form-control text-center"><?php echo $ofi_ver?></text>
      </td>

      <td class="text-center" style="width: 2%;">
        <label for="data-Tipo">Numero de Acta</label>
        <text class="form-control form-number text-center"><?php echo $ofi_ver_num?></text>
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-Day" class="control-label">Fecha:</label><br>
      <text class="form-control form-number text-center"><?php echo $ofi_date?></text>
      </td>
    </table> 

    <table class="table">
      <td class="text-center" style="width: 10%;">
      <label for="data-8">Oficialia: </label>
      <text class="form-control"><?php echo $ofi_reg?></text>
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="data-8">Municipio: </label>
      <text class="form-control"><?php echo $ofi_reg_mun?></text>
      </td>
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
        
        <td class="text-center" style="width: 10%;">
        <label>Archivo Oficio Dos:</label>
        <p class="form-view">
          <a href="ø-view_docB?data=<?php echo $id; ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>
        
        <td class="text-center" style="width: 10%;">
        <label>Archivo Oficio Tres:</label>
        <p class="form-view">
          <a href="ø-view_doc_done?data=<?php echo $inhum[0]['id'];?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>

            <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="ø-reply_doc_ans2?data=<?php echo $id ?>" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok"></span> Validar</button>
      </td>
    </table>
      </table>
  </div></div></div></div>
</form>

<?php include_once('layouts/footer.php'); ?>