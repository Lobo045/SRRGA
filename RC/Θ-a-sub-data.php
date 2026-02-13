<?php
  //Θ-control_sub_data_requests
  
  $user           = current_user();
  $usfix          = remove_junk(ucfirst($user['id']));
  $uaenc          = remove_junk(ucfirst($user['user_enc']));
  $area           = remove_junk(ucfirst($user['user_dept']));
  $usposition     = remove_junk(ucfirst($user['user_carg']));
  $useradd        = $_SESSION["user_id"];


  $data_id          = $_GET['data'];
  $id_decry         = spec_cha_d($data_id);
  $reply_1          = join_Θ_table_reply_sub_1($id_decry,"1");
  $reply_ofi        = join_Θ_table_reply_sub_ofi($id_decry,"1");
  $results          = join_Θ_table_o_edit('z_cont_doc',$id_decry,"1");
  $results_insert   = data_Θ_incert($id_decry);
  $reply_log        = join_Θ_table_log_contr($id_decry);
  $id               = remove_junk($results['id']);



  $fecha        = date('Y-m-d');
  $fecha_mod    = date('Y-m-d H:i:s',strtotime($now.'-1 day,0 month,0 Year,0 hours,0 min'));
  $fecha_1      = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2      = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias   = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));
?>

<?php 
  if($uaenc === '1' || $uaenc === '2'){echo'';} //Admin y Encargado
  else
  {
    $session->msg('d','No tiene permiso para esta ventana.'); redirect('home',false);
  }
?>