<?php
  $page_title = 'Agregar No de Oficio';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
?>
<?php
  if(isset($_POST['10-add_anot'])){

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

        $query  = "INSERT INTO name_doc_anot(name_docm, is_excent) VALUES ({$name}', '{$status}')";

        if($db->query($query)){
          //sucess
          $session->msg('s',"El oficio se ha sido creado! ");
          redirect('10-add_anot', false);
        } else {
          //failed
          $session->msg('d','Lamentablemente no se pudo crear el oficio!');
          redirect('10-add_anot', false);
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
       <h3>Agregar Nombre De Anotacion</h3>
    </div>
    <div class="text-center">
     </div>
     <?php echo display_msg($msg); ?>
      <form method="post" action="10-add_anot" class="clearfix">
        <div class="form-group">
              <label for="name" class="control-label"> Nombre de Anotacion Marginal </label>
              <input type="name" class="form-control" name="ofi-name" required>
        </div>
        <div class="form-group">
          <label for="status">Pagado o Excento</label>
            <select class="form-control" name="status">
              <option value="1">Pagado</option>
              <option value="0">Excento</option>
            </select>
        </div>
        <div class="form-group clearfix pull-right">
                <button type="submit" name="add_Δ" class="btn btn-info"> Guardar </button>
                <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
    </form>
</div>

<?php include_once('layouts/footer.php'); ?>
