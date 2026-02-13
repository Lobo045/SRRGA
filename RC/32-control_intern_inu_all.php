<script language="JavaScript" type="text/javascript" src=".\libs\css\ajax.js"></script>

<?php //Configuracion y Datos
//Configuracion de la Pagina
$page_title = 'Solicitudes';
require_once('includes/load.php');
include_once('layouts/header.php');
page_require_level(9);
//Configuracion de Datos Generales
  $user   = current_user();
  $uaenc  = remove_junk(ucfirst($user['user_enc']));
  $usfix  = remove_junk(ucfirst($user['id']));
  $urank  = remove_junk(ucfirst($user['user_level']));
  $area   = remove_junk(ucfirst($user['user_dept']));
  $uarea  = remove_junk(ucfirst($user['user_dept']));
  $uaenc2 = remove_junk(ucfirst($user['user_level']));
  $userid = remove_junk(ucfirst($user['id']));

//Configuracion de los Datos del Area de Sistemas

  function table_f()
  {
    global $db;
    $sql  =" SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',";
    $sql  .=" a.pro_death,a.pro_tip_mortuary,a.pro_cert,a.us_add,a.first_mov,a.last_mov,concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usadd',a.fetch_delivery,a.pro_turn,a.pro_section,a.pro_foja,a.pro_nacta,a.pro_sex,a.pro_ec,a.pro_code,a.pro_algo,a.pro_us_attend,a.attend_mov";
    $sql  .=" FROM 32_pro_ord_inu_2 a";
    $sql  .=" LEFT JOIN municipality m ON m.id = a.pro_mun";
    $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
    $sql  .=" LEFT JOIN status_sol s ON s.id = a.pro_solu";
    $sql  .=" WHERE (a.pro_solu IN ('4') AND a.active='1')";
    $sql  .=" ORDER BY first_mov DESC LIMIT 20;";
    return find_by_sql($sql);
  }
    $inu_d_s = table_f();

  $inhumation_o = join_32_table_o();
  $inhumation_c = join_32_table_c();


  $count_pd_add     = count_per_day_add('32_pro_ord_inu');
  $count_pd_pfol    = count_per_day_pending_fol('32_pro_ord_inu');
  $count_pd_agrefol = count_per_day_aggregate_fol('32_pro_ord_inu');

  $count_md_add     = count_per_month_add('32_pro_ord_inu');
  $count_md_pfol    = count_per_month_pending_fol('32_pro_ord_inu');
  $count_md_agrefol = count_per_month_aggregate_fol('32_pro_ord_inu');

  $fecha_view = date('d/m/Y');

  $fecha = date('Y-m-d');
  $fecha_mod = date('Y-m-d H:i:s',strtotime($now.'-1 day,0 month,0 Year,0 hours,0 min'));
  $fecha_1 = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));
?>

<div class="panel-body"><!--Div Correcto -->
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-alert"></span>
        <span>Pendientes Anteriores</span>
      </strong>
      <div class="pull-right">
        <a onclick="window.location.href='./32-control_intern_inu'" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control</a>
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span> Recargar Datos</a>
      </div>
    </div>   

    <div class="panel-body">
      <?php
        $result	=	$db->query("SELECT * FROM 32_pro_ord_inu WHERE (pro_solu IN ('4') AND active='1' AND last_mov >= '2024-01-01 00:00:00') ORDER BY last_mov ASC limit 500"); 
      ?>
    <div>

    </div>
		<table class="table table-bordered table-striped">
			<thead>
        <tr>
        <th class="text-center">#</th>
        <th class="text-center">Nombre Difunto:</th>
        <th class="text-center">Certificado:</th>
        <th class="text-center">Folio de Formato Inhumacion:</th>
        <th class="text-center">Usuario que Ingresa:</th>
        <th class="text-center">Fecha de Ingreso:</th>
        <th class="text-center">Ingresa Folio:</th>
        <th class="text-center">Fecha de Ingreso:</th>
        <th class="text-center" style="width: 10%;">Acciones:</th>
        </tr>
			</thead>
			<tbody>
				<?php if(empty($val_2)){$n=1; while($val_2 = $result->fetch_assoc()){?>
				<tr>

        
        <?php 
          $validate_data  = find_by_id_sub('32_pro_ord_inu_2',(int)$val_2['id']);  $data_v = $validate_data['id'];
          $ecry_id = spec_cha_e($val_2['id']);?>
          <?php if (empty($data_v)): // Mostrar si no se encuentra el dato?> 

          <td class="text-center"><?php echo count_id_3();?></td>
          <td class="text-center"><?php echo remove_junk($val_2['pro_nom_dif'].' '.$val_2['pro_apepat_dif'].' '.$val_2['pro_apemat_dif']); ?></td>
          <td class="text-center"><?php echo remove_junk($val_2['pro_cert']); ?></td>
          <td class="text-center"><?php echo remove_junk($val_2['pro_folio']); ?></td>
          <td class="text-center"><?php $user_act = find_table_n_foreach('users',$val_2['us_add']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
          <td class="text-center"><?php echo read_date($val_2['first_mov']); ?></td>
          <td class="text-center"><?php $user_act = find_table_n_foreach('users',$val_2['us_attend']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
          <td class="text-center"><?php echo read_date($val_2['last_mov']); ?></td>


          <td class="text-center" <?php //Funcion de Botones?>>
          <?php if (empty($data_v)): // Mostrar si no se encuentra el dato?> 
            <a href="32-s_intern_inu?data=<?php echo spec_cha_e($val_2['id']);?>" class="btn btn-accept btn-xs"title="Validar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
          <?php endif; ?>

          <?php if (isset($data_v)): // Mostrar si no se encuentra el dato?> 
            <a class="btn btn-disabled btn-xs"  title="La solicitud ya se encuentra Validada, para imprimir o Editar ingrese en Validados." data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-check"></span></a>
          <?php endif; ?>
          <?php // <a href="g-data_print?data=<x?php echo $ecry_id;?x>" type="submit" name="submitsol" class="btn btn-primary" target="_blank"><span class="glyphicon-btn-xl glyphicon-print"></span></a>?>
          </td>
				</tr>
        <?php endif; ?>
				<?php 
					}
				}else{?>
        <tr>
					<td colspan="15" align="center"><strong>No se Encontraron Resultados!</strong></td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
    </div>
</div></div></div>

<?php include_once('layouts/footer.php'); ?>
