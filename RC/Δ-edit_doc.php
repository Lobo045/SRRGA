<?php
  $page_title = 'Edicion';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user         = current_user();
  $usfix        = remove_junk(ucfirst($user['id']));

  //$recent_model = find_recent_product_added('4');
  $recent_model = join_docs_table_recent_Δ();
  $all_typedoc  = find_allactive('d_type_doc');
  $us_edit      = $_SESSION["user_id"];
  $doc_edit     = find_by_id('D_cont_doc',(int)$_GET['id']);
  $select_type  = $_GET['type'];
  $all_concept  = find_d_type_concept('1');
  $all_depend   = find_allactive('d_dependencies');
  $useradd      = $_SESSION["user_id"];
  $usposition   = remove_junk(ucfirst($user['user_carg']));
  // PDF Lamada y Guardado
  $dir          = remove_junk($doc_edit['file_dir_i']);
  $name         = remove_junk($doc_edit['file_name_i']);
  $dir_doc      = $dir.'/'.$name;
  $date         = make_date(); //Fecha
  $date_g       = date_full($date);
  $Month        = date('m');
  $Year         = date('Y');

  $year_input   = date('Y');
  $year_input_1 = ($year_input-1);
  $year_input_2 = ($year_input-2);
  $year_input_3 = ($year_input-3);
  $year_input_4 = ($year_input-4);

  $year_input_b   = date('Y');
  $year_input_1_b = ($year_input_b-1);
  $year_input_2_b = ($year_input_b-2);
  $year_input_3_b = ($year_input_b-3);
  $year_input_4_b = ($year_input_b-4);
?>

<?php 
$docs_count = join_Δ_sum_docs($doc_edit['id']);  foreach ($docs_count as $rdocs): if ($rdocs['docs'] === '0') echo '0'; elseif ($rdocs['docs'] > '0');  endforeach;
if($rdocs['docs'] === '0' AND $doc_edit['us_add'] === $usfix){echo'';}

elseif ($doc_edit['us_add'] <> $usfix)
{$session->msg('d','No es el usuario que solicita.'); 
  redirect('Δ-control_data_requests',false);}

elseif ($rdocs['docs'] > '0')
{$session->msg('d','hay oficios presentados en la Solicitud, no se puede modificar.'); 
  redirect('Δ-control_data_requests',false);}
?>

<?php // Update
  if($select_type === '1'){
      if(isset($_POST['submit'])){
      $req_fields   = array('data-1','data-2','data-3');
      validate_fields($req_fields);
      if(empty($errors)){
      $id       = $doc_edit['id'];
      $data_1   = remove_junk($db->escape($_POST['data-1']));   //Asunto
      $data_2   = remove_junk($db->escape($_POST['data-2']));   //Descripcion
      $data_3   = remove_junk($db->escape($_POST['data-3']));   //No Oficio
      
      $data_22_check = remove_junk($db->escape($_POST['data-22'])); // Data Check 1
      if(empty(remove_junk($db->escape($_POST['data-22'])))){
        $data_22 = '0'; // Data Check 1
      }
      if($data_22_check === '1'){
        $data_22 = remove_junk($db->escape($_POST['data-22'])); // Data Check 1
      }
      if($doc_edit['data_type'] === '1'){//Particular
        $data_4 = remove_junk($db->escape($_POST['data-4'])); //Concepto
        $data_5   = remove_junk($db->escape($_POST['data-5']));   //Titulo
        $data_6   = remove_junk($db->escape($_POST['data-6']));   //Nombre del Particula
        $data_7   = remove_junk($db->escape($_POST['data-7']));   //Apellido Paterno
        $data_8   = remove_junk($db->escape($_POST['data-8']));   //Apellido Materno
        $data_9   = NULL;
        $data_12  = NULL;
        $data_13  = remove_junk($db->escape($_POST['data-13'])); // Mes
        $data_14  = remove_junk($db->escape($_POST['data-14'])); // Año
        $data_15  = NULL; // El o LA Sub
        $data_16  = NULL; // Titulo Sub
        $data_17  = NULL; // Nombre Sub
        $data_18  = NULL; // Apellido Pat Sub
        $data_19  = NULL; // Apellido Mat Sub
        $data_20  = remove_junk($db->escape($_POST['data-20'])); // Cantidad de Subsidios
        $data_21  = '0'; // Dependencias
      }
      if ($doc_edit['data_type'] === '2'){//Dependencia
        $data_4     = remove_junk($db->escape($_POST['data-4'])); //Concepto
        $data_5     = remove_junk($db->escape($_POST['data-5']));   //Titulo
        $data_6     = remove_junk($db->escape($_POST['data-6']));   //Nombre del Particula
        $data_7     = remove_junk($db->escape($_POST['data-7']));   //Apellido Paterno
        $data_8     = remove_junk($db->escape($_POST['data-8']));   //Apellido Materno
        $data_9     = remove_junk($db->escape($_POST['data-9'])); //Puesto del Particular
        $data_12    = remove_junk($db->escape($_POST['data-12']));
        $data_13    = remove_junk($db->escape($_POST['data-13'])); // Mes
        $data_14    = remove_junk($db->escape($_POST['data-14'])); // Año
        if($data_22 === '1'){
          $data_15  = remove_junk($db->escape($_POST['data-15'])); // El o LA Sub
          $data_16  = remove_junk($db->escape($_POST['data-16'])); // Titulo Sub
          $data_17  = remove_junk($db->escape($_POST['data-17'])); // Nombre Sub
          $data_18  = remove_junk($db->escape($_POST['data-18'])); // Apellido Pat Sub
          $data_19  = remove_junk($db->escape($_POST['data-19'])); // Apellido Mat Sub
          }
        else{
          $data_15  = NULL; // El o LA Sub
          $data_16  = NULL; // Titulo Sub
          $data_17  = NULL; // Nombre Sub
          $data_18  = NULL; // Apellido Pat Sub
          $data_19  = NULL; // Apellido Mat Sub
        }
        $data_20    = remove_junk($db->escape($_POST['data-20'])); // Cantidad de Subsidios
        $data_21    = remove_junk($db->escape($_POST['data-21'])); // Dependencias
      }
      if($doc_edit['data_type'] === '3'){//Covid
        $data_4 = '2'; //Concepto
        $data_5   = remove_junk($db->escape($_POST['data-5']));   //Titulo
        $data_6   = remove_junk($db->escape($_POST['data-6']));   //Nombre del Particula
        $data_7   = remove_junk($db->escape($_POST['data-7']));   //Apellido Paterno
        $data_8   = remove_junk($db->escape($_POST['data-8']));   //Apellido Materno
        $data_9   = remove_junk($db->escape($_POST['data-9']));
        $data_12  = remove_junk($db->escape($_POST['data-12'])); //No. Subcidio de Dependencia
        $data_13  = remove_junk($db->escape($_POST['data-13'])); // Mes
        $data_14  = remove_junk($db->escape($_POST['data-14'])); // Año
        $data_15  = remove_junk($db->escape($_POST['data-15'])); // El o LA Sub
        $data_16  = remove_junk($db->escape($_POST['data-16'])); // Titulo Sub
        $data_17  = remove_junk($db->escape($_POST['data-17'])); // Nombre Sub
        $data_18  = remove_junk($db->escape($_POST['data-18'])); // Apellido Pat Sub
        $data_19  = remove_junk($db->escape($_POST['data-19'])); // Apellido Mat Sub
        $data_20  = remove_junk($db->escape($_POST['data-20'])); // Cantidad de Subsidios
        $data_21  = remove_junk($db->escape($_POST['data-21'])); // Dependencias
      }
      if($doc_edit['data_type'] === '4'){//Modulos
        $data_4 = '2'; //Conceptoddd
        $data_5   = remove_junk($db->escape($_POST['data-5']));   //Titulo
        $data_6   = remove_junk($db->escape($_POST['data-6']));   //Nombre del Particula
        $data_7   = remove_junk($db->escape($_POST['data-7']));   //Apellido Paterno
        $data_8   = remove_junk($db->escape($_POST['data-8']));   //Apellido Materno
        $data_9 = remove_junk($db->escape($_POST['data-9']));
        $data_12 = remove_junk($db->escape($_POST['data-12']));
        $data_13 = remove_junk($db->escape($_POST['data-13'])); // Mes
        $data_14 = remove_junk($db->escape($_POST['data-14'])); // Año
        $data_15 = NULL; // El o LA Sub
        $data_16 = NULL; // Titulo Sub
        $data_17 = NULL; // Nombre Sub
        $data_18 = NULL; // Apellido Pat Sub
        $data_19 = NULL; // Apellido Mat Sub
        $data_20 = remove_junk($db->escape($_POST['data-20'])); // Cantidad de Subsidios
        $data_21 = '1'; // Dependencias
      }
      if($doc_edit['data_type'] === '5'){//Matrimonios Colectivos
        $data_4 = '3'; //Concepto
        $data_5   = remove_junk($db->escape($_POST['data-5']));   //Titulo
        $data_6   = remove_junk($db->escape($_POST['data-6']));   //Nombre del Particula
        $data_7   = remove_junk($db->escape($_POST['data-7']));   //Apellido Paterno
        $data_8   = remove_junk($db->escape($_POST['data-8']));   //Apellido Materno
        $data_9 = remove_junk($db->escape($_POST['data-9'])); //Puesto del Particular
        $data_12 = remove_junk($db->escape($_POST['data-12']));
        $data_13 = remove_junk($db->escape($_POST['data-13'])); // Mes
        $data_14 = remove_junk($db->escape($_POST['data-14'])); // Año
        $data_15 = NULL; // El o LA Sub
        $data_16 = NULL; // Titulo Sub
        $data_17 = NULL; // Nombre Sub
        $data_18 = NULL; // Apellido Pat Sub
        $data_19 = NULL; // Apellido Mat Sub
        $data_20 = remove_junk($db->escape($_POST['data-20'])); // Cantidad de Subsidios
        $data_21 = remove_junk($db->escape($_POST['data-21'])); // Dependencias
      }
      if($doc_edit['data_type'] === '6'){
        $data_4     = remove_junk($db->escape($_POST['data-4']));   //Concepto
        $data_5     = remove_junk($db->escape($_POST['data-5']));   //Titulo
        $data_6     = remove_junk($db->escape($_POST['data-6']));   //Nombre del Particula
        $data_7     = remove_junk($db->escape($_POST['data-7']));   //Apellido Paterno
        $data_8     = remove_junk($db->escape($_POST['data-8']));   //Apellido Materno
        $data_9     = remove_junk($db->escape($_POST['data-9']));   //Puesto del Particular
        $data_12    = NULL;                                         //Oficio dependencia
        $data_13    = remove_junk($db->escape($_POST['data-13']));  // Mes
        $data_14    = remove_junk($db->escape($_POST['data-14']));  // Año
        $data_15    = NULL;                                         // El o LA Sub
        $data_16    = NULL;                                         // Titulo Sub
        $data_17    = NULL;                                         // Nombre Sub
        $data_18    = NULL;                                         // Apellido Pat Sub
        $data_19    = NULL; // Apellido Mat Sub
        $data_20    = remove_junk($db->escape($_POST['data-20'])); // Cantidad de Subsidios
        $data_21    = NULL; // Dependencias
      }
      if ($doc_edit['data_type'] === '7'){//Dependencia
        $data_4     = remove_junk($db->escape($_POST['data-4'])); //Concepto
        $data_5     = remove_junk($db->escape($_POST['data-5']));   //Titulo
        $data_6     = remove_junk($db->escape($_POST['data-6']));   //Nombre del Particula
        $data_7     = remove_junk($db->escape($_POST['data-7']));   //Apellido Paterno
        $data_8     = remove_junk($db->escape($_POST['data-8']));   //Apellido Materno
        $data_9     = remove_junk($db->escape($_POST['data-9'])); //Puesto del Particular
        $data_12    = remove_junk($db->escape($_POST['data-12']));
        $data_13    = remove_junk($db->escape($_POST['data-13'])); // Mes
        $data_14    = remove_junk($db->escape($_POST['data-14'])); // Año
        if($data_22 === '1'){
          $data_15  = remove_junk($db->escape($_POST['data-15'])); // El o LA Sub
          $data_16  = remove_junk($db->escape($_POST['data-16'])); // Titulo Sub
          $data_17  = remove_junk($db->escape($_POST['data-17'])); // Nombre Sub
          $data_18  = remove_junk($db->escape($_POST['data-18'])); // Apellido Pat Sub
          $data_19  = remove_junk($db->escape($_POST['data-19'])); // Apellido Mat Sub
          }
        else{
          $data_15  = NULL; // El o LA Sub
          $data_16  = NULL; // Titulo Sub
          $data_17  = NULL; // Nombre Sub
          $data_18  = NULL; // Apellido Pat Sub
          $data_19  = NULL; // Apellido Mat Sub
        }
        $data_20    = remove_junk($db->escape($_POST['data-20'])); // Cantidad de Subsidios
        $data_21    = remove_junk($db->escape($_POST['data-21'])); // Dependencias
      }


      $date_year   = remove_junk($doc_edit['data_year']);
      $date_turn   = remove_junk($doc_edit['data_turn']);

      $concept_abb  = find_data_incert('d_type_concept',$data_4);//Busqueda para Incertar
      $c_abb        = $concept_abb['con_name_abb'];
      $data_id_int  = "S/".$c_abb."/".$date_turn."/".$date_year; //Numero de Oficio Automatico

      $data_10  = '0';  //  poner Fecha
      $data_11  = remove_junk($db->escape($_POST['data-11']));  //  El o La
    
        if(update_docs_Δ_a_1($id,$data_id_int,$date_turn,$data_1,$data_2,$data_3,$data_4,$data_5,$data_6,$data_7,$data_8,$data_9,$us_edit,$date,$data_10,$data_11,$data_12,$data_13,$data_14,$data_15,$data_16,$data_17,$data_18,$data_19,$data_20,$data_21,$data_22)){
          $select_type = $doc_edit['data_type'];
          // include ('libs\generate\Δ-generate_doc_1.php');
          // if (!file_exists($new_name)) {mkdir($dir, 0777, true);}
          //     $bytes = file_put_contents($dir."/".$name, $contenido);
          $d_cout_doc = get_pdf_id($id);
          $id_pdf  = $d_cout_doc[0]['pdf_id'];

          include('libs\generate\Δ-helper_file_1.php');

          $data_201    = $d_cout_doc[0]['data_service_n']; // Cantidad de Subsidios

          global $db;
          $sql  = "UPDATE d_cont_pdf";
          $sql .=" SET ";
          $sql .=" select_type = {$select_type}, useradd_t = '{$useradd_t}',userposition_t = '{$userposition_t}', data_id_int= '{$data_id_int}', date_ofi = '{$date_ofi}', data_4_t = '{$data_4_t}', data_9 = '{$data_9}', data_11_f = '{$data_11_f}',  data_12 = '{$data_12}', data_20 = '{$data_201}',  data_us_applicant = '{$data_us_applicant}',  data_depende = '{$data_depende}',  data_us_sub = '{$data_us_sub}',  data_us_par = '{$data_us_par}',  date_mouth = '{$date_mouth}',  date_year = '{$date_year}'";
          $sql .=" where id = {$id_pdf}";
          $db->query($sql);

          //edit d_cont_pdf where id = $id_pdf

          $session->msg('s',"Documento Editado exitosamente. ");
          redirect('Δ-control_data_requests', false);
        } else {
          $session->msg('d',' Lo siento, registro falló.');
          redirect('Δ-edit_doc?id='.$doc_edit['id'].'&type=1', false);
        }
      } else{
      $session->msg("d", $errors);
        redirect('Δ-edit_doc?id='.$doc_edit['id'].'&type=1',false);
      }
    }
  }

  if($select_type === '2'){
    if(isset($_POST['submit'])){
    $req_fields   = array('data-1');
    validate_fields($req_fields);
    if(empty($errors)){
    $id       = $doc_edit['id'];
    $data_1   = remove_junk($db->escape($_POST['data-1']));   //Tipo
    $data_3   = remove_junk($db->escape($_POST['data-3']));//No Oficio
    $data_5   = $doc_edit['data_per'];   //Titulo
    $data_6   = $doc_edit['data_name'];   //Nombre del Particula
    $data_7   = $doc_edit['data_appat'];   //Apellido Paterno
    $data_8   = $doc_edit['data_apmat'];   //Apellido Materno
    if($data_1 === '1'){// Particular
      $data_4 = NULL; //Concepto
      $data_9 = NULL;
      $data_12 = NULL;
      $data_13 = NULL; // Mes
      $data_14 = NULL; // Año
      $data_15 = NULL; // El o LA Sub
      $data_16 = NULL; // Titulo Sub
      $data_17 = NULL; // Nombre Sub
      $data_18 = NULL; // Apellido Pat Sub
      $data_19 = NULL; // Apellido Mat Sub
      $data_20 = NULL; // Cantidad de Subsidios
      $data_21 = NULL; // Dependencias
    }
    if($data_1 === '2'){//Dependencia
      $data_4 = NULL; //Concepto
      $data_9 = remove_junk($db->escape($_POST['data-9']));
      $data_12 = remove_junk($db->escape($_POST['data-12']));
      $data_13 = NULL;  // Mes
      $data_14 = NULL;  // Año
      $data_15 = $doc_edit['data_submitted_sub']; // El o LA Sub
      $data_16 = $doc_edit['data_per_sub']; // Titulo Sub
      $data_17 = $doc_edit['data_name_sub']; // Nombre Sub
      $data_18 = $doc_edit['data_appat_sub']; // Apellido Pat Sub
      $data_19 = $doc_edit['data_per_sub']; // Apellido Mat Sub
      $data_20 = NULL; // Cantidad de Subsidios
    }
    if($data_1 === '3'){//Covid
      $data_4 = '2'; //Concepto
      $data_9 = remove_junk($db->escape($_POST['data-9']));
      $data_12 = remove_junk($db->escape($_POST['data-12']));
      $data_20 = NULL; // Cantidad de Subsidios
    }
    if($data_1 === '4'){//Modulos
      $data_4 = '2'; //Concepto
      $data_9 = remove_junk($db->escape($_POST['data-9']));
      $data_12 = NULL;
      $data_13 = remove_junk($db->escape($_POST['data-13'])); // Mes
      $data_14 = remove_junk($db->escape($_POST['data-14'])); // Año
      $data_15 = NULL; // El o LA Sub
      $data_16 = NULL; // Titulo Sub
      $data_17 = NULL; // Nombre Sub
      $data_18 = NULL; // Apellido Pat Sub
      $data_19 = NULL; // Apellido Mat Sub
      $data_20 = remove_junk($db->escape($_POST['data-20'])); // Cantidad de Subsidios
    }
    if($data_1 === '5'){//Matrimonios Colectivos
      $data_4 = '3'; //Concepto
      $data_9 = remove_junk($db->escape($_POST['data-9'])); //Puesto del Particular
      $data_12 = remove_junk($db->escape($_POST['data-12']));
      $data_13 = remove_junk($db->escape($_POST['data-13'])); // Mes
      $data_14 = remove_junk($db->escape($_POST['data-14'])); // Año
      $data_15 = NULL; // El o LA Sub
      $data_16 = NULL; // Titulo Sub
      $data_17 = NULL; // Nombre Sub
      $data_18 = NULL; // Apellido Pat Sub
      $data_19 = NULL; // Apellido Mat Sub
      $data_20 = NULL; // Cantidad de Subsidios
      $data_21 = remove_junk($db->escape($_POST['data-21'])); // Dependencias
    }
    if($data_1 === '6'){
      $data_4 = remove_junk($db->escape($_POST['data-4'])); //Concepto
      $data_9 = remove_junk($db->escape($_POST['data-9'])); //Puesto del Particular
      $data_12 = NULL; //Oficio dependencia
      $data_13 = remove_junk($db->escape($_POST['data-13'])); // Mes
      $data_14 = remove_junk($db->escape($_POST['data-14'])); // Año
      $data_15 = NULL; // El o LA Sub
      $data_16 = NULL; // Titulo Sub
      $data_17 = NULL; // Nombre Sub
      $data_18 = NULL; // Apellido Pat Sub
      $data_19 = NULL; // Apellido Mat Sub
      $data_20 = remove_junk($db->escape($_POST['data-20'])); // Cantidad de Subsidios
      $data_21 = NULL; // Dependencias
    }
    if($data_1 === '7'){//Dependencia
      $data_4 = NULL; //Concepto
      $data_9 = remove_junk($db->escape($_POST['data-9']));
      $data_12 = remove_junk($db->escape($_POST['data-12']));
      $data_13 = NULL;  // Mes
      $data_14 = NULL;  // Año
      $data_15 = $doc_edit['data_submitted_sub']; // El o LA Sub
      $data_16 = $doc_edit['data_per_sub']; // Titulo Sub
      $data_17 = $doc_edit['data_name_sub']; // Nombre Sub
      $data_18 = $doc_edit['data_appat_sub']; // Apellido Pat Sub
      $data_19 = $doc_edit['data_per_sub']; // Apellido Mat Sub
      $data_20 = NULL; // Cantidad de Subsidios
    }
      $data_10 = '0';  //  poner Fecha
      $data_13 = $doc_edit['mounth_doc']; // Mes
      $data_14 = $doc_edit['year_doc']; // Año
      $data_15 = $doc_edit['data_submitted_sub']; // El o LA Sub
      $data_16 = $doc_edit['data_per_sub']; // Titulo Sub
      $data_17 = $doc_edit['data_name_sub']; // Nombre Sub
      $data_18 = $doc_edit['data_appat_sub']; // Apellido Pat Sub
      $data_19 = $doc_edit['data_per_sub']; // Apellido Mat Sub
      $date     = make_date();
      if(update_docs_Δ_a_2($id,$data_1,$data_9,$us_edit,$date,$data_10,$data_12,$data_13,$data_14,$data_15,$data_16,$data_17,$data_18,$data_19,$data_20,$data_4)){
        if($data_1 === '1'){
          include ('libs\generate\Δ-generate_doc_1.php');
            if (!file_exists($new_name)) {mkdir($dir, 0777, true);}
                $bytes = file_put_contents($dir."/".$name, $contenido);
                $session->msg('s',"Tipo de Solicitud Cambiado, Favor rellene los datos Faltantes. ");
                redirect('Δ-edit_doc?id='.$doc_edit['id'].'&type=1', false);
        };
        if($data_1 === '2'){
          if(file_exists($dir_doc)){unlink($dir_doc);}
          $session->msg('s',"Tipo de Solicitud Cambiado, Favor rellene los datos Faltantes. ");
          redirect('Δ-edit_doc?id='.$doc_edit['id'].'&type=1', false);
        }
        if($data_1 === '3'){
          if(file_exists($dir_doc)){unlink($dir_doc);}
          $session->msg('s',"Tipo de Solicitud Cambiado, Favor rellene los datos Faltantes. ");
          redirect('Δ-edit_doc?id='.$doc_edit['id'].'&type=1', false);
        }
        if($data_1 === '4'){
          if(file_exists($dir_doc)){unlink($dir_doc);}
          $session->msg('s',"Tipo de Solicitud Cambiado, Favor rellene los datos Faltantes. ");
          redirect('Δ-edit_doc?id='.$doc_edit['id'].'&type=1', false);
        }
        if($data_1 === '5'){
          if(file_exists($dir_doc)){unlink($dir_doc);}
          $session->msg('s',"Tipo de Solicitud Cambiado, Favor rellene los datos Faltantes. ");
          redirect('Δ-edit_doc?id='.$doc_edit['id'].'&type=1', false);
        }
        if($data_1 === '6'){
          if(file_exists($dir_doc)){unlink($dir_doc);}
          $session->msg('s',"Tipo de Solicitud Cambiado, Favor rellene los datos Faltantes. ");
          redirect('Δ-edit_doc?id='.$doc_edit['id'].'&type=1', false);
        }
        if($data_1 === '7'){
          if(file_exists($dir_doc)){unlink($dir_doc);}
          $session->msg('s',"Tipo de Solicitud Cambiado, Favor rellene los datos Faltantes. ");
          redirect('Δ-edit_doc?id='.$doc_edit['id'].'&type=1', false);
        }
      } else {
        $session->msg('d',' Lo siento, registro falló.');
        redirect('Δ-edit_doc?id='.$doc_edit['id'].'&type=3', false);
      }
    } else{
    $session->msg("d", $errors);
      redirect('Δ-edit_doc?id='.$doc_edit['id'].'&type=3',false);
    }
    }
  }

  if($select_type === '3'){
    if(isset($_POST['submit'])){
      if(empty($errors)){
        $id       = $doc_edit['id'];
        $m_name   = remove_junk($doc_edit['name_mod']);
        $m_tdoc   = remove_junk($doc_edit['file_type_doc']);
        $m_filed  = remove_junk($doc_edit['file_des']);
        $date     = make_date(); //Fecha
        $Month    = date('m');
        $Year     = date('Y');
        $name     = remove_junk($doc_edit['file_name_a']);
        $dir_a      = remove_junk($doc_edit['file_dir_a']);
        $m_fir    = remove_junk($doc_edit['file_des']);
        $date     = make_date();
        $docs     = new Docs();
        $docs->edit_docs_Δ_a($id,$_FILES['file_upload'],$dir_a);
          if($docs->process_docs_update_Δ_a()){
            $session->msg('s',"Documento Editado exitosamente. ");
            //redirect('Δ-control_data_requests', false);
            redirect('Δ-edit_doc?id='.$doc_edit['id'].'&type=3', false);
          } else {
            $err = remove_junk($_FILES['file_upload']['error']);
            $session->msg('d',join($docs->errors));
            redirect('Δ-edit_doc?id='.$doc_edit['id'].'&type=3', false);
          }
      } else{
      $session->msg("d", $errors);
        redirect('Δ-edit_doc?id='.$doc_edit['id'].'&type=3',false);
      }
    }
  }
?>

<!-- Codigo Revision Final 04/10/2018-->
<?php include_once('layouts/header.php'); ?>

<script>
	function habilitar1(value){
		if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-1").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-1").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-2").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-2").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-3").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-3").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-4").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-4").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-5").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-5").disabled=true;
		}
	}
</script>

<div class="panel-body"><div class="row"><div class="col-md-12">
  <?php echo display_msg($msg); ?>
</div></div></div>

<?php if(empty($select_type)): ?>
  <?php // Botones ?>
  <div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong>
        <span class="glyphicon-panel glyphicon-th-list"></span>
        <span>Seleccionar:</span>
        </strong>
      </div>
      <div class="panel-body">
        <a href="Δ-edit_doc?id=<?php echo remove_junk($doc_edit['id']);?>&type=1" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Modificar Datos</a>
        <a href="Δ-edit_doc?id=<?php echo remove_junk($doc_edit['id']);?>&type=2" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Modificar Tipo</a>
        <a href="Δ-edit_doc?id=<?php echo remove_junk($doc_edit['id']);?>&type=3" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Modificar Archivo</a>
        <a class="btn btn-danger" href="Δ-control_data_requests"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Solicitudes</a>
      </div>
    </div>
  </div>
  </div>
<?php endif; ?>

<?php if($select_type === '1'): //Solo Vista Seleccion 1 Edicion Datos?>
  <form action="Δ-edit_doc?id=<?php echo $doc_edit['id']; ?>&type=1" method="POST" enctype="multipart/form-data">
    <?php if($doc_edit['data_type'] === '1'): ?>
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><strong><span class="glyphicon glyphicon-paperclip"></span> <span>Editar Documento</span></strong>
      <div class="pull-right">

      </div>
      </div>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 30%;">
        <label for="data-1">Asunto:</label>
        <input type="text" class="form-control" name="data-1" placeholder="asunto" title="Titulo para esta Solicitud (Limite 40 Letras)." data-toggle="tooltip" maxlength="40" value="<?php echo remove_junk($doc_edit['name_mod']);?>" required>
        </td>

        <td class="text-center" style="width: 20%;"></td>
      </table> 

      <table class="table">
        <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p></th></tr>
        <td class="text-center" style="width: 30%;">
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120" maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio." data-toggle="tooltip" required><?php echo remove_junk($doc_edit['file_des']);?></textarea>
        </td>
        </tr>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;">
          <label for="data-3">No. Subsidio:</label>
          <input type="text" class="form-control" name="data-3" placeholder="No." title="Identificador o Numero proporcionado por la dependencia que solicita." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['no_ofi']);?>" required>
        </td>
        <td class="text-center" style="width: 40%;"></td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 5%;">
          <label for="data-20">Cantidad:</label>
          <input type="text" class="form-control form-number" name="data-20" placeholder="No." title="Cantidad de Subsidios solicitados." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_service_n']);?>" required>
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Concepto:</label>
          <select class="form-control" name="data-4" placeholder="Seleccionar" max="200" required>
          <option value="">[Seleccionar]</option>
          <?php  foreach ($all_concept as $concept): ?>
          <option value="<?php echo (int)$concept['id'] ?>"<?php if($doc_edit['concept'] === $concept['id']): echo "selected"; endif; ?>>
          <?php echo $concept['con_name'] ?></option>
          <?php endforeach; ?>
          </select>
        </td>
        <td class="text-center" style="width: 5%;">
          <label for="data-13" class="control-label">Mes:</label>
          <select class="form-control" name="data-13" placeholder="Seleccionar" title="Correspondiente al Mes del Oficio" data-toggle="tooltip" required>
          <option value="" <?php if($doc_edit['mounth_doc'] === ''): echo "selected"; endif; ?>>[Seleccionar]</option>
          <option value="1" <?php if($doc_edit['mounth_doc'] === '1'): echo "selected"; endif; ?>>[01] - Enero</option>
          <option value="2" <?php if($doc_edit['mounth_doc'] === '2'): echo "selected"; endif; ?>>[02] - Febrero</option>
          <option value="3" <?php if($doc_edit['mounth_doc'] === '3'): echo "selected"; endif; ?>>[03] - Marzo</option>
          <option value="4" <?php if($doc_edit['mounth_doc'] === '4'): echo "selected"; endif; ?>>[04] - Abril</option>
          <option value="5" <?php if($doc_edit['mounth_doc'] === '5'): echo "selected"; endif; ?>>[05] - Mayo</option>
          <option value="6" <?php if($doc_edit['mounth_doc'] === '6'): echo "selected"; endif; ?>>[06] - Junio</option>
          <option value="7" <?php if($doc_edit['mounth_doc'] === '7'): echo "selected"; endif; ?>>[07] - Julio</option>
          <option value="8" <?php if($doc_edit['mounth_doc'] === '8'): echo "selected"; endif; ?>>[08] - Agosto</option>
          <option value="9" <?php if($doc_edit['mounth_doc'] === '9'): echo "selected"; endif; ?>>[09] - Septiembre</option>
          <option value="10" <?php if($doc_edit['mounth_doc'] === '10'): echo "selected"; endif; ?>>[10] - Octubre</option>
          <option value="11" <?php if($doc_edit['mounth_doc'] === '11'): echo "selected"; endif; ?>>[11] - Noviembre</option>
          <option value="12" <?php if($doc_edit['mounth_doc'] === '12'): echo "selected"; endif; ?>>[12] - Diciembre</option>
          </select>
        </td>

        <td class="text-center" style="width: 5%;">
          <label for="data-14" class="control-label">Año:</label>
          <select class="form-control" name="data-14" placeholder="Seleccionar" title="Correspondiente al Año del Oficio" data-toggle="tooltip" required>
          <option value="">[Seleccionar]</option>
          <option value="<?php echo $year_input_4 ?>" <?php if($doc_edit['year_doc'] === "$year_input_4"): echo "selected"; endif; ?>><?php echo $year_input_4 ?></option>
          <option value="<?php echo $year_input_3 ?>" <?php if($doc_edit['year_doc'] === "$year_input_3"): echo "selected"; endif; ?>><?php echo $year_input_3 ?></option>
          <option value="<?php echo $year_input_2 ?>" <?php if($doc_edit['year_doc'] === "$year_input_2"): echo "selected"; endif; ?>><?php echo $year_input_2 ?></option>
          <option value="<?php echo $year_input_1 ?>" <?php if($doc_edit['year_doc'] === "$year_input_1"): echo "selected"; endif; ?>><?php echo $year_input_1 ?></option>
          <option value="<?php echo $year_input ?>"   <?php if($doc_edit['year_doc'] === "$year_input"): echo "selected"; endif; ?>><?php echo $year_input ?></option>
          </select>
        </td>
      </table> 

      <table class="table">
        <td class="text-center" style="width: 5%;">
          <label for="data-22" class="control-label">Cuenta con Usuario Particular?:</u></label>
          <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="data-22" title="Esta Opcion deje desabilitada si cuentaa con mas Subsidio en la misma peticion" data-toggle="tooltip" <?php if($doc_edit['data_check_1'] === "1"): echo "Checked"; endif; ?> value='1'>
        </td>
        <td class="text-center" style="width: 5%;">
          <label for="data-11" class="control-label">Por:</label>
          <select class="form-control" id="data-u-1" name="data-11" placeholder="Seleccionar" title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
          <option value="">[Seleccionar]</option>
          <option value="1" <?php if($doc_edit['data_submitted'] === "1"): echo "selected"; endif; ?>>El (Hombre)</option>
          <option value="2" <?php if($doc_edit['data_submitted'] === "2"): echo "selected"; endif; ?>>La (Mujer)</option>
          </select>
        </td>

        <td class="text-center" style="width: 5%;">
        <label for="data-5">Titulo:</label>
        <input type="text" class="form-control" id="data-u-2" name="data-5" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_per']);?>" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-6">Nombre del Particular:</label>
        <input type="text" class="form-control" id="data-u-3" name="data-6" placeholder="Nombre:" value="<?php echo remove_junk($doc_edit['data_name']);?>" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-7">Apellido Paterno:</label>
        <input type="text" class="form-control" id="data-u-4" name="data-7" placeholder="Apellido Paterno" value="<?php echo remove_junk($doc_edit['data_appat']);?>" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-8">Apellido Materno:</label>
        <input type="text" class="form-control" id="data-u-5" name="data-8" placeholder="Apellido Materno" value="<?php echo remove_junk($doc_edit['data_apmat']);?>" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
        </td>
        </table>

          <table class="table">
            <td class="text-center" style="width: 40%;"></td>
            <td class="text-center" style="width: 5%;">
              <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
            </td>
            <td class="text-center" style="width: 5%;">
            <button <?php //onclick="var e=this;setTimeout(function(){e.disabled=true;},0);return true;"  data-toggle="modal" data-target="#Modalbutton"?> type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Editar</button>
            </td>
      </table>
      </div></div></div></div>
    <?php endif;?>

    <?php if($doc_edit['data_type'] === '2'): //Vista dependencia?>
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><strong><span class="glyphicon glyphicon-paperclip"></span> <span>Editar Documento</span></strong>
      <div class="pull-right">

      </div>
      </div>
      <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
      </table>
      <table class="table">
        <td class="text-center" style="width: 30%;">
        <label for="data-1">Asunto:</label>
        <input type="text" class="form-control" name="data-1" placeholder="asunto" title="Titulo para esta Solicitud (Limite 40 Letras)." data-toggle="tooltip" maxlength="40" value="<?php echo remove_junk($doc_edit['name_mod']);?>" required>
        </td>

        <td class="text-center" style="width: 20%;"></td>
      </table> 

      <table class="table">
        <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p></th></tr>
        <td class="text-center" style="width: 30%;">
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120" maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio." data-toggle="tooltip" required><?php echo remove_junk($doc_edit['file_des']);?></textarea>
        </td>
        </tr>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;">
          <label for="data-3">No. Subsidio:</label>
          <input type="text" class="form-control" name="data-3" placeholder="No." title="Identificador o Numero proporcionado por la dependencia que solicita." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['no_ofi']);?>" required>
        </td>
        <td class="text-center" style="width: 40%;"></td>
      </table> 

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-12">No Oficio Dependencia:</label>
          <input type="text" class="form-control" name="data-12" placeholder="No." title="Identificador o Numero proporcionado por la dependencia que solicita." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['no_ofi_dep']);?>" required>
        </td>
        <td class="text-center" style="width: 1%;">
          <label for="data-20">Cantidad:</label>
          <input type="text" class="form-control form-number text-center" name="data-20" placeholder="No." title="Cantidad de Subsidios solicitados." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_service_n']);?>" required>
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Concepto:</label>
          <select class="form-control" name="data-4" placeholder="Seleccionar" max="200" required>
          <option value="">[Seleccionar]</option>
          <?php  foreach ($all_concept as $concept): ?>
          <option value="<?php echo (int)$concept['id'] ?>"<?php if($doc_edit['concept'] === $concept['id']): echo "selected"; endif; ?>>
          <?php echo $concept['con_name'] ?></option>
          <?php endforeach; ?>
          </select>
        </td>
        <td class="text-center" style="width: 5%;">
          <label for="data-13" class="control-label">Mes:</label>
          <select class="form-control" name="data-13" placeholder="Seleccionar" title="Correspondiente al Mes del Oficio" data-toggle="tooltip" required>
          <option value="" <?php if($doc_edit['mounth_doc'] === ''): echo "selected"; endif; ?>>[Seleccionar]</option>
          <option value="1" <?php if($doc_edit['mounth_doc'] === '1'): echo "selected"; endif; ?>>[01] - Enero</option>
          <option value="2" <?php if($doc_edit['mounth_doc'] === '2'): echo "selected"; endif; ?>>[02] - Febrero</option>
          <option value="3" <?php if($doc_edit['mounth_doc'] === '3'): echo "selected"; endif; ?>>[03] - Marzo</option>
          <option value="4" <?php if($doc_edit['mounth_doc'] === '4'): echo "selected"; endif; ?>>[04] - Abril</option>
          <option value="5" <?php if($doc_edit['mounth_doc'] === '5'): echo "selected"; endif; ?>>[05] - Mayo</option>
          <option value="6" <?php if($doc_edit['mounth_doc'] === '6'): echo "selected"; endif; ?>>[06] - Junio</option>
          <option value="7" <?php if($doc_edit['mounth_doc'] === '7'): echo "selected"; endif; ?>>[07] - Julio</option>
          <option value="8" <?php if($doc_edit['mounth_doc'] === '8'): echo "selected"; endif; ?>>[08] - Agosto</option>
          <option value="9" <?php if($doc_edit['mounth_doc'] === '9'): echo "selected"; endif; ?>>[09] - Septiembre</option>
          <option value="10" <?php if($doc_edit['mounth_doc'] === '10'): echo "selected"; endif; ?>>[10] - Octubre</option>
          <option value="11" <?php if($doc_edit['mounth_doc'] === '11'): echo "selected"; endif; ?>>[11] - Noviembre</option>
          <option value="12" <?php if($doc_edit['mounth_doc'] === '12'): echo "selected"; endif; ?>>[12] - Diciembre</option>
          </select>
        </td>

        <td class="text-center" style="width: 5%;">
          <label for="data-14" class="control-label">Año:</label>
          <select class="form-control" name="data-14" placeholder="Seleccionar" title="Correspondiente al Año del Oficio" data-toggle="tooltip" required>
          <option value="">[Seleccionar]</option>
          <option value="<?php echo $year_input_4 ?>" <?php if($doc_edit['year_doc'] === "$year_input_4"): echo "selected"; endif; ?>><?php echo $year_input_4 ?></option>
          <option value="<?php echo $year_input_3 ?>" <?php if($doc_edit['year_doc'] === "$year_input_3"): echo "selected"; endif; ?>><?php echo $year_input_3 ?></option>
          <option value="<?php echo $year_input_2 ?>" <?php if($doc_edit['year_doc'] === "$year_input_2"): echo "selected"; endif; ?>><?php echo $year_input_2 ?></option>
          <option value="<?php echo $year_input_1 ?>" <?php if($doc_edit['year_doc'] === "$year_input_1"): echo "selected"; endif; ?>><?php echo $year_input_1 ?></option>
          <option value="<?php echo $year_input ?>"   <?php if($doc_edit['year_doc'] === "$year_input"): echo "selected"; endif; ?>><?php echo $year_input ?></option>
          </select>
        </td>
      </table> 

      <table class="table">
        <td class="text-center" style="width: 5%;">
          <label for="data-11" class="control-label">Por:</label>
          <select class="form-control" name="data-11" placeholder="Seleccionar" title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required>
          <option value="">[Seleccionar]</option>
          <option value="1" <?php if($doc_edit['data_submitted'] === "1"): echo "selected"; endif; ?>>El (Hombre)</option>
          <option value="2" <?php if($doc_edit['data_submitted'] === "2"): echo "selected"; endif; ?>>La (Mujer)</option>
          </select>
        </td>


        <td class="text-center" style="width: 5%;">
        <label for="data-5">Titulo:</label>
        <input type="text" class="form-control" name="data-5" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_per']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-6">Nombre del Particular:</label>
        <input type="text" class="form-control" name="data-6" placeholder="Nombre:" value="<?php echo remove_junk($doc_edit['data_name']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-7">Apellido Paterno:</label>
        <input type="text" class="form-control" name="data-7" placeholder="Apellido Paterno" value="<?php echo remove_junk($doc_edit['data_appat']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-8">Apellido Materno:</label>
        <input type="text" class="form-control" name="data-8" placeholder="Apellido Materno" value="<?php echo remove_junk($doc_edit['data_apmat']);?>" required>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;">
          <label for="data-9">Puesto Particular:</label>
          <input type="text" class="form-control" name="data-9" placeholder="Puesto" maxlength="150" title="Titulo o Puesto del particular que presenta la solicitud (Limite 150 Letras)." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_position']);?>" required>
        </td>

        <td class="text-center" style="width: 40%;">
          <label for="data-21" class="control-label">Dependencia:</label>
          <select class="form-control" name="data-21" placeholder="Seleccionar" max="200" required> <?PHP //required?>
          <option value="">[Seleccionar]</option>
          <?php  foreach ($all_depend as $depend): ?>
          <option value="<?php echo (int)$depend['id'] ?>" <?php if($doc_edit['data_depen'] === $depend['id']): echo "selected"; endif; ?>>
          <?php echo $depend['dep_name'] ?></option>
          <?php endforeach; ?>
          </select>
        </td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos Usuario Subsidiado:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 5%;">
          <label for="data-22" class="control-label">Habilite si hay 1 Usuario Subsidiado:</u></label>
          <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="data-22" title="Esta Opcion deje desabilitada si cuentaa con mas Subsidio en la misma peticion" data-toggle="tooltip" <?php if($doc_edit['data_check_1'] === "1"): echo "Checked"; endif; ?> value='1'>
        </td>
        <td class="text-center" style="width: 5%;">
          <label for="data-15" class="control-label">Por:</label>
          <select class="form-control" id="data-u-1" name="data-15" placeholder="Seleccionar" title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
          <option value="">[Seleccionar]</option>
          <option value="1" <?php if($doc_edit['data_submitted_sub'] === "1"): echo "selected"; endif; ?>>El (Hombre)</option>
          <option value="2" <?php if($doc_edit['data_submitted_sub'] === "2"): echo "selected"; endif; ?>>La (Mujer)</option>
          </select>
        </td>

        <td class="text-center" style="width: 5%;">
          <label for="data-16">Titulo:</label>
          <input type="text" class="form-control" id="data-u-2" name="data-16" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del usuario, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_per_sub']);?>" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-17">Nombre del Usuario:</label>
          <input type="text" class="form-control" id="data-u-3" name="data-17" placeholder="Nombre:" value="<?php echo remove_junk($doc_edit['data_name_sub']);?>" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-18">Apellido Paterno:</label>
          <input type="text" class="form-control" id="data-u-4" name="data-18" placeholder="Apellido Paterno" value="<?php echo remove_junk($doc_edit['data_appat_sub']);?>" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-19">Apellido Materno:</label>
          <input type="text" class="form-control" id="data-u-5" name="data-19" placeholder="Apellido Materno" value="<?php echo remove_junk($doc_edit['data_apmat_sub']);?>" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
        <button <?php //onclick="var e=this;setTimeout(function(){e.disabled=true;},0);return true;"  data-toggle="modal" data-target="#Modalbutton"?> type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Editar</button>
        </td>
      </table>
      </div></div></div></div>
    <?php endif;?>

    <?php if($doc_edit['data_type'] === '7'): //Vista dependencia?>
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><strong><span class="glyphicon glyphicon-paperclip"></span> <span>Editar Documento</span></strong>
      <div class="pull-right">

      </div>
      </div>
      <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
      </table>
      <table class="table">
        <td class="text-center" style="width: 30%;">
        <label for="data-1">Asunto:</label>
        <input type="text" class="form-control" name="data-1" placeholder="asunto" title="Titulo para esta Solicitud (Limite 40 Letras)." data-toggle="tooltip" maxlength="40" value="<?php echo remove_junk($doc_edit['name_mod']);?>" required>
        </td>

        <td class="text-center" style="width: 20%;"></td>
      </table> 

      <table class="table">
        <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p></th></tr>
        <td class="text-center" style="width: 30%;">
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120" maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio." data-toggle="tooltip" required><?php echo remove_junk($doc_edit['file_des']);?></textarea>
        </td>
        </tr>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;">
          <label for="data-3">No. Subsidio:</label>
          <input type="text" class="form-control" name="data-3" placeholder="No." title="Identificador o Numero proporcionado por la dependencia que solicita." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['no_ofi']);?>" required>
        </td>
        <td class="text-center" style="width: 40%;"></td>
      </table> 

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-12">No Oficio Dependencia:</label>
          <input type="text" class="form-control" name="data-12" placeholder="No." title="Identificador o Numero proporcionado por la dependencia que solicita." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['no_ofi_dep']);?>" required>
        </td>
        <td class="text-center" style="width: 1%;">
          <label for="data-20">Cantidad:</label>
          <input type="text" class="form-control form-number text-center" name="data-20" placeholder="No." title="Cantidad de Subsidios solicitados." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_service_n']);?>" required>
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-4" class="control-label">Concepto:</label>
          <select class="form-control" name="data-4" placeholder="Seleccionar" max="200" required>
          <option value="">[Seleccionar]</option>
          <?php  foreach ($all_concept as $concept): ?>
          <option value="<?php echo (int)$concept['id'] ?>"<?php if($doc_edit['concept'] === $concept['id']): echo "selected"; endif; ?>>
          <?php echo $concept['con_name'] ?></option>
          <?php endforeach; ?>
          </select>
        </td>
        <td class="text-center" style="width: 5%;">
          <label for="data-13" class="control-label">Mes:</label>
          <select class="form-control" name="data-13" placeholder="Seleccionar" title="Correspondiente al Mes del Oficio" data-toggle="tooltip" required>
          <option value="" <?php if($doc_edit['mounth_doc'] === ''): echo "selected"; endif; ?>>[Seleccionar]</option>
          <option value="1" <?php if($doc_edit['mounth_doc'] === '1'): echo "selected"; endif; ?>>[01] - Enero</option>
          <option value="2" <?php if($doc_edit['mounth_doc'] === '2'): echo "selected"; endif; ?>>[02] - Febrero</option>
          <option value="3" <?php if($doc_edit['mounth_doc'] === '3'): echo "selected"; endif; ?>>[03] - Marzo</option>
          <option value="4" <?php if($doc_edit['mounth_doc'] === '4'): echo "selected"; endif; ?>>[04] - Abril</option>
          <option value="5" <?php if($doc_edit['mounth_doc'] === '5'): echo "selected"; endif; ?>>[05] - Mayo</option>
          <option value="6" <?php if($doc_edit['mounth_doc'] === '6'): echo "selected"; endif; ?>>[06] - Junio</option>
          <option value="7" <?php if($doc_edit['mounth_doc'] === '7'): echo "selected"; endif; ?>>[07] - Julio</option>
          <option value="8" <?php if($doc_edit['mounth_doc'] === '8'): echo "selected"; endif; ?>>[08] - Agosto</option>
          <option value="9" <?php if($doc_edit['mounth_doc'] === '9'): echo "selected"; endif; ?>>[09] - Septiembre</option>
          <option value="10" <?php if($doc_edit['mounth_doc'] === '10'): echo "selected"; endif; ?>>[10] - Octubre</option>
          <option value="11" <?php if($doc_edit['mounth_doc'] === '11'): echo "selected"; endif; ?>>[11] - Noviembre</option>
          <option value="12" <?php if($doc_edit['mounth_doc'] === '12'): echo "selected"; endif; ?>>[12] - Diciembre</option>
          </select>
        </td>

        <td class="text-center" style="width: 5%;">
          <label for="data-14" class="control-label">Año:</label>
          <select class="form-control" name="data-14" placeholder="Seleccionar" title="Correspondiente al Año del Oficio" data-toggle="tooltip" required>
          <option value="">[Seleccionar]</option>
          <option value="<?php echo $year_input_4 ?>" <?php if($doc_edit['year_doc'] === "$year_input_4"): echo "selected"; endif; ?>><?php echo $year_input_4 ?></option>
          <option value="<?php echo $year_input_3 ?>" <?php if($doc_edit['year_doc'] === "$year_input_3"): echo "selected"; endif; ?>><?php echo $year_input_3 ?></option>
          <option value="<?php echo $year_input_2 ?>" <?php if($doc_edit['year_doc'] === "$year_input_2"): echo "selected"; endif; ?>><?php echo $year_input_2 ?></option>
          <option value="<?php echo $year_input_1 ?>" <?php if($doc_edit['year_doc'] === "$year_input_1"): echo "selected"; endif; ?>><?php echo $year_input_1 ?></option>
          <option value="<?php echo $year_input ?>"   <?php if($doc_edit['year_doc'] === "$year_input"): echo "selected"; endif; ?>><?php echo $year_input ?></option>
          </select>
        </td>
      </table> 

      <table class="table">
        <td class="text-center" style="width: 5%;">
          <label for="data-11" class="control-label">Por:</label>
          <select class="form-control" name="data-11" placeholder="Seleccionar" title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required>
          <option value="">[Seleccionar]</option>
          <option value="1" <?php if($doc_edit['data_submitted'] === "1"): echo "selected"; endif; ?>>El (Hombre)</option>
          <option value="2" <?php if($doc_edit['data_submitted'] === "2"): echo "selected"; endif; ?>>La (Mujer)</option>
          </select>
        </td>


        <td class="text-center" style="width: 5%;">
        <label for="data-5">Titulo:</label>
        <input type="text" class="form-control" name="data-5" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_per']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-6">Nombre del Particular:</label>
        <input type="text" class="form-control" name="data-6" placeholder="Nombre:" value="<?php echo remove_junk($doc_edit['data_name']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-7">Apellido Paterno:</label>
        <input type="text" class="form-control" name="data-7" placeholder="Apellido Paterno" value="<?php echo remove_junk($doc_edit['data_appat']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-8">Apellido Materno:</label>
        <input type="text" class="form-control" name="data-8" placeholder="Apellido Materno" value="<?php echo remove_junk($doc_edit['data_apmat']);?>" required>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;">
          <label for="data-9">Puesto Particular:</label>
          <input type="text" class="form-control" name="data-9" placeholder="Puesto" maxlength="150" title="Titulo o Puesto del particular que presenta la solicitud (Limite 150 Letras)." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_position']);?>" required>
        </td>

        <td class="text-center" style="width: 40%;">
          <label for="data-21" class="control-label">Dependencia:</label>
          <select class="form-control" name="data-21" placeholder="Seleccionar" max="200" required> <?PHP //required?>
          <option value="">[Seleccionar]</option>
          <?php  foreach ($all_depend as $depend): ?>
          <option value="<?php echo (int)$depend['id'] ?>" <?php if($doc_edit['data_depen'] === $depend['id']): echo "selected"; endif; ?>>
          <?php echo $depend['dep_name'] ?></option>
          <?php endforeach; ?>
          </select>
        </td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos Usuario Subsidiado:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 5%;">
          <label for="data-22" class="control-label">Habilite si hay 1 Usuario Subsidiado:</u></label>
          <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="data-22" title="Esta Opcion deje desabilitada si cuentaa con mas Subsidio en la misma peticion" data-toggle="tooltip" <?php if($doc_edit['data_check_1'] === "1"): echo "Checked"; endif; ?> value='1'>
        </td>
        <td class="text-center" style="width: 5%;">
          <label for="data-15" class="control-label">Por:</label>
          <select class="form-control" id="data-u-1" name="data-15" placeholder="Seleccionar" title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
          <option value="">[Seleccionar]</option>
          <option value="1" <?php if($doc_edit['data_submitted_sub'] === "1"): echo "selected"; endif; ?>>El (Hombre)</option>
          <option value="2" <?php if($doc_edit['data_submitted_sub'] === "2"): echo "selected"; endif; ?>>La (Mujer)</option>
          </select>
        </td>

        <td class="text-center" style="width: 5%;">
          <label for="data-16">Titulo:</label>
          <input type="text" class="form-control" id="data-u-2" name="data-16" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del usuario, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_per_sub']);?>" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-17">Nombre del Usuario:</label>
          <input type="text" class="form-control" id="data-u-3" name="data-17" placeholder="Nombre:" value="<?php echo remove_junk($doc_edit['data_name_sub']);?>" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-18">Apellido Paterno:</label>
          <input type="text" class="form-control" id="data-u-4" name="data-18" placeholder="Apellido Paterno" value="<?php echo remove_junk($doc_edit['data_appat_sub']);?>" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-19">Apellido Materno:</label>
          <input type="text" class="form-control" id="data-u-5" name="data-19" placeholder="Apellido Materno" value="<?php echo remove_junk($doc_edit['data_apmat_sub']);?>" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
        <button <?php //onclick="var e=this;setTimeout(function(){e.disabled=true;},0);return true;"  data-toggle="modal" data-target="#Modalbutton"?> type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Editar</button>
        </td>
      </table>
      </div></div></div></div>
    <?php endif;?>

    <?php if($doc_edit['data_type'] === '3'): //Vista COVID?>
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><strong><span class="glyphicon glyphicon-paperclip"></span> <span>Editar Documento</span></strong>
      <div class="pull-right">

      </div>
      </div>
      <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
      </table>
      <table class="table">
        <td class="text-center" style="width: 30%;">
        <label for="data-1">Asunto:</label>
        <input type="text" class="form-control" name="data-1" placeholder="asunto" title="Titulo para esta Solicitud (Limite 40 Letras)." data-toggle="tooltip" maxlength="40" value="<?php echo remove_junk($doc_edit['name_mod']);?>" required>
        </td>

        <td class="text-center" style="width: 20%;"></td>
      </table> 

      <table class="table">
        <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p></th></tr>
        <td class="text-center" style="width: 30%;">
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120" maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio." data-toggle="tooltip" required><?php echo remove_junk($doc_edit['file_des']);?></textarea>
        </td>
        </tr>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;">
          <label for="data-3">No. Subsidio:</label>
          <input type="text" class="form-control" name="data-3" placeholder="No." title="Identificador o Numero proporcionado por la dependencia que solicita." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['no_ofi']);?>" required>
        </td>
        <td class="text-center" style="width: 40%;"></td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-12">No Oficio Dependencia:</label>
          <input type="text" class="form-control" name="data-12" placeholder="No." title="Identificador o Numero proporcionado por la dependencia que solicita." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['no_ofi_dep']);?>" required>
        </td>
        <td class="text-center" style="width: 5%;">
          <label for="data-20">Cantidad:</label>
          <input type="text" class="form-control form-number" name="data-20" placeholder="No." title="Cantidad de Subsidios solicitados." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_service_n']);?>" required>
        </td>

        <td class="text-center" style="width: 10%;">
          <label class="control-label">Concepto:</label>
          <p class="form-view"><?php $f_concept = find_connect_active('d_type_concept',$doc_edit['concept']); foreach ($f_concept as $con): echo remove_junk($con['con_name']); endforeach;?></p>
        </td>

        <td class="text-center" style="width: 5%;">
        <label for="data-13" class="control-label">Mes:</label>
        <select class="form-control" name="data-13" placeholder="Seleccionar" title="Correspondiente al Mes del Oficio" data-toggle="tooltip" required>
        <option value="" <?php if($doc_edit['mounth_doc'] === ''): echo "selected"; endif; ?>>[Seleccionar]</option>
        <option value="1" <?php if($doc_edit['mounth_doc'] === '1'): echo "selected"; endif; ?>>[01] - Enero</option>
        <option value="2" <?php if($doc_edit['mounth_doc'] === '2'): echo "selected"; endif; ?>>[02] - Febrero</option>
        <option value="3" <?php if($doc_edit['mounth_doc'] === '3'): echo "selected"; endif; ?>>[03] - Marzo</option>
        <option value="4" <?php if($doc_edit['mounth_doc'] === '4'): echo "selected"; endif; ?>>[04] - Abril</option>
        <option value="5" <?php if($doc_edit['mounth_doc'] === '5'): echo "selected"; endif; ?>>[05] - Mayo</option>
        <option value="6" <?php if($doc_edit['mounth_doc'] === '6'): echo "selected"; endif; ?>>[06] - Junio</option>
        <option value="7" <?php if($doc_edit['mounth_doc'] === '7'): echo "selected"; endif; ?>>[07] - Julio</option>
        <option value="8" <?php if($doc_edit['mounth_doc'] === '8'): echo "selected"; endif; ?>>[08] - Agosto</option>
        <option value="9" <?php if($doc_edit['mounth_doc'] === '9'): echo "selected"; endif; ?>>[09] - Septiembre</option>
        <option value="10" <?php if($doc_edit['mounth_doc'] === '10'): echo "selected"; endif; ?>>[10] - Octubre</option>
        <option value="11" <?php if($doc_edit['mounth_doc'] === '11'): echo "selected"; endif; ?>>[11] - Noviembre</option>
        <option value="12" <?php if($doc_edit['mounth_doc'] === '12'): echo "selected"; endif; ?>>[12] - Diciembre</option>
        </select>
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-14" class="control-label">Año:</label>
        <select class="form-control" name="data-14" placeholder="Seleccionar" title="Correspondiente al Año del Oficio" data-toggle="tooltip" required>
        <option value="">[Seleccionar]</option>
        <option value="<?php echo $year_input_4 ?>" <?php if($doc_edit['year_doc'] === "$year_input_4"): echo "selected"; endif; ?>><?php echo $year_input_4 ?></option>
        <option value="<?php echo $year_input_3 ?>" <?php if($doc_edit['year_doc'] === "$year_input_3"): echo "selected"; endif; ?>><?php echo $year_input_3 ?></option>
        <option value="<?php echo $year_input_2 ?>" <?php if($doc_edit['year_doc'] === "$year_input_2"): echo "selected"; endif; ?>><?php echo $year_input_2 ?></option>
        <option value="<?php echo $year_input_1 ?>" <?php if($doc_edit['year_doc'] === "$year_input_1"): echo "selected"; endif; ?>><?php echo $year_input_1 ?></option>
        <option value="<?php echo $year_input ?>"   <?php if($doc_edit['year_doc'] === "$year_input"): echo "selected"; endif; ?>><?php echo $year_input ?></option>
        </select>
      </td>
      </table> 

      <table class="table">
        <td class="text-center" style="width: 5%;">
          <label for="data-11" class="control-label">Por:</label>
          <select class="form-control" name="data-11" placeholder="Seleccionar" title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required>
          <option value="">[Seleccionar]</option>
          <option value="1" <?php if($doc_edit['data_submitted'] === "1"): echo "selected"; endif; ?>>El (Hombre)</option>
          <option value="2" <?php if($doc_edit['data_submitted'] === "2"): echo "selected"; endif; ?>>La (Mujer)</option>
          </select>
        </td>


        <td class="text-center" style="width: 5%;">
        <label for="data-5">Titulo:</label>
        <input type="text" class="form-control" name="data-5" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_per']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-6">Nombre del Particular:</label>
        <input type="text" class="form-control" name="data-6" placeholder="Nombre:" value="<?php echo remove_junk($doc_edit['data_name']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-7">Apellido Paterno:</label>
        <input type="text" class="form-control" name="data-7" placeholder="Apellido Paterno" value="<?php echo remove_junk($doc_edit['data_appat']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-8">Apellido Materno:</label>
        <input type="text" class="form-control" name="data-8" placeholder="Apellido Materno" value="<?php echo remove_junk($doc_edit['data_apmat']);?>" required>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;">
          <label for="data-9">Puesto Particular:</label>
          <input type="text" class="form-control" name="data-9" placeholder="Puesto" maxlength="150" title="Titulo o Puesto del particular que presenta la solicitud (Limite 150 Letras)." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_position']);?>" required>
        </td>

        <td class="text-center" style="width: 40%;">
          <label for="data-21" class="control-label">Dependencia:</label>
          <select class="form-control" name="data-21" placeholder="Seleccionar" max="200" required> <?PHP //required?>
          <option value="">[Seleccionar]</option>
          <?php  foreach ($all_depend as $depend): ?>
          <option value="<?php echo (int)$depend['id'] ?>" <?php if($doc_edit['data_depen'] === $depend['id']): echo "selected"; endif; ?>>
          <?php echo $depend['dep_name'] ?></option>
          <?php endforeach; ?>
          </select>
        </td>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos Usuario Subsidiado:</th></tr>
      </table>
    
      <table class="table">
        <td class="text-center" style="width: 5%;">
          <label for="data-22" class="control-label">Habilite si hay 1 Usuario Subsidiado:</u></label>
          <input onchange="habilitar1(this.checked);" type="checkbox" id="check" name="data-22" title="Esta Opcion deje desabilitada si cuentaa con mas Subsidio en la misma peticion" data-toggle="tooltip" <?php if($doc_edit['data_check_1'] === "1"): echo "Checked"; endif; ?> value='1'>
        </td>
        <td class="text-center" style="width: 5%;">
          <label for="data-15" class="control-label">Por:</label>
          <select class="form-control" id="data-u-1" name="data-15" placeholder="Seleccionar" title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
          <option value="">[Seleccionar]</option>
          <option value="1" <?php if($doc_edit['data_submitted_sub'] === "1"): echo "selected"; endif; ?>>El (Hombre)</option>
          <option value="2" <?php if($doc_edit['data_submitted_sub'] === "2"): echo "selected"; endif; ?>>La (Mujer)</option>
          </select>
        </td>

        <td class="text-center" style="width: 5%;">
          <label for="data-16">Titulo:</label>
          <input type="text" class="form-control" id="data-u-2" name="data-16" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del usuario, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_per_sub']);?>" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-17">Nombre del Usuario:</label>
          <input type="text" class="form-control" id="data-u-3" name="data-17" placeholder="Nombre:" value="<?php echo remove_junk($doc_edit['data_name_sub']);?>" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-18">Apellido Paterno:</label>
          <input type="text" class="form-control" id="data-u-4" name="data-18" placeholder="Apellido Paterno" value="<?php echo remove_junk($doc_edit['data_appat_sub']);?>" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-19">Apellido Materno:</label>
          <input type="text" class="form-control" id="data-u-5" name="data-19" placeholder="Apellido Materno" value="<?php echo remove_junk($doc_edit['data_apmat_sub']);?>" required <?php if($doc_edit['data_check_1'] === "0"): echo "disabled"; endif; ?>>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" href="Δ-edit_doc?id=<?php echo remove_junk($doc_edit['id']);?>"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
        <button <?php //onclick="var e=this;setTimeout(function(){e.disabled=true;},0);return true;"  data-toggle="modal" data-target="#Modalbutton"?> type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Editar</button>
        </td>
      </table>
      </div></div></div></div>
    <?php endif;?>

    <?php if($doc_edit['data_type'] === '4'): ?>
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><strong><span class="glyphicon glyphicon-paperclip"></span> <span>Editar Documento</span></strong>
      <div class="pull-right">

      </div>
      </div>
      <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
      </table>
      <table class="table">
        <td class="text-center" style="width: 30%;">
        <label for="data-1">Asunto:</label>
        <input type="text" class="form-control" name="data-1" placeholder="asunto" title="Titulo para esta Solicitud (Limite 40 Letras)." data-toggle="tooltip" maxlength="40" value="<?php echo remove_junk($doc_edit['name_mod']);?>" required>
        </td>

        <td class="text-center" style="width: 20%;"></td>
      </table> 

      <table class="table">
        <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p></th></tr>
        <td class="text-center" style="width: 30%;">
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120" maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio." data-toggle="tooltip" required><?php echo remove_junk($doc_edit['file_des']);?></textarea>
        </td>
        </tr>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;">
          <label for="data-3">No. Subsidio:</label>
          <input type="text" class="form-control" name="data-3" placeholder="No." title="Identificador o Numero proporcionado por la dependencia que solicita." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['no_ofi']);?>" required>
        </td>
        <td class="text-center" style="width: 40%;"></td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 5%;">
          <label for="data-20">Cantidad:</label>
          <input type="text" class="form-control form-number" name="data-20" placeholder="No." title="Cantidad de Subsidios solicitados por el Oficial." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_service_n']);?>" required>
        </td>

        <td class="text-center" style="width: 5%;">
        <label for="data-13" class="control-label">Mes:</label>
        <select class="form-control" name="data-13" placeholder="Seleccionar" title="Correspondiente al Mes del Oficio" data-toggle="tooltip" required>
        <option value="" <?php if($doc_edit['mounth_doc'] === ''): echo "selected"; endif; ?>>[Seleccionar]</option>
        <option value="1" <?php if($doc_edit['mounth_doc'] === '1'): echo "selected"; endif; ?>>[01] - Enero</option>
        <option value="2" <?php if($doc_edit['mounth_doc'] === '2'): echo "selected"; endif; ?>>[02] - Febrero</option>
        <option value="3" <?php if($doc_edit['mounth_doc'] === '3'): echo "selected"; endif; ?>>[03] - Marzo</option>
        <option value="4" <?php if($doc_edit['mounth_doc'] === '4'): echo "selected"; endif; ?>>[04] - Abril</option>
        <option value="5" <?php if($doc_edit['mounth_doc'] === '5'): echo "selected"; endif; ?>>[05] - Mayo</option>
        <option value="6" <?php if($doc_edit['mounth_doc'] === '6'): echo "selected"; endif; ?>>[06] - Junio</option>
        <option value="7" <?php if($doc_edit['mounth_doc'] === '7'): echo "selected"; endif; ?>>[07] - Julio</option>
        <option value="8" <?php if($doc_edit['mounth_doc'] === '8'): echo "selected"; endif; ?>>[08] - Agosto</option>
        <option value="9" <?php if($doc_edit['mounth_doc'] === '9'): echo "selected"; endif; ?>>[09] - Septiembre</option>
        <option value="10" <?php if($doc_edit['mounth_doc'] === '10'): echo "selected"; endif; ?>>[10] - Octubre</option>
        <option value="11" <?php if($doc_edit['mounth_doc'] === '11'): echo "selected"; endif; ?>>[11] - Noviembre</option>
        <option value="12" <?php if($doc_edit['mounth_doc'] === '12'): echo "selected"; endif; ?>>[12] - Diciembre</option>
        </select>
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-14" class="control-label">Año:</label>
        <select class="form-control" name="data-14" placeholder="Seleccionar" title="Correspondiente al Año del Oficio" data-toggle="tooltip" required>
        <option value="">[Seleccionar]</option>
        <option value="<?php echo $year_input_4 ?>" <?php if($doc_edit['year_doc'] === "$year_input_4"): echo "selected"; endif; ?>><?php echo $year_input_4 ?></option>
        <option value="<?php echo $year_input_3 ?>" <?php if($doc_edit['year_doc'] === "$year_input_3"): echo "selected"; endif; ?>><?php echo $year_input_3 ?></option>
        <option value="<?php echo $year_input_2 ?>" <?php if($doc_edit['year_doc'] === "$year_input_2"): echo "selected"; endif; ?>><?php echo $year_input_2 ?></option>
        <option value="<?php echo $year_input_1 ?>" <?php if($doc_edit['year_doc'] === "$year_input_1"): echo "selected"; endif; ?>><?php echo $year_input_1 ?></option>
        <option value="<?php echo $year_input ?>"   <?php if($doc_edit['year_doc'] === "$year_input"): echo "selected"; endif; ?>><?php echo $year_input ?></option>
        </select>
      </td>
      </table> 

      <table class="table">
        <td class="text-center" style="width: 5%;">
          <label for="data-11" class="control-label">Por:</label>
          <select class="form-control" name="data-11" placeholder="Seleccionar" title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required>
          <option value="">[Seleccionar]</option>
          <option value="1" <?php if($doc_edit['data_submitted'] === "1"): echo "selected"; endif; ?>>El (Hombre)</option>
          <option value="2" <?php if($doc_edit['data_submitted'] === "2"): echo "selected"; endif; ?>>La (Mujer)</option>
          </select>
        </td>


        <td class="text-center" style="width: 5%;">
        <label for="data-5">Titulo:</label>
        <input type="text" class="form-control" name="data-5" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_per']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-6">Nombre del Particular:</label>
        <input type="text" class="form-control" name="data-6" placeholder="Nombre:" value="<?php echo remove_junk($doc_edit['data_name']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-7">Apellido Paterno:</label>
        <input type="text" class="form-control" name="data-7" placeholder="Apellido Paterno" value="<?php echo remove_junk($doc_edit['data_appat']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-8">Apellido Materno:</label>
        <input type="text" class="form-control" name="data-8" placeholder="Apellido Materno" value="<?php echo remove_junk($doc_edit['data_apmat']);?>" required>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-9">Puesto de Solicitante:</label>
          <input type="text" class="form-control" name="data-9" placeholder="Puesto" maxlength="150" title="Titulo o Puesto del solicitante que presenta la solicitud (Limite 150 Letras)." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_position']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-12">No Oficio entregado:</label>
          <input type="text" class="form-control" name="data-12" placeholder="No." title="Identificador o Numero proporcionado por el solicitante." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['no_ofi_dep']);?>" required>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" href="Δ-edit_doc?id=<?php echo remove_junk($doc_edit['id']);?>"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
        <button <?php //onclick="var e=this;setTimeout(function(){e.disabled=true;},0);return true;"  data-toggle="modal" data-target="#Modalbutton"?> type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Editar</button>
        </td>
      </table>
      </div></div></div></div>
    <?php endif;?>

    <?php if($doc_edit['data_type'] === '5'): //Vista dependencia?>
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><strong><span class="glyphicon glyphicon-paperclip"></span> <span>Editar Documento</span></strong>
      <div class="pull-right">

      </div>
      </div>
      <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
      </table>
      <table class="table">
        <td class="text-center" style="width: 30%;">
        <label for="data-1">Asunto:</label>
        <input type="text" class="form-control" name="data-1" placeholder="asunto" title="Titulo para esta Solicitud (Limite 40 Letras)." data-toggle="tooltip" maxlength="40" value="<?php echo remove_junk($doc_edit['name_mod']);?>" required>
        </td>

        <td class="text-center" style="width: 20%;"></td>
      </table> 

      <table class="table">
        <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p></th></tr>
        <td class="text-center" style="width: 30%;">
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120" maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio." data-toggle="tooltip" required><?php echo remove_junk($doc_edit['file_des']);?></textarea>
        </td>
        </tr>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;">
          <label for="data-3">No. Subsidio:</label>
          <input type="text" class="form-control" name="data-3" placeholder="No." title="Identificador o Numero proporcionado por la dependencia que solicita." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['no_ofi']);?>" required>
        </td>
        <td class="text-center" style="width: 40%;"></td>
      </table> 

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-12">No Oficio Dependencia:</label>
          <input type="text" class="form-control" name="data-12" placeholder="No." title="Identificador o Numero proporcionado por la dependencia que solicita." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['no_ofi_dep']);?>" required>
        </td>
        <td class="text-center" style="width: 1%;">
          <label for="data-20">Cantidad:</label>
          <input type="text" class="form-control form-number text-center" name="data-20" placeholder="No." title="Cantidad de Subsidios solicitados." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_service_n']);?>" required>
        </td>

        <td class="text-center" style="width: 10%;">
          <label class="control-label">Concepto:</label>
          <p class="form-view"><?php $f_concept = find_connect_active('d_type_concept',$doc_edit['concept']); foreach ($f_concept as $con): echo remove_junk($con['con_name']); endforeach;?></p>
        </td>
        <td class="text-center" style="width: 5%;">
          <label for="data-13" class="control-label">Mes:</label>
          <select class="form-control" name="data-13" placeholder="Seleccionar" title="Correspondiente al Mes del Oficio" data-toggle="tooltip" required>
          <option value="" <?php if($doc_edit['mounth_doc'] === ''): echo "selected"; endif; ?>>[Seleccionar]</option>
          <option value="1" <?php if($doc_edit['mounth_doc'] === '1'): echo "selected"; endif; ?>>[01] - Enero</option>
          <option value="2" <?php if($doc_edit['mounth_doc'] === '2'): echo "selected"; endif; ?>>[02] - Febrero</option>
          <option value="3" <?php if($doc_edit['mounth_doc'] === '3'): echo "selected"; endif; ?>>[03] - Marzo</option>
          <option value="4" <?php if($doc_edit['mounth_doc'] === '4'): echo "selected"; endif; ?>>[04] - Abril</option>
          <option value="5" <?php if($doc_edit['mounth_doc'] === '5'): echo "selected"; endif; ?>>[05] - Mayo</option>
          <option value="6" <?php if($doc_edit['mounth_doc'] === '6'): echo "selected"; endif; ?>>[06] - Junio</option>
          <option value="7" <?php if($doc_edit['mounth_doc'] === '7'): echo "selected"; endif; ?>>[07] - Julio</option>
          <option value="8" <?php if($doc_edit['mounth_doc'] === '8'): echo "selected"; endif; ?>>[08] - Agosto</option>
          <option value="9" <?php if($doc_edit['mounth_doc'] === '9'): echo "selected"; endif; ?>>[09] - Septiembre</option>
          <option value="10" <?php if($doc_edit['mounth_doc'] === '10'): echo "selected"; endif; ?>>[10] - Octubre</option>
          <option value="11" <?php if($doc_edit['mounth_doc'] === '11'): echo "selected"; endif; ?>>[11] - Noviembre</option>
          <option value="12" <?php if($doc_edit['mounth_doc'] === '12'): echo "selected"; endif; ?>>[12] - Diciembre</option>
          </select>
        </td>

        <td class="text-center" style="width: 5%;">
          <label for="data-14" class="control-label">Año:</label>
          <select class="form-control" name="data-14" placeholder="Seleccionar" title="Correspondiente al Año del Oficio" data-toggle="tooltip" required>
          <option value="">[Seleccionar]</option>
          <option value="<?php echo $year_input_4 ?>" <?php if($doc_edit['year_doc'] === "$year_input_4"): echo "selected"; endif; ?>><?php echo $year_input_4 ?></option>
          <option value="<?php echo $year_input_3 ?>" <?php if($doc_edit['year_doc'] === "$year_input_3"): echo "selected"; endif; ?>><?php echo $year_input_3 ?></option>
          <option value="<?php echo $year_input_2 ?>" <?php if($doc_edit['year_doc'] === "$year_input_2"): echo "selected"; endif; ?>><?php echo $year_input_2 ?></option>
          <option value="<?php echo $year_input_1 ?>" <?php if($doc_edit['year_doc'] === "$year_input_1"): echo "selected"; endif; ?>><?php echo $year_input_1 ?></option>
          <option value="<?php echo $year_input ?>"   <?php if($doc_edit['year_doc'] === "$year_input"): echo "selected"; endif; ?>><?php echo $year_input ?></option>
          </select>
        </td>
      </table> 

      <table class="table">
        <td class="text-center" style="width: 5%;">
          <label for="data-11" class="control-label">Por:</label>
          <select class="form-control" name="data-11" placeholder="Seleccionar" title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required>
          <option value="">[Seleccionar]</option>
          <option value="1" <?php if($doc_edit['data_submitted'] === "1"): echo "selected"; endif; ?>>El (Hombre)</option>
          <option value="2" <?php if($doc_edit['data_submitted'] === "2"): echo "selected"; endif; ?>>La (Mujer)</option>
          </select>
        </td>


        <td class="text-center" style="width: 5%;">
        <label for="data-5">Titulo:</label>
        <input type="text" class="form-control" name="data-5" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_per']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-6">Nombre del Particular:</label>
        <input type="text" class="form-control" name="data-6" placeholder="Nombre:" value="<?php echo remove_junk($doc_edit['data_name']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-7">Apellido Paterno:</label>
        <input type="text" class="form-control" name="data-7" placeholder="Apellido Paterno" value="<?php echo remove_junk($doc_edit['data_appat']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-8">Apellido Materno:</label>
        <input type="text" class="form-control" name="data-8" placeholder="Apellido Materno" value="<?php echo remove_junk($doc_edit['data_apmat']);?>" required>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;">
          <label for="data-9">Puesto Particular:</label>
          <input type="text" class="form-control" name="data-9" placeholder="Puesto" maxlength="150" title="Titulo o Puesto del particular que presenta la solicitud (Limite 150 Letras)." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_position']);?>" required>
        </td>

        <td class="text-center" style="width: 40%;">
          <label for="data-21" class="control-label">Dependencia:</label>
          <select class="form-control" name="data-21" placeholder="Seleccionar" max="200" required> <?PHP //required?>
          <option value="">[Seleccionar]</option>
          <?php  foreach ($all_depend as $depend): ?>
          <option value="<?php echo (int)$depend['id'] ?>" <?php if($doc_edit['data_depen'] === $depend['id']): echo "selected"; endif; ?>>
          <?php echo $depend['dep_name'] ?></option>
          <?php endforeach; ?>
          </select>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
        <button <?php //onclick="var e=this;setTimeout(function(){e.disabled=true;},0);return true;"  data-toggle="modal" data-target="#Modalbutton"?> type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Editar</button>
        </td>
      </table>
      </div></div></div></div>
    <?php endif;?>

    <?php if($doc_edit['data_type'] === '6'): ?>
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><strong><span class="glyphicon glyphicon-paperclip"></span> <span>Editar Documento</span></strong>
      <div class="pull-right">

      </div>
      </div>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 30%;">
        <label for="data-1">Asunto:</label>
        <input type="text" class="form-control" name="data-1" placeholder="asunto" title="Titulo para esta Solicitud (Limite 40 Letras)." data-toggle="tooltip" maxlength="40" value="<?php echo remove_junk($doc_edit['name_mod']);?>" required>
        </td>

        <td class="text-center" style="width: 20%;"></td>
      </table> 

      <table class="table">
        <tr><th class="text-center" style="width: 30%;"><p><span id="counted">Conteo:</span> (Limite de caracteres: 300)</p></th></tr>
        <td class="text-center" style="width: 30%;">
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="data-2" placeholder="Escriba la Descripción" rows="2" cols="120" maxlength="300" title="Descripcion interna o detalles que esten fuera del Oficio." data-toggle="tooltip" required><?php echo remove_junk($doc_edit['file_des']);?></textarea>
        </td>
        </tr>
      </table>


    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de Oficio:</th></tr>
    </table>

    <table class="table">
      <td class="text-center" style="width: 20%;">
        <label for="data-3">No. Subsidio:</label>
        <input type="text" class="form-control" name="data-3" placeholder="No." title="Identificador o Numero proporcionado por la dependencia que solicita." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['no_ofi']);?>" required>
      </td>
      <td class="text-center" style="width: 40%;"></td>
    </table>

    <table class="table">
      <?php //No Oficio Dependencia (data-12) ?>
      <td class="text-center" style="width: 5%;">
        <label for="data-20">Cantidad:</label>
        <input type="text" class="form-control form-number" name="data-20" placeholder="No." title="Cantidad de Subsidios solicitados." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_service_n']);?>" required>
      </td>
      
      <td class="text-center" style="width: 10%;">
        <label for="data-4" class="control-label">Concepto:</label>
        <select class="form-control" name="data-4" placeholder="Seleccionar" max="200" required>
        <option value="">[Seleccionar]</option>
        <?php  foreach ($all_concept as $concept): ?>
        <option value="<?php echo (int)$concept['id'] ?>"<?php if($doc_edit['concept'] === $concept['id']): echo "selected"; endif; ?>>
        <?php echo $concept['con_name'] ?></option>
        <?php endforeach; ?>
        </select>
      </td>
      <td class="text-center" style="width: 5%;">
        <label for="data-13" class="control-label">Mes:</label>
        <select class="form-control" name="data-13" placeholder="Seleccionar" title="Correspondiente al Mes del Oficio" data-toggle="tooltip" required>
        <option value="" <?php if($doc_edit['mounth_doc'] === ''): echo "selected"; endif; ?>>[Seleccionar]</option>
        <option value="1" <?php if($doc_edit['mounth_doc'] === '1'): echo "selected"; endif; ?>>[01] - Enero</option>
        <option value="2" <?php if($doc_edit['mounth_doc'] === '2'): echo "selected"; endif; ?>>[02] - Febrero</option>
        <option value="3" <?php if($doc_edit['mounth_doc'] === '3'): echo "selected"; endif; ?>>[03] - Marzo</option>
        <option value="4" <?php if($doc_edit['mounth_doc'] === '4'): echo "selected"; endif; ?>>[04] - Abril</option>
        <option value="5" <?php if($doc_edit['mounth_doc'] === '5'): echo "selected"; endif; ?>>[05] - Mayo</option>
        <option value="6" <?php if($doc_edit['mounth_doc'] === '6'): echo "selected"; endif; ?>>[06] - Junio</option>
        <option value="7" <?php if($doc_edit['mounth_doc'] === '7'): echo "selected"; endif; ?>>[07] - Julio</option>
        <option value="8" <?php if($doc_edit['mounth_doc'] === '8'): echo "selected"; endif; ?>>[08] - Agosto</option>
        <option value="9" <?php if($doc_edit['mounth_doc'] === '9'): echo "selected"; endif; ?>>[09] - Septiembre</option>
        <option value="10" <?php if($doc_edit['mounth_doc'] === '10'): echo "selected"; endif; ?>>[10] - Octubre</option>
        <option value="11" <?php if($doc_edit['mounth_doc'] === '11'): echo "selected"; endif; ?>>[11] - Noviembre</option>
        <option value="12" <?php if($doc_edit['mounth_doc'] === '12'): echo "selected"; endif; ?>>[12] - Diciembre</option>
        </select>
      </td>

      <td class="text-center" style="width: 5%;">
        <label for="data-14" class="control-label">Año:</label>
        <select class="form-control" name="data-14" placeholder="Seleccionar" title="Correspondiente al Año del Oficio" data-toggle="tooltip" required>
        <option value="">[Seleccionar]</option>
        <option value="<?php echo $year_input_4 ?>" <?php if($doc_edit['year_doc'] === "$year_input_4"): echo "selected"; endif; ?>><?php echo $year_input_4 ?></option>
        <option value="<?php echo $year_input_3 ?>" <?php if($doc_edit['year_doc'] === "$year_input_3"): echo "selected"; endif; ?>><?php echo $year_input_3 ?></option>
        <option value="<?php echo $year_input_2 ?>" <?php if($doc_edit['year_doc'] === "$year_input_2"): echo "selected"; endif; ?>><?php echo $year_input_2 ?></option>
        <option value="<?php echo $year_input_1 ?>" <?php if($doc_edit['year_doc'] === "$year_input_1"): echo "selected"; endif; ?>><?php echo $year_input_1 ?></option>
        <option value="<?php echo $year_input ?>"   <?php if($doc_edit['year_doc'] === "$year_input"): echo "selected"; endif; ?>><?php echo $year_input ?></option>
        </select>
      </td>
    </table> 

    <table class="table">
      <td class="text-center" style="width: 5%;">
        <label for="data-11" class="control-label">Por:</label>
        <select class="form-control" name="data-11" placeholder="Seleccionar" title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required>
        <option value="">[Seleccionar]</option>
        <option value="1" <?php if($doc_edit['data_submitted'] === "1"): echo "selected"; endif; ?>>El (Hombre)</option>
        <option value="2" <?php if($doc_edit['data_submitted'] === "2"): echo "selected"; endif; ?>>La (Mujer)</option>
        </select>
      </td>
      <td class="text-center" style="width: 5%;">
        <label for="data-5">Titulo:</label>
        <input type="text" class="form-control" name="data-5" placeholder="Ejemplo: Lic./C./Ing." title="Titulo inicial del particular, Ejemplo: Ciudadano “C.”, Licenciado “Lic.”, Abogado. “Abog.”, Administrador. “Admr.” Arquitecto. “Arq.” Coordinador. “Coord.”, Contador. “Cr.” o “Cra.”, Doctor. “Dr.” o “Dra.”, Juez. “Jz.”" data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_per']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-6">Nombre del Particular:</label>
        <input type="text" class="form-control" name="data-6" placeholder="Nombre:" value="<?php echo remove_junk($doc_edit['data_name']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-7">Apellido Paterno:</label>
        <input type="text" class="form-control" name="data-7" placeholder="Apellido Paterno" value="<?php echo remove_junk($doc_edit['data_appat']);?>" required>
        </td>
        <td class="text-center" style="width: 10%;">
        <label for="data-8">Apellido Materno:</label>
        <input type="text" class="form-control" name="data-8" placeholder="Apellido Materno" value="<?php echo remove_junk($doc_edit['data_apmat']);?>" required>
        </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 20%;">
        <label for="data-9">Puesto Organizacion Particular:</label>
        <input type="text" class="form-control" name="data-9" placeholder="Puesto" maxlength="150" title="Titulo o Puesto del particular que presenta la solicitud (Limite 150 Letras)." data-toggle="tooltip" value="<?php echo remove_junk($doc_edit['data_position']);?>" required>
      </td>
      <?php //Dependencia (data-21) ?>
    </table>


    <?php //Habilita (data-22) ?>
    <?php //Por El o ella (data-15) ?>
    <?php //Titulo: (data-16) ?>

    <?php //Nombre: (data-17) ?>
    <?php //Apellido: (data-18) ?>
    <?php //Materno: (data-19) ?>

          <table class="table">
            <td class="text-center" style="width: 40%;"></td>
            <td class="text-center" style="width: 5%;">
              <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
            </td>
            <td class="text-center" style="width: 5%;">
            <button <?php //onclick="var e=this;setTimeout(function(){e.disabled=true;},0);return true;"  data-toggle="modal" data-target="#Modalbutton"?> type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Editar</button>
            </td>
      </table>
      </div></div></div></div>
    <?php endif;?>

  </form>
<?php endif; ?>

<?php if($select_type === '2'): //Solo Vista Seleccion 2 Edicion Tipo?>
  <form action="Δ-edit_doc?id=<?php echo $doc_edit['id']; ?>&type=2" method="POST" enctype="multipart/form-data">
      <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
      <strong><strong><span class="glyphicon glyphicon-paperclip"></span> <span>Editar Tipo</span></strong>
      <div class="pull-right">

      </div>
      </div>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Recepción:</th></tr>
      </table>

      <table class="table">
      <td class="text-center" style="width: 10%;"></td>
        <td class="text-center" style="width: 5%;">
        <label for="data-1" class="control-label">Por:</label>
        <select class="form-control" name="data-1" placeholder="Seleccionar" title="Presentada por (el o la) persona" data-toggle="tooltip" max="200" required>
        <option value="">[Seleccionar]</option>
        <option value="1" <?php if($doc_edit['data_type'] === "1"): echo "selected"; endif; ?>>Usuario Particular</option>
        <option value="6" <?php if($doc_edit['data_type'] === "6"): echo "selected"; endif; ?>>Organizacion Particular</option>
        <option value="2" <?php if($doc_edit['data_type'] === "2"): echo "selected"; endif; ?>>Dependencia</option>
        <option value="3" <?php if($doc_edit['data_type'] === "3"): echo "selected"; endif; ?>>Covid</option>
        <option value="4" <?php if($doc_edit['data_type'] === "4"): echo "selected"; endif; ?>>Solicitud Modulos</option>
        <option value="5" <?php if($doc_edit['data_type'] === "5"): echo "selected"; endif; ?>>Matrimonios Colectivos</option>
        </select>
      </td>
      <td class="text-center" style="width: 10%;"></td>
      </table> 


      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" href="Δ-edit_doc?id=<?php echo remove_junk($doc_edit['id']);?>"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
        <button <?php //onclick="var e=this;setTimeout(function(){e.disabled=true;},0);return true;"  data-toggle="modal" data-target="#Modalbutton"?> type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Editar</button>
        </td>
      </table>
      </div></div></div></div>

  </form>
<?php endif; ?>

<?php if($select_type === '3'): //Solo Vista Seleccion 3?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-heading">
      <strong><strong><span class="glyphicon glyphicon-paperclip"></span> <span>Editar Archivo</span></strong>
    </div>

    <form action="Δ-edit_doc?id=<?php echo $doc_edit['id']; ?>&type=3" method="POST" enctype="multipart/form-data">
      <table class="table">
        <td class="text-center" style="width: 20%;"> 
          <div class="input-group">
            <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar nuevo documento<input type="file" name="file_upload" style="display: none;"></label></span>
            <input type="text" class="form-control" value="<?php echo remove_junk($doc_edit['file_name_a']);?>" readonly>
          </div>
        </td>

      </table>

      <table class="table">
        <td class="text-center" style="width: 40%;"></td>

        <td class="text-center" style="width: 5%;">
          <a class="btn btn-danger" href="Δ-edit_doc?id=<?php echo remove_junk($doc_edit['id']);?>"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>

        <td class="text-center" style="width: 5%;">
        <button type="submit" name="submit" class="btn btn-warning"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Remplazar</button>
        </td>
      </table>
    </form>
  </div></div></div>

  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-heading">
        <strong><span class="glyphicon glyphicon-link"></span><span>Vista Documento</span></strong>
        <div class="pull-right">
        </div>
      </div>
      <div class="panel-body">
        <div class="pdf-view-div">
            <embed class="pdf-view" src= "<?php echo remove_junk($doc_edit['file_dir_a']);?>/<?php echo remove_junk($doc_edit['file_name_a']);?>">
        </div>
      </div>
  </div></div></div></div>


<?php endif; ?>


<?PHP//div Modal Carga?>
<div class="modal fade" id="Modalbutton" tabindex="-1" role="dialog" aria-labelledby="ModalbuttonLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content">
  <div class="modal-header">
    <h3 class="modal-title" id="ModalbuttonLabel">
    <strong><span class="glyphicon glyphicon-alert"></span>  <span>Espere un Momento</span></strong>
    </h3>
  </div>
  <div class="modal-body">
  <div align="center"><h1>Generando Oficio</h1></div>
  <div align="center"><p><img src="libs\images\loader\preloader.gif" width="100" height="100" alt="Charge"></p></div>
  </div>

  <div class="modal-footer">

  </div>

</div></div></div></div>
<?php //Fin Modal ?>

<?php include_once('layouts/footer.php'); ?>
