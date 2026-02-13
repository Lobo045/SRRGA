<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Agregar Comentarios';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $all_tact = find_allactive('tip_act');
  $all_oact = find_allactive('tip_enc');
  $all_pact = find_allactivedesc('priority');
  $usadd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
?>

<?php
  if(isset($_POST['0-add_glossary'])){
  $req_fields = array('data-1','data-2');
  validate_fields($req_fields);
  
  if(empty($errors)){
     $data_1  = remove_junk($db->escape($_POST['data-1']));
     $data_2  = remove_junk($db->escape($_POST['data-2']));

     $date    = make_date();
     $query  = "xINSERT INTO glo_title,glo_escrit,glo_solu,us_add,first_mov,active (";
     $query .=" 0_glo_data";
     $query .=") VALUES (";
     $query .=" '{$data_1}','{$data_2}','1','{$usadd}','{$date}','1'";
     $query .=")";  
     if($db->query($query)){
       //$berry2 = log_solcom('Comentario',$date,$useradd);
       $session->msg('s',"Datos Posteados");
       redirect('0-add_glossary', false);
     } else {
       $session->msg('d',' Lo siento, no fue posible agregar.');
       redirect('0-add_glossary', false);
     }

   } else{
    $session->msg("d", $errors);
     redirect('x.php',false);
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
</div>

<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <strong><span class="glyphicon-panel glyphicon-th"></span><span>Datos para Postear.</span></strong>
      </div>
      <form method="post" action="0-add_glossary" class="clearfix">
        <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
          <table class="table">
            <td class="text-center">
            <label for="data-1">Titulo:</label>
            <input type="text" class="text-center form-control" name="data-1" placeholder="Titulo Glosario" minlength="3" maxlength="50" value="">
            </td>
          </Table>

          <table class="table">
            <tr>
            <th class="text-center" style="width: 100%;">Datos Completos.</th>
            </tr>
            <tr>
            <td class="text-center" style="width: 50%;">
              <p><span id="counted"></span></p>
              <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" class="textarea" name="data-2" placeholder="Datos Glosario" maxlength="400" rows="10" cols="60" autocomplete="on" required></textarea>
            </td>
            </tr>
          </Table>

          </Table>

          <Table>
            <tr>
            <td class="text-center" style="width: 40%;">
            </td>
            <td class="text-center" style="width: 5%;">
            <button class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</button>
            </td>
            <td class="text-center" style="width: 5%;">
            <button type="submit" name="0-add_glossary" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar</button>
            </td>
            </tr>
        </Table>
      </form>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
