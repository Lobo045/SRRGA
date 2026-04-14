<?php
  $page_title = 'Agregar Solicitud';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  include_once('Σ-a-data.php');
  
  //$recent_doc = find_recent_product_added('4');
  $recent_doc   = join_docs_table_recent_Δ();
  $all_concept  = find_d_type_concept('1');
  $all_depend   = find_all_A_O('d_dependencies','dep_name','ASC');
  $all_typedoc  = find_allactive('d_type_doc');
  $year_input   = date('Y');
  $year_input_1 = ($year_input-1);
  $year_input_2 = ($year_input-2);
  $year_input_3 = ($year_input-3);
  $year_input_4 = ($year_input-4);

  $fechaHoy   = date('Y-m-d');


  $actos = ["NACIMIENTO","MATRIMONIO","DIVORCIO","DEFUNCION","RECONOCIMIENTO"];
  $user = current_user();
  $userid = remove_junk(ucfirst($user['id']));
?>


<?php 
$data_03_s = remove_junk($db->escape($_POST['data-03-s'])); //Departamento asignado del procedimiento a atender  
$data_acto = find_acto_Σ($data_03_s);
foreach ($data_acto as $dact):?>
  <?php $data_03 = remove_junk($dact['tip_acto']);?>
<?php endforeach; ?>

<?php
  if(isset($_POST['Σ-add_doc_judge'])){
    $req_fields   = array('data-04','data-05','data-06');
    validate_fields($req_fields);
    if(empty($errors)){


    if($select_decry === '1'){// BITACORA DE PROCEDIMIENTOS DE ACLARACION
      //$data_01 = remove_junk($db->escape($_POST['data-01'])); //ID Automatico data-01
      $data_02 = $select_decry; //Tipo de Proceso con $data_select o $select_decry
      $data_03 = $data_03; //tipo de Acto N,D,M,Div,Rec,Ado
      $data_04 = remove_junk($db->escape($_POST['data-04'])); //Nombre Sol
      $data_05 = remove_junk($db->escape($_POST['data-05'])); //Apellido Pat Sol
      $data_06 = remove_junk($db->escape($_POST['data-06'])); //Apellido Mat Sol
      $data_name_check = remove_junk($db->escape($_POST['data-name-c'])); //Check
      if(empty($data_name_check)){
        //Nombre Igual
        $check_name = '0';
        $data_07 = remove_junk($db->escape($_POST['data-04'])); //Nombre Documento
        $data_08 = remove_junk($db->escape($_POST['data-05'])); //Apellido Pat Doc
        $data_09 = remove_junk($db->escape($_POST['data-06'])); //Apellido Mat Doc
      }
      if($data_name_check === '1'){
        //Nombre Diferente
        $check_name = '1';
        $data_07 = remove_junk($db->escape($_POST['data-07'])); //Nombre Documento
        $data_08 = remove_junk($db->escape($_POST['data-08'])); //Apellido Pat Doc
        $data_09 = remove_junk($db->escape($_POST['data-09'])); //Apellido Mat Doc
      }
        $data_10 = remove_junk($db->escape($_POST['data-10'])); //Numero de expediente interno (0000)
        $data_11 = NULL; //Numero de expediente Judicial (0000/2024)
        $data_12 = remove_junk($db->escape($_POST['data-12'])); //Nombre de Archivo generado aleatorio
        $data_13 = remove_junk($db->escape($_POST['data-13'])); //Tipo de Archivo aceptado solo en PDF.
        $data_14 = remove_junk($db->escape($_POST['data-14'])); //Direccion de almacenamiento del archivo
        $data_15 = NULL; //Numero de Boleta


        $data_18 = remove_junk($db->escape($_POST['data-18'])); //Telefono de Contacto
        $data_19 = NULL; //Cadena de SIRABI
        $data_20 = remove_junk($db->escape($_POST['data-20'])); //Folio de Boleta de Pago
        $data_21 = NULL; //Folio de Verificacion de Pago
        $data_22 = NULL; //Usuario que Modifica
        $data_23 = NULL; //Fecha de edicion de la solicitud o cambios realizados
        $data_24 = NULL; //Departamento que Edito
        $data_25 = NULL; //Usuario que atiende
        $data_26 = NULL; //Fecha de Atencion de la solicitud
        $data_27 = NULL; //Departamento que atendio
        $data_28 = NULL; //Lo que Realizaron escrito
        $data_29 = $usid; //Usuario que agrega la solicitud
        $data_30 = $depto; //Departamento que agrega la Solicitud
        $data_31 = $date; //Primera fecha de movimiento de ingreso
        $data_32 = $date; //Ultima fecha de movimiento
        $data_33 = NULL; //Fecha de asignacion
        $data_34 = NULL; //Usuario que asigna
        $data_35 = remove_junk($db->escape($_POST['data-35'])); //Departamento asignado del procedimiento a atender
        $data_36 = NULL; //Revision de que el usuario lo Inhabilita
        $data_37 = NULL; //Detalle de Inhablilitado
        $data_38 = NULL; //Fecha cuando se Inhabilito
        $data_39 = '1'; //Vista en las ventanas
        $data_40 = NULL; //doc_sol
    }

    //$new_name     = randString(8).'0'.'.pdf';
    $dir_01       = "uploads/docs/B/Data-01";
    //$name         = "$new_name";

    //////////////////////////////////
    
    if($data_name_check === '1'){
      $data_curp        = remove_junk($db->escape($_POST['data-curp']));
      $data_acta        = remove_junk($db->escape($_POST['data-acta']));
      $data_name        = $data_07;
      $data_apt1        = $data_08;
      $data_apt2        = $data_09;
    }
    else{
      $data_curp        = remove_junk($db->escape($_POST['data-curp']));
      $data_acta        = remove_junk($db->escape($_POST['data-acta']));
      $data_name        = $data_04;
      $data_apt1        = $data_05;
      $data_apt2        = $data_06;
    }


    if($data_03_s === '1' OR $data_03_s === '2'){ //nacimento
        ?>
        <script>
          console.log('Nacimiento')
        </script>
        <?php
      include_once("endpointConcection/nacimento.php");
        if($resultado['status'] === 'False'){
          $session->msg('d', 'No se encontro el acta');
          redirect('¤-main_menu', false);
        }
        foreach ($resultado['result'] as $result) {
          if(str_contains($data_acta, $result['ACTA'])){

            include_once("endpointConcection/nacimentoMapper.php");
            $data_acto = '1';

            
              global $db;
              $sql = "INSERT INTO rc_jucio( 
              time_type, id_user_reg, first_move,
              acto, curp, entidad, libro, municipio, tomo, oficialia, acta, anio, bis,
              ap_pat, ap_mat, nom, fech_reg, nacn, edad,
              ap_pat_prom1, ap_mat_prom1, nom_prom1 , edad_prom1, e_civil_prom1, nacio_prom1, domicilio_prom1,
              ap_pat_prom2, ap_mat_prom2, nom_prom2, edad_prom2, e_civil_prom2, nacio_prom2, domicilio_prom2,
              director) VALUES 
              (
              0, $userid, '{$fechaHoy}',
              $data_acto, '{$per_curp}', '{$per_ent}' , '{$per_lib}', '{$per_mun}', '{$per_tom}', '{$per_ofi}' , '{$per_act}', '{$per_ani}', '{$per_bis}',
              '{$per_ap1}', '{$per_ap2}', '{$per_nom}', '{$per_fec_r}', '{$per_fec_n}' , '{$edad}', 
              '{$per_ar1_per1}', '{$per_ap2_per1}', '{$per_nom_per1}', null, 0 , '{$per_nac_per1}', 'No Tiene Registrado Domicilio', 
              '{$per_ar1_per2}', '{$per_ap2_per2}', '{$per_nom_per2}', null, 0 , '{$per_nac_per2}', 'No Tiene Registrado Domicilio',
              'LIC. ABELARDO GARCIA GONZALEZ');";

              if($db->query($sql)){
              } else {
                $session->msg('d','Lo siento, Registro falló.');
                redirect('¤-main_menu', false);
              }
              if($resultado['status'] === 'False'){
                $session->msg('d','Lo siento, Registro falló.');
                redirect('¤-main_menu', false);
              }

              $new_jud = get_newst_judge_rc();
              $id_jud = $new_jud[0]['id'];

              global $db;
              $sql = " INSERT INTO rc_jucio_compa(id_juico, ap_pat_prom1, ap_mat_prom1 , nom_prom1, edad_prom1, ecvil_prom1 ,prof_prom1, nacio_prom1, domi_prom1) VALUES 
                        ('{$id_jud}','{$per_ap1}', '{$per_ap2}', '{$per_nom}', '{$edad}', 0, 0, 'MEXICANA', 'No Tiene Registrado Domicilio'); ";
              if($db->query($sql)){
              } else {
                $session->msg('d','Lo siento, Registro falló.');
                redirect('¤-main_menu', false);
              }

              $pass = 1;
          }
          if($pass != 1){
                $session->msg('d','Lo siento, Registro falló.');
                redirect('¤-main_menu', false);
          }
        }

    }else if($data_03_s === '5' OR $data_03_s === '6'){ //Matrimonio
        ?>
        <script>
          console.log('Matrimonio')
        </script>
        <?php
        include_once("endpointConcection/matrimonio.php");
      if($resultado['status'] === 'False'){
        $session->msg('d', 'No se encontro el acta');
        redirect('¤-main_menu', false);
      }
      foreach ($resultado['result'] as $result) {
        if(str_contains($data_acta, $result['acta'])){

          include_once("endpointConcection/matrimonioMapper.php");
          $data_acto = '2';

          global $db;
          $sql = "INSERT INTO rc_jucio(
          time_type, id_user_reg, first_move,
          acto, curp, entidad, libro, municipio, tomo, oficialia, acta, anio, bis, 
          ap_pat, ap_mat, nom, fech_reg, nacn, edad,
          ap_pat_prom1, ap_mat_prom1, nom_prom1 , edad_prom1, e_civil_prom1, nacio_prom1, domicilio_prom1,
          ap_pat_prom2, ap_mat_prom2, nom_prom2, edad_prom2, e_civil_prom2, nacio_prom2, domicilio_prom2,
          director) VALUES 
          (
          0, $userid, '{$fechaHoy}',
          $data_acto, '{$data_curp}', '{$per_ent}' , '{$per_lib}', '{$per_mun}', '{$per_tom}', '{$per_ofi}' , '{$per_act}', '{$per_ani}', '{$per_bis}',
          '{$data_apt1}', '{$data_apt2}', '{$data_name}', '{$per_fec_r}', '{$per_fec_n}' , '{$edad}', 
          '{$per_ar1_per1}', '{$per_ap2_per1}', '{$per_nom_per1}', null, 0 , '{$per_nac_per1}', 'No Tiene Registrado Domicilio', 
          '{$per_ar1_per2}', '{$per_ap2_per2}', '{$per_nom_per2}', null, 0 , '{$per_nac_per2}', 'No Tiene Registrado Domicilio',
          'LIC. ABELARDO GARCIA GONZALEZ');";


            if($db->query($sql)){
            } else {
              $session->msg('d','Lo siento, Registro falló.');
              redirect('¤-main_menu', false);
            }
            if($resultado['status'] === 'False'){
              $session->msg('d','Lo siento, Registro falló.');
              redirect('¤-main_menu', false);
            }

              $new_jud = get_newst_judge_rc();
              $id_jud = $new_jud[0]['id'];
        
              global $db;
              $sql1 = " INSERT INTO rc_jucio_compa(id_juico, ap_pat_prom1, ap_mat_prom1 , nom_prom1, edad_prom1, ecvil_prom1 ,prof_prom1, nacio_prom1, domi_prom1, ap_pat_prom2, ap_mat_prom2 , nom_prom2, edad_prom2, ecvil_prom2 ,prof_prom2, nacio_prom2, domi_prom2) VALUES 
                        ('{$id_jud}','{$per_ar1_per1}', '{$per_ap2_per1}', '{$per_nom_per1}', NULL, 0, 0, 'MEXICANA', 'No Tiene Registrado Domicilio','{$per_ar1_per2}', '{$per_ap2_per2}', '{$per_nom_per2}', NULL, 0, 0, 'MEXICANA', 'No Tiene Registrado Domicilio'); ";

              if($db->query($sql1)){
              } else {
                $session->msg('d','Lo siento, Registro falló.');
                redirect('¤-main_menu', false);
              }

        }else{
                $session->msg('d','Lo siento, Registro falló.');
                redirect('¤-main_menu', false);
          }
      }


    }else if($data_03_s === '7' OR $data_03_s === '8'){ //Divorcio 
        ?>
        <script>
          console.log('Divorcio')
        </script>
        <?php
      include_once("endpointConcection/divorcio.php");
        if($resultado['status'] === 'False'){
          $session->msg('d', 'No se encontro el acta');
          redirect('¤-main_menu', false);
        }
        foreach ($resultado['result'] as $result) {
          if(str_contains($data_acta, $result['acta'])){
            include_once("endpointConcection/divorcioMapper.php");
            $data_acto = '3';
            global $db;
            $sql = "INSERT INTO rc_jucio(
            time_type, id_user_reg, first_move,
            acto, curp, entidad, libro, municipio, tomo, oficialia, acta, anio, bis,
            ap_pat, ap_mat, nom, fech_reg, nacn, edad,
            ap_pat_prom1, ap_mat_prom1, nom_prom1 , edad_prom1, e_civil_prom1, nacio_prom1, domicilio_prom1,
            ap_pat_prom2, ap_mat_prom2, nom_prom2, edad_prom2, e_civil_prom2, nacio_prom2, domicilio_prom2,
            director) VALUES 
            (
            0, $userid, '{$fechaHoy}',
            $data_acto, '{$data_curp}', '{$per_ent}' , '{$per_lib}', '{$per_mun}', '{$per_tom}', '{$per_ofi}' , '{$per_act}', '{$per_ani}', '{$per_bis}',
            '{$data_apt1}', '{$data_apt2}', '{$data_name}', '{$per_fec_r}', '{$per_fec_n}' , '{$edad}', 
            '{$per_ar1_per1}', '{$per_ap2_per1}', '{$per_nom_per1}', null, 0 , '{$per_nac_per1}', 'No Tiene Registrado Domicilio', 
            '{$per_ar1_per2}', '{$per_ap2_per2}', '{$per_nom_per2}', null, 0 , '{$per_nac_per2}', 'No Tiene Registrado Domicilio',
            'LIC. ABELARDO GARCIA GONZALEZ');";
            if($db->query($sql)){
            } else {
              $session->msg('d','Lo siento, Registro falló.');
              redirect('¤-main_menu', false);
            }

              $new_jud = get_newst_judge_rc();
              $id_jud = $new_jud[0]['id'];
              global $db;
              $sql1 = " INSERT INTO rc_jucio_compa(id_juico, ap_pat_prom1, ap_mat_prom1 , nom_prom1, edad_prom1, ecvil_prom1 ,prof_prom1, nacio_prom1, domi_prom1, ap_pat_prom2, ap_mat_prom2 , nom_prom2, edad_prom2, ecvil_prom2 ,prof_prom2, nacio_prom2, domi_prom2) VALUES 
                        ('{$id_jud}','{$per_ar1_per1}', '{$per_ap2_per1}', '{$per_nom_per1}', NULL, 0, 0, 'MEXICANA', 'No Tiene Registrado Domicilio','{$per_ar1_per2}', '{$per_ap2_per2}', '{$per_nom_per2}', NULL, 0, 0, 'MEXICANA', 'No Tiene Registrado Domicilio'); ";

              if($db->query($sql1)){
              }else {
                $session->msg('d','Lo siento, Registro falló.');
                redirect('¤-main_menu', false);
              }

          }else{
            $session->msg('d','Lo siento, Registro falló.');
            redirect('¤-main_menu', false);
          }
      }
    }else if($data_03_s === '3' OR $data_03_s === '4'){ //Defuncion 
      include_once("endpointConcection/divorcio.php");
    
        if($resultado['status'] === 'False'){
          $session->msg('d', 'No se encontro el acta');
          redirect('¤-main_menu', false);
        }
        foreach ($resultado['result'] as $result) {
          if(str_contains($data_acta, $result['acta'])){
            include_once("endpointConcection/divorcioMapper.php");
            $data_acto = '4';
            global $db;
            $sql = "INSERT INTO rc_jucio(
            time_type, id_user_reg, first_move,
            acto, curp, entidad, libro, municipio, tomo, oficialia, acta, anio, bis,
            ap_pat, ap_mat, nom, fech_reg, nacn, edad,
            ap_pat_prom1, ap_mat_prom1, nom_prom1 , edad_prom1, e_civil_prom1, nacio_prom1, domicilio_prom1,
            ap_pat_prom2, ap_mat_prom2, nom_prom2, edad_prom2, e_civil_prom2, nacio_prom2, domicilio_prom2
            director) VALUES 
            (
            0, $userid, '{$fechaHoy}',
            $data_acto, '{$data_curp}', '{$per_ent}' , '{$per_lib}', '{$per_mun}', '{$per_tom}', '{$per_ofi}' , '{$per_act}', '{$per_ani}', '{$per_bis}',
            '{$data_apt1}', '{$data_apt2}', '{$data_name}', '{$per_fec_r}', '{$per_fec_n}' , '{$edad}', 
            '{$per_ar1_per1}', '{$per_ap2_per1}', '{$per_nom_per1}', null, 0 , '{$per_nac_per1}', 'No Tiene Registrado Domicilio', 
            '{$per_ar1_per2}', '{$per_ap2_per2}', '{$per_nom_per2}', null, 0 , '{$per_nac_per2}', 'No Tiene Registrado Domicilio',
            'LIC. ABELARDO GARCIA GONZALEZ');";

              global $db;
              $sql = " INSERT INTO rc_jucio_compa(id_juico, ap_pat_prom1, nom_prom1, ap_mat_prom1 ,edad_prom1, ecvil_prom1 ,prof_prom1, nacio_prom1, domi_prom1, nom_prom2, ap_mat_prom2 ,edad_prom2, ecvil_prom2 ,prof_prom2, nacio_prom2, domi_prom2) VALUES 
                        ('{$id_jud}','{$per_ar1_per1}', '{$per_ap2_per1}', '{$per_nom_per1}', NULL, 0, 0, 'MEXICANA', 'No Tiene Registrado Domicilio','{$per_ar1_per2}', '{$per_ap2_per2}', '{$per_nom_per2}', NULL, 0, 0, 'MEXICANA', 'No Tiene Registrado Domicilio'); ";

              if($db->query($sql)){
              } else {
                $session->msg('d','Lo siento, Registro falló.');
                redirect('¤-main_menu', false);
              }


            if($db->query($sql)){
            } else {
              $session->msg('d','Lo siento, Registro falló.');
              redirect('¤-main_menu', false);
            }
          }else{
            $session->msg('d','Lo siento, Registro falló.');
            redirect('¤-main_menu', false);
          }
      }
    }
    /////////////////////////////////


    $data_04  = encri_d_form($data_04); //Nombre Sol
    $data_05  = encri_d_form($data_05); //Apellido Pat Sol
    $data_06  = encri_d_form($data_06); //Apellido Mat Sol
    $data_07  = encri_d_form($data_07); //Nombre Documento
    $data_08  = encri_d_form($data_08); //Apellido Pat Doc
    $data_09  = encri_d_form($data_09); //Apellido Mat Doc
    $data_10  = encri_d_form($data_10); //Numero de Expediente
    if($data_10 === encri_d_form(NULL)){$data_10 = NULL;}
    $data_11  = encri_d_form($data_11); //Numero de Jud
    if($data_11 === encri_d_form(NULL)){$data_11 = NULL;}
    $data_12  = NULL; //Nombre Achivo
    $data_13  = NULL; //Tipo



    $datePathY  = date("Y", strtotime($date));
    $datePathM  = date("m", strtotime($date));
    $PathC  = $datePathY.'/'.$datePathM;
    $data_14  = encri_d_form($dir_01."/".$PathC); //Direccion


    $data_18  = encri_d_form($data_18); //Tel
    $data_19  = encri_d_form($data_19); //Cadena
    if($data_19 === encri_d_form(NULL)){$data_19 = NULL;}
    $data_20  = encri_d_form($data_20); //Folio Boleta
    if($data_20 === encri_d_form(NULL)){$data_20 = NULL;}
    $data_21  = encri_d_form($data_21); //Folio de Verificacion de Pago
    if($data_21 === encri_d_form(NULL)){$data_21 = NULL;}
    $creco    = encri_d_form($rec_add);



    $query  = "INSERT INTO s_binnacle_rc ";
    $query .=" (tip_process,tip_acto_s,tip_acto,nom_reg,apepat_reg,apemat_reg,nom_act,apepat_act,apemat_act,file_num_int,file_num_jud,file_name_i,file_type_i,file_dir_i,file_size_i,ticket_num,tel_cont,cad_act,ticket_pay,ticket_check,us_mod,edit_mov,edit_are,us_atend,atend_mov,atend_are,detail_atend,us_add,us_are,first_mov,last_mov,assign_mov,us_assign,are_assign,check_inhab,detail_inhab,inhab_mov,active,doc_sol,check_name,record)";
    $query .=" VALUES ";
    $query .=" ('$data_02','$data_03_s','$data_03','$data_04','$data_05','$data_06','$data_07','$data_08','$data_09','$data_10','$data_11','$data_12','$data_13','$data_14','0','$data_15','$data_18','$data_19','$data_20','$data_21','$data_22','$data_23','$data_24','$data_25','$data_26','$data_27','$data_28','$data_29','$data_30','$data_31','$data_32','$data_33','$data_34','$data_35','$data_36','$data_37','$data_38','$data_39','$data_40','$check_name','$creco')";
    if($db->query($query)){

      $new_bin = get_newst_binnacle_rc();
      $new_jud = get_newst_judge_rc();
      $id_bin = $new_bin[0]['id'];
      $id_jud = $new_jud[0]['id'];

      global $db;
      $sql  = " UPDATE rc_jucio SET id_binnacle_rc = '{$id_bin}' WHERE id = '{$id_jud}';";
      $db->query($sql);

    //$docs = new DocsΣ();
    //$docs->upload_docs_Σ_a($_FILES['file_upload'],$data_01,$data_02,$data_03,$data_04,$data_05,$data_06,$data_07,$data_08,$data_09,$data_10,$data_11,$data_12,$data_13,$data_14,$data_15,$data_16,$data_17,$data_18,$data_19,$data_20,$data_21,$data_22,$data_23,$data_24,$data_25,$data_26,$data_27,$data_28,$data_29,$data_30,$data_31,$data_32,$data_33,$data_34,$data_35,$data_36,$data_37,$data_38,$data_39,$data_40,$name,$dir_01,$date,$check_name,$rec_add);
    //if($docs->process_docs_Σ_a()){

      $log = log_Σ($id_decry,'1',encri_d_form('Se agrega la peticion.'),$data_03,$usid,$depto,$date,'1',$select_decry,encri_d_form($rec_add));
      $session->msg('s',"Agregado exitosamente.");
      redirect( '¤-add_judge?select=1&id='.$id_jud, false);
    } else {
      $session->msg('d',' Lo siento, registro falló.');
      //$session->msg('d',' Lo siento, registro falló. '.join($docs->errors).' ');
      redirect('Σ-add_doc_judge', false);
    }
  } else{
    $session->msg("d", $errors);
    redirect('Σ-add_doc_judge',false);
  }
 }

?>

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

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<?php if($select_decry === '0'): //if(IS_NULL($select_decry)):?>
  <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-book"></span><span>Seleccionar Bitacora:</span></strong>
    </div>
    <div class="panel-body">
      <a href="Σ-add_doc_judge?select=<?php echo spec_cha_e('1');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Procedimiento de Aclaración</a>
      <!-- <a href="Σ-add_doc_judge?select=<?php echo spec_cha_e('2');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Procedimiento de rectificación Particulares</a>
      <a href="Σ-add_doc_judge?select=<?php echo spec_cha_e('3');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Procedimientos de rectificación registro civil</a>
      <a href="Σ-add_doc_judge?select=<?php echo spec_cha_e('4');?>" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Procedimientos de correccion</a> -->
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
    </div>
  </div></div></div></div>
<?php endif; ?>

<form method="post" action="Σ-add_doc_judge?select=<?php echo remove_junk($data_select); ?>" enctype="multipart/form-data" class="clearfix" autocomplete="off">
  <?php if($select_decry === '1'): ?>
    <div class="panel-body"><div class="row"><div class="col-md-12"><div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>Ingreso de bitácora de procedimiento de aclaración <?php echo $fechaHoy ?> </span></strong>
        <div class="pull-right">
        </div>
      </div>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Datos de Solicitud:</th></tr>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-04">Nombre Solicitante:</label>
          <input type="text" class="form-control" name="data-04" placeholder="Nombre" title="Nombre de la persona que solicita el tramite." data-toggle="tooltip" maxlength="40" autocomplete="off" required>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-05">Apellido Paterno Solicitante:</label>
          <input type="text" class="form-control" name="data-05" placeholder="Apellido" title="Apellido paterno de la persona que solicita el tramite." data-toggle="tooltip" maxlength="20" autocomplete="off" required>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-06">Apellido Materno Solicitante:</label>
          <input type="text" class="form-control" name="data-06" placeholder="Apellido" title="Apellido materno de la persona que solicita el tramite." data-toggle="tooltip" maxlength="20" autocomplete="off" required>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;"></td>
        <td class="text-center" style="width: 20%;">
          <label for="data-name-c" class="control-label">El nombre del solicitante es diferente al documento?:</u></label>
          <p class="form-view">Habilite: <input onchange="checknh(this.checked);" title="Si el nombre del solicitante y en el documento es el mismo, no habilite esta opción, el sistema pondrá el nombre en automático, si es diferente, habilite y escriba el nombre del documento." data-toggle="tooltip" type="checkbox" id="check" name="data-name-c" value='1'></p>
        </td>
        <td class="text-center" style="width: 20%;"></td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-07">Nombre Documentación:</label>
          <input type="text" class="form-control" id="data-u-1" name="data-07" placeholder="Nombre" title="Nombre de la persona que esta en el documento." data-toggle="tooltip" maxlength="40" autocomplete="off" required disabled>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-08">Apellido Paterno Documentación:</label>
          <input type="text" class="form-control" id="data-u-2" name="data-08" placeholder="Apellido" title="Apellido paterno de la persona que esta en el documento." data-toggle="tooltip" maxlength="20" autocomplete="off" required disabled>
        </td>
        <td class="text-center" style="width: 10%;">
          <label for="data-09">Apellido Materno Documentación:</label>
          <input type="text" class="form-control" id="data-u-3" name="data-09" placeholder="Apellido" title="Apellido materno de la persona que esta en el documento." data-toggle="tooltip" maxlength="20" autocomplete="off" required disabled>
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 20%;"></td>
        <td class="text-center" style="width: 20%;">
          <label for="data-03-s" class="control-label">Tipo de Acta:</label>
          <select class="form-control" name="data-03-s" title="Tipo de acta del documento." data-toggle="tooltip" required>
          <option value="">Tipo de Acta</option>
          <?php  foreach ($all_acs as $tact): ?>
          <option value="<?php echo (int)$tact['id']; ?>" <?php if($act_edit['tip_acto'] === $tact['id']): echo "Selected"; endif; ?> >
          <?php echo $tact['tip_toname'] ?></option>
          <?php endforeach; ?>
          </select>
        </td>
        <td class="text-center" style="width: 20%;"></td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;">
          <label for="data-10">No. Expediente Interno:</label>
          <input type="text" class="form-control" name="data-10" placeholder="No." title="Numero expediente de registro interno" data-toggle="tooltip" maxlength="40" autocomplete="off" required>
        </td>

        <td class="text-center" style="width: 10%;">
          <label for="data-18">Telefono de Contacto:</label>
          <input type="text" class="form-control" id="phonetel" name="data-18" placeholder="Numero de Telefono (Opcional)" title="Numero de Telefono (Opcional)" data-toggle="tooltip">
        </td>
      </table>

      <table class="table">
        <td class="text-center" style="width: 10%;"></td>
        <td class="text-center" style="width: 10%;">
          <label for="data-20">Folio de Boleta de Pago:</label>
          <input type="text" class="form-control form-number" name="data-20" placeholder="No." title="Folio de boleta de pago." data-toggle="tooltip" maxlength="10" autocomplete="off" required>
        </td>
        <td class="text-center" style="width: 10%;"></td>
      </table>

    <table class="table">
      
      <td class="text-center" style="width: 30%;">
        <label for="data-01" class="control-label">CURP (Opcional) </label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-curp" placeholder="CURP" title="CURP" data-toggle="tooltip" maxlength="60" >
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-02" class="control-label">No. Acta</label>
        <input type="text" class="form-control" name="data-acta" placeholder="Numero de Acta" title="Numero de acta" data-toggle="tooltip" maxlength="60" required>
      </td>
    </table>

      <?php if($view === 'No'): ?>
      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Adjuntar archivo escaneado: (Debe ser Documento PDF y menos de 150MB de peso)</th></tr>
      </table>
      <table class="table">
        <td class="text-center" style="width: 20%;"></td>
        <td class="text-center"  style="width: 30%;">
          <div class="form-group"><div class="input-group">
              <span class="input-group-btn"><label class="btn-search btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Seleccionar PDF<input type="file" name="file_upload" style="display: none;"></label></span>
              <input type="text" class="form-control" readonly>
          </div>
        </td>
        <td class="text-center" style="width: 20%;"></td>
      </table>
      <?php endif;?> 

      <?php if($view === 'No'): ?>
      <table class="table">
        <td class="text-center" style="width: 20%;"></td>
        <td class="text-center" style="width: 20%;">
          <label for="data-35" class="control-label">Asignar Departamento:</label>
          <select class="form-control" name="data-35" title="Tipo de acta del documento." data-toggle="tooltip" required>
          <option value="">Departamento:</option>
          <?php  foreach ($all_dept as $dept): ?>
          <option value="<?php echo (int)$dept['id']; ?>">
          <?php echo $dept['area_name'] ?></option>
          <?php endforeach; ?>
          </select>
        </td>
        <td class="text-center" style="width: 20%;"></td>
      </table>
      <?php endif;?>

      <table class="table">
        <td class="text-center" style="width: 40%;"></td>
        <td class="text-center" style="width: 5%;">
        <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
        </td>
        <td class="text-center" style="width: 5%;">
          <button type="submit" name="Σ-add_doc_judge" class="btn btn-accept"  <?php //id="waside" onclick="button_add(true)"?>><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
        </td>
      </table>
    </div></div></div></div>
  <?php endif;?>
</form>

<?php include_once('layouts/footer.php'); ?>