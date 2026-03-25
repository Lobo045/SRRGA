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
  $nombre_doc = get_name_doc();

  $prueb = lookup_disc('11', $place, $select_type, $start, $end);
  $formatoUnico= ["","FORMATO ÚNICO PAGADO", "FORMATO ÚNICO CANCELADO",  "FORMATO ÚNICO EXCENTO"];

?>


<?php
if (isset($_POST['download_excel'])) {
  if (ob_get_length()) ob_end_clean();

  if($select_type === '2'){
    // ==============================
    // Hoja 1: Documentos Finalizados
    // ==============================

    $query_finalizados = "
      SELECT id, date_reg, fo_homo, fo_sis, fo_uni, registro, precio, banca, Ref_Banca, date_dept
      FROM formato_almacen
        WHERE lugar = {$place}
        AND select_type = {$select_type}
        AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
      ORDER BY fo_homo DESC
    ";

    $result_finalizados = $db->query($query_finalizados);

    $spreadsheet = new Spreadsheet();
    $sheet1 = $spreadsheet->getActiveSheet();
    $sheet1->setTitle('Documentos Finalizados');

    $headers = ['Fecha Registro', 'Folio Homologado', 'Folio Sistema', 'Folio Único (NAC)', 'Registro', 'Precio', 'Banca', 'Referencia Bancaria', 'Fecha Depósito'];
    $col = 'A';
    foreach ($headers as $header) {
      $sheet1->setCellValue($col . '1', $header);
      $col++;
    }

    $rowNum = 2;
    $count = 1;
    while ($row = $result_finalizados->fetch_assoc()) {
        $sheet1->getStyle('G2:G' . $rowNum)
        ->getNumberFormat()
        ->setFormatCode('#,##0.00');
      $num_reg = $row['registro'];
      $sheet1->setCellValue('A' . $rowNum, $row['date_reg']);
      $sheet1->setCellValueExplicit('B' . $rowNum, $row['fo_homo'], DataType::TYPE_STRING);
      $sheet1->setCellValueExplicit('C' . $rowNum, $row['fo_sis'], DataType::TYPE_STRING);
      $sheet1->setCellValueExplicit('D' . $rowNum, $row['fo_uni'], DataType::TYPE_STRING);
      $sheet1->setCellValue('E' . $rowNum, $nombre_doc[$num_reg]['Name']);

      // Precio como número
      $sheet1->setCellValue('F' . $rowNum, floatval($row['precio']));

      $sheet1->setCellValue('G' . $rowNum, $row['banca']);
      $sheet1->setCellValueExplicit('H' . $rowNum, $row['Ref_Banca'], DataType::TYPE_STRING);
      $sheet1->setCellValue('I' . $rowNum, $row['date_dept']);
      $rowNum++;
    }

    foreach (range('A', 'K') as $col) {
      $sheet1->getColumnDimension($col)->setAutoSize(true);
    }

    // ==============================
    // Hoja 2: Documentos Cancelados
    // ==============================
    $query_cancelados = "
      SELECT id, date_reg, fo_homo, fo_sis, fo_uni, registro, precio, banca, Ref_Banca, date_dept, cancel
      FROM formato_almacen
      WHERE lugar = {$place}
        AND select_type = {$select_type}
        AND registro = 22
        AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
      ORDER BY fo_homo DESC
    ";

    $result_cancelados = $db->query($query_cancelados);
    $sheet2 = $spreadsheet->createSheet();
    $sheet2->setTitle('Documentos Cancelados');

    $headers = ['FECHA DE MOVIMIENTO',	'No. DE FOLIO FORMATO Homologado' ,'TIPO DE MOVIMIENTO' , 'CANCELADO'];

    $col = 'A';
    foreach ($headers as $header) {
      $sheet2->setCellValue($col . '1', $header);
      $col++;
    }

    $rowNum = 2;
    $count = 1;
    while ($row = $result_cancelados->fetch_assoc()) {
      $sheet2->getStyle('G2:G' . $rowNum)
        ->getNumberFormat()
        ->setFormatCode('#,##0.00');
      $num_reg = $row['registro'];
      $sheet2->setCellValue('A' . $rowNum, $row['date_reg']);
      $sheet2->setCellValueExplicit('B' . $rowNum, $row['fo_homo'], DataType::TYPE_STRING);
      $sheet2->setCellValue('C' . $rowNum, $nombre_doc[$num_reg]['Name']);
      $sheet2->setCellValue('D' . $rowNum, $row['cancel']);
      $rowNum++;
    }
    

    foreach (range('A', 'K') as $col) {
      $sheet2->getColumnDimension($col)->setAutoSize(true);
    }
    // =================================
    // Hoja 3: Estadisitca de documentos
    // =================================

    $query_estadisiticas = "
      SELECT DISTINCT registro FROM formato_almacen
      WHERE lugar = {$place}
        AND select_type = {$select_type}
        AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
      ORDER BY registro ASC
    ";

    $result_estadisiticas = $db->query($query_estadisiticas);
    $sheet3 = $spreadsheet->createSheet();
    $sheet3->setTitle('Documentos Creados');


    $headers = ['Etiquetas de fila', 'CANTIDAD',	'PAGADAS', 	'EXENTAS', 	'CANCELADAS', 	'INGRESO', 	'SUBSIDIO'];  
    $col = 'A';
    foreach ($headers as $header) {
      $sheet3->setCellValue($col . '1', $header);
      $col++;
    }

      $total_cantidad = 0;
      $total_Pagadas = 0;
      $total_excentas  = 0;
      $canceladas  = 0;
      $total_ingresos  = 0;
      $total_subsidio  = 0;

    $rowNum = 2;
    $count = 1;
    while ($row = $result_estadisiticas->fetch_assoc()) {
      $num_reg = $row['registro'];

      $sheet3->setCellValue('A' . $rowNum, $nombre_doc[$num_reg]['Name']);
      
      $val = lookup_disc($row['registro'], $place, $select_type, $start, $end);

      $sheet3->setCellValue('B' . $rowNum, $val[0]['val']);
      $total_cantidad = $total_cantidad + (int)$val[0]['val'];

      if((int)$row['registro'] >= 1 and (int)$row['registro'] < 11){
      $val1 = lookup_disc_1($row['registro'], $place, $select_type, $start, $end);
      $sheet3->setCellValue('C' . $rowNum, $val1[0]['pagado']);
      $sheet3->setCellValue('F' . $rowNum, $val1[0]['total']);
      $total_Pagadas = $total_Pagadas + (int)$val1[0]['pagado'];
      $total_ingresos = $total_ingresos + (int)$val1[0]['total'];
      }
      if((int)$row['registro'] >= 11 and (int)$row['registro'] < 22){
      $val2 = lookup_disc_2($row['registro'], $place, $select_type, $start, $end);
      $sheet3->setCellValue('D' . $rowNum, $val2[0]['pagado']);
      $sheet3->setCellValue('G' . $rowNum, $val2[0]['total']);
      $total_excentas  = $total_excentas + (int)$val2[0]['pagado'];
      $total_subsidio  = $total_subsidio + (int)$val2[0]['total'];
      }
      if((int)$row['registro'] == 22){
      $sheet3->setCellValue('E' . $rowNum, $val[0]['val']);
      $canceladas  =  $canceladas  + (int)$val[0]['val'];
      }
      $rowNum++;
    }
      $sheet3->setCellValue('A' . $rowNum, 'TOTAL');
      $sheet3->setCellValue('B' . $rowNum, $total_cantidad);
      $sheet3->setCellValue('C' . $rowNum, $total_Pagadas);
      $sheet3->setCellValue('D' . $rowNum, $total_excentas);
      $sheet3->setCellValue('E' . $rowNum, $canceladas);
      $sheet3->setCellValue('F' . $rowNum, $total_ingresos);
      $sheet3->setCellValue('G' . $rowNum, $total_subsidio);


      foreach (range('A', 'G') as $col) {
      $sheet3->getColumnDimension($col)->setAutoSize(true);
    }
      $sheet3->getStyle('G2:G' . $rowNum)
      ->getNumberFormat()
      ->setFormatCode('#,##0.00');
      $sheet3->getStyle('F2:F' . $rowNum)
      ->getNumberFormat()
      ->setFormatCode('#,##0.00');
    // foreach (range('A', 'B') as $col) {
    //   $sheet3->getColumnDimension($col)->setAutoSize(true);
    // }
    // ==============================
    // Exportar el archivo
    // ==============================
    ob_clean();
    $filename = 'documentos_finalizados_y_cancelados_' . date('Ymd_His') . '.xlsx';
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
  }
elseif($select_type === '1'){ 
    // ==============================
    // Hoja 1: Documentos Finalizados
    // ==============================

    $query_finalizados = " SELECT * FROM formato_almacen WHERE 
      (select_type = 1 AND lugar = {$place} AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59')
      ORDER BY fo_homo DESC ";

    $result_finalizados = $db->query($query_finalizados);

    $spreadsheet = new Spreadsheet();
    $sheet1 = $spreadsheet->getActiveSheet();
    $sheet1->setTitle('Documentos Finalizados');

    // ======= ENCABEZADOS =======
    $headers = ['FECHA DE REGISTRO', 'FORMATO ÚNICO', 'CANTIDAD PAGADAS', 'CANTIDAD EXENTAS', 'CANCELADAS', 'INGRESO', 'SUBSIDIO', 'INSTITUCIÓN BANCARIA', 'REFERENCIA DEPÓSITO', 'FECHA DE DEPÓSITO'];
    $col = 'A';
    foreach ($headers as $header) {
        $sheet1->setCellValue($col . '1', $header);
        $col++;
    }

    // Estilo encabezado
    $headerStyle = [
        'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 12],
        'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'color' => ['rgb' => '4F81BD']],
        'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
        'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
    ];
    $sheet1->getStyle('A1:J1')->applyFromArray($headerStyle);

    $rowNum = 2;
    while ($row = $result_finalizados->fetch_assoc()) {
        $sheet1->setCellValue('A' . $rowNum, $row['date_reg']);
        $sheet1->setCellValueExplicit('B' . $rowNum, $row['fo_homo'], DataType::TYPE_STRING);
        $sheet1->setCellValueExplicit('C' . $rowNum, $row['fo_sis'], DataType::TYPE_STRING);
        // $sheet1->setCellValueExplicit('D' . $rowNum, $row['fo_uni'], DataType::TYPE_STRING);

        if($row['registro'] === '1'){
            $sheet1->setCellValue('C' . $rowNum, 'FORMATO ÚNICO PAGADO');
            $sheet1->setCellValue('F' . $rowNum, floatval($row['precio']));
        } elseif($row['registro'] === '2'){
            $sheet1->setCellValue('E' . $rowNum, 'FORMATO ÚNICO CANCELADO');
            $sheet1->setCellValue('F' . $rowNum, floatval($row['precio']));
        } else {
            $sheet1->setCellValue('D' . $rowNum, 'FORMATO ÚNICO EXENTO');
            $sheet1->setCellValue('G' . $rowNum, floatval($row['precio']));
        }

        $sheet1->setCellValue('H' . $rowNum, $row['banca']);
        $sheet1->setCellValueExplicit('I' . $rowNum, $row['Ref_Banca'], DataType::TYPE_STRING);
        $sheet1->setCellValue('J' . $rowNum, $row['date_dept']);

        $rowNum++;
    }

    foreach (range('A', 'J') as $col) {
        $sheet1->getColumnDimension($col)->setAutoSize(true);
    }

    // Zebra (filas alternadas)
    for ($i = 2; $i < $rowNum; $i++) {
        $color = $i % 2 === 0 ? 'EAF1FB' : 'FFFFFF';
        $sheet1->getStyle("A{$i}:J{$i}")
            ->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setRGB($color);
    }

    // ==============================
    // Hoja 2: Documentos Cancelados
    // ==============================
    $query_cancelados = " SELECT * FROM formato_almacen
      WHERE lugar = {$place}
        AND select_type = {$select_type}
        AND registro = 2
        AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
      ORDER BY date_reg DESC";

    $result_cancelados = $db->query($query_cancelados);
    $sheet2 = $spreadsheet->createSheet();
    $sheet2->setTitle('Documentos Cancelados');

    $headers = ['FECHA DE MOVIMIENTO', 'No. DE FOLIO', 'TIPO DE MOVIMIENTO', 'CANCELADO'];
    $col = 'A';
    foreach ($headers as $header) {
        $sheet2->setCellValue($col . '1', $header);
        $col++;
    }

    $sheet2->getStyle('A1:D1')->applyFromArray($headerStyle);

    $rowNum = 2;
    while ($row = $result_cancelados->fetch_assoc()) {
        $sheet2->setCellValue('A' . $rowNum, $row['date_reg']);
        $sheet2->setCellValueExplicit('B' . $rowNum, $row['fo_homo'], DataType::TYPE_STRING);
        $sheet2->setCellValue('C' . $rowNum, 'DOCUMENTO CANCELADO');
        $sheet2->setCellValue('D' . $rowNum, $row['cancel']);
        $rowNum++;
    }

    foreach (range('A', 'D') as $col) {
        $sheet2->getColumnDimension($col)->setAutoSize(true);
    }

    // Zebra
    for ($i = 2; $i < $rowNum; $i++) {
        $color = $i % 2 === 0 ? 'FFF2F2' : 'FFFFFF';
        $sheet2->getStyle("A{$i}:D{$i}")
            ->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setRGB($color);
    }
    // =================================
    // Hoja 3: Estadisitca de documentos
    // =================================

    $query_estadisiticas = "SELECT DISTINCT registro FROM formato_almacen
                            WHERE lugar = {$place}
                            AND select_type = {$select_type}
                            AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
                            ORDER BY registro ASC";

    $result_estadisiticas = $db->query($query_estadisiticas);
    $sheet3 = $spreadsheet->createSheet();
    $sheet3->setTitle('Documentos Creados');


    $headers = ['Etiquetas de fila' ,'PAGADAS', 'EXCENTAS', 'CANCELADAS', 'INGRESO', 'SUBSIDIO'];  
    $col = 'A';
    foreach ($headers as $header) {
      $sheet3->setCellValue($col . '1', $header);
      $col++;
    }

      $total_cantidad = 0;
      $total_Pagadas = 0;
      $total_excentas  = 0;
      $canceladas  = 0;
      $total_ingresos  = 0;
      $total_subsidio  = 0;

    $rowNum = 2;
    $count = 1;
    while ($row = $result_estadisiticas->fetch_assoc()) {
      $sheet3->setCellValue('A' . $rowNum, $formatoUnico[$row['registro']]);
      
      $val = lookup_disc($row['registro'], $place, $select_type, $start, $end);

      // $sheet3->setCellValue('B' . $rowNum, $val[0]['val']);
      // $total_cantidad = $total_cantidad + (int)$val[0]['val'];

      if($row['registro'] === '1'){
      $val1 = lookup_disc_1($row['registro'], $place, $select_type, $start, $end);
      $sheet3->setCellValue('B' . $rowNum, $val1[0]['pagado']);
      $sheet3->setCellValue('E' . $rowNum, $val1[0]['total']);
      $total_Pagadas = $total_Pagadas + (int)$val1[0]['pagado'];
      $total_ingresos = $total_ingresos + (int)$val1[0]['total'];
      }
      elseif($row['registro'] === '2'){
      $sheet3->setCellValue('D' . $rowNum, $val[0]['val']);
      $canceladas  =  $canceladas  + (int)$val[0]['val'];
      }
      elseif($row['registro'] === '3'){
      $val2 = lookup_disc_2($row['registro'], $place, $select_type, $start, $end);
      $sheet3->setCellValue('C' . $rowNum, $val2[0]['pagado']);
      $sheet3->setCellValue('F' . $rowNum, $val2[0]['total']);
      $total_excentas  = $total_excentas + (int)$val2[0]['pagado'];
      $total_subsidio  = $total_subsidio + (int)$val2[0]['total'];
      }
      $rowNum++;
    }
      $sheet3->setCellValue('A' . $rowNum, 'TOTAL');
      $sheet3->setCellValue('B' . $rowNum, $total_Pagadas);
      $sheet3->setCellValue('C' . $rowNum, $total_excentas);
      $sheet3->setCellValue('D' . $rowNum, $canceladas);
      $sheet3->setCellValue('E' . $rowNum, $total_ingresos);
      $sheet3->setCellValue('F' . $rowNum, $total_subsidio);


      foreach (range('A', 'F') as $col) {
      $sheet3->getColumnDimension($col)->setAutoSize(true);
    }
      $sheet3->getStyle('F2:F' . $rowNum)
      ->getNumberFormat()
      ->setFormatCode('#,##0.00');
      $sheet3->getStyle('E2:E' . $rowNum)
      ->getNumberFormat()
      ->setFormatCode('#,##0.00');
    // foreach (range('A', 'B') as $col) {
    //   $sheet3->getColumnDimension($col)->setAutoSize(true);
    // }
    // ==============================
    // Exportar el archivo
    // ==============================
    ob_clean();
    $filename = 'documentos_finalizados_y_cancelados_' . date('Ymd_His') . '.xlsx';
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
  }
}

?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
<div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-level-up"></span>
      <span>Documentos Finalizados</span>
    </strong>
    <div class="pull-right">
      <a href="10-control_reception_neo?select_type=<?php echo $select_type ?>" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>

    </div>
    </div>   
<div class="mb-3">
  <form id="rangeForm" class="form-inline text-center">

    <label for="start_date">Desde:</label>
    <input value="<?php echo $start ?>" type="date" id="start_date" name="start_date" class="form-control mx-2" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>
    
    <label for="end_date">Hasta:</label>
    <input value="<?php echo $end ?>" type="date" id="end_date" name="end_date" class="form-control mx-2 min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>   

    <input type="hidden" name="select_type" value="<?php echo $select_type; ?>">   
    <button class="btn btn-accept" type="submit"><span class="glyphicon-btn-xl glyphicon-search"></span> Buscar </button></form>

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
          <?php endif ?>
          <th class="text-center" style="width: 20%;"> FOLIO SISTEMA :</th>
          <?php if($select_type === '1'): ?>
          <?php elseif($select_type === '2'): ?>
          <th class="text-center" style="width: 20%;"> FOLIO FORMATO ÚNICO (NAC):</th>
          <?php endif ?>
          <th class="text-center" style="width: 20%;">TIPO DE REGISTRO:</th>
          <th class="text-center" style="width: 5%;">INGRESO/SUBSIDIO:</th>
          <th class="text-center" style="width: 10%;">INSTITUCIÓN BANCARIA:</th>
          <th class="text-center" style="width: 10%;">No. De Referencia Bancaria y/o Oficio:</th>
          <th class="text-center" style="width: 10%;">FECHA DE DEPÓSITO:</th>
          <!-- <th class="text-center" style="width: 10%;">Acciones:</th> -->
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
            <td class="text-center">  <?php echo remove_junk($val['fo_sis']); ?></td>
            <?php if($select_type === '1'): ?>
            <?php elseif($select_type === '2'): ?>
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

            <!-- <td class="text-center" <?php //Funcion de Botones?>>
              <a href="10-edit_registry?select=<?php echo (int)$val['select_type'];?>&id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
            </td> -->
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
<form method="POST">
  <input type="hidden" name="start_date" value="<?php echo $start; ?>">
  <input type="hidden" name="end_date" value="<?php echo $end; ?>">
  <button class="pull-right btn btn-accept" type="submit" name="download_excel">
    <span class="glyphicon-btn-xl glyphicon-ok-circle"></span> Descargar Excel
  </button>
</form>

    </div>
    </div>



</div>
  <?php include_once('layouts/footer.php'); ?>