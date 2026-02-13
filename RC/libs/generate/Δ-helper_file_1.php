<?php
  $sign           = remove_junk($user['sign_image']);
  $sign           = $sign.'.png';
  $concept        = find_concept_Δ($data_4);
  $useraddt       = find_user_Δ($useradd);          foreach ($useraddt as $ust):  $useradd_t      =  remove_junk($ust['usadd']); endforeach;
  $position       = find_position_Δ($usposition);   foreach ($position as $pos):  $userposition_t =  remove_junk($pos['us_enc']); endforeach;
  $dependencies   = find_connect_active('d_dependencies',$data_21);   
  foreach ($dependencies as $depend):  
    $data_21_d          =  remove_junk($depend['dep_name']);
    $data_21_submitted  =  remove_junk($depend['submitted']);
  endforeach;
  if($data_10 === '0'){$date_ofi ='';}
  if($data_10 === '1'){$date_ofi ='Monterrey, Nuevo León a '.$date_g.'.';}
  if($data_11 === '1'){$data_11_f ='el';}
  if($data_11 === '2'){$data_11_f ='la';}
  if($data_15 === '1'){$data_15_f ='el';}
  if($data_15 === '2'){$data_15_f ='la';}
  if($data_21_submitted === '0'){$data_21_s ='';}
  if($data_21_submitted === '1'){$data_21_s ='del';}
  if($data_21_submitted === '2'){$data_21_s ='de la';}
  if($data_21_submitted === '3'){$data_21_s ='en la';}

  $data_depende = ' '.$data_21_s.' '.$data_21_d.' ';
  
  if($data_21 === '0'){$data_depende = '';}
  if($data_21 <> '0'){$data_depende = ' '.$data_21_s.' '.$data_21_d.' ';}


  if($select_type === '1'){$type ='Particular';}
  if($select_type === '2'){$type ='Dependencia';}
  if($select_type === '3'){$type ='Covid';}
  if($select_type === '4'){$type ='Modulo 10';}
  if($select_type === '5'){$type ='Matrimoniso Colectivos';}

  $data_15_submitted  =  $data_15;
  if($data_15_submitted === '0'){$data_us_par ='';}
  if($data_15_submitted === '1'){$data_us_par =' y solicitado por el '.$data_16.' '.$data_17.' '.$data_18.' '.$data_19.'';}
  if($data_15_submitted === '2'){$data_us_par =' y solicitado por la '.$data_16.' '.$data_17.' '.$data_18.' '.$data_19.'';}

  $date_mouth = date_mouth('2023-'.$data_13.'-01 12:00:00');
  $date_year = read_dateyear($data_14.'-01-01 12:00:00');
  foreach ($concept as $con):
    if($data_20 <= '1'){ $data_4_t =  remove_junk($con['con_name']);
      if($data_22 === '0'){$data_us_sub = ' (Se requiere Usuario subsidiado) ';} else {$data_us_sub = ' '.$data_15_f.' '.$data_16.' '.$data_17.' '.$data_18.' '.$data_19.'';}
      if($data_22 === '1'){$data_us_sub = ' '.$data_15_f.' '.$data_16.' '.$data_17.' '.$data_18.' '.$data_19.'';}
    }
    if($data_20 > '1'){$data_4_t =  remove_junk($con['con_name_plural']);
      if($data_22 === '0'){$data_us_sub = ' ';}
      if($data_22 === '1'){$data_us_sub = ' '.$data_15_f.' '.$data_16.' '.$data_17.' '.$data_18.' '.$data_19.'';}
    }
  endforeach;
  $data_us_applicant = ' '.$data_5.' '.$data_6.' '.$data_7.' '.$data_8.'';

  // $nombreImagen_b = "libs/images/pru/DNV.png";
  // $imagenBase64_b = "data:image/png;base64," . base64_encode(file_get_contents($nombreImagen_b));

  $nombreImagen_1 = "libs/images/rep/rc-logo-rep-3.svg";
  $imagenBase64_1 = "data:image/svg;base64," . base64_encode(file_get_contents($nombreImagen_1));

  $nombreImagen_2 = "libs/images/rep/rc-logo-rep-2.svg";
  $imagenBase64_2 = "data:image/svg;base64," . base64_encode(file_get_contents($nombreImagen_2));

  $nombreImagen_3 = "libs/images/rep/escudo-nl2.svg";
  $imagenBase64_3 = "data:image/svg;base64," . base64_encode(file_get_contents($nombreImagen_3));

  $nombreImagen_4 = "libs/images/rep/rc-logo-rep-footer.svg";
  $imagenBase64_4 = "data:image/svg;base64," . base64_encode(file_get_contents($nombreImagen_4));

  $imagenBase64_5 = "data:image/png;base64," . base64_encode(file_get_contents($sign));
?>