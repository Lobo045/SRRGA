<script language="JavaScript" type="text/javascript" src=".\libs\css\ajax.js"></script>
<script src="../RC/libs/js/chart.js"></script>
<?php
  $page_title = 'Control Formatos (Oficialia)';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
  $user = current_user();
  $place = remove_junk(ucfirst($user['pla_us']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $usfix = remove_junk(ucfirst($user['id']));
  $config = find_by_id('user_conf',$usfix);
  $month = Date('Y-m');
  $select_type      = $_GET['select_type'];
    $totalDocName = get_name_doc();


    
  $alma2select = alm_1_select($user['pla_us'], $select_type);

  $data_ult = lookuplast_format($user['pla_us'], $select_type);

  $data_info = search_keyFormat($user['pla_us'], $select_type);

  $data_total = search_keyFormat_total($user['pla_us'], $select_type);
  
  $doc_names = get_name_doc();

  // $homo_total = total_keyFormat($user['pla_us'], $select_type);

  $data_mes = date_total($user['pla_us'], $select_type, $month);
  $data_mes_unic = date_total_by_unic($user['pla_us'], $select_type, $month);

  $fecha = date('Y-m-d');
  $fecha_mod = date('d/m/Y g:i:s a',strtotime($now.'-0 day,-0 month,-0 Year,-5 hours'));
  $fecha_1 = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));

  $initialQuery = " SELECT a.id, f.fo_uni, a.fo_homo 
                  From formato_almacen a 
                  LEFT JOIN formato_almacen f ON f.fo_uni = a.fo_homo 
                  where f.fo_uni = a.fo_homo and a.lugar = {$place}";

  $results = $db->query($initialQuery);

  foreach ($results as $res) {
  $selector = $res['id'];

  $sql  = "UPDATE formato_almacen";
  $sql .=" SET registro = 3, precio = 117";  
  $sql .=" WHERE id = {$selector};";
  $db->query($sql);
  }

  $formatoUnico= ["","FORMATO ÚNICO PAGADO", "FORMATO ÚNICO CANCELADO", "FORMATO EXCENTO"];

  $colors = ['#1F6FEB','#3A86F2','#5A9BFF','#7CB0FF','#9EC5FF','#B7D3F2','#A8E0E5','#7FD4C6','#5BC9A8','#3FBD89','#2FB071','#8BC34A','#C8DA4E','#F3E562','#F7D06C','#F8B768','#F89A64','#F57670','#E85B79','#CE4E9F','#A946B8','#803FBF', '#FFFFF', '#7f7f7f'];

function generateRandomHexColor() {
    $random_number = mt_rand(0x000000, 0xFFFFFF); 

    $hex_color = dechex($random_number); 

    $padded_hex = str_pad($hex_color, 6, '0', STR_PAD_LEFT); 

    return '#' . $padded_hex; 
}

?>
<?php include_once('layouts/header.php'); ?>
  
<div class="row">
  <div>
  <?php echo display_msg($msg); ?>
  </div>
</div>


<?PHP//div Modal Nota?>
  <div class="modal fade" id="Modalnote" tabindex="-1" role="dialog" aria-labelledby="ModalnoteLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h3 class="modal-title" id="ModalnoteLabel">Anotacion 10-assign_forms</h3>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>1-Ajustes de declaraciones por parte de oficialias.</p>
          <p>2-Pendiente conexion completa con Usuarios.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
<?PHP//div Modal Nota?>

    <div class="panel-body">


<div class="row">
<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong>
      <span class="glyphicon-panel glyphicon-dashboard"></span>
      <span>Informacion sobre los Folios</span>
      </strong>
      <div class="pull-right">
      <a value="Como usar La Aplicacion" href="10-videos?select_type=1" class="btn btn-info"><span class="glyphicon-btn-xl glyphicon-question-sign"></span>Como Usar la Aplicacion</a>

        <?php if($select_type === '1'): ?>
        <a href="10-control_reception_neo?select_type=2" class="btn btn-success"><span class='glyphicon glyphicon-retweet'>  </span> Cambiar Formato</a>
        <a href="10-add_registry_excel?select=1" class="btn btn-success">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="18" viewBox="0 0 20 20">
            <path fill="currentColor" d="M15.534 1.36L14.309 0H4.662c-.696 0-.965.516-.965.919v3.63H5.05V1.653c0-.154.13-.284.28-.284h6.903c.152 0 .228.027.228.152v4.82h4.913c.193 0 .268.1.268.246v11.77c0 .246-.1.283-.25.283H5.33a.287.287 0 0 1-.28-.284V17.28H3.706v1.695c-.018.6.302 1.025.956 1.025H18.06c.7 0 .939-.507.939-.969V5.187l-.35-.38zm-1.698.16l.387.434l2.596 2.853l.143.173h-2.653q-.3 0-.38-.1q-.08-.098-.093-.313zm-1.09 9.147h4.577v1.334h-4.578zm0-2.666h4.577v1.333h-4.578zm0 5.333h4.577v1.334h-4.578zM1 5.626v10.667h10.465V5.626zm5.233 6.204l-.64.978h.64V14H3.016l2.334-3.51l-2.068-3.156H5.01L6.234 9.17l1.223-1.836h1.727L7.112 10.49L9.449 14H7.656z"/>
          </svg>
           LLenar Por Excel
        </a>
        <?php elseif($select_type === '2'): ?>
        <a href="10-control_reception_neo?select_type=1" class="btn btn-success"><span class='glyphicon glyphicon-retweet'>  </span> Cambiar Formato</a>
        <a href="10-add_registry_excel?select=2" class="btn btn-success">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="18" viewBox="0 0 20 20">
            <path fill="currentColor" d="M15.534 1.36L14.309 0H4.662c-.696 0-.965.516-.965.919v3.63H5.05V1.653c0-.154.13-.284.28-.284h6.903c.152 0 .228.027.228.152v4.82h4.913c.193 0 .268.1.268.246v11.77c0 .246-.1.283-.25.283H5.33a.287.287 0 0 1-.28-.284V17.28H3.706v1.695c-.018.6.302 1.025.956 1.025H18.06c.7 0 .939-.507.939-.969V5.187l-.35-.38zm-1.698.16l.387.434l2.596 2.853l.143.173h-2.653q-.3 0-.38-.1q-.08-.098-.093-.313zm-1.09 9.147h4.577v1.334h-4.578zm0-2.666h4.577v1.333h-4.578zm0 5.333h4.577v1.334h-4.578zM1 5.626v10.667h10.465V5.626zm5.233 6.204l-.64.978h.64V14H3.016l2.334-3.51l-2.068-3.156H5.01L6.234 9.17l1.223-1.836h1.727L7.112 10.49L9.449 14H7.656z"/>
          </svg>
           LLenar Por Excel
        </a>

        <?php endif ?>

      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
      
        <!-- <a href="32-report_inhu" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-equalizer"></span>Reportes</a> -->
    </div>
    </div>
    <div class="panel-body">

    <table class="table">
      <?php if($select_type === '1'): ?>
      <tr>
        <th class="text-center" style="width: 2%;"><h3> Formato Unico </h3></th>
      </tr>
      <?php elseif($select_type === '2'): ?>
      <tr>
        <th class="text-center" style="width: 2%;"><h3> Formato Homologado </h3></th>
      </tr>      
      <?php endif ?>

    </table>
    <table class="table">
      <tr>
        <td class="text-center" style="width: 50%;">
          <label for="data-4" class="control-label">Folios restantes</label>
          <p class="form-view"><?php print_r($data_total[0]['Total']);?></p>
        </td>
                <td class="text-center" style="width: 25%;">
                <canvas id="myChart-2"></canvas>
                <script>
                var ctx = document.getElementById('myChart-2').getContext('2d');
                var chart = new Chart(ctx, {
                  type: 'pie',
                  data: {
                    datasets: [{
                      data: [
                        <?php
                        foreach ($data_mes_unic as $row) {
                          echo "'" . $row['total'] . "',";
                        }
                        echo "'" . $data_total[0]['Total'] . "',";
                        ?>
                      ],
                      backgroundColor: [
                        <?php
                        foreach ($data_mes_unic as $row) {
                          echo "'" . $colors[$row['registro']] . "',";
                        }
                        echo "'" . $colors[23] . "',";
                        ?>                      
                        ],
                      label: 'Datos'
                    }],
                    labels: [
                      <?php
                      if($select_type === '2'){
                        foreach ($data_mes_unic as $row) {
                          echo "'" . $totalDocName[$row['registro']]['Name'] . "',";
                        }
                      }elseif($select_type === '1'){
                        foreach ($data_mes_unic as $row) {
                          echo "'" . $formatoUnico[$row['registro']] . "',";
                        }                      
                      }
                      ?>
                      'RESTANTES'
                    ]
                  },
                      options: {
        legend: {
            display: false // Set this to false to hide the legend
        }
    }
                });
                </script>
                </td>
      </tr>
    </table>

    <table class="table">
      <tr>
        <td class="text-center" style="width: 15%;">
          <label for="data-4" class="control-label">Ultimo ingresado </label>
          <p class="form-view"><?php print_r($data_ult[0]['fo_homo'])?></p>
        </td>
              <td class="text-center" style="width: 3%;">
        </td>
        <td class="text-center" style="width: 15%;">
          <label for="data-4" class="control-label">Inicio de Numero Folio</label>
          <p class="form-view"><?php print_r($data_info[0]['ra1_entr']);?></p>   
        </td>

        <td class="text-center" style="width: 3%;">
        </td>
        
        <td class="text-center" style="width: 15%;">
          <label for="data-5" class="control-label">Final de Numero Folio</label>
          <p class="form-view"><?php print_r($data_info[0]['ra2_entr']);?></p>
        </td>
      </tr>
      </table>
    <table class="table">
      <tr>
      <td class="text-center" style="width: 3%;">
        </td>

        <td class="text-center" style="width: 15%;">
          <label for="data-4" class="control-label">Inicio de Numero Folio </label>
          <p class="form-view">
            <?php if($data_info[0]['ra2_entr'] === NULL): ?>
            <a href="10-add_key_format?select_type=<?php echo $select_type ?>" class="btn btn-primary" name="10-add_key_format "><span class="glyphicon glyphicon-plus-sign"></span> Primer numero de Foilio </a>
            <?php endif ?>            
            <a href="10-accept_format?select_type=<?php echo $select_type ?>" class="btn btn-primary" name="10-add_registry "><span class="glyphicon glyphicon-plus-sign"></span> Aceptar folios </a>
          </p>   
        </td>

        <td class="text-center" style="width: 3%;">
        </td>
        
      </tr>
      </table>

    </div>
  </div>
</div>
</div>

    <?php // Entrega para Formatos en Abiertas Usuario ?>

<?php // Entrega para Formatos en En Proceso Usuario ?>
<div class="row">
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-headingwarn clearfix">
  <strong>
    <?php if($select_type === '1'): ?>
    <span class="glyphicon-panel glyphicon-file"></span>Recepción de Formatos Unico 

  </strong>
  <div class="pull-right">
          <a href="10-doc_ver?select_type=1" class="btn btn-primary" name="10-doc_ver?select_type=1"><span class="glyphicon glyphicon-list-alt"></span> Ver todo </a>
          <a href="10-edit_bank?select_type=1" class="btn btn-primary" name="10-edit_bank?select_type=1"><span class="glyphicon glyphicon-edit"></span> Editar Por Rango </a>
          <a href="10-doc_add_many?select_type=1" class="btn btn-primary" name="10-add_registry "><span class="glyphicon glyphicon-plus-sign"></span> Agregar celdas </a>
          <a href="10-add_registry_range?select=1" class="btn btn-primary" name="10-add_registry "><span class="glyphicon glyphicon-plus-sign"></span> Agregar </a>
  </div>
</div>

        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
              <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">FECHA DE REGISTRO:</th>
                <th class="text-center" style="width: 10%;">Numero de folio:</th>
                <th class="text-center" style="width: 5%;">FORMATO ÚNICO:</th>
                <th class="text-center" style="width: 5%;">INSTITUCION BANCARIA:</th>
                <th class="text-center" style="width: 5%;">REFERENCIA DEPÓSITO:</th>
                <th class="text-center" style="width: 5%;">FECHA DE DEPOSITO:</th>
                <th class="text-center" style="width: 2%;">Editar:</th>


              </tr>
            </thead>
            <tbody>
              <?php foreach ($alma2select as $alm):
                if($alm['registro'] === '1'){
                  $con = 'FORMATO ÚNICO PAGADO';
                }elseif($alm['registro'] === '2'){
                  $con = 'FORMATO ÚNICO CANCELADO';
                }elseif($alm['registro'] === '3'){
                  $con = 'FORMATO ÚNICO EXCENTO';
                }
                ?>

              <tr>
                <td class="text-center"> <?php echo remove_junk($alm['id'])?></td>
                <td class="text-center"> <?php echo remove_junk($alm['date_reg']); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['fo_homo']); ?></td>
                <td class="text-center"> <?php echo remove_junk($con); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['banca'])?></td>
                <td class="text-center"> <?php echo remove_junk($alm['Ref_Banca']); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['date_dept']); ?></td>
                <td class="text-center" <?php //Funcion de Botones?>>
                  <a href="10-edit_registry?select=1&id=<?php echo (int)$alm['id'];?>" class="btn btn-warning btn-xs"  title="Editar Registro" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                </td>
              </tr>
             <?php endforeach; ?>
            </tbody>
          </table>

        </div>
<?php elseif($select_type === '2'):; ?>

    <span class="glyphicon-panel glyphicon-file"></span>Recepción de Formatos Homologado 

  </strong>
  <div class="pull-right">
  <a href="10-doc_ver?select_type=2" class="btn btn-primary" name="10-doc_ver?select_type=2"><span class="glyphicon glyphicon-list-alt"></span> Ver todo </a>
  <a href="10-edit_bank?select_type=2" class="btn btn-primary" name="10-edit_bank?select_type=2"><span class="glyphicon glyphicon-edit"></span> Editar Por Rango </a>
  <a href="10-doc_add_many?select_type=2" class="btn btn-primary" name="10-add_registry "><span class="glyphicon glyphicon-plus-sign"></span> Agregar celdas </a>
  <a href="10-add_registry?select=2" class="btn btn-primary" name="10-add_registry "><span class="glyphicon glyphicon-plus-sign"></span> Agregar </a>
  </div>
</div>

<div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
              <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Fecha de Registro:</th>
                <th class="text-center" style="width: 5%;">No. de Folio Homologado:</th>
                <th class="text-center" style="width: 5%;">Folio de Sistema:</th>
                <th class="text-center" style="width: 10%;">Tipo de Registro:</th>
                <th class="text-center" style="width: 5%;">Ingreso/Subsidio:</th>
                <th class="text-center" style="width: 5%;">Insitiución Bancaria:</th>
                <th class="text-center" style="width: 10%;">No. De Referencia Bancaria y/o Oficio:</th>
                <th class="text-center" style="width: 5%;">Fecha de Depócito:</th>
                <th class="text-center" style="width: 2%;">Editar:</th>
                              
              </tr>
            </thead>
            <tbody>
              <?php if(sizeof($alma2select) == 0) : ?>
              <tr>
                <td class="text-center"></td>
                <td class="text-center"> </td>
                <td class="text-center"> </td>
                <td class="text-center"> </td>
                <td class="text-center"> </td>
                <td class="text-center"> </td>
                <td class="text-center"> </td>
                <td class="text-center"> </td>
                <td class="text-center"> </td>
                <td class="text-center" <?php //Funcion de Botones?>> 
                </td>
              </tr>
              <?php else: ?>
              <?php foreach ($alma2select as $alm): 
                $nombre_doc = $doc_names[$alm['registro']]['Name'];
              ?>
              <tr>
                <td class="text-center"> <?php echo remove_junk($alm['id'])?></td>
                <td class="text-center"> <?php echo remove_junk($alm['date_reg']); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['fo_homo']); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['fo_sis']); ?></td>
                <td class="text-center"> <?php echo remove_junk($nombre_doc); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['precio']) ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['banca']); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['Ref_Banca']); ?></td>
                <td class="text-center"> <?php echo remove_junk($alm['date_dept']); ?></td>
                <td class="text-center" <?php //Funcion de Botones?>>
                  <a href="10-edit_registry?select=2&id=<?php echo (int)$alm['id'];?>" class="btn btn-warning btn-xs"  title="Editar Registro" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                </td>
              </tr>
             <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
</div>
<?php endif; ?>

</div>
</div>
</div>  
  
<?php include_once('layouts/footer.php'); ?>
