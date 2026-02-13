<?php
  $page_title = 'Lista de Equipos por Ubicacion';
  require_once('includes/load.php');
  page_require_level(9);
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
  $id_sol =  remove_junk(ucfirst($act_sol['id']));
  $all_user = find_all('users');
  $place_equip = $_REQUEST['RC'];

?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
<div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-heading clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-list-alt"></span>
      <span>Respuestas del departamento.</span>
    </strong>
    <div id="botton-right">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
    </div>
    </div>   

    <div class="panel-body">
    <?php
      $condition		.=	"1"; 
      $area  = remove_junk(ucfirst($user['user_dept']));
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT id_sub
      FROM d_sub_cont_doc WHERE active ='".$condition."' AND file_dept_assign ='".$area."' ORDER BY id_sub DESC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT a.id_sub,concat_ws(' ', u.user_per, u.name,u.ap_pat, u.ap_mat) AS 'usname', a.file_type_rep,a.first_mov,a.last_mov
      FROM d_sub_cont_doc a
      LEFT JOIN users u ON u.id = a.us_add
      WHERE a.active ='".$condition."' AND a.file_dept_assign ='".$area."' GROUP BY a.id_sub DESC".$pages->limit."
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
          <th class="text-center" style="width: 1%;">Numero:</th>
          <th class="text-center" style="width: 5%;">Nombre de Asunto:</th>
          <th class="text-center" style="width: 10%;">Descripcion:</th>
          <th class="text-center" style="width: 1%;">Concepto:</th>
          <th class="text-center" style="width: 10%;">Fecha Ingreso:</th>
          <th class="text-center" style="width: 10%;">Ingreso:</th>
          <th class="text-center" style="width: 1%;">Estado:</th>
          <th class="text-center" style="width: 1%;">Accion:</th>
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
          <td class="text-center"><?php echo remove_junk($val['id_sub']); ?></td>
          <?php $data_plus_1 = find_connect_active('d_cont_doc',$val['id_sub']); foreach ($data_plus_1 as $plu_1):?>
            <td class="text-center"><?php echo remove_junk($plu_1['name_mod']);?></td>
            <td class="text-center"><?php echo remove_junk($plu_1['file_des']);?></td>
          <?php endforeach; ?>
          <?php $data_plus_2 = find_connect_active('d_type_concept',$plu_1['concept']); foreach ($data_plus_2 as $plu_2):?>
            <td class="text-center"><?php echo remove_junk($plu_2['con_name']);?></td>
          <?php endforeach; ?>
          <td class="text-center"><?php echo date_dayabc($val['first_mov']);?> <?php echo read_date($val['first_mov']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['usname']); ?></td>

          <?php $id_data = remove_junk($val['id_sub']); $data_name = find_connect_active('d_cont_doc',$id_data); foreach ($data_name as $dname):?>
            <td class="text-center">
            <?php if (remove_junk($dname['doc_sol']) === '4')
            echo '<span class="label label-success">Finalizado por Dirección</span>';
            elseif (remove_junk($dname['doc_sol']) === '2')
            echo '<span class="label label-warning">Pendiente por Dirección</span>';
            elseif (remove_junk($dname['doc_sol']) === '1')
            echo '<span class="label label-info">Nuevo</span>';?>
            
          <?php endforeach; ?>
          </td>
          <td class="text-center">
            <a href="Δ-view_data?data=<?php echo (int)$val['id_sub'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span>
          </td>
				</tr>
				<?php 
					}
				}else{?>
        <tr>
					<td colspan="13" align="center"><strong>No se Encontraron Resultados!</strong></td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
    </div>
    </div>

  <?php include_once('layouts/footer.php'); ?>