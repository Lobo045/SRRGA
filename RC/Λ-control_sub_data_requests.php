<script language="JavaScript" type="text/javascript" src=".\libs\css\ajax.js"></script>Editar

<?php //Configuracion y Datos
  $page_title = 'Solicitudes';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Λ-a-sub-data.php');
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
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </div>
    </div>   

    <div class="panel-body">
    <?php
      $condition		.=	"1"; 
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT id FROM l_cont_doc WHERE active ='".$condition."' AND dept_assign ='".$area."' AND doc_sol='4' AND us_enc='2' ORDER BY id DESC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT *
      FROM l_cont_doc a
      WHERE a.active ='".$condition."' AND a.dept_assign ='".$area."' AND doc_sol='4' AND us_enc='2' GROUP BY a.id DESC".$pages->limit."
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
          <th class="text-center" style="width: 1%;"><span class="glyphicon-btn-s glyphicon-send" title="Respuestas" data-toggle="tooltip"></span></th>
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
            <td class="text-center">  <?php $reply_count  = join_Λ_sum_reply($val['id']); foreach ($reply_count as $rcount):  if ($rcount['reply'] === '0')   echo '0'; elseif ($rcount['reply'] > '0') echo remove_junk($rcount['reply']); endforeach;?></td>
            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="Λ-rev_sub_data?data=<?php echo spec_cha_e($val['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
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
