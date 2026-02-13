<?php
  require_once('includes/load.php');
  include_once('Γ-a-data.php');
   page_require_level(9);
?>

<?php
  $delete_perm = find_by_id('gene_docs_perm',$id_decry);
?>

<?php
  $data_01  = $delete_perm['us_perm'];
  $data_02  = '0';
  $data_03  = $delete_perm['us_dept'];
  $record   = $delete_perm['record'];
  $date_log   = make_date();
  $a_see_users_2 = find_nameuser($data_01); foreach ($a_see_users_2 as $asu2): $user_log = remove_junk($asu2['name'].' '.$asu2['ap_pat'] .' '.$asu2['ap_mat']); endforeach;
  if(delete_docs_Γ($id_decry,$data_02))
      {
        if(update_perm_log_Γ($id_decry_2,$data_01,$data_03,'1',$date_log,'0'))
        {
          $log = log_Γ($id_decry_2,'6',encri_d_form('Se deja de compartir con '.$user_log.'.'),$usdata,$area,$date,$date,'1',$record);
          $session->msg('w',"Se quita el Permiso.");
          redirect("Γ-perms_doc?data=$data_id_2", false);
        }
        else 
        {
          $log = log_Γ($id_decry_2,'6',encri_d_form('Se deja de compartir con '.$user_log.'.'),$usdata,$area,$date,$date,'1',$record);
          $session->msg('w',"Se quita el Permiso.");
          redirect("Γ-perms_doc?data=$data_id_2", false);
        }
      }
      else {$session->msg('d',' Lo siento, registro falló.'); redirect('Γ-control_data_requests', false);}
?>

