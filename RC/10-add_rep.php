<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registro de Cajas';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user           = current_user();
  $useradd        = $_SESSION["user_id"];
  $all_format = find_all('rc_alm_form');
  $view_form_1 = view_form_1(1);
?>


<?php foreach ($data_form as $dform): //Indicacion?>
  <?php 
    $d_form   = remove_junk($dform['format_cant']);
    $t_form   = ($boxt_alm * $d_form);
  ?>
<?php endforeach; ?>

<?php
  if(isset($_POST['10-add_rep'])){
  $req_fields = array('ord-alm');
  validate_fields($req_fields);
  
  if(empty($errors)){
    $format_cant = $find_format_one;
    $a_ofi    =  $data_ofi;
    $a_mun    =  $data_mun;
    $date     = make_date();
    $mounth   = date('m');
    $year     = date('Y');
    $usasign  = $useradd;
    $ussoli   = $useradd;
    $query    = "INSERT INTO x (";
    $query    .=" x";
    $query    .=") VALUES (";
    $query    .=" x";
    $query    .=")";  
    if($db->query($query)){
    //$berry2 = log_sol('Digitalizacion',$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
    $session->msg('s',"Registro Agregado Correctamente");
    redirect('10-control_rem?RC=Incompleto', false);
    } else {
    $session->msg('d',' Lo siento, Registro falló.');
    redirect('10-control_rem', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('10-control_rem',false);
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

  <div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-heading">
          <strong><img class="img-tittle" src=".\libs\css\img\B\Book.png"><span>Registro Reporte de Formatos</span></strong>
        </div>

<form method="post" action="10-add_rep" id="GeneForm" class="clearfix">
<table class="table">
<tr>
<th class="text-center">Registre la cantidad usada para los formatos. (NOTA: esta ventana es la que veria el Oficial)</th>
</tr>
</table>

<table class="table">
<thead>
  <tr>
  <th class="text-center" style="width: 10%;"></th>
  <th class="text-center" style="width: 10%;">Formato:</th>
  <th class="text-center" style="width: 5%;">Accion:</th>
  <th class="text-center" style="width: 10%;"></th>
  </tr>
</thead>
<tbody>

<?php foreach ($view_form_1 as $vform):?>
<tr>
<td class="text-center"></td>
<td class="text-center"> <input readonly="readonly" disabled="true" type="text" class="form-control text-center" placeholder="Folio" value="<?php echo remove_junk($vform['format_name']);?>" required></td>
<td class="text-center">
<a href="x?sef=<?php echo (int)$_GET['id'];?>&form=<?php echo (int)$vform['id'];?>" class="btn btn-danger btn-xs"  title="Agregar" data-toggle="tooltip">
<img class="img-minbot" src=".\libs\css\img\W\add.png">
</a>
</td>
<td class="text-center"></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</table>

<table class="table">
<td class="text-center" style="width: 40%;">
</td>
<td class="text-center" style="width: 5%;">
<button class="btn btn-danger" onclick="history.go(-1); return false;"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</button>
</td>
<td class="text-center" style="width: 5%;">
<button class="btn btn-info" type="submit" name="10-add_rep"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar</button>
</td>
</tr>
</Table>
</form>

</div>
</div>
</div>


<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-heading">
          <strong><img class="img-tittle" src=".\libs\css\img\B\note.png"><span>Tipo de Formatos</span></strong>
        </div>

<table class="table table-bordered table-striped">
<thead>
  <tr>
    <th class="text-center" style="width: 1%;">#</th>
    <th class="text-center" style="width: 5%;">Nombre de Formato:</th>
    <th class="text-center" style="width: 20%;">Descripcion:</th>
  </tr>
</thead>
<tbody>
<?php foreach ($all_format as $form):?>
<tr>
  <td class="text-center"> <?php echo count_id();?></td>
  <td class="text-center"> <?php echo remove_junk($form['format_name']); ?></td>
  <td class="text-center"> <?php echo remove_junk($form['format_desc']); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
    </div>
  </div>
</div>
  
<?php include_once('layouts/footer.php'); ?>
