<?php
  $page_title = 'Finalizados';
  require_once('includes/load.php');
  use PhpOffice\PhpSpreadsheet\Spreadsheet;
  use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
  use PhpOffice\PhpSpreadsheet\Cell\DataType;
  use PhpOffice\PhpSpreadsheet\Style\Alignment;
  use PhpOffice\PhpSpreadsheet\Style\Border;
  use PhpOffice\PhpSpreadsheet\Style\Fill;

  page_require_level(9);
  $user = current_user();
  $place = remove_junk(ucfirst($user['pla_us']));
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));

  $start = $_GET['start_date'];
  $end = $_GET['end_date'];
  $select_type = $_GET['select_type'];

  $data_4 = $_GET['data-4'];
  $data_5 = $_GET['data-5'];
  $data_6 = $_GET['data-6'];

  $nombre_doc = get_name_doc();

  // $prueb = lookup_disc('11', $place, $select_type, $start, $end);

  $formatoUnico= ["","FORMATO ÚNICO PAGADO", "FORMATO ÚNICO CANCELADO",  "FORMATO ÚNICO EXCENTO", "","", "","", "","", "","FORMATO ÚNICO EXCENTO", "","", "","", "","", "",];

?>


<?php
if (isset($_POST['edit_total'])) {
    global $db;
    $sql  = "UPDATE formato_almacen";
    $sql .=" SET banca = '{$data_4}', Ref_Banca = '{$data_5}', date_dept = '{$data_6}'";  
    $sql .=" where lugar = {$place} and select_type = {$select_type} and date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59';";
    $db->query($sql);


    $session->msg("s", "Datos bancarios de las fechas {$start} a {$end} editados");

    redirect('10-control_reception_neo?select_type='.$select_type);
}
?>  
<?php include_once('layouts/header.php'); ?>

<div class="row">
<div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-level-up"></span>
      <span>Editar Datos Bancarios Por Fecha </span>
    </strong>
    <div class="pull-right">
      <a href="10-control_reception_neo?select_type=<?php echo $select_type ?>" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>

    </div>
    </div>   
<div class="mb-3">

    <table class="table">
      <tr><th class="text-center" style="width: 100%;">Info a Buscar:</th></tr>
    </table>
  <table>
  <form id="rangeForm" class="form-inline text-center">
        <td class="text-center" style="width: 10%;">
          <label for="data-4">INSTITUCIÓN BANCARIA:</label>
          <input value="<?php echo $data_4 ?>" id="data-4" type="text" class="form-control text-center" name="data-4" placeholder="Banamex, Afirme, etc" title="Nombre de Insititucion Bancaria" data-toggle="tooltip" >
        </td>
      <td class="text-center" style="width: 1%;"></td>

        <td class="text-center" style="width: 10%;">
          <label for="data-6">No. De Referencia Bancaria y/o Oficio:</label>
          <input value="<?php echo $data_5 ?>" id="data-5" type="text" class="form-control form-number text-center" name="data-5" placeholder="####...." title="Numero de Referencia del Banco" data-toggle="tooltip" >
        </td>
      <td class="text-center" style="width: 1%;"></td>

        <td class="text-center" style="width: 5%;">
          <label for="data-6" class="control-label">Fecha de Deposito:</label><br>
          <input value="<?php echo $data_6 ?>" id="data-6" name="data-6" type="date" id="end" value="" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center">
        </td>
   </table>
        
    <table class="table">
      <td class="text-center" style="width: 1%;"></td>

      <td class="text-center" style="width: 10%;">
        <label for="start_date">Desde:</label>
        <!-- <input value="<?php echo $start ?>" type="date" id="start_date" name="start_date" class="form-control mx-2" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required> -->
        <input value="<?php echo $start ?>" id="start_date" name="start_date" type="text" class="form-control text-center" placeholder="" title="Nombre de Insititucion Bancaria" data-toggle="tooltip" >

      </td>
      <td class="text-center" style="width: 1%;"></td>
      <td class="text-center" style="width: 10%;">
        <label for="end_date">Hasta:</label>
        <!-- <input value="<?php echo $end ?>" type="date" id="end_date" name="end_date" class="form-control mx-2 min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>    -->
        <input value="<?php echo $end ?>" id="end_date" name="end_date" type="text" class="form-control text-center" placeholder="" title="Nombre de Insititucion Bancaria" data-toggle="tooltip" >

      </td>    
        <input type="hidden" name="select_type" value="<?php echo $select_type; ?>">   
      <td class="text-center" style="width: 1%;"></td>

    </table>




   
    <table class="table">
          <td class="text-right" style="width: 20%;"></td>

    <td class="text-right" style="width: 1%;">
      <button class="btn btn-accept" type="submit" ><span class="glyphicon-btn-xl glyphicon-search"></span> Buscar </button>
      </form>
    </td>
    <td class="text-right" style="width: 1%;">
    <form method="post" enctype="multipart/form-data" class="form-inline">

    <?php if(($data_6 === NULL and $data_5 == NULL and $data_4 === NULL and $end === NULL and $start === NULL)): ?>
    <input type="hidden" name="start_date" value="<?php echo $start; ?>">
    <input type="hidden" name="end_date" value="<?php echo $end; ?>">
    <input type="hidden" name="data-4" value="<?php echo $data_4; ?>">
    <input type="hidden" name="data-5" value="<?php echo $data_5; ?>">
    <input type="hidden" name="data-6" value="<?php echo $data_6; ?>">
    <button class="pull-right btn btn-warning" disabled>
      <span class="glyphicon-btn-xl glyphicon-share-alt"></span> Actualizar datos
    </button>
    <?php else: ?>
    <button class="pull-right btn btn-warning" type="submit" name="edit_total">
      <span class="glyphicon-btn-xl glyphicon-share-alt"></span> Actualizar datos
    </button>
    <?php endif ?>

    </form>
    </td>
    </table>

</table>
    <table class="table">
      <tr><th class="text-center" style="width: 100%;">Tabla de registros:</th></tr>
    </table>
</div>


    <table class="table">
    <div class="panel-body">
    <?php
      $condition		.=	"1"; 
      $area  = remove_junk(ucfirst($user['user_dept']));
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
      if($select_type === '1'){
        $sql_forms = $box_rem = $db->query
        ("SELECT DISTINCT id FROM formato_almacen a WHERE a.lugar = {$place} AND a.select_type = {$select_type} AND a.date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59' GROUP BY a.fo_homo DESC");
      }elseif($select_type === '2'){
        $sql_forms = $box_rem = $db->query
        ("SELECT DISTINCT id FROM formato_almacen a WHERE a.lugar = {$place} AND a.select_type = {$select_type} AND a.date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59' GROUP BY a.fo_homo DESC");      
      }
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();	
      if($select_type === '1'){
      $result	=	$db->query
      ("SELECT * FROM formato_almacen a WHERE a.lugar = {$place} AND a.select_type = {$select_type} AND a.date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59' GROUP BY a.fo_homo DESC".$pages->limit."
      "); 
      }elseif($select_type === '2'){
      $result	=	$db->query
      ("SELECT * FROM formato_almacen a WHERE a.lugar = {$place} AND a.select_type = {$select_type} AND a.date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59' GROUP BY a.fo_homo DESC".$pages->limit."
      ");    
      }     

    ?>
    <div>
      <td class="text-left" style="width: 10%;">

      <div>
        <?php if($pages->items_total > 0) { ?>
        <?php echo $pages->display_pages();?>
        <?php echo $pages->display_items_per_page();?>
        <?php echo $pages->display_jump_menu(); ?>
        <?php }?>
      </div>
        </td>
    </div>
        </table>

		<table class="table table-bordered table-striped">
			<thead>
				<tr>
          <th class="text-center" style="width: 1%;">#</th>
          <th class="text-center" style="width: 10%;">FECHA DE REGISTRO:</th>
          <?php if($select_type = '1'): ?>
          <?php elseif($select_type = '2'): ?>
          <th class="text-center" style="width: 10%;">No. DE FOLIO HOMOLOGADO:</th>
          <?php endif ?>

          <th class="text-center" style="width: 20%;"> FOLIO SISTEMA :</th>
          <th class="text-center" style="width: 20%;"> FOLIO FORMATO ÚNICO (NAC):</th>
          <th class="text-center" style="width: 20%;">TIPO DE REGISTRO:</th>
          <th class="text-center" style="width: 5%;">INGRESO/SUBSIDIO:</th>
          <th class="text-center" style="width: 10%;">INSTITUCIÓN BANCARIA:</th>
          <th class="text-center" style="width: 10%;">No. De Referencia Bancaria y/o Oficio:</th>
          <th class="text-center" style="width: 10%;">FECHA DE DEPÓSITO:</th>
          <th class="text-center" style="width: 10%;">Acciones:</th>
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
            <?php if($select_type = '1'): ?>
            <?php elseif($select_type = '2'): ?>
              <td class="text-center">  <?php echo remove_junk($val['fo_homo']);?></td>
            <?php endif ?>
            <td class="text-center">  <?php echo remove_junk($val['fo_sis']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['fo_uni']);?></td>
            <?php if($select_type = '1'): ?>
            <td class="text-center">  <?php echo remove_junk($formatoUnico[$val['registro']]); ?></td>
            <?php elseif($select_type = '2'): ?>
            <td class="text-center">  <?php echo remove_junk($val['registro']); ?></td>
            <?php endif ?>
            <td class="text-center">  <?php echo remove_junk($val['precio']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['banca']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['Ref_Banca']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['date_dept']); ?></td>

            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="10-edit_registry?select=<?php echo (int)$val['select_type'];?>&id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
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
    <table class="table">
      <td class="text-right" style="width: 10%;">
        </td>

    </table>

    </div>
    </div>



</div>
  <?php include_once('layouts/footer.php'); ?>