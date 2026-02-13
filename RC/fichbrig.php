<?php
  $page_title = 'Solicitudes';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(9);
  $solactfich = join_actfich_table();
  $user = current_user();
  $urank = remove_junk(ucfirst($user['user_level']));
  $fecha = date('m/d/Y');
  $fecha_1 = date('m/d/Y', strtotime($fecha. ' - 1 day'));
  $fecha_2 = date('m/d/Y', strtotime($fecha. ' - 2 day'));
  $masdosdias = date('m/d/Y', strtotime($fecha. ' - 3 day'));
  $mascincodias = date('m/d/Y', strtotime($fecha. ' - 7 day'));
 $user = current_user();
 $uaenc = remove_junk(ucfirst($user['user_enc']));
?>

<?php
$usarea = remove_junk(ucfirst($user['user_dept']));
    // Area Sistemas
    if ($usarea === '1')
    echo'';
    // Area Brigada
    elseif ($usarea === '11')
    echo'';
    // Cualquiera
    else
    redirect('../',false);
?>

<?php include_once('layouts/header.php'); ?>
  <div class="row">
     <div class="col-md-12">
     <?php echo display_msg($msg); ?>
     </div>

    <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading">
        <strong>
        <img class="img-tittle" src=".\libs\css\img\B\note.png">
          <span>Fichas Ingresadas</span>
        </strong>
        <div class="pull-right">
           <a href="add_soli(fichcapt).php" class="btn btn-primary">Agragar Registro</a>
         </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped" >
            <thead>
              <tr>
                <th class="text-center" style="width: 1%;">#</th>
                <th class="text-center" style="width: 5%;">Numero Solicitud:</th>
                <th class="text-center" style="width: 5%;">No Actas:</th>
                <th class="text-center" style="width: 5%;">Nombre:</th>
                <th class="text-center" style="width: 5%;">Apellido Paterno:</th>
                <th class="text-center" style="width: 5%;">Apellido Materno:</th>
                <th class="text-center" style="width: 5%;">Fecha de Nacimiento:</th>
                <th class="text-center" style="width: 5%;">Ingreso:</th>
                <th class="text-center" style="width: 5%;">Usuario:</th>
                <th class="text-center" style="width: 5%;">Acciones:</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($solactfich as $solacts):?>
              <tr>
                <td class="text-center"> <?php echo count_id();?></td>
                <td class="text-center"> <?php echo remove_junk($solacts['id']); ?></td>
                <td class="text-center"> <?php echo remove_junk($solacts['sagreg_activeact_1'] + $solacts['sagreg_activeact_2'] + $solacts['sagreg_activeact_3']);?> </td>
                <td class="text-center"> <?php echo remove_junk($solacts['sagreg_nom']); ?></td>
                <td class="text-center"> <?php echo remove_junk($solacts['sagreg_appat']); ?></td>
                <td class="text-center"> <?php echo remove_junk($solacts['sagreg_apmat']); ?></td>
                <td class="text-center"> <?php echo read_dateofftime($solacts['sagreg_fechnac']); ?></td>
                <td class="text-center"> <?php echo read_date($solacts['first_mov']); ?></td>
                <td class="text-center"> <?php echo remove_junk($solacts['us_add']); ?></td>

                <td class="text-center">
                  <div class="btn-group">
                    <a href="view_soli(fichcapt).php?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"  title="Editar" data-toggle="tooltip">
                    <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                    </a>
                   
                  </div>
                </td>
              </tr>
             <?php endforeach; ?>
            </tbody>
          </table>

        </div>
      </div>
    </div>

    
        </div>
      </div>
    </div>


  </div>
  <?php include_once('layouts/footer.php'); ?>
