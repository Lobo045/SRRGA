<?php
  //Θ-control_data_requests
  //Θ-add_doc
  //Θ-search_doc
  //Θ-search_doc_js
  //Θ-edit_doc
  //Θ-view_reply_doc
  //Θ-delete_doc
  //Θ-reply_doc

  //Configuracion de Datos Generales
  $user           = current_user();
  $usfix          = remove_junk(ucfirst($user['id']));
  $uaenc          = remove_junk(ucfirst($user['user_enc']));
  $area           = remove_junk(ucfirst($user['user_dept']));
  $usposition     = remove_junk(ucfirst($user['user_carg']));
  $useradd        = $_SESSION["user_id"];
  $usermod        = $_SESSION["user_id"];
  $usattend       = $_SESSION["user_id"];
  $areas          = find_allactive('user_area');
  $turn           = auto_turn_Θ('1');
  $trn            = $turn['data_turn'];
  //Configuracion de los Datos del Area de Sistemas
  $inhumation_o   = table_all_Θ('z_cont_doc',"1,6","1","100");
  $inhumation_p   = table_all_Θ('z_cont_doc',"2","1","10");
  $inhumation_c   = table_all_Θ('z_cont_doc',"4","1","10");
  $fecha          = date('Y-m-d');
  $fecha_mod      = date('Y-m-d H:i:s',strtotime($now.'-1 day,0 month,0 Year,0 hours,0 min'));
  $fecha_1        = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2        = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias     = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias   = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));
  $recent_doc     = join_docs_table_recent_Θ();

  $data_id        = $_GET['data'];
  $id_decry       = spec_cha_d($data_id);
  $data_type      = $_GET['type'];
  $type_decry     = spec_cha_d($data_type);

  $results        = join_Θ_table_o_view($id_decry,'1');
  $reply_1        = join_Θ_table_reply_1($id_decry,'1');
  $reply_2        = join_Θ_table_reply_2($id_decry,'1');
  $reply_log      = join_Θ_table_log_View($id_decry);
  $us_edit        = $_SESSION["user_id"];
  $res_ins    = data_Θ_incert($id_decry);

  $doc_edit       = find_by_id('z_cont_doc',$id_decry);
  $doc_delete     = find_by_id('z_cont_doc',$id_decry);

  $id           = remove_junk($doc_delete['id']);
  $file_dir_i   = remove_junk($doc_delete['file_dir_i']);
  $file_name_i  = remove_junk($doc_delete['file_name_i']);
  $dir_i        = $file_dir_i.'/'.$file_name_i;
  $file_dir_a   = remove_junk($doc_delete['file_dir_a']);
  $file_name_a  = remove_junk($doc_delete['file_name_a']);
  $dir_a        = $file_dir_a.'/'.$file_name_a;

  $date           = make_date(); //Fecha
  $date_g         = date_full($date);
  $Month          = date('m');
  $Year           = date('Y');
  $year_input     = date('Y');
  $year_input_1   = ($year_input-1);
  $year_input_2   = ($year_input-2);
  $year_input_3   = ($year_input-3);
  $year_input_4   = ($year_input-4);
  $year_input_b   = date('Y');
  $year_input_1_b = ($year_input_b-1);
  $year_input_2_b = ($year_input_b-2);
  $year_input_3_b = ($year_input_b-3);
  $year_input_4_b = ($year_input_b-4);
?>

<?php 
  if($area === '1' || $area == '23'){echo'';} //Informatica y Oficialia de Partes
  else
  {
    $session->msg('d','No tiene permiso para esta ventana.'); redirect('home',false);
  }
  if($uaenc === '1' || $uaenc === '2'){echo'';} //Admin y Encargado
  else
  {
    $session->msg('d','No tiene permiso para esta ventana.'); redirect('home',false);
  }
?>