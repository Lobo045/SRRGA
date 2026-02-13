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

function table_d()
{
  global $db;
  $sql  =" SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',";
  $sql  .=" a.pro_death,a.pro_tip_mortuary,a.pro_cert,a.us_add,a.first_mov,a.last_mov,concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usadd',a.fetch_delivery,a.pro_turn,a.pro_section,a.pro_foja,a.pro_nacta,a.pro_sex,a.pro_ec,a.pro_code,a.pro_algo,a.pro_us_attend,a.us_asign";
  $sql  .=" FROM 32_pro_ord_inu_2 a";
  $sql  .=" LEFT JOIN municipality m ON m.id = a.pro_mun";
  $sql  .=" LEFT JOIN users u ON u.id = a.us_add";
  $sql  .=" LEFT JOIN status_sol s ON s.id = a.pro_solu";
  $sql  .=" WHERE (a.pro_solu IN ('1','6') AND a.active='1')";
  $sql  .=" ORDER BY last_mov DESC LIMIT 20;";
  return find_by_sql($sql);
}
  $inu_d_o = table_d();

  function table_f()
  {
    global $db;
    $sql  =" SELECT a.id,concat_ws(' ', a.pro_nom,a.pro_apepat,a.pro_apemat) AS 'namereg',concat_ws(' ', a.pro_nom_dif,a.pro_apepat_dif,a.pro_apemat_dif) AS 'namedif',";
    $sql  .=" a.pro_death,a.pro_tip_mortuary,a.pro_cert,a.us_add,a.first_mov,a.last_mov,concat_ws(' ', u.name,u.ap_pat,u.ap_mat) AS 'usadd',a.fetch_delivery,a.pro_turn,a.pro_section,a.pro_foja,a.pro_nacta,a.pro_sex,a.pro_ec,a.pro_code,a.pro_algo,a.pro_us_attend,a.attend_mov,a.pro_mod_delivery";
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

  $count_global_new     = count_inhu_global('1');
  $count_global_edit    = count_inhu_global('6');
  $count_global_solved  = count_inhu_global('4');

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

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-headingop clearfix">
  <strong>
  <span class="glyphicon-panel glyphicon-th-list"></span>
  <span>Ingresados</span>
  </strong>
    <div class="pull-right">
    <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
    <a href="32-report_intern_inu" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-print"></span>Reporte</a>
    <a href="32-add_intern_menu" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Orden</a>

    <a href="32-control_sub_intern_inu" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-alert"></span>Prueba</a>
    </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
      <thead>
      <tr>
        <th class="text-center">#</th>
        <th class="text-center">Nombre Difunto:</th>
        <th class="text-center">Certificado:</th>
        <th class="text-center">Usuario:</th>
        <?php if($vista === 'NO'): ?>
        <th class="text-center">Foja:</th>
        <th class="text-center">No. Acta:</th>
        <th class="text-center">Sexo:</th>
        <th class="text-center">Tipo:</th>
        <th class="text-center">Exento:</th>
        <?php endif; ?>
        <th class="text-center">Usuario Captura :</th>
        <th class="text-center">Fecha de Ingreso:</th>
        <th class="text-center" style="width: 15%;">Acciones:</th>
      </tr>
      </thead>
      <tbody>
          <?php foreach ($inu_d_o as $inhum):?>
          <tr>
          <td class="text-center"><?php echo count_id_1();?></td>
          <td class="text-center"><?php echo remove_junk($inhum['namedif']);?></td>
          <td class="text-center"><?php echo remove_junk($inhum['pro_cert']);?></td>
          <td class="text-center"><?php echo remove_junk($inhum['usadd']);?></td>
          <?php if($vista === 'NO'): ?>
          <td class="text-center"><?php echo remove_junk($inhum['pro_foja']);?></td>
          <td class="text-center"><?php echo remove_junk($inhum['pro_nacta']);?></td>
          <td class="text-center">
          <?php if($inhum['pro_sex'] === '' || IS_NULL($inhum['pro_sex'])) echo "N/A";?>
          <?php if($inhum['pro_sex'] === '1') echo "Hombre"; ?>
          <?php if($inhum['pro_sex'] === '2') echo "Mujer"; ?></td>
          
          <td class="text-center"><?php echo remove_junk($inhum['pro_code']);?></td>
          <td class="text-center"><?php echo remove_junk($inhum['pro_algo']);?></td>
          <?php endif; ?>
          <td class="text-center"><?php $user_act = find_table_n_foreach('users',$inhum['pro_us_attend']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
          <td class="text-center"><?php echo read_date($inhum['first_mov']); ?></td>
          <td class="text-center"><?php //Funcion de Botones?>
          <?php if(remove_junk($inhum['us_asign']) === $usfix): //persona que agrega?>
            <a href="32-edit_intern_inu?data=<?php echo spec_cha_e($inhum['id']);?>" class="btn btn-warning btn-xs"title="Editar" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-pencil"></span>
            </a>
          <?php endif;?>

            <a href="32-view_intern_inu?data=<?php echo spec_cha_e($inhum['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-search"></span>
            </a>


            <a href="32-rev_inter_inu?data=<?php echo spec_cha_e($inhum['id']);?>" class="btn btn-accept btn-xs"title="Finalizar" data-toggle="tooltip">
              <span class="glyphicon-btn-xl glyphicon-th"></span>            
            </a>

          </td>

        </tr>
        <?php endforeach; ?>
      </tbody>
      </table>
    </div>

</div></div></div>

<div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-check"></span>
        <span>Folios Ingresados el dia de Hoy</span>
      </strong>
      <div class="pull-right">
        <a href="32-control_intern_inu_all" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-alert"></span>Pendientes Anteriores</a>
      </div>
    </div>   

    <div class="panel-body">
      <?php
        $date_now = date('Y-m-d');
        $result	=	$db->query("SELECT * FROM 32_pro_ord_inu WHERE (pro_solu IN ('4') AND active='1' AND last_mov >= '$date_now 00:00:00') ORDER BY last_mov ASC limit 300"); 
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
        <th class="text-center">Usuario que Atendio:</th>
        <th class="text-center">Fecha de Atendido:</th>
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

          <td class="text-center"><?php echo count_id_2();?></td>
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




<div class="row"><div class="col-md-12"><div class="panel panel-default"><div class="panel-headingop clearfix">
  <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Finalizado</span></strong>
      <div class="pull-right">
      </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
      <thead>
      <tr>
      <th class="text-center">#</th>
      <th class="text-center">Nombre Difunto:</th>
      <th class="text-center">Certificado:</th>
      <?php if($vista === 'NO'): ?>
      <th class="text-center">Foja:</th>
      <th class="text-center">No. Acta:</th>
      <th class="text-center">Sexo:</th>
      <th class="text-center">Tipo:</th>
      <th class="text-center">Exento:</th>
      <?php endif; ?>
      <th class="text-center">Agrega:</th>
      <th class="text-center">Captura:</th>
      <th class="text-center">Entrega:</th>
      <th class="text-center">Fecha de Atendido:</th>
      </tr>
      </thead>
      <tbody>
          <?php foreach ($inu_d_s as $inhum):?>
          <tr>
          <td class="text-center"><?php echo count_id_3();?></td>
          <td class="text-center"><?php echo remove_junk($inhum['namedif']);?></td>
          <td class="text-center"><?php echo remove_junk($inhum['pro_cert']);?></td>
          <?php if($vista === 'NO'): ?>
          <td class="text-center"><?php echo remove_junk($inhum['pro_foja']);?></td>
          <td class="text-center"><?php echo remove_junk($inhum['pro_nacta']);?></td>
          <td class="text-center">
          <?php if($inhum['pro_sex'] === '' || IS_NULL($inhum['pro_sex'])) echo "N/A";?>
          <?php if($inhum['pro_sex'] === '1') echo "Hombre"; ?>
          <?php if($inhum['pro_sex'] === '2') echo "Mujer"; ?></td>
          <td class="text-center"><?php echo remove_junk($inhum['pro_code']);?></td>
          <td class="text-center"><?php echo remove_junk($inhum['pro_algo']);?></td>
          <?php endif; ?>
          <td class="text-center"><?php echo remove_junk($inhum['usadd']);?></td>
          <td class="text-center"><?php $user_act = find_table_n_foreach('users',$inhum['pro_us_attend']); ?><?php echo remove_junk($user_act['name'].' '.$user_act['ap_pat'].' '.$user_act['ap_mat']); ?></span></td>
          <td class="text-center">
            <?php if($inhum['pro_mod_delivery'] === '' || IS_NULL($inhum['pro_mod_delivery'])) echo "N/A";?>
            <?php if($inhum['pro_mod_delivery'] === '1') echo "Modulo 1"; ?>
            <?php if($inhum['pro_mod_delivery'] === '2') echo "Modulo 2"; ?>
            <?php if($inhum['pro_mod_delivery'] === '3') echo "Modulo 3"; ?>
            <?php if($inhum['pro_mod_delivery'] === '4') echo "Modulo 4"; ?>
            <?php if($inhum['pro_mod_delivery'] === '5') echo "Modulo 5"; ?>
            <?php if($inhum['pro_mod_delivery'] === '6') echo "Modulo 6"; ?>
            <?php if($inhum['pro_mod_delivery'] === '7') echo "Modulo 7"; ?>
            <?php if($inhum['pro_mod_delivery'] === '8') echo "Modulo 8"; ?></td>
          <td class="text-center"><?php echo read_date($inhum['attend_mov']); ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      </table>
    </div>

</div></div></div>

<?php include_once('layouts/footer.php'); ?>
