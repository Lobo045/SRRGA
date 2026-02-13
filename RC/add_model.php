<?php
  $page_title = 'Agregar Modelo';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(2);
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  //$recent_model = find_recent_product_added('4');
  $recent_model = join_model_table_recent();
  $all_mark = find_all('mark');
  $all_model = find_all('model');
  $all_stat = find_all('status');
  $usermod = $_SESSION["user_id"];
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
    $photo = new Media();
    $photo->upload_2($_FILES['file_upload'],$m_name,$date,$usermod,$p_mark);
    if($photo->process_mediamodels()){
      $berry2 = log_promodel('0',$date,$m_name,$usermod);
      $session->msg('s',"Modelo agregado exitosamente. ");
      redirect('add_product', false);
    } else {
      $session->msg('d',' Lo siento, registro falló.');
      redirect('add_model.php', false);
    }
  } else{
   $session->msg("d", $errors);
    redirect('add_model.php',false);
  }

     if (is_null($_POST['model-photo']) || $_POST['model-photo'] === "") {
       $media_id = '0';
     }  else {
      $media_id = remove_junk($db->escape($_POST['model-photo']));
    }

    if ($ndcode = findproduc($p_code)) {
      $session->msg("d","El Codigo de Barras $p_code ya se encuentra Agregado");
      header("location:add_model.php");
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
          <span>Agregar Modelo</span>
          </strong>
          </div>

          <form action="add_model.php" method="POST" enctype="multipart/form-data">

              <table class="table table-bordered" style="border-collapse: collapse; width: 100%;">
                <td class="text-center" style="width: 20%;">
                  <label for="name-mod">Modelo:</label>
                  <input type="text" class="form-control" name="name-mod" placeholder="Nombre de Modelo" required>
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

                <form action="add_model.php" method="POST">
                <td class="text-center" style="width: 20%;">
                  <label for="fileDes">Descripcion:</label>
                  <input type="text" class="form-control" name="fileDes" placeholder="Descripcion del Modelo" required>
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
                        Agregar Imagen&hellip; 
                        <input type="file" name="file_upload" style="display: none;" >
                      </label>
                    </span>
                    <input type="text" class="form-control" readonly>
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
                  <button type="submit" name="submit" class="btn btn-info"><i class="glyphicon glyphicon-ok"></i>   Agregar Modelo</button>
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
                  <th class="text-center" style="width: 10%;">Marca:</th>
                  <th class="text-center" style="width: 10%;">Nombre Modelo:</th>
                  <th class="text-center" style="width: 10%;">Descripcion:</th>
                  <th class="text-center" style="width: 10%;">Imagen:</th>
                </tr>
              </thead>
      
                  <div class="list-group">
        <?php  foreach ($recent_model as $rec_mod): ?>
                  <td class="text-center"> <?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($rec_mod['name_mark']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($rec_mod['name_mod']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($rec_mod['file_des']); ?></td>
                  <td class="text-center">
                  <h4 class="list-group-item-heading">
                  <?php if($rec_mod['media_id'] === '0'): ?>
                  <img class="img-avatar img-circle" src="uploads/models/no_image.jpg" alt="">
                    <?php else: ?>
                    <img class="img-avatar img-circle" src="uploads/models/<?php echo $rec_mod['file_name']; ?>" alt="">
                  <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>

        </thead>
        </div>


      


  <!-- Codigo Revision Fin 04/10/2018-->

<?php include_once('layouts/footer.php'); ?>
