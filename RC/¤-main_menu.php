<?php //Configuracion y Datos
  //Configuracion de la Pagina
    $page_title = 'Solicitudes';
    require_once('includes/load.php');
    include_once('layouts/header.php');
    include_once('Ψ-a-data.php');
    
  //Configuracion de Datos Generales
    $user        = current_user();
    $uaenc       = remove_junk(ucfirst($user['user_enc']));
    $usfix       = remove_junk(ucfirst($user['id']));
    $urank       = remove_junk(ucfirst($user['user_level']));
    $area        = remove_junk(ucfirst($user['user_dept']));
    $uarea       = remove_junk(ucfirst($user['user_dept']));
    $uaenc2      = remove_junk(ucfirst($user['user_level']));
    $userid      = remove_junk(ucfirst($user['id']));

    $req_open     = ¤_view_open_table();
    $req_close    = ¤_view_close_table();

    $fecha       = date('Y-m-d');
    $fecha_mod   = date('Y-m-d H:i:s',strtotime($now.'0 day,0 month,0 Year,0 hours,-30 min'));
    $fecha_1     = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
    $fecha_2     = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
    $masdos      = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
    $mascin      = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));
?>

<div class="panel-body"><!--Div Correcto -->
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

  <?php //Ventana Solicitudes Normales ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingop clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes</span></strong>
      <div class="pull-right">
        <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
        <a href="Σ-add_doc_judge" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-plus-sign"></span>Agregar Solicitud</a>
      </div>
    </div>
    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th style="width: 1%;" class="text-center"></th>
            <th style="width: 1%;" class="text-center">No:</th>
            <th style="width: 5%;" class="text-center">No. Acta:</th>
            <th style="width: 5%;" class="text-center">Tipo de Acto:</th>
            <th style="width: 10%;" class="text-center">CURP:</th>
            <th style="width: 10%;" class="text-center">Nombre:</th>
            <th style="width: 10%;" class="text-center">Usario que Solicita:</th>
            <th style="width: 5%;" class="text-center">Fecha de Registro:</th>
            <th style="width: 5%;" class="text-center">Fecha de registo(Acto):</th>
            <th style="width: 10%;" class="text-center">Acciones:</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($req_open as $reqop):
            $user_info = ¤_lookup_user_by_id($reqop['id_user_reg']);
            $user_name =  $user_info[0]['name'].' '.$user_info[0]['ap_pat'].' '.$user_info[0]['ap_mat'];
            ?>
          <tr>
          <td class="text-center">
            <a style="color:#e66465" href="¤-cancel?id=<?php echo ((int)$reqop['id']);?>" class="btn btn-wrong btn-xs"title="Borrar" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-remove"></span>
            </a>
          </td> 
            <td class="text-center"> <?php echo count_id_2();?></td>
            <td class="text-center"> <?php echo $reqop['acta'];?></td>
            <td class="text-center">
              <?php 
                if ($reqop['acto'] === '1')
                echo '<span class="label label-info">Nacimiento</span>';
                elseif ($reqop['acto'] === '2' || $reqop['acto'] === '7')
                echo '<span class="label label-warning">Matrimonio</span>';
                elseif ($reqop['acto'] === '3')
                echo '<span class="label label-danger">Divorcio</span>';
                elseif ($reqop['acto'] === '4')
                echo '<span class="label label-info">Defuncion</span>';
                elseif ($reqop['acto'] === '5')
                echo '<span class="label label-warning">Reconociminetos</span>';
              ?>
            </td>            <td class="text-center"> <?php echo $reqop['curp'];?></td>
            <td class="text-center"> <?php echo $reqop['nom']." ".$reqop['ap_pat']." ".$reqop['ap_mat'];?></td>
            <td class="text-center"> <?php print_r($user_name);?></td>
            <td class="text-center"> <?php echo $reqop['first_move'];?></td>
            <td class="text-center"> <?php echo $reqop['fech_reg'];?></td>
          <td class="text-center" <?php //Funcion de Botones?>>

            <a href="¤-view_begin?id=<?php echo ((int)$reqop['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-eye-open"></span>
            </a>


            <a href="¤-add_judge?select=1&id=<?php echo ((int)$reqop['id']);?>" class="btn btn-accept btn-xs"title="Agregar Info Adicional" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-new-window"></span>
            </a>

            <a href="Σ-edit_doc_judge?data=<?php echo spec_cha_e($reqop['id_binnacle_rc']);?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-pencil"></span>
            </a>

            <!-- <a href="¤-add_docs?id=<?php echo ((int)$reqop['id']);?>" class="btn btn-warning btn-xs"title="Agregar documentos" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-folder-close"></span>
            </a> -->

            <!-- <a href="¤-view_doc?select_type=1&id=<?php echo ((int)$reqop['id']);?>" class="btn btn-info btn-xs"title="Agregar documentos" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-file"></span>
            </a> -->

            <a href="¤-change_this?id=<?php echo ((int)$reqop['id']);?>" class="btn btn-info btn-xs"title="Cerrar Documento" data-toggle="tooltip">
              <span class="glyphicon-btn-s glyphicon-ok"></span>
            </a>
          </td>       

        </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div></div>


  <?php //Funcion Solicitudes (Solucionadas) ?>
  <div class="col-md-12"><div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
      <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Solicitudes Solucionadas o Cerradas 05 Ultimas</span></strong>
      <div class="pull-right">
        <a href="¤-reply_finalized_doc" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-book"></span>Ver Todo</a>
      </div>
    </div>

    <div class="panel-body">
      <table class="table table-bordered table-striped" >
        <thead>
          <tr>
            <th style="width: 1%;" class="text-center">No:</th>
            <th style="width: 5%;" class="text-center">No. Acta:</th>
            <th style="width: 5%;" class="text-center">Tipo de Acto:</th>
            <th style="width: 10%;" class="text-center">CURP:</th>
            <th style="width: 10%;" class="text-center">Nombre:</th>
            <th style="width: 10%;" class="text-center">Usario que Solicita:</th>
            <th style="width: 5%;" class="text-center">Fecha de Registro:</th>
            <th style="width: 5%;" class="text-center">Fecha de registo(Acto):</th>
            <th style="width: 10%;" class="text-center">Acciones:</th
          </tr>
        </thead>
        <tbody>
          <?php foreach ($req_close as $reqop):
            $user_info = ¤_lookup_user_by_id($reqop['id_user_reg']);
            $user_name =  $user_info[0]['name'].' '.$user_info[0]['ap_pat'].' '.$user_info[0]['ap_mat'];
            ?>
          <tr>
            <td class="text-center"> <?php echo count_id_2();?></td>
            <td class="text-center"> <?php echo $reqop['acta'];?></td>
            <td class="text-center">
              <?php 
                if ($reqop['acto'] === '1')
                echo '<span class="label label-info">Nacimiento</span>';
                elseif ($reqop['acto'] === '2' || $reqop['acto'] === '7')
                echo '<span class="label label-warning">Matrimonio</span>';
                elseif ($reqop['acto'] === '3')
                echo '<span class="label label-danger">Divorcio</span>';
                elseif ($reqop['acto'] === '4')
                echo '<span class="label label-info">Defuncion</span>';
                elseif ($reqop['acto'] === '5')
                echo '<span class="label label-warning">Reconociminetos</span>';
              ?>
            </td>            <td class="text-center"> <?php echo $reqop['curp'];?></td>
            <td class="text-center"> <?php echo $reqop['nom']." ".$reqop['ap_pat']." ".$reqop['ap_mat'];?></td>
            <td class="text-center"> <?php print_r($user_name);?></td>
            <td class="text-center"> <?php echo $reqop['first_move'];?></td>
            <td class="text-center"> <?php echo $reqop['fech_reg'];?></td>
          <td class="text-center" <?php //Funcion de Botones?>>

            <a href="¤-view_begin?id=<?php echo ((int)$reqop['id']);?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-eye-open"></span>
            </a>

            <a href="¤-view_doc?select_type=1&id=<?php echo ((int)$reqop['id']);?>" class="btn btn-info btn-xs"title="Ver documentos" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-file"></span>
            </a>

          </td>          
        </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div></div>

<?php include_once('layouts/footer.php'); ?>
