<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $all_photo    = find_all('media');
  //$recent_doc = find_recent_product_added('4');
  $all_tip      = find_all('tip_enc');
  $usermod      = $_SESSION["user_id"];
  $doc          = (int)$_GET['id'];
  // $sub          = $_GET['sub'];
  // $docs_view    = docs_sub_table_view('d_sub_cont_doc',$doc);
  $tipoUs = (int)$_GET['tipoUs']
?>

<?php
  if(isset($_POST['Δ-edit_redaccion'])){

   $req_fields = array('group-name','group-level');
   validate_fields($req_fields);
   if(empty($errors)){
           $name = strtoupper(remove_junk($db->escape($_POST['group-name'])));
          $level = strtoupper(remove_junk($db->escape($_POST['group-level'])));
         $status = remove_junk($db->escape($_POST['status']));

        $query  = "UPDATE d_ofi_type SET ";
        $query .= "ofi_name='{$name}',ofi_num='{$level}',ofi_status='{$status}'";
        $query .= "WHERE ID='{$db->escape($e_group['id'])}'";
        $result = $db->query($query);
         if($result && $db->affected_rows() === 1){
          //sucess
          $session->msg('s',"Grupo se ha actualizado! ");
          redirect('Δ-edit_group.php?id='.(int)$e_group['id'], false);
        } else {
          //failed
          $session->msg('d','Lamentablemente no se ha actualizado el grupo!');
          redirect('Δ-edit_group.php?id='.(int)$e_group['id'], false);
        }
   } else {
     $session->msg("d", $errors);
    redirect('Δ-edit_group.php?id='.(int)$e_group['id'], false);
   }
 }
?>

<?php
?>

<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
        <strong><span class="glyphicon glyphicon-link"></span><span>Visor de Documentos</span></strong>
        <div class="pull-right">
            <a class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
        </div>
      </div>
      <div class="panel-body">
    <table class="table">
      <td class="text-center" style="width: 10%; padding-left: 3%;">
            <label for="data-6">Titulo del Documento</label>
        <input type="text" class="form-control" name="data-6" placeholder="Titulo:" required>
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="data-3">Tipo de Usuario:</label>
        <select class="form-control" name="tipoUs" placeholder="Seleccionar" max="200" onchange="history.go(0);" required>
          <option value="1">Jurídico</option>
          <option value="2">Coordinación de Oficialias</option>
          <option value="3">Atención al Usuario</option>

        </select>
      </td>
      <td class="text-center" style="width: 20%;"></td>
    </table>

        <div></div>
        <div contenteditable="true" style="background: white;" class="pdf-view-div">
          <?php print_r($tipoUs)?>
          <?php if($tipoUs === 1): ?>
            <iframe src="doc.html" style="width:100%; height:100vh; border:small;"></iframe>
            <?php endif; ?>
          </div>
      <button style=" margin-right: 5%; float: right;" type="submit" name="submit" class="btn btn-info "><i class="glyphicon glyphicon-ok"></i>   Agregar</button>
      </div>
  </div></div></div></div> 
  


<?php include_once('layouts/footer.php'); ?>
