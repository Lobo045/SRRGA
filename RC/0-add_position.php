
<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registro de Llamadas';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $useradd = $_SESSION["user_id"];
?>


<?php
  if(isset($_POST['0-add_position'])){
  $req_fields = array('name-position');
   validate_fields($req_fields);
  
  if(empty($errors)){
     $n_pos   = remove_junk($db->escape($_POST['name-position']));
     $date    = make_date();
     $mounth 	= date('m');
     $year 		= date('Y');
     $query  	= "INSERT INTO user_carg (";
     $query 	.=" us_enc,last_mov,active";
     $query 	.=") VALUES (";
     $query 	.=" '{$n_pos}','{$date}','1'";
     $query 	.=")";  
     if($db->query($query)){
       //$berry2 = log_sol('Llamadas',$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
       $session->msg('s',"Registro de Llamadas Agregado Correctamente");
       redirect('0-control_user?type=5', false);
     } else {
       $session->msg('d',' Lo siento, Registro de Llamadas falló.');
       redirect('0-add_position', false);
     }

   } else{
    $session->msg("d", $errors);
     redirect('0-add_position',false);
   }
 }
?>

<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>


<?php if($uaenc === '1'): //Nivel Administrador?>
<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-heading">
				<strong><span class="glyphicon glyphicon-info-sign"></span> <span>Agregar</span></strong>
        </div>

    <form method="post" action="0-add_position" class="clearfix">
      <table class="table">
        <tr>
          <th class="text-center">Registro de Cargos.</th>
        </tr>
      </table>

      <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
        <tr>
				<td class="text-center" style="width: 30%;"> </td>
          <td>
            <label for="name">Nombre de Cargo:</label>
            <input type="text" class="form-control" name="name-position" placeholder="Cargo" required>
                </td>
				<td class="text-center" style="width: 30%;"> </td>
        </tr>
      </table>

      <Table>
        <tr>
          <td class="text-center" style="width: 40%;">
          </td>
          <td class="text-center" style="width: 5%;">
            <button class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-remove-sign"></span>Cancelar</button>
          </td>
          <td class="text-center" style="width: 5%;">
            <button type="submit" name="0-add_position" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-pencil"></span>Agregar</button>
          </td>
        </tr>
      </Table>

    </form>

    </div>
  </div>
</div>
<?php endif;?>


         
<?php include_once('layouts/footer.php'); ?>
