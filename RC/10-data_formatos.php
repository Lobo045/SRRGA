<?php
  $page_title = 'DATA';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user        = current_user();
  $uaenc  = remove_junk(ucfirst($user['user_enc']));
  $usfix  = remove_junk(ucfirst($user['id']));
  $config = find_by_id('user_conf',$usfix);
  $select = $_GET['select'];
  $depto  = remove_junk(ucfirst($user['user_dept']));
  $info   = '1';
?>

<?php include_once('layouts/header.php'); ?>
  
<div class="panel-body">
  <div class="row">
    <div class="col-md-12">
      <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<?php if($depto === $info): //1: Mostrar si el Departamento Sistemas?>
  <?php // Botones ?>
  <div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-format-neutral clearfix">
        <strong>
        <span class="glyphicon-panel glyphicon-th-list"></span>
        <span>Menu</span>
        </strong>
      </div>
      <div class="panel-body">
        <a href="10-data_formatos?select=1" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-file"></span>Datos de Formatos</a>
        <a href="10-data_formatos?select=2" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-flag"></span>Datos de Servicios</a>
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
    </div>
  </div>
  </div>
<?php endif;?>

<?php if($select === '1'): //formatos ?>
  <div class="row">
  <div  class="col-md-12">
  <div class="panel panel-default">
      <div class="panel-format-neutral clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-inbox"></span>
    <span>Datos de Formatos:</span>
    </strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
      </div>
    </div>
  <?PHP //div panel body?>
    <div class="panel-body">
    <?php
      $condition		.=	"1"; 
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT a.id
      FROM rc_alm_form a
      WHERE a.active ='".$condition."'
      ORDER BY a.format_name ASC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT a.id,a.format_name,a.format_cant,a.format_desc,concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usmod',a.format_min,a.format_max,a.format_min_2
      FROM rc_alm_form a
      LEFT JOIN users u ON u.id = a.us_mod
      WHERE a.active ='".$condition."'
      ORDER BY a.format_name ASC".$pages->limit."
      "); 
    ?>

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
      <th class="text-center" style="width: 5%;">Nombre de Formato:</th>
      <th class="text-center" style="width: 20%;">Descripción:</th>
      <th class="text-center" style="width: 5%;">Cantidad de Formatos:</th>

      <?php if($depto === $info): //1: Mostrar si el Departamento Sistemas?>
      <th class="text-center" style="width: 5%;">Rango ingreso folio:</th>
      <th class="text-center" style="width: 5%;">Formato minimo comprobación:</th>
      <?php endif;?>

      <?php if($depto === '1'): //1: Sistemas?>
        <th class="text-center" style="width: 1%;">Acciones:</th>
      <?php endif;?>
      <?php if($depto === '10'): //1: Almacen?>
        <th class="text-center" style="width: 1%;">Acciones:</th>
      <?php endif;?>


      </tr>
      </thead>
      <tbody>
      <?php 
      if($pages->items_total>0){
      $n  =   1;
      while($val = $result->fetch_assoc()){ 
      ?>
      <tr>
      <td class="text-center"><?php echo $n++; ?></td>
      <td class="text-center"> <?php echo remove_junk($val['format_name']);?></td>
      <td class="text-center"> <?php echo remove_junk($val['format_desc']);?></td>
      <td class="text-center"> <?php echo remove_junk($val['format_cant']);?></td>

      <?php if($depto === $info): //1: Mostrar si el Departamento Sistemas?>
      <td class="text-center"><?php echo remove_junk($val['format_min']);?> a <?php echo remove_junk($val['format_max']);?></td>
      <td class="text-center"><?php echo remove_junk($val['format_min_2']);?></td>
      <?php endif;?>


      <?php if($depto === '1'): //1: Sistemas?>
        <td class="text-center">
        <a href="10-edit_data?data=<?php echo (int)$val['id'];?>&data_2=1" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
          <span class="glyphicon-btn-s glyphicon-pencil"></span>
        </a>
        </td>
      <?php endif;?>
      <?php if($depto === '10'): //1: Almacen?>
        <td class="text-center">
        <a href="10-edit_data?data=<?php echo (int)$val['id'];?>&data_2=1" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
          <span class="glyphicon-btn-s glyphicon-pencil"></span>
        </a>
        </td>
      <?php endif;?>

      </td>
      </tr>
      <?php 
      }
      }else{?>	
      <tr>
      <td colspan="13" align="center"><strong>No se encontraron Datos</strong></td>
      </tr>
      <?php } ?>
      </tbody>
    </table>
    </div>
  <?PHP //div panel body?>
  </div>
<?php endif;?>

<?php if($depto === $info): //1: Mostrar si el Departamento Sistemas?>
  <?php if($select === '2'): //formatos ?>
    <div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-format-neutral clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-inbox"></span>
      <span>Datos de Servicios con Formatos:</span>
      </strong>
        <div class="pull-right">
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
        </div>
      </div>
    <?PHP //div panel body?>
      <div class="panel-body">
      <?php
        $condition_2		.=	"1"; 
        //Main query
        $pages_2 = new Paginator;
        $pages_2->default_ipp = 10;
        $sql_forms = $box_rem = $db->query
        ("SELECT DISTINCT a.id
        FROM rc_concept a
        WHERE a.active ='".$condition_2."'
        ORDER BY a.format_name ASC");
        $pages_2->items_total = $sql_forms->num_rows;
        $pages_2->mid_range = 9;
        $pages_2->paginate();	     
        $result_2	=	$db->query
        ("SELECT a.id,a.format_name,a.format_desc,CONCAT('$', FORMAT(a.format_pre, 2)) AS format_pre
        FROM rc_concept a
        WHERE a.active ='".$condition_2."'
        ORDER BY a.format_name ASC".$pages_2->limit."
        "); 
      ?>

      <div>
        <?php if($pages_2->items_total > 0) { ?>
        <?php echo $pages_2->display_pages();?>
        <?php echo $pages_2->display_items_per_page();?>
        <?php echo $pages_2->display_jump_menu(); ?>
        <?php }?>
      </div>

      <table class="table table-bordered table-striped">
        <thead>
        <tr>
        <th class="text-center" style="width: 1%;">#</th>
        <th class="text-center" style="width: 5%;">Nombre de Tramite:</th>
        <th class="text-center" style="width: 20%;">Descripción:</th>
        <th class="text-center" style="width: 5%;">Costo de Servicios:</th>
        <th class="text-center" style="width: 1%;">Acciones:</th>
        </tr>
        </thead>
        <tbody>
        <?php 
        if($pages_2->items_total>0){
        $n  =   1;
        while($val_2 = $result_2->fetch_assoc()){ 
        ?>
        <tr>
        <td class="text-center"><?php echo $n++; ?></td>
        <td class="text-center"> <?php echo remove_junk($val_2['format_name']); ?></td>
        <td class="text-center"> <?php echo remove_junk($val_2['format_desc']); ?></td>
        <td class="text-center"> <?php echo remove_junk($val_2['format_pre']); ?></td>
        <td class="text-center">
        <a href=" 10-edit_data?data=<?php echo (int)$val_2['id'];?>&data_2=2" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip">
        <span class="glyphicon-btn-s glyphicon-pencil"></span>
        </a>
        </td>
        </td>
        </tr>
        <?php 
        }
        }else{?>	
        <tr>
        <td colspan="13" align="center"><strong>No se encontraron Datos</strong></td>
        </tr>
        <?php } ?>
        </tbody>
      </table>
      </div>
    <?PHP //div panel body?>
    </div>
  <?php endif;?>

<?php endif;?>

</div>
<?php include_once('layouts/footer.php'); ?>
