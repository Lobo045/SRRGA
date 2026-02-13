<?php
  $page_title = 'Finalizados';
  require_once('includes/load.php');
  
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));

  $place_equip = $_REQUEST['RC'];
  // $inhumation_f = ¤_table_all('rc_jucio',1);

?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
<div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-level-up"></span>
      <span>Documentos Finalizados</span>
    </strong>
    <div class="pull-right">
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
      ("SELECT DISTINCT id FROM 11_brig WHERE time_type = 0 ORDER BY id asc");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT * FROM 11_brig a WHERE a.time_type = 0 GROUP BY a.id DESC".$pages->limit."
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
            <th class="text-center">No:</th>
            <th class="text-center">Solicitante:</th>
            <th class="text-center">Fecha:</th>
            <th class="text-center">Horario:</th>
            <th class="text-center">Lugar:</th>
            <th class="text-center">Dependencia:</th>
            <th class="text-center">Servicios Solicitados:</th>
            <th class="text-center">Fecha de registo:</th>
            <th class="text-center">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          				<?php 
          if($pages->items_total>0){
          $n  =   1;
          while($val = $result->fetch_assoc()){ 
            $user_info = ¤_lookup_user_by_id($val['id_user_reg']);
            $user_name =  $user_info[0]['name'].' '.$user_info[0]['ap_pat'].' '.$user_info[0]['ap_mat'];
          $i = 1;
            ?>
          <tr>
            <td class="text-center"> <?php echo $val['id'];?></td>
            <td class="text-center"> <?php print_r($user_name);?></td>
            <td class="text-center"> <?php echo $val['date'];?></td>
            <!-- <td class="text-center">
              <?php 
                if ($reqop['acto'] === '1')
                echo '<span class="label label-info">Nacimiento</span>';
                elseif ($reqop['acto'] === '2' || $reqop['acto'] === '7')
                echo '<span class="label label-warning">Matrimonio</span>';
                elseif ($reqop['acto'] === '3')
                echo '<span class="label label-danger">Divorcio</span>';
                elseif ($reqop['acto'] === '4')
                echo '<span class="label label-info">Defuncion</span>';
                elseif ($reqop['acto'] === '5')
                echo '<span class="label label-warning">Reconociminetos</span>';
              ?>
            </td>             -->
            <td class="text-center"> De <?php echo $val['start'];?> a <?php echo $val['end'];?></td>

            <td class="text-center"> <?php echo $val['place'];?></td>
            <td class="text-center"> <?php echo $val['dep_conv'];?></td>

            <td class="text-center"> <?php echo $val['service'];?></td>
            <td class="text-center"> <?php echo $val['date_reg'];?></td>
          <td class="text-center" <?php //Funcion de Botones?>>

            <a href="♤-view?id=<?php echo ((int)$val['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-eye-open"></span>
            </a>

            <a href="♤-edit_entry?id=<?php echo ((int)$val['id']);?>" class="btn btn-warning btn-xs"title="Ver" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-pencil"></span>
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