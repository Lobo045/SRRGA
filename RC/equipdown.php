<?php
  $page_title = 'Lista de Equipos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(2);
  $products = join_equipdown_table();
  $equip_process = join_procesequipdown_table();

  $all_user = find_allactive('users');
  $usname = remove_junk(ucfirst($act_sol['us_add']));
  $see_users = find_nameuser($usname);
  $usname2 = remove_junk(ucfirst($act_sol['us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname3 = remove_junk(ucfirst($act_sol['us_mod']));
  $see_users3 = find_nameuser($usname3);
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $id_sol =  remove_junk(ucfirst($act_sol['id']));
  $all_user = find_all('users');
?>

<script>
    $(document).ready(function(){
    $('.zoom').hover(function() {
    $(this).addClass('transition');
    }, function() {
    $(this).removeClass('transition');
    });
    });
</script>


<?php include_once('layouts/header.php'); ?>

  <div class="row">
     <div class="col-md-12">
       <?php echo display_msg($msg); ?>
     </div>
     
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
        <strong>
          <img class="img-tittle" src=".\libs\css\img\B\note.png">
            <span>Equipos para Baja</span>
         </strong>
        <div id="botton-right">
        <td style="width: 5%;">
          <a href="equipdown-b" class="btn btn-warning" onclick="equip_bajaprocess()"><img class="img-botton" src=".\libs\css\img\B\close.png">Bloquear Proceso</a>
          <a class="btn btn-accept" onclick="export_table_to_csv('Equipos.csv')"><img class="img-botton" src=".\libs\css\img\W\note.png">Generar CSV</a>
          <a href="search_equip_code" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\magni.png">Buscar Equipo</a>
          <a href="add_product" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\add.png">Agregar Equipo</a>
          <a href="report_equip" type="submit" name="submitsol" class="btn btn-primary" target="_blank"><img class="img-botton" src=".\libs\css\img\W\printer.png">Imprimir</a>
        </td>
        </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped">
          <thead>
              <tr>
                <th class="text-center" style="width: 1%;">No.:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Imagen:</th>
                <th class="text-center" style="width: 5%;">Categoria:</th>
                <th class="text-center" style="width: 5%;">C.B:</th>
                <th class="text-center" style="width: 5%;">C.I:</th>
                <th class="text-center" style="width: 5%;">Marca:</th>
                <th class="text-center" style="width: 5%;">Modelo:</th>
                <th class="text-center" style="width: 5%;">N/S:</th>
                <th class="text-center" style="width: 5%;">Asignado a:</th>
                <th class="text-center" style="width: 5%;">Fecha:</th>
                <th class="text-center" style="width: 5%;">Acciones:</th>
              </tr>

                  <?php foreach ($products as $product):?>
                <tr>
                  <td class="text-center"><?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($product['10358RGA']); ?></td>
                  <td>
                    <?php if($product['media_id'] === '0'): ?>
                    <img  class="zoomin-img img-circle-equip" src="uploads/models/no_image.jpg" alt="">
                    <?php else: ?>
                    <img class="zoomin-img img-circle-equip" src="uploads/models/<?php echo $product['2048RGA']; ?>" alt="">
                    <?php endif; ?>
                  </td>
                  <td class="text-center"> <?php echo remove_junk($product['4257RGA']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['3357RGA']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['pro_code_int']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['5782RGA']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['6971RGA']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['7818RGA']); ?></td> 
                  <td class="text-center"> <?php echo remove_junk($product['12853RGA']); ?></td>
                  <td class="text-center"> <?php echo read_date($product['date']); ?></td>
                  <td class="text-center">
                      <div class="btn-group">
                      <a href="view_product?id=<?php echo (int)$product['1025RGA'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                      </a>
                      <a href="edit_product?id=<?php echo (int)$product['1025RGA'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                      </a>
                  </td>
                </tr>
          </thead>
              <?php endforeach; ?>
          </table>
        </div>
      </div>
    </div>

    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
        <strong>
          <img class="img-tittle" src=".\libs\css\img\B\note.png">
            <span>Equipos En Proceso de Baja</span>
         </strong>
          <div class="pull-right">
          <td style="width: 5%;">
          <a href="equipdown-c" class="btn btn-danger" onclick="equip_bajaprocess()"><img class="img-botton" src=".\libs\css\img\W\recon.png">Baja Completada</a>
          <a href="report_equip_10" type="submit" name="submitsol" class="btn btn-primary" target="_blank"><img class="img-botton" src=".\libs\css\img\W\printer.png">Imprimir</a>
          </td>
         </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped">
          <thead>
              <tr>
                <th class="text-center" style="width: 1%;">No.:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Imagen:</th>
                <th class="text-center" style="width: 5%;">Categoria:</th>
                <th class="text-center" style="width: 5%;">C.B:</th>
                <th class="text-center" style="width: 5%;">C.I:</th>
                <th class="text-center" style="width: 5%;">Marca:</th>
                <th class="text-center" style="width: 5%;">Modelo:</th>
                <th class="text-center" style="width: 5%;">N/S:</th>
                <th class="text-center" style="width: 5%;">Asignado a:</th>
                <th class="text-center" style="width: 5%;">Fecha de Proceso Baja:</th>
                <th class="text-center" style="width: 5%;">Acciones:</th>
              </tr>
                  <?php foreach ($equip_process as $process):?>
                <tr>
                  <td class="text-center"><?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($process['10358RGA']); ?></td>
                  <td class="text-center">
                    <?php if($process['media_id'] === '0'): ?>
                    <img  class="zoomin-img img-circle-equip" src="uploads/models/no_image.jpg" alt="">
                    <?php else: ?>
                    <img class="zoomin-img img-circle-equip" src="uploads/models/<?php echo $process['2048RGA']; ?>" alt="">
                    <?php endif; ?>
                  </td>
                  <td class="text-center"> <?php echo remove_junk($process['4257RGA']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($process['3357RGA']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($process['pro_code_int']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($process['5782RGA']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($process['6971RGA']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($process['7818RGA']); ?></td> 
                  <td class="text-center"> <?php echo remove_junk($process['12853RGA']); ?></td>
                  <td class="text-center"> <?php echo read_date($process['bajapro_fech']); ?></td>
                  <td class="text-center">
                    <div class="btn-group">
                    <a href="view_product?id=<?php echo (int)$process['1025RGA'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                    </a>
                    <a href="edit_product?id=<?php echo (int)$process['1025RGA'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                    </a>
                  </td>
                </tr>
          </thead>
              <?php endforeach; ?>
          </table>
        </div>
      </div>
    </div>
  <?php include_once('layouts/footer.php'); ?>
