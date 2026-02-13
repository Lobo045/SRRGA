<?php
  $page_title = 'Subir Documento';
  require('includes/load.php');
  include_once('layouts/header.php');

  // include_once('ø-a-data.php');
  // $all_origin  = find_table_dept('pi_origin','list','ASC',$area);
  $actos = ["NACIMIENTO","MATRIMONIO","DIVORCIO","DEFUNCION","RECONOCIMIENTO"];
  $user = current_user();
  $userid = remove_junk(ucfirst($user['id']));


?>

<?php
if (isset($_POST['submit'])) {

    $data_curp        = remove_junk($db->escape($_POST['data-curp']));
    $data_acta        = remove_junk($db->escape($_POST['data-acta']));
    // $$data_name        = remove_junk($db->escape($_POST['data-03']));//Nombre
    // $$data_apt1        = remove_junk($db->escape($_POST['data-04']));//Apellido pat
    // $$data_apt2        = remove_junk($db->escape($_POST['data-05']));//Apellido Mat
    $data_acto        = remove_junk($db->escape($_POST['data-acto']));

    if($data_acto === '1'){ //nacimento
      include_once("endpointConcection/nacimento.php");
        if($resultado['status'] === 'False'){
          $session->msg('d', 'No se encontro el acta');
          redirect('¤-main_menu', false);
        }
        foreach ($resultado['result'] as $result) {
          if(str_contains($data_acta, $result['ACTA'])){

          include_once("endpointConcection/nacimentoMapper.php");
          
          global $db;
          $sql = "INSERT INTO rc_jucio( 
          time_type, id_user_reg,
          acto, curp, entidad, libro, municipio, tomo, oficialia, acta, anio, bis,
          ap_pat, ap_mat, nom, fech_reg, nacn, edad,
          ap_pat_prom1, ap_mat_prom1, nom_prom1 , edad_prom1, e_civil_prom1, nacio_prom1, domicilio_prom1,
          ap_pat_prom2, ap_mat_prom2, nom_prom2, edad_prom2, e_civil_prom2, nacio_prom2, domicilio_prom2) VALUES 
          (
          0, $userid,
          $data_acto, '{$data_curp}', '{$per_ent}' , '{$per_lib}', '{$per_mun}', '{$per_tom}', '{$per_ofi}' , '{$per_act}', '{$per_ani}', '{$per_bis}',
          '{$per_ap1}', '{$per_ap2}', '{$per_nom}', '{$per_fec_r}', '{$per_fec_n}' , '{$edad}', 
          '{$per_ar1_per1}', '{$per_ap2_per1}', '{$per_nom_per1}', null, 0 , '{$per_nac_per1}', 'No Tiene Registrado Domicilio', 
          '{$per_ar1_per2}', '{$per_ap2_per2}', '{$per_nom_per2}', null, 0 , '{$per_nac_per2}', 'No Tiene Registrado Domicilio');";


            if($db->query($sql)){

              $session->msg('s', 'Se agrego el concepto');
              redirect('¤-main_menu', false);
            } else {
              $session->msg('d','Lo siento, Registro falló.');
              redirect('¤-main_menu', false);
            }
          }
        }
        $session->msg('d', 'No se encontro el acta en nigun lugar');
        redirect('¤-main_menu', false);

    }
    else if($data_acto === '2'){ //Matrimonio
        ?>
        <script>
          console.log('Matrimonio')
        </script>
        <?php
        include_once("endpointConcection/matrimonio.php");
      if($resultado['status'] === 'False'){
        ?>
        <script>
          console.log('<?php $resultado['status'] ?>')
        </script>
        <?php
        $session->msg('d', 'No se encontro el acta');
        redirect('¤-main_menu', false);
      }
      foreach ($resultado['result'] as $result) {
        if(str_contains($data_acta, $result['acta'])){

        include_once("endpointConcection/matrimonioMapper.php");
        
        global $db;
        $sql = "INSERT INTO rc_jucio(
        time_type, id_user_reg,
        acto, curp, entidad, libro, municipio, tomo, oficialia, acta, anio, bis, 
        ap_pat, ap_mat, nom, fech_reg, nacn, edad,
        ap_pat_prom1, ap_mat_prom1, nom_prom1 , edad_prom1, e_civil_prom1, nacio_prom1, domicilio_prom1,
        ap_pat_prom2, ap_mat_prom2, nom_prom2, edad_prom2, e_civil_prom2, nacio_prom2, domicilio_prom2) VALUES 
        (
        0, $userid,
        $data_acto, '{$data_curp}', '{$per_ent}' , '{$per_lib}', '{$per_mun}', '{$per_tom}', '{$per_ofi}' , '{$per_act}', '{$per_ani}', '{$per_bis}',
        '{$data_apt1}', '{$data_apt2}', '{$data_name}', '{$per_fec_r}', '{$per_fec_n}' , '{$edad}', 
        '{$per_ar1_per1}', '{$per_ap2_per1}', '{$per_nom_per1}', null, 0 , '{$per_nac_per1}', 'No Tiene Registrado Domicilio', 
        '{$per_ar1_per2}', '{$per_ap2_per2}', '{$per_nom_per2}', null, 0 , '{$per_nac_per2}', 'No Tiene Registrado Domicilio');";


          if($db->query($sql)){
          } else {
            $session->msg('d','Lo siento, Registro falló.');
            redirect('¤-main_menu', false);
          }
          if($resultado['status'] === 'False'){
            $session->msg('d','Lo siento, Registro falló.');
            redirect('¤-main_menu', false);
          }

        }
      }


    }else if($data_acto === '3'){ //Divorcio 
      include_once("endpointConcection/divorcio.php");
    
        if($resultado['status'] === 'False'){
          $session->msg('d', 'No se encontro el acta');
          redirect('¤-main_menu', false);
        }
        foreach ($resultado['result'] as $result) {
          if(str_contains($data_acta, $result['acta'])){

          include_once("endpointConcection/divorcioMapper.php");
          
          global $db;
          $sql = "INSERT INTO rc_jucio(
          time_type, id_user_reg,
          acto, curp, entidad, libro, municipio, tomo, oficialia, acta, anio, bis,
          ap_pat, ap_mat, nom, fech_reg, nacn, edad,
          ap_pat_prom1, ap_mat_prom1, nom_prom1 , edad_prom1, e_civil_prom1, nacio_prom1, domicilio_prom1,
          ap_pat_prom2, ap_mat_prom2, nom_prom2, edad_prom2, e_civil_prom2, nacio_prom2, domicilio_prom2) VALUES 
          (
          0, $userid,
          $data_acto, '{$data_curp}', '{$per_ent}' , '{$per_lib}', '{$per_mun}', '{$per_tom}', '{$per_ofi}' , '{$per_act}', '{$per_ani}', '{$per_bis}',
          '{$$data_apt1}', '{$$data_apt2}', '{$$data_name}', '{$per_fec_r}', '{$per_fec_n}' , '{$edad}', 
          '{$per_ar1_per1}', '{$per_ap2_per1}', '{$per_nom_per1}', null, 0 , '{$per_nac_per1}', 'No Tiene Registrado Domicilio', 
          '{$per_ar1_per2}', '{$per_ap2_per2}', '{$per_nom_per2}', null, 0 , '{$per_nac_per2}', 'No Tiene Registrado Domicilio');";


            if($db->query($sql)){

              $session->msg('s', 'Se agrego el concepto');
              redirect('¤-main_menu', false);
            } else {
              $session->msg('d','Lo siento, Registro falló.');
              redirect('¤-main_menu', false);
            }
          }
      }
      $session->msg('d', 'No se encontro el acta');
      redirect('¤-main_menu', false);

    }else if($data_acto === '4'){ //Divorcio 
      include_once("endpointConcection/divorcio.php");
    
        if($resultado['status'] === 'False'){
          $session->msg('d', 'No se encontro el acta');
          redirect('¤-main_menu', false);
        }
        foreach ($resultado['result'] as $result) {
          if(str_contains($data_acta, $result['acta'])){

          include_once("endpointConcection/divorcioMapper.php");
          
          global $db;
          $sql = "INSERT INTO rc_jucio(
          time_type, id_user_reg,
          acto, curp, entidad, libro, municipio, tomo, oficialia, acta, anio, bis,
          ap_pat, ap_mat, nom, fech_reg, nacn, edad,
          ap_pat_prom1, ap_mat_prom1, nom_prom1 , edad_prom1, e_civil_prom1, nacio_prom1, domicilio_prom1,
          ap_pat_prom2, ap_mat_prom2, nom_prom2, edad_prom2, e_civil_prom2, nacio_prom2, domicilio_prom2) VALUES 
          (
          0, $userid,
          $data_acto, '{$data_curp}', '{$per_ent}' , '{$per_lib}', '{$per_mun}', '{$per_tom}', '{$per_ofi}' , '{$per_act}', '{$per_ani}', '{$per_bis}',
          '{$$data_apt1}', '{$$data_apt2}', '{$$data_name}', '{$per_fec_r}', '{$per_fec_n}' , '{$edad}', 
          '{$per_ar1_per1}', '{$per_ap2_per1}', '{$per_nom_per1}', null, 0 , '{$per_nac_per1}', 'No Tiene Registrado Domicilio', 
          '{$per_ar1_per2}', '{$per_ap2_per2}', '{$per_nom_per2}', null, 0 , '{$per_nac_per2}', 'No Tiene Registrado Domicilio');";


            if($db->query($sql)){

              $session->msg('s', 'Se agrego el concepto');
              redirect('¤-main_menu', false);
            } else {
              $session->msg('d','Lo siento, Registro falló.');
              redirect('¤-main_menu', false);
            }
          }
      }
      $session->msg('d', 'No se encontro el acta');
      redirect('¤-main_menu', false);

    }else if($data_acto === '5'){ //Divorcio 
      include_once("endpointConcection/divorcio.php");
    
        if($resultado['status'] === 'False'){
          $session->msg('d', 'No se encontro el acta');
          redirect('¤-main_menu', false);
        }
        foreach ($resultado['result'] as $result) {
          if(str_contains($data_acta, $result['acta'])){

          include_once("endpointConcection/divorcioMapper.php");
          
          global $db;
          $sql = "INSERT INTO rc_jucio(
          time_type, id_user_reg,
          acto, curp, entidad, libro, municipio, tomo, oficialia, acta, anio, bis,
          ap_pat, ap_mat, nom, fech_reg, nacn, edad,
          ap_pat_prom1, ap_mat_prom1, nom_prom1 , edad_prom1, e_civil_prom1, nacio_prom1, domicilio_prom1,
          ap_pat_prom2, ap_mat_prom2, nom_prom2, edad_prom2, e_civil_prom2, nacio_prom2, domicilio_prom2) VALUES 
          (
          0, $userid,
          $data_acto, '{$data_curp}', '{$per_ent}' , '{$per_lib}', '{$per_mun}', '{$per_tom}', '{$per_ofi}' , '{$per_act}', '{$per_ani}', '{$per_bis}',
          '{$$data_apt1}', '{$$data_apt2}', '{$$data_name}', '{$per_fec_r}', '{$per_fec_n}' , '{$edad}', 
          '{$per_ar1_per1}', '{$per_ap2_per1}', '{$per_nom_per1}', null, 0 , '{$per_nac_per1}', 'No Tiene Registrado Domicilio', 
          '{$per_ar1_per2}', '{$per_ap2_per2}', '{$per_nom_per2}', null, 0 , '{$per_nac_per2}', 'No Tiene Registrado Domicilio');";


            if($db->query($sql)){

              $session->msg('s', 'Se agrego el concepto');
              redirect('¤-main_menu', false);
            } else {
              $session->msg('d','Lo siento, Registro falló.');
              redirect('¤-main_menu', false);
            }
          }
      }
      $session->msg('d', 'No se encontro el acta');
      redirect('¤-main_menu', false);

    }


    // redirect('¤-main_menu', false);
}

?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<form method="post" action="¤-begin" enctype="multipart/form-data" class="clearfix">
    <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span> <span>Agregar Datos</span></strong>
    <div class="pull-right">

    </div>
    </div>


    <table class="table">
      <tr><th class="text-center" style="width: 30%;">Datos de inicio:</th></tr>
    </table>

    <table class="table">
      
      <td class="text-center" style="width: 30%;">
        <label for="data-01" class="control-label">CURP</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-curp" placeholder="CURP" title="CURP" data-toggle="tooltip" maxlength="60">
      </td>
      <td class="text-center" style="width: 3%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-02" class="control-label">No. Acta</label>
        <input type="text" class="form-control" name="data-acta" placeholder="Numero de Acta" title="Numero de acta" data-toggle="tooltip" maxlength="60" required>
      </td>
    </table>

    <table class="table">
      <td class="text-center" style="width: 30%;">
        <label for="data-03" class="control-label">Nombre de Persona:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-03" placeholder="Nombre separado por un espacio" title="Nombre de la Persona" data-toggle="tooltip" maxlength="500" required>
      </td>
      <td class="text-center" style="width: 5%;"></td>
      <td class="text-center" style="width: 30%;">
        <label for="data-04">Apellido Paterno:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-04" placeholder="Apellido Paterno de la Persona" title="Apellido Paterno:" data-toggle="tooltip" maxlength="500" required>
      </td>
      <td class="text-center" style="width: 5%;">
      </td>
      <td class="text-center" style="width: 30%;">
        <label for="data-05">Apellido Materno:</label>
        <input onKeyUp="this.value = this.value.toUpperCase();" type="text" class="form-control" name="data-05" placeholder="Apellido Materno de la Persona" title="Apellido Materno:" data-toggle="tooltip" maxlength="60" required>
      </td>
      <td class="text-center" style="width: 5%;"></td>

    <table class="table">
      <td class="text-center" style="width: 3%;"></td>

      <td class="text-center" style="width: 20%;">
              <label for="act-ofi" class="control-label">Acto:</label>
              <select class="form-control" name="data-acto">
            <option value="">Seleccionar Dependencia</option>
            <?php  
            $i = 1;
            foreach ($actos as $acto): ?>
            <option value="<?php echo $i ?>">
            <?php echo $acto ?></option>
            <?php 
            ++$i;   
            endforeach; ?>
            </select>
      </td>
      <td class="text-center" style="width: 3%;"></td>

    </table>
    </table>


    <table class="table">
      <td class="text-center" style="width: 40%;"></td>
      <td class="text-center" style="width: 5%;">
      <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      </td>
      <td class="text-center" style="width: 5%;">
        <button type="submit" name="submit" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-floppy-disk"></span>Generar</button>
      </td>
    </table>



    </div></div></div></div>
</form>


<?php include_once('layouts/footer.php'); ?>