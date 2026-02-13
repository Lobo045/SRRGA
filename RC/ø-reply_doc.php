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
  $doc          = (int)$_GET['id'];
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
  $select_type      = remove_junk(ucfirst($doc_A[0]['select_type']));



  $info_users     = search_informatica();


  $sql_NoOficio = ["","DT-PF-55/2025","DT-PF-56/2025","DT-PF-57/2025","DT-PF-58/2025","DT-PF-59/2025","DT-PF-60/2025"];
  if($results['no_ofi'] <= 6){
    if($results['data_year'] === '2026'){
      $temp = get_sub_nums(remove_junk($results['no_ofi'])); 
      $NoSubsidio = $temp[0]['ofi_num'];
    }else{
      $NoSubsidio = $sql_NoOficio[$results['no_ofi']];
    }
  }else{
    $NoSubsidio = $results['no_ofi'];
  }

?>

<?php
if(isset($_POST['ø-reply_doc?id='.$id])){
  $data_1 = remove_junk($db->escape($_POST['data-01'])); //Concepto
if (!empty($_POST['data-02'])) {
    $data_2 = "'" . remove_junk($db->escape($_POST['data-02'])) . "'";
} else {
    $data_2 = "NULL";
}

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

  if($select_type === 0 ){
  redirect('ø-control_data_requests',false);
  }else{
  redirect('ø-control_data_requests_admin',false);
  }  
  }
?>

<?php include_once('layouts/header.php'); ?>


<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<form method="post" action="ø-reply_doc?id=<?php echo($id) ?>" enctype="multipart/form-data" class="clearfix">


  <div class="row"><div class="col-md-12"><div class="panel panel-default">

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
    </table>

    <?php if($select_type === '0'): ?> 
<!-- // Busquedas -->
        <table class="table">
      
      <td class="text-center" style="width: 30%;">
        <label for="data-02" class="control-label">No. Oficio</label>
        <text type="text" class="form-control" name="data-02" placeholder="Ej. ####/####" title="No. Oficio" data-toggle="tooltip" maxlength="60" disabled><?php echo $ofi_num ?></text>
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

    <?php elseif($select_type === '2' || $select_type === '1'): ?> 
<!-- // Cancelacion y Habilitacion  -->
    <table class="table">
      <td class="text-center" style="width: 5%;">
        <label for="data-OfNum">Numero de oficio:</label>
        <text type="text" class="form-control text-center" name="data-OfNum" placeholder="No. Oficio" title="Cantidad de Subsidios solicitados." data-toggle="tooltip" disabled><?php echo $ofi_num ?></text>
      </td>

      <td class="text-center" style="width: 10%;">
        <label for="data-Tipo">Tipo de Acta</label>
        <text type="text" class="form-control text-center" name="data-Acta" placeholder="Ej. Acta de divorcio" title="Cantidad de Subsidios solicitados." data-toggle="tooltip" disabled><?php echo $ofi_ver ?></text>
      </td>

      <td class="text-center" style="width: 2%;">
        <label for="data-Tipo">Numero de Acta</label>
        <text type="text" class="form-control form-number text-center" name="data-Num" placeholder="Ej. #" title="Cantidad de Subsidios solicitados." data-toggle="tooltip" disabled><?php echo $ofi_ver_num ?></text>
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-Day" class="control-label">Fecha:</label><br>
        <text type="text" class="form-control form-number text-center" name="data-Num" placeholder="Ej. #" title="Cantidad de Subsidios solicitados." data-toggle="tooltip" disabled><?php echo $ofi_date ?></text>
      </td>
    </table> 

    <table class="table">
      <td class="text-center" style="width: 10%;">
      <label for="data-8">Oficialia: </label>
      <text type="text" class="form-control" name="data-Ofic" placeholder="Ej. Oficialía Segunda del Registro Civil" disabled><?php echo $ofi_reg ?></text>
      </td>
      <td class="text-center" style="width: 10%;">
      <label for="data-8">Municipio: </label>
      <text type="text" class="form-control" name="data-muni" placeholder="Ej. General Escobedo" disabled><?php echo $ofi_reg_mun ?></text>
      </td>
    </table>
    </table>

    <?php endif ?>



    <table class="table">
      <td class="text-center" style="width: 30%;">
        <label for="data-01" class="control-label">Asignar a:</label>
        <select class="form-control" id="data-u-1" name="data-01" placeholder="Seleccionar" title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required>
        <option value="">[Seleccionar]</option>
        <?php foreach ($info_users as $user):?>        
        <option value="<?php echo $user['id'] ?>"><?php print_r($user['name']) ?></option>
        <?php endforeach ?>
        </select>
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-02" class="control-label">Numero de Oficio</label>
        <input type="text" class="form-control" name="data-02" placeholder="No. Oficio" title="No. Oficio" data-toggle="tooltip" maxlength="60">
      </td>
    </table>
      <table class="table">
        <td class="text-center" style="width: 10%;"></td>
        
        <td class="text-center" style="width: 10%;">
        <label>Archivo Oficio Uno:</label>
        <p class="form-view">
          <a href="ø-view_doc?data=<?php echo $id; ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>
        <td class="text-center" style="width: 10%;"></td>
        
        <td class="text-center" style="width: 10%;">
        <label>Archivo Oficio Dos:</label>
        <p class="form-view">
          <a href="ø-view_docB?data=<?php echo $id; ?>"><span class="glyphicon-table-xl glyphicon-folder-open" title="Ver Oficio de Solicitud" data-toggle="tooltip"></span></a>
        </p>
        </td>
        <td class="text-center" style="width: 10%;"></td>


    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="ø-reply_doc?id=<?php echo($id) ?>" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-disk"></span>Guardar</button>
      </td>
    </table>
      </table>
  </div></div></div></div>

</form>


<?php include_once('layouts/footer.php'); ?>