<?php
    $page_title = 'Lista de Constancias';
    require_once('includes/load.php');
    page_require_level(18);
    $all_user = find_allactive('users');



    $user = current_user();
    $area  = remove_junk(ucfirst($user['user_dept']));

    
    $constancia= mostrar_cosupervision();

    if (isset($_SESSION['message'])) {
      $message = $_SESSION['message'];
      $type = $message['type']; // 's' para éxito, 'd' para error
      $text = $message['text'];
  
      echo "<div class='alert alert-{$type}'>{$text}</div>";
      unset($_SESSION['message']);
  }
?>

<?php 
  // Acceso
    if ($area === '18')  //Sistemas
    {
    echo'';
    }
    elseif ($area <> '18')
    {
      $session->msg('d','No cuenta con el permiso para esta pagina.');
      redirect('home',false);
    }
?>

<?php include_once('layouts/header.php'); ?>



<div  class="col-md-12"><div class="panel panel-default">

  <div class="panel panel-default">
    <div class="panel-heading clearfix">
      <strong><span class="glyphicon glyphicon-list-alt"></span> Constancias de Supervisión</strong>
    </div>
       <br><br>
       <a style ="margin-left:50px;">ORDENAR POR: </a>
       <br><br>
        <a href="con_state_auth.php" style="margin-left:50px;">
        <span class="label label-success" style="font-size:16px; padding:10px 20px; 
        display:inline-block;">Autorizadas</span></a>
                                    
        <a href="con_state_dev.php"><span class="label label-danger" 
        style="font-size:16px; padding:10px 20px;
        display:inline-block;">Devueltos</span></a>
                                                
        <a href="con_state_pro.php"><span class="label label-warning" 
        style="font-size:16px; padding:10px 20px; 
        display:inline-block;">Pendientes</span></a>
                                                        
        <a href="con_state_esp.php"><span class="label label-info"
        style="font-size:16px; padding:10px 20px; 
        display:inline-block;">En Proceso</span></a>
        <br>
        <br>
        <a style ="margin-left:50px;"></a>

        <a href="con_state_allowed.php"><span class="label label-info" 
        style="font-size:16px; padding:10px 20px; 
        display:inline-block;">En Revisión</span></a>
                                  
        <a href="con_state_rejected.php"><span class="label label-danger"
        style="font-size:16px; padding:10px 20px; 
        display:inline-block;">Rechazadas</span></a>

        <a href="con_state.php"><span class="label label-default"
        style="font-size:16px; padding:10px 20px; 
        display:inline-block;">Ver Todo</span></a>
                   
    <div class="panel-body">
      
    <?php

          //Main query
          $pages = new Paginator;
          $pages->default_ipp = 10;

          $sql_forms = $db->query("SELECT COUNT(*) AS total from ofi_consuper;");

          $pages->items_total = (int)$db->fetch_assoc($sql_forms)['total'];
          $pages->mid_range = 9;
          $pages->paginate();	
          $result	=	$db->query(
            "SELECT * from ofi_consuper order by 
            consuper_sendate DESC".$pages->limit.";");
      
    ?>

      <?php if($pages->items_total > 0) { ?>
      <?php echo $pages->display_pages();?>
      <?php echo $pages->display_items_per_page();?>
      <?php echo $pages->display_jump_menu(); ?>
      <?php }?>

      <!-- Tabla de Supervisión -->
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center">No.</th>
            <th class="text-center">Oficialía</th>
     
            <th class="text-center">Hora de Inicio</th>
            <th class="text-center">Hora de Finalización</th>
            <th class="text-center">Firma</th>
            <th class="text-center">Comentario</th>
            <th class="text-center">Fecha</th>
            <th class="text-center">Estado</th>
          </tr>
        </thead>
        <tbody>
          
          <?php 
            if($pages->items_total>0){$n = 1; while($row = $result->fetch_assoc()){ ?>
                <tr>
    
                  <td class="text-center"><?php echo $n++; ?></td>
                  <td class="text-center"><?php echo htmlspecialchars($row['consuper_municipio']); ?></td>
                  <td class="text-center"><?php echo htmlspecialchars($row['consuper_inicio']); ?></td>
                  <td class="text-center"><?php echo htmlspecialchars($row['consuper_fin']); ?></td>
                  <td class="text-center"><?php echo htmlspecialchars($row['consuper_firma']); ?></td>
                  <td class="text-center"><?php echo htmlspecialchars($row['consuper_chat']); ?></td>
                  <td class="text-center"><?php  echo htmlspecialchars($row['consuper_dia'] . ' de ' 
                                                                      .$row['consuper_mes'] . ' de ' 
                                                                      .$row['consuper_anio']);?></td>
                  <td class="text-center" style="width: 1%;">                                      
                   <?php if ($row['consuper_state'] === '1') {
                         echo '<span class="label label-success">Autorizada</span>';
                   }
                    elseif ($row['consuper_state'] === '0'){
                        echo '<span class="label label-danger">Devuelto</span>';
                    }
                    elseif ($row['consuper_state'] === '2') {
                      echo '<span class="label label-warning">Pendiente</span>';
                    }
                    elseif ($row['consuper_state'] === '3') {
                      echo '<span class="label label-info">En Proceso</span>';
                    }
                    
                    elseif ($row['consuper_state'] === '4') {
                      echo '<span class="label label-info">En Revisión</span>';
                    }
                    elseif ($row['consuper_state'] === '5') {
                      echo '<span class="label label-danger">Rechazado</span>';
                    }
                    ?>
                  </td>

                  <td class="text-center" style="width: 12%;">

                  <?php if($row['consuper_state'] === '0'){
                  echo '<a href="con_edit.php?id=' . (int)$row['consuper_id'] . '"';
                  echo 'class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip">';
                  echo '<span class="glyphicon-btn-s glyphicon-pencil"></span> </a>';

                  echo '<a href="con_delete.php?id=' . (int)$row['consuper_id'] .'"';
                  echo 'class="btn btn-danger btn-xs"';
                  echo 'title="Eliminar" data-toggle="tooltip">';
                  echo '<span class="glyphicon-btn-s glyphicon-trash"></span> </a>';
                  } 
                  
                  if($row['consuper_state'] === '3'){
                    
                    echo '<a href="con_edit.php?id=' . (int)$row['consuper_id'] . '"';
                    echo 'class="btn btn-warning btn-xs" title="Editar" data-toggle="tooltip">';
                    echo '<span class="glyphicon-btn-s glyphicon-pencil"></span> </a>';
                    

                    echo '<a href="con_authorize.php?id=' . (int)$row['consuper_id'] .'"';
                    echo 'class="btn btn-success btn-xs"';
                    echo 'title="Enviar" data-toggle="tooltip">';
                    echo '<span class="glyphicon-btn-s glyphicon-ok"></span> </a>';


                    echo '<a href="con_delete.php?id=' . (int)$row['consuper_id'] .'"';
                    echo 'class="btn btn-danger btn-xs"';
                    echo 'title="Eliminar" data-toggle="tooltip">';
                    echo '<span class="glyphicon-btn-s glyphicon-trash"></span> </a>';

                    } 
                    if($row['consuper_state'] === '4'){

                      echo '<a href="con_confirm.php?id=' . (int)$row['consuper_id'] .'"';
                      echo 'class="btn btn-success btn-xs"';
                      echo 'title="Autorizar" data-toggle="tooltip">';
                      echo '<span class="glyphicon-btn-s glyphicon-ok"></span> </a>';
  
                      echo '<a href="con_rejdate.php?id=' . (int)$row['consuper_id'] .'"';
                      echo 'class="btn btn-danger btn-xs"';
                      echo 'title="Rechazar" data-toggle="tooltip">';
                      echo '<span class="glyphicon-btn-s glyphicon-remove"></span> </a>';
                    }

                    if($row['consuper_state'] === '1'){
                      echo '<a href="con_ver.php?id=' . (int)$row['consuper_id'] . '"';
                      echo 'class="btn btn-warning btn-xs" title="Ver" data-toggle="tooltip">';
                      echo '<span class="glyphicon-btn-s glyphicon-eye-open"></span> </a>';

                      } 

                      if($row['consuper_state'] === '5'){
                      echo '<a href="con_ver2.php?id=' . (int)$row['consuper_id'] . '"';
                      echo 'class="btn btn-warning btn-xs" title="Ver" data-toggle="tooltip">';
                      echo '<span class="glyphicon-btn-s glyphicon-eye-open"></span> </a>';

                      echo '<a href="con_delete.php?id=' . (int)$row['consuper_id'] .'"';
                      echo 'class="btn btn-danger btn-xs"';
                      echo 'title="Eliminar" data-toggle="tooltip">';
                      echo '<span class="glyphicon-btn-s glyphicon-trash"></span> </a>';
                      }
                  ?>



</td> <!--  glyphicon-ok--> 
                </tr>
                
              <?php } 
          } else { ?>
            <tr>
              <td colspan="9" class="text-center"><strong>No se encontraron datos</strong></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
   
  </div>
</div></div>

  <?php include_once('layouts/footer.php'); ?>
