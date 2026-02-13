<?php
  $date             = make_date(); //Fecha
  $Month            = date('m');
  $Year             = date('Y');
  
  $data_01           = $doc_sub_reply['id'];
  $data_02           = $doc_sub_reply['g_m_temp'];
  //$data_03           = $doc_sub_reply['g_mail'];
  $data_04           = $doc_sub_reply['g_tinhu'];
  $data_05           = $doc_sub_reply['g_name_f'];
  $data_06           = $doc_sub_reply['g_appat_f'];
  $data_07           = $doc_sub_reply['g_apmat_f'];
  $data_08           = $doc_sub_reply['g_marital_f'];
  $data_09           = $doc_sub_reply['g_date_def'];
  $data_fetch        = date("d/m/Y", strtotime($doc_sub_reply["g_date_def"]));
  $data_10          = $doc_sub_reply['g_cert'];
  $data_11          = $doc_sub_reply['g_photo'];
  $data_12          = $doc_sub_reply['g_name'];
  $data_13          = $doc_sub_reply['g_appat'];
  $data_14          = $doc_sub_reply['g_apmat'];
  //$data_15          = $doc_sub_reply['g_phone'];
  //$data_16          = $doc_sub_reply['g_coment'];
  $data_17          = $doc_sub_reply['g_term_1'];
  $data_18          = $doc_sub_reply['g_term_2'];
  $data_19          = $doc_sub_reply['g_relationship'];
  $data_20          = $doc_sub_reply['g_folio'];
  $data_21          = $doc_sub_reply['fecha_registro'];
  $data_22          = $doc_sub_reply['funeraria'];
  $data_23          = $doc_sub_reply['panteon'];
  $data_24          = $doc_sub_reply['crematorio'];

  if($data_04 === 'Inhumado') 
  {$data_destiny  = $doc_sub_reply['panteon'];} 
  elseif($data_04 === 'Cremado') 
  {$data_destiny = $doc_sub_reply['crematorio'];}

  $data_t_00        = $doc_sub_reply['g_transfer'];
  $data_t_01        = $doc_sub_reply['g_date_regi'];
  $data_t_02        = $doc_sub_reply['g_no_ofi'];
  $data_t_03        = $doc_sub_reply['g_no_book'];
  $data_t_04        = $doc_sub_reply['g_no_cert'];
  $data_t_05        = $doc_sub_reply['g_location'];
  $data_t_06        = $doc_sub_reply['g_municipality'];
  $data_t_07        = $doc_sub_reply['g_entity_fed'];


  $data__fetch_v    = $doc_sub_reply['g_data_v'];
  $data_33          = $doc_sub_reply['INE_DIFUNTO'];
  $data_34          = $doc_sub_reply['INE_FAMILIAR'];
  $data_35          = $doc_sub_reply['INE_DIFUNTO_t'];
  $data_36          = $doc_sub_reply['INE_FAMILIAR_t'];

  $qr_data = 'NombreDifunto:'.$data_5.''.$data_6.''.$data_7.'folio:'.$data_20.'OFICIAL 10 DEL REGISTRO CIVIL-LIC. JUSTO LUIS BARAGAN HERNANDEZ';
?>