<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Edicion Orden';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page

  page_require_level(9);
  $user       = current_user();
  $useradd    = $_SESSION["user_id"];
  $urank      = remove_junk(ucfirst($user['user_level']));
  $area       = remove_junk(ucfirst($user['user_dept']));
  $uaenc      = remove_junk(ucfirst($user['user_enc']));
  $results    = join_Δ_table_o_edit('D_cont_doc',(int)$_GET['data'],'1');
  $id         = remove_junk($results['id']);

  $all_depto = find_allactive('user_area');
?>

<?php
  if(isset($_POST['Δ-rev_data'])){
  $req_fields = array('data-1');
   validate_fields($req_fields);
  if(empty($errors)){
    $data_1   = remove_junk($db->escape($_POST['data-1']));//Depto
    $data_2   = remove_junk($db->escape($_POST['data-2']));//Descripcion
    $date     = make_date();
    $query    = "UPDATE D_cont_doc SET";
    $query   .=" file_dept_assign='{$data_1}',file_des_assign='{$data_2}',doc_sol ='2',doc_sub_sol='1',us_attend='{$useradd}',attend_mov='{$date}',last_mov='{$date}',active='1' WHERE id ='{$id}' AND doc_sol IN ('1','2','6') AND active = '1'"; 
    if($db->query($query)){
      //$berry2 = log_solcapdef('Defuncion',$a_nom,$a_appat,$a_apmat,'1900-01-01',$a_fechreg,$date,$useradd);
      $session->msg('s',"Datos de orden editados");
      redirect('Δ-control_data_requests', false);
    } else {
      $session->msg('d',' Lo siento, falló el registro.');
      redirect('Δ-control_data_requests', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('Δ-control_data_requests',false);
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
  <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Asignar</span></strong>
</div>


<form method="post" action="Δ-rev_data?data=<?php echo $id?>" class="clearfix">
<table class="table"><?php//Titulo de Suscrito"?>
 <tr>
  <th class="text-center" style="width: 2%;">Datos de Archivo.</th>
 </tr>
</table>

<table class="table"><?PHP//Nombre Suscrito"?>
 <tr>
  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Nombre de documento:</label>
    <p class="form-view"><?php echo remove_junk($results['name_mod']);?></p>
  </td>

  <td class="text-center" style="width: 10%;">
    <label for="data-4" class="control-label">Fecha de Ingreso:</label>
    <p class="form-view"><?php echo read_date($results['first_mov']);?></p>
  </td>
 </tr>
</table>

<table class="table">
  <tr>
    <td class="text-center" style="width: 10%;">
      <label for="data-13" class="control-label">Descripcion</label>
      <p class="form-view"><?php echo remove_junk($results['file_des']);?></p>
    </td>
  </tr>
</table>

<table class="table"><?php//Titulo de Familiar"?>
 <tr>
  <th class="text-center" style="width: 2%;">Asignacion.</th>
 </tr>
</table>

<Table class="table">
  <td class="text-center" style="width: 20%;">

  <?php if($results['file_dept_assign'] === '0'): ?>
    <label for="data-1">Asignar Departamento:</label>
  <?php endif ?>
  <?php if($results['file_dept_assign'] <> '0'): ?>
    <label for="data-1">Reasignar Departamento:</label>
  <?php endif ?>

    <select class="form-control" name="data-1" required>
    <option value="">Selecciona Depto</option>
    <?php  foreach ($all_depto as $dept): ?>
    <option value="<?php echo (int)$dept['id'] ?>"  <?php if($results['file_dept_assign'] === $dept['id']): echo "selected"; endif; ?>>
    <?php echo $dept['area_name'] ?></option>
    <?php endforeach; ?>
    </select>
  </td>
</Table>

<Table class="table">
  <td class="text-center" style="width: 20%;">
    <label for="data-2" class="control-label">Descripción de asignacion (Maximo 300 Caracteres): <span id="counted">Conteo</span></label>
    <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-2" placeholder="Sin datos." rows="2" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($results['file_des_assign']);?></textarea>
  </td>
</Table>



<Table class="table">
<tr>
  <td class="text-center" style="width: 40%;">
  </td>
  <td class="text-center" style="width: 5%;">
    <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
  </td>

  <?php if($results['file_dept_assign'] === '0'): ?>
    <td class="text-center" style="width: 5%;">
      <button type="submit" name="Δ-rev_data" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-triangle-bottom"></span>Asignar</button>
    </td>
  <?php endif ?>
  <?php if($results['file_dept_assign'] <> '0'): ?>
    <td class="text-center" style="width: 5%;">
      <button type="submit" name="Δ-rev_data" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-triangle-bottom"></span>Reasignar</button>
    </td>
  <?php endif ?>


</tr>
</Table>


          </form>
         </div>
        </div>
      </div>

<?php include_once('layouts/footer.php'); ?>
