<?php
  $page_title = 'Asignar';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Π-a-data.php');
  page_require_level(9);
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
                redirect("Π-doc_attached_end?data=".$data_id, true);
              } 
              else 
              {
                $session->msg('d',' Lo siento, Registro falló.');
                redirect("Π-doc_attached_end?data=".$data_id, false);
              }
            }
            else
            {
              $update_perm = permissions_Π_view_update($data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09);
              if($update_perm)
              {
                $log = log_Π($id_decry,'6',encri_d_form('Se sub-asigna a '.$user_log.' de '.$dept_log_name.'.'),$usdata,$area,$date,$date,'1',$record);
                $session->msg('s',"Usuario asignado/a");
                redirect("Π-doc_attached_end?data=".$data_id, true);
              } 
              else 
              {
                $session->msg('d',' Lo siento, Registro falló.');
                redirect("Π-doc_attached_end?data=".$data_id, false);
              }
            }
          }
          else
          {
            $session->msg("d","ya se encuentra el usuario agregado");
            redirect("Π-doc_attached_end?data=".$data_id, false);
          }
        }
        else
        {
          $session->msg("d","No se puede asignar a esta persona.");
          redirect("Π-doc_attached_end?data=".$data_id, false);
        }
      }
      else{
        $session->msg('w','Ya fue asignado una persona para este caso.');
        redirect("Π-doc_attached_end?data=".$data_id, false);
      }
    } 

  }
?>

<?php include_once('layouts/footer.php'); ?>
