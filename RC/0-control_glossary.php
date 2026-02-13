<?php
  $page_title = 'Control de Glosario y Conocimiento';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $usare = remove_junk(ucfirst($user['user_dept']));
  $urank = remove_junk(ucfirst($user['user_level']));
?>

<!--
<X?php 
  if ($uaenc === '3')
  echo'';
  elseif ($uaenc === '2')
  redirect('add_solicitud+.php',false);
  elseif ($uaenc === '1')
  redirect('add_solicitud+.php',false);
  elseif ($uaenc === '')
  redirect('home.php',false);
?>
-->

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
      <div class="panel-format-neutral clearfix">
        <strong>
          <span class="glyphicon-panel glyphicon-text-background"></span><span>Informacion y Datos</span>
        </strong>
        <div id="botton-right">
        </div>
      </div>
      <div class="panel-body">
        <form method="get" action="<?php echo $_SERVER['PHP_SELF'];?>" class="form-inline">
          <select name="DATA" onchange="submit()" class="form-control">
            <option>Seleccionar Datos</option>
            <?php $Continentqry = $db->query('SELECT DISTINCT a.glo_title FROM 0_glo_data a ORDER BY a.glo_title DESC');
            while($crow = $Continentqry->fetch_assoc()) 
            {$fetchb = $crow['glo_title']; echo "<option";
            if(isset($_REQUEST['DATA']) and $_REQUEST['DATA']== $crow['glo_title']) echo ' selected="selected"';
            echo ">{$crow['glo_title']}</option>\n";}?>
          </select>
        </form>
        <?php
          if(isset($_REQUEST['DATA'])){
          $condition		=	"";
          if(isset($_GET['DATA']) and $_GET['DATA']!="")
          {$condition  .=	"AND a.glo_title='".$_GET['DATA']."'";}
          //Main query
          $pages = new Paginator;
          $pages->default_ipp = 10;
          $sql_forms = $db->query(
          "SELECT * FROM 0_glo_data a
          WHERE 1 ".$condition." AND a.active='1' ORDER BY a.glo_title DESC");
          $pages->items_total = $sql_forms->num_rows;
          $pages->mid_range = 1;
          $pages->paginate();	     
          $result	=	$db->query("SELECT * FROM 0_glo_data a WHERE a.active='1' ".$condition." ORDER BY a.glo_title DESC ".$pages->limit."");}
        ?>
      <div>
      <table class="table">
        <?php if($pages->items_total>0){ $n = 1; while($val  =   $result->fetch_assoc()){ ?>
        <td class="text-center" style="width: 10%;">
          <h1><?php echo remove_junk($val['glo_title']);?></h1>
        </td>

        <table class="table">
          <tr><th class="text-center" style="width: 30%;">Datos:</th></tr>
          <tr>
            <td>
              <textarea Style="font-size: 18px;" type="text" name="sup-sol" placeholder="Sin Texto" rows="20" cols="120" maxlength="400" autocomplete="off" readonly="readonly" disabled required><?php echo remove_junk($val['glo_escrit']);?></textarea>
            </td>
          </tr>
        </table>

        <?php }}else{?>
          <tr>
            <td colspan="12" align="center"><strong>Favor de seleccionar un titulo.</strong></td>
          </tr>
        <?php } ?>
      </table>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
