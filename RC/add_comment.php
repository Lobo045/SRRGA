<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Comentarios';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $all_tact = find_allactive('tip_act');
  $all_oact = find_allactive('tip_enc');
  $all_pact = find_allactivedesc('priority');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
?>

<?php
  if(isset($_POST['add_comment'])){
  $req_fields = array('act-det');
   validate_fields($req_fields);
  
  if(empty($errors)){
     $p_det     = remove_junk($db->escape($_POST['act-det']));
     // 07102018 fin

     $date    = make_date();
     $query  = "INSERT INTO com_rep (";
     $query .=" rep_act,us_add,us_mod,first_mov,urank,us_are,tip_enc,prio_act,us_enc";
     $query .=") VALUES (";
     $query .=" '{$p_det}','{$useradd}','0','{$date}','{$urank}','{$area}','{$a_ori}','3','{$encus}'";
     $query .=")";  
     if($db->query($query)){
       $berry2 = log_solcom('Comentario',$date,$useradd);
       $session->msg('s',"Comentario Enviado");
       redirect('add_comment', false);
     } else {
       $session->msg('d',' Lo siento, registro falló.');
       redirect('add_comment', false);
     }

   } else{
    $session->msg("d", $errors);
     redirect('add_solitip.php',false);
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
  <div class="col-md-10">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>
          <img class="img-tittle" src=".\libs\css\img\B\comments.png">
            <span>Comentarios</span>
         </strong>
</div>


<form method="post" action="add_comment.php" class="clearfix">
<table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">


<table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
 <tr>
  <th class="text-center" style="width: 100%;">Este apartado es para comentar problemas con la aplicación o mejoramiento del mismo.</th>
 </tr>

<tr>
<td class="text-center" style="width: 50%;">
<p><span id="counted"></span></p>
<textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" class="textarea" name="act-det" placeholder="Escriba su Comentario o Problema" maxlength="400" rows="10" cols="60" autocomplete="off" required></textarea>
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
      <button type="submit" name="add_comment" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar</button>
  </td>

</tr>
</Table>

          </form>
         </div>
        </div>
      </div>

<!-- Codigo Revision Fin 04/10/2018-->

<?php include_once('layouts/footer.php'); ?>
