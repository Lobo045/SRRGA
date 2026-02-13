<?php 

  //Configuracion de la Pagina
    $page_title = 'Editar Constancia'; 
    require_once('includes/load.php');
    include_once('layouts/header.php');
    page_require_level(28); //NOTA: esta función verifica el DEPARTAMENTO al que el usuario pertenece

  //Configuracion de Datos Generales
    $user = current_user();
    $user = current_user();
    $uaenc = remove_junk(ucfirst($user['user_enc']));
    $usare = remove_junk(ucfirst($user['user_dept']));

    // Lista de meses en español                  
    $meses = [                     
      1 => "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
           "Julio", "Agosto", "Septiembre", "Octubre", 
           "Noviembre", "Diciembre"
            ];                    
    // Obtener el día, mes y año actuales
    $dia = date("d");                     
    $mes = $meses[date("n")]; // `date("n")` devuelve el número del mes (1-12)                      
    $anio = date("Y");                      
    // Formatear la fecha                      
    $fecha_formateada = "$dia de $mes del $anio";         
    
    
    if (isset($_SESSION['message'])) {
      $message = $_SESSION['message'];
      $type = $message['type']; // 's' para éxito, 'd' para error
      $text = $message['text'];
  
      echo "<div class='alert alert-{$type}'>{$text}</div>";
      unset($_SESSION['message']);
  }

  $cons_id = (int)$_GET['id'];  // id de la constancia de supervicion que se le va enviar el comentario
  $rows = mostrar_cosupervision_alm($cons_id);
  
  foreach($rows as $row){

      $con_id = $row['consuper_id'];
      $con_oficialia = $row['consuper_oficialia'];
      $con_municipio = $row['consuper_municipio'];
      $con_conclusion = $row['consuper_con'];
      $con_firma = $row['consuper_firma'];

      $con_dia = $row['consuper_dia'];
      $con_mes = $row['consuper_mes'];
      $con_anio = $row['consuper_anio'];
      $con_inicio = $row['consuper_inicio'];
      $pastmonth = $row['consuper_mespast'];
  }

?>

<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row">

  <div class="col-md-12"> 

    <div class="panel panel-default"> 

      <div class="panel-format-neutral clearfix"> 
          <strong>
              <span class="glyphicon-panel glyphicon-file"></span>
              <span>Editar Constancia de Supervisión</span>
          </strong>
          <!-- 
          <div class="pull-right">
              <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary">
              <span class="glyphicon-btn-xl glyphicon-refresh"></span>
              Recargar Datos</a>
          </div>           
          -->      
      </div>    
        <br>

        <form method="post" action="con_editconfirm.php">
          
          <table class="table">
            <td class="text-center" style="width: 2%;">

            <input type="hidden" name="id" value="<?php echo $con_id; ?>">
            <input type="hidden" name="data-6" value="<?php echo $con_inicio; ?>">

            <input type="hidden" name="bd_day" value="<?php echo $con_dia; ?>">
            <input type="hidden" name="bd_month" value="<?php echo $con_mes; ?>">
            <input type="hidden" name="bd_year" value="<?php echo $con_anio; ?>">
            <input type="hidden" name="bd_pastmonth" value="<?php echo $pastmonth; ?>">
            
              <input type="hidden" class="text-center form-control form-number" 
              name="data-2" minlength="0" maxlength="4" placeholder="0" 
              style="width: 40%; margin-left: 110px;" value="0">
            </td>

            <td class="text-center" style="width: 2%;">
              <label for="data-3" style="margin-left: 300px;">Oficialia:</label>
              <?php
                 // Obtener los municipios
                 $municipios = show_allofi();
              ?>

              <!-- Crear el Combo Box (select) -->
              <select name="municipio" class="form-control" style="margin-left: 140px;" required>
              <option value="" disabled selected><?php echo $con_municipio;?></option> 

              <?php
              // Mapeo de IDs a nombres personalizados
              $modulos_especiales = [
                123 => "Modulo Nogalar Of. 3 de San Nicolas",
                124 => "Modulo Colombia Of. 3 de Anahuac",
                125 => "Modulo Universitario Of. 19 de Monterrey",
                126 => "Modulo Dr. Hospital Of. 28 de Monterrey",
                127 => "Modulo GINE Of. 27 de Monterrey",
                128 => "Modulo Materno Of. 6 de Guadalupe",
                129 => "Modulo Clinica Of. 67 Segunda de Apodaca",
                130 => "Modulo Dr. Hospital EAST Of. 2 de Guadalupe",
                131 => "Modulo Hospitaria Of. 2 General Escobedo",
                132 => "Modulo Pabellón Of. 27 de Monterrey"
              ];

              // Generación de opciones del select
              foreach ($municipios as $municipio) {
                $id = $municipio['id'];

                // Si el ID está en el array de módulos especiales, usamos ese nombre
                if (isset($modulos_especiales[$id])) {
                    $nombre = $modulos_especiales[$id];
                } else {
                    // Caso normal
                    $nombre = 'Oficialia del Registro Civil No. ' . $municipio['of_num'] . ' del Municipio de ' . $municipio['of_mun'];
                }

                echo '<option value="' . htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') . '</option>';
              }
              ?>
            </select>
            </td>
            <td class="text-center" style="width: 5%;">
            <label for="data-4"> Fecha:</label>
                <label for="data-4" style="margin-top: 30px;">
                  <?php echo 'Mes de ' . $con_mes . ' de ' . $con_anio; ?></label>
            </td> 
            

          </table>

          <br>

          <table class="table">


          <td class="text-center">
             <label for="data-7" style="margin-left: -75px;">Firma del Supervisor</label>
            <input type="text" style="width: 40%; margin-left: 400px;"
             class="text-center form-control" name="data-7" minlength="0" maxlength="60" 
             placeholder="Nombre Completo" 
             value="<?php echo htmlspecialchars($con_firma, ENT_QUOTES, 'UTF-8'); ?>" required>
               </td>

            <table class="table">
               <td>
                  <div id="botton-right">
                     <a class="btn btn-danger" onclick="history.go(-1);">
                     <span class="glyphicon-btn-xl glyphicon-arrow-left"></span>
                     Regresar</a>
                    <button type="submit" name="0-add_menu" class="btn btn-upgrade">
                   <span class="glyphicon-btn-xl glyphicon-ok"></span>
                   Editar</button>
              </div>
            </td> 
          </table>
        </form>

    </div>                         
  </div>               
</div>           


<script>
  document.querySelector('form').addEventListener('submit', function(e) {
  const municipio = document.querySelector('[name="municipio"]').value;
  const data2 = document.querySelector('[name="data-2"]').value.trim();
  const data7 = document.querySelector('[name="data-7"]').value.trim();

  if (!data2 || !municipio || !data6 || !data7) {
    e.preventDefault(); // Evita el envío del formulario
    alert("Por favor, completa todos los campos obligatorios.");
  }
});
</script>

<?php include_once('layouts/footer.php'); ?>
