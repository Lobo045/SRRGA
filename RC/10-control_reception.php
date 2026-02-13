<?php
  $page_title = 'Control Formatos (Oficialia)';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
  $user = current_user();
  $place = remove_junk(ucfirst($user['pla_us']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $usfix = remove_junk(ucfirst($user['id']));
  $config = find_by_id('user_conf',$usfix);
  $month = Date('20y-m');

  $alma2select = alm_1_select($user['pla_us'], 2);
  $alma1select = alm_1_select($user['pla_us'], 1);

  //Ultimo formato Unico 
  $ult_unic = lookuplast_format($user['pla_us'], 1);
  //Ultimo formato Homologado 
  $ult_homo = lookuplast_format($user['pla_us'], 2);
  //Rango usado (prinicpio/final)
  //Folios 
  $unic_info = search_keyFormat($user['pla_us'], 1);
  $homo_info = search_keyFormat($user['pla_us'], 2);

  $unic_total = total_keyFormat($user['pla_us'], 1);
  $homo_total = total_keyFormat($user['pla_us'], 2);

  $unic_mes = date_total($user['pla_us'], 1, $month);
  $homo_mes = date_total($user['pla_us'], 2, $month);



  $fecha = date('Y-m-d');
  $fecha_mod = date('d/m/Y g:i:s a',strtotime($now.'-0 day,-0 month,-0 Year,-5 hours'));
  $fecha_1 = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));

  $initialQuery = " SELECT a.id, f.fo_uni, a.fo_homo 
                  From formato_almacen a 
                  LEFT JOIN formato_almacen f ON f.fo_uni = a.fo_homo 
                  where f.fo_uni = a.fo_homo and a.lugar = {$place}";

  $results = $db->query($initialQuery);

  foreach ($results as $res) {
  $selector = $res['id'];

  $sql  = "UPDATE formato_almacen";
  $sql .=" SET registro = 3, precio = 113";  
  $sql .=" WHERE id = {$selector};";
  $db->query($sql);
  }

?>
<?php include_once('layouts/header.php'); ?>
  
<div class="row">
  <div>
  <?php echo display_msg($msg); ?>
  </div>
</div>


<?PHP//div Modal Nota?>
  <div class="modal fade" id="Modalnote" tabindex="-1" role="dialog" aria-labelledby="ModalnoteLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h3 class="modal-title" id="ModalnoteLabel">Anotacion 10-assign_forms</h3>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>1-Ajustes de declaraciones por parte de oficialias.</p>
          <p>2-Pendiente conexion completa con Usuarios.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
<?PHP//div Modal Nota?>

    <div class="panel-body">


<div class="row">
<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-dashboard"></span>
      <span>Numero de folios</span>
      </strong>
      <div class="pull-right">
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
        <!-- <a href="32-report_inhu" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-equalizer"></span>Reportes</a> -->
    </div>
    </div>
    <div class="panel-body">

    <table class="table">
      <tr>
        <th class="text-center" style="width: 2%;">Formato Unicos</th>
      </tr>
    </table>
    <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Ultimo ingresado</label>
          <p class="form-view"><?php print_r($ult_unic[0]['fo_homo']);?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios restantes</label>
          <p class="form-view"><?php print_r($unic_total[0]['total']);?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-5" class="control-label">Ingresos del Mes</label>
          <p class="form-view"><?php echo $unic_mes[0]['total'];?></p>
        </td>
      </tr>
    <table class="table">
      <tr>
        <td class="text-center" style="width: 15%;">
          <label for="data-4" class="control-label">Inicio de Numero Folio</label>
          <p class="form-view"><?php print_r($unic_info[0]['ra1_entr']);?></p>   
        </td>

        <td class="text-center" style="width: 3%;">
        </td>
        
        <td class="text-center" style="width: 15%;">
          <label for="data-5" class="control-label">Final de Numero Folio</label>
          <p class="form-view"><?php print_r($unic_info[0]['ra2_entr']);?></p>
        </td>
      </tr>
      </table>
    <table class="table">
      <tr>
      <td class="text-center" style="width: 3%;">
        </td>

        <td class="text-center" style="width: 15%;">
          <label for="data-4" class="control-label">Inicio de Numero Folio</label>
          <p class="form-view">
            <?php if($unic_total[0]['total'] === NULL or $unic_info[0]['ra2_entr'] === NULL): ?>
            <a href="10-add_key_format?select_type=1" class="btn btn-primary" name="10-add_key_format "><span class="glyphicon glyphicon-plus-sign"></span> Primer numero de Foilio </a>
            <?php endif ?>
            <a href="10-accept_format?select_type=1" class="btn btn-primary" name="10-add_registry "><span class="glyphicon glyphicon-plus-sign"></span> Aceptar folios </a>
          </p>   
        </td>

        <td class="text-center" style="width: 3%;">
        </td>
        
      </tr>
      </table>
    <table class="table">
      <tr>
        <th class="text-center" style="width: 2%;">Formato Homologado</th>
      </tr>
    </table>
    <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Ultimo ingresado</label>
          <p class="form-view"><?php print_r($ult_homo[0]['fo_homo'])?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Folios restantes</label>
          <p class="form-view"><?php print_r($homo_total[0]['total']);?></p>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-5" class="control-label">Ingresos del Mes</label>
          <p class="form-view"><?php echo $homo_mes[0]['total'];?></p>
        </td>
      </tr>
    <table class="table">
      <tr>
        <td class="text-center" style="width: 15%;">
          <label for="data-4" class="control-label">Inicio de Numero Folio</label>
          <p class="form-view"><?php print_r($homo_info[0]['ra1_entr']);?></p>   
        </td>

        <td class="text-center" style="width: 3%;">
        </td>
        
        <td class="text-center" style="width: 15%;">
          <label for="data-5" class="control-label">Final de Numero Folio</label>
          <p class="form-view"><?php print_r($homo_info[0]['ra2_entr']);?></p>
        </td>
      </tr>
      </table>
    <table class="table">
      <tr>
      <td class="text-center" style="width: 3%;">
        </td>

        <td class="text-center" style="width: 15%;">
          <label for="data-4" class="control-label">Inicio de Numero Folio</label>
          <p class="form-view">
            <?php if($homo_total[0]['total'] === NULL or $homo_info[0]['ra2_entr'] === NULL): ?>
            <a href="10-add_key_format?select_type=2" class="btn btn-primary" name="10-add_key_format "><span class="glyphicon glyphicon-plus-sign"></span> Primer numero de Foilio </a>
            <?php endif ?>
            <a href="10-accept_format?select_type=2" class="btn btn-primary" name="10-add_registry "><span class="glyphicon glyphicon-plus-sign"></span> Aceptar folios </a>
          </p>   
        </td>

        <td class="text-center" style="width: 3%;">
        </td>
        
      </tr>
      </table>

    </div>
  </div>
</div>
</div>

    <?php // Entrega para Formatos en Abiertas Usuario ?>
  <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingop clearfix">
        <strong>
            <span class="glyphicon-panel glyphicon-file"></span>
            <span>Recepción de Formatos Unicos</span>

          </strong>
         <div class="pull-right">
         <!-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#Modalnote"><img class="img-botton" src=".\libs\css\img\W\note.png">Nota</button> -->
          <a href="10-doc_ver?select_type=1" class="btn btn-primary" name="10-doc_ver?select_type=1"><span class="glyphicon glyphicon-list-alt"></span> Ver todo </a>
          <a href="10-edit_bank?select_type=1" class="btn btn-primary" name="10-edit_bank?select_type=1"><span class="glyphicon glyphicon-edit"></span> Datos bancarios</a>
          <a href="10-doc_add_many?select_type=1" class="btn btn-primary" name="10-add_registry "><span class="glyphicon glyphicon-plus-sign"></span> Agregar Varios </a>
          <a href="10-add_registry?select=1" class="btn btn-primary" name="10-add_registry "><span class="glyphicon glyphicon-plus-sign"></span> Agregar </a>

         </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
              <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">FECHA DE REGISTRO:</th>
                <th class="text-center" style="width: 10%;">Numero de folio:</th>
                <th class="text-center" style="width: 5%;">FORMATO ÚNICO:</th>
                <th class="text-center" style="width: 5%;">INSTITUCION BANCARIA:</th>
                <th class="text-center" style="width: 5%;">REFERENCIA DEPÓSITO:</th>
                <th class="text-center" style="width: 5%;">FECHA DE DEPOSITO:</th>
                <th class="text-center" style="width: 2%;">Editar:</th>


              </tr>
            </thead>
            <tbody>
              <?php foreach ($alma1select as $alm):
                if($alm['registro'] === '1'){
                  $con = 'FORMATO ÚNICO PAGADO';
                }elseif($alm['registro'] === '2'){
                  $con = 'FORMATO ÚNICO CANCELADO';
                }elseif($alm['registro'] === '3'){
                  $con = 'FORMATO ÚNICO EXCENTO';
                }
                ?>

              <tr>
                <td class="text-center"> <?php echo remove_junk($alm['id'])?></td>
                <td class="text-center"> <?php echo remove_junk($alm['date_reg']); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['fo_homo']); ?></td>
                <td class="text-center"> <?php echo remove_junk($con); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['banca'])?></td>
                <td class="text-center"> <?php echo remove_junk($alm['Ref_Banca']); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['date_dept']); ?></td>
                <td class="text-center" <?php //Funcion de Botones?>>
                  <a href="10-edit_registry?select=1&id=<?php echo (int)$alm['id'];?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                </td>
              </tr>
             <?php endforeach; ?>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  </div>

<?php // Entrega para Formatos en En Proceso Usuario ?>
<div class="row">
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-headingwarn clearfix">
  <strong>
    <span class="glyphicon-panel glyphicon-file"></span>Recepción de Formatos Homologado
  </strong>
  <div class="pull-right">
  <a href="10-doc_ver?select_type=2" class="btn btn-primary" name="10-doc_ver?select_type=2"><span class="glyphicon glyphicon-list-alt"></span> Ver todo </a>
  <!-- <a href="10-tarifario" class="btn btn-primary" name="10-tarifario "><span class="glyphicon glyphicon-list-alt"></span> Tarifario </a> -->
  <a href="10-doc_add_many?select_type=2" class="btn btn-primary" name="10-add_registry "><span class="glyphicon glyphicon-plus-sign"></span> Agregar Varios </a>

  <a href="10-add_registry?select=2" class="btn btn-primary" name="10-add_registry "><span class="glyphicon glyphicon-plus-sign"></span> Agregar </a>
  </div>
</div>

<div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
              <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Fecha de Registro:</th>
                <th class="text-center" style="width: 5%;">No. de Folio Homologado:</th>
                <th class="text-center" style="width: 5%;">Folio de Sistema:</th>
                <th class="text-center" style="width: 10%;">Tipo de Registro:</th>
                <th class="text-center" style="width: 5%;">Ingreso/Subsidio:</th>
                <th class="text-center" style="width: 5%;">Insitiución Bancaria:</th>
                <th class="text-center" style="width: 10%;">No. De Referencia Bancaria y/o Oficio:</th>
                <th class="text-center" style="width: 5%;">Fecha de Depócito:</th>
                <th class="text-center" style="width: 2%;">Editar:</th>
                              
              </tr>
            </thead>
            <tbody>
              <?php foreach ($alma2select as $alm):
                $nombre_doc = lookup_name_doc($alm['registro']);
                $precio = lookup_precio($alm['registro']);
                ?>
              <tr>
                <td class="text-center"> <?php echo remove_junk($alm['id'])?></td>
                <td class="text-center"> <?php echo remove_junk($alm['date_reg']); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['fo_homo']); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['fo_sis']); ?></td>
                <td class="text-center"> <?php print_r($nombre_doc[0][0]);?></td>
                <td class="text-center"> <?php print_r($precio[0][0]); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['banca']); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['Ref_Banca']); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['date_dept']); ?></td>
                <td class="text-center" <?php //Funcion de Botones?>>
                  <a href="10-edit_registry?select=2&id=<?php echo (int)$alm['id'];?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                </td>
              </tr>
             <?php endforeach; ?>
            </tbody>
          </table>
</div>
</div>
</div>
</div>  
  
<?php include_once('layouts/footer.php'); ?>
