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
  $id           = $doc;

  // $id             = remove_junk(ucfirst($doc_A[0]['id']));
  $ofi_asun       = remove_junk(ucfirst($doc_A[0]['ofi_asun']));
  $ofi_num     = remove_junk(ucfirst($doc_A[0]['ofi_num']));
  $ofi_per      = remove_junk(ucfirst($doc_A[0]['ofi_per']));
  $ofi_date      = remove_junk(ucfirst($doc_A[0]['ofi_date']));

  $ofi_reg       = remove_junk(ucfirst($doc_A[0]['ofi_reg']));
  $ofi_reg_mun        = remove_junk(ucfirst($doc_A[0]['ofi_reg_mun']));
  $ofi_pues        = remove_junk(ucfirst($doc_A[0]['ofi_pues']));
  $ofi_ver        = remove_junk(ucfirst($doc_A[0]['ofi_ver']));
  $ofi_ver_num       = remove_junk(ucfirst($doc_A[0]['ofi_ver_num']));
  $ofi_archUp           = remove_junk(ucfirst($doc_A[0]['ofi_archUp']));
  $file_path      = remove_junk(ucfirst($doc_A[0]['file_path']));
  $select_type      = remove_junk(ucfirst($doc_A[0]['select_type']));
  $ofi_ans      = remove_junk(ucfirst($doc_A[0]['ofi_ans']));
  $ofi_comment      = remove_junk(ucfirst($doc_A[0]['ofi_comment']));

  $all_uscap = find_us_oper('users');
    // Get a single random key
  $random_key = array_rand($all_uscap);
  // Use the key to get the value
  $random_value = $all_uscap[$random_key];    
?>

<?php
if(isset($_POST['ø-reply_doc_A'])){
  // $change = 1;
  // global $db;
  // $sql1   =" UPDATE va_doc";
  // $sql1  .=" SET ofi_ans = '{$change}', last_mov = current_timestamp()";
  // $sql1  .=" WHERE id = {$id};";
  // $db->query($sql1);
  $Day            = date('d');
  $Month          = date('m');
  $Year           = date('Y');
  
  global $db;
  $sql2  = "INSERT INTO va_doc_ans (id_user, id_doc, ofi_doc, data_day, data_month, data_year, last_mov)";
  $sql2 .= " VALUES ({$random_value[0]}, {$id}, {$id}, {$Day}, {$Month}, {$Year}, current_timestamp())";
  $db->query($sql2);

  $ant = get_top_ø();
  $ans = remove_junk(ucfirst($ant[0]['id']));

  $change = 2;
  global $db;
  $sql3   =" UPDATE va_doc";
  $sql3  .=" SET ofi_ans = '{$change}', id_atn = '{$ans}', last_mov = current_timestamp()";
  $sql3  .=" WHERE id = {$id};";
  $db->query($sql3);


  if($select_type === '0' ){
  // redirect('ø-control_data_requests',false);
  // redirect('mensaje?user_id=1&redirect=ø-control_data_requests&msj=2', false);
  redirect('mensaje?user_id='.$random_value[0].'&redirect=ø-control_data_requests&msj=2', false);
  }else{
  // redirect('ø-control_data_requests_admin',false);
  // redirect('mensaje?user_id=1&redirect=ø-control_data_requests_admin&msj=2', false);
  redirect('mensaje?user_id='.$random_value[0].'&redirect=ø-control_data_requests_admin&msj=2', false);
  }  
  }
?>

<?php include_once('layouts/header.php'); ?>

<style>
.post-it {
  background: #fff88f;           /* classic sticky note yellow */
  border: none;
  padding: 15px;
  width: 100%;
  /* font-family: "Comic Sans MS", "Segoe UI", sans-serif; */
  font-size: 14px;
  line-height: 1.4;
  color: #333;
  resize: none;                  /* prevent resizing */
  
  /* Make it look like a note */
  box-shadow: 3px 3px 8px rgba(0,0,0,0.2);
  transform: rotate(-.5deg);    /* slight tilt */
  
  /* Rough edge effect */
  border-radius: 2px;
}

/* Optional hover effect to look more "paper-like" */
.post-it:hover {
  box-shadow: 5px 5px 12px rgba(0,0,0,0.25);
}

.post-it::before {
  content: "";
  position: absolute;
  top: -10px;
  left: 20px;
  width: 60px;
  height: 20px;
  background: rgba(255,255,255,0.6);
  transform: rotate(-3deg);
  box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}
</style>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

<?php if($select_type === '0'): ?>
<form method="post" action="ø-reply_doc_A?id=<?php echo($id) ?>" enctype="multipart/form-data" class="clearfix">
  
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
      <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
    </table>

    <table class="table">
      
      <td class="text-center" style="width: 30%;">
        <label for="data-02" class="control-label">No. Oficio</label>
        <text type="text" class="form-control" name="data-02" placeholder="Ej. aa ####/####" title="No. Oficio" data-toggle="tooltip" maxlength="60" ><?php echo $ofi_num ?></text>
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-01" class="control-label">Asunto</label>
        <text type="text" class="form-control" name="data-01" placeholder="Ej. Apoyo a requerimento Judical" title="Asunto" data-toggle="tooltip" maxlength="60" ><?php echo $ofi_asun ?></text>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 30%;">
        <label for="data-06" class="control-label">Verificar:</label>
        <text type="text" class="form-control" name="data-06" placeholder="Ej. Matrimonio, Hijos, Etc." title="Asunto" data-toggle="tooltip" maxlength="60" ><?php echo $ofi_ver ?></text>
      </td>
      <td class="text-center" style="width: 5%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-03">Nombre de Persona:</label>
        <text onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-03" placeholder="(Si son varias personas se hace ponen todas aqui)" title="Nombre de la Persona" data-toggle="tooltip" maxlength="255" ><?php echo $ofi_per ?></text>
      </td>
      <td class="text-center" style="width: 5%;">
      </td>
      <td class="text-center" style="width: 30%;">
        <label for="data-04">Oficio remitido:</label>
        <text onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-04" placeholder="Oficio Remitido por..." title="Oficio Remitido por..." data-toggle="tooltip" maxlength="60" ><?php echo $ofi_reg ?></text>
      </td>
      <td class="text-center" style="width: 5%;"></td>

    <table class="table">
      <td class="text-center" style="width: 3%;"></td>

      <td class="text-center" style="width: 20%;">
      <label for="data-05" class="control-label">Puesto:</label>
        <text type="text" class="form-control" name="data-05" placeholder="Puesto de la persona que genera el oficio" title="Puesto" data-toggle="tooltip" maxlength="60" ><?php echo $ofi_pues ?></text>
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 20%;">
      <label for="data-07" class="control-label">Archivos Subidos:</label>
        <text type="text" class="form-control" name="data-07" placeholder="Ej. Dos actas de matrimonio" title="Puesto" data-toggle="tooltip" maxlength="60" ><?php echo $ofi_archUp ?></text>
      </td>
      <td class="text-center" style="width: 3%;"></td>

    </table>
    </table>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Documentos:</th></tr>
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
        <button type="submit" name="ø-reply_doc_A" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok"></span>Validar</button>
      </td>
    </table>
      </table>
  </div></div></div></div>
</form>
<?php elseif($select_type === '1'): ?>
<form method="post" action="ø-reply_doc_A?id=<?php echo($id) ?>" enctype="multipart/form-data" class="clearfix">
  
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
      <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
    </table>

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


  <?php if($ofi_ans === '9'): ?>
  <table class="table">
    <td class="text-center" style="width: 20%;"></td>
      <td>
        <div class="post-it text-center" type="text" rows="3" cols="130" maxlength="750" disabled>
          <h4> Razon por la que se Negó </h4>
        <?php echo $ofi_comment ?></div>
      </td>
    <td class="text-center" style="width: 20%;"></td>
  </table>

  <?php endif ?>

    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Documentos:</th></tr>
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
        <button type="submit" name="ø-reply_doc_A" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok"></span>Validar</button>
      </td>
    </table>
      </table>
  </div></div></div></div>
</form>
<?php elseif($select_type === '2'): ?>
<form method="post" action="ø-reply_doc_A?id=<?php echo($id) ?>" enctype="multipart/form-data" class="clearfix">
  
  <div class="row"><div class="col-md-12"><div class="panel panel-default">

      <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
    </table>

    <?php if($ofi_ans === '9'): ?>
  <table class="table">
    <td class="text-center" style="width: 20%;"></td>
      <td>
        <div class="post-it text-center" type="text" rows="3" cols="130" maxlength="750" disabled>
          <h4> Razon por la que se Negó </h4>
        <?php echo $ofi_comment ?></div>
      </td>
    <td class="text-center" style="width: 20%;"></td>
  </table>

  <?php endif ?>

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
      <tr><th class="text-center" style="width: 30%;">Documentos:</th></tr>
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
        <button type="submit" name="ø-reply_doc_A" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok"></span>Validar</button>
      </td>
    </table>
      </table>
  </div></div></div></div>
</form>
<?php elseif($select_type === '3'): ?>
<form method="post" action="ø-reply_doc_A?id=<?php echo($id) ?>" enctype="multipart/form-data" class="clearfix">
  
  <div class="row"><div class="col-md-12"><div class="panel panel-default">

  <?php if($ofi_ans === '9'): ?>
  <table class="table">
    <td class="text-center" style="width: 20%;"></td>
      <td>
        <div class="post-it text-center" type="text" rows="3" cols="130" maxlength="750" disabled>
          <h4> Razon por la que se Negó </h4>
        <?php echo $ofi_comment ?></div>
      </td>
    <td class="text-center" style="width: 20%;"></td>
  </table>

  <?php endif ?>


    
      <table class="table">
          <td class="text-center" style="width: 10%;"></td>

        <td class="text-center" style="width: 10%;">
        <label>Archivo Oficio En Revison:</label>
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
        <button type="submit" name="ø-reply_doc_A" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok"></span>Validar</button>
      </td>
    </table>
      </table>
  </div></div></div></div>
</form>

<?php endif ?>


<?php include_once('layouts/footer.php'); ?>