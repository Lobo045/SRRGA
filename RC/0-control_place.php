<?php
  $page_title = 'Informacion';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $all_brigada = find_all('places');
  $all_munact = find_allactive('municipality');
  $RC = $_GET['RC'];
  $area  = remove_junk(ucfirst($user['user_dept']));
?>


<?php 
  // Acceso
    if ($area === '1')  //Sistemas
    {
    echo'';
    }
    elseif ($area <> '1')
    {
      $session->msg('d','No cuenta con el permiso para esta pagina.');
      redirect('home',false);
    }
?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
          <strong>
            <span class="glyphicon-panel glyphicon-map-marker"></span>
            <span>Control de Ubicaciones</span>
          </strong>
    <div class="pull-right">
      <a href="0-add_place" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Ubicacion</a>
      <a href="0-add_contact" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Contacto (NS)</a>
  </div>
</div>
              
<div class="panel-body">
  <div class="col-md-12">
    	<hr>
      <label>Seleccionar Municipio</label>
        <form method="get" action="<?php echo pathinfo($_SERVER['PHP_SELF'], PATHINFO_FILENAME);?>" class="form-inline">
          <select name="RC" onchange="submit()" class="form-control">
          <option>Seleccionar Municipio</option>
            <?php
              $Continentqry   =   $db->query("SELECT DISTINCT m.name AS 'munic'
                                                        FROM `places` p
                                                        LEFT JOIN municipality m ON m.id = p.pla_mun_id
                                                        ORDER BY munic ASC");
                while($crow = $Continentqry->fetch_assoc()) {
                echo "<option";
                if(isset($_REQUEST['RC']) and $_REQUEST['RC']==$crow['munic']) echo ' selected="selected"';
                echo ">{$crow['munic']}</option>\n";
              }
            ?>
          </select>
        </form>
		  <hr>
		<?php
      if(isset($_REQUEST['RC'])) {
        $condition		=	"";
        if(isset($_GET['RC']) and $_GET['RC']!="")
        {
          $condition		.=	"AND m.name='".$_GET['RC']."'";
        }
        
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query("SELECT m.name AS 'munic'
                                      FROM `places` p
                                      LEFT JOIN municipality m ON m.id = p.pla_mun_id
                                      WHERE 1 ".$condition." ORDER BY munic ASC");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();	     
        $result	=	$db->query(
        "SELECT p.id,p.place,p.pla_tel_conta,p.pla_tel,p.pla_cel_conta,concat_ws(' ',r.user_per, r.name, r.ap_pat, r.ap_mat) AS 'usresp',
        p.pla_cel,p.pla_cel_conta_2,p.pla_cel_2,m.name AS 'munic',pla_mail,p.pla_mailofi
        FROM `places` p
        LEFT JOIN municipality m ON m.id = p.pla_mun_id
        LEFT JOIN users r ON r.id = p.pla_resp
        WHERE 1 ".$condition."
        ORDER BY p.place ASC ".$pages->limit."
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
    </div>
		
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th class="text-center" style="width: 1%;">#</th>
        <th class="text-center">Lugar:</th>
        <th class="text-center">Encargado Titular:</th>
        <th class="text-center">Telefono Oficialia:</th>
        <th class="text-center">Contacto Auxiliar:</th>
        <th class="text-center">Celular:</th>
        <th class="text-center">Contacto Titular:</th>
        <th class="text-center">Celular Titular:</th>
        <th class="text-center">Acciones:</th>
      </tr>
    </thead>
    <tbody>
      <?php if($pages->items_total>0){$n  =   1; while($val  =   $result->fetch_assoc()){ ?>
      <tr>
        <td><?php echo $n++; ?></td>
        <td class="text-center">  <?php echo mb_strtoupper($val['place']); ?></td>
        <td class="text-center"> <?php echo mb_strtoupper($val['usresp']); ?></td>
        <td class="text-center"> <?php echo mb_strtoupper($val['pla_tel']); ?></td>
        <td class="text-center"> <?php echo mb_strtoupper($val['pla_cel_conta']); ?></td>
        <td class="text-center"> <?php echo mb_strtoupper($val['pla_cel']); ?></td>
        <td class="text-center"> <?php echo mb_strtoupper($val['pla_cel_conta_2']); ?></td>
        <td class="text-center"> <?php echo mb_strtoupper($val['pla_cel_2']); ?></td>
        <td class="text-center">
          <a href="0-view_contact?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-search"></span></a>
          <a href="0-edit_place?id=<?php echo (int)$val['id'];?>&<?php echo $_SERVER['QUERY_STRING']; ?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
        </td>
      </tr>
      <?php } }else{?>
      <tr>
        <td colspan="12" align="center"><strong>No se Encontraron Resultados!</strong></td>
      </tr>
      <?php } ?>
      </tbody>
  </table> 
</div>

</div>

<?php include_once('layouts/footer.php'); ?>
