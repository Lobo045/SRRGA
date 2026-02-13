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
  $data_id  = $_GET['data'];
  $id_decry = spec_cha_d($data_id);

  $f_rev = find_rev_fix($id_decry);
  $f_open = find_rev_fix_h($id_decry);
?>

<?php
if(isset($_POST['0-f-rev_fix']))// A-IF NOTA: No cuenta con else ya que estaria redirigiendo la pagina
{
  $req_fields = array('fix-name','fix-det');
   validate_fields($req_fields);
  if(empty($errors)) // B-Else
  {
    $f_name     = remove_junk($db->escape($_POST['fix-name']));
    $f_det      = remove_junk($db->escape($_POST['fix-det']));
    $f_prio     = remove_junk($f_rev['fix_prio']);
    $date       = make_date();
    $mounth     = date('m');
    $year       = date('Y');
    $query      = "INSERT INTO `0_pro_fix_h` (";
    $query     .=" id_control,fix_name,fix_det,fix_solu,us_add,fix_prio,active,fix_mounth,fix_year,first_mov,last_mov";
    $query     .=") VALUES (";
    $query     .=" '{$id_decry}','{$f_name}','{$f_det}','2','{$usfix}','{$f_prio}','1','{$mounth}','{$year}','{$date}','{$date}'";
    $query     .=")";  
    if($db->query($query)) // C-IF
    {
      if($f_rev['fix_solu'] === '1')//C-A-IF
      {
      $update_fix = update_rev_fix($id_decry,$usfix,$date);
      $session->msg('s',"Registro Fix Agregado");
      redirect('0-f-rev_fix?id='.$id_decry, false);
      } 
      else // C-A--ELSE
      {
      $session->msg('s',"Registro Fix Agregado");
      redirect('0-f-rev_fix?id='.$id_decry, false);
      }
    } 
    else // C-ELSE
    {
      $session->msg('d',' Lo siento, Registro Fix falló.');
      redirect('0-f-rev_fix?id='.$id_decry, false);
    }
  } 
  else // B-Else
  {
    $session->msg("d", $errors);
    redirect('0-f-rev_fix?id='.$id_decry, false);
  }
}
?>

<?php include_once('layouts/header.php'); ?>
<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg); ?>
</div></div></div>

<div class="row"><div  class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix"><strong><span class="glyphicon-panel glyphicon-plus-sign"></span><span>Revision de registro Fix</span></strong></div>
  <form method="post" action="0-f-rev_fix?id=<?php echo $id_decry;?>" id="GeneForm" class="clearfix">
    <table class="table">
      <tr>
        <th class="text-center" style="width: 20%;">Pagina</th>
        <th class="text-center" style="width: 20%;">Prioridad:</th>
        <th class="text-center" style="width: 20%;">Estado:</th>
      </tr>
      <tr>
        <td class="text-center" style="width: 20%;">
        <input type="text" class="form-control text-center" name="f-nr" placeholder="Nombre Pagina de registro" value='<?php echo decri_d_form(remove_junk($f_rev['fix_name'])); ?> ' disabled>
        </td>
        <td class="text-center"><span class="label <?php echo remove_junk($f_rev['label_priority']); ?>"><?php echo remove_junk($f_rev['prio_name']); ?></span></td> 
        <td class="text-center"><span class="label <?php echo remove_junk($f_rev['label_status']); ?>"><?php echo remove_junk($f_rev['name_tipo']); ?></span></td> 
      </tr>
    </Table>

    <table class="table">
      <tr><th class="text-center" style="width: 2%;">Detalle.</th></tr>
      <tr>
        <td><textarea type="text" name="f-r" placeholder="Anotaciones Internas." disabled><?php echo decri_d_form(remove_junk($f_rev['fix_det']));?></textarea></td>
      </tr>
    </Table>

    <table class="table">
      <tr>
        <th class="text-center">Registro Fix para arreglo y actualizacion.</th>
      </tr>
    </table>

    <table class="table">
      <tr>
        <td class="text-center" style="width: 20%;">
        <label for="fix-name">Pagina adjunta o Actualizada:</label>
        <input type="text" class="form-control" name="fix-name" placeholder="Nombre Pagina de registro adjunto" required>
        </td>
      </tr>
    </table>

    <table class="table">
      <tr>
        <th class="text-center" style="width: 2%;">Detalle de Actualizacion.</th>
      </tr>
      <tr>
        <td>
        <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="fix-det" placeholder="Anotaciones Fix Adjuntas." rows="3" cols="130" maxlength="300" required></textarea>
        </td>
      </tr>
    </Table>

    <table class="table">
      <tr>
        <td class="text-center" style="width: 40%;">
        </td>
        <td class="text-center" style="width: 5%;">
        <button class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</button>
        </td>

        <td class="text-center" style="width: 5%;">
        <?PHP//Botton Modal?>
        <a type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-ok"></span> Finalizar</a>
        </td>

        <td class="text-center" style="width: 5%;">
        <button class="btn btn-info" type="submit" name="0-f-rev_fix"><span class="glyphicon-btn-xl glyphicon-ok"></span> Aceptar</button>
        </td>
      </tr>
    </Table>
  </form>
</div></div></div>

<form method="post" action="0-f-rev_fix_end?id=<?php echo $id_decry;?>" id="GeneForm" class="clearfix">
  <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
  <div class="modal-content">
  <div class="modal-header">
  <h3 class="modal-title" id="ModalbuttonLabel">Atencion!</h3>
  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
  <span aria-hidden="true">&times;</span>
  </button>
  </div>
  <div class="modal-body">
  <h4>Se va a finalizar la solicitud actual terminando este proceso, es correcto?</h4>
  </tr>
  </table>
  </div>

  <div class="modal-footer">
  <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-remove-sign"></span>No</button>
  <button type="submit" name="0-f-rev_fix_end" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-sign"></span> Si</button>
  </div>
  </div>
  </div>
  </div>
</form>

<?php // Fix Abiertas ?>
<div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
  <div class="panel-headingop clearfix">
  <strong>
  <img class="img-tittle" src=".\libs\css\img\B\note.png">
  <span>Historial Fix de este Soporte</span>
  </strong>
  <div class="pull-right">

  </div>
  </div>
  <div class="panel-body">
  <table class="table table-bordered table-striped" >
  <thead>
  <tr>
  <th class="text-center" style="width: 1%;">#</th>
  <th class="text-center" style="width: 5%;">Pagina:</th>
  <th class="text-center" style="width: 30%;">Detalle:</th>
  <th class="text-center" style="width: 5%;">Ingreso:</th>
  <th class="text-center" style="width: 5%;">Agrega:</th>
  <th class="text-center" style="width: 10%;">Acciones:</th>
  </tr>
  </thead>
  <tbody>
  <?php foreach ($f_open as $fop):?>
  <tr>
  <td class="text-center"> <?php echo count_id();?></td>
  <td class="text-center"> <?php echo decri_d_form(remove_junk($fop['fix_name'])); ?></td>
  <td class="text-center"> <?php echo decri_d_form(remove_junk($fop['fix_det'])); ?></td>
  <td class="text-center"> <?php echo read_date($fop['first_mov']); ?></td>
  <td class="text-center"> <?php echo remove_junk($fop['usadd']); ?></td> 
  </td>
  <td class="text-center">
  <?php //Botones-Open; ?>
  <div class="btn-group">
    <a href="ex.php?id=<?php echo (int)$fop['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
    <img class="img-minbot" src=".\libs\css\img\W\edit.png">
    </a>
    </a>
    <a href="0-f-rev_fix?id=<?php echo (int)$fop['id'];?>" class="btn btn-accept btn-xs"  title="Contestar" data-toggle="tooltip">
    <img class="img-minbot" src=".\libs\css\img\W\note.png">
    </a>
    
  </div>
  <?php //Botones-Open; ?>
  </td>
  </tr>
  <?php endforeach; ?>
  </tbody>
  </table>
  </div>
  </div>
  </div>
</div>


<?php include_once('layouts/footer.php'); ?>
