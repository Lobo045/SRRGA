<script language="JavaScript" type="text/javascript" src=".\libs\css\ajax.js"></script>
<script src="../RC/libs/js/chart.js"></script>

<?php //Configuracion y Datos


  //Configuracion de la Pagina Inicio
    $page_title = 'Solicitudes';
    require_once('includes/load.php');
    include_once('layouts/header.php');
    page_require_level(9);
  //Configuracion de la Pagina Fin
  $place = $_GET['place'];

  $datos_unic = obtenerDatosMensuales(1, $place);
  $datos_homo = obtenerDatosMensuales(2, $place);

  $cantidadMeses = count($datos);

  $prediccion_unic = predecirSiguienteMes($datos_unic);
  $prediccion_homo = predecirSiguienteMes($datos_homo);


    $YEAR_MONTH = date('Y-m-d');
    $YEAR = date('Y');
    $Month = date('m');
    // $Month = ($Month-2);

    $YEAR = ($YEAR);

    $YEAR_ant = date('Y');
    $YEAR_ant = ($YEAR_ant-1);
    
    $months_year_ant_unic  = grafic_by_formato(1, $place, $YEAR_ant);
    $months_year_unic      = grafic_by_formato(1, $place, $YEAR);

    $months_year_ant_homo  = grafic_by_formato(2, $place, $YEAR_ant);
    $months_year_homo      = grafic_by_formato(2, $place, $YEAR);

    $backgroundColorNormal = '#af93c6';
    $backgroundColorSafeAl = '#00ff04';
    $count = 11;
?>

  <div class="panel-body"><!--Div Correcto -->
    <div class="row">
      <div class="col-md-12">
      <?php echo display_msg($msg); ?>
      </div>
    </div>
  </div>

  <div class="panel-body"><!--Div Correcto -->
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<?php // Conteos ?>
<div class="row">
<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-dashboard"></span>
      <span>Conteos 
        <!-- [<?php 
          $a = 0;
          $b = 0;
          while($a < $count){
            ?>'<?php 
            switch ($a+1) {
              case $Month+1:
                echo $prediccion;
                    break;
              case $months_year_ant[$b]['mes']:
                echo $months_year_ant[$b]['data_month']; 
                $b++;
                    break;
              default:
                echo "0";
                    break;
            }
          ?>',<?php
            $a++;}
          ?>'<?php  
            switch ($a+1) {
              case $Month+1:
                echo $prediccion;
                    break;
              case $months_year_ant[$a]['mes']:
                echo $months_year_ant[$b]['data_month']; 
                $b++;
                    break;
              default:
                echo "0";
                    break;
            }?>'], -->
      </span>
            <a class="btn btn-danger" onclick="history.go(-1);"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>

      </strong>

    </div>
    <div class="panel-body">

    <table class="table">
    <table class="table">
      <td>
        <table style="width: 100%;" class="table table-grafic">
          <thead>
            <tr><th class="text-center" style="width: 50%;">Grafica por Año: Unico</th></tr>
          </thead>
          <tbody>
            <tr>
              <td class="text-center">
                <table>
                  <td class="text-center" style="width: 100%;">
                    <canvas id="myChart-2"></canvas>
                      <script>
                        var ctx = document.getElementById('myChart-2').getContext('2d');
                        var chart = new Chart(ctx, 
                        {
                        type: 'line',
                        data:{
                        datasets: [{label: 'Defunciones por el Año <?php echo $YEAR;?>',
                                    data: [<?php 
                                          $a = 0;
                                          $b = 0;
                                          while($a < $count){ ?>'<?php 
                                            switch ($a+1) {
                                              case $Month+1:
                                                echo $prediccion_unic;
                                                    break;
                                              case $months_year_unic[$b]['mes']:
                                                echo $months_year_unic[$b]['data_month']; 
                                                $b++;
                                                    break;
                                              default:
                                                echo "0";
                                                    break;
                                            } ?>',<?php
                                            $a++;}
                                          ?>'<?php  
                                            switch ($a+1) {
                                              case $Month+1:
                                                echo $prediccion_unic;
                                                    break;
                                              case $months_year_unic[$a]['mes']:
                                                echo $months_year_unic[$b]['data_month']; 
                                                $b++;
                                                    break;
                                              default:
                                                echo "0";
                                                    break;
                                            }?>'],
                                    backgroundColor:                                              
                                                [<?php 
                                                  $j = 0;
                                                  while($j<$count){?>'<?php
                                                    if($j == $Month){
                                                      echo $backgroundColorSafeAl; 
                                                    }else{
                                                      echo $backgroundColorNormal;
                                                  }?>',<?php
                                                  $j++;}?>'<?php
                                                  if($j == $Month){
                                                      echo $backgroundColorSafeAl;
                                                    }else{
                                                      echo $backgroundColorNormal;
                                                  }?>'],
                                    borderColor: '#ab5952',
                                    fill: false,},
                                    {label: 'Defunciones por el Año <?php echo $YEAR_ant;?>',
                                    data: [<?php 
                                          $a = 0;
                                          $b = 0;
                                          $count = 11;
                                          while($a < $count){?>'<?php 
                                          switch ($a+1) {
                                            case $months_year_ant_unic[$b]['mes']:
                                              echo $months_year_ant_unic[$b]['data_month']; 
                                              $b++;
                                            break;
                                            default:
                                              echo "0";
                                            break;
                                          }?>',<?php
                                          $a++;}?>'<?php  
                                          switch ($a+1) {
                                            case $months_year_ant_unic[$a]['mes']:
                                              echo $months_year_ant_unic[$b]['data_month']; 
                                              $b++;
                                            break;
                                            default:
                                              echo "0";
                                            break;
                                          }?>'],
                                    backgroundColor:  ['#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6','#af93c6'],
                                    borderColor: '#528bab',
                                    fill: false,}
                                  ],
                        labels:  ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre']},
                        options: {responsive: false}
                        });
                      </script>
                  </td>
                  <td class="text-center" style="width: 40%;"></td>
                  <td class="text-center" style="width: 1%;"></td>
                </table>
              </td>
            </tr>
          </tbody>
        </table>
        <table style="width: 100%;" class="table table-grafic">
          <thead>
            <tr><th class="text-center" style="width: 50%;">Grafica por Año: Homologado</th></tr>
          </thead>
          <tbody>
            <tr>
              <td class="text-center">
                <table>
                  <td class="text-center" style="width: 100%;">
                    <canvas id="myChart-3"></canvas>
                      <script>
                        var ctx = document.getElementById('myChart-3').getContext('2d');
                        var chart = new Chart(ctx, 
                        {
                        type: 'line',
                        data:{
                        datasets: [{label: 'Defunciones por el Año <?php echo $YEAR;?>',
                                    data:  [<?php 
                                          $a = 0;
                                          $b = 0;
                                          while($a < $count){ ?>'<?php 
                                            switch ($a+1) {
                                              case $Month+1:
                                                echo $prediccion_homo;
                                                    break;
                                              case $months_year_homo[$b]['mes']:
                                                echo $months_year_homo[$b]['data_month']; 
                                                $b++;
                                                    break;
                                              default:
                                                echo "0";
                                                    break;
                                            } ?>',<?php
                                            $a++;}
                                          ?>'<?php  
                                            switch ($a+1) {
                                              case $Month+1:
                                                echo $prediccion_homo;
                                                    break;
                                              case $months_year_homo[$a]['mes']:
                                                echo $months_year_homo[$b]['data_month']; 
                                                $b++;
                                                    break;
                                              default:
                                                echo "0";
                                                    break;
                                            }?>'],
                                    backgroundColor:                                             
                                     [<?php 
                                              $j = 0;
                                              while($j<$count){
                                                ?>'<?php
                                                if($j == $Month){
                                                    echo $backgroundColorSafeAl; 
                                                }else{
                                                    echo $backgroundColorNormal;
                                                }
                                                ?>',<?php
                                                $j++;}
                                                ?>'<?php
                                                if($j == $Month){
                                                    echo $backgroundColorSafeAl;
                                                }else{
                                                  echo $backgroundColorNormal;
                                                }
                                            ?>'],
                                    borderColor: '#ab5952',
                                    fill: false,},
                                    {label: 'Defunciones por el Año <?php echo $YEAR_ant;?>',
                                    data:  [<?php 
                                  $a = 0;
                                  $b = 0;
                                  $count = 11;
                                  while($a < $count){
                                    ?>'<?php 
                                    switch ($a+1) {
                                      case $months_year_ant_homo[$b]['mes']:
                                        echo $months_year_ant_homo[$b]['data_month']; 
                                        $b++;
                                            break;
                                      default:
                                        echo "0";
                                            break;
                                    }
                                  ?>',<?php
                                    $a++;}
                                  ?>'<?php  
                                    switch ($a+1) {
                                      case $months_year_ant_homo[$a]['mes']:
                                        echo $months_year_ant_homo[$b]['data_month']; 
                                        $b++;
                                            break;
                                      default:
                                        echo "0";
                                            break;
                                    }?>'],
                                    backgroundColor:['#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9','#72b3b9'],
                                    borderColor: '#528bab',
                                    fill: false,}
                                  ],
                        labels:  ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre']},
                        options: {responsive: false}
                        });
                      </script>
                  </td>
                  <td class="text-center" style="width: 40%;"></td>
                  <td class="text-center" style="width: 1%;"></td>
                </table>
              </td>
            </tr>
          </tbody>
        </table>
          </tbody>
        </table>
      </td>
      <td>
        </table>



    </div>
  </div>
</div>

</div>

<?php include_once('layouts/footer.php'); ?>
