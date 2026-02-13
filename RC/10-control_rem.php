<?php
  $page_title = 'Almacen';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
  $user = current_user();
  $secure_dep       = remove_junk(ucfirst($user['user_dept']));
  $select           = $_GET['select'];
  $menu_rem             = $_GET['menu'];
  $totbox_I = count_box_total(1);
  $totbox_C = count_box_total(2);
  $totbox_E = count_box_total(4);
  $totform  = count_format_total();
?>


<?php foreach ($totbox_I as $totb): //Eliminar?>
<?php $countbox_I = remove_junk($totb['totbox']); ?></td>
<?php endforeach; ?>
<?php foreach ($totbox_C as $totb):?>
<?php $countbox_C = remove_junk($totb['totbox']); ?></td>
<?php endforeach; ?>
<?php foreach ($totbox_E as $totb):?>
<?php $countbox_E = remove_junk($totb['totbox']); ?></td>
<?php endforeach; //Eliminar?>

<?php include_once('layouts/header.php'); ?>
  
<div class="panel-body">
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<?php if(empty($menu_rem)): //7-Formato Unico ?>
  <?php // Botones ?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-format-neutral clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-list-alt"></span><span>Menu control de Lotes</span>
    </strong>
    <div class="pull-right">
      <?php if($secure_dep === '1'): //1: Sistemas?>
        <a href="10-add_rem" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span><span>Agregar Lote</span></a>
        <a href="10-control_rem.php?RC=Cancelados" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span><span>Agregar Cajas en lotes</span></a>
      <?php endif;?>
      <?php if($secure_dep === '10'): //1: Almacen?>
        <a href="10-add_rem" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span><span>Agregar Lote</span></a>
        <a href="10-control_rem.php?RC=Cancelados" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span><span>Agregar Cajas en lotes</span></a>
      <?php endif;?>
    </div>
    </div>
    <div class="panel-body">
      <a href="10-control_rem?menu=2" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Lista de ultimas cajas registradas</a>
      <a href="10-data_rem" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-stats"></span><span>Datos y Graficas</span></a>
      <?php if($secure_dep === '1'): //1: Sistemas?>
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#Modalnote"><span class="glyphicon-btn-xl glyphicon-exclamation-sign"></span><span>Video explicativo (Obsoleto Solo Sistemas)</button>
      <?php endif;?>
    </div>

    </div>
    </div>
  </div>

<?php if(empty($select)): //si select esta vacio mostrar ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Control de Lotes</span></strong>
      <div class="pull-right">
      </div>
    </div>   
    <div class="panel-body">
      <form method="get" action="<?php echo pathinfo($_SERVER['PHP_SELF'], PATHINFO_FILENAME);?>" class="form-inline">
        <select name="RC" onchange="submit()" class="form-control">
          <option>Seleccione</option>
          <?php $Continentqry = $db->query
          ('SELECT DISTINCT a.solu_alm, b.name_tipo FROM rc_alm_rem a LEFT JOIN rc_status_rem b ON b.id = a.solu_alm ORDER BY a.solu_alm ASC');
          while($crow = $Continentqry->fetch_assoc()) 
          {echo "<option";
          if(isset($_REQUEST['RC']) and $_REQUEST['RC']==$crow['name_tipo']) echo ' selected="selected"';
          echo ">{$crow['name_tipo']}</option>\n";}
          ?>
        </select>
      </form>
      <?php
        if(isset($_REQUEST['RC'])) {$condition		=	"";
        if(isset($_GET['RC']) and $_GET['RC']!="")
        {$condition .= "b.name_tipo='".$_GET['RC']."'";}
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query
        ("SELECT a.solu_alm
        FROM rc_alm_rem a
        LEFT JOIN rc_status_rem b ON b.id = a.solu_alm
        WHERE ".$condition." AND a.active='1' 
        ORDER BY a.ra1_alm ASC ");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();	     
        $result	=	$db->query(
        "SELECT a.id,a.year_alm,a.mounth_alm,f.place,a.format_alm,g.format_name AS 'tformat',a.format_cant,concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'usmod',
        a.ofi_alm,m.name,m.name AS 'munic',ord_alm,box_tot,b.name_tipo AS 'namstat',ra1_alm,ra2_alm,a.edit_alm_rem,
        a.solu_alm,a.active,a.urank,u.name AS 'usname',a.first_mov,a.last_mov,g.color_type
        FROM rc_alm_rem a
        LEFT JOIN rc_status_rem b ON b.id = a.solu_alm
        LEFT JOIN municipality m ON m.id = a.mun_alm
        LEFT JOIN users u ON u.id = a.us_add
        LEFT JOIN users i ON i.id = a.us_mod
        LEFT JOIN places f ON f.id = a.pla_alm
        LEFT JOIN rc_alm_form g ON g.id = a.format_alm
        WHERE ".$condition." AND a.active='1'
        ORDER BY a.last_mov DESC".$pages->limit." ");}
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
            <th class="text-center" style="width: 5%;">Orden:</th>
            <th class="text-center" style="width: 5%;">Tipo de Formato:</th>
            <th class="text-center" style="width: 5%;">Cajas en Orden:</th>
            <th class="text-center" style="width: 10%;">Rango:</th>
            <th class="text-center" style="width: 5%;">Cantidad Ingresado:</th>
            <th class="text-center" style="width: 5%;">Cantidad Actual:</th>
            <th class="text-center" style="width: 5%;">Estado de Ingreso:</th>
            <th class="text-center" style="width: 5%;">Cajas Ingresadas:</th>
            <th class="text-center" style="width: 5%;">Ingreso:</th>
            <th class="text-center" style="width: 5%;">Ingreso:</th>
            <th class="text-center" style="width: 5%;">Editado:</th>
            <th class="text-center" style="width: 5%;">No. Editado:</th>
            <th class="text-center" style="width: 5%;">Ult. Fecha:</th>
            <th class="text-center" style="width: 5%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php if($pages->items_total>0){$n = 1; while($val = $result->fetch_assoc()){ ?>
          <tr>
            <td><?php echo $n++;?></td>
            <td class="text-center"> <?php echo remove_junk($val['ord_alm']); ?></td>
            <td class="text-center"><span class="label" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['tformat'])?></span></td>
            <td class="text-center"> <?php echo remove_junk($val['box_tot']); ?></td>
            <td class="text-center"> <?php echo remove_junk($val['ra1_alm']); ?> - <?php echo remove_junk($val['ra2_alm']); ?></td>
            <td class="text-center"> <?php echo remove_junk($val['format_cant']); ?></td>
            <?php $contbox = count_box_alm($val['id']); ?>
            <?php foreach ($contbox as $cont):?>
              <td class="text-center"><?php 
                if      ($cont['totform'] === '0')                  echo'<span class="label label-danger">Vacio</span>';
                elseif  ($cont['totform'] === $val['format_cant'])  echo'<span class="label label-info">'.remove_junk($cont['totform']).'</span>';
                elseif  ($cont['totform'] <> $val['format_cant'])   echo'<span class="label label-warning">'.remove_junk($cont['totform']).'</span>';?>
              </td>
              <td class="text-center"> 
                <?php 
                  if (remove_junk($val['box_tot']) === remove_junk($cont['COUNT(*)']))
                  echo'<span class="label label-success">Completo</span>';
                  elseif (remove_junk($val['box_tot']) < remove_junk($cont['COUNT(*)']))
                  echo '<span class="label label-warning">Cajas Extra</span>';
                  elseif (remove_junk($val['box_tot']) <> remove_junk($cont['COUNT(*)']))
                  echo '<span class="label label-danger">Incompleto</span>';
                ?>
              </td>
              <td class="text-center"> <?php echo remove_junk($cont['COUNT(*)']); ?></td>
            <?php endforeach; ?>
            <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
            <td class="text-center"> <?php echo remove_junk($val['usname']); ?></td>  
            <td class="text-center"> <?php echo remove_junk($val['usmod']); ?></td>
            <td class="text-center"> <?php echo remove_junk($val['edit_alm_rem']); ?></td>
            <td class="text-center"> <?php echo read_date($val['last_mov']); ?></td>
            <td class="text-center">
            <?php if($val['solu_alm'] === '1'):?>
              <?php //if($cont['COUNT(*)'] <= '1'):?>
              <a href="10-edit_rem?id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-pencil"></span>
              </a>
              <a href="10-cancel_rem?id=<?php echo (int)$val['id'];?>" class="btn btn-danger btn-xs"  title="Cancelar" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-remove"></span>
              </a>
              <a href="10-control_box.php?remesa=<?php echo (int)$val['id'];?>" class="btn btn-accept btn-xs"  title="Agregar Cajas" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-plus-sign"></span>
              </a>
              <?php //endif;?>
            <?php endif;?>
            <?php if($val['solu_alm'] === '2'):?>
              <a href="10-control_box.php?remesa=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver Lote" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-search"></span>
              </a>
            <?php endif;?>
            </td>
          </tr>
          <?php } }else{?>
          <tr>
            <td colspan="15" align="center"><strong>No se Encontraron Resultados!</strong></td>
          </tr>
          <?php } ?>
        </tbody>
      </table> 
    </div>
</div></div></div>

<?php endif;?>
<?php endif;?>

<?php if($menu_rem === '2'): //7-Formato Unico ?>
  <?php // Botones ?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Menú listado de cajas con remesa</span></strong>
      <div class="pull-right">
        <?php if($secure_dep === '1'): //1: Sistemas?>
          <a href="10-add_rem" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span><span>Agregar Lote</span></a>
          <a href="10-control_rem.php?RC=Cancelados" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span><span>Agregar Cajas en lotes</span></a>
        <?php endif;?>
        <?php if($secure_dep === '10'): //1: Almacen?>
          <a href="10-add_rem" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span><span>Agregar Lote</span></a>
          <a href="10-control_rem.php?RC=Cancelados" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span><span>Agregar Cajas en lotes</span></a>
        <?php endif;?>
      </div>
    </div>

    <div class="panel-body">
      <a href="10-control_rem" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-home"></span><span>Control de Lotes</span></a>
      <a href="10-control_rem?menu=2&select=7" class="btn btn-fc-1"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Lista de Cajas F.U</a>
      <a href="10-control_rem?menu=2&select=8" class="btn btn-fh-2"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Lista de Cajas F.H</a>
      <a href="10-control_rem?menu=2&select=9" class="btn btn-oi-3"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Lista de Cajas F.O.I</a>
      <a href="10-control_rem?menu=2&select=10" class="btn btn-sm-4"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Lista de Cajas F.S.M</a>
      <a href="10-control_rem?menu=2&select=11" class="btn btn-sd-5"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Lista de Cajas F.S.D</a>
    </div>

    <div class="panel-body">
      <a href="10-control_rem?menu=2&select=12" class="btn btn-neutral-0"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Lista de Cajas F.C.Inexistencia</a>
      <a href="10-control_rem?menu=2&select=13" class="btn btn-neutral-0"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Lista de Cajas F.C.Aclaracion</a>
      <a href="10-control_rem?menu=2&select=14" class="btn btn-neutral-0"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Lista de Cajas F.C.Solteria</a>
      <a onclick="history.back()" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </div>

    </div>
    </div>
  </div>

<?php if($select === '7'): //7-Formato Unico ?>
  <div class="row"><div  class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-green clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-modal-window"></span>
      <span>Datos de seguimiento</span>
      </strong>
      <div class="pull-right">
        <a href="10-control_rem" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-home"></span><span>Control de Lotes</span></a>
      </div>
    </div>   

    <div class="panel-body"><div class="col-md-12">
      <?php
        $condition		.=	"1"; 
        $format		    .=	"1";
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $box_rem = $db->query
        ("SELECT DISTINCT a.id
        FROM rc_alm_box a
        WHERE a.active ='".$condition."' AND a.format_alm='".$format."'
        ORDER BY a.id DESC");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();	     
        $result	=	$db->query
        ("SELECT a.id,a.ra1_alm,a.ra2_alm,a.box_cont_sec,a.last_mov,a.tot_alm,a.first_mov,concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',f.place,a.box_alm,a.solu_alm,s.name_tipo AS 'sta_rem',s.label_type,g.format_name AS 'tformat',g.color_type,a.box_cont_sec,a.format_alm,a.rem_alm
        FROM rc_alm_box a
        LEFT JOIN users u ON u.id = a.us_add
        LEFT JOIN rc_status_rem s ON s.id = a.solu_alm
        LEFT JOIN places f ON f.id = a.pla_alm
        LEFT JOIN rc_alm_form g ON g.id = a.format_alm
        WHERE a.active ='".$condition."' AND a.format_alm='".$format."'
        ORDER BY a.ra1_alm DESC".$pages->limit."
        "); 
      ?>
        <?php if($pages->items_total > 0) { ?>
        <?php echo $pages->display_pages();?>
        <?php echo $pages->display_items_per_page();?>
        <?php echo $pages->display_jump_menu(); ?>
        <?php }?>
    </div></div>


		<table class="table table-bordered table-striped">
			<thead>
				<tr>
          <th class="text-center" style="width: 1%;">#</th>
          <th class="text-center" style="width: 1%;">Caja:</th>
          <th class="text-center" style="width: 1%;">Identificador:</th>
          <th class="text-center" style="width: 1%;">Remesa:</th>
          <th class="text-center" style="width: 1%;">Formato:</th>
          <th class="text-center" style="width: 10%;">Rango de Formatos de Entrega:</th>
          <th class="text-center" style="width: 1%;">Cantidad registrado:</th>
          <th class="text-center" style="width: 1%;">Cantidad actual:</th>
          <th class="text-center" style="width: 1%;">Estado:</th>
          <th class="text-center" style="width: 10%;">Fecha Ingreso:</th>
          <th class="text-center" style="width: 1%;">Ingreso:</th>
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
          <td class="text-center"><?php echo remove_junk($val['id']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['box_alm']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['rem_alm']); ?></td>
          <td class="text-center"><span class="label" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['tformat'])?></span></td>
          <td class="text-center"><?php echo remove_junk($val['ra1_alm']); ?> a <?php echo remove_junk($val['ra2_alm']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['tot_alm']); ?></td>
          <td class="text-center"><?php if (remove_junk($val['box_cont_sec']) === '0') echo'<span class="label label-danger">Caja Vacia</span>';
                                    elseif (remove_junk($val['box_cont_sec']) <> '0') echo remove_junk($val['box_cont_sec']);?>
          </td>
          <td class="text-center"><span class="label <?php echo $val['label_type'];?>"><?php echo $val['sta_rem'];?></span></td>
          <td class="text-center"><?php echo date_dayabc($val['first_mov']);?> <?php echo read_date($val['first_mov']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['usname']); ?></td>
          <td class="text-center">
            <a href="10-view_box?remesa=<?php echo (int)$val['rem_alm'];?>&box=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver Lote" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-search"></span>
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
</div></div></div>
  <?php endif;?>

  <?php if($select === '8'): //8-Formato Homologado ?>
    <div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-format-brown clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-modal-window"></span>
    <span>Datos de seguimiento de las Cajas</span>
    </strong>
    <div class="pull-right">
    <a href="10-control_rem" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-home"></span><span>Control de Lotes</span></a>

    </div>
    </div>
              
    <div class="panel-body">
    <?php
      $condition		.=	"1"; 
      $format		    .=	"2";
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT a.id
      FROM rc_alm_box a
      WHERE a.active ='".$condition."' AND a.format_alm='".$format."'
      ORDER BY a.id DESC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT a.id,a.ra1_alm,a.ra2_alm,a.box_cont_sec,a.last_mov,a.tot_alm,a.first_mov,concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',f.place,a.box_alm,a.solu_alm,s.name_tipo AS 'sta_rem',s.label_type,g.format_name AS 'tformat',g.color_type,a.box_cont_sec,a.format_alm,a.rem_alm
      FROM rc_alm_box a
      LEFT JOIN users u ON u.id = a.us_add
      LEFT JOIN rc_status_rem s ON s.id = a.solu_alm
      LEFT JOIN places f ON f.id = a.pla_alm
      LEFT JOIN rc_alm_form g ON g.id = a.format_alm
      WHERE a.active ='".$condition."' AND a.format_alm='".$format."'
      ORDER BY a.ra1_alm DESC".$pages->limit."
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
          <th class="text-center" style="width: 1%;">Caja:</th>
          <th class="text-center" style="width: 1%;">Identificador:</th>
          <th class="text-center" style="width: 1%;">Remesa:</th>
          <th class="text-center" style="width: 1%;">Formato:</th>
          <th class="text-center" style="width: 10%;">Rango de Formatos de Entrega:</th>
          <th class="text-center" style="width: 1%;">Cantidad registrado:</th>
          <th class="text-center" style="width: 1%;">Cantidad actual:</th>
          <th class="text-center" style="width: 1%;">Estado:</th>
          <th class="text-center" style="width: 10%;">Fecha Ingreso:</th>
          <th class="text-center" style="width: 1%;">Ingreso:</th>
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
          <td class="text-center"><?php echo remove_junk($val['id']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['box_alm']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['rem_alm']); ?></td>
          <td class="text-center"><span class="label" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['tformat'])?></span></td>
          <td class="text-center"><?php echo remove_junk($val['ra1_alm']); ?> a <?php echo remove_junk($val['ra2_alm']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['tot_alm']); ?></td>
          <td class="text-center"><?php if (remove_junk($val['box_cont_sec']) === '0') echo'<span class="label label-danger">Caja Vacia</span>';
                                    elseif (remove_junk($val['box_cont_sec']) <> '0') echo remove_junk($val['box_cont_sec']);?>
          </td>
          <td class="text-center"><span class="label <?php echo $val['label_type'];?>"><?php echo $val['sta_rem'];?></span></td>
          <td class="text-center"><?php echo date_dayabc($val['first_mov']);?> <?php echo read_date($val['first_mov']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['usname']); ?></td>
          <td class="text-center">
            <a href="10-view_box?remesa=<?php echo (int)$val['rem_alm'];?>&box=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver Lote" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-search"></span>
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
    </div>
  <?php endif;?>

  <?php if($select === '9'): //9-Solicitud de Orden de Inumacion ?>
    <div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-format-pink clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-modal-window"></span>
    <span>Datos de seguimiento de las Cajas</span>
    </strong>
    <div class="pull-right">
    <a href="10-control_rem" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-home"></span><span>Control de Lotes</span></a>

    </div>
    </div>
              
    <div class="panel-body">
    <?php
      $condition		.=	"1";
      $format		    .=	"3";
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT a.id
      FROM rc_alm_box a
      WHERE a.active ='".$condition."' AND a.format_alm='".$format."'
      ORDER BY a.id DESC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT a.id,a.ra1_alm,a.ra2_alm,a.box_cont_sec,a.last_mov,a.tot_alm,a.first_mov,concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',f.place,a.box_alm,a.solu_alm,s.name_tipo AS 'sta_rem',s.label_type,g.format_name AS 'tformat',g.color_type,a.box_cont_sec,a.format_alm,a.rem_alm
      FROM rc_alm_box a
      LEFT JOIN users u ON u.id = a.us_add
      LEFT JOIN rc_status_rem s ON s.id = a.solu_alm
      LEFT JOIN places f ON f.id = a.pla_alm
      LEFT JOIN rc_alm_form g ON g.id = a.format_alm
      WHERE a.active ='".$condition."' AND a.format_alm='".$format."'
      ORDER BY a.ra1_alm DESC".$pages->limit."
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
          <th class="text-center" style="width: 1%;">Caja:</th>
          <th class="text-center" style="width: 1%;">Identificador:</th>
          <th class="text-center" style="width: 1%;">Remesa:</th>
          <th class="text-center" style="width: 1%;">Formato:</th>
          <th class="text-center" style="width: 10%;">Rango de Formatos de Entrega:</th>
          <th class="text-center" style="width: 1%;">Cantidad registrado:</th>
          <th class="text-center" style="width: 1%;">Cantidad actual:</th>
          <th class="text-center" style="width: 1%;">Estado:</th>
          <th class="text-center" style="width: 10%;">Fecha Ingreso:</th>
          <th class="text-center" style="width: 1%;">Ingreso:</th>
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
          <td class="text-center"><?php echo remove_junk($val['id']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['box_alm']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['rem_alm']); ?></td>
          <td class="text-center"><span class="label" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['tformat'])?></span></td>
          <td class="text-center"><?php echo remove_junk($val['ra1_alm']); ?> a <?php echo remove_junk($val['ra2_alm']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['tot_alm']); ?></td>
          <td class="text-center"><?php if (remove_junk($val['box_cont_sec']) === '0') echo'<span class="label label-danger">Caja Vacia</span>';
                                    elseif (remove_junk($val['box_cont_sec']) <> '0') echo remove_junk($val['box_cont_sec']);?>
          </td>
          <td class="text-center"><span class="label <?php echo $val['label_type'];?>"><?php echo $val['sta_rem'];?></span></td>
          <td class="text-center"><?php echo date_dayabc($val['first_mov']);?> <?php echo read_date($val['first_mov']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['usname']); ?></td>
          <td class="text-center">
            <a href="10-view_box?remesa=<?php echo (int)$val['rem_alm'];?>&box=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver Lote" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-search"></span>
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
    </div>
  <?php endif;?>

  <?php if($select === '10'): //10-Formato Solicitud de Matrimonio ?>
    <div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-format-yellow clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-modal-window"></span>
    <span>Datos de seguimiento de las Cajas</span>
    </strong>
    <div class="pull-right">
    <a href="10-control_rem" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-home"></span><span>Control de Lotes</span></a>

    </div>
    </div>
              
    <div class="panel-body">
    <?php
      $condition		.=	"1";
      $format		    .=	"4";
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT a.id
      FROM rc_alm_box a
      WHERE a.active ='".$condition."' AND a.format_alm='".$format."'
      ORDER BY a.id DESC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT a.id,a.ra1_alm,a.ra2_alm,a.box_cont_sec,a.last_mov,a.tot_alm,a.first_mov,concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',f.place,a.box_alm,a.solu_alm,s.name_tipo AS 'sta_rem',s.label_type,g.format_name AS 'tformat',g.color_type,a.box_cont_sec,a.format_alm,a.rem_alm
      FROM rc_alm_box a
      LEFT JOIN users u ON u.id = a.us_add
      LEFT JOIN rc_status_rem s ON s.id = a.solu_alm
      LEFT JOIN places f ON f.id = a.pla_alm
      LEFT JOIN rc_alm_form g ON g.id = a.format_alm
      WHERE a.active ='".$condition."' AND a.format_alm='".$format."'
      ORDER BY a.ra1_alm DESC".$pages->limit."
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
          <th class="text-center" style="width: 1%;">Caja:</th>
          <th class="text-center" style="width: 1%;">Identificador:</th>
          <th class="text-center" style="width: 1%;">Remesa:</th>
          <th class="text-center" style="width: 1%;">Formato:</th>
          <th class="text-center" style="width: 10%;">Rango de Formatos de Entrega:</th>
          <th class="text-center" style="width: 1%;">Cantidad registrado:</th>
          <th class="text-center" style="width: 1%;">Cantidad actual:</th>
          <th class="text-center" style="width: 1%;">Estado:</th>
          <th class="text-center" style="width: 10%;">Fecha Ingreso:</th>
          <th class="text-center" style="width: 1%;">Ingreso:</th>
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
          <td class="text-center"><?php echo remove_junk($val['id']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['box_alm']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['rem_alm']); ?></td>
          <td class="text-center"><span class="label" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['tformat'])?></span></td>
          <td class="text-center"><?php echo remove_junk($val['ra1_alm']); ?> a <?php echo remove_junk($val['ra2_alm']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['tot_alm']); ?></td>
          <td class="text-center"><?php if (remove_junk($val['box_cont_sec']) === '0') echo'<span class="label label-danger">Caja Vacia</span>';
                                    elseif (remove_junk($val['box_cont_sec']) <> '0') echo remove_junk($val['box_cont_sec']);?>
          </td>
          <td class="text-center"><span class="label <?php echo $val['label_type'];?>"><?php echo $val['sta_rem'];?></span></td>
          <td class="text-center"><?php echo date_dayabc($val['first_mov']);?> <?php echo read_date($val['first_mov']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['usname']); ?></td>
          <td class="text-center">
            <a href="10-view_box?remesa=<?php echo (int)$val['rem_alm'];?>&box=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver Lote" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-search"></span>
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
    </div>
  <?php endif;?>

  <?php if($select === '11'): //11-Formato Solicitud de Divorcio ?>
    <div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-format-lemon clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-modal-window"></span>
    <span>Datos de seguimiento de las Cajas</span>
    </strong>
    <div class="pull-right">
    <a href="10-control_rem" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-home"></span><span>Control de Lotes</span></a>
    </div>
    </div>          
    <div class="panel-body">
    <?php
      $condition		.=	"1";
      $format		    .=	"5";
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT a.id
      FROM rc_alm_box a
      WHERE a.active ='".$condition."' AND a.format_alm='".$format."'
      ORDER BY a.id DESC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT a.id,a.ra1_alm,a.ra2_alm,a.box_cont_sec,a.last_mov,a.tot_alm,a.first_mov,concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',f.place,a.box_alm,a.solu_alm,s.name_tipo AS 'sta_rem',s.label_type,g.format_name AS 'tformat',g.color_type,a.box_cont_sec,a.format_alm,a.rem_alm
      FROM rc_alm_box a
      LEFT JOIN users u ON u.id = a.us_add
      LEFT JOIN rc_status_rem s ON s.id = a.solu_alm
      LEFT JOIN places f ON f.id = a.pla_alm
      LEFT JOIN rc_alm_form g ON g.id = a.format_alm
      WHERE a.active ='".$condition."' AND a.format_alm='".$format."'
      ORDER BY a.ra1_alm DESC".$pages->limit."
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
          <th class="text-center" style="width: 1%;">Caja:</th>
          <th class="text-center" style="width: 1%;">Identificador:</th>
          <th class="text-center" style="width: 1%;">Remesa:</th>
          <th class="text-center" style="width: 1%;">Formato:</th>
          <th class="text-center" style="width: 10%;">Rango de Formatos de Entrega:</th>
          <th class="text-center" style="width: 1%;">Cantidad registrado:</th>
          <th class="text-center" style="width: 1%;">Cantidad actual:</th>
          <th class="text-center" style="width: 1%;">Estado:</th>
          <th class="text-center" style="width: 10%;">Fecha Ingreso:</th>
          <th class="text-center" style="width: 1%;">Ingreso:</th>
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
          <td class="text-center"><?php echo remove_junk($val['id']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['box_alm']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['rem_alm']); ?></td>
          <td class="text-center"><span class="label" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['tformat'])?></span></td>
          <td class="text-center"><?php echo remove_junk($val['ra1_alm']); ?> a <?php echo remove_junk($val['ra2_alm']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['tot_alm']); ?></td>
          <td class="text-center"><?php if (remove_junk($val['box_cont_sec']) === '0') echo'<span class="label label-danger">Caja Vacia</span>';
                                    elseif (remove_junk($val['box_cont_sec']) <> '0') echo remove_junk($val['box_cont_sec']);?>
          </td>
          <td class="text-center"><span class="label <?php echo $val['label_type'];?>"><?php echo $val['sta_rem'];?></span></td>
          <td class="text-center"><?php echo date_dayabc($val['first_mov']);?> <?php echo read_date($val['first_mov']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['usname']); ?></td>
          <td class="text-center">
            <a href="10-view_box?remesa=<?php echo (int)$val['rem_alm'];?>&box=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver Lote" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-search"></span>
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
    </div>
  <?php endif;?>

  <?php if($select === '12'): //11-Formato Constancia Inexistencia ?>
    <div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-modal-window"></span>
    <span>Datos de seguimiento de las Cajas</span>
    </strong>
    <div class="pull-right">
    <a href="10-control_rem" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-home"></span><span>Control de Lotes</span></a>
    </div>
    </div>        
    <div class="panel-body">
    <?php
      $condition		.=	"1";
      $format		    .=	"6";
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT a.id
      FROM rc_alm_box a
      WHERE a.active ='".$condition."' AND a.format_alm='".$format."'
      ORDER BY a.id DESC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT a.id,a.ra1_alm,a.ra2_alm,a.box_cont_sec,a.last_mov,a.tot_alm,a.first_mov,concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',f.place,a.box_alm,a.solu_alm,s.name_tipo AS 'sta_rem',s.label_type,g.format_name AS 'tformat',g.color_type,a.box_cont_sec,a.format_alm,a.rem_alm
      FROM rc_alm_box a
      LEFT JOIN users u ON u.id = a.us_add
      LEFT JOIN rc_status_rem s ON s.id = a.solu_alm
      LEFT JOIN places f ON f.id = a.pla_alm
      LEFT JOIN rc_alm_form g ON g.id = a.format_alm
      WHERE a.active ='".$condition."' AND a.format_alm='".$format."'
      ORDER BY a.ra1_alm DESC".$pages->limit."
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
          <th class="text-center" style="width: 1%;">Caja:</th>
          <th class="text-center" style="width: 1%;">Identificador:</th>
          <th class="text-center" style="width: 1%;">Remesa:</th>
          <th class="text-center" style="width: 1%;">Formato:</th>
          <th class="text-center" style="width: 10%;">Rango de Formatos de Entrega:</th>
          <th class="text-center" style="width: 1%;">Cantidad registrado:</th>
          <th class="text-center" style="width: 1%;">Cantidad actual:</th>
          <th class="text-center" style="width: 1%;">Estado:</th>
          <th class="text-center" style="width: 10%;">Fecha Ingreso:</th>
          <th class="text-center" style="width: 1%;">Ingreso:</th>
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
          <td class="text-center"><?php echo remove_junk($val['id']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['box_alm']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['rem_alm']); ?></td>
          <td class="text-center"><span class="label" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['tformat'])?></span></td>
          <td class="text-center"><?php echo remove_junk($val['ra1_alm']); ?> a <?php echo remove_junk($val['ra2_alm']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['tot_alm']); ?></td>
          <td class="text-center"><?php if (remove_junk($val['box_cont_sec']) === '0') echo'<span class="label label-danger">Caja Vacia</span>';
                                    elseif (remove_junk($val['box_cont_sec']) <> '0') echo remove_junk($val['box_cont_sec']);?>
          </td>
          <td class="text-center"><span class="label <?php echo $val['label_type'];?>"><?php echo $val['sta_rem'];?></span></td>
          <td class="text-center"><?php echo date_dayabc($val['first_mov']);?> <?php echo read_date($val['first_mov']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['usname']); ?></td>
          <td class="text-center">
            <a href="10-view_box?remesa=<?php echo (int)$val['rem_alm'];?>&box=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver Lote" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-search"></span>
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
    </div>
  <?php endif;?>

  <?php if($select === '13'): //11-Formato Constancia Aclaracion ?>

    <div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-modal-window"></span>
    <span>Datos de seguimiento de las Cajas</span>
    </strong>
    <div class="pull-right">
    <a href="10-control_rem" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-home"></span><span>Control de Lotes</span></a>
    </div>
    </div>       
    <div class="panel-body">
    <?php
      $condition		.=	"1";
      $format		    .=	"7";
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT a.id
      FROM rc_alm_box a
      WHERE a.active ='".$condition."' AND a.format_alm='".$format."'
      ORDER BY a.id DESC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT a.id,a.ra1_alm,a.ra2_alm,a.box_cont_sec,a.last_mov,a.tot_alm,a.first_mov,concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',f.place,a.box_alm,a.solu_alm,s.name_tipo AS 'sta_rem',s.label_type,g.format_name AS 'tformat',g.color_type,a.box_cont_sec,a.format_alm,a.rem_alm
      FROM rc_alm_box a
      LEFT JOIN users u ON u.id = a.us_add
      LEFT JOIN rc_status_rem s ON s.id = a.solu_alm
      LEFT JOIN places f ON f.id = a.pla_alm
      LEFT JOIN rc_alm_form g ON g.id = a.format_alm
      WHERE a.active ='".$condition."' AND a.format_alm='".$format."'
      ORDER BY a.ra1_alm DESC".$pages->limit."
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
          <th class="text-center" style="width: 1%;">Caja:</th>
          <th class="text-center" style="width: 1%;">Identificador:</th>
          <th class="text-center" style="width: 1%;">Remesa:</th>
          <th class="text-center" style="width: 1%;">Formato:</th>
          <th class="text-center" style="width: 10%;">Rango de Formatos de Entrega:</th>
          <th class="text-center" style="width: 1%;">Cantidad registrado:</th>
          <th class="text-center" style="width: 1%;">Cantidad actual:</th>
          <th class="text-center" style="width: 1%;">Estado:</th>
          <th class="text-center" style="width: 10%;">Fecha Ingreso:</th>
          <th class="text-center" style="width: 1%;">Ingreso:</th>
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
          <td class="text-center"><?php echo remove_junk($val['id']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['box_alm']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['rem_alm']); ?></td>
          <td class="text-center"><span class="label" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['tformat'])?></span></td>
          <td class="text-center"><?php echo remove_junk($val['ra1_alm']); ?> a <?php echo remove_junk($val['ra2_alm']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['tot_alm']); ?></td>
          <td class="text-center"><?php if (remove_junk($val['box_cont_sec']) === '0') echo'<span class="label label-danger">Caja Vacia</span>';
                                    elseif (remove_junk($val['box_cont_sec']) <> '0') echo remove_junk($val['box_cont_sec']);?>
          </td>
          <td class="text-center"><span class="label <?php echo $val['label_type'];?>"><?php echo $val['sta_rem'];?></span></td>
          <td class="text-center"><?php echo date_dayabc($val['first_mov']);?> <?php echo read_date($val['first_mov']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['usname']); ?></td>
          <td class="text-center">
            <a href="10-view_box?remesa=<?php echo (int)$val['rem_alm'];?>&box=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver Lote" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-search"></span>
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
    </div>
  <?php endif;?>

  <?php if($select === '14'): //11-Formato Constancia Solteria ?>
    <div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-modal-window"></span>
    <span>Datos de seguimiento de las Cajas</span>
    </strong>
    <div class="pull-right">
    <a href="10-control_rem" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-home"></span><span>Control de Lotes</span></a>

    </div>
    </div>
              
    <div class="panel-body">
    <?php
      $condition		.=	"1";
      $format		    .=	"8";
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT a.id
      FROM rc_alm_box a
      WHERE a.active ='".$condition."' AND a.format_alm='".$format."'
      ORDER BY a.id DESC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT a.id,a.ra1_alm,a.ra2_alm,a.box_cont_sec,a.last_mov,a.tot_alm,a.first_mov,concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',f.place,a.box_alm,a.solu_alm,s.name_tipo AS 'sta_rem',s.label_type,g.format_name AS 'tformat',g.color_type,a.box_cont_sec,a.format_alm,a.rem_alm
      FROM rc_alm_box a
      LEFT JOIN users u ON u.id = a.us_add
      LEFT JOIN rc_status_rem s ON s.id = a.solu_alm
      LEFT JOIN places f ON f.id = a.pla_alm
      LEFT JOIN rc_alm_form g ON g.id = a.format_alm
      WHERE a.active ='".$condition."' AND a.format_alm='".$format."'
      ORDER BY a.ra1_alm DESC".$pages->limit."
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
          <th class="text-center" style="width: 1%;">Caja:</th>
          <th class="text-center" style="width: 1%;">Identificador:</th>
          <th class="text-center" style="width: 1%;">Remesa:</th>
          <th class="text-center" style="width: 1%;">Formato:</th>
          <th class="text-center" style="width: 10%;">Rango de Formatos de Entrega:</th>
          <th class="text-center" style="width: 1%;">Cantidad registrado:</th>
          <th class="text-center" style="width: 1%;">Cantidad actual:</th>
          <th class="text-center" style="width: 1%;">Estado:</th>
          <th class="text-center" style="width: 10%;">Fecha Ingreso:</th>
          <th class="text-center" style="width: 1%;">Ingreso:</th>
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
          <td class="text-center"><?php echo remove_junk($val['id']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['box_alm']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['rem_alm']); ?></td>
          <td class="text-center"><span class="label" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['tformat'])?></span></td>
          <td class="text-center"><?php echo remove_junk($val['ra1_alm']); ?> a <?php echo remove_junk($val['ra2_alm']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['tot_alm']); ?></td>
          <td class="text-center"><?php if (remove_junk($val['box_cont_sec']) === '0') echo'<span class="label label-danger">Caja Vacia</span>';
                                    elseif (remove_junk($val['box_cont_sec']) <> '0') echo remove_junk($val['box_cont_sec']);?>
          </td>
          <td class="text-center"><span class="label <?php echo $val['label_type'];?>"><?php echo $val['sta_rem'];?></span></td>
          <td class="text-center"><?php echo date_dayabc($val['first_mov']);?> <?php echo read_date($val['first_mov']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['usname']); ?></td>
          <td class="text-center">
            <a href="10-view_box?remesa=<?php echo (int)$val['rem_alm'];?>&box=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver Lote" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-search"></span>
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
    </div>

  <?php endif;?>
<?php endif;?>




  <!-- Modal-Nota -->
<div class="modal fade" id="Modalnote" tabindex="-1" role="dialog" aria-labelledby="ModalnoteLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title" id="ModalnoteLabel">Demostracion</h3>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div style=display: block;>
        <video id="myVideo" class="video-explic" controls poster="vistaprevia.jpg">
        <source src=".\libs\video\exp\almexp.mp4" type="video/mp4">
          Lo sentimos. Este vídeo no puede ser reproducido en tu navegador.<br>
          La versión descargable está disponible en <a href="URL">Enlace</a>. 
        </video>
        </div>
      </div>
      <div class="modal-footer">
      <button type="button" class="btn btn-danger" onclick="pauseVid()" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
</table>
</div>

<script> 
  var vid = document.getElementById("myVideo"); 
  function playVid() { 
  vid.play(); 
  } 
  function pauseVid() { 
  vid.pause(); 
  } 
</script>
  <?php include_once('layouts/footer.php'); ?>
