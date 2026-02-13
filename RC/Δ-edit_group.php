<?php
  $page_title = 'Editar Grupo';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
?>


<?php
  $e_group = find_by_id('d_ofi_type',(int)$_GET['id']);
  if(!$e_group){
    $session->msg("d","Missing Group id.");
    redirect('group.php');
  }
?>
<?php
  if(isset($_POST['update_Δ'])){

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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['Back'])) {
    redirect('Δ-group.php',false);
  } else if (isset($_POST['Δ-edit_redaccion'])) {
    redirect('Δ-edit_redaccion?id='.(int)$e_group['id'],false);
  }
}
?>

<?php include_once('layouts/header.php'); ?>
<div class="login-page">
    <div class="text-center">
       <h3>Editar Grupo</h3>
     </div>
     <?php echo display_msg($msg); ?>
      <form method="post" action="Δ-edit_group.php?id=<?php echo (int)$e_group['id'];?>" class="clearfix">
        <div class="form-group">
              <label for="name" class="control-label">Nombre del grupo</label>
              <input type="name" class="form-control" name="group-name" value="<?php echo remove_junk(ucwords($e_group['ofi_name'])); ?>">
        </div>
        <div class="form-group">
              <label for="level" class="control-label">Nivel del grupo</label>
              <input type="name" class="form-control" name="group-level" value="<?php echo remove_junk(ucwords($e_group['ofi_num'])); ?>">
        </div>
        <div class="form-group">
          <label for="status">Estado</label>
              <select class="form-control" name="status">
                <option <?php if($e_group['ofi_status'] === '1') echo 'selected="selected"';?> value="1"> Activo </option>
                <option <?php if($e_group['ofi_status'] === '0') echo 'selected="selected"';?> value="0">Inactivo</option>
              </select>
        </div>
        <div class="form-group clearfix">
                <button type="submit" name="update_Δ" class="btn btn-info">Actualizar</button>
                <button name="Δ-edit_redaccion" class="btn btn-info">Redaccion</button>
                <button style="float:right" type="Back" value="Home" name="Back" class="btn btn-danger">Regresar</button>
        </div>
    </form>
</div>

<?php include_once('layouts/footer.php'); ?>
