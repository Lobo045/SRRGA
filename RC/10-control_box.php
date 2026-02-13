<?php
  $page_title = 'Almacen Cajas';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
  $user = current_user();
  $secure_dep   = remove_junk(ucfirst($user['user_dept']));
  $uaenc        = remove_junk(ucfirst($user['user_enc']));
  $usfix        = remove_junk(ucfirst($user['id']));
  $config       = find_by_id('user_conf',$usfix);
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

<?PHP //div If?>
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

  <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Registro Lote:</span></strong>
  <?PHP //div botton-right ?>
    <div class="pull-right">
      <a onclick="history.back()" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      <a href="10-control_rem?RC=Incompleto" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-inbox"></span>Lotes</a>
      <a href="10-control_box_delivery?remesa=<?php echo (int)$_GET['remesa'];?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-indent-left"></span>Resumen por Entrega</a>
      
      <?php if($secure_dep === '1'): //1: Sistemas?>
        <?php if(remove_junk($sec['box_tot']) <> remove_junk($sec2['COUNT(*)'])):?>
        <a href="10-add_box?remesa=<?php echo (int)$_GET['remesa'];?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Cajas</a>
        <?php endif?>
        <?php if(remove_junk($sec['box_tot']) <= remove_junk($sec2['COUNT(*)'])):?>
        <a class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-lock"></span>Remesa Completa</a>
        <?php endif?>
      <?php endif;?>
      <?php if($secure_dep === '10'): //1: Almacen?>
        <?php if(remove_junk($sec['box_tot']) <> remove_junk($sec2['COUNT(*)'])):?>
        <a href="10-add_box?remesa=<?php echo (int)$_GET['remesa'];?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Cajas</a>
        <?php endif?>
        <?php if(remove_junk($sec['box_tot']) <= remove_junk($sec2['COUNT(*)'])):?>
        <a class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-lock"></span>Remesa Completa</a>
        <?php endif?>
      <?php endif;?>

    </div>
  <?PHP //div botton-right ?>
  </div>
<?PHP //div If?>

<?PHP //div panel body?>
  <div class="panel-body">
  <?php
    $condition		.=	"".$_GET['remesa'].""; 
    //Main query
    $pages = new Paginator;
    $pages->default_ipp = 10;
    $sql_forms = $box_rem = $db->query
    ("SELECT DISTINCT a.id
    FROM rc_alm_box a
    WHERE a.rem_alm ='".$condition."' AND a.active='1'
    ORDER BY a.box_alm ASC");
    $pages->items_total = $sql_forms->num_rows;
    $pages->mid_range = 9;
    $pages->paginate();	     
    $result	=	$db->query
    ("SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',a.id,a.year_alm,a.mounth_alm,f.place,
    a.ofi_alm,m.name,m.name AS 'munic',a.box_alm,a.ra1_alm,a.ra2_alm,a.tot_alm,a.edit_alm_rem,a.edit_alm_box,
    a.solu_alm,s.name_tipo,a.active,a.urank,a.first_mov,a.last_mov,a.last_mov
    FROM rc_alm_box a
    LEFT JOIN municipality m ON m.id = a.mun_alm
    LEFT JOIN users u ON u.id = a.us_add
    LEFT JOIN status_sol s ON s.id = a.solu_alm
    LEFT JOIN places f ON f.id = a.pla_alm
    WHERE a.rem_alm ='".$condition."' AND a.active='1'
    ORDER BY a.box_alm ASC".$pages->limit."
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
    <th class="text-center" style="width: 5%;">Num. Caja:</th>
    <th class="text-center" style="width: 5%;">Rango de Formatos:</th>
    <th class="text-center" style="width: 5%;">Estado de Caja:</th>
    <th class="text-center" style="width: 5%;">Total:</th>
    <th class="text-center" style="width: 5%;">Fecha de Ingreso:</th>
    <th class="text-center" style="width: 5%;">Ingreso:</th>
    <th class="text-center" style="width: 5%;">No. Editado:</th>
    <th class="text-center" style="width: 5%;">Acciones:</th>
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
    <td class="text-center"><?php echo remove_junk($val['box_alm']);?></td>
    <td class="text-center"><?php echo remove_junk($val['ra1_alm']);?> a <?php echo remove_junk($val['ra2_alm']);?></td>
    <td class="text-center">
    <?php 
    if(remove_junk($val['tot_alm']) === $d_form)
    {echo'<span class="label label-success">Correcto</span>';}
    else{echo'<span class="label label-danger">Incorrecto</span>';}
    ?>
    </td>
    <td class="text-center"> <?php echo remove_junk($val['tot_alm']); ?></td>
    <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
    <td class="text-center"> <?php echo remove_junk($val['usname']); ?></td>
    <td class="text-center"> <?php echo remove_junk($val['edit_alm_box']); ?></td>   
    <td class="text-center">
    <a href="10-view_box?remesa=<?php echo (int)$_GET['remesa'];?>&box=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
    <span class="glyphicon-btn-s glyphicon-search"></span>
    </a>

    <?php if($secure_dep === '1'): //1: Sistemas?>
      <a href="10-edit_box?remesa=<?php echo (int)$_GET['remesa'];?>&box=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Ver" data-toggle="tooltip">
        <span class="glyphicon-btn-s glyphicon-pencil"></span>
      </a>
    <?php endif;?>

    <?php if($secure_dep === '10'): //1: Almacen?>
      <a href="10-edit_box?remesa=<?php echo (int)$_GET['remesa'];?>&box=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Ver" data-toggle="tooltip">
        <span class="glyphicon-btn-s glyphicon-pencil"></span>
      </a>
    <?php endif;?>

    </td>
    </td>
    </tr>
    <?php 
    }
    }else{?>	
    <tr>
    <td colspan="13" align="center"><strong>No se encontraron cajas: <a href="10-add_box?remesa=<?php echo (int)$_GET['remesa'];?>" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\add.png">Agregar Cajas</a></strong></td>
    </tr>
    <?php } ?>
    </tbody>
  </table>
  </div>
<?PHP //div panel body?>

</div>
</div>

<?php include_once('layouts/footer.php'); ?>
