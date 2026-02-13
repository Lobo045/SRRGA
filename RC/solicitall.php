<?php
  $page_title = 'Solicitudes';
  require_once('includes/load.php');
  // page_require_level(9);
  $user = current_user();
  $urank = remove_junk(ucfirst($user['user_level']));
  $solactplus = join_act_tablesolplus();
  $fecha = date('j-m-Y');
  $menosdosdias = strtotime ( '-2 day' , strtotime ( $fecha ) ) ;
  $menosdosdias = date ( 'j-m-Y' , $menosdosdias );
  $mascincodias = strtotime ( '-5 day' , strtotime ( $fecha ) ) ;
  $mascincodias = date ( 'j-m-Y' , $mascincodias );
?>

<?php 
  // if ($urank === '5')
  // redirect('home.php',false);
  // elseif ($urank === '4')
  // echo'';
  // elseif ($urank === '3')
  // echo'';
  // elseif ($urank === '2')
  // echo'';
  // elseif ($urank === '1')
  // echo'';
  // else
  // redirect('home.php',false);
?>

<?php include_once('layouts/header.php'); ?>
  <div class="row">
     <div class="col-md-12">
       <?php echo display_msg($msg); ?>
     </div>


<!--X-->

<div  class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
        <strong>
            <img class="img-tittle" src=".\libs\css\img\B\note.png">
            <span>Todas las Solicitudes</span>
          </strong>
         <div class="pull-right">
           <a href="add_solitip.php" class="btn btn-primary">Agragar una Solicitud</a>
         </div>
        </div>

<div class="panel-body">
<table class="table table-bordered table-striped">
	<thead>
		<tr>
      <th class="text-center"><span class="label label-success">Abierta</span></th>
      <th class="text-center"><span class="label label-info">Editado</span></th>
      <th class="text-center"><span class="label label-warning">En proceso</span></th>
      <th class="text-center"><span class="label label-danger">Error</span></th>
      <th class="text-center"><span class="label label-danger">Cerrado</span></th>
      <th class="text-center"><span class="label label-success">Solucionado</span></th>
		</tr>
	</thead>
	<tbody>
    <h4>Nota: Son todas las solicitudes del sistema, si hay solicitudes Abiertas, Editadas, En Proceso, Cerradas, Solucionadas van a aparecer en Seleccionar estado.</H4> </td>
    <td class="text-center"><p>Solicitudes nuevas agregadas para revision y atencion.</p></td>
    <td class="text-center"><p>Solicitudes Editadas por la persona que ingresa o solicita ya sea por un error al momento de llenar la solicitud.</p></td>
    <td class="text-center"><p>Solicitudes pendiente que por cualquier motivo no se puede avanzar ya que faltan datos u otro motivo.</p></td>
    <td class="text-center"><p>Solicitudes que presentan un error en los datos solicitados, no se encuentra o no coincide correctamente lo solicitado, este debe revisar por la persona que solicita para revisar los datos.</p></td>
    <td class="text-center"><p>Solicitudes duplicadas o que no se les hizo proceso alguno mas se revisaron los datos.</p></td>
    <td class="text-center"><p>Solicitudes que ya pasaron por los procesos solicitados y se encuentra solucionada.</p></td>     
  </tbody>
</table>
          
          
          <div class="col-md-12">
          <hr>
          <label>Seleccionar Estado</label>
		      <form method="get" action="<?php echo $_SERVER['PHP_SELF'];?>" class="form-inline">
			<select name="tb1" onchange="submit()" class="form-control">
				<option>Seleccionar</option>
				<?php
					$Continentqry   =   $db->query('SELECT DISTINCT s.name_tipo FROM act_process a
                                          LEFT JOIN status_sol s ON s.id = a.solu_act
                                          ORDER BY s.name_tipo ASC');
					while($crow = $Continentqry->fetch_assoc()) {
						echo "<option";
						if(isset($_REQUEST['tb1']) and $_REQUEST['tb1']==$crow['name_tipo']) echo ' selected="selected"';
						echo ">{$crow['name_tipo']}</option>\n";
					}
				?>
			</select>
		</form>
		<hr>
		<?php
		if(isset($_REQUEST['tb1'])) {
			$condition		=	"";
			if(isset($_GET['tb1']) and $_GET['tb1']!="")
			{
				$condition		.=	"a.active='1' AND s.name_tipo='".$_GET['tb1']."'";
			}
			
			//Main query
			$pages = new Paginator;
			$pages->default_ipp = 10;
			$sql_forms = $db->query("SELECT s.name_tipo,a.solu_act FROM act_process a LEFT JOIN status_sol s ON s.id = a.solu_act WHERE ".$condition."");
			$pages->items_total = $sql_forms->num_rows;
			$pages->mid_range = 9;
			$pages->paginate();	
			
			$result	=	$db->query(
          "SELECT a.id,t.act_name,a.nom_reg,a.apepat_reg,a.apemat_reg,a.fechnac_reg,a.no_act,a.lib_act,
          a.tom_act,a.foj_act,a.bis_act,a.fechreg_act,a.anreg_act,a.ofi_act,m.name,a.cert_act,a.curp_act,
          a.rep_act,a.solu_act,a.cad_act,s.name_tipo,a.active,a.urank,e.name_tip,p.prio_name,u.name AS 'usname',s.label_type AS 'label_status',p.label_type AS 'label_priority',
          l.name AS 'usate',a.fech_atend,a.first_mov,a.last_mov
          FROM act_process a
          LEFT JOIN municipality m ON m.id = a.mun_act
          LEFT JOIN tip_act t ON t.id = a.tip_act
          LEFT JOIN tip_enc e ON e.id = a.tip_enc
          LEFT JOIN users u ON u.id = a.us_add
          LEFT JOIN users l ON l.id = a.us_atend
          LEFT JOIN priority p ON p.id = a.prio_act
          LEFT JOIN status_sol s ON s.id = a.solu_act
          WHERE (".$condition.")
          ORDER BY a.last_mov DESC ".$pages->limit."
          ");
		}
		?>
		
        <div>
          <div>
            <?php if($pages->items_total > 0) { ?>
              <?php echo $pages->display_pages();?>
              <?php echo $pages->display_items_per_page();?>
              <?php echo $pages->display_jump_menu(); ?>
            <?php }?>
          </div>
        </div>
		
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
        <th class="text-center">#</th>
                <th class="text-center">Numero Solicitud:</th>
                <th class="text-center">Origen:</th>
                <th class="text-center">Tipo de Acta:</th>
                <th class="text-center">Acciones:</th>
                <th class="text-center">Nombre:</th>
                <th class="text-center">Fecha de Nacimiento:</th>
                <th class="text-center">Estado:</th>
                <th class="text-center">Cadena:</th>
                <th class="text-center">Ingreso:</th>
                <th class="text-center">Ingreso:</th>
                <th class="text-center">Prioridad:</th>
                <th class="text-center">Atendido:</th>
                <th class="text-center">Atendido:</th>
				</tr>
			</thead>
			<tbody>
				<?php 
				if($pages->items_total>0){
					$n  =   1;
					while($val  =   $result->fetch_assoc()){ 
				?>
				<tr>
          <td class="text-center"> <?php echo count_id();?></td>
                <td class="text-center"> <?php echo remove_junk($val['id']); ?></td>
                <td class="text-center"> 
                <?php 
                if (remove_junk($val['name_tip']) === 'Relaciones Exteriores')
                echo'<span class="label label-danger">Rel Exteriores</span>';
                elseif (remove_junk($val['name_tip']) <> 'Otros')
                echo remove_junk($val['name_tip']);
                ?></td>
                <td class="text-center"> <?php echo remove_junk($val['act_name']); ?></td>
                <td class="text-center">

<div class="btn-group">
  <a href="report_solENVIMP.php?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs" target="_blank" title="Imprimir" data-toggle="tooltip">
    <img class="img-minbot" src=".\libs\css\img\W\printer.png">
  </a>
  <a href="view_solicitud?id=<?php echo (int)$val['id'];?>" class="btn btn-info btn-xs"  title="Ver" data-toggle="tooltip">
  <img class="img-minbot" src=".\libs\css\img\W\magni.png">
  </a> 

</div>
</td>
                <td class="text-center"> <?php echo remove_junk($val['nom_reg']); ?> <?php echo remove_junk($val['apepat_reg']); ?> <?php echo remove_junk($val['apemat_reg']); ?></td>
                <td class="text-center"> <?php echo read_dateofftime($val['fechnac_reg']); ?></td>
                
                <td class="text-center"><span class="label <?php echo remove_junk($val['label_status']); ?>"><?php echo remove_junk($val['name_tipo']); ?></span></td>
                <td class="text-center">
                <?php if (remove_junk($val['cad_act']) === '')
                        echo'<p>00000000000000000000</p>';
                        else
                        echo remove_junk($val['cad_act']);?></td>

                <td class="text-center"> <?php echo read_date($val['first_mov']); ?></td>
                <td class="text-center"> <?php echo remove_junk($val['usname']); ?></td>
                <td class="text-center"><span class="label <?php echo remove_junk($val['label_priority']); ?>"><?php echo remove_junk($val['prio_name']); ?></span></td> 
                <td class="text-center"> <?php echo read_date($val['fech_atend']); ?></td>
                <td class="text-center"> <?php echo remove_junk($val['usate']); ?></td>
				</tr>
				<?php 
					}
				}else{?>
				<tr>
					<td colspan="50" align="center"><strong>No se Encuentran Registro(s)!</strong></td>
				</tr>
				<?php } ?>
			</tbody>
		</table> 

        </div>
      </div>
    </div>

<!--X-->



        </div>
      </div>
    </div>
  </div>
  <?php include_once('layouts/footer.php'); ?>
