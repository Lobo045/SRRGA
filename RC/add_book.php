<?php  
defined('SITE_ROOT'); ?>

<?php
  $page_title = 'Agregar Libro';
  require_once('includes/load.php');
  include_once('layouts/header.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user = current_user();
  $all_munact = find_allactive('municipality');
  $all_tact = find_capbookactive('tip_act');
  $useradd = $_SESSION["user_id"];
  $area  = remove_junk(ucfirst($user['user_dept']));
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
  if(isset($_POST['add_book'])){
  $req_fields = array('gene-mun','gene-ofi','lib-book','an-book','ra1-book','ra2-book');
   validate_fields($req_fields);
  
  if(empty($errors)){
     $b_mun     = remove_junk($db->escape($_POST['gene-mun']));
     $b_ofi   = remove_junk($db->escape($_POST['gene-ofi']));
     $b_book   = remove_junk($db->escape($_POST['lib-book']));
     $b_an = remove_junk($db->escape($_POST['an-book']));
     $b_ra1    = remove_junk($db->escape($_POST['ra1-book']));
     $b_ra2  = remove_junk($db->escape($_POST['ra2-book']));
     $b_obs = remove_junk($db->escape($_POST['obs-book']));
     $b_tbook = remove_junk($db->escape($_POST['tbo-book']));
     // 07102018 fin

     $date    = make_date();
     $query  = "INSERT INTO book (";
     $query .=" no_book,tip_book ,mun_book,ofi_book,year_book,ran1_act_book,ran2_act_book,obs_book,us_add,active,first_mov,us_dept";
     $query .=") VALUES (";
     $query .=" '{$b_book}','{$b_tbook}','{$b_mun}','{$b_ofi}','{$b_an}','{$b_ra1}','{$b_ra2}','{$b_obs}','{$useradd}','1','{$date}','{$area}'";
     $query .=")";  
     if($db->query($query)){
       //$berry2 = log_sol('Nacimiento',$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
       $session->msg('s',"Solicitud Agregado Correctamente");
       redirect('control_book_cap.php', false);
     } else {
       $session->msg('d',' Lo siento, registro falló.');
       redirect('add_book.php', false);
     }

   } else{
    $session->msg("d", $errors);
     redirect('add_book.php',false);
   }
 }
?>

<div class="panel-body">
    <div class="row">
        <div class="col-md-12">
            <?php echo display_msg($msg); ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                <strong><img class="img-tittle" src=".\libs\css\img\B\book.png"><span>Agregar Libro</span></strong>
                </div>
            <form method="post" action="add_book.php" id="GeneForm" class="clearfix">
                <table class="table table-bordered">
                    <tr>
                    <th class="text-center">Agregar datos de Libro para ingreso de actas de proceso a captura.</th>
                    </tr>
                </table>

                <table class="table">
                  <tr>
                    <td class="text-center" style="width: 20%;">
                      <label for="tbo-book" class="control-label">Tipo de Libro:</label>
                      <select type="number" class="form-control" name="tbo-book" placeholder="Seleccionar tipo de Acto" max="200" autocomplete="off" required>
                      <option value="">Seleccionar Tipo de Acto</option>
                      <?php  foreach ($all_tact as $tact): ?>
                      <option value="<?php echo (int)$tact['id'] ?>">
                      <?php echo $tact['act_name'] ?></option>
                      <?php endforeach; ?>
                      </select>
                    </td>
                    <td class="text-center" style="width: 20%;">
                      <label for="gene-mun" class="control-label">Municipio:</label>
                      <select type="number" class="form-control" name="gene-mun" placeholder="Seleccionar Municipio" autocomplete="off" required>
                      <option value="">Seleccionar Municipio</option>
                      <?php  foreach ($all_munact as $munact): ?>
                      <option value="<?php echo (int)$munact['id'] ?>">
                      <?php echo $munact['name'] ?> (<?php echo $munact['id'] ?>)</option>
                      <?php endforeach; ?>
                      </select>
                    </td>     
                    <td class="text-center" style="width: 20%;">
                      <label for="call-ofi" class="control-label">Oficialía o Ubicacion:</label>
                      <select class="form-control" name="gene-ofi" id="choices">
                      <option value="">Seleccionar opcion en cuadro anterior</option>
                      </select>
                    </td>
                  </tr>
                </table>


                    <table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
                    <tr>
                            <td class="text-center" style="width: 5%;">
                                <label for="act-lib" class="control-label">Libro:</label>
                                <input type="number" class="form-control" name="lib-book" placeholder="Libro" max="200" autocomplete="off" required>
                            </td>

                            <td class="text-center" style="width: 5%;">
                                <label for="act-anreg" class="control-label">Año de Registro:</label>
                                <input type="number" class="form-control" name="an-book" placeholder="Año" max="2050" autocomplete="off" required>
                            </td>


                        </tr>
                    </table>

                    <table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; display:block;">
                        <tr>

                        
                        <td class="text-center" style="width: 10%;">
                        <label for="control-label" class="control-label">Rango de Actas:</label>
                    <table>
                        <td class="text-center" style="width: 10%;">
                        <input type="number" class="form-control" name="ra1-book" placeholder="Rango 1" max="15000" autocomplete="off" required>
                        </td>
                        <td class="text-center" style="width: 5%;">
                        <b>a</b>
                        </td>
                        <td class="text-center" style="width: 10%;">
                        <input type="number" class="form-control" name="ra2-book" placeholder="Rango 2" max="15000" autocomplete="off" required>
                        </td>
                    </table>
                        </td>
                        </tr>
                        
                    </table>

                    <table class="table table-bordered" style="font-family: arial, sans-serif; border-collapse: collapse; width: 100%;">
                        <tr>
                            <th class="text-center" style="width: 2%;">Notas Extra.</th>
                        </tr>
                        <tr>
                            <td>
                            <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
                            <textarea class="text-center" onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" name="obs-book" placeholder="Observaciones del Libro." rows="3" cols="130" maxlength="300" autocomplete="off"></textarea>
                            </td>
                        </tr>
                    </table>


                    <Table class="table">
                        <tr style="float:right">
                        <td>
                            <a class="btn btn-danger" onclick="history.go(-1);"><img class="img-botton" src=".\libs\css\img\W\back.png">Regresar</a>
                        </td>

                        <td class="text-center" style="width: 10%;">
                        </td>

                        <td>
                            <button type="submit" name="add_book" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\accept.png">Aceptar</button>
                        </td>
                        </tr>
                    </Table>
                </Table>
            </form>
            </div>
        </div>
    </div>
</div>


<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <strong>
          <img class="img-tittle" src=".\libs\css\img\B\note.png">
          <span>Libros Agregados</span>
        </strong>
      </div>

    <div class="panel-body">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th class="text-center" style="width: 1%;">No:</th>
            <th class="text-center" style="width: 1%;">Tipo de Libro:</th>
            <th class="text-center" style="width: 1%;">Numero de Libro:</th>
            <th class="text-center" style="width: 1%;">Municipio:</th>
            <th class="text-center" style="width: 1%;">Oficialia:</th>
            <th class="text-center" style="width: 1%;">Año:</th>
            <th class="text-center" style="width: 1%;">Rango A:</th>
            <th class="text-center" style="width: 1%;">Rango B:</th>
            <th class="text-center" style="width: 1%;">Ingreso:</th>
            <th class="text-center" style="width: 5%;">Fecha Ingresado:</th>
            <th class="text-center" style="width: 1%;">Accion:</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $fbook = find_books($useradd);
          foreach ($fbook as $fb):?>
          <tr>
            <td class="text-center"> <?php echo count_id($fb);?></td>
            <td class="text-center">
              <?php 
                if(remove_junk($fb['act_name']) === 'Nacimiento')
                  echo'<span style="background-color: #699EC6;" class="label label-danger">Nacimiento</span>';
                elseif(remove_junk($fb['act_name']) === 'Defunción')
                  echo'<span style="background-color: #8C7DC8;" class="label label-danger">Defunción</span>';
                elseif(remove_junk($fb['act_name']) === 'Matrimonio')
                  echo'<span style="background-color: #E58F3C;" class="label label-danger">Matrimonio</span>';
                elseif(remove_junk($fb['act_name']) === 'Divorcio')
                  echo'<span class="label label-danger">Divorcio</span>';
                elseif(remove_junk($fb['act_name']) <> 'Matrimonio')
                  echo remove_junk($fb['act_name']);
              ?>
            </td>      
            <td class="text-center"> <?php echo remove_junk($fb['no_book']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fb['name']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fb['ofi_book']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fb['year_book']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fb['ran1_act_book']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fb['ran2_act_book']); ?></td>
            <td class="text-center"> <?php echo remove_junk($fb['us_add']); ?></td>
            <td class="text-center"> <?php echo read_date($fb['first_mov']); ?></td>
            <td class="text-center"> 
                <a href="#?id=<?php echo (int)$fb['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
                <img class="img-minbot" src=".\libs\css\img\W\magni.png">
                </a>
                <a href="#?id=<?php echo (int)$fb['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                <img class="img-minbot" src=".\libs\css\img\W\edit.png">
                </a>
            </td> 
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
