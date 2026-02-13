<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  // $all_photo    = find_all('media');
  //$recent_doc = find_recent_product_added('4');
  // $all_tip      = find_all('tip_enc');
  $usermod      = $_SESSION["user_id"];

  $meses = ["","Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
  $doc          = (int)$_GET['data'];

  // $doc_ans     = find_by_id_ans_ø($doc);

  // $id_atn             = remove_junk($doc_A[0]['id_atn']);
  // $doc_ans            = find_by_id_ø($id_atn);

  $id_main = find_by_id_ø($doc);

  $ofi_num = remove_junk(ucfirst($id_main[0]['ofi_num']));
  $ofi_asun = remove_junk(ucfirst($id_main[0]['ofi_asun']));

  $ofi_ver = remove_junk(ucfirst($id_main[0]['ofi_ver']));
  $ofi_ver_num = remove_junk(ucfirst($id_main[0]['ofi_ver_num']));
  $ofi_date = remove_junk(ucfirst($id_main[0]['ofi_date']));
  $ofi_reg = remove_junk(ucfirst($id_main[0]['ofi_reg']));
  $ofi_reg_mun = remove_junk(ucfirst($id_main[0]['ofi_reg_mun']));
  $select_type = remove_junk($id_main[0]['select_type']);
  $ofi_per = remove_junk($id_main[0]['ofi_per']);
  $id_atn = remove_junk($id_main[0]['id_atn']);
  $data_dayMain           = remove_junk(ucfirst($id_main[0]['data_day']));
  $data_monthMain         = remove_junk(ucfirst($id_main[0]['data_month']));
  $data_yearMain          = remove_junk(ucfirst($id_main[0]['data_year']));

  $doc_ans            = find_by_id_ans_ø($id_atn);


  $id_user            = remove_junk(ucfirst($doc_ans[0]['id_user']));
  $userInfo          = get_user_byid_ø($id_user);
  $name              = remove_junk(ucfirst($userInfo[0]['name']));
  $ap_pat            = remove_junk(ucfirst($userInfo[0]['ap_pat']));
  $ap_mat            = remove_junk(ucfirst($userInfo[0]['ap_mat']));
  $fullName          = strtoupper($name." ".$ap_pat." ".$ap_mat);
  $sign              = remove_junk($userInfo[0]['sign_image'].".png");

  $data_day           = remove_junk(ucfirst($doc_ans[0]['data_day']));
  $data_month         = remove_junk(ucfirst($doc_ans[0]['data_month']));
  $data_year          = remove_junk(ucfirst($doc_ans[0]['data_year']));
  $respuesta          = remove_junk(ucfirst($doc_ans[0]['respuesta']));
  $mas_info           = remove_junk(ucfirst($doc_ans[0]['mas_info']));
  $ofi_doc            = remove_junk(ucfirst($doc_ans[0]['ofi_doc']));
  $id_doc             = remove_junk(ucfirst($doc_ans[0]['id_doc']));

  $puesto             = remove_junk(strtoupper($doc_ans[0]['puesto']));
  
  $respuesta_1 = "data:image/svg;base64," . base64_encode(file_get_contents($respuesta));
  $respuesta_1 =   $respuesta;

  $delimiter = "-";
  $data = explode($delimiter, $ofi_date);

  $fechaDoc = $data[2]." de ".$meses[(int)$data[1]]." de ".$data[0]; 

  $fechaMain = $data_dayMain." de ".$meses[(int)$data_monthMain]." de ".$data_yearMain;  

  $fecha = $data_day." de ".$meses[(int)$data_month]." de ".$data_year;  

  $fecha1 = $data_day." de ".$meses[(int)$data_month]." de ".$data_year;


  if($select_type === '1'){
    $s_info = "habilitación";
  }else{
    $s_info = "inhabilitación";
  }
?>

<!-- Codigo Revision Final 04/10/2018-->
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
        <strong><span class="glyphicon glyphicon-link"></span><span>Visor de Documentos</span></strong>
        <div class="pull-right">
        <a id="downloadBtn" data-toggle="modal" data-target="#loadingModal" class="btn btn-success"><span class="glyphicon-btn-xl glyphicon-download"></span>Descargar</a>
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
      </div>
      <div class="panel-body">
        <div class="pdfhtml-view-div">
        <?php
        if($select_type === '0'){
          include ('libs\generate\ø-View_helperFinal.php');
        }else{
          include ('libs\generate\ø-View_helperFinal_admin.php');
        }
        ?>
        </div>
      </div>
  </div></div></div></div>


<div id="loadingModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h3 class="modal-title" id="ModalbuttonLabel">
          <strong><span class="glyphicon glyphicon-alert"></span> <span>Espere un Momento</span></strong>
        </h3>
      </div>

      <div class="modal-body text-center">
        <h1>Generando Vista Previa</h1>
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

            // Redirect to the PHP file that generates the PDF
            // console.log("ø-generate_helperfinal.php?doc=<?php echo($id_main[0]['id']) ?>")
            window.location.href = "ø-generate_helperfinal.php?doc=<?php echo($id_main[0]['id']) ?>";
            
            // Hide modal after a few seconds (optional fallback)
            setTimeout(() => {
                $('#loadingModal').modal('hide');
            }, 10000); // hides after 10s if download dialog appears
        });
    </script>



<?php include_once('layouts/footer.php'); ?>
