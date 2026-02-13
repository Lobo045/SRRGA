<?php
  $page_title = 'Informacion de Contacto';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  // Checkin What level user has permission to view this page
  page_require_level(3);
// ?>

<?php
  $contact = find_by_id('places',(int)$_GET['id']);
  $all_munact = find_allactive('municipality');
  $all_user = find_allOrdus('users');
?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-map-marker"></span><span>Datos de Contacto</span></strong>
    <div class="pull-right"><a class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a></div>
  </div>

  <form method="post" action="edit_contact?id=<?php echo (int)$contact['id'] ?>">
  <table style="width: 100%;">
    <td class="text-center" style="width: 20%;">
      <h2> <?php echo remove_junk($contact['place']);?></h2>
    </td>
  </table>

  <table class="table">
    <td class="text-center" style="width: 20%;">
      <label for="Contacto">Contacto:</label>
      <input disabled type="text" class="form-control" name="contact-x" placeholder="Sin Contacto" value="<?php echo remove_junk($contact['pla_tel_conta']);?>">
    </td>
    <td class="text-center" style="width: 20%;">
      <label for="Tel Ofi">Numero de Oficialia:</label>
      <input disabled type="text" class="form-control" name="contact-tel" placeholder="Sin Telefono" value="<?php echo remove_junk($contact['pla_tel']);?>">
    </td>
  </table>

  <table class="table">
    <td class="text-center" style="width: 90%;">
      <label for="Contacto">Ubicacion:</label>
      <textarea disabled cols="130" maxlength="300" autocomplete="off" name="contact-ubi" placeholder="Sin Ubicacion"><?php echo remove_junk($contact['pla_dir']);?></textarea>
    </td>
  </table>

  <table class="table">
    <td class="text-center" style="width: 20%;">
      <label for="Contacto">Contacto Auxiliar:</label>
      <input disabled type="text" class="form-control" name="contact-concel" placeholder="Sin Contacto" value="<?php echo remove_junk($contact['pla_cel_conta']);?>">
    </td>
    <td class="text-center" style="width: 20%;">
      <label for="No. Celular">Numero Celular:</label>
      <input disabled type="text" class="form-control" name="contact-cel" placeholder="Sin Celular" value="<?php echo remove_junk($contact['pla_cel']);?>">
    </td>
  </table>

  <table class="table">
    <td class="text-center" style="width: 20%;">
      <label for="Contacto">Contacto Titular:</label>
      <input disabled type="text" class="form-control" name="contact-concel2" placeholder="Sin Contacto" value="<?php echo remove_junk($contact['pla_cel_conta_2']);?>">
    </td>

    <td class="text-center" style="width: 20%;">
      <label for="No. Celular">Numero Celular:</label>
      <input disabled type="text" class="form-control" name="contact-cel2" placeholder="Sin Celular" value="<?php echo remove_junk($contact['pla_cel_2']);?>">
    </td>
  </table>

  <table class="table">
    <td class="text-center" style="width: 20%;">
      <label for="Correo">Correo Oficialia:</label>
      <input disabled type="text" class="form-control" name="mail-ofi" placeholder="Sin Correo" value="<?php echo remove_junk($contact['pla_mail']);?>">
    </td>

    <td class="text-center" style="width: 20%;">
      <label for="Correo">Correo Titular:</label>
      <input disabled type="text" class="form-control" name="mail-titular" placeholder="Sin Correo" value="<?php echo remove_junk($contact['pla_mailofi']);?>">
    </td>
  </table>

  <Table class="table">
    <tr>
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" onclick="window.history.go(-1); return false;"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
      </td>
    </tr>
  </Table>
  </form>

</div>
</div>
</div>

<?php include_once('layouts/footer.php'); ?>
