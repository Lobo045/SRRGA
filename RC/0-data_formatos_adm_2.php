<?php
  $page_title = 'DATA';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user   = current_user();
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

    <div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-heading">
    <strong>
    <span class="glyphicon-panel glyphicon-inbox"></span>
    <span>Control de Entrega de Cajas</span>
    </strong>
    <div id="botton-right">
    <a href="0-data_formatos_adm" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
    </div>
    </div>
                  
    <div class="panel-body">
    <div class="col-md-12">
    <hr>
    <form method="get" action="<?php echo $_SERVER['PHP_SELF'];?>" class="form-inline">
    <select name="Caja" onchange="submit()" class="form-control">
    <option>Seleccione Caja</option>
    <?php $Continentqry   =   $db->query
    ('SELECT DISTINCT a.box_entr,g.format_name
      FROM rc_format_delivery a
      LEFT JOIN rc_alm_form g ON g.id = a.format_entr
      ORDER BY a.box_entr DESC');
      while($crow = $Continentqry->fetch_assoc()) 
        {
        echo "<option";
        if(isset($_REQUEST['Caja']) and $_REQUEST['Caja']==$crow['box_entr']) echo ' selected="selected"';
        echo ">{$crow['box_entr']}</option>\n";
        }
      ?>
      </select>
      </form>
      <hr>
	    <?php
      if(isset($_REQUEST['Caja'])) {
        $condition		=	"";
        if(isset($_GET['Caja']) and $_GET['Caja']!="")
        {
          $condition		.=	"a.box_entr='".$_GET['Caja']."'";
        }
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query
        ("SELECT DISTINCT a.id
          FROM rc_format_delivery a
          WHERE ".$condition." AND a.active='1'
          ORDER BY a.box_entr DESC");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();	     
        $result	=	$db->query
        ("SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',concat_ws(' ', k.name,k.ap_pat, k.ap_mat) AS 'ussoli',a.id,f.place,a.ra1_entr,a.ra2_entr,format_delive,a.first_mov,a.box_entr,b.name_tipo,b.label_type AS 'label_format',a.box_sta_form,a.solu_entr,s.name_tipo AS 'sta_rem',s.label_type,g.format_name AS 'tformat',g.color_type,a.tot_entr,a.box_cont_sec,a.format_entr
          FROM rc_format_delivery a
          LEFT JOIN municipality m ON m.id = a.mun_entr
          LEFT JOIN users u ON u.id = a.us_add
          LEFT JOIN users k ON k.id = a.us_soli
          LEFT JOIN rc_status_delivery s ON s.id = a.solu_entr
          LEFT JOIN places f ON f.id = a.pla_entr
          LEFT JOIN rc_status_format b ON b.id = a.box_sta_form
          LEFT JOIN rc_alm_form g ON g.id = a.format_entr
          WHERE ".$condition." AND a.active='1'
          ORDER BY a.ra1_entr DESC".$pages->limit."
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
    </div>
		
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
          <th class="text-center" style="width: 1%;">#</th>
          <th class="text-center" style="width: 1%;">Formato:</th>
          <th class="text-center" style="width: 1%;">Caja:</th>
          <th class="text-center" style="width: 5%;">Lugar:</th>
          <th class="text-center" style="width: 1%;">Solicita:</th>
          <th class="text-center" style="width: 20%;">Rango de Formatos de Entrega:</th>
          <th class="text-center" style="width: 1%;">Cantidad de Caja:</th>
          <th class="text-center" style="width: 1%;">Total Entregado:</th>
          <th class="text-center" style="width: 1%;">Quedan:</th>
          <th class="text-center" style="width: 1%;">Estado de Formato:</th>
          <th class="text-center" style="width: 1%;">Estado:</th>
          <th class="text-center" style="width: 10%;">Fecha Ingreso:</th>
          <th class="text-center" style="width: 1%;">Entrega:</th>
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
          <td class="text-center"><span class="label" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['tformat'])?></span></td>
          <td class="text-center"><?php echo remove_junk($val['box_entr']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['place']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['ussoli']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['ra1_entr']); ?> a <?php echo remove_junk($val['ra2_entr']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['tot_entr']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['format_delive']); ?></td>
          <td class="text-center"><?php if (remove_junk($val['box_cont_sec']) === '0') echo'<span class="label label-danger">Caja Vacia</span>';
                                    elseif (remove_junk($val['box_cont_sec']) <> '0') echo remove_junk($val['box_cont_sec']);?>
          </td>
          <td class="text-center"><span class="label <?php echo $val['label_format'];?>"><?php echo $val['name_tipo'];?></span></td>
          <td class="text-center"><span class="label <?php echo $val['label_type'];?>"><?php echo $val['sta_rem'];?></span></td>
          <td class="text-center"><?php echo read_date($val['first_mov']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['usname']); ?></td>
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
    </div>

    </div>





<?php include_once('layouts/footer.php'); ?>
