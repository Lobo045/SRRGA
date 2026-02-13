<?php 

  //Configuracion de la Pagina
    $page_title = 'Constancia de supervisión'; 
    require_once('includes/load.php');
    include_once('layouts/header.php');
    page_require_level(28);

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

    // Verificar si se enviaron los datos del formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Capturar los datos enviados
    $data_2 = isset($_POST['data-2']) ? remove_junk($_POST['data-2']) : 'N/A';
    $municipio = isset($_POST['municipio']) ? remove_junk($_POST['municipio']) : 'No seleccionado';
    $data_6 = isset($_POST['data-6']) ? remove_junk($_POST['data-6']) : 'N/A';
    $data_7 = isset($_POST['data-7']) ? remove_junk($_POST['data-7']) : 'N/A';
    $con_id = isset($_POST['id']) ? remove_junk($_POST['id']) : 'N/A';

    $con_dia = isset($_POST['bd_day']) ? remove_junk($_POST['bd_day']) : 'N/A';
    $con_mes = isset($_POST['bd_month']) ? remove_junk($_POST['bd_month']) : 'N/A';
    $con_anio = isset($_POST['bd_year']) ? remove_junk($_POST['bd_year']) : 'N/A';
    $con_pastmonth = isset($_POST['bd_pastmonth']) ? remove_junk($_POST['bd_pastmonth']) : 'N/A';


    $nombre_municipio= $_POST['municipio'] ?? null;
} else {
    // Si no se recibieron datos, mostrar un mensaje
    echo "<p>No se enviaron datos del formulario.</p>";
}
 
      
?>

<div class="row">

  <div class="col-md-12"> 

    <div class="panel panel-default"> 

      <div class="panel-format-neutral clearfix"> 
          <strong>
              <span class="glyphicon-panel glyphicon-file"></span>
              <span>Constancia de Supervisión</span>
          </strong>
      </div>    
        <br>


        
        <form method="post" action="edit_consuper.php">
        
        <table class="table">
        <td class="text-center">

        <input type="hidden" name="oficialia" value="<?php echo $data_2; ?>">
        <input type="hidden" name="municipio" value="<?php echo $nombre_municipio; ?>">
        <input type="hidden" name="conclusion" value="<?php echo $data_6; ?>">
        <input type="hidden" name="firma" value="<?php echo $data_7; ?>">
        <input type="hidden" name="dia" value="<?php echo $con_dia; ?>">
        <input type="hidden" name="mes" value="<?php echo $con_mes; ?>">
        <input type="hidden" name="anio" value="<?php echo $con_anio; ?>">
        <input type="hidden" name="id" value="<?php echo $con_id; ?>">
        
        <label for="data-7" style="margin-left: 500px;"> Mes de&nbsp;&nbsp; 
        <span style="color: #336699;"><?php echo $con_pastmonth; ?></span> 
        &nbsp;de
        <span style="color: #336699;">&nbsp;&nbsp;<?php echo $anio; ?></span>
        </label>  
        <br>

        <label for="data-7" style="margin-left: -270px;"> 
        <span style="color: #336699;"><?php echo $nombre_municipio; ?></span>
        </label>  

        <div class="form-control" id="superv-text" 
        style="width: 50%; height: 140px; resize: none; background-color: #f9f9f9; 
        border: 5px solid #ccc; padding: 10px; text-align: justify; overflow-y: auto; margin-left: 370px;" 
        disabled>
            Siendo la hora, fecha y lugar determinado para la Supervisión del mes al rubro 
            señalado; se tiene que según consta de la misma: han sido cubiertos satisfactoriamente 
            los requerimientos relativos a la conciliación de actos registrales, reporte de folios, 
            ingresos, líneas de captura y/o pagos. Por lo anterior y acorde al proceso respectivo se 
            remite la presente, con las constancias del caso a la Jefatura de Almacén de la 
            Coordinación Administrativa para los efectos conducentes.
        </div>
        <br>

        <label for="data-7" style="margin-left: -425px;"> Monterrey, N.L a&nbsp;&nbsp;  
        <span style="color: #336699;"><?php echo $dia; ?></span> 
        &nbsp;&nbsp;de&nbsp;&nbsp; <span style="color: #336699;"><?php echo $mes; ?></span>
        &nbsp;&nbsp;de&nbsp;&nbsp; <span style="color: #336699;"><?php echo $anio; ?></span>
        </label>  
        <br>


        <label for="data-7" style="margin-left: 0px">Conclusión &nbsp;&nbsp;  
        <span style="color: #336699;"><?php echo $data_6; ?></span> 
        &nbsp;&nbsp;&nbsp;&nbsp;</label>
        <label for="data-7" style="margin-left: 225
        px;">&nbsp;&nbsp;Firma de Supervisor&nbsp;&nbsp;  
        <span style="color: #336699;"><?php echo $data_7; ?></span> 
        </label>  

        </label>  



        </td>
  
</table>

<br>

<table class="table">


  <table class="table">
     <td>
        <div id="botton-right">
         <a class="btn btn-danger" onclick="history.go(-1);">
         <span class="glyphicon-btn-xl glyphicon-arrow-left"></span>
         Regresar</a>
         <button type="submit" name="0-add_menu" class="btn btn-upgrade">
         <span class="glyphicon-btn-xl glyphicon-ok"></span>
         Confirmar</button>
    </div>
  </td> 
</table>

</form>



    </div>                         
  </div>               
</div>           


<?php include_once('layouts/footer.php'); ?>
