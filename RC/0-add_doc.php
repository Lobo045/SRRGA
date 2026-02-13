<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(2);
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  //$recent_doc = find_recent_product_added('4');
  $recent_doc = join_docs_table_recent();
  $all_tip = find_all('tip_enc');
  $usermod = $_SESSION["user_id"];

  $prueba = '1';
?>


<?php
    if(isset($_POST['submit'])){
    $req_fields = array('name-mod','fileDes' );
    validate_fields($req_fields);
    if(empty($errors)){
    $m_name  = remove_junk($db->escape($_POST['name-mod']));
    $m_filed  = remove_junk($db->escape($_POST['fileDes']));
    $m_user  = remove_junk($db->escape($_POST['useradd-mod']));
    $p_mark  = remove_junk($db->escape($_POST['product-mark']));
    $date    = make_date();
    $photo   = new Docs();
    $photo->upload_docs($_FILES['file_upload'],$m_name,$date,$usermod,$p_mark);
    if($photo->process_docs()){
      //$berry2 = log_promodel('0',$date,$m_name,$usermod);
      $session->msg('s',"Documento agregado exitosamente. ");
      redirect('0-add_doc.php', false);
    } else {
      $session->msg('d',' Lo siento, registro falló.');
      redirect('0-add_doc.php', false);
    }
  } else{
   $session->msg("d", $errors);
    redirect('0-add_doc.php',false);
  }

     if (is_null($_POST['model-photo']) || $_POST['model-photo'] === "") {
       $media_id = '0';
     }  else {
      $media_id = remove_junk($db->escape($_POST['model-photo']));
    }

    if ($ndcode = findproduc($p_code)) {
      $session->msg("d","El Codigo de Barras $p_code ya se encuentra Agregado");
      header("location:0-add_doc.php");
    }
 }

?>

<!-- Codigo Revision Inicio 04/10/2018 Boton Regresar-->
<?php
    //if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //if (isset($_POST['Back'])) {
    //redirect('model.php',false);
    //}
    //else {
    //redirect('model.php',false);
    //}
    //}
?>

<!-- Codigo Revision Final 04/10/2018-->
<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<?php if($prueba === '3'): //Prueba?>
  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
        <strong><img class="img-ico" src=".\libs\css\img\W\equip.png"><span> 10 Ultimos Documentos Ingresados</span></strong>
      </div>

      <div class="panel-body">

    <script src="libs/js/pdf.js"></script>
    <div class="pdf-div">
      <button class="btn btn-primary" id="prev">Hoja Anterior</button>
      <button class="btn btn-primary" id="next">Siguiente Hoja</button>
      <p class="form-view"><span>Hoja: <span id="page_num">Cargando</span> / <span id="page_count">Cargando</span></span></p>
    </div>
    <div class="pdf-div">
      <canvas class="pdf" id="pdf-example"></canvas>
      </div>

    <script type="text/javascript">
      var url = 'uploads/docs/2021/agj0jvv00.pdf';
      var pdfjsLib = window['pdfjs-dist/build/pdf'];
      pdfjsLib.GlobalWorkerOptions.workerSrc = 'libs/js/pdf.worker.js';

      var pdfDoc = null,
        pageNum = 1,
        pageRendering = false,
        pageNumPending = null,
        scale = 1.5,
        canvas = document.getElementById('pdf-example'),
        ctx = canvas.getContext('2d');
        function renderPage(num) {
        pageRendering = true;

        pdfDoc.getPage(num).then(function(page) {
        var viewport = page.getViewport({scale: scale});
        canvas.height = viewport.height;
        canvas.width = viewport.width;

        var renderContext = {
          canvasContext: ctx,
          viewport: viewport
        };
        var renderTask = page.render(renderContext);

        renderTask.promise.then(function() {
          pageRendering = false;
          if (pageNumPending !== null) {
            renderPage(pageNumPending);
            pageNumPending = null;
          }
        });
      });

      document.getElementById('page_num').textContent = num;
      }


      function queueRenderPage(num) {
        if (pageRendering) {
          pageNumPending = num;
        } else {
          renderPage(num);
        }
      }

      /**
       * show previous page
       */
      function onPrevPage() {
        if (pageNum > 1) {
          pageNum--;
          queueRenderPage(pageNum);
        }
      }

      document.getElementById('prev').addEventListener('click', onPrevPage);

      /**
       * show next page
       */
      function onNextPage() {
        if (pageNum < pdfDoc.numPages) {
          pageNum++;
          queueRenderPage(pageNum);
        }
      }

      document.getElementById('next').addEventListener('click', onNextPage);

      /**
       * PDF async "download".
       */
      pdfjsLib.getDocument(url).promise.then(function(pdfDoc_) {
        //Set loaded PDF to main pdfDoc variable
        pdfDoc = pdfDoc_;

        //Show number of pages in document
        document.getElementById('page_count').textContent = pdfDoc.numPages;

        renderPage(pageNum);
      });
    </script>

    <div class="as-console-wrapper"><div class="as-console"></div></div>

      </div>

  </div></div></div></div>
<?php endif; //Prueba 1?>

<?php if($prueba === '2'): //Prueba?>
  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
        <strong><span class="glyphicon glyphicon-link"></span><span>Visor de Documentos</span></strong>
      </div>
      <div class="panel-body">
        <div class="pdf-view-div">
          <embed src= "uploads/docs/2021/agj0jvv00.pdf">
        </div>
      </div>
  </div></div></div></div>
<?php endif; //Prueba?>

<?php if($prueba === '1'): //Prueba?>
  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-heading">
    <strong><span class="glyphicon glyphicon-paperclip"></span> <span>Agregar Documento</span></strong>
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
              <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Agregar PDF<input type="file" name="file_upload" style="display: none;" ></label></span>
              <input type="text" class="form-control" readonly>
            </div>
          </td>
        <td class="text-center" style="width: 20%;"></td>
      </table>
      <table class="table" style="border-collapse: collapse; width: 100%;">
        <td class="text-center" style="width: 40%;"></td>

        <td class="text-center" style="width: 5%;">
          <button type="Back" name="Back" class="btn btn-danger" formNoValidate = false><span class="glyphicon-btn-xl glyphicon-remove-circle"></span>Cancelar</button>
        </td>

        <td class="text-center" style="width: 5%;">
          <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
        </td>
      </table>
    </form>
  </div></div></div></div>


  <!-- Codigo Revision Inicio 04/10/2018-->
  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-heading">
    <strong><span class="glyphicon glyphicon-th-list"></span> <span>10 Ultimos Documentos Ingresados</span></strong>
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
            <td class="text-center"> <?php echo remove_junk($rec_mod['file_type']); ?></td>
            <td class="text-center">
              <h4 class="list-group-item-heading">
              <?php if($rec_mod['file_type'] === '0'): ?>
              <img class="img-avatar img-circle" src="libs/images/doc_type/NA.png" alt="">
              <?php endif; ?>

              <?php if($rec_mod['file_type'] === 'application/pdf'): ?>
              <a href="0-add_doc-b?doc=<?php echo remove_junk($rec_mod['id']); ?>">
                <img class="img-avatar img" src="libs/images/doc_type/PDF.png" alt="">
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



<?php include_once('layouts/footer.php'); ?>
