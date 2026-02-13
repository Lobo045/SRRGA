<?php
  $page_title = 'Editado de Brigada';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $usare = remove_junk(ucfirst($user['user_dept']));

  $all_brigada = find_all('brigada');
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  $all_tact = find_allactive('tip_act');
  $all_oact = find_allactive('tip_enc');
  $all_pact = find_allactivedesc('priority');
  $all_munact = find_allactive('municipality');
  $all_instituc = find_allactive('institucion');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $fecha = date('Y-m-d');
  $fechanow = date('Y-m-d', strtotime($fecha. '+0 day +0 month +0 Year'));
  $fecha_1 = date('Y-m-d', strtotime($fecha. '+1 day +0 month +0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '+2 day +0 month +0 Year'));
  $fecha_3 = date('Y-m-d', strtotime($fecha. '+3 day +0 month +0 Year'));
  $fecha_4 = date('Y-m-d', strtotime($fecha. '+4 day +0 month +0 Year'));
  $fecha_5 = date('Y-m-d', strtotime($fecha. '+5 day +0 month +0 Year'));
  $fecha_6 = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
?>

<!--
<X?php 
  if ($uaenc === '3')
  echo'';
  elseif ($uaenc === '2')
  redirect('add_solicitud+.php',false);
  elseif ($uaenc === '1')
  redirect('add_solicitud+.php',false);
  elseif ($uaenc === '')
  redirect('home.php',false);
?>
-->

<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>
 

<?php if($usare === '1'): //Sistemas?>
<?php // Botones ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Menu</span></strong>
  </div>
  <div class="panel-body">
    <a href="11-add_brig" type="submit" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\add.png">Agregar Brigada</a>
    <a href="11-view_brig" type="submit" class="btn btn-primary"> <span class="glyphicon-btn-s  glyphicon-search"></span>Ver Brigadas Asignadas</a>
    <a href="11-add_fichcapt(fin)" type="submit" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\add.png">Agregar Fichas</a>
  </div>
</div></div></div>
<?php endif; //Sistemas?>


<div class="row">
  <div  class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-bold"></span>
      <span>Informacion de Brigadas</span>
    </strong>
    <div id="botton-right">
    </div>
  </div>
       
<div class="panel-body">
    	<hr>
        <form method="get" action="<?php echo $_SERVER['PHP_SELF'];?>" class="form-inline">
          <select name="RC" onchange="submit()" class="form-control">
          <option>Seleccionar Año de la Brigada</option>
            <?php
              $Continentqry  =  $db->query('SELECT DISTINCT EXTRACT(YEAR FROM b.brig_dat) AS "year"
                                            FROM brigada b
                                            ORDER BY b.first_mov DESC');
                while($crow = $Continentqry->fetch_assoc()) 
                {
                $fetchb = $crow['brig_dat'];
                echo "<option";
                if(isset($_REQUEST['RC']) and $_REQUEST['RC']== $crow['year']) echo ' selected="selected"';
                echo ">{$crow['year']}</option>\n";
              }
            ?>
          </select>
        </form>
		  <hr>
		<?php
      if(isset($_REQUEST['RC'])) {
        $condition		=	"";
        if(isset($_GET['RC']) and $_GET['RC']!="")
        {
          $condition		.=	"AND YEAR(b.brig_dat)='".$_GET['RC']."'";
        }
        
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query(
        "SELECT *
        FROM brigada b
        WHERE b.active='1' ".$condition." ORDER BY `b`.`brig_dat` DESC");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();	     
        $result	=	$db->query(
          "SELECT b.id,b.brig_descrip,b.brig_dat,m.name AS 'municip',b.active,u.name AS 'username',b.us_mod,b.first_mov,b.last_mov,b.brig_hist,b.brig_active
          FROM `brigada` b
          LEFT JOIN municipality m ON m.id = b.brig_mun
          LEFT JOIN users u ON u.id = b.us_add
          WHERE b.active='1' ".$condition."
          ORDER BY b.brig_dat DESC ".$pages->limit."
          ");
      }
		?>
  <div>
  <div>
    <?php if($pages->items_total > 0) { ?>
    <?php echo $pages->display_pages();?>
    <?php echo $pages->display_items_per_page();?>
    <?php echo $pages->display_jump_menu(); ?>
    <?php }?>
  </div>
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th class="text-center" style="width: 1%;">#</th>
        <th class="text-center" style="width: 5%;">Brigada:</th>
        <th class="text-center" style="width: 5%;">Fecha de Evento:</th>
        <th class="text-center" style="width: 5%;">Municipio de Evento:</th>
        <th class="text-center" style="width: 5%;">Fecha de Ingreso:</th>
        <th class="text-center" style="width: 5%;">Fecha de ultimo Movimiento:</th>
        <th class="text-center" style="width: 5%;">Agregado por:</th>
        <th class="text-center" style="width: 5%;">Estado:</th>
        <th class="text-center" style="width: 10%;">Acciones:</th>
      </tr>
    </thead>
    <tbody>
        <?php if($pages->items_total>0){
        $n  =   1;
        while($val  =   $result->fetch_assoc()){ ?>
      <tr>
        <td><?php echo $n++; ?></td>
        <td class="text-center">            
          <?php if($val['brig_active'] === '0'):?>
          <?php echo remove_junk($val['brig_descrip']); ?>
          <?php endif;?>
          <?php if($val['brig_active'] === '1'):?>
          <span class="label label-danger">Cancelada</span>
          <?php endif;?> 
        </td>
        <td class="text-center"> <?php echo read_dateofftime($val['brig_dat']); ?></td>
        <td class="text-center"> <?php echo remove_junk($val['municip']); ?></td>
        <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
        <td class="text-center">
          <?php $firstfech = read_date($val['first_mov']); $lastfech = read_date($val['last_mov']);
          if ($firstfech === $lastfech)
          echo'<span class="label label-info">Sin Modificaciones</span>';
          elseif (read_date($val['first_mov']) <> 'Otros')
          echo read_date($val['last_mov']);?>
        </td>
        <td class="text-center"> <?php echo remove_junk($val['username']); ?></td>
        <td class="text-center">            
          <?php if($val['brig_active'] === '0'): //Mostrar si esta Activa la Brigada?>
          <?php if (dateofftime($val['brig_dat']) === $fecha_1)
            echo '<span class="label label-warning">Brigada: Falta 1 Dia</span>';
            elseif (dateofftime($val['brig_dat']) === $fecha_2)
            echo '<span class="label label-warning">Brigada: Falta 2 Dias</span>';
            elseif (dateofftime($val['brig_dat']) === $fecha_3)
            echo '<span class="label label-warning">Brigada: Falta 3 Dias</span>';
            elseif (dateofftime($val['brig_dat']) === $fecha_4)
            echo '<span class="label label-warning">Brigada: Falta 4 Dias</span>';
            elseif (dateofftime($val['brig_dat']) === $fecha_5)
            echo '<span class="label label-warning">Brigada: Falta 5 Dias</span>';
            elseif (dateofftime($val['brig_dat']) === $fechanow)
            echo '<span class="label label-danger">Brigada en Proceso</span>';
            elseif (dateofftime($val['brig_dat']) === '')
            echo '<span class="label label-info">*ERROR*</span>';
            elseif (dateofftime($val['brig_dat']) >= $fechanow)
            echo '<span class="label label-info">Preparando Brigada</span>';
            elseif (dateofftime($val['brig_dat']) <= $fechanow)
            echo'<span class="label label-success">Brigada Finalizada</span>';
            elseif (dateofftime($val['brig_dat']) <> 'Otro')
            echo '<span class="label label-info">**ERROR**</span>';?>
          <?php endif;?>
          <?php if($val['brig_active'] === '1'): //Mostrar si se Cancelo la Brigada?>
          <span class="label label-danger">Cancelada</span>
          <?php endif;?>
        </td>
        
  <td class="text-center" <?php //Botones?>>
    <a href="view_brigasistplus?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
    <?php if($usare === '1'): //Sistemas?>
      <a href="11-delete_brig?id=<?php echo (int)$val['id'];?>" class="btn btn-xs btn-danger" data-toggle="tooltip" title="Eliminar"><span class="glyphicon-btn-s glyphicon-trash"></span></a>
      <a href="11-edit_brig?id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
      <a href="11-add_usassistbrig?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Agregar Usuario" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-user"></span></a>
      <?php if($vista === 'X'): //Mostrar si se Cancelo la Brigada?>

        <?php if(dateofftime($val['brig_dat']) === $fecha_4):?>
          <a href="11-delete_brig?id=<?php echo (int)$val['id'];?>" class="btn btn-xs btn-danger" data-toggle="tooltip" title="Eliminar"><span class="glyphicon-btn-s glyphicon-trash"></span></a>
          <a><a>&nbsp;</a><a>&nbsp;</a></a>
          <a href="11-edit_brig?id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
          <a href="11-add_usassistbrig?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Agregar Usuario" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-user"></span></a>
        <?php endif;?>

        <?php if(dateofftime($val['brig_dat']) === $fecha_3):?>
          <a href="11-delete_brig?id=<?php echo (int)$val['id'];?>" class="btn btn-xs btn-danger" data-toggle="tooltip" title="Eliminar"><span class="glyphicon-btn-s glyphicon-trash"></span></a>
          <a href="11-edit_brig?id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
          <a href="11-add_usassistbrig?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Agregar Usuario" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-user"></span></a>
        <?php endif;?>

        <?php if(dateofftime($val['brig_dat']) === $fecha_2):?>
          <a href="11-delete_brig?id=<?php echo (int)$val['id'];?>" class="btn btn-xs btn-danger" data-toggle="tooltip" title="Eliminar"><span class="glyphicon-btn-s glyphicon-trash"></span></a>
          <a href="11-edit_brig?id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
          <a href="11-add_usassistbrig?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Agregar Usuario" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-user"></span></a>
        <?php endif;?>

        <?php if(dateofftime($val['brig_dat']) === $fecha_1):?>
          <a href="11-delete_brig?id=<?php echo (int)$val['id'];?>" class="btn btn-xs btn-danger" data-toggle="tooltip" title="Eliminar"><span class="glyphicon-btn-s glyphicon-trash"></span></a>
          <a href="11-edit_brig?id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
          <a href="11-add_usassistbrig?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Agregar Usuario" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-user"></span></a>
        <?php endif;?>

        <?php if(dateofftime($val['brig_dat']) === $fechanow):?>
          <a href="11-delete_brig?id=<?php echo (int)$val['id'];?>" class="btn btn-xs btn-danger" data-toggle="tooltip" title="Eliminar"><span class="glyphicon-btn-s glyphicon-trash"></span></a>
          <a href="11-edit_brig?id=<?php echo (int)$val['id'];?>" class="btn btn-danger btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
          <a href="11-add_usassistbrig?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Agregar Usuario" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-user"></span></a>
        <?php endif;?>

        <?php if(dateofftime($val['brig_dat']) >= $fecha_5):?>
          <a href="11-delete_brig?id=<?php echo (int)$val['id'];?>" class="btn btn-xs btn-danger" data-toggle="tooltip" title="Eliminar"><span class="glyphicon-btn-s glyphicon-trash"></span></a>
          <a href="11-edit_brig?id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
          <a href="11-add_usassistbrig?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Agregar Usuario" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-user"></span></a>
        <?php endif;?>

        <?php if(dateofftime($val['brig_dat']) <= $fecha_6):?>
          <?php if(remove_junk($val['brig_hist']) === '1'):?>
            <a href="11-edit_brig(historico)?id=<?php echo (int)$val['id'];?>" class="btn btn-danger btn-xs"  title="Convertir a Normal" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-folder-close"></span></a>
          <?php endif;?>
          <?php if(remove_junk($val['brig_hist']) === '0'):?>
            <a href="11-edit_brig(historico)?id=<?php echo (int)$val['id'];?>" class="btn btn-accept btn-xs"  title="Convertir a Historico" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-folder-open"></span></a>
          <?php endif;?>
        <?php endif;?>

      <?php endif;?>
    <?php endif; //Sistemas?>
  </td>
</tr>

      <?php }}else{?>
        <tr>
          <td colspan="12" align="center"><strong>No se Encontraron Resultados!</strong></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>

  </div>
  </div>
  </div>
  </div>


<?php include_once('layouts/footer.php'); ?>
