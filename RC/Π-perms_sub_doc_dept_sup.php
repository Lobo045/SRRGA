<?php
  $page_title = 'Asignar';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Π-a-data.php');
  page_require_level(9);
  $data_dept      = $_GET['depto'];
  $id_dept        = spec_cha_d($data_dept);
?>

<?php 
  if(!$doc_edit || $doc_edit['check_inhab'] == '1'){
    $session->msg("d","No se encuentra la información solicitada.");
    redirect('Π-control_sub_data_requests',false);
  }
  elseif($doc_edit['data_solu'] == '2'){
    $session->msg("w","La petición se encuentra en proceso por el usuario asignado.");
    redirect('Π-control_sub_data_requests',false);
  }
  elseif($doc_edit['data_solu'] == '4'){
    $session->msg("w","La petición se encuentra solucionada por el usuario asignado.");
    redirect('Π-control_sub_data_requests',false);
  }
  elseif($doc_edit['data_solu'] == '9'){
    $session->msg("w","La petición se encuentra cancelada por el usuario asignado.");
    redirect('Π-control_sub_data_requests',false);
  }
  elseif(!$id_dept){
    $session->msg("w","Debe seleccionar el depto.");
    redirect('Π-control_sub_data_requests',false);
  }
  $all_dept_sub   = users_sub_doc_perm_Π('users',$id_dept);
?>

<?php
  $record   = remove_junk($doc_edit['record']);
  $securefp = filter_sub_Π_perms($record,$usdata);
  $securefp = remove_junk($securefp['filter']);
  if(isset($_POST['submit'])){
    $req_fields = array('data_01');
    validate_fields($req_fields);
    if(empty($errors))
    {
      $data_01 = remove_junk($doc_edit['record']);
      $data_02 = remove_junk($doc_edit['id']);
      $data_03 = remove_junk($db->escape($_POST['data_01']));
      $findao  = find_tabla_id('users',$data_03); foreach ($findao as $are): $data_04 = remove_junk($are['user_dept']); endforeach;
      $data_05 = $usdata;
      $data_06 = '1';
      $data_07 = $date;
      $data_08 = $date;
      $data_09 = '1';
      $usfilt  = remove_junk($doc_edit['us_add']);
      $date    = make_date();
      $a_see_users_2 = find_nameuser($data_03); foreach ($a_see_users_2 as $asu2): $user_log = remove_junk($asu2['name'].' '.$asu2['ap_pat'] .' '.$asu2['ap_mat']); endforeach;
      $findao  = find_tabla_id('users',$data_03); foreach ($findao as $are): $dept_log = remove_junk($are['user_dept']); endforeach;
      $find_area_one = find_tabla_id('user_area',$dept_log); foreach ($find_area_one as $aren): $dept_log_name = remove_junk($aren['area_name']); endforeach;
      $filter_perms_a = filt_sub_Π_perm_info_a($data_03,$data_01,$data_04,$usdata);
      $filter_perms_b = filt_sub_Π_perm_info_b($data_03,$data_01,$data_04,$data_02,$usdata);
      $filter_perms_b = remove_junk($filter_perms_b['filter']);
      if($securefp === '0')
      {
        if($data_03 <> $usdata)
        {
          if(empty($filter_perms_a))
          {
            if($filter_perms_b === '0')
            {
              $add_perm = permissions_Π_view($data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09);
              if($add_perm)
              {
                $log = log_Π($id_decry,'6',encri_d_form('Se sub-asigna a '.$user_log.' de '.$dept_log_name.'.'),$usdata,$area,$date,$date,'1',$record);
                $session->msg('s','Usuario asignado/a.');
                redirect("Π-perms_sub_doc_sup?data=$data_id", false);
              } 
              else 
              {
                $session->msg('d',' Lo siento, Registro falló.');
                redirect("Π-control_sub_data_requests", false);
              }
            }
            else
            {
              $update_perm = permissions_Π_view_update($data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09);
              if($update_perm)
              {
                $log = log_Π($id_decry,'6',encri_d_form('Se sub-asigna a '.$user_log.' de '.$dept_log_name.'.'),$usdata,$area,$date,$date,'1',$record);
                $session->msg('s',"Usuario asignado/a");
                redirect("Π-perms_sub_doc_sup?data=$data_id", false);
              } 
              else 
              {
                $session->msg('d',' Lo siento, Registro falló.');
                redirect("Π-control_sub_data_requests", false);
              }
            }
          }
          else
          {
            $session->msg("d","ya se encuentra el usuario agregado");
            redirect("Π-perms_sub_doc_sup?data=$data_id", false);
          }
        }
        else
        {
          $session->msg("d","No se puede asignar a esta persona.");
          redirect("Π-perms_sub_doc_sup?data=$data_id", false);
        }
      }
      else{
        $session->msg('w','Ya fue asignado una persona para este caso.');
        redirect("Π-perms_sub_doc_sup?data=$data_id", false);
      }
    } 

  }
?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

  <?php if($select_decry === '0'): ?>
    <?php if($securefp === '0'): ?>
    <?php // Botones ?>
    <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-headingop clearfix">
          <strong>
          <span class="glyphicon-panel glyphicon-th-list"></span>
          <span>Asignar:</span>
          </strong>
        </div>
        <div class="panel-body">
          <form action="Π-perms_sub_doc_sup?data=<?php echo $data_id;?>&depto=<?php echo $data_dept;?>" method="POST" enctype="multipart/form-data">   
            <table class="table">
              <td class="text-center" style="width: 10%;"></td>
              <td class="text-center" style="width: 20%;"><label for="Asign">Usuario para Asignar:</label>
                <select class="form-control" name="data_01" title="Usuarios ordenados por nombre." data-toggle="tooltip" required>
                <option value="">Seleccionar:</option>
                <?php if($uaenc === '1' || $uaenc === '2'):?>
                  <?php  foreach ($all_dept_sub as $use): $con_us = consult_user_Π($use['id']); $pla_cons  = consult_place($con_us['pla_us']);?>
                  <option value="<?php echo (int)$use['id']; ?>">
                  <?php echo remove_junk($use['name']); ?> <?php echo remove_junk($use['ap_pat']); ?> <?php echo remove_junk($use['ap_mat']);?> - (<?php echo $use['us_enc'];?>)</option>
                  <?php endforeach; ?>
                <?php endif; ?>
                <?php if($uaenc === '6' || $uaenc === '3'):?>
                  <?php  foreach ($all_dept_sub as $use): $con_us = consult_user_Π($use['id']); $pla_cons  = consult_place($con_us['pla_us']);?>
                  <option value="<?php echo (int)$use['id']; ?>">
                  <?php echo remove_junk($use['name']); ?> <?php echo remove_junk($use['ap_pat']); ?> <?php echo remove_junk($use['ap_mat']);?> - (<?php echo $use['us_enc'];?>)</option>
                  <?php endforeach; ?>
                <?php endif; ?>
                </select>
              </td>
              <td class="text-center" style="width: 10%;">
              </td>
            </table>

            <table class="table">
              <td class="text-center" style="width: 40%;"></td>
              <td class="text-center" style="width: 5%;"><a class="btn btn-danger" href="Π-perms_sub_dept_sup?data=<?php echo $data_id;?>"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a></td>
              <td class="text-center" style="width: 5%;"><button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-random"></span>Asignar</button></td>
            </table>
          </form>
        </div>
      </div>
    </div>
    </div>
  <?php endif; ?>
  <?php endif; ?>

<div class="row"><div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-random"></span>
        <span>Personas Asignadas</span>
      </strong>
      <div class="pull-right">
        <a class="btn btn-danger" href="Π-perms_sub_dept?data=<?php echo $data_id;?>"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </div>
    </div>   

    <div class="panel-body">
      <?php
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query("SELECT DISTINCT us_perm FROM pi_docs_perm WHERE us_add='$usdata' AND record='$record' AND perm='1' AND active='1'");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db->query("SELECT * FROM pi_docs_perm a 
        WHERE us_add='$usdata' AND record='$record' AND perm='1' AND active='1' ORDER BY last_mov DESC".$pages->limit." "); 
      ?>
    <div>
      <div>
        <?php if($pages->items_total > 0) { ?>
        <?php echo $pages->display_pages();?>
        <?php echo $pages->display_items_per_page();?>
        <?php echo $pages->display_jump_menu(); ?>
        <?php }?>
      </div>
    </div>
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
          <th class="text-center">#</th>
          <th class="text-center">Usuario que puede ver:</th>
          <th class="text-center">Depto:</th>
          <th class="text-center">Usuario que agrega permiso:</th>
          <th class="text-center">Fecha de Compartido:</th>
          <th class="text-center" style="width: 15%;">Acciones:</th>
				</tr>
			</thead>
			<tbody>
				<?php if($pages->items_total>0){$n=1; while($val = $result->fetch_assoc()){ 
          $ecry_id = spec_cha_e($val['id']);
        ?>
				
          <tr>
            <td class="text-center"><?php echo count_id();?></td>
            <td class="text-center"><?php $user_perm = find_nameuser($val['us_perm']); foreach ($user_perm as $usper): echo remove_junk($usper['name'].' '.$usper['ap_pat']); endforeach;?></td>
            <td class="text-center">
            <?php $findao = find_tabla_id('user_area',$val['us_dept']);?>
              <?php foreach ($findao as $are): ?>
              <?php echo remove_junk($are['area_name']);?>
            <?php endforeach; ?>
            </td>
            <td class="text-center">
            <?php $a_see_users_2 = find_nameuser($val['us_add']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?>
            </td>
            <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
            <?php //Funcion de Botones?>

            
            <td class="text-center">
              <a href="Π-delete_sub_perm_doc?data=<?php echo spec_cha_e($val['id']);?>&data2=<?php echo $data_id;?>" class="btn btn-xs btn-danger" data-toggle="tooltip" title="Quitar"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
            </td>
          </tr>


				<?php 
					}
				}else{?>
        <tr>
					<td colspan="15" align="center"><strong>No hay permisos asignados</strong></td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
  </div>
  </div>
</div>









<?php include_once('layouts/footer.php'); ?>
