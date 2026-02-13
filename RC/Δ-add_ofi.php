<?php
  $page_title = 'Agregar No de Oficio';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
?>
<?php
  if(isset($_POST['add_Δ'])){

   $req_fields = array('ofi-name','ofi-numero');
   validate_fields($req_fields);

   if(find_by_groupName_Δ($_POST['ofi-name']) === false ){
     $session->msg('d','<b>Error!</b> El Oficio existe en la base de datos');
     redirect('Δ-add_ofi.php', false);
   }else if(find_by_groupLevel_Δ($_POST['ofi-numero']) === false) {
     $session->msg('d','<b>Error!</b> El Oficio existe en la base de datos');
     redirect('Δ-add_ofi.php', false);
   }
   if(empty($errors)){
           $name = strtoupper(remove_junk($db->escape($_POST['ofi-name'])));
          $num = strtoupper(remove_junk($db->escape($_POST['ofi-numero'])));
         $status = remove_junk($db->escape($_POST['status']));

        $query  = "INSERT INTO d_ofi_type (";
        $query .="ofi_name,ofi_num,ofi_status";
        $query .=") VALUES (";
        $query .=" '{$name}', '{$num}','{$status}'";
        $query .=")";
        if($db->query($query)){
          //sucess
          $session->msg('s',"El oficio se ha sido creado! ");
          redirect('Δ-add_ofi.php', false);
        } else {
          //failed
          $session->msg('d','Lamentablemente no se pudo crear el oficio!');
          redirect('Δ-add_ofi.php', false);
        }
   } else {
     $session->msg("d", $errors);
      redirect('Δ-add_ofi.php',false);
   }
 }
?>
<?php include_once('layouts/header.php'); ?>
<div class="login-page">
    <div class="text-center">
       <h3>Agregar Numero De Oficio</h3>
     </div>
     <?php echo display_msg($msg); ?>
      <form method="post" action="Δ-add_ofi.php" class="clearfix">
        <div class="form-group">
              <label for="name" class="control-label">Nombre de Oficio</label>
              <input type="name" class="form-control" name="ofi-name" required>
        </div>
        <div class="form-group">
              <label for="level" class="control-label">Numero de Oficio</label>
              <input type="name" class="form-control" name="ofi-numero" required>
        </div>
        <div class="form-group">
          <label for="status">Estado</label>
            <select class="form-control" name="status">
              <option value="1">Activo</option>
              <option value="0">Inactivo</option>
            </select>
        </div>
        <div class="form-group clearfix">
                <button type="submit" name="add_Δ" class="btn btn-info">Guardar</button>
                <a href="Δ-group" type="back" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>

        </div>
    </form>
</div>

<?php include_once('layouts/footer.php'); ?>
