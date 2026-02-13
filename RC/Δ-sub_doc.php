<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user             = current_user();
  $area             = remove_junk(ucfirst($user['user_dept']));
  $all_photo    = find_all('media');
  //$recent_doc = find_recent_product_added('4');
  $all_tip      = find_all('tip_enc');
  $usermod      = $_SESSION["user_id"];
  $doc          = (int)$_GET['doc'];
  $sub          = $_GET['sub'];
  $docs_view    = docs_sub_table_view('d_sub_cont_doc',$doc);
  $prueba       = '2';

  $doc          = (int)$_GET['doc'];
  $results_sub      = find_table_n_foreach('d_sub_cont_doc',$doc);
  $id_pdf            = remove_junk(ucfirst($results_sub['pdf_id']));

  if($id_pdf != NULL){
    $pdf_result        = Δ_table_sql($id_pdf);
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

?>

<!-- Codigo Revision Final 04/10/2018-->
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<?php if($prueba === '2'): //Prueba?>
  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
        <strong><span class="glyphicon glyphicon-link"></span><span>Visor de Documentos <?php?> </span></strong>
        <div class="pull-right">
          <?php if($id_pdf != NULL): ?>
            <a id="downloadBtn" data-toggle="modal" data-target="#loadingModal" class="btn btn-success"><span class="glyphicon-btn-xl glyphicon-download"></span>Descargar</a>
          <?php endif ?>
            <a class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
        </div>
      </div>
      <div class="panel-body">
        <?php if($id_pdf != NULL): ?>
        <div class="pdfhtml-view-div">
        <?php
          include ('libs\generate\Δ-sub_helperViewB.php');
        ?>
        </div>
        <?php else: ?>
        <div class="pdf-view-div">
            <embed src= "<?php echo remove_junk($docs_view['file_dir']);?>/<?php echo remove_junk($docs_view['file_name']);?>">
        </div>
        <?php endif ?>
      </div>
  </div></div></div></div>
<?php endif; //Prueba?>


<?php if($prueba === '1'): //Prueba?>
  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-heading">
      <strong><img class="img-ico" src=".\libs\css\img\W\equip.png"><span>Agregar Documento</span></strong>
    </div>
    <form action="0-add_doc.php" method="POST" enctype="multipart/form-data">
      <table class="table table-bordered" style="border-collapse: collapse; width: 100%;">
        <td class="text-center" style="width: 20%;">
          <label for="name-mod">Nombre:</label>
          <input type="text" class="form-control" name="name-mod" placeholder="Nombre del Archivo" required>
        </td>
        <td class="text-center" style="width: 20%;">
          <label for="Mark">Tipo de Documento:</label>
          <select class="text-center form-control" name="product-mark" required>
          <option value="">Selecciona una Documento</option>
          <?php  foreach ($all_tip as $mak): ?>
          <option value="<?php echo (int)$mak['id']; ?>" <?php if($product['pro_mark'] === $mak['id']): echo "selected"; endif; ?> >
          <?php echo remove_junk($mak['name_tip']); ?></option>
          <?php endforeach; ?>
          </select>
        </td>
      </table> 
      <table class="table table-bordered" style="border-collapse: collapse; width: 100%;">
          <td class="text-center" style="width: 20%;">
            <label for="fileDes">Descripcion:</label>
            <input type="text" class="form-control" name="fileDes" placeholder="Descripcion del Archivo" required>
          </td> 
          <td class="text-center" style="width: 20%;"></td>
          <td class="text-center">
            <div class="form-group"><div class="input-group">
              <span class="input-group-btn"><label class="btn btn-primary">Agregar Documento o Imagen&hellip; <input type="file" name="file_upload" style="display: none;" ></label></span>
              <input type="text" class="form-control" readonly>
            </div>
          </td>
        <td class="text-center" style="width: 20%;"></td>
      </table>
      <table class="table" style="border-collapse: collapse; width: 100%;">
        <td class="text-center" style="width: 40%;"></td>

        <td class="text-center" style="width: 5%;">
          <button type="Back" name="Back" class="btn btn-danger" formNoValidate = false><i class="glyphicon glyphicon-remove"></i>Cancelar</button>
        </td>

        <td class="text-center" style="width: 5%;">
          <button type="submit" name="submit" class="btn btn-info"><i class="glyphicon glyphicon-ok"></i>Agregar</button>
        </td>
      </table>
    </form>
  </div></div></div></div>


  <!-- Codigo Revision Inicio 04/10/2018-->
  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-heading">
      <strong><img class="img-ico" src=".\libs\css\img\W\equip.png"><span> 10 Ultimos Documentos Ingresados</span></strong>
    </div>

    <div class="panel-body">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">No.</th>
            <th class="text-center" style="width: 10%;">Nombre del Archivo:</th>
            <th class="text-center" style="width: 10%;">Tipo:</th>
            <th class="text-center" style="width: 10%;">Documento:</th>
            <th class="text-center" style="width: 10%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php  foreach ($recent_doc as $rec_mod): ?>
          <tr>
            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"> <?php echo remove_junk($rec_mod['name_mod']); ?></td>
            <td class="text-center"> <?php echo remove_junk($rec_mod['file_type_a']); ?></td>
            <td class="text-center">
              <h4 class="list-group-item-heading">
              <?php if($rec_mod['file_type_a'] === '0'): ?>
              <img class="img-avatar img-circle" src="libs/images/doc_type/NA.png" alt="">
              <?php endif; ?>

              <?php if($rec_mod['file_type_a'] === 'application/pdf'): ?>
              <a href="<?php echo remove_junk($rec_mod['file_dir_a']); ?><?php echo remove_junk($rec_mod['file_name_a']); ?>" target="_blank">
              <img class="img-avatar img" src="libs/images/doc_type/PDF.png" alt="" href="..uploads/docs/<?php echo remove_junk($rec_mod['file_name_a']); ?>" target="_blank">
              </a>
              <?php endif; ?>

              <?php if($rec_mod['file_type_a'] === 'image/jpeg'): ?>
              <a href="<?php echo remove_junk($rec_mod['file_dir_a']); ?><?php echo remove_junk($rec_mod['file_name_a']); ?>" target="_blank">
              <img class="img-avatar img" src="libs/images/doc_type/JPG.png" alt="" href="..uploads/docs/<?php echo remove_junk($rec_mod['file_name_a']); ?>" target="_blank">
              </a>
              <?php endif; ?>

              <?php if($rec_mod['file_type_a'] === 'image/png'): ?>
              <a href="<?php echo remove_junk($rec_mod['file_dir_a']); ?><?php echo remove_junk($rec_mod['file_name_a']); ?>" target="_blank">
              <img class="img-avatar img" src="libs/images/doc_type/PNG.png" alt="" href="..uploads/docs/<?php echo remove_junk($rec_mod['file_name_a']); ?>" target="_blank">
              </a>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <a href="0-edit_doc.php?id=<?php echo (int)$rec_mod['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
              <img class="img-minbot" src=".\libs\css\img\W\edit.png">
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
          </tbody>
    </div>

  </div></div></div></div>
<?php endif; //Prueba 1?>


  <!-- Codigo Revision Fin 04/10/2018-->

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
            }, 10000);
        });
    </script>


<?php include_once('layouts/footer.php'); ?>
