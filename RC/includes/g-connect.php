<?php
  require_once('includes/load.php');

/*--------------------------------------------------------------*/
 /* Insert rc_format_oficialia
 /*--------------------------------------------------------------*/
 function g_add_table_1($data_1,$data_2,$data_4,$data_5,$data_6,$data_7,$data_8,$data_9,$data_10,$data_11,$data_12,$data_13,$data_14,$data_17,$data_18,$data_19,$data_20,$new_name,$dir,$G1,$G2,$date,$data_21,$data_22,$data_23,$data_24,$data_25,$data_26,$data_27,$data_28,$data_29,$data_30,$data_31,$data_32,$data_33,$data_34,$data_35,$data_36){
    global $db;
    $sql  = "INSERT INTO rc_rep.g_table_adef (";
    $sql .=" id,g_m_temp,g_tinhu,g_name_f,g_appat_f,g_apmat_f,g_marital_f,g_date_def,g_cert,g_photo,g_name,g_appat,g_apmat,g_term_1,g_term_2,g_relationship,g_folio,file_name,file_dir,file_stat,g_stat_v,g_data_v,fecha_registro,funeraria,panteon,crematorio,fecha_nacimiento_difunto,hora_defuncion_certificada,lugar_defuncion,causa_de_muerte,pais_nacimiento_finado,entidad_nacimiento_finado,lugar_nacimiento,genero,INE_DIFUNTO,INE_FAMILIAR,INE_DIFUNTO_t,INE_FAMILIAR_t";
    $sql .=") VALUES (";
    $sql .=" '{$data_1}','{$data_2}','{$data_4}','{$data_5}','{$data_6}','{$data_7}','{$data_8}','{$data_9}','{$data_10}','{$data_11}','{$data_12}','{$data_13}','{$data_14}','{$data_17}','{$data_18}','{$data_19}','{$data_20}','{$new_name}','{$dir}','{$G1}','{$G2}','{$date}','{$data_21}','{$data_22}','{$data_23}','{$data_24}','{$data_25}','{$data_26}','{$data_27}','{$data_28}','{$data_29}','{$data_30}','{$data_31}','{$data_32}','{$data_33}','{$data_34}','{$data_35}','{$data_36}'";
    $sql .=")"; 
    return find_by_sql($sql);
  }

  //function g_add_table_1($data_1,$data_2,$data_3,$data_4,$data_5,$data_6,$data_7,$data_8,$data_9,$data_10,$data_11,$data_12,$data_13,$data_14,$data_15,$data_17,$data_18,$data_19,$data_20,$new_name,$dir,$G1,$G2,$date,$data_21,$data_22,$data_23,$data_24,$data_25,$data_26,$data_27,$data_28,$data_29,$data_30,$data_31,$data_32,$data_33,$data_34,$data_35,$data_36){
    //global $db;
    //$sql  = "INSERT INTO rc_rep.g_table_adef (";
    //$sql .=" id,g_m_temp,g_mail,g_tinhu,g_name_f,g_appat_f,g_apmat_f,g_marital_f,g_date_def,g_cert,g_photo,g_name,g_appat,g_apmat,g_phone,g_term_1,g_term_2,g_relationship,g_folio,file_name,file_dir,file_stat,g_stat_v,g_data_v,fecha_registro,funeraria,panteon,crematorio,fecha_nacimiento_difunto,hora_defuncion_certificada,lugar_defuncion,causa_de_muerte,pais_nacimiento_finado,entidad_nacimiento_finado,lugar_nacimiento,genero,INE_DIFUNTO,INE_FAMILIAR,INE_DIFUNTO_t,INE_FAMILIAR_t";
    //$sql .=") VALUES (";
    //$sql .=" '{$data_1}','{$data_2}','{$data_3}','{$data_4}','{$data_5}','{$data_6}','{$data_7}','{$data_8}','{$data_9}','{$data_10}','{$data_11}','{$data_12}','{$data_13}','{$data_14}','{$data_15}','{$data_17}','{$data_18}','{$data_19}','{$data_20}','{$new_name}','{$dir}','{$G1}','{$G2}','{$date}','{$data_21}','{$data_22}','{$data_23}','{$data_24}','{$data_25}','{$data_26}','{$data_27}','{$data_28}','{$data_29}','{$data_30}','{$data_31}','{$data_32}','{$data_33}','{$data_34}','{$data_35}','{$data_36}'";
    //$sql .=")"; 
    //return find_by_sql($sql);
  //}
?>
