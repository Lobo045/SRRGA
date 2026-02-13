<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Vista';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  $data_id    = $_GET['data'];
  $id_decry   = spec_cha_d($data_id);

  page_require_level(9);
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $results = table_intern_d('32_pro_ord_inu_2',$id_decry);

function table_intern_d($table,$id_decry)
{
  global $db;
  $id_decry = (int)$id_decry;
  if(tableExists($table)){
    $sql = $db->query(
    "SELECT * FROM {$db->escape($table)} a
    WHERE (a.id='{$db->escape($id_decry)}' AND a.active='1') LIMIT 1");
    if($result = $db->fetch_assoc($sql))
    return $result;
    else
    return null;
  }
}
  $id_decry = remove_junk($results['id']);
?>

<?php include_once('layouts/header.php'); ?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-headingop clearfix">
    <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Vista</span></strong>
  </div>
    <table class="table">

  <table class="table"><?php//Titulo de Suscrito"?>
    <tr>
      <th class="text-center" style="width: 2%;">Datos Internos.</th>
    </tr>
  </table>

  <table class="table"><?PHP//Fecha entrega"?>
    <tr>
      <td class="text-center" style="width: 20%;"></td>
      <td class="text-center" style="width: 10%;">
        <label for="data-4" class="control-label">Ingreso:</label>
        <p class="form-view"><?php echo date_full($results['first_mov']);?></p>
      </td>
    </tr>
  </table>

  <table class="table"><?php//Titulo de Difunto"?>
    <tr>
      <th class="text-center" style="width: 2%;">Datos</th>
    </tr>
  </table>

  <table class="table"><?PHP//Nombre Difunto"?>
    <tr>
      <td class="text-center" style="width: 10%;">
        <label for="data-7" class="control-label">Nombre:</label>
        <p class="form-view"><?php echo remove_junk($results['pro_nom_dif']);?></p>
      </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-8" class="control-label">Apellido Paterno:</label>
        <p class="form-view"><?php echo remove_junk($results['pro_apepat_dif']);?></p>
      </td>
      <td class="text-center" style="width: 10%;">
        <label for="data-9" class="control-label">Apellido Materno:</label>
        <p class="form-view"><?php echo remove_junk($results['pro_apemat_dif']);?></p>
      </td>
    </tr>
  </table>

  <table class="table">
    <tr>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">No. Certificado:</label>
        <p class="form-view"><?php echo remove_junk($results['pro_cert']);?></p>
      </td>
      <?php if($vista === 'NO'): ?>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">Foja:</label>
        <p class="form-view"><?php echo remove_junk($results['pro_foja']);?></p>
      </td>
        <td class="text-center" style="width: 10%;">
        <label class="control-label">No. Acta:</label>
        <p class="form-view"><?php echo remove_junk($results['pro_nacta']);?></p>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">Sexo:</label>
        <?php if($results['pro_sex'] === '') echo"<p class='form-view'>N/A</p>"; ?>
        <?php if($results['pro_sex'] === '1') echo "<p class='form-view'>Hombre</p>"; ?>
        <?php if($results['pro_sex'] === '2') echo "<p class='form-view'>Mujer</p>"; ?>
      </td>
      <?php endif; ?>
    </tr>
  </table>

  <?php if($vista === 'NO'): ?>
  <table class="table">
    <tr>
    <td class="text-center" style="width: 10%;">
        <label class="control-label">Estado Civil:</label>
        <?php if($results['pro_ec'] === '') echo"<p class='form-view'>N/A</p>"; ?>
        <?php if($results['pro_ec'] === '1') echo "<p class='form-view'>Soltero/a</p>"; ?>
        <?php if($results['pro_ec'] === '2') echo "<p class='form-view'>Casado/a</p>"; ?>
        <?php if($results['pro_ec'] === '3') echo "<p class='form-view'>Divorciado/a</p>"; ?>
        <?php if($results['pro_ec'] === '4') echo "<p class='form-view'>Separado/a</p>"; ?>
        <?php if($results['pro_ec'] === '5') echo "<p class='form-view'>Viudo/a</p>"; ?>
        <?php if($results['pro_ec'] === '6') echo "<p class='form-view'>Concubinato</p>"; ?>
        <?php if($results['pro_ec'] === '7') echo "<p class='form-view'>Unión Libre</p>"; ?>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">Code:</label>
        <p class="form-view"><?php echo remove_junk($results['pro_code']);?></p>
      </td>
      <td class="text-center" style="width: 10%;">
        <label class="control-label">Exento:</label>
        <p class="form-view"><?php echo remove_junk($results['pro_algo']);?></p>
      </td>
    </tr>
  </table>
  <?php endif; ?>

  <table class="table">
    <tr>
      <td class="text-center" style="width: 10%;">
        <label for="data-7" class="control-label">Usuario Agrega:</label>
        <p class="form-view"><?php $user_act = find_table_n_foreach('users',$results['us_add']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></p>
      </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-8" class="control-label">Usuario que Captura:</label>
        <p class="form-view"><?php $user_act = find_table_n_foreach('users',$results['pro_us_attend']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></p>
      </td>
    </tr>
  </table>

  <Table class="table">
    <tr>
      <td class="text-center" style="width: 40%;">
      </td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
    </tr>
  </Table>
</div></div></div>

<?php include_once('layouts/footer.php'); ?>
