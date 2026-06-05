<?php
  $page_title = 'Agregar No de Oficio';
  require_once('includes/load.php');
  $user             = current_user();
  $useradd          = $_SESSION["user_id"];
  $select_type      = $_GET['select'];
  $area             = remove_junk(ucfirst($user['user_dept']));
  $place            = remove_junk(ucfirst($user['pla_us']));
  $user_id            = remove_junk(ucfirst($user['id']));

?>
<?php
  if(isset($_POST['10-add_anot'])){

   $req_fields = array('name','status');
   validate_fields($req_fields);
    $name = $_POST['name'];
    $num = $_POST['status'];

   echo "<script>console.log('".$name."')</script>";
   echo "<script>console.log('".$num."')</script>";
   echo "<script>console.log('".$place."')</script>";

    $query  = "INSERT INTO name_doc_anot(name_doc, is_excent, pla_us, user_id) VALUES ('{$name}', '{$num}', $place, $user_id);"; 

    if($db->query($query)){
      //sucess
      $session->msg('s',"Se ha creado el Registro");
      redirect('10-control_reception_evo?select_type=3', false);
    } else {
      //failed
      $session->msg('d','No se pudo crear el registro');
      redirect('10-control_reception_evo?select_type=3', false);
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
              <input type="name" class="form-control" name="name" required>
        </div>
        <div class="form-group">
          <label for="status">Pagado o Excento</label>
            <select class="form-control" name="status">
              <option value="1">Pagado</option>
              <option value="0">Excento</option>
            </select>
        </div>
        <div class="form-group clearfix pull-right">
                <button type="submit" name="10-add_anot" class="btn btn-info"> Guardar </button>
                <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
    </form>
</div>

<?php include_once('layouts/footer.php'); ?>
