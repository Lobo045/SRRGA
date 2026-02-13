<?php 

  //Configuracion de la Pagina
    $page_title = 'Comentario'; 
    require_once('includes/load.php');
    include_once('layouts/header.php');
    page_require_level(9);

  //Configuracion de Datos Generales
    $user = current_user();
    $user = current_user();
    $uaenc = remove_junk(ucfirst($user['user_enc']));
    $usare = remove_junk(ucfirst($user['user_dept']));

    $cons_id = (int)$_GET['id'];  // id de la constancia de supervicion que se le va enviar el comentario
    $rows = mostrar_cosupervision_alm($cons_id);
    
    foreach($rows as $row){

        $con_id = $row['consuper_id'];
        $con_oficialia = $row['consuper_oficialia'];
        $con_municipio = $row['consuper_municipio'];
        $con_conclusion = $row['consuper_fin'];
        $con_firma = $row['consuper_firma'];

        $con_dia = $row['consuper_dia'];
        $con_mes = $row['consuper_mes'];
        $con_anio = $row['consuper_anio'];
        $con_pastmonth = $row['consuper_mespast'];

    }

            
?>

<div class="row">

  <div class="col-md-12"> 

    <div class="panel panel-default"> 

      <div class="panel-format-neutral clearfix"> 
          <strong>
              <span class="glyphicon-panel glyphicon-file"></span>
              <span>Comentario para Correción</span>
          </strong>
      </div>    
        <br>


        
        <form method="post" action="add_consuper_com.php">
        
        <table class="table">
        <td class="text-center">

            <input type="hidden" name="cons_id" value="<?php echo $con_id; ?>">

            <label for="data-7" style="margin-left: 0px">Constancia de supervisión </label>
            <br><br>

        <label for="data-7" style="margin-left: 500px;"> Mes de&nbsp;&nbsp; 
        <span style="color: #336699;"><?php echo $con_pastmonth; ?></span> 
        &nbsp;de
        <span style="color: #336699;">&nbsp;&nbsp;<?php echo $con_anio; ?></span>
        </label>  
        <br>

        <label for="data-7" style="margin-left: -270px;"> 
        <span style="color: #336699;"><?php echo $con_municipio; ?></span>
        </label>  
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
        <span style="color: #336699;"><?php echo $con_dia; ?></span> 
        &nbsp;&nbsp;de&nbsp;&nbsp; <span style="color: #336699;"><?php echo $con_mes; ?></span>
        &nbsp;&nbsp;de&nbsp;&nbsp; <span style="color: #336699;"><?php echo $con_anio; ?></span>
        </label>  
        <br>

        <label for="data-7" style="margin-left: 0px">Conclusión &nbsp;&nbsp;  
        <span style="color: #336699;"><?php echo $con_conclusion; ?></span> 
        &nbsp;&nbsp;&nbsp;&nbsp;</label>
        <label for="data-7" style="margin-left: 225
        px;">&nbsp;&nbsp;Firma de Supervisor&nbsp;&nbsp;  
        <span style="color: #336699;"><?php echo $con_firma; ?></span> 
        </label>  

        </label>  
           <br><br><br>
           <label for="data-7" style="margin-left: 0px">Agregar Comentarios </label>
              <textarea type="text" class="text-center form-control form-text" name="data_coment" 
               placeholder="Comentario" 
               style="width: 40%; height: 100%; margin-left: 450px; 
               margin-top: 20px;" required></textarea>

              <br><br>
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
         Enviar</button>
    </div>
  </td> 
</table>

</form>



    </div>                         
  </div>               
</div>           


<?php include_once('layouts/footer.php'); ?>
