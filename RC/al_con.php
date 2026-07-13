<?php
    $page_title = 'Lista de Constancias';
    require_once('includes/load.php');
    page_require_level(9);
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
  //$nombre_usuario = remove_junk(ucfirst($user['username']));

  $nombre = remove_junk(ucfirst($user['name']));
  $apellidopat = remove_junk(ucfirst($user['ap_pat']));
  $apellidomat = remove_junk(ucfirst($user['ap_mat']));

  $nombre_usuario= $nombre . ' ' . $apellidopat . ' ' . $apellidomat;
?>

<?php 
  // Acceso
    if ($area === '10')  //Almacen
    {
    echo'';
    }
    elseif ($area <> '10')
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
       <a href="al_con.php" style="margin-left:50px;"><span class="label label-warning" 
       style="font-size:16px; padding:10px 20px; 
       display:inline-block;">Pendientes</span></a>

        <a href="al_con_auth.php">
        <span class="label label-success" style="font-size:16px; padding:10px 20px; 
        display:inline-block;">Autorizadas</span></a>
                                               
        <a href="al_con_all.php"><span class="label label-default"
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
            <th class="text-center">Hora de Llegada</th>
            <th class="text-center">Hora de Salida</th>
            <th class="text-center">Usuario</th>
            <th class="text-center">Estado</th>
          </tr>
        </thead>
        <tbody>
          
          <?php 
            if($pages->items_total>0){$n = 1; while($row = $result->fetch_assoc()){ 
              ?>
              <?php if($row['consuper_state'] === '2'){ ?>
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
                  <td class="text-center"><?php echo htmlspecialchars($row['consuper_checkin']); ?></td>
                  <td class="text-center"><?php echo htmlspecialchars($row['consuper_checkout']); ?></td>
                  <td class="text-center"><?php echo htmlspecialchars($row['consuper_useral']); ?></td>
                  <td class="text-center" style="width: 1%;">                                      
                   <?php

                   if ($row['consuper_state'] === '1') 
                         echo '<span class="label label-success">Activo</span>';
                        
                    elseif ($row['consuper_state'] === '0') 
                        echo '<span class="label label-danger">Devuelto</span>';

                    elseif ($row['consuper_state'] === '2') 
                      echo '<span class="label label-warning">Pendiente</span>';
                    
                    ?>
                  </td>
                  <td class="text-center" style="width: 8%;">
                  <?php //consuper_alstate
                  if($row['consuper_alstate'] == '3'){?>
                       <a href="al_conedit.php?id=<?php echo (int)$row['consuper_id']; ?>" 
                       class="btn btn-danger btn-xs"
                        title="Comentario" data-toggle="tooltip">
                        <span class="glyphicon-btn-s glyphicon-comment"></span> </a>
                        
                        <a href="con_alm_confirm.php?id=<?php echo (int)$row['consuper_id']; ?>" 
                        class="btn btn-success btn-xs"
                        title="Aceptar" data-toggle="tooltip">
                        <span class="glyphicon-btn-s glyphicon-ok"></span> </a>
                      <?php }
                      if($row['consuper_alstate'] == '1'){  

                        echo '<a href="al_con_check_in.php?id=' . (int)$row['consuper_id'] 
                             . '&user=' . urlencode($nombre_usuario) . '"';
                        echo ' class="btn btn-success btn-xs" title="Registrar Entrada" data-toggle="tooltip">';
                        echo '<span class="glyphicon-btn-s glyphicon-time"></span> </a>';
                        
                        }

                        if($row['consuper_alstate'] == '2'){  
                          echo '<a href="al_con_check_out.php?id=' . (int)$row['consuper_id'] . '"';
                          echo ' class="btn btn-danger btn-xs" title="Registrar Salida" data-toggle="tooltip">';
                          echo '<span class="glyphicon-btn-s glyphicon-time"></span> </a>';
                          
                          }
                        ?>

                        <?php                     
                        if($row['consuper_state'] === '1'){
                      echo '<a href="con_ver.php?id=' . (int)$row['consuper_id'] . '"';
                      echo 'class="btn btn-warning btn-xs" title="Ver" data-toggle="tooltip">';
                      echo '<span class="glyphicon-btn-s glyphicon-eye-open"></span> </a>';

                      } ?>

                  </td> 
               
                </tr> <?php }?>
                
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
       
