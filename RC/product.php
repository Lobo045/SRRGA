<?php
  $page_title = 'Lista de Equipos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(2);
  $products = join_product_table();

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
         <div class="pull-right">

         <table>
         <td style="width: 50%;">
         <button class="btn btn-primary" onclick="export_table_to_csv('Equipos.csv')">Generar CSV</button>
          </td>

         <td style="width: 5%;">
  <form class="clearfix" method="post" action="report_equip.php" target="_blank">
    <div class="panel-body">
    <div class="col-md-5">
    <div class="input-group">
    <button href="report_equip.php" type="submit" name="submitsol" class="btn btn-primary" target="_blank"><img class="img-botton" src=".\libs\css\img\W\printer.png">Imprimir</button>
    </div>
    </div>
    </div>
    </form>
         </td>
         
         <td style="width: 5%;">
           <a href="add_product.php" class="btn btn-primary">Agregar Equipo</a>
           </td>
</table>

         </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped">
   
              <tr>
                <th class="text-center" style="width: 1%;">No.:</th>
                <th class="text-center" style="width: 5%;">Estado:</th>
                <th class="text-center" style="width: 5%;">Imagen:</th>
                <th class="text-center" style="width: 10%;">Categoria:</th>
                <th class="text-center" style="width: 7%;">Codigo:</th>
                <th class="text-center" style="width: 5%;">Marca:</th>
                <th class="text-center" style="width: 10%;">Modelo:</th>
                <th class="text-center" style="width: 10%;">N/S:</th>
                <th class="text-center" style="width: 10%;">Asignado a:</th>
                <th class="text-center" style="width: 30%;">Fecha:</th>
                <th class="text-center" style="width: 100px;">Acciones:</th>
              </tr>

                  <?php foreach ($products as $product):?>
                <tr>
                  <td class="text-center"><?php echo count_id();?></td>
                  <td class="text-center"> <?php echo remove_junk($product['10358RGA']); ?></td>
                  <td>
                    <?php if($product['media_id'] === '0'): ?>
                    <img  class="img-avatar img-circle" src="uploads/models/no_image.jpg" alt="">
                    <?php else: ?>
                    <img class="img-avatar img-circle" src="uploads/models/<?php echo $product['2048RGA']; ?>" alt="">
                    <?php endif; ?>
                  </td>
                  <td class="text-center"> <?php echo remove_junk($product['4257RGA']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['3357RGA']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['5782RGA']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['6971RGA']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($product['7818RGA']); ?></td> 
                  <td class="text-center"> <?php echo remove_junk($product['12853RGA']); ?></td>
                  <td class="text-center"> <?php echo read_date($product['date']); ?></td>
                  <td class="text-center">
                      <div class="btn-group">
                      <a href="view_product.php?id=<?php echo (int)$product['1025RGA'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                      </a>
                      <a href="edit_product.php?id=<?php echo (int)$product['1025RGA'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                      <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                      </a>
                  </td>
                </tr>

                
              <?php endforeach; ?>
          </table>

        </div>
      </div>
    </div>
  </div>
  <?php include_once('layouts/footer.php'); ?>
