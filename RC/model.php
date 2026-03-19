<?php
  $page_title = 'Lista de Modelos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(2);
?>
<?php 
$model_files = find_all('model');
?>

<?php
  if(isset($_POST['submit'])) {
  $photo = new Media();
  $photo->upload($_FILES['file_upload']);
    if($photo->process_mediamodels()){
        $session->msg('s','Imagen subida al servidor.');
        redirect('model1.php');
    } else{
      $session->msg('d',join($photo->errors));
      redirect('model1.php');
    }

  }

?>
<?php include_once('layouts/header.php'); ?>
     <div class="row">
     <div class="col-md-12">
       <?php echo display_msg($msg); ?>
     </div>

     <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading">
        <div>
        

          <table>
         <td style="width: 50%;">
         <strong>
          <img class="img-ico" src=".\libs\css\img\W\equip.png">
          <span>Lista de Modelos</span>
          </strong>

           <div class="pull-right">
           <a href="add_model.php" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\add.png">Agregar Modelo</a>
          <a class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
          </div>

</table>
         </div>
        </div>


<!--
        <form class="form-inline" action="model1.php" method="POST" enctype="multipart/form-data">
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-btn">
                    <input type="file" name="file_upload" multiple="multiple" class="btn btn-primary btn-file"/>
                 </span>


                 <div class="panel-body">
         <div class="col-md-12">
          <form method="post" action="model1.php" class="clearfix">
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-th-large"></i>
                  </span>
                  <input type="text" class="form-control" name="fileDes" placeholder="Descripción" required>

               </div>
              </div>

                 <button type="submit" name="submit" class="btn btn-default">Subir</button>
               </div>
              </div>
             </form>
            </div>
          </div>
          <div class="panel-body">
            <table class="table">
                <tbody>
                <X?php foreach ($model_files as $model_file): ?>
                <tr class="list-inline">
                 <td class="text-center"><X?php echo count_id();?></td>
                  <td class="text-center">
                      <img src="uploads/models/<X?php echo $model_file['file_name'];?>" class="img-thumbnail" />
                  </td>
                <td class="text-center">
                  <X?php echo $model_file['file_des'];?>
                </td>
                <td class="text-center">
                  <X?php echo $model_file['file_type'];?>
                </td>
                <td class="text-center">
                  <a href="delete_model1.php?id=<X?php echo (int) $model_file['id'];?>" class="btn btn-danger btn-xs"  title="Eliminar">
                    <span class="glyphicon glyphicon-trash"></span>
                  </a>
                </td>
               </tr>
              <X?php endforeach;?>
            </tbody>
          </table>

          </div>
        </div>
      </div>
</div>

-->




        <div class="panel-body">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 1%;">Imagen:</th>
                <th class="text-center" style="width: 10%;">Modelo: </th>
                <th class="text-center" style="width: 7%;">--</th>
                <th class="text-center" style="width: 10%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;"> Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($model_files as $model_file):
                $mark = find_by_id('mark',(int)$model_file['mark_mod']);?>
              
              <tr>
              <td class="text-center"><?php echo count_id();?></td>
                <td>
                  <?php if($product['media_id'] === '0'): ?>
                  <img class="center zoomin-img img-circle" src="uploads/products/no_image.jpg" alt="">
                  <?php else: ?>
                  <img class="center zoomin-img img-circle" src="uploads/models/<?php echo $model_file['file_name'];?>" class="img-thumbnail" />
                <?php endif; ?>
                </td>
                <td class="text-center"> <?php echo remove_junk($model_file['name_mod']); ?></td>
                <td class="text-center"><?php echo $mark['name_mark'];?></td>
                <td class="text-center"> <?php echo read_date($model_file['first_mov']); ?></td>
                <td class="text-center">
                    <div class="btn-group">
                    <a href="Ξ-view_model.php?id=<?php echo (int)$model_file['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                    </a>
                    <a href="Ξ-edit_model.php?id=<?php echo (int)$model_file['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>

                    <?php
                    //<a href="delete_model.php?id=<?php echo (int)$model_file['id'];?X>" class="btn btn-danger btn-xs"  title="Eliminar" data-toggle="tooltip">
                    //<img class="img-minbot" src=".\libs\css\img\W\trash.png">
                    //</a>
                    ?>
                  </div>
                </td>
              </tr>
             <?php endforeach; ?>
            </tbody>
          </table>
     
              


<?php include_once('layouts/footer.php'); ?>
