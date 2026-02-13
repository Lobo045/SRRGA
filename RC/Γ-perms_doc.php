<?php
  $page_title = 'Edición de Petición';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Γ-a-data.php');
  page_require_level(9);
?>

<?php 
$data_03_s = remove_junk($db->escape($_POST['data-03-s'])); //Departamento asignado del procedimiento a atender  
$data_acto = find_acto_Σ($data_03_s);
foreach ($data_acto as $dact):?>
  <?php $data_03 = remove_junk($dact['tip_acto']);?>
<?php endforeach; ?>

<?php 
  if(!$doc_edit || $doc_edit['check_inhab'] == '1'){
    $session->msg("d","No se encuentra la información solicitada.");
    redirect('Γ-control_data_requests',false);
  }

//$docs_count = join_Σ_sum_docs($doc_edit['id']);  foreach ($docs_count as $rdocs): if ($rdocs['docs'] === '0') echo '0'; elseif ($rdocs['docs'] > '0');  endforeach;
//if($rdocs['docs'] === '0' AND $doc_edit['us_add'] === $usdata){echo'';}

if ($doc_edit['us_add'] <> $usdata)
{$session->msg('d','No es el usuario que subio el archivo.'); 
redirect('Γ-control_data_requests',false);}

//elseif ($rdocs['docs'] > '0')
//{$session->msg('d','hay oficios presentados en la Solicitud, no se puede modificar.'); 
//  redirect('Γ-control_data_requests',false);}
?>

<?php
$record  = remove_junk($doc_edit['record']);
  if(isset($_POST['submit'])){
    $req_fields = array('data_01' );
    validate_fields($req_fields);
    
    if(empty($errors))
    {
      $data_01     = remove_junk($doc_edit['record']);
      $data_02     = remove_junk($doc_edit['id']);
      $data_03     = remove_junk($db->escape($_POST['data_01']));
      $find_area_one = find_tabla_id('users',$data_03);
      foreach ($find_area_one as $are): $data_04 = remove_junk($are['user_dept']); endforeach;
      $data_05     = $usdata;
      $data_06     = '1';
      $data_07     = $date;
      $data_08     = $date;
      $data_09     = '1';
      $user_filter = remove_junk($doc_edit['us_add']);
      $date         = make_date();
      $a_see_users_2 = find_nameuser($data_03); foreach ($a_see_users_2 as $asu2): $user_log = remove_junk($asu2['name'].' '.$asu2['ap_pat'] .' '.$asu2['ap_mat']); endforeach;
      $filter_perms_a = filt_perm_info_a($data_03,$data_01,$data_04);
      $filter_perms_b = filt_perm_info_b($data_03,$data_01,$data_04,$data_02);
      $filter_perms_b = remove_junk($filter_perms_b['filter']);
      if($data_03 <> $usdata)
      {
        if(empty($filter_perms_a))
        {

          if($filter_perms_b === '0')
          {

            $add_perm = permissions_view($data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09);
            if($add_perm)
            {
              $log = log_Γ($id_decry,'5',encri_d_form('Se comparte con '.$user_log.'.'),$usdata,$area,$date,$date,'1',$record);
              $session->msg('s','Usuario Agregado/a.');
              redirect("Γ-perms_doc?data=$data_id", false);
            } 
            else 
            {
              $session->msg('d',' Lo siento, Registro falló.');
              redirect("Γ-control_data_requests", false);
            }

          }
          else
          {
            $update_perm = permissions_view_update($data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09);
            if($update_perm)
            {
              $log = log_Γ($id_decry,'5',encri_d_form('Se comparte con '.$user_log.'.'),$usdata,$area,$date,$date,'1',$record);
              $session->msg('s',"Usuario habilitado/a");
              redirect("Γ-perms_doc?data=$data_id", false);
            } 
            else 
            {
              $session->msg('d',' Lo siento, Registro falló.');
              redirect("Γ-control_data_requests", false);
            }
          }



        }
        else
        {
          $session->msg("d","ya se encuentra el usuario agregado");
          redirect("Γ-perms_doc?data=$data_id", false);
        }
      }
      else
      {
        $session->msg("d","No se puede compartir, es el usuario que agrega el documento.");
        redirect("Γ-perms_doc?data=$data_id", false);
      }
    } 
    else{
      $session->msg("d", $errors);
      redirect("Γ-control_data_requests", false);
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
  <?php // Botones ?>
  <div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong>
        <span class="glyphicon-panel glyphicon-th-list"></span>
        <span>Compartir:</span>
        </strong>
      </div>
      <div class="panel-body">
     
      
<form action="Γ-perms_doc?data=<?php echo $data_id;?>" method="POST" enctype="multipart/form-data">   
  <table class="table">
    <td class="text-center" style="width: 10%;"></td>
    <td class="text-center" style="width: 20%;"><label for="Asign">Permiso:</label>
      <select class="form-control" name="data_01" title="Usuarios ordenados por nombre." data-toggle="tooltip" required>
      <option value="">Seleccionar:</option>
      <?php  foreach ($all_user as $use): $con_us = consult_user($use['id']); $pla_cons  = consult_place($con_us['pla_us']);?>
      <option value="<?php echo (int)$use['id']; ?>">
      <?php echo remove_junk($use['name']); ?> <?php echo remove_junk($use['ap_pat']); ?> <?php echo remove_junk($use['ap_mat']);?> - (<?php echo $use['us_enc'];?>)</option>
      <?php endforeach; ?>
      </select>
    </td>
    <td class="text-center" style="width: 10%;">
    </td>
  </table>

  <table class="table">
    <td class="text-center" style="width: 40%;"></td>
    <td class="text-center" style="width: 5%;"><a class="btn btn-danger" href="Γ-control_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a></td>
    <td class="text-center" style="width: 5%;"><button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-transfer"></span>Compartir</button></td>
  </table>
</form>

      </div>
    </div>
  </div>
  </div>
<?php endif; ?>


<div class="row"><div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong>
        <span class="glyphicon-panel glyphicon-user"></span>
        <span>Personas compartidas</span>
      </strong>
      <div class="pull-right">

      </div>
    </div>   

    <div class="panel-body">
      <?php
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $db->query("SELECT DISTINCT us_perm FROM gene_docs_perm WHERE record='$record' AND perm='1' AND active='1'");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db->query("SELECT * FROM gene_docs_perm a 
        WHERE record='$record' AND perm='1' AND active='1' ORDER BY last_mov DESC".$pages->limit." "); 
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
            <?php $find_area_one = find_tabla_id('user_area',$val['us_dept']);?>
              <?php foreach ($find_area_one as $are): ?>
              <?php echo remove_junk($are['area_name']);?>
            <?php endforeach; ?>
            </td>
            <td class="text-center">
            <?php $a_see_users_2 = find_nameuser($val['us_add']); foreach ($a_see_users_2 as $asu2): echo remove_junk($asu2['name'].' '.$asu2['ap_pat']); endforeach;?>
            </td>
            <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
            <?php //Funcion de Botones?>

            
            <td class="text-center">
              <a href="Γ-delete_perm_doc?data=<?php echo spec_cha_e($val['id']);?>&data2=<?php echo $data_id;?>" class="btn btn-xs btn-danger" data-toggle="tooltip" title="Quitar"><span class="glyphicon-btn-s glyphicon-remove"></span></a>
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
