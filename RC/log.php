<?php
  $page_title = 'Log';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(3);
  $logs = join_log_table();

?>
<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<!--X-->
<div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-heading clearfix">
      <strong><img class="img-tittle" src=".\libs\css\img\B\note.png"><span>Registro de Log</span></strong>
      <div class="pull-right"><a href="add_solitip.php" class="btn btn-primary">Agragar una Solicitud</a></div>
    </div>
    <div class="panel-body">
      <div class="col-md-12">
        <hr>
          <form method="get" action="<?php echo $_SERVER['PHP_SELF'];?>" class="form-inline">
            <select name="tb1" onchange="submit()" class="form-control">
              <option>Seleccionar Tipo Log</option>
              <?php
                $Continentqry   =   $db->query('SELECT DISTINCT name_log FROM log_db ORDER BY name_log ASC');
                while($crow = $Continentqry->fetch_assoc()) {
                  echo "<option";
                  if(isset($_REQUEST['tb1']) and $_REQUEST['tb1']==$crow['name_log']) echo ' selected="selected"';
                  echo ">{$crow['name_log']}</option>\n";
                }
              ?>
            </select>
          </form>
        <hr>
          <?php
          if(isset($_REQUEST['tb1'])) {
            $condition		=	"";
            if(isset($_GET['tb1']) and $_GET['tb1']!="")
            {
              $condition		.=	" AND name_log='".$_GET['tb1']."'";
            }
            
            //Main query
            $pages = new Paginator;
            $pages->default_ipp = 10;
            $sql_forms = $db->query("SELECT * FROM log_db WHERE 1 ".$condition."");
            $pages->items_total = $sql_forms->num_rows;
            $pages->mid_range = 9;
            $pages->paginate();	
            
            $result	=	$db->query(
                "SELECT l.id_log,l.name_log,l.name_gene,l.pro_code,l.us_log,u.name as us_name,l.last_log
                FROM log_db l
                LEFT JOIN users u ON u.id = l.us_log
                WHERE 1 ".$condition."
                ORDER BY l.last_log DESC ".$pages->limit."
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
        <th class="text-center" style="width: 1%;">No.</th>
        <th class="text-center" style="width: 10%;">Registro</th>
        <th class="text-center" style="width: 50%;">Datos</th>
        <th class="text-center" style="width: 10%;">Identificador</th>
        <th class="text-center" style="width: 10%;">Usuario</th>
        <th class="text-center" style="width: 10%;">Fecha</th>
      </tr>
    </thead>
    <tbody>
      <?php if($pages->items_total>0){$n  =   1; while($val  =   $result->fetch_assoc()){ ?>
      <tr>
        <td><?php echo $n++; ?></td>
        <td class="text-center">  <?php echo mb_strtoupper($val['id_log']); ?></td>
        <td class="text-center"> <?php echo mb_strtoupper($val['name_log']); ?></td>
        <td class="text-center"> <?php echo mb_strtoupper($val['name_gene']); ?></td>
        <td class="text-center"> <?php echo mb_strtoupper($val['pro_code']); ?></td>
        <td class="text-center"> <?php echo mb_strtoupper($val['us_name']); ?></td>
        <td class="text-center"> <?php echo read_date($val['last_log']); ?></td>
      </tr>
      <?php } }else{?>
      <tr>
        <td colspan="7" align="center"><strong>No Record(s) Found!</strong></td>
      </tr>
      <?php } ?>
    </tbody>
  </table> 
</div>
<!--X-->

<?php include_once('layouts/footer.php'); ?>
