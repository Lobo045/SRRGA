<?php 
$page_title = 'Control de Oficios';
require_once('includes/load.php');
include_once('layouts/header.php');
//Configuracion de Datos Generales
  $user = current_user();
  $usfix = remove_junk(ucfirst($user['id']));
  $place = remove_junk(ucfirst($user['pla_us']));
  $select_type     = $_GET['select_type'];
  $process = 1;



  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $tableinfo  = get_keyFormat($place, $select_type, 1);
  $firstkey   = get_lowestkey($place, $select_type);



  $fecha = date('Y-m-d');
  $fecha_mod = date('Y-m-d H:i:s',strtotime($now.'-1 day,0 month,0 Year,0 hours,0 min'));
  $fecha_1 = date('Y-m-d', strtotime($fecha. '-1 day -0 month -0 Year'));
  $fecha_2 = date('Y-m-d', strtotime($fecha. '-2 day -0 month -0 Year'));
  $masdosdias = date('Y-m-d', strtotime($fecha. '-3 day -0 month -0 Year'));
  $mascincodias = date('Y-m-d', strtotime($fecha. '-7 day -0 month -0 Year'));
?>

<div class="panel-body">
    <!--Div Correcto -->
    <div class="row">
        <div class="col-md-12">
            <?php echo display_msg($msg); ?>
        </div>
    </div>
</div>


<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-format-neutral clearfix">
                <strong>
                    <span class="glyphicon-panel glyphicon-th-list"></span>
                    <span>Documentación ingresada <?php print_r()?></span>
                </strong>
                <div class="pull-right">
                    <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span
                            class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
                    <a href="10-control_reception_neo?select_type=<?php echo $select_type ?>"
                        class="btn btn-danger"><span class='glyphicon glyphicon-circle-arrow-left'></span>Regresar</a>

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
                        ("SELECT DISTINCT a.id FROM format_key a WHERE a.process = {$process} and a.select_type = {$select_type} and a.pla_ent = {$place}");
                        $pages->items_total = $sql_forms->num_rows;
                        $pages->mid_range = 9;
                        $pages->paginate();
                        $result	=	$db->query
                        ("SELECT a.id, a.id_fo_pro, a.ofi_ent, a.mun_ent, a.pla_ent, a.restantes, a.process, a.select_type, a.last_move,
                          f.ra1_entr, f.ra2_entr, f.format_delive
                          FROM format_key a
                          LEFT JOIN rc_format_delivery f ON a.id_fo_pro = f.id
                          WHERE a.process = {$process} and a.select_type = {$select_type} and a.pla_ent = {$place}
                          ORDER BY a.id ASC".$pages->limit."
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
                            <th class="text-center" style="width: 1%;">#</th>
                            <th class="text-center" style="width: 10%;">Id de entrega:</th>
                            <th class="text-center" style="width: 20%;">Restantes:</th>
                            <th class="text-center" style="width: 20%;">Entregados:</th>
                            <th class="text-center" style="width: 5%;">Numero de inicio:</th>
                            <th class="text-center" style="width: 5%;">Numero Final:</th>
                            <th class="text-center" style="width: 20%;">Fecha de Ingreso :</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php if($pages->items_total>0){ $n = 1; while($val = $result->fetch_assoc()){?>
                        <tr>
                            <td class="text-center"> <?php echo remove_junk($val['id'])?></td>
                            <?php //<td class="text-center">  <span class="label <x?php $typedoc = find_t_doc_ø($inhum['file_type_doc']); foreach ($typedoc as $tdoc): echo remove_junk($tdoc['label_type']); ?x>"><x?php echo remove_junk($tdoc['name_tipo']); endforeach;?x></span></td>  ?>
                            <td class="text-center"> <?php print_r($val['id_fo_pro']); ?></td>
                            <td class="text-center"> <?php echo remove_junk($val['restantes']); ?></td>
                            <td class="text-center"> <?php echo remove_junk($val['format_delive']); ?></td>
                            <td class="text-center"> <?php echo remove_junk($val['ra1_entr']); ?></td>
                            <td class="text-center"> <?php echo remove_junk($val['ra2_entr']); ?></td>
                            <td class="text-center"> <?php echo remove_junk($val['last_move']); ?></td>
  

                        </tr>
                        <?php }} else{?>
                        <tr>
                            <td colspan="13" align="center"><strong>No se encontraron Datos</strong></td>
                        </tr>
                        <?php }?>
                    </tbody>
                </table>
            </div>
            <?PHP //div panel body?>
        </div>
    </div>
</div>



<?php include_once('layouts/footer.php'); ?>