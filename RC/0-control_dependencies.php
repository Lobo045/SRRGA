<?php //Configuracion y Datos
//Configuracion de la Pagina
$page_title = 'Solicitudes';
require_once('includes/load.php');
include_once('layouts/header.php');
page_require_level(9);
//Configuracion de Datos Generales
  $user = current_user();
  $area  = remove_junk(ucfirst($user['user_dept']));
?>
<?php 
  // Acceso
    if ($area === '1')  //Sistemas
    {
    echo'';
    }
    elseif ($area <> '1')
    {
      $session->msg('d','No cuenta con el permiso para esta pagina.');
      redirect('home',false);
    }
?>

<div class="panel-body"><!--Div Correcto -->
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<?php //Funcion Solicitudes (Solucionadas) MANTENIMIENTO?>
<div class="col-md-12"><!--Div Correcto -->
    <div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong>
        <span class="glyphicon-panel glyphicon-king"></span>
        <span>Dependencias de Autoridad:</span>
        </strong>
        <div class="pull-right">
          <td style="width: 5%;">
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
          <a href="0-add_dependencies" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar</a>
          </td>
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
        ("SELECT DISTINCT a.id FROM d_dependencies a");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db->query
        ("SELECT *
        FROM d_dependencies a ORDER BY dep_name ASC".$pages->limit."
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
          <th class="text-center">No:</th>
          <th class="text-center">Presentación:</th>
          <th class="text-center">Dependencia:</th>
          <th class="text-center">Vista:</th>
          <th class="text-center">Fecha de Ingreso:</th>
          <th class="text-center">Ultimo Movimiento:</th>
          <th class="text-center">Acciones:</th>
          </tr>
          </thead>
          <tbody>
          <?php if($pages->items_total>0){ $n = 1; while($val = $result->fetch_assoc()){?>
          <tr>
            <td class="text-center"><?php echo $n++; ?></td>
            <td class="text-center"><p class="form-view">
              <?php if ($val['submitted'] === '1')
                echo 'del';
                elseif ($val['submitted'] === '2')
                echo 'de la';
                elseif ($val['submitted'] === '3')
                echo 'en la';
                elseif ($val['submitted'] === '4')
                echo 'No Declarado';?></p>
            </td>
            <td class="text-center"><?php echo remove_junk($val['dep_name']);?></td>
            <td class="text-center" style="width: 1%;">
              <?php if ($val['active'] === '1') echo '<span class="label label-success">Visible</span>';
                    elseif ($val['active'] === '0') echo '<span class="label label-danger">Oculto</span>';?>
            </td>
            <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
            <td class="text-center"> <?php echo read_date($val['last_mov']); ?></td>
            <td class="text-center" <?php //Botones de Solicitudes Solucionadas ?>>
              <a href="0-edit_dependencies?id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
            </td>
          </tr>
          <?php }} else{?>	
          <tr>
          <td colspan="13" align="center"><strong>No se encontraron Datos</strong></td>
          </tr>
          <?php }?>
          </tbody>
        </table>
      </div>
      <?PHP //div panel body?>
    </div>
</div>

<?php include_once('layouts/footer.php'); ?>
