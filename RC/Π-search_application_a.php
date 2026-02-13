<?php
  $page_title = 'Busqueda';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
?>

<!-- Codigo Revision Final 04/10/2018-->
<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>


<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-format-neutral clearfix">
  <strong>
    <span class="glyphicon-panel glyphicon-search"></span>
    <span>Busqueda</span>
  </strong>
  </div>

<?php
  if(isset($_POST['validate'])){
    if(empty($errors)){
      $data_1    = encri_d_form(remove_junk($db->escape($_POST['data-1'])));
      if($data_1 === encri_d_form(NULL)){$data_1 = spec_cha_e('1');} else {$data_1 = spec_cha_e($data_1);}
      $data_2    = encri_d_form(remove_junk($db->escape($_POST['data-2'])));
      if($data_2 === encri_d_form(NULL)){$data_2 = spec_cha_e('1');} else {$data_2 = spec_cha_e($data_2);}
      $data_3    = encri_d_form(remove_junk($db->escape($_POST['data-3'])));
      if($data_3 === encri_d_form(NULL)){$data_3 = spec_cha_e('1');} else {$data_3 = spec_cha_e($data_3);}
      $data_4    = encri_d_form(remove_junk($db->escape($_POST['data-4'])));
      if($data_4 === encri_d_form(NULL)){$data_4 = spec_cha_e('1');} else {$data_4 = spec_cha_e($data_4);}
      $session->msg('s',' Busqueda realizada.');
      redirect('Π-search_application_b?F1='.$data_1.'&F2='.$data_2.'&F3='.$data_3.'&F4='.$data_4, false);
    } else{
      $session->msg('d',' Fallo la busqueda.');
      redirect('Π-search_application_a.php',false);
    }
  }
?>


<form method="post" action="Π-search_application_a" autocomplete="off">

<input hidden type="text" name="validate" value='1'>
<table class="table"><tr><th class="text-center" style="width: 30%;">Busqueda por el nombre de solicitante:</th></tr></table>
<table class="table">
  <td class="text-center" style="width: 15%;">
    <label for="data-4">No. Interno o No. Oficio:</label>
    <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-4" placeholder="Escriba aquí o deje en blanco" title="Ingrese el numero interno del sistema o el número de oficio." data-toggle="tooltip" maxlength="40" autocomplete="off">
  </td>
  <td class="text-center" style="width: 30%;">
    <label for="data-1">Nombre:</label>
    <input type="text" class="form-control" name="data-1" placeholder="Ingrese el Nombre" title="Nombre" data-toggle="tooltip" maxlength="40">
  </td>

  <td class="text-center" style="width: 30%;">
    <label for="data-2">Apellido Paterno:</label>
    <input type="text" class="form-control" name="data-2" placeholder="Ingrese Apellido Paterno o deje en blanco" title="Apellido M" data-toggle="tooltip" maxlength="40">
  </td>

  <td class="text-center" style="width: 30%;">
    <label for="data-3">Apellido Materno:</label>
    <input type="text" class="form-control" name="data-3" placeholder="Ingrese Apellido Materno o deje en blanco" title="Apellido P" data-toggle="tooltip" maxlength="40">
  </td>
</table> 


  <table class="table">
    <td class="text-center" style="width: 40%;">
    </td>
    <td class="text-center" style="width: 5%;">
    <a  href="Π-control_data_requests" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Bitacora</a>
    </td>

    <td class="text-center" style="width: 5%;">
      <button type="submit" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar</button>
    </td>
  </table>
</form>

</div>
</div>
</div>
</div>

<?php include_once('layouts/footer.php'); ?>
