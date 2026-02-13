<?php
  $page_title = 'Lista de Entregas por usuario';
  require_once('includes/load.php');
  page_require_level(9);
  $user = current_user();
  $secure_dep  = remove_junk(ucfirst($user['user_dept']));
  $products = join_product_table();
  $all_user = find_allactive('users');
  $usname = remove_junk(ucfirst($act_sol['us_add']));
  $see_users = find_nameuser($usname);
  $usname2 = remove_junk(ucfirst($act_sol['us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname3 = remove_junk(ucfirst($act_sol['us_mod']));
  $see_users3 = find_nameuser($usname3);
  $useradd = $_SESSION["user_id"];
  $all_user = find_all('users');
  $user_equip = $_REQUEST['US'];
?>

<?php include_once('layouts/header.php'); ?>


<?php // Botones ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Menu</span></strong>
  </div>
  <div class="panel-body">
    <a href="10-control_ent" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-download-alt"></span>Entregas</a>
    <a href="10-control_ent_search_2" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar Entrega por Ubicacion</a>
    <a href="10-control_ent_search_3" type="submit" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar Fecha ultimo movimiento</a>
    <a onclick="history.back()" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
  </div>
</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-user"></span><span>Información de Entregas por Usuario</span></strong>
    <div id="botton-right">
    </div>
  </div>        
  <div class="panel-body">
    <form method="get" action="<?php echo pathinfo($_SERVER['PHP_SELF'], PATHINFO_FILENAME);?>" class="form-inline">
      <select name="US" onchange="submit()" class="form-control">
        <option>Seleccione el Usuario</option>
        <?php $Continentqry = $db->query
        ('SELECT DISTINCT concat_ws(" ", u.name,u.ap_pat, u.ap_mat) AS usname,u.ap_mat,u.ap_pat FROM rc_format_process p LEFT JOIN users u ON u.id = p.us_soli ORDER BY concat_ws(" ", u.name,u.ap_pat, u.ap_mat) ASC');
        while($crow = $Continentqry->fetch_assoc()){
        echo "<option";
        if(isset($_REQUEST['US']) and $_REQUEST['US']==$crow['usname']) echo ' selected="selected"';
        echo ">{$crow['usname']}</option>\n";}?>
      </select>
    </form>
      <?php
        if(isset($_REQUEST['US'])) {$condition		=	"";
        if(isset($_GET['US']) and $_GET['US']!="")
        {$condition		.=	"(concat_ws(' ', i.name,i.ap_pat,i.ap_mat) like '%".$_GET['US']."%' AND a.active='1')";}
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query
        ("SELECT a.id,concat_ws(' ', i.name,i.ap_pat,i.ap_mat) AS 'ussoli' FROM rc_format_process a LEFT JOIN users i ON i.id = a.us_soli WHERE ".$condition." ORDER BY fech_atend DESC");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();	     
        $result	=	$db->query(
          "SELECT a.id,a.year_ent,a.mounth_ent,f.place,concat_ws(' ', i.name,i.ap_pat, i.ap_mat) AS 'ussoli',concat_ws(' ', h.name,h.ap_pat, h.ap_mat) AS 'usatend',
          a.ofi_ent,m.name,m.name AS 'munic',g.name AS 'usasigmov',p.label_type AS 'label_priority',a.us_soli,a.us_atend,
          a.rep_ent,a.solu_ent,s.name_tipo,s.label_type,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.last_mov,us_add
          FROM rc_format_process a
          LEFT JOIN municipality m ON m.id = a.mun_ent
          LEFT JOIN users u ON u.id = a.us_add
          LEFT JOIN users h ON h.id = a.us_atend
          LEFT JOIN users i ON i.id = a.us_soli
          LEFT JOIN users g ON g.id = a.us_assign_mov
          LEFT JOIN tip_sup e ON e.id = a.tip_ent
          LEFT JOIN priority p ON p.id = a.prio_ent
          LEFT JOIN rc_status_delivery s ON s.id = a.solu_ent
          LEFT JOIN places f ON f.id = a.pla_ent
          WHERE ".$condition."
          ORDER BY fech_atend DESC ".$pages->limit."
          ");
        }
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
            <th class="text-center" style="width: 1%;">#:</th>
            <th class="text-center" style="width: 10%;">Ubicacion:</th>
            <th class="text-center" style="width: 10%;">Atendio:</th>
            <th class="text-center" style="width: 1%;">Estado:</th>
            <th class="text-center" style="width: 10%;">F.Ingreso:</th>
            <th class="text-center" style="width: 10%;">F.Ultimo Mov:</th>
            <th class="text-center" style="width: 1%;">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php 
            if($pages->items_total>0){
              $n  =   1;
              while($val  =   $result->fetch_assoc()){ 
          ?>
          <tr>
            <td><?php echo $n++; ?></td>
            <td class="text-center">  <?php echo mb_strtoupper($val['place']); ?></td>
            <td class="text-center">
            <?php
                if(empty($val['us_atend']))
                  echo '<span class="label label-danger">Sin Atender</span>';
                elseif (mb_strtoupper($val['us_atend']) <> '0')
                  echo mb_strtoupper($val['usatend']);
              ?>
            </td>
            <td class="text-center"><span class="label <?php echo $val['label_type'];?>"><?php echo $val['name_tipo'];?></span></td>
            <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
            <td class="text-center"> <?php echo read_date($val['last_mov']); ?></td>
            <td class="text-center">
              <a href="10-view_forms?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s  glyphicon-search"></span></a>
              <?php if($secure_dep === '1'): //1: Sistemas?>
                <?php if(mb_strtoupper($val['solu_ent']) === '1'): // Mostrar si esta Abierto?>
                  <a href="10-assign_forms?id=<?php echo (int)$val['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th-list"></span></a>
                <?php endif;?>
                <?php if(mb_strtoupper($val['solu_ent']) === '2'): // Mostrar si esta Pendiente?>
                  <a href="10-assign_forms?id=<?php echo (int)$val['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th-list"></span></a>
                <?php endif;?>
              <?php endif;?>
              <?php if($secure_dep === '10'): //1: Almacen?>
                <?php if(mb_strtoupper($val['solu_ent']) === '1'): // Mostrar si esta Abierto?>
                <a href="10-assign_forms?id=<?php echo (int)$val['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th-list"></span></a>
                <?php endif;?>
                <?php if(mb_strtoupper($val['solu_ent']) === '2'): // Mostrar si esta Pendiente?>
                <a href="10-assign_forms?id=<?php echo (int)$val['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-th-list"></span></a>
                <?php endif;?>
              <?php endif;?>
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
<?php include_once('layouts/footer.php'); ?>
