
<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Registro de Llamadas';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $all_categories = find_all('categories');
  $all_photo = find_all('media');
  $all_oact = find_allactive('tip_call');
  $all_pact = find_allactivedesc('priority');
  $all_munact = find_allactive('municipality');
  $all_ussup = find_allactivesuport('users');
  $useradd = $_SESSION["user_id"];
  $urank = remove_junk(ucfirst($user['user_level']));
  $area  = remove_junk(ucfirst($user['user_dept']));
  $encus  = remove_junk(ucfirst($user['user_enc']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
?>

<!--
<X?php 
                if ($uaenc === '3')
                echo'';
                elseif ($uaenc === '2')
                redirect('add_solicitud+.php',false);
                elseif ($uaenc === '1')
                redirect('add_solicitud+.php',false);
                elseif ($uaenc === '')
                redirect('home.php',false);
?>
-->



<?php
  if(isset($_POST['add_call'])){
  $req_fields = array(  'gene-ofi','call-det','call-ori','gene-mun','sup-sol' );
   validate_fields($req_fields);
  
  if(empty($errors)){
     $a_ofi       = remove_junk($db->escape($_POST['gene-ofi']));
     $a_mun       = remove_junk($db->escape($_POST['gene-mun']));
     $p_det       = remove_junk($db->escape($_POST['call-det']));
     $a_ori       = remove_junk($db->escape($_POST['call-ori']));
     $call_sup_edit     = remove_junk($db->escape($_POST['sup-sol']));
     $usasign = $useradd;

     $date    = make_date();
     $mounth = date('m');
     $year = date('Y');
     $query  = "INSERT INTO call_process (";
     $query .=" mounth_call,year_call,ofi_call,mun_call,rep_call,us_add,first_mov,urank,us_are,tip_call,prio_call,us_enc,us_assign,are_assign,det_sol_call,solu_call,us_atend,fech_atend";
     $query .=") VALUES (";
     $query .=" '{$mounth}','{$year}','{$a_ofi}','{$a_mun}','{$p_det}','{$useradd}','{$date}','{$urank}','{$area}','{$a_ori}','3','{$encus}','{$usasign}','1','{$call_sup_edit}','4','{$useradd}','{$date}'";
     $query .=")";  
     if($db->query($query)){
       //$berry2 = log_sol('Llamadas',$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
       $session->msg('s',"Registro de Llamadas Agregado Correctamente");
       redirect('call.php', false);
     } else {
       $session->msg('d',' Lo siento, Registro de Llamadas falló.');
       redirect('add_call.php', false);
     }

   } else{
    $session->msg("d", $errors);
     redirect('add_call.php',false);
   }
 }
?>

<?php include_once('layouts/header.php'); ?>
<div class="panel-body">
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>


<?php if($uaenc === '1'): //Nivel Administrador?>
<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-heading">
        <span class="glyphicon-panel glyphicon-earphone"></span><span>Agregar Registro de Llamadas</span></strong>
        </div>

    <form method="post" action="add_call.php" id="GeneForm" class="clearfix">
      <table class="table">
        <tr>
          <th class="text-center">Registro de Llamadas de Informatica.</th>
        </tr>
      </table>
      <table class="table">
        <tr>
          <td class="text-center" style="width: 30%;">
            <label for="call-ori" class="control-label">Seleccionar Tipo de llamada:</label>
            <select class="form-control" name="call-ori" required>
            <option value="">Tipo de llamada:</option>
            <?php  foreach ($all_oact as $oact): ?>
            <option value="<?php echo (int)$oact['id'] ?>">
            <?php echo $oact['name_tip'] ?></option>
            <?php endforeach; ?>
            </select>
          </td>
          <td class="text-center" style="width: 30%;">
            <label for="gene-mun" class="control-label">Municipio:</label>
            <select type="number" class="form-control" name="gene-mun" placeholder="Seleccionar Municipio" autocomplete="off" required>
            <option value="">Seleccionar Municipio</option>
            <?php  foreach ($all_munact as $munact): ?>
            <option value="<?php echo (int)$munact['id'] ?>">
            <?php echo $munact['name'] ?> (<?php echo $munact['id'] ?>)</option>
            <?php endforeach; ?>
            </select>
          </td>
          
          <td class="text-center" style="width: 40%;">
            <label for="call-ofi" class="control-label">Oficialía o Ubicacion:</label>
            <select class="form-control" name="gene-ofi" id="choices">
            <option value="">Seleccionar opcion en cuadro anterior</option>
            </select>
          </td>
        </tr>
      </table>


      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Detalle Inicio para Llamadas.</th>
        </tr>

        <tr>
          <td>
          <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="call-det" placeholder="Anotaciones de llamada recibida." rows="3" cols="130" maxlength="300" autocomplete="off" required></textarea>
          </td>
        </tr>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Solucion de Llamada:</th></tr>
        <tr>
        <td align = "center">
        <p><span id="counted"></span></p>
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="sup-sol" placeholder="Escriba la Solucion que se dia a la Llamada." rows="3" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($call_edit['det_sol_call']);?></textarea>
        </td>
        </tr>
      </table>

      <Table>
        <tr>
          <td class="text-center" style="width: 40%;">
          </td>
          <td class="text-center" style="width: 5%;">
            <button class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-remove-sign"></span>Cancelar</button>
          </td>
          <td class="text-center" style="width: 5%;">
            <button type="submit" name="add_call" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
          </td>
        </tr>
      </Table>

    </form>

    </div>
  </div>
</div>
<?php endif;?>

<?php if($uaenc === '4'): //Nivel Llamadas?>
  <div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-heading">
          <strong><img class="img-tittle" src=".\libs\css\img\B\note.png"><span>Agregar Registro de Llamadas</span></strong>
        </div>

    <form method="post" action="add_call.php" class="clearfix">
      <table class="table" style="border-collapse: collapse; display:block;">
        <tr>
          <th class="text-center">Registro de Llamadas de Informatica.</th>
        </tr>
      </table>
      <table class="table" style="border-collapse: collapse; width: 90%; display:block;">
        <tr>
          <td class="text-center" style="width: 20%;">
            <label for="call-ori" class="control-label">Seleccionar Tipo de llamada:</label>
            <select class="form-control" name="call-ori" required>
            <option value="">Tipo de llamada:</option>
            <?php  foreach ($all_oact as $oact): ?>
            <option value="<?php echo (int)$oact['id'] ?>">
            <?php echo $oact['name_tip'] ?></option>
            <?php endforeach; ?>
            </select>
          </td>
          <td class="text-center" style="width: 40%;">
            <label for="call-ofi" class="control-label">Municipio:</label>
            <select type="number" class="form-control" name="gene-mun" placeholder="Seleccionar Municipio" autocomplete="off" required>
            <option value="">Seleccionar Municipio</option>
            <?php  foreach ($all_munact as $munact): ?>
            <option value="<?php echo (int)$munact['id'] ?>">
            <?php echo $munact['name'] ?> (<?php echo $munact['id'] ?>)</option>
            <?php endforeach; ?>
            </select>
          </td>
          <td class="text-center" style="width: 20%;">
            <label for="call-ofi" class="control-label">Oficialía: (Pabellon: 0)</label>
            <input type="number" class="form-control" name="call-ofi" placeholder="Numero de Oficialía" max="3000" autocomplete="off" required>
          </td>
        </tr>
      </table>
      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Detalle Inicio para Llamadas.</th>
        </tr>

        <tr>
          <td>
          <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="call-det" placeholder="Anotaciones de Llamadas." rows="3" cols="130" maxlength="300" autocomplete="off" required></textarea>
          </td>
        </tr>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Solucion de Llamada:</th></tr>
        <tr>
        <td align = "center">
        <p><span id="counted"></span></p>
        <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="sup-sol" placeholder="Escriba la Solucion" rows="3" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($call_edit['det_sol_call']);?></textarea>
        </td>
        </tr>
      </table>

      <Table>
        <tr>
          <td class="text-center" style="width: 40%;">
          </td>
          <td class="text-center" style="width: 5%;">
            <button class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-remove-sign"></span>Cancelar</button>
          </td>
          <td class="text-center" style="width: 5%;">
            <button type="submit" name="add_call" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
          </td>
        </tr>
      </Table>
    </form>

    </div>
  </div>
</div>
<?php endif;?>

<?php if($uaenc === '5'): //Nivel Operador?>
  <div class="row">
    <div class="col-md-12">
      <div class="panel panel-default">
          <div class="panel-heading">
            <strong><img class="img-tittle" src=".\libs\css\img\B\note.png"><span>Agregar Registro de Llamadas</span></strong>
          </div>

      <form method="post" action="add_call.php" id="GeneForm" class="clearfix">
        <table class="table" style="border-collapse: collapse; display:block;">
          <tr>
            <th class="text-center">Registro de Llamadas de Informatica.</th>
          </tr>
        </table>
        <table class="table" style="border-collapse: collapse; width: 100%; display:block;">
          <tr>
            <td class="text-center" style="width: 30%;">
              <label for="call-ori" class="control-label">Seleccionar Tipo de llamada:</label>
              <select class="form-control" name="call-ori" required>
              <option value="">Tipo de llamada:</option>
              <?php  foreach ($all_oact as $oact): ?>
              <option value="<?php echo (int)$oact['id'] ?>">
              <?php echo $oact['name_tip'] ?></option>
              <?php endforeach; ?>
              </select>
            </td>
            <td class="text-center" style="width: 30%;">
              <label for="gene-mun" class="control-label">Municipio:</label>
              <select type="number" class="form-control" name="gene-mun" placeholder="Seleccionar Municipio" autocomplete="off" required>
              <option value="">Seleccionar Municipio</option>
              <?php  foreach ($all_munact as $munact): ?>
              <option value="<?php echo (int)$munact['id'] ?>">
              <?php echo $munact['name'] ?> (<?php echo $munact['id'] ?>)</option>
              <?php endforeach; ?>
              </select>
            </td>
            
            <td class="text-center" style="width: 40%;">
              <label for="call-ofi" class="control-label">Oficialía o Ubicacion:</label>
              <select class="form-control" name="gene-ofi" id="choices">
              <option value="">Seleccionar opcion en cuadro anterior</option>
              </select>
            </td>
          </tr>
        </table>


        <table class="table">
          <tr>
            <th class="text-center" style="width: 2%;">Detalle Inicio para Llamadas.</th>
          </tr>

          <tr>
            <td>
            <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
            <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="call-det" placeholder="Anotaciones de llamada recibida." rows="3" cols="130" maxlength="300" autocomplete="off" required></textarea>
            </td>
          </tr>
        </table>

        <table class="table">
          <tr><th class="text-center" style="width: 30%;">Solucion de Llamada:</th></tr>
          <tr>
          <td align = "center">
          <p><span id="counted"></span></p>
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="sup-sol" placeholder="Escriba la Solucion que se dia a la Llamada." rows="3" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($call_edit['det_sol_call']);?></textarea>
          </td>
          </tr>
        </table>

        <Table>
          <tr>
            <td class="text-center" style="width: 40%;">
            </td>
            <td class="text-center" style="width: 5%;">
              <button class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-remove-sign"></span>Cancelar</button>
            </td>
            <td class="text-center" style="width: 5%;">
              <button type="submit" name="add_call" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
            </td>
          </tr>
        </Table>

      </form>

      </div>
    </div>
  </div>
<?php endif;?>

<?php if($uaenc === '6'): //Nivel Supervisor 6?>
  <div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-heading">
          <strong><span class="glyphicon-panel glyphicon-earphone"></span><span>Agregar Registro de Llamadas</span></strong>
        </div>

    <form method="post" action="add_call.php" id="GeneForm" class="clearfix">
      <table class="table">
        <tr>
          <th class="text-center">Registro de Llamadas de Informatica.</th>
        </tr>
      </table>
      <table class="table">
        <tr>
          <td class="text-center" style="width: 30%;">
            <label for="call-ori" class="control-label">Seleccionar Tipo de llamada:</label>
            <select class="form-control" name="call-ori" required>
            <option value="">Tipo de llamada:</option>
            <?php  foreach ($all_oact as $oact): ?>
            <option value="<?php echo (int)$oact['id'] ?>">
            <?php echo $oact['name_tip'] ?></option>
            <?php endforeach; ?>
            </select>
          </td>
          <td class="text-center" style="width: 30%;">
            <label for="gene-mun" class="control-label">Municipio:</label>
            <select type="number" class="form-control" name="gene-mun" placeholder="Seleccionar Municipio" autocomplete="off" required>
            <option value="">Seleccionar Municipio</option>
            <?php  foreach ($all_munact as $munact): ?>
            <option value="<?php echo (int)$munact['id'] ?>">
            <?php echo $munact['name'] ?> (<?php echo $munact['id'] ?>)</option>
            <?php endforeach; ?>
            </select>
          </td>
          <td class="text-center" style="width: 40%;">
            <label for="call-ofi" class="control-label">Oficialía o Ubicacion:</label>
            <select class="form-control" name="gene-ofi" id="choices">
            <option value="">Seleccionar opcion en cuadro anterior</option>
            </select>
          </td>
        </tr>
      </table>

      <table class="table">
        <tr>
          <th class="text-center" style="width: 2%;">Detalle Inicio para Llamadas.</th>
        </tr>
        <tr>
          <td>
          <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="call-det" placeholder="Anotaciones de llamada recibida." rows="3" cols="130" maxlength="300" autocomplete="off" required></textarea>
          </td>
        </tr>
      </table>

      <table class="table">
        <tr><th class="text-center" style="width: 30%;">Solucion de Llamada:</th></tr>
        <tr>
          <td align = "center">
          <p><span id="counted"></span></p>
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" type="text" name="sup-sol" placeholder="Escriba la Solucion que se dia a la Llamada." rows="3" cols="120" maxlength="300" autocomplete="off" required><?php echo remove_junk($call_edit['det_sol_call']);?></textarea>
          </td>
        </tr>
      </table>

      <Table class="table">
        <tr>
          <td class="text-center" style="width: 40%;">
          </td>
          <td class="text-center" style="width: 5%;">
            <button class="btn btn-danger" onclick="window.history.go(-1); return false;"><span class="glyphicon-btn-xl glyphicon-remove-sign"></span>Cancelar</button>
          </td>
          <td class="text-center" style="width: 5%;">
            <button type="submit" name="add_call" class="btn btn-accept"><span class="glyphicon-btn-xl glyphicon-ok-circle"></span>Agregar</button>
          </td>
        </tr>
      </Table>
    </form>

    </div>
  </div>
  </div>
<?php endif;?>

<script type="text/javascript" src="libs/js/option.js"></script>    
<?php include_once('layouts/footer.php'); ?>
