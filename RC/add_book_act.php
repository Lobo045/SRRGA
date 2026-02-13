<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Agregar Acta';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $vb = find_by_books('book',$_GET['id']);
  $user = current_user();
  $all_munact = find_allactive('municipality');
  $useradd = $_SESSION["user_id"];
  $area  = remove_junk(ucfirst($user['user_dept']));
  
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

<?php
  if(isset($_POST['add_book_act'])){
  $req_fields = array('acta-book');
   validate_fields($req_fields);
  if(empty($errors)){
    $b_id_book  = remove_junk($db->escape($_POST['i-n']));
    $a_nom      = remove_junk($db->escape($_POST['act-nom']));
    $a_appat    = remove_junk($db->escape($_POST['act-appat']));
    $a_apmat    = remove_junk($db->escape($_POST['act-apmat']));
    $a_fechnac  = remove_junk($db->escape($_POST['act-fnac']));
    $b_book     = remove_junk($db->escape($_POST['i-b']));
    $b_mun      = remove_junk($db->escape($_POST['i-g']));
    $b_ofi      = remove_junk($db->escape($_POST['i-t']));
    $b_an       = remove_junk($db->escape($_POST['i-y']));
    $b_obs      = remove_junk($db->escape($_POST['obs-book']));
    $b_act      = remove_junk($db->escape($_POST['acta-book']));
    $date       = make_date();
    $query      = "INSERT INTO book_acts (";
    $query      .=" nom_reg,apepat_reg,apemat_reg,fechnac_reg,id_act_book,act_book,no_book,mun_book,ofi_book,year_book,obs_book,us_add,active,first_mov,us_dept";
    $query      .=") VALUES (";
    $query      .=" '{$db->escape($a_nom)}','{$db->escape($a_appat)}','{$db->escape($a_apmat)}','{$db->escape($a_fechnac)}','{$db->escape($b_id_book)}','{$db->escape($b_act)}','{$db->escape($b_book)}','{$db->escape($b_mun)}','{$db->escape($b_ofi)}','{$db->escape($b_an)}','{$b_obs}','{$useradd}','1','{$date}','{$area}'";
    $query        .=")";  
    if($db->query($query)){
      //$berry2 = log_sol('Nacimiento',$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
      $session->msg('s',"Solicitud Agregado Correctamente");
      redirect('add_book_act?id='.$b_id_book, false);
    } else {
      $session->msg('d',' Lo siento, registro falló.');
      redirect('add_book_act?id='.$b_id_book, false);
    }

   } else{
    $session->msg("d", $errors);
     redirect('add_book_act?id='.$b_id_book, false);
   }
 }
?>

<input type="hidden" class="form-control text-center" readonly="readonly" name="i-f" value="<?php echo remove_junk($vb['mun_book']);?><?php echo remove_junk($vb['year_book']);?><?php echo remove_junk($vb['id']);?><?php echo remove_junk($vb['ofi_book']);?>">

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
                <strong><img class="img-tittle" src=".\libs\css\img\B\book.png"><span>Libro: <?php echo remove_junk($vb['no_book']);?> de la Oficialia: <?php echo remove_junk($vb['ofi_book']);?>° de <?php echo remove_junk($vb['muniname']);?>, en el Año: <?php echo remove_junk($vb['year_book']);?></span></strong>
                </div>




<form method="post" action="add_book_act" class="clearfix">
<table class="table table-bordered">
  <tr>
  <th class="text-center">Libro: <?php remove_junk($db->escape($_POST['i-n']));?> de la Oficialia: <?php echo remove_junk($vb['ofi_book']);?>° de <?php echo remove_junk($vb['muniname']);?>, en el Año: <?php echo remove_junk($vb['year_book']);?></th>
  </tr>
</table>

<table class="table table-bordered" style="border-collapse: collapse; width: 40%; display:block;">           
<table class="table table-bordered" style="border-collapse: collapse; width: 40%; display:block;">

<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
 <tr>
  <td class="text-center" style="width: 10%;">
  <label for="act-nom" class="control-label">Nombre del Registrado:</u></label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-nom" placeholder="Nombre" maxlength="40" autocomplete="off" required>
  </td>
  <td class="text-center" style="width: 10%;">
  <label for="act-appat" class="control-label">Apellido Paterno:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-appat" placeholder="Apellido Paterno" maxlength="40" autocomplete="off" required>
  </td>
  <td class="text-center" style="width: 10%;">
  <label for="act-apmat" class="control-label">Apellido Materno: (En Caso de no Tener poner "0")</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="act-apmat" placeholder="Apellido Materno" maxlength="40" autocomplete="off" required>
  </td>
  <td class="text-center" style="width: 10%;">
  <label for="act-fnac" class="control-label">Fecha de Nacimiento:</label>
  <input type="date" class="form-control text-center" name="act-fnac" placeholder="Fecha de Nacimiento" autocomplete="off" min="1800-01-01" max="2050-01-01" required>
  </td>
 </tr>
</table>

<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
  <tr>
    <td class="text-center" style="width: 30%;">
    </td>
    <td class="text-center" style="width: 30%;">
      <label for="act-ofi" class="control-label">Numero de Acta:</label>
      <input type="number" class="form-control" name="acta-book" placeholder="Numero de Acta" max="3000" autocomplete="off" required>
    </td>
    <td class="text-center" style="width: 30%;">
    </td>
  </tr>
</table>

<table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
  <tr>
    <th class="text-center" style="width: 2%;">Notas Extra.</th>
  </tr>
  <tr>
    <td>
      <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
      <textarea class="text-center" onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" name="obs-book" placeholder="Observaciones del Actase." rows="3" cols="130" maxlength="300" autocomplete="off"></textarea>
    </td>
  </tr>
</table>

  <input type="hidden" class="form-control text-center" readonly="readonly" name="i-h" value="<?php echo remove_junk($vb['ofi_book']);?>">
  <input type="hidden" class="form-control text-center" readonly="readonly" name="i-n" value="<?php echo remove_junk($vb['id']);?>">
  <input type="hidden" class="form-control text-center" readonly="readonly" name="i-b" value="<?php echo remove_junk($vb['no_book']);?>">
  <input type="hidden" class="form-control text-center" readonly="readonly" name="i-g" value="<?php echo remove_junk($vb['mun_book']);?>">
  <input type="hidden" class="form-control text-center" readonly="readonly" name="i-t" value="<?php echo remove_junk($vb['ofi_book']);?>">
  <input type="hidden" class="form-control text-center" readonly="readonly" name="i-y" value="<?php echo remove_junk($vb['year_book']);?>">

<Table class="table">
  <tr style="float:right">
    <td>
      <a class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
    </td>
    <td class="text-center" style="width: 10%;">
    </td>
    <td>
      <button type="submit" name="add_book_act" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar</button>
    </td>
  </tr>
</Table>
</Table>
</form>

</div>
</div>
</div>
</div>

<?php
  $id = remove_junk($vb['id']);
  $fbook = find_acts_book($id,$useradd);
  $fcount = count_book_acts($id,$useradd);
?>

<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <strong>
          <img class="img-tittle" src=".\libs\css\img\B\note.png">
          <?php foreach ($fcount as $cont):?>
            <span>Actas Agregadas (Total: <?php  echo $cont['total']; ?>)</span>
          <?php endforeach; ?>
        </strong>
      </div>


    <div class="panel-body">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">Conteo:</th>
            <th class="text-center" style="width: 1%;">Nombre:</th>
            <th class="text-center" style="width: 1%;">Nacimiento:</th>
            <th class="text-center" style="width: 1%;">Acta:</th>
            <th class="text-center" style="width: 1%;">Numero de Libro:</th>
            <th class="text-center" style="width: 1%;">Oficialia:</th>
            <th class="text-center" style="width: 1%;">Año:</th>
            <th class="text-center" style="width: 1%;">Ingreso:</th>
            <th class="text-center" style="width: 1%;">Fecha Ingresado:</th>
            <th class="text-center" style="width: 1%;">Accion:</th>
          </tr>
        </thead>
        <tbody>
<?php
  foreach ($fbook as $fb):
?>
          <tr>
            <td class="text-center"> <?php echo count_id($fb);?></td>
            <td class="text-center">  <?php echo remove_junk($fb['nom_reg']); ?> 
                                      <?php echo remove_junk($fb['apepat_reg']); ?>
                                      <?php echo remove_junk($fb['apemat_reg']); ?></td>
            <td class="text-center"> <?php echo read_date($fb['fechnac_reg']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fb['noact']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fb['no_book']); ?></td>
            <td class="text-center"><?php echo remove_junk($fb['ofi_book']); ?>° de <?php echo remove_junk($fb['name']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fb['year_book']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fb['us_add']); ?></td>
            <td class="text-center"> <?php echo read_date($fb['first_mov']); ?></td>
            <td class="text-center"> 
                <a href="#?id=<?php echo (int)$fb['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                </a>
                <a href="edit_book?id=<?php echo (int)$fb['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                </a>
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
