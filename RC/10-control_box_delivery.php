<?php
  $page_title = 'Almacen Cajas';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
  $user = current_user();
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $usfix = remove_junk(ucfirst($user['id']));
  $config = find_by_id('user_conf',$usfix);
?>

<?php
  $box_rem = find_box_alm_id((int)$_GET['remesa']);
  $data_rem = secure_rem_alm($_GET['remesa']);
  //Si no se encuentra el Dato Redirigir
  if(!$data_rem){
  $session->msg("d","No se encuentra la Remesa.");
  redirect('10-control_rem');
  }
?>

<?php //marca Cantidad por caja de Remesa en cada Caja
  $data_form  = secure_rem_alm($_GET['remesa']);
  foreach ($data_form as $dform): //Indicacion?>
  <?php 
  $d_form   = remove_junk($dform['format_one_box']);
?><?php endforeach; ?>


<?php
// Seguridad F-2
 foreach ($data_rem as $sec):?>
  <?php 
  $secure_2 = count_box_alm($_GET['remesa']); 
  $secure_3 = remove_junk($sec['format_alm']);
  ?>
  <?php foreach ($secure_2 as $sec2):?>
  <?php
  if(remove_junk($sec['box_tot']) <= remove_junk($sec2['COUNT(*)']))
  {

  }
  ?>
  <?php endforeach; ?>
  <?php endforeach; ?>

<?php include_once('layouts/header.php'); ?>
  
<div class="panel-body">
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
    </div>

<div class="row">
<div  class="col-md-12">
<div class="panel panel-default">

<?php if($secure_3 === '1'): //Formato Unico?>
  <div class="panel-format-green clearfix">
<?php endif;?>

<?php if($secure_3 === '2'): //Formato Unico?>
  <div class="panel-format-brown clearfix">
<?php endif;?>
<?php if($secure_3 === '3'): //Formato Unico?>
  <div class="panel-format-pink clearfix">
<?php endif;?>
<?php if($secure_3 === '4'): //Formato Unico?>
  <div class="panel-format-yellow clearfix">
<?php endif;?>
<?php if($secure_3 === '5'): //Formato Unico?>
  <div class="panel-format-lemon clearfix">
<?php endif;?>

<?php if($secure_3 === '6'): //Formatos Diferentes?>
    <div class="panel-format-neutral clearfix">
  <?php endif;?>

  <?php if($secure_3 === '7'): //Formatos Diferentes?>
    <div class="panel-format-neutral clearfix">
  <?php endif;?>

  <?php if($secure_3 === '8'): //Formatos Diferentes?>
    <div class="panel-format-neutral clearfix">
  <?php endif;?>

  <strong>
  <?php foreach ($data_rem as $rem):?>
    <strong><span class="glyphicon-panel glyphicon-inbox"></span>
    <span>Registro en Orden: <?php echo remove_junk($rem['ord_alm']); ?>, Cajas: <?php echo remove_junk($rem['box_tot']); ?>, Rango: (<?php echo remove_junk($rem['ra1_alm']); ?> - <?php echo remove_junk($rem['ra2_alm']); ?>)</span></strong>
  <?php endforeach; ?>
  </strong>
  <div class="pull-right">
  <a href="10-control_rem?RC=Incompleto" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\remes.png">Lotes</a>
  <a href="10-control_box?remesa=<?php echo (int)$_GET['remesa'];?>" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\B\Box_open.png">Resumen por Cajas</a>
  <?php if(remove_junk($sec['box_tot']) <> remove_junk($sec2['COUNT(*)'])):?>
    <a href="10-add_box?remesa=<?php echo (int)$_GET['remesa'];?>" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\add.png">Agregar Cajas</a>
  <?php endif?>
  <?php if(remove_junk($sec['box_tot']) <= remove_junk($sec2['COUNT(*)'])):?>
    <a class="btn btn-warning"><img class="img-botton" src=".\libs\css\img\W\close.png">Remesa Completa</a>
  <?php endif?>
</div>
</div>
              
<div class="panel-body">
	<?php
    $condition		.=	"".$_GET['remesa'].""; 
    //Main query
    $pages = new Paginator;
    $pages->default_ipp = 10;
    $sql_forms = $box_rem = $db->query
    ("SELECT DISTINCT a.id
    FROM rc_format_delivery a
    WHERE a.rem_entr ='".$condition."' AND a.active='1'
    ORDER BY a.box_entr ASC");
    $pages->items_total = $sql_forms->num_rows;
    $pages->mid_range = 9;
    $pages->paginate();	     
    $result	=	$db->query
    ("SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',concat_ws(' ', k.name,k.ap_pat, k.ap_mat) AS 'ussoli',a.id,f.place,a.ra1_entr,a.ra2_entr,format_delive,a.first_mov,a.box_entr,b.name_tipo,a.box_sta_form,a.solu_entr,s.name_tipo AS 'sta_rem'
    FROM rc_format_delivery a
    LEFT JOIN municipality m ON m.id = a.mun_entr
    LEFT JOIN users u ON u.id = a.us_add
    LEFT JOIN users k ON k.id = a.us_soli
    LEFT JOIN rc_status_rem s ON s.id = a.solu_entr
    LEFT JOIN places f ON f.id = a.pla_entr
    LEFT JOIN rc_status_format b ON b.id = a.box_sta_form
    WHERE a.rem_entr ='".$condition."' AND a.active='1'
    ORDER BY a.first_mov ASC".$pages->limit."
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
          <th class="text-center" style="width: 5%;">Caja:</th>
          <th class="text-center" style="width: 5%;">Lugar:</th>
          <th class="text-center" style="width: 5%;">Solicita:</th>
          <th class="text-center" style="width: 5%;">Rango de Formatos de Entrega:</th>
          <th class="text-center" style="width: 5%;">Total Entregado:</th>
          <th class="text-center" style="width: 5%;">Estado de Formato:</th>
          <th class="text-center" style="width: 5%;">Estado:</th>
          <th class="text-center" style="width: 5%;">Fecha Ingreso:</th>
          <th class="text-center" style="width: 5%;">Entrega:</th>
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
          <td class="text-center"> <?php echo remove_junk($val['box_entr']); ?></td>
          <td class="text-center"> <?php echo remove_junk($val['place']); ?></td>
          <td class="text-center"> <?php echo remove_junk($val['ussoli']); ?></td>
          <td class="text-center"> <?php echo remove_junk($val['ra1_entr']); ?> a <?php echo remove_junk($val['ra2_entr']); ?></td>
          <td class="text-center"> <?php echo remove_junk($val['format_delive']); ?></td>

          <td class="text-center"> 
          <?php 
            if (remove_junk($val['box_sta_form']) === '1')
            echo'<span class="label label-success">'.$val['name_tipo'].'</span>';
            elseif (remove_junk($val['box_sta_form']) === '2')
            echo'<span class="label label-warning">'.$val['name_tipo'].'</span>';
            elseif (remove_junk($val['box_sta_form']) === '3')
            echo'<span class="label label-warning">'.$val['name_tipo'].'</span>';
            elseif (remove_junk($val['box_sta_form']) === '4')
            echo'<span class="label label-danger">'.$val['name_tipo'].'</span>';
            elseif (remove_junk($val['box_sta_form']) === '')
            echo '<span class="label label-danger">ERROR</span>';
            elseif (remove_junk($val['box_sta_form']) <> 'Otro')
            echo remove_junk($val['name_tipo']);;
            ?>
          </td>
          <td class="text-center"> <?php echo remove_junk($val['sta_rem']); ?></td>
          <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
          <td class="text-center"> <?php echo remove_junk($val['usname']); ?></td>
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
  <?php include_once('layouts/footer.php'); ?>
