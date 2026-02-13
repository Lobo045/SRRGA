<?php
  $page_title = 'Agregar Archivos';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $all_photo    = find_all('media');
  //$recent_doc = find_recent_product_added('4');
  $all_tip      = find_all('tip_enc');
  $usermod      = $_SESSION["user_id"];
  $doc          = (int)$_GET['id'];
  $sub          = $_GET['sub'];
  $docs_view    = docs_table_view_i('d_cont_doc',$doc);
  $user         = current_user();
  $prueba       = '2';

  $meses = ["","Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
  $doc          = (int)$_GET['data'];
  $doc_A     = find_by_id_ø($doc);

  $id             = remove_junk(ucfirst($doc_A[0]['id']));
  $data_day       = remove_junk(ucfirst($doc_A[0]['data_day']));
  $data_month     = remove_junk(ucfirst($doc_A[0]['data_month']));
  $monthName      = $meses[$data_month];
  $data_year      = remove_junk(ucfirst($doc_A[0]['data_year']));
  $ofi_asun       = remove_junk(ucfirst($doc_A[0]['ofi_asun']));
  $ofi_num     = remove_junk(ucfirst($doc_A[0]['ofi_num']));
  $ofi_per      = remove_junk(ucfirst($doc_A[0]['ofi_per']));
  $ofi_reg       = remove_junk(ucfirst($doc_A[0]['ofi_reg']));
  $ofi_reg_mun        = remove_junk(ucfirst($doc_A[0]['ofi_reg_mun']));
  $ofi_pues        = remove_junk(ucfirst($doc_A[0]['ofi_pues']));
  $ofi_ver        = remove_junk(ucfirst($doc_A[0]['ofi_ver']));
  $ofi_ver_num       = remove_junk(ucfirst($doc_A[0]['ofi_ver_num']));
  $ofi_archUp           = remove_junk(ucfirst($doc_A[0]['ofi_archUp']));
  $file_path      = remove_junk(ucfirst($doc_A[0]['file_path']));
  $id_atn         = remove_junk(ucfirst($doc_A[0]['id_atn']));
  $select_type    =remove_junk($doc_A[0]['select_type']);
  $ofi_date    =remove_junk($doc_A[0]['ofi_date']);


  $ofi_archUp         = remove_junk(ucfirst($doc_A[0]['ofi_archUp']));
  $ofi_ver            = remove_junk(ucfirst($doc_A[0]['ofi_ver']));
  $ofi_reg_mun        = remove_junk(ucfirst($doc_A[0]['ofi_reg_mun']));
  $ofi_ver_num       = remove_junk(ucfirst($doc_A[0]['ofi_ver_num']));
  $ofi_archUp           = remove_junk(ucfirst($doc_A[0]['ofi_archUp']));
  $file_path      = remove_junk(ucfirst($doc_A[0]['file_path']));

  $info_users     = search_informatica();

  $inhum           = find_by_id_ans_ø($id_atn);

  if($select_type === '1'){
  $info = "Oficios de Inhabilitar";
  }else if($select_type === '2'){
  $info = "Oficios de Habilitar";
  }else{
  $info = "Oficios de Revision";

  }
    
?>

<?php
if(isset($_POST['ø-reply_doc'])){
  $data_1 = remove_junk($db->escape($_POST['data-01'])); //Concepto
  $data_2 = remove_junk($db->escape($_POST['data-02'])); //Puesto del Particular

  $Day            = date('d');
  $Month          = date('m');
  $Year           = date('Y');
  
  global $db;
  $sql  = "INSERT INTO va_doc_ans (id_user, id_doc, ofi_doc, data_day, data_month, data_year, last_mov)";
  $sql .= " VALUES ({$data_1}, {$id}, {$data_2}, {$Day}, {$Month}, {$Year}, current_timestamp())";
  $db->query($sql);

  $ant = get_top_ø();
  $ans = remove_junk(ucfirst($ant[0]['id']));

  $change = 2;
  global $db;
  $sql1   =" UPDATE va_doc";
  $sql1  .=" SET ofi_ans = '{$change}', id_atn = '{$ans}'";
  $sql1  .=" WHERE id = {$id};";
  $db->query($sql1);

  redirect('ø-control_data_requests',false);
  }
?>

<?php include_once('layouts/header.php'); ?>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<?php if($select_type === '0'): ?>
<form method="post" action="ø-reply_doc?id=<?php echo($id) ?>" enctype="multipart/form-data" class="clearfix">
  <div class="row"><div class="col-md-12"><div class="panel panel-default">

  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading" style="text-align: center;">
        <strong></span><span>Datos de Oficio: Oficios de busqueda</span></strong>
        <div class="pull-right">
        </div>
      </div>

        <table class="table">
      
      <td class="text-center" style="width: 30%;">
        <label for="data-02" class="control-label">No. Oficio</label>
        <text type="text" class="form-control" name="data-02" placeholder="Ej. aa ####/####" title="No. Oficio" data-toggle="tooltip" maxlength="60" disabled><?php echo $ofi_num ?></text>
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-01" class="control-label">Asunto</label>
        <text type="text" class="form-control" name="data-01" placeholder="Ej. Apoyo a requerimento Judical" title="Asunto" data-toggle="tooltip" maxlength="60" disabled><?php echo $ofi_asun ?></text>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 30%;">
        <label for="data-06" class="control-label">Verificar:</label>
        <text type="text" class="form-control" name="data-06" placeholder="Ej. Matrimonio, Hijos, Etc." title="Asunto" data-toggle="tooltip" maxlength="60" disabled><?php echo $ofi_ver ?></text>
      </td>
      <td class="text-center" style="width: 5%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-03">Nombre de Persona:</label>
        <text onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-03" placeholder="(Si son varias personas se hace ponen todas aqui)" title="Nombre de la Persona" data-toggle="tooltip" maxlength="255" disabled><?php echo $ofi_per ?></text>
      </td>
      <td class="text-center" style="width: 5%;">
      </td>
      <td class="text-center" style="width: 30%;">
        <label for="data-04">Oficio remitido:</label>
        <text onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-04" placeholder="Oficio Remitido por..." title="Oficio Remitido por..." data-toggle="tooltip" maxlength="60" disabled><?php echo $ofi_reg ?></text>
      </td>
      <td class="text-center" style="width: 5%;"></td>

    <table class="table">
      <td class="text-center" style="width: 3%;"></td>

      <td class="text-center" style="width: 20%;">
      <label for="data-05" class="control-label">Puesto:</label>
        <text type="text" class="form-control" name="data-05" placeholder="Puesto de la persona que genera el oficio" title="Puesto" data-toggle="tooltip" maxlength="60" disabled><?php echo $ofi_pues ?></text>
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 20%;">
      <label for="data-07" class="control-label">Archivos Subidos:</label>
        <text type="text" class="form-control" name="data-07" placeholder="Ej. Dos actas de matrimonio" title="Puesto" data-toggle="tooltip" maxlength="60" disabled><?php echo $ofi_archUp ?></text>
      </td>
      <td class="text-center" style="width: 3%;"></td>

    </table>
    </table>
      <table class="table">

        <td class="text-center" style="width: 10%;"></td>

        <td class="text-center" style="width: 10%;">
        <label>Oficio JURIDICO:</label>
        <p class="form-view">
          <a href="ø-view_doc?data=<?php echo $id; ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>
        
        <td class="text-center" style="width: 10%;">
        <label>Archivos subidos:</label>
        <p class="form-view">
          <a href="ø-view_docB?data=<?php echo $id; ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>
        
        <td class="text-center" style="width: 10%;">
        <label>Oficio INFORMÁTICA:</label>
        <p class="form-view">
          <a href="ø-view_doc_done?data=<?php echo $doc;?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>
        
        

            <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <!-- <td class="text-center" style="width: 5%;">
        <button type="submit" name="ø-reply_doc" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-disk"></span>Guardar</button>
      </td> -->
    </table>
      </table>
  </div></div></div></div>
</form>
<?php elseif($select_type === '3'): ?>
<form method="post" action="ø-reply_doc?id=<?php echo($id) ?>" enctype="multipart/form-data" class="clearfix">
  <div class="row"><div class="col-md-12"><div class="panel panel-default">

  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading" style="text-align: center;">
        <strong></span><span>Datos de Oficio: <?php echo $info?> </span></strong>
        <div class="pull-right">
        </div>
      </div> 

    <table class="table"> </table>
      <table class="table">

        <td class="text-center" style="width: 10%;"></td>

        <td class="text-center" style="width: 10%;">
        <label>Oficio JURIDICO:</label>
        <p class="form-view">
          <a href="ø-view_doc?data=<?php echo $id; ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>
        
        
        <td class="text-center" style="width: 10%;">
        <label>Oficio INFORMÁTICA:</label>
        <p class="form-view">
          <a href="ø-view_doc_done?data=<?php echo $doc;?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>

        <td class="text-center" style="width: 10%;">
        <label>Habilitar:</label>
        <p class="form-view">
          <a href="ø-add_doc_admin_reused?select=1&pdf=<?php echo $doc ?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span></span> Solitictud de oficio: Cancelar</a>
          <a href="ø-add_doc_admin_reused?select=2&pdf=<?php echo $doc ?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Solitictud de oficio: Habilitar</a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>


            <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <!-- <td class="text-center" style="width: 5%;">
        <button type="submit" name="ø-reply_doc" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-disk"></span>Guardar</button>
      </td> -->
    </table>
      </table>
  </div></div></div></div>
</form>
<?php else: ?>
<form method="post" action="ø-reply_doc?id=<?php echo($id) ?>" enctype="multipart/form-data" class="clearfix">
  <div class="row"><div class="col-md-12"><div class="panel panel-default">

  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading" style="text-align: center;">
        <strong></span><span>Datos de Oficio: <?php echo $info?> </span></strong>
        <div class="pull-right">
        </div>
      </div> 

    <table class="table">
    <table class="table">
      <td class="text-center" style="width: 5%;">
        <label for="data-OfNum">Numero de oficio:</label>
        <text class="form-control text-center"><?php echo $ofi_num?></text>
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="data-Tipo">Tipo de Acta</label>
        <text class="form-control text-center"><?php echo $ofi_ver?></text>
      </td>

      <td class="text-center" style="width: 2%;">
        <label for="data-Tipo">Numero de Acta</label>
        <text class="form-control form-number text-center"><?php echo $ofi_ver_num?></text>
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-Day" class="control-label">Fecha:</label><br>
      <text class="form-control form-number text-center"><?php echo $ofi_date?></text>
      </td>
    </table> 

    <table class="table">
      <td class="text-center" style="width: 10%;">
      <label for="data-8">Oficialia: </label>
      <text class="form-control"><?php echo $ofi_reg?></text>
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="data-8">Municipio: </label>
      <text class="form-control"><?php echo $ofi_reg_mun?></text>
      </td>
    </table>
      <table class="table">

        <td class="text-center" style="width: 10%;"></td>

        <td class="text-center" style="width: 10%;">
        <label>Oficio JURIDICO:</label>
        <p class="form-view">
          <a href="ø-view_doc?data=<?php echo $id; ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>
        
        <td class="text-center" style="width: 10%;">
        <label>Archivos subidos:</label>
        <p class="form-view">
          <a href="ø-view_docB?data=<?php echo $id; ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>
        
        <td class="text-center" style="width: 10%;">
        <label>Oficio INFORMÁTICA:</label>
        <p class="form-view">
          <a href="ø-view_doc_done?data=<?php echo $doc;?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>

                <td class="text-center" style="width: 10%;">
        <label>Oficio ENCARGADO:</label>
        <p class="form-view">
          <a href="ø-view_doc_done2?data=<?php echo $inhum[0]['id'];?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>

            <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <!-- <td class="text-center" style="width: 5%;">
        <button type="submit" name="ø-reply_doc" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-disk"></span>Guardar</button>
      </td> -->
    </table>
      </table>
  </div></div></div></div>
</form>
<?php endif ?>

<?php include_once('layouts/footer.php'); ?>