<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(2);
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  //$recent_model = find_recent_product_added('4');
  $recent_model = join_docs_table_recent();
  $all_mark = find_all('mark');
  $all_model = find_all('model');
  $usermod = $_SESSION["user_id"];

  $doc_edit = find_by_id('cont_doc',(int)$_GET['id']);
?>


<?php
    if(isset($_POST['submit'])){
    $req_fields = array('name-mod','fileDes' );
    validate_fields($req_fields);
    if(empty($errors)){
    $id      = (int)$doc_edit['id'];
    $m_name  = remove_junk($db->escape($_POST['name-mod']));
    $m_filed  = remove_junk($db->escape($_POST['fileDes']));
    $m_user  = remove_junk($db->escape($_POST['useradd-mod']));
    $p_mark  = remove_junk($db->escape($_POST['product-mark']));
    $date    = make_date();
    $photo = new Docs();
    $photo->upload_docs_7($id,$_FILES['file_upload'],$m_name,$date,$usermod,$p_mark);
    if($photo->process_docs_update_7($id)){
      //$berry2 = log_promodel('0',$date,$m_name,$usermod);
      $session->msg('s',"Documento Editado exitosamente. ");
      redirect('7-add_doc', false);
    } else {
      $session->msg('d',' Lo siento, registro falló.');
      redirect('7-edit_doc?id='.$doc_edit['id'], false);
    }
  } else{
   $session->msg("d", $errors);
    redirect('7-edit_doc?id='.$doc_edit['id'],false);
  }

     if (is_null($_POST['model-photo']) || $_POST['model-photo'] === "") {
       $media_id = '0';
     }  else {
      $media_id = remove_junk($db->escape($_POST['model-photo']));
    }

    if ($ndcode = findproduc($p_code)) {
      $session->msg("d","El Codigo de Barras $p_code ya se encuentra Agregado");
      header("location:7-edit_doc");
    }
 }

?>

<!-- Codigo Revision Inicio 04/10/2018 Boton Regresar-->
<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['Back'])) {
    redirect('model.php',false);
    }
    else {
    redirect('model.php',false);
    }
    }
?>

<!-- Codigo Revision Final 04/10/2018-->
<?php include_once('layouts/header.php'); ?>

  <div class="panel-body">
    <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
    </div>

    <div class="row">
      <div class="col-md-10">
        <div class="panel panel-default">
          <div class="panel-heading">
          <strong>
          <img class="img-ico" src=".\libs\css\img\W\equip.png">
          <span>Agregar Documento <?php echo $doc_edit['id']; ?></span>
          </strong>
          </div>





          <form action="Δ-add_doc?select=<?php echo remove_junk($select_type); ?>" method="POST" enctype="multipart/form-data">
  <?php if($select_type === '1'): ?>
    <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-heading">
    <strong><span class="glyphicon glyphicon-home"></span> <span>Inicio de Solicitud</span></strong>
    <div class="pull-right">

    </div>
    </div>
    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
    </table>
    <table class="table">
      <td class="text-center" style="width: 30%;">
      <label for="data-1">Asunto:</label>
      <input type="text" class="form-control" name="data-1" placeholder="asunto" title="Titulo para esta Solicitud (Limite 40 Letras)." data-toggle="tooltip" maxlength="40" required>
      </td>

      <td class="text-center"  style="width: 30%;">
        <div class="form-group"><div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input type="file" name="file_upload" style="display: none;" ></label></span>
            <input type="text" class="form-control" readonly>
        </div>
      </td>


      <td class="text-center" style="width: 20%;"></td>
    </table> 

    <table class="table">
      <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p></th></tr>
      <td class="text-center" style="width: 30%;">
      <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120" maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio." data-toggle="tooltip" required></textarea>
      </td>
      </tr>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
        <label for="data-3">No Oficio:</label>
        <input type="text" class="form-control" name="data-3" placeholder="No." title="Identificador o Numero proporcionado por la dependencia que solicita." data-toggle="tooltip" required>
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="data-4" class="control-label">Concepto:</label>
        <select class="form-control" name="data-4" placeholder="Seleccionar" max="200" required>
        <option value="">[Seleccionar]</option>
        <?php  foreach ($all_concept as $concept): ?>
        <option value="<?php echo (int)$concept['id'] ?>">
        <?php echo $concept['con_name'] ?></option>
        <?php endforeach; ?>
        </select>
      </td>
    </table> 

    <table class="table">
      <td class="text-center" style="width: 5%;">
      <label for="data-5">Titulo:</label>
      <input type="text" class="form-control" name="data-5" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip" required>
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="data-6">Nombre del Particular:</label>
      <input type="text" class="form-control" name="data-6" placeholder="Nombre:" required>
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="data-7">Apellido Paterno:</label>
      <input type="text" class="form-control" name="data-7" placeholder="Apellido Paterno" required>
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="data-8">Apellido Materno:</label>
      <input type="text" class="form-control" name="data-8" placeholder="Apellido Materno" required>
      </td>
      </table>

        <table class="table">
          <td class="text-center" style="width: 40%;"></td>
          <td class="text-center" style="width: 5%;">
            <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
          </td>
          <td class="text-center" style="width: 5%;">
            <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
          </td>
    </table>
    </div></div></div></div>
  <?php endif;?>

  <?php if($select_type === '2'): ?>
    <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-heading">
    <strong><span class="glyphicon glyphicon-home"></span> <span>Inicio de Solicitud</span></strong>
    <div class="pull-right">

    </div>
    </div>
    <table class="table">
    <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
    </table>
    <table class="table">
      <td class="text-center" style="width: 30%;">
      <label for="data-1">Asunto:</label>
      <input type="text" class="form-control" name="data-1" placeholder="asunto" title="Titulo para esta Solicitud (Limite 40 Letras)." data-toggle="tooltip" maxlength="40" required>
      </td>

      <td class="text-center"  style="width: 30%;">
        <div class="form-group"><div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input type="file" name="file_upload" style="display: none;" ></label></span>
            <input type="text" class="form-control" readonly>
        </div>
      </td>

      <td class="text-center" style="width: 20%;"></td>
    </table> 

    <table class="table">
      <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p></th></tr>
      <td class="text-center" style="width: 30%;">
      <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120" maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio." data-toggle="tooltip" required></textarea>
      </td>
      </tr>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
        <label for="data-3">No Oficio:</label>
        <input type="text" class="form-control" name="data-3" placeholder="No." title="Identificador o Numero proporcionado por la dependencia que solicita." data-toggle="tooltip" required>
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="data-4" class="control-label">Concepto:</label>
        <select class="form-control" name="data-4" placeholder="Seleccionar" max="200" required>
        <option value="">[Seleccionar]</option>
        <?php  foreach ($all_concept as $concept): ?>
        <option value="<?php echo (int)$concept['id'] ?>">
        <?php echo $concept['con_name'] ?></option>
        <?php endforeach; ?>
        </select>
      </td>
    </table> 

    <table class="table">
      <td class="text-center" style="width: 5%;">
        <label for="data-5">Titulo:</label>
        <input type="text" class="form-control" name="data-5" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip" required>
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="data-6">Nombre del Particular:</label>
        <input type="text" class="form-control" name="data-6" placeholder="Nombre:" required>
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="data-7">Apellido Paterno:</label>
        <input type="text" class="form-control" name="data-7" placeholder="Apellido Paterno" required>
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="data-8">Apellido Materno:</label>
        <input type="text" class="form-control" name="data-8" placeholder="Apellido Materno" required>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 10%;">
        <label for="data-9">Puesto Particular:</label>
        <input type="text" class="form-control" name="data-9" placeholder="Puesto" maxlength="150" title="Titulo o Puesto del particular que presenta la solicitud (Limite 150 Letras)." data-toggle="tooltip" required>
      </td>
    </table> 

    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
      <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
      </td>
    </table>
    </div></div></div></div>
  <?php endif;?>
</form>





          <form action="7-edit_doc" method="POST" enctype="multipart/form-data">

              <table class="table table-bordered" style="border-collapse: collapse; width: 100%;">
                <td class="text-center" style="width: 20%;">
                  <label for="name-mod">Nombre:</label>
                  <input type="text" class="form-control" name="name-mod" placeholder="Nombre del Archivo" value="<?php echo remove_junk($doc_edit['name_mod']);?>" required>
                </td>

                <td class="text-center" style="width: 20%;">
                  <label for="Mark">Marca:</label>
                  <select class="text-center form-control" name="product-mark" required>
                  <option value="">Selecciona una Marca</option>
                  <?php  foreach ($all_mark as $mak): ?>
                  <option value="<?php echo (int)$mak['id']; ?>" <?php if($product['pro_mark'] === $mak['id']): echo "selected"; endif; ?> >
                  <?php echo remove_junk($mak['name_mark']); ?></option>
                  <?php endforeach; ?>
                  </select>
                </td>

                <form action="7-edit_doc" method="POST">
                <td class="text-center" style="width: 20%;">
                  <label for="fileDes">Descripcion:</label>
                  <input type="text" class="form-control" name="fileDes" placeholder="Descripcion del Archivo" value="<?php echo remove_junk($doc_edit['file_des']);?>" required>
                </td>
              </table>  

              <table class="table table-bordered" style="border-collapse: collapse; width: 100%;">
              <td class="text-center" style="width: 20%;">
              </td>

                  <td class="text-center">
                  <div class="form-group">
                  <div class="input-group">
                    <span class="input-group-btn">
                      <label class="btn btn-primary">
                        Editar Documento o Imagen&hellip; 
                        <input type="file" name="file_upload" style="display: none;">
                      </label>
                    </span>
                    <input type="text" class="form-control" value="<?php echo remove_junk($doc_edit['file_name']);?>" required readonly>
                </div>
                  </div>
                 </td>

              <td class="text-center" style="width: 20%;">
              </td>
              </table>


              <table class="table" style="border-collapse: collapse; width: 100%;">
                <td class="text-center" style="width: 40%;">
                </td>

                <td class="text-center" style="width: 5%;">
                  <button type="Back" name="Back" class="btn btn-danger" formNoValidate = false><i class="glyphicon glyphicon-remove"></i>Cancelar</button>
                </td>

                <td class="text-center" style="width: 5%;">
                  <button type="submit" name="submit" class="btn btn-info"><i class="glyphicon glyphicon-ok"></i>Agregar</button>
                </td>

              </table>

            </form>

          </div>
        </div>
      </div>
    </div>






    <!-- Codigo Revision Inicio 04/10/2018-->
    <div class="row">
    <div class="col-md-10">
        <div class="panel panel-default">
          <div class="panel-heading">
            <strong>
            <img class="img-ico" src=".\libs\css\img\W\equip.png">
              <span> 10 Ultimos Modelos Ingresados</span>
          </strong>
  </div>

  <div class="panel-body">
              <table class="table table-bordered">
              <thead>
                <tr>
                  <th class="text-center" style="width: 1%;">No.</th>
                  <th class="text-center" style="width: 10%;">Nombre del Archivo:</th>
                  <th class="text-center" style="width: 10%;">Tipo:</th>
                  <th class="text-center" style="width: 10%;">Documento:</th>
                </tr>
              </thead>
      
                  <div class="list-group">
        <?php  foreach ($recent_model as $rec_mod): ?>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($rec_mod['name_mod']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($rec_mod['file_type']); ?></td>

                  <td class="text-center">
                  <h4 class="list-group-item-heading">
                    <?php if($rec_mod['file_type'] === '0'): ?>
                  <img class="img-avatar img-circle" src="libs/images/doc_type/NA.png" alt="">
                  <?php endif; ?>

                  <?php if($rec_mod['file_type'] === 'application/pdf'): ?>
                    <a href="uploads/docs/<?php echo remove_junk($rec_mod['file_name']); ?>" target="_blank">
                    <img class="img-avatar img" src="libs/images/doc_type/PDF.png" alt="" href="uploads/docs/<?php echo remove_junk($rec_mod['file_name']); ?>" target="_blank">
                    </a>
                  <?php endif; ?>

                  <?php if($rec_mod['file_type'] === 'image/jpeg'): ?>
                    <a href="uploads/docs/<?php echo remove_junk($rec_mod['file_name']); ?>" target="_blank">
                    <img class="img-avatar img" src="libs/images/doc_type/JPG.png" alt="" href="uploads/docs/<?php echo remove_junk($rec_mod['file_name']); ?>" target="_blank">
                    </a>
                  <?php endif; ?>

                  <?php if($rec_mod['file_type'] === 'image/png'): ?>
                    <a href="uploads/docs/<?php echo remove_junk($rec_mod['file_name']); ?>" target="_blank">
                    <img class="img-avatar img" src="libs/images/doc_type/PNG.png" alt="" href="uploads/docs/<?php echo remove_junk($rec_mod['file_name']); ?>" target="_blank">
                    </a>
                  <?php endif; ?>
                  </td>

                </tr>
              <?php endforeach; ?>

        </thead>
        </div>


      


  <!-- Codigo Revision Fin 04/10/2018-->

<?php include_once('layouts/footer.php'); ?>
