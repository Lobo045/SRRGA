<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registro de Soporte';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $all_oact = find_allactive('tip_sup');
  $all_pfix = find_allactivedesc('priority');
?>


<?php
  if(isset($_POST['0-f-add_fix'])){
  $req_fields = array('fix-name','fix-det','fix-prio');
   validate_fields($req_fields);
  if(empty($errors)){
    $f_name    = encri_d_form(remove_junk($db->escape($_POST['fix-name'])));
    $f_det     = encri_d_form(remove_junk($db->escape($_POST['fix-det'])));
    $f_name_2  = decri_d_form($f_name);
    $f_det_2   = decri_d_form($f_det);
    $f_prio    = remove_junk($db->escape($_POST['fix-prio']));
    $date      = make_date();
    $mounth    = date('m');
    $year      = date('Y');

    
    $query  = "INSERT INTO `0_program_fix` (";
    $query .=" fix_name,fix_det,fix_solu,us_add,fix_prio,active,fix_mounth,fix_year,first_mov,last_mov";
    $query .=") VALUES (";
    $query .=" '{$f_name}','{$f_det}','1','{$usfix}','{$f_prio}','1','{$mounth}','{$year}','{$date}','{$date}'";
    $query .=")";  
    if($db->query($query)){
    //$berry2 = log_sol('Soporte',$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
    $session->msg('s',"Registro Fix Agregado");
    redirect('0-Control_Fix', false);
    } else {
    $session->msg('d',' Lo siento, Registro Fix falló.');
    redirect('0-f-add_fix', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('0-f-add_fix',false);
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



<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix"><strong><span class="glyphicon-panel glyphicon-plus-sign"></span><span>Agregar Registro Fix</span></strong></div>

<form method="post" action="0-f-add_fix" id="GeneForm" class="clearfix">
<table class="table">
  <tr>
  <th class="text-center">Registro Fix para arreglo y actualizacion.</th>
  </tr>
</table>

<table class="table">
<tr>
  <td class="text-center" style="width: 20%;">
  <label for="fix-name">Pagina:</label>
  <input type="text" class="form-control" name="fix-name" placeholder="Nombre Pagina de registro">
  </td>
  <td class="text-center" style="width: 20%;">
    <label for="fix-prio">Prioridad: (Estandar)</label>
    <select class="form-control" name="fix-prio" required>
    <div class="row">
    <option value="">Seleccionar Prioridad:</option>
    <?php  foreach ($all_pfix as $pfix):?>
    <option value="<?php echo (int)$pfix['id']; ?>">
    <?php echo remove_junk($pfix['prio_name']); ?></option>
    <?php endforeach; ?>
    </select>
  </td>
</tr>
</table>

<table class="table">
  <tr>
  <th class="text-center" style="width: 2%;">Detalle Inicio para Soporte.</th>
  </tr>
  <tr>
  <td>
  <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
  <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="fix-det" placeholder="Anotaciones de Soporte." rows="3" cols="130" maxlength="300" required></textarea>
  </td>
  </tr>
  </Table>
  <table class="table">
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
  <button class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span> Regresar</button>
  </td>
  <td class="text-center" style="width: 5%;">
  <button class="btn btn-info" type="submit" name="0-f-add_fix"><span class="glyphicon-btn-xl glyphicon-ok"></span> Aceptar</button>
  </td>
  </tr>
</Table>

</form>





</div>
</div>
</div>
<?php include_once('layouts/footer.php'); ?>
