<?php
  $page_title = 'Finalizados';
  require_once('includes/load.php');
  use PhpOffice\PhpSpreadsheet\Spreadsheet;
  use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
  use PhpOffice\PhpSpreadsheet\Cell\DataType;
  use PhpOffice\PhpSpreadsheet\Style\Alignment;
  use PhpOffice\PhpSpreadsheet\Style\Border;
  use PhpOffice\PhpSpreadsheet\Style\Fill;
  use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

  $user = current_user();
  // $place = remove_junk(ucfirst($user['pla_us']));
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));

  $start = $_GET['start_date'];
  $end = $_GET['end_date'];
  $select_type = $_GET['select_type'];
  $mun = $_GET['data30'];
  $place = $_GET['data19'];
  $help = $_GET['help'];

  if (isset($_GET['del'])) {
      $did = intval($_GET['del']);
      $row = find_by_sql("SELECT fo_homo, select_type, lugar FROM formato_almacen WHERE id = {$did} LIMIT 1");
      if (!empty($row)) {
          log_admin_delete('formato_almacen', $did, "Folio {$row[0]['fo_homo']}, tipo {$row[0]['select_type']}, lugar {$row[0]['lugar']}", $user['id']);
      }
      $db->query("DELETE FROM formato_almacen WHERE id = {$did}");
      $session->msg('s', 'Folio eliminado.');
      redirect('10-admin_control_total?select_type='.(int)$select_type.'&data30='.(int)$mun.'&data19='.(int)$place.'&start_date='.$start.'&end_date='.$end.'&help=1', false);
  }

  if (isset($_GET['del_rem'])) {
      $did = intval($_GET['del_rem']);
      $row = find_by_sql("SELECT id_fo_pro, restantes FROM format_key WHERE id = {$did} LIMIT 1");
      if (!empty($row)) {
          log_admin_delete('format_key', $did, "Remesa id_fo_pro {$row[0]['id_fo_pro']}, restantes {$row[0]['restantes']}", $user['id']);
      }
      $db->query("DELETE FROM format_key WHERE id = {$did}");
      $session->msg('s', 'Remesa eliminada.');
      redirect('10-admin_control_total?select_type='.(int)$select_type.'&data30='.(int)$mun.'&data19='.(int)$place.'&start_date='.$start.'&end_date='.$end.'&help=3', false);
  }

  if (isset($_GET['del_pago'])) {
      $did = intval($_GET['del_pago']);
      $row = find_by_sql("SELECT select_type, fecha_inicio, fecha_final FROM cierre_formato WHERE id = {$did} LIMIT 1");
      if (!empty($row)) {
          log_admin_delete('cierre_formato', $did, "Cierre tipo {$row[0]['select_type']}, {$row[0]['fecha_inicio']} a {$row[0]['fecha_final']}", $user['id']);
      }
      $db->query("DELETE FROM cierre_formato WHERE id = {$did}");
      $session->msg('s', 'Registro de pago eliminado.');
      redirect('10-admin_control_total?select_type='.(int)$select_type.'&data30='.(int)$mun.'&data19='.(int)$place.'&start_date='.$start.'&end_date='.$end.'&help=4', false);
  }

  if (isset($_GET['bulk_del']) && in_array($_GET['bulk_del'], ['1', '2'])
      && (int)$place > 0 && in_array($select_type, ['1', '2', '3']) && $start !== '' && $end !== '') {
      $bulkHelp = $_GET['bulk_del'];
      if ($bulkHelp === '1') {
          $bulkRows = find_by_sql("SELECT id, fo_homo, select_type, lugar FROM formato_almacen WHERE lugar = ".(int)$place." AND select_type = ".(int)$select_type." AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'");
      } else {
          $bulkRows = find_by_sql("SELECT id, fo_homo, select_type, lugar FROM formato_almacen WHERE lugar = ".(int)$place." AND select_type = ".(int)$select_type." AND fo_homo BETWEEN '{$start}' AND '{$end}'");
      }
      foreach ($bulkRows as $bulkRow) {
          log_admin_delete('formato_almacen', $bulkRow['id'], "Folio {$bulkRow['fo_homo']}, tipo {$bulkRow['select_type']}, lugar {$bulkRow['lugar']} (borrado masivo)", $user['id']);
      }
      if ($bulkHelp === '1') {
          $db->query("DELETE FROM formato_almacen WHERE lugar = ".(int)$place." AND select_type = ".(int)$select_type." AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'");
      } else {
          $db->query("DELETE FROM formato_almacen WHERE lugar = ".(int)$place." AND select_type = ".(int)$select_type." AND fo_homo BETWEEN '{$start}' AND '{$end}'");
      }
      $session->msg('s', 'Folios eliminados.');
      redirect('10-admin_control_total?select_type='.(int)$select_type.'&data30='.(int)$mun.'&data19='.(int)$place.'&start_date='.$start.'&end_date='.$end.'&help='.$bulkHelp, false);
  }

  $totalDocName = get_name_doc();
  $nombre_doc = $totalDocName;

  $totalDocNameAnot = get_name_doc_anot($place);
  $totalDocNameAnotById = [];
  foreach ($totalDocNameAnot as $docAnot) {
    $totalDocNameAnotById[$docAnot['id']] = $docAnot;
  }

  $municipios = lookup_municipios();
  $places = lookup_places();

  $formatoUnico= ["","FORMATO ÚNICO PAGADO", "FORMATO ÚNICO CANCELADO",  "FORMATO ÚNICO EXENTO", "","", "","", "","", "","FORMATO ÚNICO EXENTO", "","", "","", "","", "",];
  $mes_esp = ["","enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"];
    $tipos_formatos = ["","Formato Unico","Formato Homologado","Anotaciones Marginales"];

?>

<?php
require_once('includes/export/doc_ver_excel.php');
require_once('includes/export/doc_ver_excel_final.php');
?>

<script>
function setMunicipios() {
    const state = document.getElementById('state');
    const select = document.getElementById('municipio');

    select.disabled = false;
    select.innerHTML = "";

    // Optionally add a default option
    const defaultOption = document.createElement("option");
    defaultOption.value = "";
    defaultOption.textContent = "Selecionar un Registro";
    select.appendChild(defaultOption);

    // Get the list from PHP
    let listMun = <?php echo json_encode($places); ?>;
    console.log(listMun);

    // Filter based on selected state
    let filtered = listMun.filter(item => item.pla_mun_id == state.value);

    // Add filtered options
    <?php if($place != NULL): ?>
    filtered.forEach(item => {
        const option = document.createElement("option");
        option.value = item.id;
        option.textContent = item.place;

        if (item.id == <?php echo $place ?>) {
            option.selected = true;
        } else {
            option.selected = false;
        }
        select.appendChild(option);
    });
    <?php else: ?>
    filtered.forEach(item => {
        const option = document.createElement("option");
        option.value = item.id;
        option.textContent = item.place;
        select.appendChild(option);
    });
    <?php endif ?>
}

function setMuni() {
    const select = document.getElementById('municipio');
    console.log(select.value);
}
</script>

<?php include_once('layouts/header.php'); ?>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-headingsolu clearfix">
                <strong>
                    <span class="glyphicon-panel glyphicon-level-up"></span>
                    <span>Busqueda de Oficialia</span>
                </strong>
                <div class="pull-right">
                    <a href="10-admin_menu" class="btn btn-danger"><span
                            class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                    <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span
                            class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
                </div>
            </div>
            <div class="mb-3">
            <?php if($help === '1'):?>

                <table class="table">
                    <tr>
                        <th class="text-center" style="width: 100%;">Info a Buscar:</th>
                    </tr>
                </table>
                <table class="table">

                    <form id="rangeFormAdmin" class="form-inline text-center">
                        <input type="hidden" name="help" value="<?php echo remove_junk($help); ?>">
                        <td class="text-center" style="width: 10%;">
                            <label for="select_type" class="control-label">Formato:</label>
                            <select name="select_type" type="number" class="form-control"
                                placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
                                <option value="">[Seleccionar Formato]</option>
                                <?php if($select_type == '1'): ?>
                                <option value="1" selected>Formato Unico</option>
                                <option value="2">Formato Homologado</option>
                                <option value="3">Anotaciones Marginales</option>

                                <?php elseif($select_type == '2'):?>
                                <option value="1">Formato Unico</option>
                                <option value="2" selected>Formato Homologado</option>
                                <option value="3">Anotaciones Marginales</option>
                                <?php elseif($select_type == '3'):?>
                                <option value="1">Formato Unico</option>
                                <option value="2">Formato Homologado</option>
                                <option value="3" selected>Anotaciones Marginales</option>

                                <?php else:?>
                                <option value="1">Formato Unico</option>
                                <option value="2">Formato Homologado</option>
                                <option value="3">Anotaciones Marginales</option>
                                <?php endif; ?>
                            </select>
                        </td>

                        <td class="text-center" style="width: 10%;">
                            <label for="data30" class="control-label">Municipio:</label>
                            <select onClick='setMunicipios()' id="state" onChange='setMunicipios()' type="number"
                                class="form-control" name="data30" placeholder="Seleccionar Municipio" max="200"
                                autocomplete="off" required>
                                <option value="">Seleccionar Municipio</option>
                                <?php  foreach ($municipios as $muni): ?>
                                <?php if($muni['id'] == $mun): ?>
                                <option value="<?php echo (int)$muni['id'] ?>" selected>
                                    <script>
                                    setMunicipios()
                                    </script>
                                    <?php else: ?>
                                <option value="<?php echo (int)$muni['id'] ?>">
                                    <?php endif ?>
                                    <?php echo $muni['name'] ?> (<?php echo $muni['id'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </td>

                        <td class="text-center" style="width: 10%;">
                            <label for="data19" class="control-label">Municipio de Registro:</label>
                            <select onChange='setMuni()' id="municipio" type="number" class="form-control" name="data19"
                                placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
                                <option value="">Selecionar un Registro</option>
                                </option>
                            </select>
                        </td>
                </table>
                <table class="table">
                    <td class="text-center" style="width: 10%;"></td>

                    <td class="text-center" style="width: 10%;">
                        <label for="start_date">Desde:</label>
                        <input value='<?php echo $start; ?>' type="date" id="start_date" name="start_date"
                            class="form-control mx-2" min="2010-01-01" max="2050-12-31"
                            class="form-control form-number text-center" required>
                    </td>
                    <td class="text-center" style="width: 10%;">

                        <label for="end_date">Hasta:</label>
                        <input value='<?php echo $end; ?>' type="date" id="end_date" name="end_date"
                            class="form-control mx-2" min=" 2010-01-01" max="2050-12-31"
                            class="form-control form-number text-center" required>
                    </td>
                    <td class="text-center" style="width: 10%;">
                        <button class="btn btn-accept" type="submit"><span
                                class="glyphicon-btn-xl glyphicon-search"></span> Buscar </button></form>
                </table>


                <table class="table">
                    <tr>
                        <th class="text-center" style="width: 100%;">Info a Buscar:</th>
                    </tr>
                </table>

                </div>
                    <div class="panel-body">
                        <?php
                                $condition		.=	"1"; 
                                //Main query
                                $pages = new Paginator;
                                $pages->default_ipp = 10;
                                    $sql_forms = $box_rem = $db->query
                                    ("SELECT DISTINCT id FROM formato_almacen a WHERE a.lugar = {$place} AND a.select_type = {$select_type} AND a.date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59' GROUP BY a.id ASC");
                                $pages->items_total = $sql_forms->num_rows;
                                $pages->mid_range = 9;
                                $pages->paginate();	
                                $result	=	$db->query
                                ("SELECT * FROM formato_almacen a WHERE a.lugar = {$place} AND a.select_type = {$select_type} AND a.date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59' GROUP BY a.fo_homo ASC ".$pages->limit.""); 

                            ?>
                        <table class="table">
                            <td class="text-left" style="width: 10%;">
                                <div>
                                    <div>
                                        <?php if($pages->items_total > 0) { ?>
                                        <?php echo $pages->display_pages();?>
                                        <?php echo $pages->display_items_per_page();?>
                                        <?php echo $pages->display_jump_menu(); ?>
                                        <?php }?>
                                    </div>
                                </div>
                            </td>
                        </table>
                        <table class="table table-bordered table-striped">
                            <thead>
                                <?php if($select_type === '1'): ?>
                                <tr>
                                    <th class="text-center" style="width: 1%;">#</th>
                                    <th class="text-center" style="width: 10%;">FECHA DE REGISTRO:</th>
                                    <th class="text-center" style="width: 10%;">Numero de Folio:</th>
                                    <th class="text-center" style="width: 20%;">TIPO DE REGISTRO:</th>
                                    <th class="text-center" style="width: 5%;">INGRESO/SUBSIDIO:</th>
                                    <th class="text-center" style="width: 10%;">INSTITUCIÓN BANCARIA:</th>
                                    <th class="text-center" style="width: 10%;">No. De Referencia Bancaria y/o Oficio:</th>
                                    <th class="text-center" style="width: 10%;">FECHA DE DEPÓSITO:</th>
                                    <th class="text-center" style="width: 10%;">Acciones:</th>

                                </tr>
                                <?php endif;?>

                                <?php if($select_type === '2'): ?>
                                <tr>
                                    <th class="text-center" style="width: 1%;">#</th>
                                    <th class="text-center" style="width: 10%;">FECHA DE REGISTRO:</th>
                                    <th class="text-center" style="width: 5%;">No. DE FOLIO HOMOLOGADO:</th>
                                    <th class="text-center" style="width: 20%;"> FOLIO SISTEMA :</th>
                                    <th class="text-center" style="width: 20%;"> FOLIO FORMATO ÚNICO (NAC):</th>
                                    <th class="text-center" style="width: 20%;">TIPO DE REGISTRO:</th>
                                    <th class="text-center" style="width: 5%;">INGRESO/SUBSIDIO:</th>
                                    <th class="text-center" style="width: 10%;">INSTITUCIÓN BANCARIA:</th>
                                    <th class="text-center" style="width: 10%;">No. De Referencia Bancaria y/o Oficio:</th>
                                    <th class="text-center" style="width: 10%;">FECHA DE DEPÓSITO:</th>
                                    <th class="text-center" style="width: 10%;">Acciones:</th>


                                </tr>
                                <?php endif;?>
                                <?php if($select_type === '3'): ?>
                                <tr>
                                    <th class="text-center" style="width: 1%;">#</th>
                                    <th class="text-center" style="width: 10%;">FECHA DE REGISTRO:</th>
                                    <th class="text-center" style="width: 20%;">TIPO DE REGISTRO:</th>
                                    <th class="text-center" style="width: 5%;">INGRESO/SUBSIDIO:</th>
                                    <th class="text-center" style="width: 10%;">INSTITUCIÓN BANCARIA:</th>
                                    <th class="text-center" style="width: 10%;">No. De Referencia Bancaria y/o Oficio:</th>
                                    <th class="text-center" style="width: 10%;">FECHA DE DEPÓSITO:</th>
                                    <th class="text-center" style="width: 10%;">Acciones:</th>

                                </tr>
                                <?php endif;?>
                            </thead>
                            <tbody>
                                <?php 
                                    if($pages->items_total>0){
                                    $n  =   1;
                                    while($val = $result->fetch_assoc()){ 
                                ?>
                                <tr>
                                    <?php if($select_type === '1'): ?>

                                    <td class="text-center"> <?php echo count_id();?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['date_reg']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['fo_homo']);?></td>
                                    <td class="text-center"> <?php echo remove_junk($formatoUnico[$val['registro']]); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['precio']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['banca']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['Ref_Banca']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['date_dept']); ?></td>
                                    <td class="text-center" <?php //Funcion de Botones?>>

                                        <a href="10-admin_control_total?del=<?php echo (int)$val['id'];?>&select_type=<?php echo (int)$select_type;?>&data30=<?php echo (int)$mun;?>&data19=<?php echo (int)$place;?>&start_date=<?php echo $start;?>&end_date=<?php echo $end;?>&help=1"
                                            class="btn btn-danger btn-xs" title="Eliminar Folio" data-toggle="tooltip"
                                            onclick="return confirm('¿Eliminar este folio de forma permanente? Esta acción no se puede deshacer.');"><span
                                                class="glyphicon-btn-s glyphicon-trash"></span></a>
                                        <?php if($val['id_ticket'] !== NULL): ?>
                                        <a href="10-view_doc_end_admin?id=<?php echo (int)$val['id_ticket'];?>&instance=2&place=<?php echo $place;?>"
                                            class="btn btn-info btn-xs" title="Archivo Dos" data-toggle="tooltip"><span
                                                class="glyphicon glyphicon-file"></span></a>
                                        <?php endif ?>
                                    </td>

                                    <?php endif ?>
                                    <?php if($select_type === '2'): ?>

                                    <td class="text-center"> <?php echo count_id();?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['date_reg']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['fo_homo']);?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['fo_sis']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['fo_uni']);?></td>
                                    <td class="text-center"> <?php print_r($totalDocName[$val['registro']]['Name']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['precio']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['banca']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['Ref_Banca']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['date_dept']); ?></td>
                                    <td class="text-center" <?php //Funcion de Botones?>>

                                        <a href="10-admin_control_total?del=<?php echo (int)$val['id'];?>&select_type=<?php echo (int)$select_type;?>&data30=<?php echo (int)$mun;?>&data19=<?php echo (int)$place;?>&start_date=<?php echo $start;?>&end_date=<?php echo $end;?>&help=1"
                                            class="btn btn-danger btn-xs" title="Eliminar Folio" data-toggle="tooltip"
                                            onclick="return confirm('¿Eliminar este folio de forma permanente? Esta acción no se puede deshacer.');"><span
                                                class="glyphicon-btn-s glyphicon-trash"></span></a>
                                        <?php if($val['id_ticket'] !== NULL): ?>
                                        <a href="10-view_doc_end_admin?id=<?php echo (int)$val['id_ticket'];?>&instance=2&place=<?php echo $place;?>"
                                            class="btn btn-info btn-xs" title="Archivo Dos" data-toggle="tooltip"><span
                                                class="glyphicon glyphicon-file"></span></a>
                                        <?php endif ?>
                                    </td>

                                    <?php endif ?>
                                    <?php if($select_type === '3'): ?>

                                    <td class="text-center"> <?php echo count_id();?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['date_reg']); ?></td>
                                    <td class="text-center">
                                        <?php print_r($totalDocNameAnotById[$val['registro']]['name_doc'] ?? ''); ?>
                                    </td>
                                    <td class="text-center"> <?php echo remove_junk($val['precio']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['banca']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['Ref_Banca']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['date_dept']); ?></td>

                                    <td class="text-center" <?php //Funcion de Botones?>>
                                        <a href="10-admin_control_total?del=<?php echo (int)$val['id'];?>&select_type=<?php echo (int)$select_type;?>&data30=<?php echo (int)$mun;?>&data19=<?php echo (int)$place;?>&start_date=<?php echo $start;?>&end_date=<?php echo $end;?>&help=<?php echo (int)$help;?>"
                                            class="btn btn-danger btn-xs" title="Eliminar Folio" data-toggle="tooltip"
                                            onclick="return confirm('¿Eliminar este folio de forma permanente? Esta acción no se puede deshacer.');"><span
                                                class="glyphicon-btn-s glyphicon-trash"></span></a>
                                    </td>
                                    <?php endif ?>

                                </tr>
                                <?php 
                            }
                                }else{?>
                                <tr>
                                    <td colspan="13" align="center"><strong>No se Encontraron Resultados!</strong></td>
                                </tr>
                                <?php } ?>
                                <?php if($select_type === NULL OR $select_type === '' OR $select_type === 0): ?>
                                <tr>
                                    <td colspan="13" align="center"><strong>No se Encontraron Resultados!</strong></td>
                                </tr>
                                <?php endif?>
                            </tbody>
                        </table>
                        <form method="POST" data-no-loader>
                            <input type="hidden" name="start_date" value="<?php echo $start; ?>">
                            <input type="hidden" name="end_date" value="<?php echo $end; ?>">
                            <button class="pull-right   btn btn-accept" type="submit" name="download_excel">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 32 32">
                                    <g fill="currentColor">
                                        <path
                                            d="M25 5h-.17v2H25a1 1 0 0 1 1 1v20a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h.17V5H7a3 3 0 0 0-3 3v20a3 3 0 0 0 3 3h18a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3" />
                                        <path d="M23 3h-3V0h-8v3H9v6h14zm-2 4H11V5h3V2h4v3h3z" />
                                        <path d="M10 13h12v2H10zm0 5h12v2H10zm0 5h12v2H10z" class="ouiIcon__fillSecondary" />
                                    </g>
                                </svg> Descargar Reporte Del <?php echo $tipos_formatos[$select_type] ?>
                            </button>
                            <button class="pull-right btn btn-accept" type="submit" name="download_excel_final">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 48 48">
                                    <defs>
                                        <mask id="SVGjWkfddWq">
                                            <g fill="none" stroke="#fff" stroke-linecap="round" stroke-width="4">
                                                <path stroke-linejoin="round"
                                                    d="M8 15V6a2 2 0 0 1 2-2h28a2 2 0 0 1 2 2v36a2 2 0 0 1-2 2H10a2 2 0 0 1-2-2v-9" />
                                                <path d="M31 15h3m-6 8h6m-6 8h6" />
                                                <path fill="#555555" stroke-linejoin="round" d="M4 15h18v18H4z" />
                                                <path stroke-linejoin="round" d="m10 21l6 6m0-6l-6 6" />
                                            </g>
                                        </mask>
                                    </defs>
                                    <path fill="currentColor" d="M0 0h48v48H0z" mask="url(#SVGjWkfddWq)" />
                                </svg> Descargar Reporte Del Mes
                            </button>
                        </form>
                        <?php if($pages->items_total > 0): ?>
                        <a href="10-admin_control_total?bulk_del=1&select_type=<?php echo (int)$select_type;?>&data30=<?php echo (int)$mun;?>&data19=<?php echo (int)$place;?>&start_date=<?php echo $start;?>&end_date=<?php echo $end;?>&help=1"
                            class="pull-right btn btn-danger" title="Borrar todos los folios de esta búsqueda"
                            onclick="return confirm('¿Eliminar los <?php echo (int)$pages->items_total; ?> folios encontrados en este rango de fechas de forma permanente? Esta acción no se puede deshacer.');">
                            <span class="glyphicon-btn-xl glyphicon-trash"></span>Borrar Folios de esta Búsqueda</a>
                        <?php endif; ?>

                    </div>
            <?php endif; ?>
            <?php if($help === '2'):?>

                <table class="table">
                    <tr>
                        <th class="text-center" style="width: 100%;">Info a Buscar:</th>
                    </tr>
                </table>
                <table class="table">

                    <form id="rangeFormAdmin" class="form-inline text-center">
                        <input type="hidden" name="help" value="<?php echo remove_junk($help); ?>">
                        <td class="text-center" style="width: 10%;">
                            <label for="select_type" class="control-label">Formato:</label>
                            <select name="select_type" type="number" class="form-control"
                                placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
                                <option value="">[Seleccionar Formato]</option>
                                <?php if($select_type == '1'): ?>
                                <option value="1" selected>Formato Unico</option>
                                <option value="2">Formato Homologado</option>
                                <option value="3">Anotaciones Marginales</option>

                                <?php elseif($select_type == '2'):?>
                                <option value="1">Formato Unico</option>
                                <option value="2" selected>Formato Homologado</option>
                                <option value="3">Anotaciones Marginales</option>
                                <?php elseif($select_type == '3'):?>
                                <option value="1">Formato Unico</option>
                                <option value="2">Formato Homologado</option>
                                <option value="3" selected>Anotaciones Marginales</option>

                                <?php else:?>
                                <option value="1">Formato Unico</option>
                                <option value="2">Formato Homologado</option>
                                <option value="3">Anotaciones Marginales</option>
                                <?php endif; ?>
                            </select>
                        </td>

                        <td class="text-center" style="width: 10%;">
                            <label for="data30" class="control-label">Municipio:</label>
                            <select onClick='setMunicipios()' id="state" onChange='setMunicipios()' type="number"
                                class="form-control" name="data30" placeholder="Seleccionar Municipio" max="200"
                                autocomplete="off" required>
                                <option value="">Seleccionar Municipio</option>
                                <?php  foreach ($municipios as $muni): ?>
                                <?php if($muni['id'] == $mun): ?>
                                <option value="<?php echo (int)$muni['id'] ?>" selected>
                                    <script>
                                    setMunicipios()
                                    </script>
                                    <?php else: ?>
                                <option value="<?php echo (int)$muni['id'] ?>">
                                    <?php endif ?>
                                    <?php echo $muni['name'] ?> (<?php echo $muni['id'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </td>

                        <td class="text-center" style="width: 10%;">
                            <label for="data19" class="control-label">Municipio de Registro:</label>
                            <select onChange='setMuni()' id="municipio" type="number" class="form-control" name="data19"
                                placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
                                <option value="">Selecionar un Registro</option>
                                </option>
                            </select>
                        </td>
                </table>
                <table class="table">
                    <td class="text-center" style="width: 10%;"></td>

                    <td class="text-center" style="width: 10%;">
                        <label for="start_date">Desde:</label>
                        <input value='<?php echo $start; ?>' type="string" id="start_date" name="start_date"
                            class="form-control mx-2" min="2010-01-01" max="2050-12-31"
                            class="form-control form-number text-center" required>
                    </td>
                    <td class="text-center" style="width: 10%;">

                        <label for="end_date">Hasta:</label>
                        <input value='<?php echo $end; ?>' type="string" id="end_date" name="end_date"
                            class="form-control mx-2" min=" 2010-01-01" max="2050-12-31"
                            class="form-control form-number text-center" required>
                    </td>
                    <td class="text-center" style="width: 10%;">
                        <button class="btn btn-accept" type="submit"><span
                                class="glyphicon-btn-xl glyphicon-search"></span> Buscar </button></form>
                </table>


                <table class="table">
                    <tr>
                        <th class="text-center" style="width: 100%;">Info a Buscar:</th>
                    </tr>
                </table>

                </div>
                    <div class="panel-body">
                        <?php
                                $condition		.=	"1"; 
                                //Main query
                                $pages = new Paginator;
                                $pages->default_ipp = 10;
                                    $sql_forms = $box_rem = $db->query
                                    ("SELECT DISTINCT id FROM formato_almacen a WHERE a.lugar = {$place} AND a.select_type = {$select_type} AND a.fo_homo BETWEEN {$start} AND {$end} GROUP BY a.id ASC");
                                $pages->items_total = $sql_forms->num_rows;
                                $pages->mid_range = 9;
                                $pages->paginate();	
                                $result	=	$db->query
                                ("SELECT * FROM formato_almacen a WHERE a.lugar = {$place} AND a.select_type = {$select_type} AND a.fo_homo BETWEEN {$start} AND {$end} GROUP BY a.fo_homo ASC ".$pages->limit.""); 

                            ?>
                        <table class="table">
                            <td class="text-left" style="width: 10%;">
                                <div>
                                    <div>
                                        <?php if($pages->items_total > 0) { ?>
                                        <?php echo $pages->display_pages();?>
                                        <?php echo $pages->display_items_per_page();?>
                                        <?php echo $pages->display_jump_menu(); ?>
                                        <?php }?>
                                    </div>
                                </div>
                            </td>
                        </table>
                        <table class="table table-bordered table-striped">
                            <thead>
                                <?php if($select_type === '1'): ?>
                                <tr>
                                    <th class="text-center" style="width: 1%;">#</th>
                                    <th class="text-center" style="width: 10%;">FECHA DE REGISTRO:</th>
                                    <th class="text-center" style="width: 10%;">Numero de Folio:</th>
                                    <th class="text-center" style="width: 20%;">TIPO DE REGISTRO:</th>
                                    <th class="text-center" style="width: 5%;">INGRESO/SUBSIDIO:</th>
                                    <th class="text-center" style="width: 10%;">INSTITUCIÓN BANCARIA:</th>
                                    <th class="text-center" style="width: 10%;">No. De Referencia Bancaria y/o Oficio:</th>
                                    <th class="text-center" style="width: 10%;">FECHA DE DEPÓSITO:</th>
                                    <th class="text-center" style="width: 10%;">Acciones:</th>

                                </tr>
                                <?php endif;?>

                                <?php if($select_type === '2'): ?>
                                <tr>
                                    <th class="text-center" style="width: 1%;">#</th>
                                    <th class="text-center" style="width: 10%;">FECHA DE REGISTRO:</th>
                                    <th class="text-center" style="width: 5%;">No. DE FOLIO HOMOLOGADO:</th>
                                    <th class="text-center" style="width: 20%;"> FOLIO SISTEMA :</th>
                                    <th class="text-center" style="width: 20%;"> FOLIO FORMATO ÚNICO (NAC):</th>
                                    <th class="text-center" style="width: 20%;">TIPO DE REGISTRO:</th>
                                    <th class="text-center" style="width: 5%;">INGRESO/SUBSIDIO:</th>
                                    <th class="text-center" style="width: 10%;">INSTITUCIÓN BANCARIA:</th>
                                    <th class="text-center" style="width: 10%;">No. De Referencia Bancaria y/o Oficio:</th>
                                    <th class="text-center" style="width: 10%;">FECHA DE DEPÓSITO:</th>
                                    <th class="text-center" style="width: 10%;">Acciones:</th>


                                </tr>
                                <?php endif;?>
                                <?php if($select_type === '3'): ?>
                                <tr>
                                    <th class="text-center" style="width: 1%;">#</th>
                                    <th class="text-center" style="width: 10%;">FECHA DE REGISTRO:</th>
                                    <th class="text-center" style="width: 20%;">TIPO DE REGISTRO:</th>
                                    <th class="text-center" style="width: 5%;">INGRESO/SUBSIDIO:</th>
                                    <th class="text-center" style="width: 10%;">INSTITUCIÓN BANCARIA:</th>
                                    <th class="text-center" style="width: 10%;">No. De Referencia Bancaria y/o Oficio:</th>
                                    <th class="text-center" style="width: 10%;">FECHA DE DEPÓSITO:</th>
                                    <th class="text-center" style="width: 10%;">Acciones:</th>

                                </tr>
                                <?php endif;?>
                            </thead>
                            <tbody>
                                <?php 
                                    if($pages->items_total>0){
                                    $n  =   1;
                                    while($val = $result->fetch_assoc()){ 
                                ?>
                                <tr>
                                    <?php if($select_type === '1'): ?>

                                    <td class="text-center"> <?php echo count_id();?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['date_reg']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['fo_homo']);?></td>
                                    <td class="text-center"> <?php echo remove_junk($formatoUnico[$val['registro']]); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['precio']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['banca']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['Ref_Banca']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['date_dept']); ?></td>
                                    <td class="text-center" <?php //Funcion de Botones?>>

                                        <a href="10-admin_control_total?del=<?php echo (int)$val['id'];?>&select_type=<?php echo (int)$select_type;?>&data30=<?php echo (int)$mun;?>&data19=<?php echo (int)$place;?>&start_date=<?php echo $start;?>&end_date=<?php echo $end;?>&help=2"
                                            class="btn btn-danger btn-xs" title="Eliminar Folio" data-toggle="tooltip"
                                            onclick="return confirm('¿Eliminar este folio de forma permanente? Esta acción no se puede deshacer.');"><span
                                                class="glyphicon-btn-s glyphicon-trash"></span></a>
                                        <?php if($val['id_ticket'] !== NULL): ?>
                                        <a href="10-view_doc_end_admin?id=<?php echo (int)$val['id_ticket'];?>&instance=2&place=<?php echo $place;?>"
                                            class="btn btn-info btn-xs" title="Archivo Dos" data-toggle="tooltip"><span
                                                class="glyphicon glyphicon-file"></span></a>
                                        <?php endif ?>
                                    </td>

                                    <?php endif ?>
                                    <?php if($select_type === '2'): ?>

                                    <td class="text-center"> <?php echo count_id();?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['date_reg']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['fo_homo']);?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['fo_sis']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['fo_uni']);?></td>
                                    <td class="text-center"> <?php print_r($totalDocName[$val['registro']]['Name']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['precio']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['banca']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['Ref_Banca']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['date_dept']); ?></td>
                                    <td class="text-center" <?php //Funcion de Botones?>>

                                        <a href="10-admin_control_total?del=<?php echo (int)$val['id'];?>&select_type=<?php echo (int)$select_type;?>&data30=<?php echo (int)$mun;?>&data19=<?php echo (int)$place;?>&start_date=<?php echo $start;?>&end_date=<?php echo $end;?>&help=2"
                                            class="btn btn-danger btn-xs" title="Eliminar Folio" data-toggle="tooltip"
                                            onclick="return confirm('¿Eliminar este folio de forma permanente? Esta acción no se puede deshacer.');"><span
                                                class="glyphicon-btn-s glyphicon-trash"></span></a>
                                        <?php if($val['id_ticket'] !== NULL): ?>
                                        <a href="10-view_doc_end_admin?id=<?php echo (int)$val['id_ticket'];?>&instance=2&place=<?php echo $place;?>"
                                            class="btn btn-info btn-xs" title="Archivo Dos" data-toggle="tooltip"><span
                                                class="glyphicon glyphicon-file"></span></a>
                                        <?php endif ?>
                                    </td>

                                    <?php endif ?>
                                    <?php if($select_type === '3'): ?>

                                    <td class="text-center"> <?php echo count_id();?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['date_reg']); ?></td>
                                    <td class="text-center">
                                        <?php print_r($totalDocNameAnotById[$val['registro']]['name_doc'] ?? ''); ?>
                                    </td>
                                    <td class="text-center"> <?php echo remove_junk($val['precio']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['banca']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['Ref_Banca']); ?></td>
                                    <td class="text-center"> <?php echo remove_junk($val['date_dept']); ?></td>

                                    <td class="text-center" <?php //Funcion de Botones?>>
                                        <a href="10-admin_control_total?del=<?php echo (int)$val['id'];?>&select_type=<?php echo (int)$select_type;?>&data30=<?php echo (int)$mun;?>&data19=<?php echo (int)$place;?>&start_date=<?php echo $start;?>&end_date=<?php echo $end;?>&help=<?php echo (int)$help;?>"
                                            class="btn btn-danger btn-xs" title="Eliminar Folio" data-toggle="tooltip"
                                            onclick="return confirm('¿Eliminar este folio de forma permanente? Esta acción no se puede deshacer.');"><span
                                                class="glyphicon-btn-s glyphicon-trash"></span></a>
                                    </td>
                                    <?php endif ?>

                                </tr>
                                <?php 
                            }
                                }else{?>
                                <tr>
                                    <td colspan="13" align="center"><strong>No se Encontraron Resultados!</strong></td>
                                </tr>
                                <?php } ?>
                                <?php if($select_type === NULL OR $select_type === '' OR $select_type === 0): ?>
                                <tr>
                                    <td colspan="13" align="center"><strong>No se Encontraron Resultados!</strong></td>
                                </tr>
                                <?php endif?>
                            </tbody>
                        </table>
                        <form method="POST" data-no-loader>
                            <input type="hidden" name="start_date" value="<?php echo $start; ?>">
                            <input type="hidden" name="end_date" value="<?php echo $end; ?>">
                            <button class="pull-right   btn btn-accept" type="submit" name="download_excel">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 32 32">
                                    <g fill="currentColor">
                                        <path
                                            d="M25 5h-.17v2H25a1 1 0 0 1 1 1v20a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h.17V5H7a3 3 0 0 0-3 3v20a3 3 0 0 0 3 3h18a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3" />
                                        <path d="M23 3h-3V0h-8v3H9v6h14zm-2 4H11V5h3V2h4v3h3z" />
                                        <path d="M10 13h12v2H10zm0 5h12v2H10zm0 5h12v2H10z" class="ouiIcon__fillSecondary" />
                                    </g>
                                </svg> Descargar Reporte Del <?php echo $tipos_formatos[$select_type] ?>
                            </button>
                            <button class="pull-right btn btn-accept" type="submit" name="download_excel_final">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 48 48">
                                    <defs>
                                        <mask id="SVGjWkfddWq">
                                            <g fill="none" stroke="#fff" stroke-linecap="round" stroke-width="4">
                                                <path stroke-linejoin="round"
                                                    d="M8 15V6a2 2 0 0 1 2-2h28a2 2 0 0 1 2 2v36a2 2 0 0 1-2 2H10a2 2 0 0 1-2-2v-9" />
                                                <path d="M31 15h3m-6 8h6m-6 8h6" />
                                                <path fill="#555555" stroke-linejoin="round" d="M4 15h18v18H4z" />
                                                <path stroke-linejoin="round" d="m10 21l6 6m0-6l-6 6" />
                                            </g>
                                        </mask>
                                    </defs>
                                    <path fill="currentColor" d="M0 0h48v48H0z" mask="url(#SVGjWkfddWq)" />
                                </svg> Descargar Reporte Del Mes
                            </button>
                        </form>
                        <?php if($pages->items_total > 0): ?>
                        <a href="10-admin_control_total?bulk_del=2&select_type=<?php echo (int)$select_type;?>&data30=<?php echo (int)$mun;?>&data19=<?php echo (int)$place;?>&start_date=<?php echo $start;?>&end_date=<?php echo $end;?>&help=2"
                            class="pull-right btn btn-danger" title="Borrar todos los folios de esta búsqueda"
                            onclick="return confirm('¿Eliminar los <?php echo (int)$pages->items_total; ?> folios encontrados en este rango de forma permanente? Esta acción no se puede deshacer.');">
                            <span class="glyphicon-btn-xl glyphicon-trash"></span>Borrar Folios de esta Búsqueda</a>
                        <?php endif; ?>

                    </div>
            <?php endif; ?>
            <?php if($help === '3'):?>

                <table class="table">
                    <tr>
                        <th class="text-center" style="width: 100%;">Info a Buscar:</th>
                    </tr>
                </table>
                <table class="table">

                    <form id="rangeFormAdmin" class="form-inline text-center">
                        <input type="hidden" name="help" value="<?php echo remove_junk($help); ?>">
                        <td class="text-center" style="width: 10%;">
                            <label for="select_type" class="control-label">Formato:</label>
                            <select name="select_type" type="number" class="form-control"
                                placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
                                <option value="">[Seleccionar Formato]</option>
                                <?php if($select_type == '1'): ?>
                                <option value="1" selected>Formato Unico</option>
                                <option value="2">Formato Homologado</option>
                                <option value="3">Anotaciones Marginales</option>

                                <?php elseif($select_type == '2'):?>
                                <option value="1">Formato Unico</option>
                                <option value="2" selected>Formato Homologado</option>
                                <option value="3">Anotaciones Marginales</option>
                                <?php elseif($select_type == '3'):?>
                                <option value="1">Formato Unico</option>
                                <option value="2">Formato Homologado</option>
                                <option value="3" selected>Anotaciones Marginales</option>

                                <?php else:?>
                                <option value="1">Formato Unico</option>
                                <option value="2">Formato Homologado</option>
                                <option value="3">Anotaciones Marginales</option>
                                <?php endif; ?>
                            </select>
                        </td>

                        <td class="text-center" style="width: 10%;">
                            <label for="data30" class="control-label">Municipio:</label>
                            <select onClick='setMunicipios()' id="state" onChange='setMunicipios()' type="number"
                                class="form-control" name="data30" placeholder="Seleccionar Municipio" max="200"
                                autocomplete="off" required>
                                <option value="">Seleccionar Municipio</option>
                                <?php  foreach ($municipios as $muni): ?>
                                <?php if($muni['id'] == $mun): ?>
                                <option value="<?php echo (int)$muni['id'] ?>" selected>
                                    <script>
                                    setMunicipios()
                                    </script>
                                    <?php else: ?>
                                <option value="<?php echo (int)$muni['id'] ?>">
                                    <?php endif ?>
                                    <?php echo $muni['name'] ?> (<?php echo $muni['id'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </td>

                        <td class="text-center" style="width: 10%;">
                            <label for="data19" class="control-label">Municipio de Registro:</label>
                            <select onChange='setMuni()' id="municipio" type="number" class="form-control" name="data19"
                                placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
                                <option value="">Selecionar un Registro</option>
                                </option>
                            </select>
                        </td>
                </table>
                <table class="table">
                    <td class="text-center" style="width: 10%;"></td>

                    <td class="text-center" style="width: 10%;">
                        <label for="start_date">Desde:</label>
                        <input value='<?php echo $start; ?>' type="date" id="start_date" name="start_date"
                            class="form-control mx-2" min="2010-01-01" max="2050-12-31"
                            class="form-control form-number text-center" required>
                    </td>
                    <td class="text-center" style="width: 10%;">

                        <label for="end_date">Hasta:</label>
                        <input value='<?php echo $end; ?>' type="date" id="end_date" name="end_date"
                            class="form-control mx-2" min=" 2010-01-01" max="2050-12-31"
                            class="form-control form-number text-center" required>
                    </td>
                    <td class="text-center" style="width: 10%;">
                        <button class="btn btn-accept" type="submit"><span
                                class="glyphicon-btn-xl glyphicon-search"></span> Buscar </button></form>
                </table>


                <table class="table">
                    <tr>
                        <th class="text-center" style="width: 100%;">Info a Buscar:</th>
                    </tr>
                </table>

                </div>
                    <div class="panel-body">
                <?php
                        $condition		.=	"1"; 
                        //Main query
                        $pages = new Paginator;
                        $pages->default_ipp = 10;
                        $sql_forms = $box_rem = $db->query
                        ("SELECT DISTINCT a.id FROM format_key a WHERE a.select_type = {$select_type} and a.pla_ent = {$place} and a.last_move between '{$start}' and '{$end}'");
                        $pages->items_total = $sql_forms->num_rows;
                        $pages->mid_range = 9;
                        $pages->paginate();
                        $result	=	$db->query
                        ("SELECT a.id, a.id_fo_pro, a.ofi_ent, a.mun_ent, a.pla_ent, a.restantes, a.process, a.select_type, a.last_move,
                          f.ra1_entr, f.ra2_entr, f.format_delive
                          FROM format_key a
                          LEFT JOIN rc_format_delivery f ON a.id_fo_pro = f.id
                          WHERE a.select_type = {$select_type} and a.pla_ent = {$place} and a.last_move between '{$start}' and '{$end}'
                          ORDER BY a.id ASC".$pages->limit."
                        "); 
                        ?>
                        <table class="table">
                            <td class="text-left" style="width: 10%;">
                                <div>
                                    <div>
                                        <?php if($pages->items_total > 0) { ?>
                                        <?php echo $pages->display_pages();?>
                                        <?php echo $pages->display_items_per_page();?>
                                        <?php echo $pages->display_jump_menu(); ?>
                                        <?php }?>
                                    </div>
                                </div>
                            </td>
                        </table>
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
                                    <th class="text-center" style="width: 10%;">Acciones:</th>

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
                                        <td class="text-center">
                                            <a href="10-edit_format_key?id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs" title="Editar" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
                                            <a href="10-admin_control_total?del_rem=<?php echo (int)$val['id'];?>&select_type=<?php echo (int)$select_type;?>&data30=<?php echo (int)$mun;?>&data19=<?php echo (int)$place;?>&start_date=<?php echo $start;?>&end_date=<?php echo $end;?>&help=3"
                                                class="btn btn-danger btn-xs" title="Eliminar" data-toggle="tooltip"
                                                onclick="return confirm('¿Eliminar esta remesa de forma permanente? Esta acción no se puede deshacer.');"><span class="glyphicon-btn-s glyphicon-trash"></span></a>
                                        </td>

                                    </tr>
                                    <?php }} else{?>
                                    <tr>
                                        <td colspan="13" align="center"><strong>No se encontraron Datos</strong></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                        </table>
                        <form method="POST" data-no-loader>
                            <input type="hidden" name="start_date" value="<?php echo $start; ?>">
                            <input type="hidden" name="end_date" value="<?php echo $end; ?>">
                            <button class="pull-right   btn btn-accept" type="submit" name="download_excel">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 32 32">
                                    <g fill="currentColor">
                                        <path
                                            d="M25 5h-.17v2H25a1 1 0 0 1 1 1v20a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h.17V5H7a3 3 0 0 0-3 3v20a3 3 0 0 0 3 3h18a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3" />
                                        <path d="M23 3h-3V0h-8v3H9v6h14zm-2 4H11V5h3V2h4v3h3z" />
                                        <path d="M10 13h12v2H10zm0 5h12v2H10zm0 5h12v2H10z" class="ouiIcon__fillSecondary" />
                                    </g>
                                </svg> Descargar Reporte Del <?php echo $tipos_formatos[$select_type] ?>
                            </button>
                            <button class="pull-right btn btn-accept" type="submit" name="download_excel_final">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 48 48">
                                    <defs>
                                        <mask id="SVGjWkfddWq">
                                            <g fill="none" stroke="#fff" stroke-linecap="round" stroke-width="4">
                                                <path stroke-linejoin="round"
                                                    d="M8 15V6a2 2 0 0 1 2-2h28a2 2 0 0 1 2 2v36a2 2 0 0 1-2 2H10a2 2 0 0 1-2-2v-9" />
                                                <path d="M31 15h3m-6 8h6m-6 8h6" />
                                                <path fill="#555555" stroke-linejoin="round" d="M4 15h18v18H4z" />
                                                <path stroke-linejoin="round" d="m10 21l6 6m0-6l-6 6" />
                                            </g>
                                        </mask>
                                    </defs>
                                    <path fill="currentColor" d="M0 0h48v48H0z" mask="url(#SVGjWkfddWq)" />
                                </svg> Descargar Reporte Del Mes
                            </button>
                        </form>

                    </div>
            <?php endif; ?>
            <?php if($help === '4'):?>

                <table class="table">
                    <tr>
                        <th class="text-center" style="width: 100%;">Info a Buscar:</th>
                    </tr>
                </table>
                <table class="table">

                    <form id="rangeFormAdmin" class="form-inline text-center">
                        <input type="hidden" name="help" value="<?php echo remove_junk($help); ?>">
                        <td class="text-center" style="width: 10%;">
                            <label for="select_type" class="control-label">Formato:</label>
                            <select name="select_type" type="number" class="form-control"
                                placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
                                <option value="">[Seleccionar Formato]</option>
                                <?php if($select_type == '1'): ?>
                                <option value="1" selected>Formato Unico</option>
                                <option value="2">Formato Homologado</option>
                                <option value="3">Anotaciones Marginales</option>

                                <?php elseif($select_type == '2'):?>
                                <option value="1">Formato Unico</option>
                                <option value="2" selected>Formato Homologado</option>
                                <option value="3">Anotaciones Marginales</option>
                                <?php elseif($select_type == '3'):?>
                                <option value="1">Formato Unico</option>
                                <option value="2">Formato Homologado</option>
                                <option value="3" selected>Anotaciones Marginales</option>

                                <?php else:?>
                                <option value="1">Formato Unico</option>
                                <option value="2">Formato Homologado</option>
                                <option value="3">Anotaciones Marginales</option>
                                <?php endif; ?>
                            </select>
                        </td>

                        <td class="text-center" style="width: 10%;">
                            <label for="data30" class="control-label">Municipio:</label>
                            <select onClick='setMunicipios()' id="state" onChange='setMunicipios()' type="number"
                                class="form-control" name="data30" placeholder="Seleccionar Municipio" max="200"
                                autocomplete="off" required>
                                <option value="">Seleccionar Municipio</option>
                                <?php  foreach ($municipios as $muni): ?>
                                <?php if($muni['id'] == $mun): ?>
                                <option value="<?php echo (int)$muni['id'] ?>" selected>
                                    <script>
                                    setMunicipios()
                                    </script>
                                    <?php else: ?>
                                <option value="<?php echo (int)$muni['id'] ?>">
                                    <?php endif ?>
                                    <?php echo $muni['name'] ?> (<?php echo $muni['id'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </td>

                        <td class="text-center" style="width: 10%;">
                            <label for="data19" class="control-label">Municipio de Registro:</label>
                            <select onChange='setMuni()' id="municipio" type="number" class="form-control" name="data19"
                                placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
                                <option value="">Selecionar un Registro</option>
                                </option>
                            </select>
                        </td>
                </table>
                <table class="table">
                    <td class="text-center" style="width: 10%;"></td>

                    <td class="text-center" style="width: 10%;">
                        <label for="start_date">Desde:</label>
                        <input value='<?php echo $start; ?>' type="date" id="start_date" name="start_date"
                            class="form-control mx-2" min="2010-01-01" max="2050-12-31"
                            class="form-control form-number text-center" required>
                    </td>
                    <td class="text-center" style="width: 10%;">

                        <label for="end_date">Hasta:</label>
                        <input value='<?php echo $end; ?>' type="date" id="end_date" name="end_date"
                            class="form-control mx-2" min=" 2010-01-01" max="2050-12-31"
                            class="form-control form-number text-center" required>
                    </td>
                    <td class="text-center" style="width: 10%;">
                        <button class="btn btn-accept" type="submit"><span
                                class="glyphicon-btn-xl glyphicon-search"></span> Buscar </button></form>
                </table>


                <table class="table">
                    <tr>
                        <th class="text-center" style="width: 100%;">Info a Buscar:</th>
                    </tr>
                </table>

                </div>
                    <div class="panel-body">
                        <?php
                        $condition		.=	"1";
                        $area  = remove_junk(ucfirst($user['user_dept']));
                        //Main query
                        $pages = new Paginator;
                        $pages->default_ipp = 10;
                        $sql_forms = $box_rem = $db->query
                        ("SELECT DISTINCT id FROM cierre_formato WHERE place = '{$place}' AND select_type = '{$select_type}' AND last_move BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59' ORDER BY last_move DESC");
                        $pages->items_total = $sql_forms->num_rows;
                        $pages->mid_range = 9;
                        $pages->paginate();
                        $result	=	$db->query
                        ("SELECT a.id, a.last_move, a.select_type, p.place, a.fecha_inicio, a.fecha_final, a.file_path1, a.file_path2
                            FROM cierre_formato a
                            LEFT JOIN places p ON a.place = p.id
                            WHERE a.place = {$place} AND a.select_type = '{$select_type}' AND a.last_move BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
                            GROUP BY a.last_move DESC".$pages->limit."");
                        ?>
                        <table class="table">
                            <td class="text-left" style="width: 10%;">
                                <div>
                                    <div>
                                        <?php if($pages->items_total > 0) { ?>
                                        <?php echo $pages->display_pages();?>
                                        <?php echo $pages->display_items_per_page();?>
                                        <?php echo $pages->display_jump_menu(); ?>
                                        <?php }?>
                                    </div>
                                </div>
                            </td>
                        </table>
                        <table class="table table-bordered table-striped">
                            <thead>
                            <tr>
                                    <th class="text-center" style="width: 1%;">id del sistema</th>
                                    <th class="text-center" style="width: 5%;">Fecha de Registro:</th>
                                    <th class="text-center" style="width: 5%;">Tipo de formato:</th>
                                    <th class="text-center" style="width: 5%;">Lugar de registro:</th>
                                    <th class="text-center" style="width: 2%;">Folio Inicio:</th>
                                    <th class="text-center" style="width: 2%;">Folio Final:</th>
                                    <th class="text-center" style="width: 2%;">Archivo de corte:</th>
                            </tr>
                            </thead>
                            <tbody>
                                <?php 
                                if($pages->items_total>0){
                                $n  =   1;
                                while($alm = $result->fetch_assoc()){ 
                                        if($alm['select_type'] === '1'){
                                        $con = 'FORMATO ÚNICO';
                                        }elseif($alm['select_type'] === '2'){
                                        $con = 'FORMATO HOMOLOGADO';
                                        }
                                ?>
                                    <tr>
                                            <td class="text-center"> <?php echo remove_junk($alm['id'])?></td>
                                            <td class="text-center"> <?php echo remove_junk($alm['last_move']); ?></td>
                                            <td class="text-center"> <?php echo $con; ?></td>
                                            <td class="text-center"> <?php echo remove_junk($alm['place'])?></td>
                                            <td class="text-center"> <?php echo remove_junk($alm['fecha_inicio'])?></td>
                                            <td class="text-center"> <?php echo remove_junk($alm['fecha_final']); ?></td>
                                            <td class="text-center" <?php //Funcion de Botones?>>
                                            <a href="10-view_doc_end?id=<?php echo (int)$alm['id'];?>&instance=1"  title="Ver Archivo" data-toggle="tooltip"><span class="glyphicon glyphicon-file"></span></a>
                                            <a href="10-view_doc_end?id=<?php echo (int)$alm['id'];?>&instance=2"  title="Ver Archivo" data-toggle="tooltip"><span class="glyphicon glyphicon-file"></span></a>
                                            <a href="10-doc_ver?start_date=<?php print_r($alm['fecha_inicio'])?>&end_date=<?php print_r($alm['fecha_final'])?>&select_type=<?php echo (int)$alm['select_type'];?>"  title="Ver datos" data-toggle="tooltip"><span class="glyphicon glyphicon-search"></span></a>
                                            <a href="10-admin_control_total?del_pago=<?php echo (int)$alm['id'];?>&select_type=<?php echo (int)$select_type;?>&data30=<?php echo (int)$mun;?>&data19=<?php echo (int)$place;?>&start_date=<?php echo $start;?>&end_date=<?php echo $end;?>&help=4"
                                                class="btn btn-danger btn-xs" title="Eliminar" data-toggle="tooltip"
                                                onclick="return confirm('¿Eliminar este registro de forma permanente? Esta acción no se puede deshacer.');"><span class="glyphicon-btn-s glyphicon-trash"></span></a>

                                            </td>
                                    </tr>
                                <?php 
                            }
                                }else{?>
                                <tr>
                                    <td colspan="13" align="center"><strong>No se Encontraron Resultados!</strong></td>
                                </tr>
                                <?php } ?>
                                <?php if($select_type === NULL OR $select_type === '' OR $select_type === 0): ?>
                                <tr>
                                    <td colspan="13" align="center"><strong>No se Encontraron Resultados!</strong></td>
                                </tr>
                                <?php endif?>
                            </tbody>
                        </table>
                        <form method="POST" data-no-loader>
                            <input type="hidden" name="start_date" value="<?php echo $start; ?>">
                            <input type="hidden" name="end_date" value="<?php echo $end; ?>">
                            <button class="pull-right   btn btn-accept" type="submit" name="download_excel">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 32 32">
                                    <g fill="currentColor">
                                        <path
                                            d="M25 5h-.17v2H25a1 1 0 0 1 1 1v20a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h.17V5H7a3 3 0 0 0-3 3v20a3 3 0 0 0 3 3h18a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3" />
                                        <path d="M23 3h-3V0h-8v3H9v6h14zm-2 4H11V5h3V2h4v3h3z" />
                                        <path d="M10 13h12v2H10zm0 5h12v2H10zm0 5h12v2H10z" class="ouiIcon__fillSecondary" />
                                    </g>
                                </svg> Descargar Reporte Del <?php echo $tipos_formatos[$select_type] ?>
                            </button>
                            <button class="pull-right btn btn-accept" type="submit" name="download_excel_final">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 48 48">
                                    <defs>
                                        <mask id="SVGjWkfddWq">
                                            <g fill="none" stroke="#fff" stroke-linecap="round" stroke-width="4">
                                                <path stroke-linejoin="round"
                                                    d="M8 15V6a2 2 0 0 1 2-2h28a2 2 0 0 1 2 2v36a2 2 0 0 1-2 2H10a2 2 0 0 1-2-2v-9" />
                                                <path d="M31 15h3m-6 8h6m-6 8h6" />
                                                <path fill="#555555" stroke-linejoin="round" d="M4 15h18v18H4z" />
                                                <path stroke-linejoin="round" d="m10 21l6 6m0-6l-6 6" />
                                            </g>
                                        </mask>
                                    </defs>
                                    <path fill="currentColor" d="M0 0h48v48H0z" mask="url(#SVGjWkfddWq)" />
                                </svg> Descargar Reporte Del Mes
                            </button>
                        </form>

                    </div>
            <?php endif; ?>
            <?php if($help === '5'):?>

                <div class="panel-body">
                    <?php
                            $condition		.=	"1"; 
                            //Main query
                            $pages = new Paginator;
                            $pages->default_ipp = 10;
                                $sql_forms = $box_rem = $db->query
                                ("SELECT DISTINCT id FROM formato_almacen a WHERE a.lugar = {$place} AND a.select_type = {$select_type} AND a.date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59' GROUP BY a.id ASC");
                            $pages->items_total = $sql_forms->num_rows;
                            $pages->mid_range = 9;
                            $pages->paginate();	
                            $result	=	$db->query
                            ("SELECT * FROM formato_almacen a WHERE a.lugar = {$place} AND a.select_type = {$select_type} AND a.date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59' GROUP BY a.fo_homo ASC ".$pages->limit.""); 

                        ?>
                    <table class="table">
                        <td class="text-left" style="width: 10%;">
                            <div>
                                <div>
                                    <?php if($pages->items_total > 0) { ?>
                                    <?php echo $pages->display_pages();?>
                                    <?php echo $pages->display_items_per_page();?>
                                    <?php echo $pages->display_jump_menu(); ?>
                                    <?php }?>
                                </div>
                            </div>
                        </td>
                    </table>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <?php if($select_type === '1'): ?>
                            <tr>
                                <th class="text-center" style="width: 1%;">#</th>
                                <th class="text-center" style="width: 10%;">FECHA DE REGISTRO:</th>
                                <th class="text-center" style="width: 10%;">Numero de Folio:</th>
                                <th class="text-center" style="width: 20%;">TIPO DE REGISTRO:</th>
                                <th class="text-center" style="width: 5%;">INGRESO/SUBSIDIO:</th>
                                <th class="text-center" style="width: 10%;">INSTITUCIÓN BANCARIA:</th>
                                <th class="text-center" style="width: 10%;">No. De Referencia Bancaria y/o Oficio:</th>
                                <th class="text-center" style="width: 10%;">FECHA DE DEPÓSITO:</th>
                                <th class="text-center" style="width: 10%;">Acciones:</th>

                            </tr>
                            <?php endif;?>

                            <?php if($select_type === '2'): ?>
                            <tr>
                                <th class="text-center" style="width: 1%;">#</th>
                                <th class="text-center" style="width: 10%;">FECHA DE REGISTRO:</th>
                                <th class="text-center" style="width: 5%;">No. DE FOLIO HOMOLOGADO:</th>
                                <th class="text-center" style="width: 20%;"> FOLIO SISTEMA :</th>
                                <th class="text-center" style="width: 20%;"> FOLIO FORMATO ÚNICO (NAC):</th>
                                <th class="text-center" style="width: 20%;">TIPO DE REGISTRO:</th>
                                <th class="text-center" style="width: 5%;">INGRESO/SUBSIDIO:</th>
                                <th class="text-center" style="width: 10%;">INSTITUCIÓN BANCARIA:</th>
                                <th class="text-center" style="width: 10%;">No. De Referencia Bancaria y/o Oficio:</th>
                                <th class="text-center" style="width: 10%;">FECHA DE DEPÓSITO:</th>
                                <th class="text-center" style="width: 10%;">Acciones:</th>


                            </tr>
                            <?php endif;?>
                            <?php if($select_type === '3'): ?>
                            <tr>
                                <th class="text-center" style="width: 1%;">#</th>
                                <th class="text-center" style="width: 10%;">FECHA DE REGISTRO:</th>
                                <th class="text-center" style="width: 20%;">TIPO DE REGISTRO:</th>
                                <th class="text-center" style="width: 5%;">INGRESO/SUBSIDIO:</th>
                                <th class="text-center" style="width: 10%;">INSTITUCIÓN BANCARIA:</th>
                                <th class="text-center" style="width: 10%;">No. De Referencia Bancaria y/o Oficio:</th>
                                <th class="text-center" style="width: 10%;">FECHA DE DEPÓSITO:</th>
                                <th class="text-center" style="width: 10%;">Acciones:</th>

                            </tr>
                            <?php endif;?>
                        </thead>
                        <tbody>
                            <?php 
                                if($pages->items_total>0){
                                $n  =   1;
                                while($val = $result->fetch_assoc()){ 
                            ?>
                            <tr>
                                <?php if($select_type === '1'): ?>

                                <td class="text-center"> <?php echo count_id();?></td>
                                <td class="text-center"> <?php echo remove_junk($val['date_reg']); ?></td>
                                <td class="text-center"> <?php echo remove_junk($val['fo_homo']);?></td>
                                <td class="text-center"> <?php echo remove_junk($formatoUnico[$val['registro']]); ?></td>
                                <td class="text-center"> <?php echo remove_junk($val['precio']); ?></td>
                                <td class="text-center"> <?php echo remove_junk($val['banca']); ?></td>
                                <td class="text-center"> <?php echo remove_junk($val['Ref_Banca']); ?></td>
                                <td class="text-center"> <?php echo remove_junk($val['date_dept']); ?></td>
                                <td class="text-center" <?php //Funcion de Botones?>>

                                    <a href="10-edit_registry?select=<?php echo (int)$val['select_type'];?>&id=<?php echo (int)$val['id'];?>"
                                        class="btn btn-warning btn-xs" title="Editar Archivo" data-toggle="tooltip"><span
                                            class="glyphicon-btn-s glyphicon-pencil"></span></a>
                                    <a href="10-admin_control_total?del=<?php echo (int)$val['id'];?>&select_type=<?php echo (int)$select_type;?>&data30=<?php echo (int)$mun;?>&data19=<?php echo (int)$place;?>&start_date=<?php echo $start;?>&end_date=<?php echo $end;?>&help=5"
                                        class="btn btn-danger btn-xs" title="Eliminar Folio" data-toggle="tooltip"
                                        onclick="return confirm('¿Eliminar este folio de forma permanente? Esta acción no se puede deshacer.');"><span
                                            class="glyphicon-btn-s glyphicon-trash"></span></a>
                                    <?php if($val['id_ticket'] !== NULL): ?>
                                    <a href="10-view_doc_end_admin?id=<?php echo (int)$val['id_ticket'];?>&instance=2&place=<?php echo $place;?>"
                                        class="btn btn-info btn-xs" title="Archivo Dos" data-toggle="tooltip"><span
                                            class="glyphicon glyphicon-file"></span></a>
                                    <?php endif ?>
                                </td>

                                <?php endif ?>
                                <?php if($select_type === '2'): ?>

                                <td class="text-center"> <?php echo count_id();?></td>
                                <td class="text-center"> <?php echo remove_junk($val['date_reg']); ?></td>
                                <td class="text-center"> <?php echo remove_junk($val['fo_homo']);?></td>
                                <td class="text-center"> <?php echo remove_junk($val['fo_sis']); ?></td>
                                <td class="text-center"> <?php echo remove_junk($val['fo_uni']);?></td>
                                <td class="text-center"> <?php print_r($totalDocName[$val['registro']]['Name']); ?></td>
                                <td class="text-center"> <?php echo remove_junk($val['precio']); ?></td>
                                <td class="text-center"> <?php echo remove_junk($val['banca']); ?></td>
                                <td class="text-center"> <?php echo remove_junk($val['Ref_Banca']); ?></td>
                                <td class="text-center"> <?php echo remove_junk($val['date_dept']); ?></td>
                                <td class="text-center" <?php //Funcion de Botones?>>

                                    <a href="10-edit_registry?select=<?php echo (int)$val['select_type'];?>&id=<?php echo (int)$val['id'];?>"
                                        class="btn btn-warning btn-xs" title="Editar Archivo" data-toggle="tooltip"><span
                                            class="glyphicon-btn-s glyphicon-pencil"></span></a>
                                    <a href="10-admin_control_total?del=<?php echo (int)$val['id'];?>&select_type=<?php echo (int)$select_type;?>&data30=<?php echo (int)$mun;?>&data19=<?php echo (int)$place;?>&start_date=<?php echo $start;?>&end_date=<?php echo $end;?>&help=5"
                                        class="btn btn-danger btn-xs" title="Eliminar Folio" data-toggle="tooltip"
                                        onclick="return confirm('¿Eliminar este folio de forma permanente? Esta acción no se puede deshacer.');"><span
                                            class="glyphicon-btn-s glyphicon-trash"></span></a>
                                    <?php if($val['id_ticket'] !== NULL): ?>
                                    <a href="10-view_doc_end_admin?id=<?php echo (int)$val['id_ticket'];?>&instance=2&place=<?php echo $place;?>"
                                        class="btn btn-info btn-xs" title="Archivo Dos" data-toggle="tooltip"><span
                                            class="glyphicon glyphicon-file"></span></a>
                                    <?php endif ?>
                                </td>

                                <?php endif ?>
                                <?php if($select_type === '3'): ?>

                                <td class="text-center"> <?php echo count_id();?></td>
                                <td class="text-center"> <?php echo remove_junk($val['date_reg']); ?></td>
                                <td class="text-center">
                                    <?php print_r($totalDocNameAnotById[$val['registro']]['name_doc'] ?? ''); ?>
                                </td>
                                <td class="text-center"> <?php echo remove_junk($val['precio']); ?></td>
                                <td class="text-center"> <?php echo remove_junk($val['banca']); ?></td>
                                <td class="text-center"> <?php echo remove_junk($val['Ref_Banca']); ?></td>
                                <td class="text-center"> <?php echo remove_junk($val['date_dept']); ?></td>

                                <td class="text-center" <?php //Funcion de Botones?>>
                                    <a href="10-edit_registry?select=<?php echo (int)$val['select_type'];?>&id=<?php echo (int)$val['id'];?>"
                                        class="btn btn-warning btn-xs" title="Editar Archivo" data-toggle="tooltip"><span
                                            class="glyphicon-btn-s glyphicon-pencil"></span></a>
                                    <a href="10-admin_control_total?del=<?php echo (int)$val['id'];?>&select_type=<?php echo (int)$select_type;?>&data30=<?php echo (int)$mun;?>&data19=<?php echo (int)$place;?>&start_date=<?php echo $start;?>&end_date=<?php echo $end;?>&help=<?php echo (int)$help;?>"
                                        class="btn btn-danger btn-xs" title="Eliminar Folio" data-toggle="tooltip"
                                        onclick="return confirm('¿Eliminar este folio de forma permanente? Esta acción no se puede deshacer.');"><span
                                            class="glyphicon-btn-s glyphicon-trash"></span></a>
                                </td>
                                <?php endif ?>

                            </tr>
                            <?php 
                        }
                            }else{?>
                            <tr>
                                <td colspan="13" align="center"><strong>No se Encontraron Resultados!</strong></td>
                            </tr>
                            <?php } ?>
                            <?php if($select_type === NULL OR $select_type === '' OR $select_type === 0): ?>
                            <tr>
                                <td colspan="13" align="center"><strong>No se Encontraron Resultados!</strong></td>
                            </tr>
                            <?php endif?>
                        </tbody>
                    </table>
                    <form method="POST" data-no-loader>
                        <input type="hidden" name="start_date" value="<?php echo $start; ?>">
                        <input type="hidden" name="end_date" value="<?php echo $end; ?>">
                        <button class="pull-right   btn btn-accept" type="submit" name="download_excel">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 32 32">
                                <g fill="currentColor">
                                    <path
                                        d="M25 5h-.17v2H25a1 1 0 0 1 1 1v20a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h.17V5H7a3 3 0 0 0-3 3v20a3 3 0 0 0 3 3h18a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3" />
                                    <path d="M23 3h-3V0h-8v3H9v6h14zm-2 4H11V5h3V2h4v3h3z" />
                                    <path d="M10 13h12v2H10zm0 5h12v2H10zm0 5h12v2H10z" class="ouiIcon__fillSecondary" />
                                </g>
                            </svg> Descargar Reporte Del <?php echo $tipos_formatos[$select_type] ?>
                        </button>
                        <button class="pull-right btn btn-accept" type="submit" name="download_excel_final">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 48 48">
                                <defs>
                                    <mask id="SVGjWkfddWq">
                                        <g fill="none" stroke="#fff" stroke-linecap="round" stroke-width="4">
                                            <path stroke-linejoin="round"
                                                d="M8 15V6a2 2 0 0 1 2-2h28a2 2 0 0 1 2 2v36a2 2 0 0 1-2 2H10a2 2 0 0 1-2-2v-9" />
                                            <path d="M31 15h3m-6 8h6m-6 8h6" />
                                            <path fill="#555555" stroke-linejoin="round" d="M4 15h18v18H4z" />
                                            <path stroke-linejoin="round" d="m10 21l6 6m0-6l-6 6" />
                                        </g>
                                    </mask>
                                </defs>
                                <path fill="currentColor" d="M0 0h48v48H0z" mask="url(#SVGjWkfddWq)" />
                            </svg> Descargar Reporte Del Mes
                        </button>
                    </form>

                </div>
            <?php endif; ?>
        </div>

    </div>
    <?php if($place != NUll): ?>
    <script>
    setMunicipios()
    </script>
    <?php endif; ?>

    <?php include_once('layouts/footer.php'); ?>