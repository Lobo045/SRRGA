<?php
  require_once('includes/load.php');
  include_once('layouts/header.php');

  $user         = current_user();
  $usdata       = remove_junk(ucfirst($user['id']));
  $uaenc        = remove_junk(ucfirst($user['user_enc']));
  $area         = remove_junk(ucfirst($user['user_dept']));
  $usenc        = remove_junk(ucfirst($user['user_enc']));

//NEW
  $data_id   = $_GET['data'];
  $id_decry  = spec_cha_d($data_id);
  $data_v_xi  = find_by_id('xi_type',$id_decry);
  $data_t_xi  = find_by_id('xi_time',$id_decry);
//NEW




  $fecha        = date('Y-m-d');
  $fecha_mod    = date('Y-m-d H:i:s',strtotime($now.'+1 day,0 month,0 Year,0 hours,0 min'));
  $fechavm      = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-10 min'));
  $fechavm_us   = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-1 min'));
  $finme   = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours, 0 min'));
  
  $fecha_0 = date('Y-m-d', strtotime($fecha. '0 day 0 month -10 Year'));
  $fecha_1 = date('Y-m-d', strtotime($fecha. '-1 day 0 month 0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '+1 day 0 month 0 Year'));
  $fecha_3 = date('Y-m-d', strtotime($fecha. '+2 day 0 month 0 Year'));
  $fecha_4 = date('Y-m-d', strtotime($fecha. '+3 day 0 month 0 Year'));
  $fecha_5 = date('Y-m-d', strtotime($fecha. '+4 day 0 month 0 Year'));
  $fecha_6 = date('Y-m-d', strtotime($fecha. '+5 day 0 month 0 Year'));
  $fecha_7 = date('Y-m-d', strtotime($fecha. '+6 day 0 month 0 Year'));
  $fecha_8 = date('Y-m-d', strtotime($fecha. '+7 day 0 month 0 Year'));
  $fecha_9 = date('Y-m-d', strtotime($fecha. '0 day 0 month 10 Year'));

  //$all_user = users_doc_perm_Π('users');
  //$all_user_sub = users_sub_doc_perm_Π('users',$area);

  //$all_depto = find_all_area_Π();

  //$all_us_sub_sup = users_sub_doc_perm_Π('users',$area);







  //$data_id_2   = $_GET['data2'];
  //$id_decry_2  = spec_cha_d($data_id_2);
  //$date      = make_date();
  $data_select  = $_GET['select'];


  if(isset($data_select)){$select_decry = spec_cha_d($data_select);}
  else{$select_decry = '0';}

  //$doc_edit   = find_by_id('pi_docs_rc',$id_decry);
  //$data_view  = find_by_id('pi_docs_rc',$id_decry);
  //$data_vide  = find_by_id('pi_origin',$id_decry);

  //$file_dir_i   = decri_d_form(remove_junk($doc_edit['file_dir_i']));
  //$file_name_i  = decri_d_form(remove_junk($doc_edit['file_name_i']));
  //$dir_i        = $file_dir_i.'/'.$file_name_i;

  //$del_req = find_by_id_Π('pi_docs_rc',$id_decry);
  //$id    = remove_junk($del_req['id']);
  //$fd_i  = remove_junk($del_req['file_dir_i']);
  //$fn_i  = remove_junk($del_req['file_name_i']);
  //$fudel = remove_junk($del_req['us_add']);
  //$dir_i = $file_dir_i.'/'.$file_name_i;
?>

<?php 
  //if($area === '1' || $area == '23'){echo'';} //Informatica y Oficialia de Partes
  //else
  //{
  //  $session->msg('d','No tiene permiso para esta ventana - 1.'); redirect('home',false);
  //}
  //if($uaenc === '1' || $uaenc === '2'){echo'';} //Admin y Encargado
  //else
  //{
  //  $session->msg('d','No tiene permiso para esta ventana - 2.'); redirect('home',false);
  //}
?>
