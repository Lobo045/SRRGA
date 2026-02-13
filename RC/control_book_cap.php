<?php
  //Configuracion de la Pagina
  $page_title = 'Lista de Libros de Captura';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  page_require_level(9);
  $user = current_user();
  $all_munact = find_allactive('municipality');
  $all_tact = find_capbookactive('tip_act');
  $useradd = $_SESSION["user_id"];
  $id = remove_junk($edit_book['id']);
  $fcount = count_book_acts($id,$useradd);
?>

<?php //Permisos
      //          if ($uaenc === '5')
      //          redirect('home.php',false);
      //          elseif ($uaenc === '4')
      //          echo'';
      //          elseif ($uaenc === '6')
      //          echo'';
      //          elseif ($uaenc === '2')
      //          echo'';
      //          elseif ($uaenc === '1')
      //          echo'';
      //          else
      //          redirect('home.php',false);
?>
  
<div class="row" <?php //Cuerpo ?>>
   <div>
    <?php echo display_msg($msg); ?>
   </div>


   <div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <strong>
          <img class="img-tittle" src=".\libs\css\img\B\note.png">
          <span>Libros Agregados</span>
        </strong>
        <div class="pull-right">
        <a href="add_book" class="btn btn-accept">Agregar Libro</a>
  </div>
      </div>

    <div class="panel-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center">No:</th>
            <th class="text-center">Tipo de Libro:</th>
            <th class="text-center">Numero de Libro:</th>
            <th class="text-center">Municipio:</th>
            <th class="text-center">Oficialia:</th>
            <th class="text-center">Año:</th>
            <th class="text-center">Rango A:</th>
            <th class="text-center">Rango B:</th>
            <th class="text-center">Ingreso:</th>
            <th class="text-center">Fecha Ingresado:</th>
            <th class="text-center">No Actas Ingresadas:</th>
            <th class="text-center">Accion:</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $fbook = find_books_20($useradd);
          foreach ($fbook as $fb):
          $id = remove_junk($fb['id']);
          $fcont = count_book_acts($id,$useradd);
          foreach ($fcont as $fb2):
          ?>
          
          <tr>
            <td class="text-center"> <?php echo count_id($fb);?></td>
            <td class="text-center">
              <?php 
                if(remove_junk($fb['act_name']) === 'Nacimiento')
                  echo'<span style="background-color: #699EC6;" class="label label-danger">Nacimiento</span>';
                elseif(remove_junk($fb['act_name']) === 'Defunción')
                  echo'<span style="background-color: #8C7DC8;" class="label label-danger">Defunción</span>';
                elseif(remove_junk($fb['act_name']) === 'Matrimonio')
                  echo'<span style="background-color: #E58F3C;" class="label label-danger">Matrimonio</span>';
                elseif(remove_junk($fb['act_name']) === 'Divorcio')
                  echo'<span class="label label-danger">Divorcio</span>';
                elseif(remove_junk($fb['act_name']) <> 'Matrimonio')
                  echo remove_junk($fb['act_name']);
              ?>
            </td> 
            <td class="text-center"> <?php echo remove_junk($fb['no_book']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fb['name']); ?></td>
            <td class="text-center">
              <?php 
              if (remove_junk($fb['ofi_book']) === '0')
              echo'<span class="label label-Info">Pabellón</span>';
              elseif (remove_junk($fb['ofi_book']) <> '0')
              echo remove_junk($fb['ofi_book']);
              ?>
            </td>
            <td class="text-center"> <?php echo remove_junk($fb['year_book']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fb['ran1_act_book']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fb['ran2_act_book']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fb['usadd']); ?> <?php echo remove_junk($fb['ap_pat']); ?></td>
            <td class="text-center"> <?php echo read_date($fb['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fb2['total']); ?></td>
            <td class="text-center"> 
                <a href="#?id=<?php echo (int)$fb['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                </a>

               
                <?php if($fb2['total'] === '0'): //Mostrar si no hay Actas Ingresadas?>
                  <a href="edit_book?id=<?php echo (int)$fb['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                  <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                  </a>
                <?php endif;?>

                <?php if($fb['tip_book'] === '1'): //Si es Nacimiento?>
                  <a href="add_book_act?id=<?php echo (int)$fb['id'];?>" class="btn btn-accept btn-xs"  title="Agregar" data-toggle="tooltip">
                  <img class="img-minbot" src=".\libs\css\img\W\add.png">
                  </a>
                <?php endif;?>

                <?php if($fb['tip_book'] === '2'): //Si es Nacimiento?>
                  <a href="add_book_act?id=<?php echo (int)$fb['id'];?>" class="btn btn-accept btn-xs"  title="Agregar" data-toggle="tooltip">
                  <img class="img-minbot" src=".\libs\css\img\W\add.png">
                  </a>
                <?php endif;?>

                <?php if($fb['tip_book'] === '3'): //Si es Nacimiento?>
                  <a href="add_book_act?id=<?php echo (int)$fb['id'];?>" class="btn btn-accept btn-xs"  title="Agregar" data-toggle="tooltip">
                  <img class="img-minbot" src=".\libs\css\img\W\add.png">
                  </a>
                <?php endif;?>


            </td> 
          </tr>
          <?php 
            endforeach;
            endforeach;
          ?>
        </tbody>
      </table>
    </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
