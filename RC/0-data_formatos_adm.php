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

<?php if($depto <> $info): //1: Mostrar si otro Departamento se conecta?>
  <?php // Botones ?>
  <div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong>
        <span style="color:#712b2b" class="glyphicon-panel glyphicon-remove-sign"></span>
        <span>Sin Acceso</span>
        </strong>
      </div>
      <div class="panel-body">
        <p style="color:#712b2b"><span>No cuenta con los permisos para el area de Informatica</span></p>
      </div>
    </div>
  </div>
  </div>
<?php endif;?>

<?php if($depto === $info): //1: Menu?>
  <?php // Botones ?>
  <div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong>
        <span class="glyphicon-panel glyphicon-th-list"></span>
        <span>Menu</span>
        </strong>
      </div>
      <div class="panel-body">
        <a href="0-data_formatos_adm?select=1" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-file"></span>Datos de Formatos</a>
        <a href="0-data_formatos_adm?select=2" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-flag"></span>Datos de Servicios</a>
        <a href="0-data_formatos_adm?select=3" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-list"></span>Datos Visuales</a>
        <a href="0-data_formatos_adm?select=4" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-th"></span>Datos Estados</a>
        <a href="0-data_formatos_adm?select=5" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Control Cajas-1</a>
        <a href="0-data_formatos_adm?select=6" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Control Cajas-2</a>

        <a href="0-data_formatos_adm?select=12" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Menu</a>
      </div>

      <div class="panel-body">
        <a href="0-data_formatos_adm?select=7" class="btn btn-fc-1"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Control Cajas F.U</a>
        <a href="0-data_formatos_adm?select=8" class="btn btn-fh-2"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Control Cajas F.H</a>
        <a href="0-data_formatos_adm?select=9" class="btn btn-oi-3"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Control Cajas F.O.I</a>
        <a href="0-data_formatos_adm?select=10" class="btn btn-sm-4"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Control Cajas F.S.M</a>
        <a href="0-data_formatos_adm?select=11" class="btn btn-sd-5"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Control Cajas F.S.D</a>

        <a href="0-data_formatos_adm_2" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-modal-window"></span>Cajas</a>
        <a href="0-data_formatos_adm_3" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-eye-open"></span>Logs</a>
        <a href="10-control_ent_search_2" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-eye-open"></span>Historial de Entregas (Solo Informatica)</a>
      </div>
    </div>
  </div>
  </div>
<?php endif;?>

<?php if($depto === $info): //1: Mostrar si el Departamento Sistemas?>

  <?php if($select === '1'): //1 ?>
    <div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-format-neutral clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-inbox"></span>
      <span>Datos de Formatos:</span>
      </strong>
        <div class="pull-right">
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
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
        ("SELECT DISTINCT a.id
        FROM rc_alm_form a
        WHERE a.active ='".$condition."'
        ORDER BY a.format_name ASC");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();	     
        $result	=	$db->query
        ("SELECT a.id,a.format_name,a.format_cant,a.format_desc,concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usmod',a.format_min,a.format_max,a.format_min_2,a.format_max_2,a.last_mov
        FROM rc_alm_form a
        LEFT JOIN users u ON u.id = a.us_mod
        WHERE a.active ='".$condition."'
        ORDER BY a.format_name DESC".$pages->limit."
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
          <th class="text-center" style="width: 5%;">Nombre de Formato:</th>
          <th class="text-center" style="width: 20%;">Descripción:</th>
          <th class="text-center" style="width: 1%;">Cantidad de Formatos:</th>
          <?php if($depto === $info): //1: Mostrar si el Departamento Sistemas?>
          <th class="text-center" style="width: 1%;">Rango ingreso folio:</th>
          <th class="text-center" style="width: 5%;">Formato minimo comprobación:</th>
          <th class="text-center" style="width: 10%;">Ultima Modificacion:</th>
          <?php endif;?>
          <th class="text-center" style="width: 1%;">Acciones:</th>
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
          <td class="text-center"> <?php echo remove_junk($val['format_name']);?></td>
          <td class="text-center"> <?php echo remove_junk($val['format_desc']);?></td>
          <td class="text-center"> <?php echo remove_junk($val['format_cant']);?></td>
          <?php if($depto === $info): //1: Mostrar si el Departamento Sistemas?>
          <td class="text-center"><?php echo remove_junk($val['format_min']);?> a <?php echo remove_junk($val['format_max']);?></td>
          <td class="text-center"><?php echo remove_junk($val['format_min_2']);?> a <?php echo remove_junk($val['format_max_2']);?></td>
          <td class="text-center"><?php echo read_date($val['last_mov']);?></td>
          <?php endif;?>
          <td class="text-center">
          <a href="0-edit_data_adm?data=<?php echo (int)$val['id'];?>&data_2=1&select=1" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
          <span class="glyphicon-btn-s glyphicon-pencil"></span>
          </a>
          </td>
          </td>
          </tr>
          <?php 
          }
          }else{?>	
          <tr>
          <td colspan="13" align="center"><strong>No se encontraron Datos</strong></td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
      </div>
    <?PHP //div panel body?>
    </div>
  <?php endif;?>

  <?php if($select === '2'): //2 ?>
    <div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-format-neutral clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-inbox"></span>
      <span>Datos de Servicios con Formatos:</span>
      </strong>
        <div class="pull-right">
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
        </div>
      </div>
    <?PHP //div panel body?>
      <div class="panel-body">
      <?php
        $condition_2		.=	"1"; 
        //Main query
        $pages_2 = new Paginator;
        $pages_2->default_ipp = 10;
        $sql_forms = $box_rem = $db->query
        ("SELECT DISTINCT a.id
        FROM rc_concept a
        WHERE a.active ='".$condition_2."'
        ORDER BY a.format_name ASC");
        $pages_2->items_total = $sql_forms->num_rows;
        $pages_2->mid_range = 9;
        $pages_2->paginate();	     
        $result_2	=	$db->query
        ("SELECT a.id,a.format_name,a.format_desc,CONCAT('$', FORMAT(a.format_pre, 2)) AS format_pre,a.last_mov
        FROM rc_concept a
        WHERE a.active ='".$condition_2."'
        ORDER BY a.format_name ASC".$pages_2->limit."
        "); 
      ?>
      <div>
        <?php if($pages_2->items_total > 0) { ?>
        <?php echo $pages_2->display_pages();?>
        <?php echo $pages_2->display_items_per_page();?>
        <?php echo $pages_2->display_jump_menu(); ?>
        <?php }?>
      </div>
      <table class="table table-bordered table-striped">
        <thead>
        <tr>
        <th class="text-center" style="width: 1%;">#</th>
        <th class="text-center" style="width: 5%;">Nombre de Tramite:</th>
        <th class="text-center" style="width: 20%;">Descripción:</th>
        <th class="text-center" style="width: 1%;">Costo de Servicios:</th>
        <th class="text-center" style="width: 10%;">Ultimo Movimiento:</th>
        <th class="text-center" style="width: 1%;">Acciones:</th>
        </tr>
        </thead>
        <tbody>
        <?php 
        if($pages_2->items_total>0){
        $n  =   1;
        while($val_2 = $result_2->fetch_assoc()){ 
        ?>
        <tr>
        <td class="text-center"><?php echo $n++; ?></td>
        <td class="text-center"> <?php echo remove_junk($val_2['format_name']); ?></td>
        <td class="text-center"> <?php echo remove_junk($val_2['format_desc']); ?></td>
        <td class="text-center"> <?php echo remove_junk($val_2['format_pre']); ?></td>
        <td class="text-center"><?php echo read_date($val_2['last_mov']);?></td>
        <td class="text-center">
        <a href="0-edit_data_adm?data=<?php echo (int)$val_2['id'];?>&data_2=2&select=2" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip">
        <span class="glyphicon-btn-s glyphicon-pencil"></span>
        </a>
        </td>
        </td>
        </tr>
        <?php 
        }
        }else{?>	
        <tr>
        <td colspan="13" align="center"><strong>No se encontraron Datos</strong></td>
        </tr>
        <?php } ?>
        </tbody>
      </table>
      </div>
    <?PHP //div panel body?>
    </div>
  <?php endif;?>

  <?php if($select === '3'): //3 ?>
    <div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-format-neutral clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-inbox"></span>
      <span>Datos de Servicios con Formatos:</span>
      </strong>
        <div class="pull-right">
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
        </div>
      </div>
    <?PHP //div panel body?>
    <div class="panel-body">
    <div class="bs-glyphicons">
      <ul class="bs-glyphicons-list">
      <li>
      <span class="glyphicon-btn-s glyphicon-inbox"></span> <span>Para Botones Pequeños: glyphicon-btn-s</span>
      </li>
      <li>
      <span class="glyphicon-btn-xl glyphicon-inbox"></span> <span>Para Botones Grandes: glyphicon-btn-xl</span>
      </li>
      <li>
      <span class="glyphicon-panel glyphicon-inbox"></span> <span>Para Paneles: glyphicon-panel</span>
      </li>
      </ul>  
    </div>
    
        <table class="table table-bordered table-striped">
          <thead>
            </tr>
              <th class="text-center" style="width: 5%;">Lista 1</th>
              <th class="text-center" style="width: 5%;">Lista 2</th>
              <th class="text-center" style="width: 5%;">Lista 3</th>
              <th class="text-center" style="width: 5%;">Lista 4</th>
              <th class="text-center" style="width: 5%;">Lista 5</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td style="width: 5%;">
                <ul class="bs-glyphicons-list">
                  <li>
                    <span class="glyphicon glyphicon-asterisk" aria-hidden="true"></span> 
                    <span class="glyphicon-class">glyphicon-asterisk</span> 
                  </li>
                  <li> 
                    <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-plus</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-euro" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-euro</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-eur" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-eur</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-minus" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-minus</span>
                  </li>
                  <li> 
                    <span class="glyphicon glyphicon-cloud" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-cloud</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-envelope" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-envelope</span>
                  </li>
                  <li> 
                    <span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-pencil</span>
                  </li>
                  <li> 
                    <span class="glyphicon glyphicon-glass" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-glass</span> 
                  </li> 
                  <li> 
                    <span class="glyphicon glyphicon-music" aria-hidden="true"></span> 
                    <span class="glyphicon-class">glyphicon-music</span> 
                  </li> 
                  <li> 
                    <span class="glyphicon glyphicon-search" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-search</span> 
                  </li> 
                  <li> 
                    <span class="glyphicon glyphicon-heart" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-heart</span> 
                  </li>
                  <li> 
                    <span class="glyphicon glyphicon-star" aria-hidden="true"></span> 
                    <span class="glyphicon-class">glyphicon-star</span> 
                  </li> 
                  <li> 
                    <span class="glyphicon glyphicon-star-empty" aria-hidden="true"></span> 
                    <span class="glyphicon-class">glyphicon-star-empty</span> 
                  </li>
                  <li> 
                    <span class="glyphicon glyphicon-user" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-user</span>
                  </li>
                </ul>
              </td>
              <td style="width: 5%;">
                <ul class="bs-glyphicons-list">
                  <li> 
                    <span class="glyphicon glyphicon-film" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-film</span>
                  </li>
                  <li> 
                    <span class="glyphicon glyphicon-th-large" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-th-large</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-th" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-th</span>
                  </li> 
                  <li> 
                    <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-th-list</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-ok" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-ok</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-remove" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-remove</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-zoom-in" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-zoom-in</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-zoom-out" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-zoom-out</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-off</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-signal" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-signal</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-cog</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-trash</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-home" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-home</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-file" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-file</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-time" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-time</span>
                  </li>
                </ul>
              </td>
              <td style="width: 5%;">
                <ul class="bs-glyphicons-list">
                  <li>
                    <span class="glyphicon glyphicon-road" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-road</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-download-alt" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-download-alt</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-download" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-download</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-upload" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-upload</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-inbox" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-inbox</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-play-circle" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-play-circle</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-repeat" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-repeat</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-refresh" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-refresh</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-list-alt</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-lock" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-lock</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-flag" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-flag</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-headphones" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-headphones</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-volume-off" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-volume-off</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-volume-down" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-volume-down</span> 
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-volume-up" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-volume-up</span>
                  </li>
                </ul>
              </td>
              <td style="width: 5%;">
                <ul class="bs-glyphicons-list">
                  <li>
                    <span class="glyphicon glyphicon-qrcode" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-qrcode</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-barcode" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-barcode</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-tag" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-tag</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-tags" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-tags</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-book" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-book</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-bookmark" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-bookmark</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-print</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-camera" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-camera</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-font" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-font</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-bold" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-bold</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-italic" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-italic</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-text-height" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-text-height</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-text-width" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-text-width</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-align-left" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-align-left</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-align-center" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-align-center</span>
                  </li>
                </ul>
              </td>
              <td style="width: 5%;">
                <ul class="bs-glyphicons-list">
                  <li>
                    <span class="glyphicon glyphicon-align-right" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-align-right</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-align-justify" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-align-justify</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-list" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-list</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-indent-left" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-indent-left</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-indent-right" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-indent-right</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-facetime-video" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-facetime-video</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-picture" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-picture</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-map-marker" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-map-marker</span>
                  </li>
                  <li> 
                    <span class="glyphicon glyphicon-adjust" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-adjust</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-tint" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-tint</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-edit" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-edit</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-share" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-share</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-check" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-check</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-move" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-move</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-step-backward" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-step-backward</span>
                  </li>
                </ul>
              </td>
            </tr>
          </tbody>
        </table>
        <table class="table table-bordered table-striped">
          <thead>
            </tr>
              <th class="text-center" style="width: 5%;">Lista 6</th>
              <th class="text-center" style="width: 5%;">Lista 7</th>
              <th class="text-center" style="width: 5%;">Lista 8</th>
              <th class="text-center" style="width: 5%;">Lista 9</th>
              <th class="text-center" style="width: 5%;">Lista 10</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td style="width: 5%;">
                <ul class="bs-glyphicons-list">
                  <li>
                    <span class="glyphicon glyphicon-fast-backward" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-fast-backward</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-backward" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-backward</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-play" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-play</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-pause" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-pause</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-stop" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-stop</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-forward" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-forward</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-fast-forward" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-fast-forward</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-step-forward" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-step-forward</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-eject" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-eject</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-chevron-left</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-chevron-right</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-plus-sign" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-plus-sign</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-minus-sign" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-minus-sign</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-remove-sign" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-remove-sign</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-ok-sign" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-ok-sign</span>
                  </li>
                </ul>
              </td>
              <td style="width: 5%;">
                <ul class="bs-glyphicons-list">
                  <li>
                    <span class="glyphicon glyphicon-question-sign" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-question-sign</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-info-sign" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-info-sign</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-screenshot" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-screenshot</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-remove-circle" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-remove-circle</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-ok-circle" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-ok-circle</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-ban-circle" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-ban-circle</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-arrow-left" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-arrow-left</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-arrow-right" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-arrow-right</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-arrow-up" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-arrow-up</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-arrow-down" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-arrow-down</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-share-alt" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-share-alt</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-resize-full" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-resize-full</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-resize-small" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-resize-small</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-exclamation-sign</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-gift" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-gift</span>
                  </li>
                </ul>
              </td>
              <td style="width: 5%;">
                <ul class="bs-glyphicons-list">
                  <li>
                    <span class="glyphicon glyphicon-leaf" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-leaf</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-fire" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-fire</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-eye-open" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-eye-open</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-eye-close</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-warning-sign" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-warning-sign</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-plane" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-plane</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-calendar</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-random" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-random</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-comment" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-comment</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-magnet" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-magnet</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-chevron-up" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-chevron-up</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-chevron-down" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-chevron-down</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-retweet" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-retweet</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-shopping-cart" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-shopping-cart</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-folder-close" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-folder-close</span>
                  </li>
                </ul>
              </td>
              <td style="width: 5%;">
                <ul class="bs-glyphicons-list">
                  <li>
                    <span class="glyphicon glyphicon-folder-open" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-folder-open</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-resize-vertical" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-resize-vertical</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-resize-horizontal" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-resize-horizontal</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-hdd" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-hdd</span>
                  </li>
                  <li> 
                    <span class="glyphicon glyphicon-bullhorn" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-bullhorn</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-bell" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-bell</span> 
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-certificate" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-certificate</span> 
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-thumbs-up" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-thumbs-up</span> 
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-thumbs-down" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-thumbs-down</span> 
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-hand-right" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-hand-right</span> 
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-hand-left" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-hand-left</span> 
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-hand-up" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-hand-up</span> 
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-hand-down" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-hand-down</span> 
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-circle-arrow-right" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-circle-arrow-right</span> 
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-circle-arrow-left" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-circle-arrow-left</span> 
                  </li>
                </ul>
              </td>
              <td style="width: 5%;">
                <ul class="bs-glyphicons-list">
                  <li>
                    <span class="glyphicon glyphicon-circle-arrow-up" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-circle-arrow-up</span> 
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-circle-arrow-down" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-circle-arrow-down</span> 
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-globe" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-globe</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-wrench" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-wrench</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-tasks" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-tasks</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-filter" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-filter</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-briefcase" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-briefcase</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-fullscreen</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-dashboard" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-dashboard</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-paperclip" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-paperclip</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-heart-empty" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-heart-empty</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-link" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-link</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-phone" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-phone</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-pushpin" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-pushpin</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-usd" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-usd</span>
                  </li>
                </ul>
              </td>
            </tr>
          </tbody>
        </table>
        <table class="table table-bordered table-striped">
          <thead>
            </tr>
              <th class="text-center" style="width: 7%;">Lista 11</th>
              <th class="text-center" style="width: 5%;">Lista 12</th>
              <th class="text-center" style="width: 5%;">Lista 13</th>
              <th class="text-center" style="width: 5%;">Lista 14</th>
              <th class="text-center" style="width: 5%;">Lista 15</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td style="width: 5%;">
                <ul class="bs-glyphicons-list">
                  <li>
                    <span class="glyphicon glyphicon-gbp" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-gbp</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-sort" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-sort</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-sort-by-alphabet" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-sort-by-alphabet</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-sort-by-alphabet-alt" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-sort-by-alphabet-alt</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-sort-by-order" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-sort-by-order</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-sort-by-order-alt" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-sort-by-order-alt</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-sort-by-attributes" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-sort-by-attributes</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-sort-by-attributes-alt" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-sort-by-attributes-alt</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-unchecked" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-unchecked</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-expand" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-expand</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-collapse-down" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-collapse-down</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-collapse-up" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-collapse-up</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-log-in" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-log-in</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-flash" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-flash</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-log-out" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-log-out</span>
                  </li>
                </ul>
              </td>
              <td style="width: 5%;">
                <ul class="bs-glyphicons-list">
                  <li>
                    <span class="glyphicon glyphicon-new-window" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-new-window</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-record" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-record</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-save" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-save</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-open" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-open</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-saved" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-saved</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-import" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-import</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-export" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-export</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-send" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-send</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-floppy-disk" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-floppy-disk</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-floppy-saved" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-floppy-saved</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-floppy-remove" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-floppy-remove</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-floppy-save" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-floppy-save</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-floppy-open" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-floppy-open</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-credit-card" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-credit-card</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-transfer" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-transfer</span>
                  </li>
                </ul>
              </td>
              <td style="width: 5%;">
                <ul class="bs-glyphicons-list">
                  <li>
                    <span class="glyphicon glyphicon-cutlery" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-cutlery</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-header" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-header</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-compressed" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-compressed</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-earphone" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-earphone</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-phone-alt" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-phone-alt</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-tower" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-tower</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-stats" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-stats</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-sd-video" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-sd-video</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-hd-video" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-hd-video</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-subtitles" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-subtitles</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-sound-stereo" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-sound-stereo</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-sound-dolby" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-sound-dolby</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-sound-5-1" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-sound-5-1</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-sound-6-1" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-sound-6-1</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-sound-7-1" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-sound-7-1</span>
                  </li>
                </ul>
              </td>
              <td style="width: 5%;">
                <ul class="bs-glyphicons-list">
                  <li>
                    <span class="glyphicon glyphicon-copyright-mark" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-copyright-mark</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-registration-mark" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-registration-mark</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-cloud-download" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-cloud-download</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-cloud-upload" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-cloud-upload</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-tree-conifer" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-tree-conifer</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-tree-deciduous" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-tree-deciduous</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-cd" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-cd</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-save-file" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-save-file</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-open-file" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-open-file</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-level-up" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-level-up</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-copy" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-copy</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-paste" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-paste</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-alert" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-alert</span>
                  </li>
                  <li> 
                    <span class="glyphicon glyphicon-equalizer" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-equalizer</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-king" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-king</span>
                  </li>
                </ul>
              </td>
              <td style="width: 5%;">
                <ul class="bs-glyphicons-list">
                  <li>
                    <span class="glyphicon glyphicon-queen" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-queen</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-pawn" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-pawn</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-bishop" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-bishop</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-knight" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-knight</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-baby-formula" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-baby-formula</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-tent" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-tent</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-blackboard" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-blackboard</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-bed" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-bed</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-apple" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-apple</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-erase" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-erase</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-hourglass" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-hourglass</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-lamp" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-lamp</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-duplicate" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-duplicate</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-piggy-bank" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-piggy-bank</span>
                  </li>
                  <li>
                    <span class="glyphicon glyphicon-scissors" aria-hidden="true"></span>
                    <span class="glyphicon-class">glyphicon-scissors</span>
                  </li>
                </ul>
              </td>
            </tr>
          </tbody>
        </table>
        <table class="table table-bordered table-striped">
          <thead>
            </tr>
              <th class="text-center" style="width: 5%;">Lista 16</th>
              <th class="text-center" style="width: 5%;">Lista 17</th>
              <th class="text-center" style="width: 5%;">Lista 18</th>
              <th class="text-center" style="width: 5%;">Lista 19</th>
              <th class="text-center" style="width: 5%;">Lista 20</th>
            </tr>
          </thead>
          <tbody>
        <tr>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-bitcoin" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-bitcoin</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-btc" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-btc</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-xbt" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-xbt</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-yen" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-yen</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-jpy" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-jpy</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-ruble" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-ruble</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-rub" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-rub</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-scale" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-scale</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-ice-lolly" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-ice-lolly</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-ice-lolly-tasted" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-ice-lolly-tasted</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-education" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-education</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-option-horizontal" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-option-horizontal</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-option-vertical" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-option-vertical</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-menu-hamburger" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-menu-hamburger</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-modal-window" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-modal-window</span>
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-oil" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-oil</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-grain" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-grain</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-sunglasses" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-sunglasses</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-text-size" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-text-size</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-text-color" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-text-color</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-text-background" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-text-background</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-object-align-top" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-object-align-top</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-object-align-bottom" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-object-align-bottom</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-object-align-horizontal" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-object-align-horizontal</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-object-align-left" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-object-align-left</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-object-align-vertical" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-object-align-vertical</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-object-align-right" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-object-align-right</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-triangle-right" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-triangle-right</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-triangle-left" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-triangle-left</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-triangle-bottom" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-triangle-bottom</span>
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="glyphicon glyphicon-triangle-top" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-triangle-top</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-console" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-console</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-superscript" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-superscript</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-subscript" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-subscript</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-menu-left" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-menu-left</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-menu-right" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-menu-right</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-menu-down" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-menu-down</span>
              </li>
              <li>
                <span class="glyphicon glyphicon-menu-up" aria-hidden="true"></span>
                <span class="glyphicon-class">glyphicon-menu-up</span>
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="ch-icon ch-01" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-01</span> 
              </li>
              <li>
                <span class="ch-icon ch-02" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-02</span> 
              </li>
              <li>
                <span class="ch-icon ch-03" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-03</span> 
              </li>
              <li>
                <span class="ch-icon ch-04" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-04</span> 
              </li>
              <li>
                <span class="ch-icon ch-05" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-05</span> 
              </li>
              <li>
                <span class="ch-icon ch-06" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-06</span> 
              </li>
              <li>
                <span class="ch-icon ch-07" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-07</span> 
              </li>
              <li>
                <span class="ch-icon ch-08" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-08</span> 
              </li>
              <li>
                <span class="ch-icon ch-09" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-09</span> 
              </li>
              <li>
                <span class="ch-icon ch-10" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-10</span> 
              </li>
              <li>
                <span class="ch-icon ch-11" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-11</span> 
              </li>
              <li>
                <span class="ch-icon ch-12" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-12</span> 
              </li>
              <li>
                <span class="ch-icon ch-13" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-13</span> 
              </li>
              <li>
                <span class="ch-icon ch-14" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-14</span> 
              </li>
              <li>
                <span class="ch-icon ch-15" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-15</span> 
              </li>
            </ul>
          </td>
          <td style="width: 5%;">
            <ul class="bs-glyphicons-list">
              <li>
                <span class="ch-icon ch-16" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-16</span> 
              </li>
              <li>
                <span class="ch-icon ch-17" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-17</span> 
              </li>
              <li>
                <span class="ch-icon ch-18" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-18</span> 
              </li>
              <li>
                <span class="ch-icon ch-19" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-19</span> 
              </li>
              <li>
                <span class="ch-icon ch-20" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-20</span> 
              </li>
              <li>
                <span class="ch-icon ch-21" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-21</span> 
              </li>
              <li>
                <span class="ch-icon ch-22" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-22</span> 
              </li>
              <li>
                <span class="ch-icon ch-23" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-23</span> 
              </li>
              <li>
                <span class="ch-icon ch-24" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-24</span> 
              </li>
              <li>
                <span class="ch-icon ch-25" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-25</span> 
              </li>
              <li>
                <span class="ch-icon ch-26" aria-hidden="true"></span> 
                <span class="glyphicon-class">ch-icon ch-26</span> 
              </li>
            </ul>
          </td>
        </tr>
      </tbody>
        </table>

    <?PHP //div panel body?>
    </div>
  <?php endif;?>

  <?php if($select === '4'): //4 ?>
    <div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-format-neutral clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-inbox"></span>
      <span>Datos de Formatos:</span>
      </strong>
        <div class="pull-right">
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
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
        ("SELECT DISTINCT a.id
        FROM rc_status_format a
        WHERE a.active IN ('".$condition."','0')
        ORDER BY a.name_tipo ASC");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();	     
        $result	=	$db->query
        ("SELECT a.id,a.name_tipo,a.color_type,a.label_type,a.last_mov,a.active
        FROM rc_status_format a
        WHERE a.active IN ('".$condition."','0')
        ORDER BY a.name_tipo ASC".$pages->limit."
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
        <th class="text-center" style="width: 10%;">Nombre de Formato:</th>
        <th class="text-center" style="width: 10%;">Color:</th>
        <th class="text-center" style="width: 10%;">Color Visual:</th>
        <th class="text-center" style="width: 10%;">Label:</th>
        <th class="text-center" style="width: 1%;">Oculto:</th>
        <th class="text-center" style="width: 10%;">Fecha Mod:</th>
        <th class="text-center" style="width: 1%;">Acciones:</th>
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
        <td class="text-center"> <?php echo remove_junk($val['name_tipo']);?></td>
        <td class="text-center"> <?php echo remove_junk($val['color_type']);?></td>
        <td class="text-center"><input disabled type="color" value="<?php echo remove_junk($val['color_type']);?>"></td>
        <td class="text-center"> <?php echo remove_junk($val['label_type']);?></td>
        <td class="text-center"> <?php echo remove_junk($val['active']);?></td>
        <td class="text-center"> <?php echo read_date($val['last_mov']);?></td>
        <td class="text-center"><a href="0-edit_data_adm?data=<?php echo (int)$val['id'];?>&data_2=4" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a></td>
        </td>
        </tr>
        <?php 
        }
        }else{?>	
        <tr>
        <td colspan="13" align="center"><strong>No se encontraron Datos</strong></td>
        </tr>
        <?php } ?>
        </tbody>
      </table>
      </div>
    <?PHP //div panel body?>
    </div>
    </div>
  <?php endif;?>

  <?php if($select === '5'): //5 ?>
    <div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-modal-window"></span>
    <span>Datos de seguimiento de las Cajas</span>
    </strong>
    <div id="botton-right">
    <a href="10-control_rem?RC=Incompleto" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\remes.png">Lotes</a>
    </div>
    </div>     
    <div class="panel-body">
    <?php
      $condition		.=	"1"; 
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT a.id
      FROM rc_format_delivery a
      WHERE a.active ='".$condition."' AND a.active='1'
      ORDER BY a.box_entr ASC");
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	     
      $result	=	$db->query
      ("SELECT concat_ws(' ', u.name,u.ap_pat, u.ap_mat) AS 'usname',concat_ws(' ', k.name,k.ap_pat, k.ap_mat) AS 'ussoli',a.id,f.place,a.ra1_entr,a.ra2_entr,format_delive,a.first_mov,a.box_entr,b.name_tipo,b.label_type AS 'label_format',a.box_sta_form,a.solu_entr,s.name_tipo AS 'sta_rem',s.label_type,g.format_name AS 'tformat',g.color_type,a.tot_entr,a.box_cont_sec
      FROM rc_format_delivery a
      LEFT JOIN municipality m ON m.id = a.mun_entr
      LEFT JOIN users u ON u.id = a.us_add
      LEFT JOIN users k ON k.id = a.us_soli
      LEFT JOIN rc_status_delivery s ON s.id = a.solu_entr
      LEFT JOIN places f ON f.id = a.pla_entr
      LEFT JOIN rc_status_format b ON b.id = a.box_sta_form
      LEFT JOIN rc_alm_form g ON g.id = a.format_entr
      WHERE a.active ='".$condition."'
      ORDER BY a.ra1_entr ASC".$pages->limit."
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
          <th class="text-center" style="width: 1%;">Formato:</th>
          <th class="text-center" style="width: 1%;">t.Caja:</th>
          <th class="text-center" style="width: 1%;">Caja:</th>
          <th class="text-center" style="width: 5%;">Lugar:</th>
          <th class="text-center" style="width: 1%;">Solicita:</th>
          <th class="text-center" style="width: 5%;">Rango de Formatos de Entrega:</th>
          <th class="text-center" style="width: 1%;">Total Entregado:</th>
          <th class="text-center" style="width: 1%;">Consecutivo:</th>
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
          <td class="text-center"><?php echo remove_junk($val['tot_entr']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['box_entr']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['place']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['ussoli']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['ra1_entr']); ?> a <?php echo remove_junk($val['ra2_entr']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['format_delive']); ?></td>
          <td class="text-center"><?php echo remove_junk($val['box_cont_sec']); ?></td>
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
  <?php endif;?>

  <?php if($select === '6'): //6 ?>
    <?php $contro_1  = control_box_1();?>
    <div class="row">
      <div  class="col-md-12">
      <div class="panel-2 panel-default">
        
      <div class="panel-format-green">
      <strong>
      <span class="glyphicon-panel glyphicon-modal-window"></span>
      <span>Datos de seguimiento de Entregas Formato</span>
      </strong>
      <div id="botton-right">
      <a href="10-control_rem?RC=Incompleto" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\remes.png">Lotes</a>
      </div>
      </div>
                
      <div class="panel-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">No.</th>
            <th class="text-center" style="width: 1%;">No. Caja:</th>
            <th class="text-center" style="width: 1%;">Formato:</th>
            <th class="text-center" style="width: 1%;">Entregado:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($contro_1 as $cbcont):?>
          <tr>
            <td class="text-center"><?php echo count_id(); ?></td>
            <td class="text-center"><?php echo remove_junk($cbcont['box_entr']); ?></td>
            <td class="text-center"><?php echo remove_junk($cbcont['format_name']); ?></td>
            <td class="text-center"><?php echo remove_junk($cbcont['sumbox']); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      </div>
    </div>

    <?php $contro_2  = control_box_2();?>
    <div class="row">
      <div  class="col-md-12">
      <div class="panel-2 panel-default">
      <div class="panel-format-brown">
      <strong>
      <span class="glyphicon-panel glyphicon-modal-window"></span>
      <span>Datos de seguimiento de Entregas Formato</span>
      </strong>
      <div id="botton-right">
      <a href="10-control_rem?RC=Incompleto" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\remes.png">Lotes</a>
      </div>
      </div>
      <div class="panel-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">No.</th>
            <th class="text-center" style="width: 1%;">No. Caja:</th>
            <th class="text-center" style="width: 1%;">Formato:</th>
            <th class="text-center" style="width: 1%;">Entregado:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($contro_2 as $cbcont):?>
          <tr>
            <td class="text-center"><?php echo count_id_1(); ?></td>
            <td class="text-center"><?php echo remove_junk($cbcont['box_entr']); ?></td>
            <td class="text-center"><?php echo remove_junk($cbcont['format_name']); ?></td>
            <td class="text-center"><?php echo remove_junk($cbcont['sumbox']); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      </div>
    </div>

    <?php $contro_3  = control_box_3();?>
    <div class="row">
      <div  class="col-md-12">
      <div class="panel-2 panel-default">
      <div class="panel-format-pink">
      <strong>
      <span class="glyphicon-panel glyphicon-modal-window"></span>
      <span>Datos de seguimiento de Entregas Formato</span>
      </strong>
      <div id="botton-right">
      <a href="10-control_rem?RC=Incompleto" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\remes.png">Lotes</a>
      </div>
      </div>
      <div class="panel-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">No.</th>
            <th class="text-center" style="width: 1%;">No. Caja:</th>
            <th class="text-center" style="width: 1%;">Formato:</th>
            <th class="text-center" style="width: 1%;">Entregado:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($contro_3 as $cbcont):?>
          <tr>
            <td class="text-center"><?php echo count_id_2(); ?></td>
            <td class="text-center"><?php echo remove_junk($cbcont['box_entr']); ?></td>
            <td class="text-center"><?php echo remove_junk($cbcont['format_name']); ?></td>
            <td class="text-center"><?php echo remove_junk($cbcont['sumbox']); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table> 
      </div>
    </div>

    <?php $contro_4  = control_box_4();?>
    <div class="row">
      <div  class="col-md-12">
      <div class="panel-2 panel-default">
      <div class="panel-format-yellow">
      <strong>
      <span class="glyphicon-panel glyphicon-modal-window"></span>
      <span>Datos de seguimiento de Entregas Formato</span>
      </strong>
      <div id="botton-right">
      <a href="10-control_rem?RC=Incompleto" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\remes.png">Lotes</a>
      </div>
      </div>
      <div class="panel-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">No.</th>
            <th class="text-center" style="width: 1%;">No. Caja:</th>
            <th class="text-center" style="width: 1%;">Formato:</th>
            <th class="text-center" style="width: 1%;">Entregado:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($contro_4 as $cbcont):?>
          <tr>
            <td class="text-center"><?php echo count_id_3(); ?></td>
            <td class="text-center"><?php echo remove_junk($cbcont['box_entr']); ?></td>
            <td class="text-center"><?php echo remove_junk($cbcont['format_name']); ?></td>
            <td class="text-center"><?php echo remove_junk($cbcont['sumbox']); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table> 
      </div>
    </div>

    <?php $contro_5  = control_box_5();?>
    <div class="row">
      <div  class="col-md-12">
      <div class="panel-2 panel-default">
      <div class="panel-format-lemon">
      <strong>
      <span class="glyphicon-panel glyphicon-modal-window"></span>
      <span>Datos de seguimiento de Entregas Formato</span>
      </strong>
      <div id="botton-right">
      <a href="10-control_rem?RC=Incompleto" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\remes.png">Lotes</a>
      </div>
      </div>
      <div class="panel-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">No.</th>
            <th class="text-center" style="width: 1%;">No. Caja:</th>
            <th class="text-center" style="width: 1%;">Formato:</th>
            <th class="text-center" style="width: 1%;">Entregado:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($contro_5 as $cbcont):?>
          <tr>
            <td class="text-center"><?php echo count_id_4(); ?></td>
            <td class="text-center"><?php echo remove_junk($cbcont['box_entr']); ?></td>
            <td class="text-center"><?php echo remove_junk($cbcont['format_name']); ?></td>
            <td class="text-center"><?php echo remove_junk($cbcont['sumbox']); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table> 
      </div>
    </div>
  <?php endif;?>

  <?php if($select === '7'): //7-Formato Unico ?>
    <div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-format-green clearfix">
    <strong>
    <span class="glyphicon-panel glyphicon-modal-window"></span>
    <span>Datos de seguimiento de las Cajas</span>
    </strong>
    <div id="botton-right">
    <a href="10-control_rem?RC=Incompleto" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\remes.png">Lotes</a>
    </div>
    </div>       
    <div class="panel-body">
    <?php
      $condition		.=	"1"; 
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT a.id
      FROM rc_format_delivery a
      WHERE a.active ='".$condition."' AND a.format_entr='1'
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
      WHERE a.active ='".$condition."' AND a.format_entr='1'
      ORDER BY a.ra1_entr DESC".$pages->limit."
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
    <div id="botton-right">
    <a href="10-control_rem?RC=Incompleto" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\remes.png">Lotes</a>

    </div>
    </div>
              
    <div class="panel-body">
    <?php
      $condition		.=	"1"; 
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT a.id
      FROM rc_format_delivery a
      WHERE a.active ='".$condition."' AND a.format_entr='2'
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
      WHERE a.active ='".$condition."' AND a.format_entr='2'
      ORDER BY a.ra1_entr DESC".$pages->limit."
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
    <div id="botton-right">
    <a href="10-control_rem?RC=Incompleto" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\remes.png">Lotes</a>
    </div>
    </div>    
    <div class="panel-body">
    <?php
      $condition		.=	"1"; 
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT a.id
      FROM rc_format_delivery a
      WHERE a.active ='".$condition."' AND a.format_entr='3'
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
      WHERE a.active ='".$condition."' AND a.format_entr='3'
      ORDER BY a.ra1_entr DESC".$pages->limit."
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
    <div id="botton-right">
    <a href="10-control_rem?RC=Incompleto" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\remes.png">Lotes</a>
    </div>
    </div>     
    <div class="panel-body">
    <?php
      $condition		.=	"1"; 
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT a.id
      FROM rc_format_delivery a
      WHERE a.active ='".$condition."' AND a.format_entr='4'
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
      WHERE a.active ='".$condition."' AND a.format_entr='4'
      ORDER BY a.ra1_entr DESC".$pages->limit."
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
    <div id="botton-right">
    <a href="10-control_rem?RC=Incompleto" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\remes.png">Lotes</a>
    </div>
    </div>       
    <div class="panel-body">
    <?php
      $condition		.=	"1"; 
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      $sql_forms = $box_rem = $db->query
      ("SELECT DISTINCT a.id
      FROM rc_format_delivery a
      WHERE a.active ='".$condition."' AND a.format_entr='5'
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
      WHERE a.active ='".$condition."' AND a.format_entr='5'
      ORDER BY a.ra1_entr DESC".$pages->limit."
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
  <?php endif;?>

  <?php if($select === '12'): //1 ?>
    <div class="row">
    <div  class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-format-neutral clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-inbox"></span>
      <span>Menus:</span>
      </strong>
        <div class="pull-right">
          <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-refresh"></span>Recargar Datos</a>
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
        ("SELECT DISTINCT a.id
        FROM 0_table_menu a
        WHERE a.active ='".$condition."'
        ORDER BY a.menu_ord ASC");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();	     
        $result	=	$db->query
        ("SELECT *
        FROM 0_table_menu a
        WHERE a.active ='".$condition."'
        ORDER BY a.menu_ord ASC".$pages->limit."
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
          <th class="text-center" style="width: 1%;">No Orden:</th>
          <th class="text-center" style="width: 1%;">Color:</th>
          <th class="text-center" style="width: 10%;">Color Texto:</th>
          <th class="text-center" style="width: 1%;">Icono:</th>
          <th class="text-center" style="width: 10%;">Icono Texto:</th>
          <th class="text-center" style="width: 10%;">Nombre:</th>
          <th class="text-center" style="width: 10%;">link:</th>
          <th class="text-center" style="width: 20%;">Descripcion:</th>
          <th class="text-center" style="width: 5%;">Depto. Habilitado:</th>
          <th class="text-center" style="width: 1%;">Acciones:</th>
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
          <td class="text-center"><?php echo remove_junk($val['menu_ord']);?></td>
          <td class="text-center"><input disabled type="color" value="<?php echo remove_junk($val['menu_style']);?>"></td>
          <td class="text-center"><?php echo remove_junk($val['menu_style']);?></td>
          <td class="text-center"><span class="glyphicon-panel <?php echo remove_junk($val['menu_glyphicon']);?>"></span></td>
          <td class="text-center"><?php echo remove_junk($val['menu_glyphicon']);?></td>
          <td class="text-center"><?php echo remove_junk($val['menu_name']);?></td>
          <td class="text-center"><?php echo remove_junk($val['menu_href']);?></td>
          <td class="text-center"><?php echo remove_junk($val['menu_descript']);?></td>
          <td class="text-center"><?php echo remove_junk($val['menu_dept']);?></td>
          <td class="text-center">
          <a href="0-edit_data_adm?data=<?php echo (int)$val['id'];?>&data_2=0&select=<?php echo (int)$_GET['select'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
          <span class="glyphicon-btn-s glyphicon-pencil"></span>
          </a>
          </td>
          </td>
          </tr>
          <?php 
          }
          }else{?>	
          <tr>
          <td colspan="13" align="center"><strong>No se encontraron Datos</strong></td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
      </div>
    <?PHP //div panel body?>
    </div>

  <?php endif;?>




<?php endif;?>

<?php include_once('layouts/footer.php'); ?>
