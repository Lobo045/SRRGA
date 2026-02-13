<?php
  require_once('includes/load.php');
  include_once('Π-a-data.php');
   page_require_level(9);
?>

<?php
  $delete_perm = find_by_id('pi_docs_perm',$id_decry);
  $filter_del = find_by_id_Π('pi_docs_rc',$id_decry_2);
?>

<?php
if($filter_del['check_disable'] === '1'){$session->msg('d','El archivo ya ha sido eliminado.'); redirect('Π-control_sub_data_requests',false);}
elseif($filter_del['data_solu'] === '2'){$session->msg("d","La petición esta en proceso por el usuario asignado/a.");redirect('Π-control_sub_data_requests',false);}
elseif($filter_del['data_solu'] === '4'){$session->msg("d","La petición ya ha sido solucionada por el usuario asignado/a.");redirect('Π-control_sub_data_requests',false);}
elseif($filter_del['data_solu'] === '9'){$session->msg("d","La petición ya ha sido cancelado por el usuario asignado/a.");redirect('Π-control_sub_data_requests',false);}
elseif($filter_del['data_solu'] === '10'){$session->msg("d","La petición ya ha sido rechazada.");redirect('Π-control_sub_data_requests',false);}
else{
    $data_01  = $delete_perm['us_perm'];
    $data_02  = '0';
    $data_03  = $delete_perm['us_dept'];
    $record   = $delete_perm['record'];
    $date_log   = make_date();
    $a_see_users_2 = find_nameuser($data_01); foreach ($a_see_users_2 as $asu2): $user_log = remove_junk($asu2['name'].' '.$asu2['ap_pat'] .' '.$asu2['ap_mat']); endforeach;
    $findao  = find_tabla_id('users',$data_01); foreach ($findao as $are): $dept_log = remove_junk($are['user_dept']); endforeach;
    $find_area_one = find_tabla_id('user_area',$dept_log); foreach ($find_area_one as $aren): $dept_log_name = remove_junk($aren['area_name']); endforeach;
    if(delete_docs_Π($id_decry,$data_02))
        {
          if(update_perm_log_Π($id_decry_2,$data_01,$data_03,'1',$date_log,'0'))
          {
            $log = log_Π($id_decry_2,'8',encri_d_form('Se quita a '.$user_log.' de '.$dept_log_name.'  como usuario sub-asignado.'),$usdata,$area,$date,$date,'1',$record);
            $session->msg('w',"Se quita el usuario asignado.");
            redirect("Π-doc_attached_end?data=".$data_id_2, true);
          }
          else 
          {
            $log = log_Π($id_decry_2,'8',encri_d_form('Se quita a '.$user_log.' de '.$dept_log_name.' como usuario sub-asignado.'),$usdata,$area,$date,$date,'1',$record);
            $session->msg('w',"Se quita el usuario asignado.");
            redirect("Π-doc_attached_end?data=".$data_id_2, true);
          }
        }
        else {$session->msg('d',' Lo siento, registro falló.'); redirect('Π-control_data_requests', false);}


}
?>
