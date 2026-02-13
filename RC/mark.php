<?php
  $page_title = 'Lista de Marcas';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(2);
  $all_marks = find_all('mark');
  $user = current_user();
  $usermod = $_SESSION["user_id"];
?>


<?php
 if(isset($_POST['add_cat'])){
   $req_field = array('mark-name');
   validate_fields($req_field);
   $cat_name = remove_junk($db->escape($_POST['mark-name']));
   $date = make_date();
   if(empty($errors)){
      $sql  = "INSERT INTO mark (";
      $sql .= "name_mark,first_mov,us_mod,active";
      $sql .= ") VALUES ('{$cat_name}','{$date}','{$usermod}','1')";
      if($db->query($sql)){
        $berry = log_mark($cat_name,$date,$usermod);
        $session->msg("s", "Marca agregada exitosamente.");
        redirect('add_model',false);
      } else {
        $session->msg("d", "Lo siento, registro falló");
        redirect('mark.php',false);
      }
   } else {
     $session->msg("d", $errors);
     redirect('mark.php',false);
   }
 }
?>

<?php include_once('layouts/header.php'); ?>

  <div class="row">
     <div class="col-md-12">
       <?php echo display_msg($msg); ?>
     </div>
  </div>
   <div class="row">
    <div class="col-md-5">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>
            <span class="glyphicon glyphicon-th"></span>
            <span>Agregar Marca</span>
         </strong>
        </div>
        <div class="panel-body">
          <form method="post" action="mark.php">
            <div class="form-group">
                <input type="text" class="form-control" name="mark-name" placeholder="Nombre de la Marca" required>
            </div>
            <button type="submit" name="add_cat" class="btn btn-primary">Agregar Marca</button>
            <div class="pull-right">
            <a class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
            </div>
        </form>
        
        </div>
      </div>
    </div>
    <div class="col-md-7">
    <div class="panel panel-default">
      <div class="panel-heading">
        <strong>
          <span class="glyphicon glyphicon-th"></span>
          <span>Lista de Marcas</span>
       </strong>
      </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">#</th>
                    <th>Marcas</th>
                    <th class="text-center" style="width: 100px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
              <?php foreach ($all_marks as $cat):?>
                <tr>
                    <td class="text-center"><?php echo count_id();?></td>
                    <td><?php echo remove_junk(ucfirst($cat['name_mark'])); ?></td>
                    <td class="text-center">
                      <div class="btn-group">
                        <a href="edit_mark.php?id=<?php echo (int)$cat['id'];?>"  class="btn btn-xs btn-warning" data-toggle="tooltip" title="Editar">
                        <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                        </a>
                        <!--<a href="delete_mark.php?id=<?php echo (int)$cat['id'];?>"  class="btn btn-xs btn-danger" data-toggle="tooltip" title="Eliminar">-->
                          <!--<span class="glyphicon glyphicon-trash"></span>-->
                        </a>
                      </div>
                    </td>

                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
       </div>
    </div>
    </div>
   </div>
  </div>
  <?php include_once('layouts/footer.php'); ?>
