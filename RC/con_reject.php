<?php 

  //Configuracion de la Pagina
    $page_title = 'Constancia de supervisión'; 
    require_once('includes/load.php');
    include_once('layouts/header.php');
    page_require_level(18);

  //Configuracion de Datos Generales
    $user = current_user();
    $user = current_user();
    $uaenc = remove_junk(ucfirst($user['user_enc']));
    $usare = remove_junk(ucfirst($user['user_dept']));
   
          $cons_id = $_POST['id'] ?? null;
          $rows = mostrar_cosupervision_alm($cons_id);
          
          foreach($rows as $row){
      
              $con_id = $row['consuper_id'];
              $data_2 = $row['consuper_oficialia'];
              $nombre_municipio = $row['consuper_municipio'];
              $data_6 = $row['consuper_inicio'];
              $data_7 = $row['consuper_firma'];
      
              $dia = $row['consuper_dia'];
              $mes = $row['consuper_mes'];
              $anio = $row['consuper_anio'];
              $pastmonth = $row['consuper_mespast'];
      
      
          }

$horaActual = date("h:i:s a"); 
$fechanueva = $_POST['newdate'] ?? null;
if ($fechanueva) {
    // Crear un objeto DateTime a partir de la fecha
    $dateObj = DateTime::createFromFormat('Y-m-d', $fechanueva);

    // Formatear la fecha al formato deseado (20 de Enero del 2025)
    $formattedDate = $dateObj->format('j') . ' de ' .
                     getMonthName((int)$dateObj->format('m')) . ' del ' .
                     $dateObj->format('Y');
} else {
    echo "No se recibió una fecha.";
}

function getMonthName($month) {
    $months = [
        1 => "Enero", 2 => "Febrero", 3 => "Marzo", 4 => "Abril",
        5 => "Mayo", 6 => "Junio", 7 => "Julio", 8 => "Agosto",
        9 => "Septiembre", 10 => "Octubre", 11 => "Noviembre", 12 => "Diciembre"
    ];
    return $months[$month];
}

?>

<div class="row">

  <div class="col-md-12"> 

    <div class="panel panel-default"> 

      <div class="panel-format-neutral clearfix"> 
          <strong>
              <span class="glyphicon-panel glyphicon-file"></span>
              <span>Constancia de Proceso</span>
          </strong>
      </div>    
        <br>


        
        <form method="post" action="con_reject_send.php">
        
        <table class="table">
        <td class="text-center">

        <input type="hidden" name="id" value="<?php echo $con_id; ?>">
        <input type="hidden" name="date-rej" value="<?php echo $formattedDate; ?>">

        <label for="data-7" style="margin-left: 500px;"> Mes de&nbsp;&nbsp; 
        <span style="color: #336699;"><?php echo $pastmonth; ?></span> 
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
            señalado; se tiene que según consta de las constancias aportadas por la Oficialía 
            en supervisión: NO es posible conciliar la supervisión en curso en virtud de las
            inconsistencias detectadas en sus reportes: Por lo anterior, se señala nueva fecha
            para su reanudación y solventación el día <span style="color: #336699;"><?php echo $formattedDate; ?></span> del presente mes y año.

        </div>
        <br>

        <label for="data-7" style="margin-left: -425px;"> Monterrey, N.L a&nbsp;&nbsp;  
        <span style="color: #336699;"><?php echo $dia; ?></span> 
        &nbsp;&nbsp;de&nbsp;&nbsp; <span style="color: #336699;"><?php echo $mes; ?></span>
        &nbsp;&nbsp;de&nbsp;&nbsp; <span style="color: #336699;"><?php echo $anio; ?></span>
        </label>  
        <br>


        <label for="data-7" style="margin-left: 0px">Conclusión &nbsp;&nbsp;  
        <span style="color: #336699;"><?php echo $horaActual; ?></span> 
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
         Rechazar</button>
    </div>
  </td> 
</table>

</form>



    </div>                         
  </div>               
</div>           


<?php include_once('layouts/footer.php'); ?>
