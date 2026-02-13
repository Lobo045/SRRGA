<?php
  $page_title = 'Solicitud a Archivo';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Ψ-a-data.php');
  page_require_level(9);

  $data_id   = $_GET['data'];
  $id_decry  = spec_cha_d($data_id);

  $data_b     = $_GET['datab'];
  $id_s_d  = spec_cha_d($data_b);

  $user = current_user();
  
  $app_data  = Ψ_find_by_id('p_archive',$id_s_d);

?>

<?php
  $user     = current_user();
  $useradd  = $_SESSION["user_id"];
  $usarea   = remove_junk(ucfirst($user['user_dept']));
  $d_tenc   = $app_data['tip_enc'];
  $f_tenc   = find_tabla_id('tip_enc',$d_tenc); 

  $d_tact   = $app_data['tip_act'];
  $f_tact   = find_tabla_id('tip_act',$d_tact); 

  $d_acto   = $app_data['tip_acto'];
  $f_acto   = find_tabla_id('tip_acto',$d_acto); 

  $d_prio   = $app_data['prio_act'];
  $f_prio   = find_tabla_id('priority',$d_prio); 

  $d_munic  = $app_data['mun_act'];
  $f_munic  = find_tabla_id('municipality',$d_munic); 

  $d_stat = $app_data['solu_act'];
  $f_stat = find_tabla_id('status_sol',$d_stat); 
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $usname = remove_junk(ucfirst($app_data['us_add']));
  $see_users = find_nameuser($usname);
  $usname2 = remove_junk(ucfirst($app_data['us_atend']));
  $see_users2 = find_nameuser($usname2);
  $usname4 = remove_junk(ucfirst($app_data['us_mod']));
  $see_users4 = find_nameuser($usname3);
  $all_eact = find_allactive('status_sol');



  $app_view = Ψ_join_table($id_s_d);
?>

<?php
  if(!$app_data){
  $session->msg("d","No se encuentran los datos.");
  redirect('solicitud');
  }
?>

<?php
  if(isset($_POST['Ψ-data_cancel'])){
    $req_fields = array('check','data-01');
    validate_fields($req_fields);
    if(empty($errors)){
      $check          = remove_junk($db->escape($_POST['check']));
      $data_01        = remove_junk($db->escape($_POST['data-01']));
      $date           = make_date();
      $query          = "UPDATE p_archive SET";
      $query         .=" a_us_disable='{$useradd}',a_fech_disable='{$date}',a_check_disable='{$check}',active='1',a_req_disabled='{$data_01}',a_solu_req='5'";
      $query         .=" WHERE id ='{$id_s_d}' AND active='1' AND a_solu_req IN ('1','6')";
      $result         = $db->query($query);
      $result = $db->query($query);
      if($result && $db->affected_rows() === 1){//$berry2 = log_atend($a_id,$act_tip,$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
        $session->msg('s',"Documentación Cancelada.");
        redirect('Ψ-data_application?data='.$data_id, true);
      } else {
        $session->msg('d','La solicitud no puede ser cancelada está en proceso.');
        redirect('Ψ-data_application?data='.$data_id, false);
      }
      } else{
        $session->msg("d", $errors);
        redirect('Ψ-data_application?data='.$data_id, false);
    }
  }
  ?>

<script>
	function habilitar1(value)
	{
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

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<form method="post" action="Ψ-data_cancel?data=<?php echo $data_id?>&datab=<?php echo $data_b?>">
<div class="row"><div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-format-neutral">
        <strong><span class="glyphicon-panel glyphicon-inbox"></span><span>Solicitud de Libro o copias Certificadas</span></strong>
          <div class="pull-right"><?PHP//class="pull-right"?>
            <a href="Ψ-data_application?data=<?php echo $data_b;?>" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
            <a href="report_solENVIMP.php?id=<?php echo (int)$app_data['id'];?>" type="submit" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span>Imprimir</a>
          </div>                  <?PHP//class="pull-right"?>
      </div>

      <div class="panel-body">
        <form class="clearfix">
          <!-- Nombre Completo de la Persona Inicio-->
          <table class="table">
            <tr>
              <th class="text-center" style="width: 100%;">Información Interna:</th></tr>
            </tr>
          </table>

          <table class="table">
            <?php foreach ($f_stat as $stat): ?>
            <td class="text-center" style="width: 20%;">
              <label class="control-label text-center">Estado:</label>
              <p class="form-view"><?php echo remove_junk($stat['name_tipo']);?></p>
            </td>
            <?php endforeach; ?>

            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Cadena:</label>
              <p class="form-view" style="color: 	#B22222"><?php if (empty(ucfirst($app_data['cad_act']))) echo 'Sin Cadena'; elseif(remove_junk(ucfirst($app_data['us_atend'])) <> '0') echo remove_junk($app_data['cad_act']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label">Ingresado por:</label>
              <?php foreach ($see_users as $see_user): ?>
                <p class="form-view"><?php echo remove_junk($see_user['name']);?> <?php echo remove_junk($see_user['ap_pat']);?></p>
              <?php endforeach; ?>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Ingresado el Día:</label>
              <p class="form-view"><?php echo read_date($app_data['first_mov']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
              <label for="fech-sol" class="control-label">Atendio:</label>
              <?php foreach ($see_users2 as $see_user2): ?>
                <p class="form-view"><?php if (remove_junk(ucfirst($results['us_atend'])) === '0') echo 'No Atendido'; elseif(remove_junk(ucfirst($results['us_atend'])) <> '0') echo remove_junk($see_user2['name']);?></p>
              <?php endforeach; ?>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Atendido el Dia:</label>
              <p class="form-view"><?php if (empty(ucfirst($app_data['us_atend']))) echo 'No Atendido'; elseif(remove_junk(ucfirst($app_data['us_atend'])) <> '0') echo read_date($app_data['fech_atend']);?></p>
            </td>
          </table>

          <table class="table">
            <tr>
              <th class="text-center" style="width: 100%;">Información del Acta:</th></tr>
            </tr>
          </table>

          <!-- Tipo Acta, Nombre, Apellido Paterno, Apellido Materno,Acta,Fecha de Registro,Año de Registro,Oficialia,Municipio,Detalles, EXTRAS: USUARIO, Relacion, Folio-->
          <table class="table">
            <?php foreach ($f_tenc as $tenc): ?>
            <td class="text-center" style="width: 20%;">
              <label class="control-label text-center">Origen:</label>
              <p class="form-view"><?php echo remove_junk($tenc['name_tip']);?></p>
            </td>
            <?php endforeach; ?>

            <?php foreach ($f_tact as $tact): ?>
            <td class="text-center" style="width: 20%;">
              <label class="control-label text-center">Tipo de Acta:</label>
              <p class="form-view"><?php echo remove_junk($tact['act_name']);?></p>
            </td>
            <?php endforeach; ?>

            <?php foreach ($f_acto as $acto): ?>
            <td class="text-center" style="width: 25%;">
              <label class="control-label text-center">Tipo de Acto:</label>
              <p class="form-view"><?php echo remove_junk($acto['tip_toname']);?></p>
            </td>
            <?php endforeach; ?>

            <?php foreach ($f_prio as $prio): ?>
            <td class="text-center" style="width: 20%;">
              <label class="control-label text-center">Prioridad:</label>
              <p class="form-view"><?php echo remove_junk($prio['prio_name']);?></p>
            </td>
            <?php endforeach; ?>
          </table>

          <?php if($app_data['tip_act'] === '1'): //Mostrar Nombres si es de Nacimiento?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Nombre de registrado</label>
            <p class="form-view"><?php echo remove_junk($app_data['nom_reg']);?> <?php echo remove_junk($app_data['apepat_reg']);?> <?php echo remove_junk($app_data['apemat_reg']);?></p>
            </td>

            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Fecha de Nacimiento</label>
              <p class="form-view"><?php echo read_dateofftime($app_data['fechnac_reg']);?></p>
            </td>
            </tr>
          </table>

          <?php elseif($app_data['tip_act'] === '2'): //Mostrar Nombres si es de Defuncion?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Nombre del Fallecido/a</label>
            <p class="form-view"><?php echo remove_junk($app_data['nom_reg']);?> <?php echo remove_junk($app_data['apepat_reg']);?> <?php echo remove_junk($app_data['apemat_reg']);?></p>
            </td>
            </tr>
          </table>

          <?php elseif($app_data['tip_act'] === '3'): //Mostrar Nombres si es de Matrimonio?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Cónyuge 1:</label>
            <p class="form-view"><?php echo remove_junk($app_data['nom_reg']);?> <?php echo remove_junk($app_data['apepat_reg']);?> <?php echo remove_junk($app_data['apemat_reg']);?></p>
            </td>

            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Cónyuge 2:</label>
            <p class="form-view"><?php echo remove_junk($app_data['nom_reg2']);?> <?php echo remove_junk($app_data['apepat_reg2']);?> <?php echo remove_junk($app_data['apemat_reg2']);?></p>
            </td>
            </tr>
          </table>

          <?php elseif($app_data['tip_act'] === '4'): //Mostrar Nombres si es de Divorcio?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Divorciante 1:</label>
            <p class="form-view"><?php echo remove_junk($app_data['nom_reg']);?> <?php echo remove_junk($app_data['apepat_reg']);?> <?php echo remove_junk($app_data['apemat_reg']);?></p>
            </td>

            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Divorciante 2:</label>
            <p class="form-view"><?php echo remove_junk($app_data['nom_reg2']);?> <?php echo remove_junk($app_data['apepat_reg2']);?> <?php echo remove_junk($app_data['apemat_reg2']);?></p>
            </td>
            </tr>
          </table>

          <?php elseif($app_data['tip_act'] === '5'): ?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Nombre de registrado</label>
            <p class="form-view"><?php echo remove_junk($app_data['nom_reg']);?> <?php echo remove_junk($app_data['apepat_reg']);?> <?php echo remove_junk($app_data['apemat_reg']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Fecha de Nacimiento</label>
            <p class="form-view"><?php echo read_dateofftime($app_data['fechnac_reg']);?></p>
            </td>
            </tr>
          </table>

          <?php elseif($app_data['tip_act'] === '6'): ?>
          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Nombre de registrado</label>
            <p class="form-view"><?php echo remove_junk($app_data['nom_reg']);?> <?php echo remove_junk($app_data['apepat_reg']);?> <?php echo remove_junk($app_data['apemat_reg']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">Fecha de Nacimiento</label>
            <p class="form-view"><?php echo read_dateofftime($app_data['fechnac_reg']);?></p>
            </td>
            </tr>
          </table>
          <?php endif;?>

          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">No Acta</label>
              <p class="form-view"><?php echo remove_junk($app_data['no_act']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Libro de Acta</label>
              <p class="form-view"><?php echo remove_junk($app_data['lib_act']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Fecha de Registro</label>
              <p class="form-view"><?php echo read_dateofftime($app_data['fechreg_act']);?></p>
            </td>
            </tr>
          </table>

          <table class="table">
            <tr>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Año:</label>
              <p class="form-view"><?php echo remove_junk($app_data['anreg_act']);?></p>
            </td>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Oficialía:</label>
              <p class="form-view"><?php echo remove_junk($app_data['ofi_act']);?></p>
            </td>

            <?php foreach ($f_munic as $munic): ?>
            <td class="text-center" style="width: 10%;">
              <label class="control-label text-center">Municipio:</label>
              <p class="form-view"><?php echo remove_junk($munic['name']);?></p>
            </td>
            <?php endforeach; ?>

            <td class="text-center" style="width: 10%;">
            <label class="control-label text-center">CURP:</label>
            <p class="form-view"><?php echo remove_junk($app_data['curp_act']);?></p>
            </td>
            </tr>
          </table>

          <table class="table">
            <tr><th class="text-center" style="width: 30%;">Detalle de Solicitud</th></tr>
            <tr>
            <td class="text-center">
            <p class="form-view"><?php echo remove_junk($app_data['rep_act']);?></p>
            </td>
            </tr>
          </table>

          <table class="table">
            <td class="text-center">
            <div class="pull-right">
              <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#Modalbutton"><span class="glyphicon-btn-xl glyphicon-alert"></span>inhabilitar</button>
            </div>
            </td>
          </table>

      </div>

</div></div></div>



<?PHP//div Modal Entrega?>
    <div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title" id="ModalbuttonLabel">
        <strong><span class="glyphicon glyphicon-alert"></span>  <span>Atencion!</span></strong>
        </h3>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <h4>Desea cancelar esta entrada?</h4>
        <p>Se Cancelara la Solicitud.</p>


        <table class="table">
          <tr><th class="text-center" style="width: 30%;">Detalle de Cancelación: (Limite 300 Caracteres)</th></tr>
          <tr>
          <td align = "center">
          <p><span id="counted"></span></p>
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-01" placeholder="Escriba observaciones" rows="3" cols="120" maxlength="300" autocomplete="off" required></textarea>
          </td>
          </tr>
        </table>
        <table class="table table-striped">
          <tr>
            <td class="text-center" style="width: 5%;">
              <label for="check" class="control-label">Si, cancelar la entrada:</u></label>
              <input onchange="habilitar1(this.checked);" autocapitalize="off" autocomplete="off" autocorrect="off" autofocus="" type="checkbox" id="check" name="check" value='1'>
            </td>
          </tr>
        </table>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Cancelar</button>
        <button type="submit" name="Ψ-data_cancel" id="ipadm" disabled class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-arrow-right"></span>Continuar</button>
      </div>

    </div></div></div></div>
    <?php //Fin Modal ?>


</form>



<?php include_once('layouts/footer.php'); ?>
