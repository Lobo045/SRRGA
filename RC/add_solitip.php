<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Solicitudes';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  $all_tact = find_allactive('tip_act');
  $all_oact = find_allactive('tip_enc');
  $all_pact = find_allactivedesc('priority');
  $all_munact = find_allactive('municipality');
  $useradd = $_SESSION["user_id"];
  $user_id = $user['id'];
  $user_dept = $user['user_dept'];
  $user_dept = $user['user_dept'];
  


  $urank = remove_junk(ucfirst($user['user_level']));
  $areas  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $per_gene = remove_junk(ucfirst($user['us_per_gene']));
  $per_cap = remove_junk(ucfirst($user['us_per_cap']));
  $per_brig = remove_junk(ucfirst($user['us_per_brig']));
  $per_corr = remove_junk(ucfirst($user['us_per_corr']));
  $select = $_GET['select'];
?>


<script>
  sessionStorage.clear(remainingTimer);
  console.clear(remainingTimer)
</script>


<?php include_once('layouts/header.php'); ?>

<div class="panel-body">
  <div class="row">
    <div id="div1" class="col-md-12"><?php echo display_msg($msg); ?></div>
    <div id="div2" class="col-md-12"></div>
  </div>
</div>

<?php // Botones ?>
<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-th-list"></span><span>Menu</span></strong>
  </div>
  <div class="panel-body">
    <?php if($per_gene === '1' || $user_id === '1'):?>
    <a href="add_solitip?select=1" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-bullhorn"></span>Solicitud General</a>
    <?php endif;?>
    <?php if(($user_dept === '1' || $user_dept === '21') && $per_gene !== '1'):?>
    <a href="add_solitip?select=1" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-bullhorn"></span>Solicitud General</a>
    <?php endif;?>  
    <?php if($per_cap === '1'|| $user_id === '1'):?>
    <a href="add_solitip?select=2" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-edit"></span>Solicitud Captura</a>
    <?php endif;?>
    <?php if($per_corr === '1'|| $user_id === '1'):?>
      <a href="add_solitip?select=3" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-level-up"></span>Solicitud Corrección</a>
    <?php endif;?>
    <?php if($per_brig === '1'|| $user_id === '1'):?>
      <a href="add_solitip?select=4" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-bold"></span>Solicitud Brigadas</a>
    <?php endif;?>
    <?php if($areas === '1' || $areas === '4' || $areas === '20'|| $user_id === '1'):?>
    <a onclick="window.location.href='./search'" type="submit" name="Busqueda" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-search"></span>Buscar Solicitud</a>
    <a onclick="window.location.href='./report_global_user'" type="submit" name="Busqueda" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-book"></span>Reportes por Fecha</a>
    <?php endif;?>
    <a onclick="window.location.href='./solicitud'" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Solicitudes</a>
  </div>
</div></div></div>

<?php if($select === '1'): //formatos ?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-bullhorn"></span><span>Solicitudes Generales</span></strong>
    </div>

    <?php if($per_gene === '1'):?>
      <table class="table">
        <tr>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(N)'" type="submit" name="Nacimiento" class="btn btn-naci"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Acta de Nacimiento</button>
          </td>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(D)'" type="submit" name="Defuncion" class="btn btn-defu"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Acta de Defuncion</button>
          </td>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(M)'" type="submit" name="Matrimonio" class="btn btn-matri"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Acta de Matrimonio</button>
          </td>
        </tr>
      </table>

      <table class="table">
        <tr>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(div)'" type="submit" name="Divorcio" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Acta de Divorcio</button>
          </td>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(R)'" type="submit" name="Reconocimiento" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Acta de Reconocimiento</button>
          </td>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(Ado)'" type="submit" name="Adopcion" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Acta de Adopcion</button>
          </td>
        </tr>
      </table>
    <?php endif;?>

        <?php if(($user_dept === '1' || $user_dept === '21' ) && $per_gene !== '1'):?>
      <table class="table">
        <tr>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(N)'" type="submit" name="Nacimiento" class="btn btn-naci"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Acta de Nacimiento</button>
          </td>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(D)'" type="submit" name="Defuncion" class="btn btn-defu"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Acta de Defuncion</button>
          </td>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(M)'" type="submit" name="Matrimonio" class="btn btn-matri"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Acta de Matrimonio</button>
          </td>
        </tr>
      </table>

      <table class="table">
        <tr>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(div)'" type="submit" name="Divorcio" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Acta de Divorcio</button>
          </td>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(R)'" type="submit" name="Reconocimiento" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Acta de Reconocimiento</button>
          </td>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(Ado)'" type="submit" name="Adopcion" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Acta de Adopcion</button>
          </td>
        </tr>
      </table>
    <?php endif;?>

  </div></div></div>
<?php endif;?>

<?php if($select === '2'): //formatos ?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-edit"></span><span>Solicitudes de Captura</span></strong>
    </div>

  <?php if($per_cap === '1' || $user_id === '1'):?>
    <table class="table">
      <tr>
        <td class="text-center" style="width: 10%;">
        <button onclick="window.location.href='./add_soli(N-Cap)'" type="submit" name="Nacimiento" class="btn btn-nacicap"><img class="img-botton" src=".\libs\css\img\W\nac.png">Captura de Nacimiento</button>
        </td>
        <td class="text-center" style="width: 10%;">
        <button onclick="window.location.href='./add_soli(D-Cap)'" type="submit" name="Defuncion" class="btn btn-defu"><img class="img-botton" src=".\libs\css\img\W\def.png">Captura de Defuncion</button>
        </td>
        <td class="text-center" style="width: 10%;">
        <button onclick="window.location.href='./add_soli(M-Cap)'" type="submit" name="Matrimonio" class="btn btn-matri"><img class="img-botton" src=".\libs\css\img\W\matri.png">Captura de Matrimonio</button>
        </td>
      </tr>
    </table>

    <?php if($areas === '1' || $user_id === '1'): //Captura Informatica?>
    <table style=" width: 100%;">
      <tr>
        <td class="text-center" style="width: 10%;">
        <button onclick="window.location.href='./add_soli(div-Cap)'" type="submit" name="Divorcio" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\div.png">Captura de Divorcio</button>
        </td>
        <td class="text-center" style="width: 10%;">
        <button onclick="window.location.href='./add_soli(R-Cap)'" type="submit" name="Reconocimiento" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\recon.png">Captura de Reconocimiento</button>
        </td>
        <td class="text-center" style="width: 10%;">
        <button onclick="window.location.href='./add_soli(Ado-Cap)'" type="submit" name="Adopcion" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\adop.png">Captura de Adopcion</button>
        </td>
      </tr>
    </table>
    <?php endif;?>
    <?php if($areas === '4' || $user_id === '1'): //Captura Atencion al Usuario?>
    <table style=" width: 100%;">
      <tr>
        <td class="text-center" style="width: 10%;">
        <button onclick="window.location.href='./add_soli(div-Cap)'" type="submit" name="Divorcio" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\div.png">Captura de Divorcio</button>
        </td>
        <td class="text-center" style="width: 10%;">
        <button onclick="window.location.href='./add_soli(R-Cap)'" type="submit" name="Reconocimiento" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\recon.png">Captura de Reconocimiento</button>
        </td>
        <td class="text-center" style="width: 10%;">
        <button onclick="window.location.href='#'" type="submit" name="Adopcion" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\adop.png">Captura de Adopcion (No Funciona)</button>
        </td>
      </tr>
    </table>
    <?php endif;?>
  <?php endif;?>

  </div></div></div>
<?php endif;?>

<?php if($select === '3'): //Solicitud Correcciónes ?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-level-up"></span><span>Solicitud de Corrección</span></strong>
    </div>

    <?php if($per_corr === '1' || $user_id === '1'):?>
      <table class="table">
        <tr>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(N-Corr)'" type="submit" name="Nacimiento" class="btn btn-naci"><img class="img-botton" src=".\libs\css\img\W\nac.png">Corrección de Nacimiento</button>
          </td>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(D-Corr)'" type="submit" name="Defuncion" class="btn btn-defu"><img class="img-botton" src=".\libs\css\img\W\def.png">Corrección de Defuncion</button>
          </td>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(M-Corr)'" type="submit" name="Matrimonio" class="btn btn-matri"><img class="img-botton" src=".\libs\css\img\W\matri.png">Corrección de Matrimonio</button>
          </td>
        </tr>
      </table>

      <?php if($areas === '1' || $areas === '4' || $user_id === '1'):?>
        <table class="table">
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(div-Corr)'" type="submit" name="Divorcio" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\div.png">Corrección de Divorcio</button>
          </td>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(R-Corr)'" type="submit" name="Reconocimiento" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\recon.png">Corrección de Reconocimiento</button>
          </td>
            <?php if($areas === '1'):?>
              <td class="text-center" style="width: 10%;">
              <button onclick="window.location.href='./add_soli(Ado-Corr)'" type="submit" name="Adopcion" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-chevron-right"></span>Captura de Adopcion</button>
              </td>
            <?php endif;?>
        </table>
      <?php endif;?>
    <?php endif;?>
  </div></div></div>
<?php endif;?>

<?php if($select === '4'): //Solicitud de Brigadas ?>
  <div class="row"><div class="col-md-12"><div class="panel panel-default">
    <div class="panel-format-neutral clearfix">
      <strong><span class="glyphicon-panel glyphicon-bold"></span><span>Solicitud Brigadas</span></strong>
    </div>
    <?php if($per_brig === '1' || $user_id === '1'):?>
      <table class="table">
        <tr>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_soli(fichcapt)'" type="submit" name="Ficha de Brigada" class="btn btn-naci"><img class="img-botton" src=".\libs\css\img\W\group.png">Ficha de Brigada (Descontinuado)</button>
          </td>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_brig'" type="submit" name="Registrar Brigada" class="btn btn-naci"><img class="img-botton" src=".\libs\css\img\W\user.png">Registrar Brigada (Descontinuado)</button>
          </td>
          <td class="text-center" style="width: 10%;">
          <button onclick="window.location.href='./add_comment'" type="submit" name="Comentarios" class="btn btn-gene"><img class="img-botton" src=".\libs\css\img\W\comment.png">Comentarios (Incompleto)</button>
          </td>
        </tr>
      </table>
    <?php endif;?>
  </div></div></div>
<?php endif;?>


<div class="row"><div class="col-md-12"><div class="panel panel-default">
  <div class="panel-format-neutral clearfix">
    <strong><span class="glyphicon-panel glyphicon-list-alt"></span><span>15 Solicitudes Ingresados por el Grupo</span></strong>
  </div>
  <div class="panel-body">
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
      <th class="text-center" style="width: 1%;">No:</th>
      <th class="text-center" style="width: 5%;">Tipo de Acta:</th>
      <th class="text-center" style="width: 5%;">Nombre:</th>
      <th class="text-center" style="width: 5%;">Estado:</th>
      <th class="text-center" style="width: 5%;">Respuesta:</th>
      <th class="text-center" style="width: 5%;">Ingresado:</th>
      <th class="text-center" style="width: 5%;">Ingreso:</th>
      <th class="text-center" style="width: 5%;">Asignado:</th>
      <th class="text-center" style="width: 5%;">Fecha Asignado:</th>
      <th class="text-center" style="width: 1%;">Accion:</th>
      </tr>
    </thead>
    <?php if($user_dept === '1' || $user_id === '1'): ?>
    <tbody>
      <?php $solact = join_act_tablefilt_NOAREA(); foreach ($solact as $solacts):?>
      <tr>
      <td class="text-center"><?php echo remove_junk($solacts['id']); ?></td>
      <td class="text-center"><?php echo remove_junk($solacts['act_name']); ?></td>
      <td class="text-center"><?php echo remove_junk($solacts['nom_reg']); ?> <?php echo remove_junk($solacts['apepat_reg']); ?> <?php echo remove_junk($solacts['apemat_reg']); ?></td>
      <td class="text-center"><?php 
        if (remove_junk($solacts['name_tipo']) === 'Solucionado')
        echo'<span class="label label-success">Solucionado</span>';
        elseif (remove_junk($solacts['name_tipo']) === 'En Proceso')
        echo'<span class="label label-warning">En Proceso</span>';
        elseif (remove_junk($solacts['name_tipo']) === 'Abierto')
        echo '<span class="label label-info">Abierto</span>';
        elseif (remove_junk($solacts['name_tipo']) === 'Cerrado')
        echo '<span class="label label-danger">Cerrado</span>';
        elseif (remove_junk($solacts['name_tipo']) === 'Editado')
        echo '<span class="label label-info">Editado</span>';
        elseif (remove_junk($solacts['name_tipo']) === 'Revisar')
        echo '<span class="label label-danger">Revisar</span>';
        elseif (remove_junk($solacts['name_tipo']) === 'Revisar')
        echo '<span class="label label-danger">*ERROR*</span>';
        elseif (remove_junk($solacts['name_tipo']) === 'Error')
        echo '<span class="label label-danger">Error</span>';
        elseif (remove_junk($solacts['name_tipo']) <> 'Otro')
        echo remove_junk($solacts['name_tipo']);?>
        </td>
                
                <td class="text-center"> 
                <?php 
                if (remove_junk($solacts['fech_atend']) === '')
                echo'<span class="label label-info">Abierto</span>';
                elseif (remove_junk($solacts['fech_atend']) <> '')
                echo read_date($solacts['fech_atend']);
                ?></td>
                <td class="text-center"> <?php echo remove_junk($solacts['usname']); ?></td>
                <td class="text-center"> <?php echo read_date($solacts['first_mov']); ?></td>
                <td class="text-center"> <?php echo remove_junk($solacts['usassign']); ?></td>

                <td class="text-center"> 
                <?php 
                if (remove_junk($solacts['assign_mov']) === '')
                echo'<span class="label label-danger">No Asignado</span>';
                elseif (remove_junk($solacts['assign_mov']) == '0000-00-00 00:00:00')
                echo'<span class="label label-danger">No Asignado</span>';
                elseif (remove_junk($solacts['assign_mov']) <> '')
                echo read_date($solacts['assign_mov']);
                ?></td>
                <td class="text-center"> 
                  <a href="view_solicitud?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                  <span class="glyphicon-btn-s glyphicon-search"></span>
                  </a>
                </td> 
              </tr>
              <?php endforeach; ?>
    </tbody>
    <?php else: ?>
      <tbody>
        <?php $solact = join_act_tablefilt($areas); foreach ($solact as $solacts):?>
        <tr>
        <td class="text-center"><?php echo remove_junk($solacts['id']); ?></td>
        <td class="text-center"><?php echo remove_junk($solacts['act_name']); ?></td>
        <td class="text-center"><?php echo remove_junk($solacts['nom_reg']); ?> <?php echo remove_junk($solacts['apepat_reg']); ?> <?php echo remove_junk($solacts['apemat_reg']); ?></td>
        <td class="text-center"><?php 
          if (remove_junk($solacts['name_tipo']) === 'Solucionado')
          echo'<span class="label label-success">Solucionado</span>';
          elseif (remove_junk($solacts['name_tipo']) === 'En Proceso')
          echo'<span class="label label-warning">En Proceso</span>';
          elseif (remove_junk($solacts['name_tipo']) === 'Abierto')
          echo '<span class="label label-info">Abierto</span>';
          elseif (remove_junk($solacts['name_tipo']) === 'Cerrado')
          echo '<span class="label label-danger">Cerrado</span>';
          elseif (remove_junk($solacts['name_tipo']) === 'Editado')
          echo '<span class="label label-info">Editado</span>';
          elseif (remove_junk($solacts['name_tipo']) === 'Revisar')
          echo '<span class="label label-danger">Revisar</span>';
          elseif (remove_junk($solacts['name_tipo']) === 'Revisar')
          echo '<span class="label label-danger">*ERROR*</span>';
          elseif (remove_junk($solacts['name_tipo']) === 'Error')
          echo '<span class="label label-danger">Error</span>';
          elseif (remove_junk($solacts['name_tipo']) <> 'Otro')
          echo remove_junk($solacts['name_tipo']);?>
          </td>
                  
                  <td class="text-center"> 
                  <?php 
                  if (remove_junk($solacts['fech_atend']) === '')
                  echo'<span class="label label-info">Abierto</span>';
                  elseif (remove_junk($solacts['fech_atend']) <> '')
                  echo read_date($solacts['fech_atend']);
                  ?></td>
                  <td class="text-center"> <?php echo remove_junk($solacts['usname']); ?></td>
                  <td class="text-center"> <?php echo read_date($solacts['first_mov']); ?></td>
                  <td class="text-center"> <?php echo remove_junk($solacts['usassign']); ?></td>

                  <td class="text-center"> 
                  <?php 
                  if (remove_junk($solacts['assign_mov']) === '')
                  echo'<span class="label label-danger">No Asignado</span>';
                  elseif (remove_junk($solacts['assign_mov']) == '0000-00-00 00:00:00')
                  echo'<span class="label label-danger">No Asignado</span>';
                  elseif (remove_junk($solacts['assign_mov']) <> '')
                  echo read_date($solacts['assign_mov']);
                  ?></td>
                  <td class="text-center"> 
                    <a href="view_solicitud?id=<?php echo (int)$solacts['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                    <span class="glyphicon-btn-s glyphicon-search"></span>
                    </a>
                  </td> 
                </tr>
                <?php endforeach; ?>
      </tbody>
    <?php endif ?>

  </table>
  </div>
</div></div></div>


<?php include_once('layouts/footer.php'); ?>
