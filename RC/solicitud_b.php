<script language="JavaScript" type="text/javascript" src=".\libs\css\ajax.js"></script>

<?php //Configuracion y Datos
//Configuracion de la Pagina
$page_title = 'Solicitudes';
require_once('includes/load.php');
include_once('layouts/header.php');
page_require_level(9);
//Configuracion de Datos Generales
  $user = current_user();
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $usfix = remove_junk(ucfirst($user['id']));
  $urank = remove_junk(ucfirst($user['user_level']));
  $area= remove_junk(ucfirst($user['user_dept']));
  $uarea = remove_junk(ucfirst($user['user_dept']));
  $uaenc2 = remove_junk(ucfirst($user['user_level']));
  $userid = remove_junk(ucfirst($user['id']));

//Configuracion de los Datos del Area de Sistemas
  $solact = join_act_table();
  $solactop = join_act_table1();
  $solactetc = join_act_table2();
  $solactsol = join_act_table3();
  $solactpen = join_act_table4();
  $capt = join_act_cap1('0','20','0');
  $fecha = date('Y-m-d');
  $fecha_1 = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));

//Configuracion de Datos del Area de Captura
  $captusare = join_act_capus($urank,$uarea,$userid); //Antes $capt
  $captpen = join_act_cap2($urank,$uarea,$userid);
  $captetc = join_act_cap3($urank,$uarea,$userid);
  $captsol = join_act_cap4($urank,$uarea,$userid);
//Configuracion de Datos del Area de Atencion al Usuario
  $solactgene = join_act_tablesolic1($uarea,$userid);
  $solactpengene = join_act_tablesolic2($uarea,$userid);
  $solacterrgene = join_act_tablesolic3($uarea,$userid);
  $solactsolgene = join_act_tablesolic4($uarea,$userid);
?>
<?php //Permisos
  //if ($uaenc === '5')
  //redirect('home.php',false);
  //elseif ($uaenc === '4')
  //echo'';
  //elseif ($uaenc === '6')
  //echo'';
  //elseif ($uaenc === '2')
  //echo'';
  //elseif ($uaenc === '1')
  //echo'';
  //else
  //redirect('home.php',false);
?>

<div class="panel-body"><!--Div Correcto -->
  <div class="row">
    <div class="col-md-12">
    <?php echo display_msg($msg); ?>
    </div>
  </div>
</div>

<?php //Funcion Solicitudes (Solucionadas) MANTENIMIENTO?>
<div class="col-md-12"><!--Div Correcto -->
    <div class="panel panel-default">
      <div class="panel-headingsolu clearfix">
        <strong>
        <img class="img-tittle" src=".\libs\css\img\B\note.png">
        <span>Solicitudes Solucionadas o Cerradas:</span>
        </strong>
        <div class="pull-right">
          <td style="width: 5%;">
          <a href="search" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\magni.png">Buscar Solicitud</a>
          <a href="solicitud" class="btn btn-primary"><img class="img-botton" src=".\libs\css\img\W\note.png">Solicitudes</a>
          </td>
        </div>
      </div>
      <?PHP //div panel body?>
      <div class="panel-body">
        <?php
        $condition		.=	"1"; 
        //Main query
        $pages = new Paginator;
        $pages->default_ipp = 10;
        $sql_forms = $box_rem = $db->query
        ("SELECT DISTINCT a.id
        FROM act_process a
        WHERE (a.solu_act IN ('4','5') AND a.active='".$condition."')
        ");
        $pages->items_total = $sql_forms->num_rows;
        $pages->mid_range = 9;
        $pages->paginate();
        $result	=	$db->query
        ("SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,g.name AS 'usasigmov',
        a.tom_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,a.assign_mov,a.us_add,p.label_type AS 'label_priority',s.label_type AS 'label_status',d.label_type AS 'label_acto',d.name_tip_act,
        a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',a.first_mov,a.last_mov,a.are_assign,h.name AS 'usatend',a.tip_det_act,a.us_assign
        FROM act_process a
        LEFT JOIN municipality m ON m.id = a.mun_act
        LEFT JOIN users u ON u.id = a.us_add
        LEFT JOIN users h ON h.id = a.us_atend
        LEFT JOIN users i ON i.id = a.us_assign
        LEFT JOIN tip_act t ON t.id = a.tip_act
        LEFT JOIN tip_enc e ON e.id = a.tip_enc
        LEFT JOIN tip_det_act d ON d.id = a.tip_det_act
        LEFT JOIN priority p ON p.id = a.prio_act
        LEFT JOIN status_sol s ON s.id = a.solu_act
        LEFT JOIN users g ON g.id = a.us_assign_mov
        WHERE (a.solu_act IN ('4','5') AND a.active='".$condition."')
        ORDER BY fech_atend DESC".$pages->limit."
        "); 
        ?>

        <div>
          <?php if($pages->items_total > 0) { ?>
          <?php echo $pages->display_pages();?>
          <?php echo $pages->display_items_per_page();?>
          <?php echo $pages->display_jump_menu(); ?>
          <?php }?>
        </div>

        <table class="table table-bordered table-striped">
          <thead>
          <tr>
          <th class="text-center">No:</th>
          <th class="text-center">Tipo:</th>
          <th class="text-center">Tipo de Acta:</th>
          <th class="text-center">Nombre:</th>
          <th class="text-center">Fecha de Nacimiento:</th>
          <th class="text-center">Ingreso:</th>
          <th class="text-center">Solicitante:</th>
          <th class="text-center">Estado:</th>
          <th class="text-center">Trasferido:</th>
          <th class="text-center">Usuario Asigno:</th>
          <th class="text-center">Usuario Atendio:</th>
          <th class="text-center">Acciones:</th>
          </tr>
          </thead>
          <tbody>
          <?php 
          if($pages->items_total>0){
          $n  =   1;
          while($val = $result->fetch_assoc()){ 
          ?>
          <tr>



          <td class="text-center"> <?php echo remove_junk($val['id']); ?></td>
      <td class="text-center"><span class="label <?php echo remove_junk($val['label_acto']); ?>"><?php echo remove_junk($val['name_tip_act']); ?></span></td>
      <td class="text-center">
      <?php 
      if(remove_junk($val['act_name']) === 'Nacimiento')
      echo'<span style="background-color: #699EC6;" class="label label-danger">Nacimiento</span>';
      elseif(remove_junk($val['act_name']) === 'Defunción')
      echo'<span style="background-color: #8C7DC8;" class="label label-danger">Defunción</span>';
      elseif(remove_junk($val['act_name']) === 'Matrimonio')
      echo'<span style="background-color: #E58F3C;" class="label label-danger">Matrimonio</span>';
      elseif(remove_junk($val['act_name']) === 'Divorcio')
      echo'<span class="label label-danger">Divorcio</span>';
      elseif(remove_junk($val['act_name']) <> 'Matrimonio')
      echo remove_junk($val['act_name']);
      ?>
      </td>
      <td class="text-center"><?php echo remove_junk($val['nom_reg']); ?> <?php echo remove_junk($val['apepat_reg']); ?> <?php echo remove_junk($val['apemat_reg']); ?></td>
      <td class="text-center"> <?php echo read_dateofftime($val['fechnac_reg']); ?></td>
      <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
      <td class="text-center"> <?php echo remove_junk($val['usname']); ?></td>
      <td class="text-center"><span class="label <?php echo remove_junk($val['label_status']); ?>"><?php echo remove_junk($val['name_tipo']); ?></span></td>
      <td class="text-center"> <?php echo read_date($val['assign_mov']); ?></td>
      <td class="text-center"> <?php echo remove_junk($val['usasigmov']); ?></td>
      <td class="text-center"> <?php echo remove_junk($val['usatend']); ?></td>
      <td class="text-center" <?php //Botones de Solicitudes Solucionadas ?>>
      <a href="report_solENVIMP.php?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
      <img class="img-minbot" src=".\libs\css\img\W\printer.png">
      </a>

      <?php if(remove_junk($val['solu_act']) === '4'):?>
      <a href="view_solicitud.php?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
      <img class="img-minbot" src=".\libs\css\img\W\magni.png">
      </a>
      <?php elseif(remove_junk($val['solu_act']) === '5'):?>
      <a href="view_solicitud.php?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"title="Ver" data-toggle="tooltip">
      <img class="img-minbot" src=".\libs\css\img\W\magni.png">
      </a>
      <?php endif;?>

      </td>


          </td>
          </tr>
          <?php 
          }
          }else{?>	
          <tr>
          <td colspan="13" align="center"><strong>No se encontraron Datos</strong></td>
          </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
      <?PHP //div panel body?>
    </div>
</div>

<?php include_once('layouts/footer.php'); ?>
