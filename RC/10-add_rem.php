<?php
  defined('SITE_ROOT');
  $page_title = 'Registro de Lotes';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(9);
  $user               = current_user();
  $all_categories     = find_all('categories');
  $all_place          = find_ofi_place_active('places');
  $all_form           = find_allactive('rc_alm_form');
  $all_pact           = find_allactivedesc('priority');
  $all_munact         = find_allactive('municipality');
  $all_user           = find_all_ofi_active('users');
  $useradd            = $_SESSION["user_id"];
  $urank              = remove_junk(ucfirst($user['user_level']));
  $area               = remove_junk(ucfirst($user['user_dept']));
  $encus              = remove_junk(ucfirst($user['user_enc']));
  $uaenc              = remove_junk(ucfirst($user['user_enc']));
  $all_format         = find_allactive('rc_alm_form');
  $view_form_1        = view_form_all(0);
  $select             = $_GET['select'];
  $format_inf         = format_detail((int)$_GET['select']); //Muestra Tipo de Formato
  $format_inf_incert  = format_detail_incert((int)$_GET['select']); //Muestra Tipo de Formato
  $format_panel       = remove_junk($format_inf['panel_type']);
  $view_rem_select    = consult_rem_alm((int)$_GET['select']);
?>

<?php
  $rem_alm    = remove_junk($db->escape($_POST['rem-alm']));
  $ord_alm    = remove_junk($db->escape($_POST['ord-alm']));
  $rang1_alm  = remove_junk($db->escape($_POST['ra1-alm']));
  $rang2_alm  = remove_junk($db->escape($_POST['ra2-alm']));
  $boxt_alm   = remove_junk($db->escape($_POST['boxt-alm']));
  $form_alm   = remove_junk($format_inf_incert['id']);
  $form_fix   = remove_junk($format_inf_incert['id']);
  $det_alm    = remove_junk($db->escape($_POST['det-alm']));
  $data_form  = format_inf($form_fix);
  //Comprueba la Cantidad de formatos de formato
  $sec_f_5  = secure_form_ar_5($form_fix);
  foreach ($sec_f_5 as $sf5):
  $cant_form   = remove_junk($sf5['format_cant']);
  endforeach;
  $cant_form_rem =($cant_form * $boxt_alm);
  $secure_rang_1  = remove_junk($db->escape($_POST['ra1-alm']));
  $secure_rang_2  = remove_junk($db->escape($_POST['ra2-alm']));
  $sec_alm_5_a   = secure_alm_5_ar_a($secure_rang_1,$secure_rang_2,$cant_form,$form_fix);
  foreach ($sec_alm_5_a as $sa5_a):
  $sec_a_5_a = remove_junk($sa5_a['id']); 
  endforeach;
  $sec_alm_5_b   = secure_alm_5_ar_b($secure_rang_1,$secure_rang_2,$cant,$form_fix);
  foreach ($sec_alm_5_b as $sa5_b):
  $sec_a_5_b = remove_junk($sa5_b['id']); 
  endforeach;
  $secure_rang_tot = (($secure_rang_1-1) + $cant_form_rem); //Indicador de Rango de Formato por Caja
?>

<?php foreach ($data_form as $dform): //Indicacion?>
  <?php 
    $d_form   = remove_junk($dform['format_cant']);
    $t_form   = ($boxt_alm * $d_form);
  ?>
<?php endforeach; ?>

<?php
  if(isset($_POST['10-add_rem?select='.$select.''])){
  $req_fields = array('ord-alm','ra1-alm','ra2-alm');
  validate_fields($req_fields);
  
  if(empty($errors)){
    $format_cant = $find_format_one;
    $a_ofi    =  $data_ofi;
    $a_mun    =  $data_mun;
    $date     = make_date();
    $mounth   = date('m');
    $year     = date('Y');
    $usasign  = $useradd;
    $ussoli   = $useradd;
    //Identifica si el Rango 1 ya esta Ingresado (Buscado en Rango pror la cantidad de cajas)
    if ($sec_a_5_a > 0) //IF A
    {
      $session->msg('d','El folio 1: '.$rang1_alm.' en el rango ya esta ingresado en el Lote');
      redirect('10-control_rem', false);
    } 
    else{
      if ($sec_a_5_b > 0){
        $session->msg('d','El folio 2: '.$rang2_alm.' en el rango ya esta ingresado en el Lote');
        redirect('10-control_rem', false);
      }
      if ($rang2_alm <> $secure_rang_tot){
        $tot_form = ($rang1_alm - $rang2_alm)-1;
        $session->msg('d','Favor de revisar, El rango de folio no coincide con la cantidad de cajas, Rango Inicial Ingresado= '.$rang1_alm.', Rango Final Ingresado= '.$rang2_alm.', Total: '.$tot_form.'.');
        redirect('10-control_rem', false);
    }
    }//IF A
    $query    = "INSERT INTO rc_alm_rem (";
    $query    .=" ord_alm,box_tot,format_alm,format_cant,format_one_box,ra1_alm,ra2_alm,us_delivery,descrip_alm,pla_alm,mounth_alm,year_alm,ofi_alm,mun_alm,us_add,first_mov,urank,us_are,us_enc,us_soli,solu_alm";
    $query    .=") VALUES (";
    $query    .="'{$ord_alm}','{$boxt_alm}','{$form_alm}','{$t_form}','{$d_form}','{$rang1_alm}','{$rang2_alm}','114','{$det_alm}','56','{$mounth}','{$year}','0','39','{$useradd}','{$date}','{$urank}','{$area}','{$encus}','{$ussoli}','1'";
    $query    .=")";  
    if($db->query($query)){
    //$berry2 = log_sol('Digitalizacion',$a_nom,$a_appat,$a_apmat,$a_fechnac,$a_fechreg,$date,$useradd);
    $session->msg('s',"Registro Agregado Correctamente");
    redirect('10-control_rem?RC=Incompleto', false);
    } else {
    $session->msg('d',' Lo siento, Registro falló.');
    redirect('10-control_rem', false);
    }
    } else{
    $session->msg("d", $errors);
    redirect('10-control_rem',false);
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
</div>

<?php if(empty($select)): //Si tiene datos, Mostrar, Botones?>
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-headingop clearfix">
        <strong>
        <span class="glyphicon-panel glyphicon-hand-down"></span>
        <span>Seleccionar Formato a Ingresar la Remesa</span>
        </strong>
        <div id="botton-right">
          <a href="10-data_formatos?select=1" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-file"></span><span>Editar Cantidad de Formatos</span></a>
          <a href="10-control_rem" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar a Control</a>
        </div>
      </div>
      <div class="panel-body">
        <table class="table">
        <td class="text-center">
        <?php foreach ($view_form_1 as $vform):?>
        <a href="10-add_rem?select=<?php echo (int)$vform['id'];?>" class="btn <?php echo $vform['btn_type'];?>"><span class="glyphicon-btn-xl glyphicon-file"></span>Ingresar Remesa <?php echo remove_junk($vform['format_name']);?></a>
        <?php endforeach; ?>
        </td>
        </table>
      </div>
    </div>
  </div>
<?php endif;?>

<?php if(isset($select)): //Si tiene datos, Mostrar?>
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="<?php echo $format_panel;?> clearfix">
        <?php if($select === '1'): //Formato Unico?>
          <strong><span class="glyphicon-panel glyphicon-file"></span><span>Ingreso Remesa para <?php echo $format_inf['format_name'];?></span></strong>
        <?php endif;?>

        <?php if($select === '2'): //Formato Unico Homologado?>
          <strong><span class="glyphicon-panel glyphicon-file"></span><span>Ingreso Remesa para <?php echo $format_inf['format_name'];?></span></strong>
        <?php endif;?>

        <?php if($select === '3'): //Formato Orden Inhumacion?>
          <strong><span class="glyphicon-panel glyphicon-file"></span><span>Ingreso Remesa para <?php echo $format_inf['format_name'];?></span></strong>
        <?php endif;?>

        <?php if($select === '4'): //Formato Entrega de Matrimonio?>
          <strong><span class="glyphicon-panel glyphicon-file"></span><span>Ingreso Remesa para <?php echo $format_inf['format_name'];?></span></strong>
        <?php endif;?>

        <?php if($select === '5'): //Formato Entrega de Divorcio?>
          <strong><span class="glyphicon-panel glyphicon-file"></span><span>Ingreso Remesa para <?php echo $format_inf['format_name'];?></span></strong>
        <?php endif;?>

        <?php if($select > '5'): //Formato ?>
          <strong><span class="glyphicon-panel glyphicon-file"></span><span>Ingreso Remesa para <?php echo $format_inf['format_name'];?></span></strong>
        <?php endif;?>
      </div>
      <form method="post" action="10-add_rem?select=<?php echo $select;?>" id="GeneForm" class="clearfix">
        <table class="table">
          <tr>
          <th class="text-center">Registro de orden recibida para el ingreso de cajas.</th>
          </tr>
        </table>
        <table class="table">
          <tr>
            <td class="text-center" style="width: 30%;">
            <label for="ord-alm">Numero de Orden: (5)</div></label>
            <input type="text" class="text-center form-number" id="order-X" name="ord-alm" minlength="4" maxlength="10" placeholder="Codigo de la Orden" required>
            </td>

            <td class="text-center" style="width: 10%;">
            <div id="xresult-order"></div>
            </td>
            <td class="text-center" style="width: 30%;">
            <label for="boxt-alm" class="control-label">Cantidad de Cajas en Total:</label>
            <input type="text" class="text-center form-control form-number-1" name="boxt-alm" placeholder="Cantidad de Cajas" required>
            </td>
          </tr>
        </table>
        <table class="table">
          <thead>
          </thead>
          <tbody>
            <?php if($select === '1'): //Formato Unico?>
              <table class="table">
              <tr>
              <th class="text-center" style="width: 20%;">
                <label for="control-label" class="control-label">Rango folios para entrega:</label>
              </th>
              </tr>
              </table>
              <table>
              <thead>
              <tr>
              <th class="text-center" style="width: 20%;"></th>
              <th class="text-center" style="width: 20%;"></th>
              <th class="text-center" style="width: 1%;"></th>
              <th class="text-center" style="width: 20%;"></th>
              <th class="text-center" style="width: 20%;"></th>
              <tr>
              </thead>
              <tbody>
              <td class="text-center">
              <input type="text" class="text-center form-control form-number-2" id="ran1" name="ra1-alm" placeholder="Inicio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
              </td>
              <td class="text-center" style="width: 5%;">
              <div id="xresult-ran1"></div>
              </td>
              <td class="text-center" style="width: 1%;"><b>a</b></td>
              <td class="text-center" style="width: 10%;">
              <input type="text" class="text-center form-control form-number-3" id="ran2" name="ra2-alm" placeholder="Final" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
              </td>
              <td class="text-center" style="width: 5%;">
              <div id="xresult-ran2"></div>
              </td>
              </table>
              </td>
              </tr>
              </tbody>
              </table>
            <?php endif;?>
            <?php if($select <> '1'): //Formato Unico Homologado u otro?>
              <table class="table">
              <tr>
              <th class="text-center" style="width: 20%;">
              <label for="control-label" class="control-label">Rango folios para entrega:</label>
              </th>
              </tr>
              </table>
              <table>
              <thead>
              <tr>
              <th class="text-center" style="width: 20%;"></th>
              <th class="text-center" style="width: 20%;"></th>
              <th class="text-center" style="width: 1%;"></th>
              <th class="text-center" style="width: 20%;"></th>
              <th class="text-center" style="width: 20%;"></th>
              <tr>
              </thead>
              <tbody>
              <td class="text-center">
              <input type="text" class="text-center form-control form-number-2" id="ran1_<?php echo $select;?>" name="ra1-alm" placeholder="Inicio" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
              </td>
              <td class="text-center" style="width: 5%;">
              <div id="result-ran1_<?php echo $select;?>"></div>
              </td>
              <td class="text-center" style="width: 1%;"><b>a</b></td>
              <td class="text-center" style="width: 10%;">
              <input  type="text" class="text-center form-control form-number-3" id="ran2_<?php echo $select;?>" name="ra2-alm" minlength="<?php echo $format_inf['format_min'];?>" maxlength="<?php echo $format_inf['format_max'];?>" required>
              </td>
              <td class="text-center" style="width: 5%;">
              <div id="xresult-ran2_<?php echo $select;?>"></div>
              </td>
              </table>
              </td>
              </tr>
              </tbody>
              </table>
            <?php endif;?>
          </tbody>
        </table>
        <table class="table">
          <tr>
          <th class="text-center" style="width: 2%;">Detalle del lote. (Opcional)</th>
          </tr>
          <tr>
          <td>
          <p>Maximo: 300 Caracteres:<span id="counted"></span></p>
          <textarea onkeyup="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" onfocus="wordcounter(this); document.getElementById(&#39;instructions&#39;).style.display=&#39;none&#39;" name="det-alm" placeholder="Escriba los detalles del lote." rows="3" cols="130" maxlength="300"></textarea>
          </td>
          </tr>
        </table>
        <table class="table">
        <tr>
          <td class="text-center" style="width: 40%;">
          </td>
          <td class="text-center" style="width: 5%;">
          <a class="btn btn-danger" href="10-add_rem"><span class="glyphicon-btn-xl glyphicon-remove"></span>Cancelar</a>
          </td>
          <td class="text-center" style="width: 5%;">
          <button class="btn btn-accept" type="submit" name="10-add_rem?select=<?php echo $select;?>"><span class="glyphicon-btn-xl glyphicon-ok"></span>Ingresar</button>
          </td>
        </tr>
        </Table>
      </form>
    </div>
  </div>
<?php endif;?>

<?php if(isset($select)): //Si tiene datos, Mostrar?>
  <div class="col-md-12">
    <div class="panel panel-default">
        <div class="panel-heading">
          <strong><span class="glyphicon-panel glyphicon-duplicate"></span><span>10 Ultimos Agregados</span></strong>
        </div>
        <table class="table table-bordered table-striped">
			<thead>
				<tr>
          <th class="text-center" style="width: 1%;">#</th>
          <th class="text-center" style="width: 5%;">Orden:</th>
          <th class="text-center" style="width: 5%;">Tipo de Formato:</th>
          <th class="text-center" style="width: 5%;">Cantidad de F. por Caja:</th>
          <th class="text-center" style="width: 10%;">Rango:</th>
          <th class="text-center" style="width: 5%;">Cajas en Registradas:</th>
          <th class="text-center" style="width: 5%;">Cantidad de Formatos:</th>
          <th class="text-center" style="width: 5%;">Estado de Ingreso:</th>
          <th class="text-center" style="width: 5%;">Cajas Ingresadas:</th>
          <th class="text-center" style="width: 5%;">Ingreso:</th>
          <th class="text-center" style="width: 5%;">Ingreso:</th>
          <th class="text-center" style="width: 5%;">Editado:</th>
          <th class="text-center" style="width: 5%;">Acciones:</th>
				</tr>
			</thead>
			<tbody>
        <?php foreach ($view_rem_select as $val):?>
        <tr>
          <td><?php echo $n++; ?></td>
          <td class="text-center"> <?php echo remove_junk($val['ord_alm']); ?></td>
          <td class="text-center">
            <span class="label" style="background-color:<?php echo remove_junk($val['color_type'])?>;"><?php echo remove_junk($val['tformat'])?></span>
          </td>
          <td class="text-center"> <?php echo remove_junk($val['format_one_box']); ?></td>
          <td class="text-center"> <?php echo remove_junk($val['ra1_alm']); ?> - <?php echo remove_junk($val['ra2_alm']); ?></td>
          <td class="text-center"> <?php echo remove_junk($val['box_tot']); ?></td>
          <td class="text-center"> <?php echo remove_junk($val['format_cant']); ?></td>
          <?php $contbox = count_box_alm($val['id']); ?>
          <?php foreach ($contbox as $cont):?>
          <td class="text-center"> 
            <?php 
              if (remove_junk($val['box_tot']) === remove_junk($cont['COUNT(*)']))
                echo'<span class="label label-success">Completo</span>';
              elseif (remove_junk($val['box_tot']) < remove_junk($cont['COUNT(*)']))
                echo '<span class="label label-warning">Cajas Extra</span>';
              elseif (remove_junk($val['box_tot']) <> remove_junk($cont['COUNT(*)']))
                echo '<span class="label label-danger">Incompleto</span>';
            ?>
          </td>
          <td class="text-center"> <?php echo remove_junk($cont['COUNT(*)']); ?></td>
          <?php endforeach; ?>
          <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
          <td class="text-center"> <?php echo remove_junk($val['usname']); ?></td>  
          <td class="text-center"> <?php echo remove_junk($val['usmod']); ?></td>           
          <td class="text-center">

          <?php if($val['solu_alm'] === '1'):?>
            <?php //if($cont['COUNT(*)'] <= '1'):?>
            <a href="10-edit_rem?id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-pencil"></span>
            </a>

            <a href="10-control_box.php?remesa=<?php echo (int)$val['id'];?>" class="btn btn-accept btn-xs"  title="Agregar Cajas" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-plus-sign"></span>
          </a>
            <?php //endif;?>
          <?php endif;?>

          <?php if($val['solu_alm'] === '2'):?>
            <a href="10-control_box.php?remesa=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver Lote" data-toggle="tooltip">
            <span class="glyphicon-btn-s glyphicon-search"></span>
          </a>
            <?php endif;?>
          </td>
        </tr>
        <?php endforeach; ?>
			</tbody>
		</table> 
    </div>
  </div>
<?php endif;?>

<div class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-heading">
    <strong><span class="glyphicon-panel glyphicon-duplicate"></span><span>Tipo de Formatos</span></strong>
    <div id="botton-right">
          <a href="10-data_formatos?select=1" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-file"></span><span>Editar Cantidad en Formatos</span></a>
        </div>
    </div>
    <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th class="text-center" style="width: 1%;">#</th>
        <th class="text-center" style="width: 5%;">Nombre de Formato:</th>
        <th class="text-center" style="width: 5%;">Cantidad:</th>
        <th class="text-center" style="width: 20%;">Descripcion:</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($all_format as $form):?>
      <tr>
        <td class="text-center"> <?php echo count_id();?></td>
        <td class="text-center"> <?php echo remove_junk($form['format_name']); ?></td>
        <td class="text-center"> <?php echo remove_junk($form['format_cant']); ?></td>
        <td class="text-center"> <?php echo remove_junk($form['format_desc']); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
    </table>
  </div>
</div>
  
<?php include_once('layouts/footer.php'); ?>
