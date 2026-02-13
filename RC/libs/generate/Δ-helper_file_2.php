<?php
  // use Dompdf\Dompdf;
  // use Dompdf\Options;
  $sign       = remove_junk(ucfirst($user['sign_image']));
  $sign       = $sign.'.png';
  $concept    = find_concept_Δ($data_4);
  $useraddt   = find_user_Δ($useradd);          foreach ($useraddt as $ust):  $useradd_t      =  remove_junk($ust['usadd']); endforeach;
  $position   = find_position_Δ($usposition);   foreach ($position as $pos):  $userposition_t =  remove_junk($pos['us_enc']); endforeach;
  $dependencies   = find_connect_active('d_dependencies',$data_21);   
  foreach ($dependencies as $depend):  
    $data_21_submitted  =  remove_junk($depend['submitted']);
    $data_name_dep      =  remove_junk($depend['dep_name']);
  endforeach;
  $date_ofi_old ='Monterrey, Nuevo León a '.$date_g.'.';
  $date_ofi ='';
  $date_mouth = date_mouth('2023-'.$data_13.'-01 12:00:00');
  $date_year = read_dateyear($data_14.'-01-01 12:00:00');
  foreach ($concept as $con):
    if($data_20 <= '1'){
      // $data_20 = ' ';
      $data_4_t =  remove_junk($con['con_name']);
    }
    if($data_20 > '1'){
      // $data_20 =' '.$data_20.' ';
      $data_4_t =  remove_junk($con['con_name_plural']);
    }
  endforeach;

  $sql_NoOficio = ["","DT-PF-55/2025","DT-PF-56/2025","DT-PF-57/2025","DT-PF-58/2025","DT-PF-59/2025","DT-PF-60/2025"];
  $trimNoOfi = trim($data_4_NO);

  // if($trimNoOfi<=6){
  //   $NoOficioFinal = $sql_NoOficio[$trimNoOfi];
  // }
  // foreach ($sql_NoOficio as $key => $noOfi) {
  //   if($trimNoOfi === $noOfi){
  //     $NoOficioFinal = $trimNoOfi;
  //   }
  // }

  if($trimNoOfi <= 6){
    if($results['data_year'] === '2026'){
      $temp = get_sub_nums(remove_junk($trimNoOfi)); 
      $NoOficioFinal = $temp[0]['ofi_num'];
    }else{
      $NoOficioFinal = $sql_NoOficio[$trimNoOfi];
    }
  }else{
    $NoOficioFinal = $trimNoOfi;
  }


  $data_21_d = remove_junk($depend['dep_name']);
  if($data_21_submitted === '0'){$data_dependence ='';}
  if($data_21_submitted === '1'){$data_dependence ='del '.$data_name_dep.'';}
  if($data_21_submitted === '2'){$data_dependence ='de la '.$data_name_dep.'';}
  if($data_21_submitted === '3'){$data_dependence ='en la '.$data_name_dep.'';}

  if($data_11 === '1'){$data_11_f ='el';}
  if($data_11 === '2'){$data_11_f ='la';}

  if(empty($data_9)){$data_position ='';}//Posision
  if(isset($data_9)){$data_position =' '.$data_9.' ';}

  $data_us_applicant = ' '.$data_5.' '.$data_6.' '.$data_7.' '.$data_8.''.$data_position.''.$data_dependence.'';


  $data_15_submitted  =  $data_15;
  if($data_15_submitted === '0'){$data_us_par ='';}
  if($data_15_submitted === '1'){$data_us_par =' y solicitado por el '.$data_16.' '.$data_17.' '.$data_18.' '.$data_19.'';}//Nombre de que presenta la Solicitud
  if($data_15_submitted === '2'){$data_us_par =' y solicitado por la '.$data_16.' '.$data_17.' '.$data_18.' '.$data_19.'';}

  $redaccion = NULL;
  //Tabla de Oficios (Cambiar a tabla sql en un futuro.)
  if($area === '21'){
          if($trimNoOfi === $sql_NoOficio[1] || $trimNoOfi === "1"){//55
      $redaccion = "por el concepto en el cual la peticíon sea solicitada por la Autoridad Pública del Estado";
    }else if($trimNoOfi === $sql_NoOficio[2] || $trimNoOfi === "2"){//56
      $redaccion = "por el concepto de personas de escasos recursos";
    }else if($trimNoOfi === $sql_NoOficio[3] || $trimNoOfi === "3"){//57
      $redaccion = "por concepto solicitados a través del Sistema para el Desarollo Integral del la Familia del estado de Nuevo Leon (DIF), asi como los diversos DIF Municipales";
    }else if($trimNoOfi === $sql_NoOficio[4] || $trimNoOfi === "4"){//58
      $redaccion = "para personas que lo soliciten en los programas de brigadas y matrimonios colectivos realizados por el Poder Ejecutivo del Estado de Nuevo León, el Poder Judicial del Estado de Nuevo León, los Municipios del Estado de Nuevo León";
    }else if($trimNoOfi === $sql_NoOficio[5] || $trimNoOfi === "5"){//59
      $redaccion = "por concepto de Inscripción de Actas de Inscripción de Sentencias relativas a la Declaración Judicial de Ausencia y/o Presunción de Muerte";
    }else if($trimNoOfi === $sql_NoOficio[6] || $trimNoOfi === "6"){//60
      $redaccion = "por el concepto de inscripción de actas de defunción que sean solicitadas por autoridades de la Fiscalía General de Justicia del Estado de Nuevo León respecto al fallecimiento de una persona no identificada o identificada no reclamada";
    }else{
      $redaccion = "por el concepto de personas de escasos recursos";
    }
  }
  if($area === '4'){
          if($trimNoOfi === $sql_NoOficio[1] || $trimNoOfi === "1"){//55
      $redaccion = "sirve para considerar que las peticiones son realizadas por Autoridad Pública";
    }else if($trimNoOfi === $sql_NoOficio[2] || $trimNoOfi === "2"){//56
      $redaccion = "sirve para considerar que las peticiones son realizadas por ciudadanos que no cuentan con recursos económicos";
    }else if($trimNoOfi === $sql_NoOficio[3] || $trimNoOfi === "3"){//57
      $redaccion = "srive para considerar que las peticiones son realizadas por el Sistema para el Desarrollo Integral de la Familia del Estado de Nuevo León (DIF), así como los diversos DIF Municipales";
    }else if($trimNoOfi === $sql_NoOficio[4] || $trimNoOfi === "4"){//58
      $redaccion = "sirve para considerar que las peticiones son realizadas por ciudadanos que no cuentan con recursos económicos, para personas que lo soliciten en los programas de brigadas y matrimonios colectivos realizados por el Poder Ejecutivo del Estado de Nuevo León, el Poder Judicial del Estado de Nuevo León, los Municipios del Estado de Nuevo León";
    }else if($trimNoOfi === $sql_NoOficio[5] || $trimNoOfi === "5"){//59
      $redaccion = "sirve para considerar que las peticiones son realizadas por Inscripción de Actas de Inscripción de Sentencias relativas a la Declaración Judicial de Ausencia y/o Presunción de Muerte, lo anterior cuando sean ordenadas por el Poder Judicial en los Procedimientos de Declaración de Ausencia por Desaparición. ";
    }else if($trimNoOfi === $sql_NoOficio[6] || $trimNoOfi === "6"){//60
      $redaccion = "por el concepto de inscripción de actas de defunción que sean solicitadas por autoridades de la Fiscalía General de Justicia del Estado de Nuevo León respecto al fallecimiento de una persona no identificada o identificada no reclamada";
    }else{
      $redaccion = "sirve para considerar que las peticiones son realizadas por ciudadanos que no cuentan con recursos económicos";
    }
  }
  if($area === '18'){
          if($data_4 === '8' || $data_4 === '9'){//Rectificacion, Aclaracion
      $redaccion = "respecto al impacto registral frente a las Oficialías, al efecto, se considera que no existe inconveniente registral para la tramitación del procedimiento solicitado, dejando bajo responsabilidad estricta del Oficial la adhesión de las respectivas anotaciones en su Libro, lo cual será vigilado bajo el procedimiento respectivo";
    }else if($data_4 === '11'){
      $redaccion = "respecto al impacto registral frente a las Oficialías, al efecto, se considera que no existe inconveniente registral para la tramitación del procedimiento solicitado, dejando bajo responsabilidad estricta del Oficial el cumplimiento de la resolución administrativa que emita la Dirección General del Registro Civil del Estado de Nuevo León para la inscripción extemporánea del Acta de Nacimiento, así mismo integre el respectivo apéndice conforme al artículo 45 del Código Civil para el Estado de Nuevo León";
    }else if($data_4 === '12' || $data_4 === '18' || $data_4 === '19' || $data_4 === '22' || $data_4 === '23' || $data_4 === '24'){
      $redaccion = "respecto al impacto registral frente a las Oficialías, al efecto, se considera que no existe inconveniente registral para la elaboración de la respectiva constancia, para su elaboración se podrán apoyar en cualquier momento de la información realizada por Oficialías y la base de datos de la Dirección General del Registro Civil del Estado que integra dichos actos";
    }else if($data_4 === '10' || $data_4 === '13' || $data_4 === '14' || $data_4 === '15' || $data_4 === '16' || $data_4 === '21' || $data_4 === '25'){
      $redaccion = "respecto al impacto registral frente a las Oficialías, al efecto, se considera que no existe inconveniente registral para la elaboración de las anotaciones marginales, incluso ello servirá para la seguridad jurídica en la información del archivo de las Oficialías";
    }else{
      $redaccion = NULL;
    }
  }

  // $nombreImagen_b = "libs/images/pru/DNV.png";
  // $imagenBase64_b = "data:image/png;base64," . base64_encode(file_get_contents($nombreImagen_b));
  $nombreImagen_1 = "libs/images/rep/rc-logo-rep-3.svg";
  // $imagenBase64_1 = "data:image/svg;base64," . base64_encode(file_get_contents($nombreImagen_1));
  $nombreImagen_2 = "libs/images/rep/rc-logo-rep-2.svg";
  // $imagenBase64_2 = "data:image/svg;base64," . base64_encode(file_get_contents($nombreImagen_2));
  $nombreImagen_3 = "libs/images/rep/escudo-nl2.svg";
  // $imagenBase64_3 = "data:image/svg;base64," . base64_encode(file_get_contents($nombreImagen_3));
  $nombreImagen_4 = "libs/images/rep/rc-logo-rep-footer.svg";
  // $imagenBase64_4 = "data:image/svg;base64," . base64_encode(file_get_contents($nombreImagen_4));
  // $imagenBase64_5 = "data:image/png;base64," . base64_encode(file_get_contents($sign));
?>