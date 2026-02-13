<script language="JavaScript" type="text/javascript" src=".\libs\css\ajax.js"></script>Editar

<?php //Configuracion y Datos
  $page_title = 'Solicitudes';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Θ-a-sub-data.php');
  page_require_level(9);
?>

<div class="panel-body"><!--Div Correcto -->
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<div class="row">
<div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingop clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-list-alt"></span>
      <span>Archivos</span>
    </strong>
    <div class="pull-right">
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
    </div>
    </div>   

    <div class="panel-body">
    <?php
      $condition		.=	"1"; 
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT id FROM z_cont_doc WHERE active ='".$condition."' AND dept_assign ='".$area."' ORDER BY id DESC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT *
      FROM z_cont_doc a
      WHERE a.active ='".$condition."' AND a.dept_assign ='".$area."' GROUP BY a.id DESC".$pages->limit."
      "); 
    ?>
    <div>
      <div>
        <?php if($pages->items_total > 0) { ?>
        <?php echo $pages->display_pages();?>
        <?php echo $pages->display_items_per_page();?>
        <?php echo $pages->display_jump_menu(); ?>
        <?php }?>
      </div>
    </div>
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
          <th class="text-center" style="width: 1%;">#</th>
          <th class="text-center" style="width: 10%;">No Interno:</th>
          <th class="text-center" style="width: 20%;">Nombre de Asunto:</th>
          <th class="text-center" style="width: 10%;">Fecha de Ingreso:</th>
          <th class="text-center" style="width: 15%;">Acciones:</th>
				</tr>
			</thead>
			<tbody>
				<?php 
          if($pages->items_total>0){
          $n  =   1;
          while($val = $result->fetch_assoc()){ 
				?>
				<tr>


            <td class="text-center"> <?php echo count_id();?></td>
            <td class="text-center"><?php echo remove_junk($val['data_id_int']); ?></td><td class="text-center"><?php echo remove_junk($val['name_mod']); ?></td>
            <td class="text-center"><?php echo read_date($val['first_mov']); ?></td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="Θ-rev_sub_data?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-search"></span>
              </a>
            </td>

				</tr>
				<?php 
					}
				}else{?>
        <tr>
					<td colspan="13" align="center"><strong>No hay Archivos disponibles.</strong></td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
    </div>
    </div>

<?php include_once('layouts/footer.php'); ?>
