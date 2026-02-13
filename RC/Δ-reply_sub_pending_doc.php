<?php
  $page_title = 'Lista de Equipos por Ubicacion';
  require_once('includes/load.php');
  page_require_level(9);
  $user       = current_user();
  $uaenc      = remove_junk(ucfirst($user['user_enc']));
  $area       = remove_junk(ucfirst($user['user_dept']));
  $userid    = $_SESSION["user_id"];

  $place_equip = $_REQUEST['RC'];

?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
<div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-heading clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-list-alt"></span>
      <span>Respuestas en Proceso.</span>
    </strong>
    <div id="botton-right">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      <a href="Δ-control_sub_data_requests" type="submit" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control</a>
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
      ("SELECT DISTINCT a.id_sub
      FROM d_sub_cont_doc a
      LEFT JOIN d_cont_doc d ON d.id = a.id_sub
      WHERE a.doc_sol IN ('4') AND d.doc_sol IN ('6','2') AND a.us_add='$userid' AND a.active ='1' ORDER BY a.id DESC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT a.id_sub,d.id,d.data_id_int,d.data_type,d.concept,d.name_mod,d.first_mov,a.doc_sol AS 'state_sub',d.doc_sol AS 'state_dir'
      FROM d_sub_cont_doc a 
      LEFT JOIN d_cont_doc d ON d.id = a.id_sub
      WHERE a.doc_sol IN ('4') AND d.doc_sol IN ('6','2')  AND a.us_add='$userid' AND a.active ='1' GROUP BY a.id_sub DESC".$pages->limit."
      "); 
    ?>
    <div>
      <div>
        <?php if($pages->items_total > 0) { ?>
        <?php echo $pages->display_pages();?>
        <?php echo $pages->display_items_per_page();?>

        <?php }?>
      </div>
    </div>
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
          <th class="text-center" style="width: 1%;">#</th>
          <th class="text-center" style="width: 1%;">Tipo:</th>
          <th class="text-center" style="width: 5%;">Nombre de Asunto:</th>
          <th class="text-center" style="width: 10%;">Descripcion:</th>
          <th class="text-center" style="width: 1%;">Concepto:</th>
        <?php if($vista === 'Si'):?>
          <th class="text-center" style="width: 10%;">Fecha Ingreso:</th>
        <?php endif;?>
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
          <td class="text-center"> <?php echo count_id_2();?></td>
          <td class="text-center">
            <?php 
              if ($val['data_type'] === '1')
              echo '<span class="label label-info">Particular</span>';
              elseif ($val['data_type'] === '2')
              echo '<span class="label label-info">Dependencia</span>';
              elseif ($val['data_type'] === '3')
              echo '<span class="label label-danger">COVID</span>';
              elseif ($val['data_type'] === '4')
              echo '<span class="label label-info">Modulos</span>';
              elseif ($val['data_type'] === '6')
              echo '<span class="label label-info">Organizacion Particular</span>';
            ?>
          </td>
          <td class="text-center">  <?php echo remove_junk($val['data_id_int']); ?></td>
          <td class="text-center">  <?php $concept = find_concept_Δ($val['concept']); foreach ($concept as $con): echo remove_junk($con['con_name']); endforeach;?></td>
          <td class="text-center"><?php echo remove_junk($val['name_mod']); ?></td>
        <?php if($vista === 'Si'):?>
          <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
        <?php endif;?>
          <td class="text-center">
            <?php 


              if ($val['state_sub'] === NULL){
              echo '<span class="label label-info">Sin Contestar</span>';
              }

              elseif ($val['state_sub'] === '0'){
              echo '<span class="label label-warning">Respuesta escrita</span>';
              }

              elseif ($val['state_sub'] === '1'){
              echo '<span class="label label-danger">Error en Oficio, Favor de Volver a Generar</span>';
              }

              elseif ($val['state_sub'] === '2'){
              echo '<span class="label label-danger">Pendiente validar Oficio</span>';
              }

              elseif ($val['state_sub'] === '4'){
              echo '<span class="label label-success">Respuesta con Oficio</span>';
              }
            
            ?>
          </td>
          <td class="text-center" <?php //Funcion de Botones?>>
            <a href="Δ-rev_sub_data?data=<?php echo (int)$val['id'];?>" class="btn btn-accept btn-xs"title="Contestar" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-flag"></span>
            </a>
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