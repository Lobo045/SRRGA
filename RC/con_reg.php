<?php 

  //Configuracion de la Pagina
    $page_title = 'Constancia de supervisión'; 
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
    
    $meses = [
      1 => "Enero", 2 => "Febrero", 3 => "Marzo", 4 => "Abril",
      5 => "Mayo", 6 => "Junio", 7 => "Julio", 8 => "Agosto",
      9 => "Septiembre", 10 => "Octubre", 11 => "Noviembre", 12 => "Diciembre"
  ];
  
  // Calcula el número del mes anterior
  $mesAnteriorNumero = date("n", strtotime("-1 month"));
  
  // Obtén el nombre del mes anterior
  $mesAnteriorNombre = $meses[$mesAnteriorNumero];
  
  //echo "El mes anterior es: " . $mesAnteriorNombre;
    // Formatear la fecha                      
    $fecha_formateada = "$dia de $mes del $anio";         
    
    
    if (isset($_SESSION['message'])) {
      $message = $_SESSION['message'];
      $type = $message['type']; // 's' para éxito, 'd' para error
      $text = $message['text'];
  
      echo "<div class='alert alert-{$type}'>{$text}</div>";
      unset($_SESSION['message']);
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
              <span>Crear Constancia de Supervisión</span>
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

        <form method="post" action="add_consuper.php">
          
           <input type="hidden" name="dia" value="<?php echo $dia; ?>">
           <input type="hidden" name="mes" value="<?php echo $mes; ?>">
           <input type="hidden" name="anio" value="<?php echo $anio; ?>">
           <input type="hidden" name="mes-pasado" value="<?php echo $mesAnteriorNombre; ?>">
          

          <table class="table">
            <td class="text-center" style="width: 2%;">

              <input type="hidden" class="text-center form-control form-number" 
              name="data-2" minlength="0" maxlength="4" placeholder="0" 
              style="width: 40%; margin-left: 110px;">
            </td>

            <td class="text-center" style="width: 2%;">
              <label for="data-3" style="margin-left: 300px;">Oficialia:</label>
              <?php
                 // Obtener los municipios
                 $municipios = show_allofi();
              ?>

              <!-- Crear el Combo Box (select) -->
              <select name="municipio" class="form-control" style="margin-left: 140px;" required>
              <option value="" disabled selected>Seleccionar Oficialia</option> 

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
                  <?php echo 'Mes de ' . $mes . ' de ' . $anio; ?></label>
            </td> 
            
                <!-- 
            <td class="text-center" style="width: 1%;">
              <label for="data-6"  style="margin-left: -240px;">Conclusión (Horas)</label>

             <input  type="text" class="text-center form-control form-number" 
              name="data-6"  minlength="0" maxlength="4"  style="width: 100%; 
              margin-left: -120px;" inputmode="numeric"placeholder = "0"; 
              oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                 -->
            </td>
          </table>

          <br>

          <table class="table">


            <td class="text-center" >
              <label for="data-7"style="margin-left: -75px;">Firma del Supervisor</label>
              <input type="text" style="width: 40%; margin-left: 400px;"
              class="text-center form-control" name="data-7" minlength="0" maxlength="60" 
              placeholder="Nombre Completo" required>
            </td>

            <table class="table">
               <td>
                  <div id="botton-right">
                   <a class="btn btn-danger" href="home.php">
                   <span class="glyphicon-btn-xl glyphicon-arrow-left"></span>
                   Regresar</a>
                   <button type="submit" name="0-add_menu" class="btn btn-upgrade">
                   <span class="glyphicon-btn-xl glyphicon-ok"></span>
                   Agregar</button>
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
  const data6 = document.querySelector('[name="data-6"]').value.trim();
  const data7 = document.querySelector('[name="data-7"]').value.trim();

  if (!data2 || !municipio || !data6 || !data7) {
    e.preventDefault(); // Evita el envío del formulario
    alert("Por favor, completa todos los campos obligatorios.");
  }
});
</script>

<?php include_once('layouts/footer.php'); ?>
