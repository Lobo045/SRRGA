<?php
  require_once('includes/load.php');
  include_once('Π-a-data.php');
   page_require_level(9);
?>

<?php
  $success = find_by_id('pi_docs_rc',$id_decry);
?>

<?php
  $data_01  = $usdata;
  $data_02  = '0';
  $data_03  = $area;
  $data_04  = encri_d_form(remove_junk($db->escape($_POST['data-01'])));
  $record   = $success['record'];
  $date_log   = make_date();
  $a_see_users_2 = find_nameuser($data_01); foreach ($a_see_users_2 as $asu2): $user_log = remove_junk($asu2['name'].' '.$asu2['ap_pat'] .' '.$asu2['ap_mat']); endforeach;
  $findao  = find_tabla_id('users',$data_01); foreach ($findao as $are): $dept_log = remove_junk($are['user_dept']); endforeach;
  $find_area_one = find_tabla_id('user_area',$dept_log); foreach ($find_area_one as $aren): $dept_log_name = remove_junk($aren['area_name']); endforeach;
  if(end_sub_success_docs_Π($id_decry,$data_01,$date_log,$data_03,$data_04))
    {
      $log = log_Π($id_decry,'14',encri_d_form('Se finaliza la petición como (Solucionado) por '.$user_log.' de '.$dept_log_name.'.'),$usdata,$area,$date,$date,'1',$record);
      $session->msg('s',"Se finaliza la petición.");
      redirect("Π-control_sub_data_requests_sup", false);
    }
  else {$session->msg('d',' Lo siento, registro falló.'); redirect('Π-control_sub_data_requests_sup', false);}
?>
