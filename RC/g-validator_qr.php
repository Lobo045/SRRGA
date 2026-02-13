<?php defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Data';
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

<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>


<div class="row"><div  class="col-md-12">
<div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong>
      <span class="glyphicon-panel  glyphicon-modal-window"></span>
      <span>Validador QR</span>
    </strong>
    <div class="pull-right">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
    </div>
  </div>

  <div class="panel-body">
    <form method="post" action="X.php" class="clearfix">
      <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
        <table class="table" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
          <tr>
            <th class="text-center" style="width: 100%;">Ingrese el codigo de verificacion del Documento.</th>
          </tr>
          <tr>
            <td class="text-center" style="width: 50%;">
              <p><span id="counted"></span></p>
              <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" class="textarea" id="validator" placeholder="Ingrese codigo" maxlength="1000" rows="10" cols="60" autocomplete="off" required></textarea>
            </td>
          </tr>
        </Table>
      </Table>

      <table class="table">
        <tr>
          <tbody>
            <td class="text-center" style="width: 100%;">
            <div id="result-validator"></div>
            </td>
          </tbody>
        </td>
      </table>
    </form>
  </div>

</div>
</div></div>


<?php include_once('layouts/footer.php'); ?>
