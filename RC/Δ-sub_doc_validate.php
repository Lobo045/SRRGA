<?php
  $page_title = 'Validar';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  //$recent_doc = find_recent_product_added('4');
  $usermod      = $_SESSION["user_id"];

  $doc              = (int)$_GET['doc'];
  $docs_view        = docs_sub_table_view('d_sub_cont_doc',$doc);
  $results          = join_Δ_table_o_edit('D_cont_doc',(int)$_GET['data'],'1'); //Reviusar ya que este no cuenta con Type
  $id_major         = remove_junk(ucfirst($results['id']));
  $results_sub      = find_table_n_foreach('d_sub_cont_doc',(int)$_GET['doc']);
  $id_sub           = remove_junk(ucfirst($results_sub['id']));
  $id_pdf           = remove_junk(ucfirst($results_sub['pdf_id']));

  $user             = current_user();
  $useradd          = $_SESSION["user_id"];
  $us_name          = remove_junk(ucfirst($user['name'],$user['ap_pat'],$user['ap_mat']));
  $urank            = remove_junk(ucfirst($user['user_level']));
  $area             = remove_junk(ucfirst($user['user_dept']));
  $uaenc            = remove_junk(ucfirst($user['user_enc']));
  $results_insert   = data_Δ_incert((int)$_GET['data']);
  // $pdf_result        = Δ_table_sql($id_pdf);

  $id               = remove_junk($results['id']);
  $all_depto        = find_allactive('user_area');
  $data_id          = $_GET['data'];
  $useradd          = $_SESSION["user_id"];
  $userdata         = $_SESSION["user_id"];
  $area_visible  = remove_junk(ucfirst($user['user_dept']));
  $usposition       = remove_junk(ucfirst($user['user_carg']));
  $date             = make_date(); //Fecha
  $date_g           = date_full($date);
  $Month            = date('m');
  $Year             = date('Y');
  $doc_sub_reply    = find_by_id('D_cont_doc',(int)$_GET['data']);
  $data_4           = $doc_sub_reply['concept'];
  $data_5           = $doc_sub_reply['data_per'];
  $data_6           = $doc_sub_reply['data_name'];
  $data_7           = $doc_sub_reply['data_appat'];
  $data_8           = $doc_sub_reply['data_apmat'];
  $data_9           = $doc_sub_reply['data_position'];
  $data_11          = $doc_sub_reply['data_submitted'];
  $data_12          = $doc_sub_reply['no_ofi_dep'];
  $data_13          = $doc_sub_reply['mounth_doc'];
  $data_14          = $doc_sub_reply['year_doc'];
  $data_20          = $doc_sub_reply['data_service_n'];
  $data_21          = $doc_sub_reply['data_depen'];
  $data_4_NO        = $doc_sub_reply['no_ofi'];
  $select_type      = $doc_sub_reply['data_type'];
  $data_id_int      = $doc_sub_reply['data_id_int'];        //No Control
  $block_button     = count_block_rev_sub_data_Δ('d_sub_cont_doc',$id,$area,$useradd);

    $doc_delete     = find_by_id('d_sub_cont_doc',(int)$_GET['doc']);

    $id_pdf            = $doc_delete["pdf_id"];
  if($id_pdf != NULL){
    $pdf_result        = Δ_table_sql($doc_delete["pdf_id"]);
    $area1              = remove_junk(ucfirst($pdf_result[0]['area']));
      $select_type1       = remove_junk(ucfirst($pdf_result[0]['select_type']));
      $data_id_int       = remove_junk(ucfirst($pdf_result[0]['data_id_int']));
      $userposition_t    = remove_junk(ucfirst($pdf_result[0]['userposition_t']));
      $useradd_t         = remove_junk(ucfirst($pdf_result[0]['useradd_t']));
      $data_20           = remove_junk(ucfirst($pdf_result[0]['data_20']));
      $data_4_t          = remove_junk(ucfirst($pdf_result[0]['data_4_t']));
      $data_11_f         = remove_junk(ucfirst($pdf_result[0]['data_11_f']));
      $data_us_applicant = remove_junk(ucfirst($pdf_result[0]['data_us_applicant']));
      $NoOficioFinal     = remove_junk(ucfirst($pdf_result[0]['NoOficioFinal']));
      $redaccion         = remove_junk(ucfirst($pdf_result[0]['redaccion']));
      $date_mouth        = remove_junk(ucfirst($pdf_result[0]['date_mouth']));
      $date_year         = remove_junk(ucfirst($pdf_result[0]['date_year']));
      $data_9            = remove_junk(ucfirst($pdf_result[0]['data_9']));
      $date_ofi          = remove_junk(ucfirst($pdf_result[0]['date_ofi']));
      $file_type_rep     = remove_junk(ucfirst($results_sub['file_type_rep']));

      $sign                   = remove_junk(ucfirst($pdf_result[0]['sign']));
      $nombreImagen_1         = remove_junk(ucfirst($pdf_result[0]['foto1']));
      $nombreImagen_2         = remove_junk(ucfirst($pdf_result[0]['foto2']));
      $nombreImagen_3         = remove_junk(ucfirst($pdf_result[0]['foto3']));
      $nombreImagen_4         = remove_junk(ucfirst($pdf_result[0]['foto4']));
  }
?>

<?php 
if($results_sub['us_add'] <> $userdata)
{
  $session->msg('d','No es el Usuario que Publico.'); 
  redirect('Δ-control_sub_data_requests',false);
}
elseif($results_sub['doc_sol'] === '4')
{
  $session->msg('d','Ya que esta Publicada el Oficio.');
  redirect('Δ-control_sub_data_requests',false);
}
elseif($results_sub['doc_sol'] === '5')
{
  $session->msg('d','Ya que esta Publicada el Oficio.'); 
  redirect('Δ-control_sub_data_requests',false);
}

elseif($results_sub['visible'] === '1')
{
  $session->msg('d','Ya que esta Publicada el Oficio.'); 
  redirect('Δ-control_sub_data_requests',false);
}
elseif($results_sub ['file_dept_assign'] <> $area_visible){
  $session->msg('d','No pertenece al Area asignada.'); 
  redirect('Δ-control_sub_data_requests',false);
}

elseif ($results_sub['file_dept_assign'] === $area_visible){echo'';}
elseif ($results_sub['doc_sol'] === '2'){echo'';}
elseif ($results_sub['doc_sol'] === '6'){echo'';}
elseif ($results_sub['us_add'] === $userdata){echo'';}
?>


<?php
  if(isset($_POST['Δ-sub_doc_validate'])){
  $req_fields = array('data-2');
   validate_fields($req_fields);
  if(empty($errors)){
    $us_name        = remove_junk($user['name'], $user['ap_pat'],$user['ap_mat']);
    //$data_01      = remove_junk($db->escape($_POST['data-1']));
    $type_doc       = remove_junk($results['file_type_doc']);             // Subsidios / Oficios
    $depto_assig    = remove_junk($results_insert['file_dept_assign']);   //Depto Asignado
    $data_04        = NULL;         //No Oficio se deja NULL no se usa de momento
    $data_02        = remove_junk($db->escape($_POST['data-2']));
    $data_03        = remove_junk($results['id']);                        //Identificador
    $Month          = date('m');
    $Year           = date('Y');
    $new_name       = remove_junk($results_sub['file_name']);
    $dir            = remove_junk($results_sub['file_dir']);
    $name           = "$new_name";
    $visible_doc    = "1";
   

    $query  = "UPDATE d_sub_cont_doc SET";
    $query .=" id_sub='{$data_03}',file_des_rep='{$data_02}',doc_sol='4',us_add='{$usermod}',first_mov='{$date}',last_mov='{$date}',file_dept_assign='{$area_visible}',active='1',file_type_rep='4',visible='{$visible_doc}'";
    $query .=" WHERE id ='$id_sub'";
    $db->query($query);
    redirect('Δ-rev_sub_data?data='.$id_major, false);
    } 
    else{
    $session->msg("d", $errors);
    redirect('Δ-control_sub_data_requests',false);
  }
 }
?>

<!-- Codigo Revision Final 04/10/2018-->
<?php include_once('layouts/header.php'); ?>
<script>
  function habilitar1(value){
		if(value==true)
		{
			// habilitamos
			document.getElementById("ipadm").disabled=false;
		}else if(value==false){
			// deshabilitamos
			document.getElementById("ipadm").disabled=true;
		}
	}
</script>

<div class="panel-body"><div class="row"><div class="col-md-12">
    <?php echo display_msg($msg);?>
</div></div></div>

  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
        <strong><span class="glyphicon glyphicon-link"></span> <span>Vista Previa antes de firmar. <?php print_r($id_pdf) ?></span></strong>
        <div class="pull-right">
            <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </div>
      </div>
      <div class="panel-body">
      <table class="table"><?php//Titulo de Suscrito"?>
      <tr>
        <th class="text-center" style="width: 2%;">Datos de Archivo.</th>
      </tr>
      </table>

      <table class="table"><?PHP//Nombre Suscrito"?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Nombre de documento:</label>
          <p class="form-view"><?php echo remove_junk($results['name_mod']);?></p>
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">No. Oficio:</label>
          <p class="form-view"><?php echo remove_junk($NoOficioFinal);?></p>
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Fecha de Ingreso:</label>
          <p class="form-view"><?php echo read_date($results['first_mov']);?></p>
        </td>
      </tr>
      </table>

      <table class="table">
        <tr>
          <td class="text-center" style="width: 10%;">
            <label for="data-13" class="control-label">Descripcion</label>
            <p class="form-view"><?php echo remove_junk($results['file_des']);?></p>
          </td>
        </tr>
      </table>

      <table class="table"><?PHP//?>
      <tr>
        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Nombre de solicitante:</label>
          <p class="form-view"><?php echo remove_junk($results['data_per']);?> <?php echo remove_junk($results['data_name']);?> <?php echo remove_junk($results['data_appat']);?> <?php echo remove_junk($results['data_apmat']);?></p>
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Concepto:</label>
          <p class="form-view"><?php echo remove_junk($results['con_name']);?></p>
        </td>
      </tr>

        <table class="table"><?php//?>
          <tr>
            <th class="text-center" style="width: 2%;">Nota: El presente documento es una vista previa para revision, validando se autoriza y firma para su publicacion.</th>
          </tr>
        </table>

    <div class="panel-body">
       <?php if($id_pdf != NULL): ?>
        <div class="pdfhtml-view-div">
          <?php   
            include ('libs\generate\Δ-sub_helperViewB.php');
          ?>
        </div>
         <?php else: ?>
        <div class="pdf-view-div">
            <embed src= "<?php echo remove_junk($docs_view['file_dir']);?>/<?php echo remove_junk($docs_view['file_name']);?>">
        </div>
        <?php endif ?>
      </div>

<Table class="table">
  <tr>
      <td class="text-center" style="width: 60%;">
      </td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-info" href="Δ-generate_pdf_2?doc=<?php echo($doc) ?>"><span class="glyphicon-btn-xl glyphicon-download"></span>Descargar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <a href="Δ-delete_sub_doc?data=<?php echo $doc?>" class="btn btn-warning" title="Esta opcion es para Inhabilitar el oficio vista previa si es incorrecta la informacion" data-toggle="tooltip"><span class="glyphicon-btn-xl glyphicon-remove"></span>Inhabilitar</a>
      </td>
      <td class="text-center" style="width: 5%;">
      <button type="button" class="btn btn-accept" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-check"></span>Validar</a></button>
    </td>
  </tr>
</Table>
        
      </div>
  </div></div></div></div>


<?PHP//div Modal Entrega?>
<form method="post" action="Δ-sub_doc_validate?doc=<?php echo $id_sub?>&data=<?php echo $id_major?>" class="clearfix">
          <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
            <div class="modal-header">
              <h3 class="modal-title" id="ModalbuttonLabel">
              <strong><span class="glyphicon glyphicon-alert"></span> <span>Atencion!</span></strong>
              </h3>
              </div>
            <div class="modal-body">
            <div class="pull-right">
                <a class="btn btn-info" title="Para habilitar el boton de Validar y firmar, escriba una breve respuesta y habilite la casilla si esta correcta la informacion presentada." data-toggle="tooltip"><span class="glyphicon-btn-xl glyphicon-info-sign"></span>Ayuda</a>
              </div>
              <h4>Es correcta esta informacion?</h4>
              <p>El presente oficio sera firmado y publicado como respuesta para esta solicitud.</p>
        
              <table class="table"><?php//?>
                <tr>
                  <th class="text-center" style="width: 2%;">Respuesta Interna (La respuesta no aparecera en el Oficio).</th>
                </tr>
              </table>

              <Table class="table">
                <td class="text-center" style="width: 20%;">
                  <label for="data-2" class="control-label">Descripción de respuesta (Maximo 300 Caracteres): <span id="counted">Conteo</span></label>
                  <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-2" placeholder="Sin datos." rows="2" cols="120" maxlength="300" autocomplete="off" required></textarea>
                </td>
              </Table>

              <table class="table table-striped">
                <tr>
                  <td class="text-center" style="width: 5%;">
                    <label for="check" class="control-label">Si es correcta:</u></label>
                    <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="check" value='1'>
                  </td>
                </tr>
              </table>
            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-dismiss="modal" title="Favor de escribir una breve respuesta y habilitar la opcion ." data-toggle="tooltip"><span class="glyphicon-btn-xl glyphicon-remove-sign"></span>Cancelar</button>
              <button type="submit" name="Δ-sub_doc_validate" id="ipadm" disabled class="btn btn-accept"><span class="glyphicon-btn-xl  glyphicon-check"></span>Validar y Firmar</button>
            </div>

          </div></div></div></div>
</form>
<?php //Fin Modal ?>

<?php include_once('layouts/footer.php'); ?>
