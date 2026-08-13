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

  page_require_level(9);
  $user = current_user();
  $place = remove_junk(ucfirst($user['pla_us']));
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $mes_esp = ["","enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"];

  $start = $_GET['start_date'];
  $end = $_GET['end_date'];

  $select_type = $_GET['select_type'];
  $nombre_doc = get_name_doc();
  $formatoUnico= ["","FORMATO ÚNICO PAGADO", "FORMATO ÚNICO CANCELADO",  "FORMATO ÚNICO EXENTO"];

?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
<div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-level-up"></span>
      <span>Documentos Finalizados <?php echo $prueb ?> </span>
    </strong>
    <div class="pull-right">
      <a href="10-control_cierre" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>

    </div>
    </div>   
<div class="mb-3">
  <form id="rangeForm" class="form-inline text-center">

    <label for="start_date">Desde:</label>
    <input value="<?php echo $start ?>" type="number" id="start_date" name="start_date" class="form-control mx-2" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" disabled>
    
    <label for="end_date">Hasta:</label>
    <input value="<?php echo $end ?>" type="number" id="end_date" name="end_date" class="form-control mx-2 min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" disabled>   

    <input type="hidden" name="select_type" value="<?php echo $select_type; ?>">   

</div>
    <div class="panel-body">
    <?php
      $condition		.=	"1"; 
      $area  = remove_junk(ucfirst($user['user_dept']));
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      if($select_type === '1'){
        $sql_forms = $box_rem = $db->query
        ("SELECT DISTINCT id FROM formato_almacen a WHERE a.lugar = {$place} AND a.select_type = {$select_type} AND a.fo_homo BETWEEN '{$start}' AND '{$end}' GROUP BY a.fo_homo ASC");
      }elseif($select_type === '2'){
        $sql_forms = $box_rem = $db->query
        ("SELECT DISTINCT id FROM formato_almacen a WHERE a.lugar = {$place} AND a.select_type = {$select_type} AND a.fo_homo BETWEEN '{$start}' AND '{$end}' GROUP BY a.fo_homo ASC");      
      }
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	
      if($select_type === '1'){
      $result	=	$db->query
      ("SELECT * FROM formato_almacen a WHERE a.lugar = {$place} AND a.select_type = {$select_type} AND a.fo_homo BETWEEN '{$start}' AND '{$end}' GROUP BY a.fo_homo ASC ".$pages->limit."
      "); 
      }elseif($select_type === '2'){
      $result	=	$db->query
      ("SELECT * FROM formato_almacen a WHERE a.lugar = {$place} AND a.select_type = {$select_type} AND a.fo_homo BETWEEN '{$start}' AND '{$end}' GROUP BY a.fo_homo ASC ".$pages->limit."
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
          <th class="text-center" style="width: 1%;">#</th>
          <th class="text-center" style="width: 10%;">FECHA DE REGISTRO:</th>
          <?php if($select_type === '1'): ?>
          <th class="text-center" style="width: 10%;">Numero de Folio:</th>
          <?php elseif($select_type === '2'): ?>
          <th class="text-center" style="width: 5%;">No. DE FOLIO HOMOLOGADO:</th>
          <th class="text-center" style="width: 20%;"> FOLIO SISTEMA :</th>
          <?php endif ?>
          <?php if($select_type === '1'): ?>
          <?php elseif($select_type === '2'): ?>
          <th class="text-center" style="width: 20%;"> FOLIO FORMATO ÚNICO (NAC):</th>
          <?php endif ?>
          <th class="text-center" style="width: 20%;">TIPO DE REGISTRO:</th>
          <th class="text-center" style="width: 5%;">INGRESO/SUBSIDIO:</th>
          <th class="text-center" style="width: 10%;">INSTITUCIÓN BANCARIA:</th>
          <th class="text-center" style="width: 10%;">No. De Referencia Bancaria y/o Oficio:</th>
          <th class="text-center" style="width: 10%;">FECHA DE DEPÓSITO:</th>
          <th class="text-center" style="width: 10%;">editar:</th>
				</tr>
			</thead>
			<tbody>
				<?php 
          if($pages->items_total>0){
          $n  =   1;
          while($val = $result->fetch_assoc()){ 
				?>
				<tr>
					
        <td class="text-center">  <?php echo count_id();?></td>
            <?php //<td class="text-center">  <span class="label <x?php $typedoc = find_t_doc_Δ($val['file_type_doc']); foreach ($typedoc as $tdoc): echo remove_junk($tdoc['label_type']); ?x>"><x?php echo remove_junk($tdoc['name_tipo']); endforeach;?x></span></td>  ?>
            <td class="text-center">  <?php echo remove_junk($val['date_reg']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['fo_homo']);?></td>
            <?php if($select_type === '1'): ?>
            <?php elseif($select_type === '2'): ?>
            <td class="text-center">  <?php echo remove_junk($val['fo_sis']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['fo_uni']);?></td>
            <?php endif ?>

            <?php if($select_type === '1'): ?>
            <td class="text-center">  <?php echo remove_junk($formatoUnico[$val['registro']]); ?></td>
            <?php elseif($select_type === '2'): ?>
            <td class="text-center">  <?php print_r($nombre_doc[$val['registro']]['Name']); ?></td>
            <?php endif ?>
            <td class="text-center">  <?php echo remove_junk($val['precio']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['banca']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['Ref_Banca']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['date_dept']); ?></td>

            <td class="text-center" <?php //Funcion de Botones?>>
                <a href="10-edit_registry?select=<?php echo (int)$val['select_type'];?>&id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
              <?php if($val['id_ticket'] !== NULL): ?>
                <a href="10-view_doc_end_admin?id=<?php echo (int)$val['id_ticket'];?>&instance=2&place=<?php echo $place;?>" class="btn btn-warning btn-xs" title="Archivo Dos" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-file"></span></a>
                    <?php endif ?>            
            </td>
				</tr>
				<?php 
					}
				}else{?>
        <tr>
					<td colspan="13" align="center"><strong>No se Encontraron Resultados!</strong></td>
				</tr>
				<?php } ?>
			</tbody>
		</table>

    </div>
    </div>



</div>
  <?php include_once('layouts/footer.php'); ?>