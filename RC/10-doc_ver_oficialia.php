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

  $start = $_GET['start_date'];
  $end = $_GET['end_date'];
  $select_type = $_GET['select_type'];

  if (isset($_GET['debug_folios'])) {
    $tipo = isset($_GET['tipo']) ? (int)$_GET['tipo'] : (int)$select_type;
    $result_debug = get_folios_mes($tipo, $place, $start, $end);
    $last_debug   = get_lastFolio_bydate($tipo, $place, $start, $end);
    $id_debug     = !empty($last_debug[0]['fo_homo']) ? get_id_folio($last_debug[0]['fo_homo']) : [];
    echo '<pre style="background:#f4f4f4;padding:16px;font-size:13px">';
    echo "<b>place:</b> {$place}  <b>tipo:</b> {$tipo}  <b>start:</b> {$start}  <b>end:</b> {$end}\n\n";
    echo "<b>get_folios_mes (" . count($result_debug) . " filas):</b>\n";
    print_r($result_debug);
    echo "\n<b>get_lastFolio_bydate:</b>\n";
    print_r($last_debug);
    echo "\n<b>get_id_folio:</b>\n";
    print_r($id_debug);
    echo '</pre>';
    exit;
  }

  $totalDocName = get_name_doc();
  $nombre_doc = $totalDocName;

  $totalDocNameAnot = get_name_doc_anot($place);

  $tipos_formatos = ["","Formato Unico","Formato Homologado","Anotaciones Marginales"];
  $formatoUnico= ["","FORMATO ÚNICO PAGADO", "FORMATO ÚNICO CANCELADO",  "FORMATO ÚNICO EXENTO", "","", "","", "","", "","FORMATO ÚNICO EXENTO", "","", "","", "","", "",];
  $mes_esp = ["","enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"];

?>


<?php
if (isset($_POST['action']) && $_POST['action'] === 'validate_folios') {
  $inicio = (int)$_POST['inicio'];
  $fin    = (int)$_POST['fin'];
  if ($inicio < 1 || $fin < 1 || $fin < $inicio) {
    echo json_encode(['valid' => false, 'msg' => 'El rango no es válido.']);
  } else {
    $valid = lookUp_keyValue($select_type, $place, $inicio, $fin);
    echo json_encode(['valid' => $valid, 'msg' => $valid ? '' : 'Los folios no pertenecen a un rango asignado a esta oficialía.']);
  }
  exit;
}
?>

<?php
if (isset($_POST['download_excel'])) {
  if (ob_get_length()) ob_end_clean();

  if($select_type === '2'){
    // ==============================
    // Hoja 1: Documentos Finalizados
    // ==============================
    $infoPlace = get_Municipio_Oficialia($place);
    $oficialia_num = $infoPlace[0][0];
    $Municipio_nam = strtoupper($infoPlace[0][1]);


    $query_finalizados = "
      SELECT id, date_reg, fo_homo, fo_sis, fo_uni, registro, precio, banca, Ref_Banca, date_dept
      FROM formato_almacen
        WHERE lugar = {$place}
        AND select_type = {$select_type}
        AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
      ORDER BY fo_homo ASC";

    $result_finalizados = $db->query($query_finalizados);

    $spreadsheet = new Spreadsheet();
    $spreadsheet->getDefaultStyle()->getFill()
    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
    ->getStartColor()->setARGB('FFFFFFFF');
    $sheet1 = $spreadsheet->getActiveSheet();
    $sheet1->setTitle('Registros Homologados');

    $sheet1->mergeCells('B1:P1');
    $sheet1->mergeCells('B2:P2');
    $sheet1->mergeCells('B3:P3');
    $sheet1->mergeCells('B4:P4');

    $sheet1->setCellValue('B1', 'DIRECCION GENERAL DEL REGISTRO CIVIL');
    $sheet1->setCellValue('B2', 'DEPARTAMENTO DE CONTROL Y OPERACIONES');
    $sheet1->setCellValue('B3', 'OFICIALIA No. '.$oficialia_num.' DE '.$Municipio_nam.' N.L.');
    $sheet1->setCellValue('B4', 'FORMATO HOMOLOGADO');

    $sheet1->getStyle('A1:B1')->applyFromArray([
      'font' => ['bold' => true,'size' => 14,'name' => 'Algerian', 'color' => ['rgb' => '9d4e0a']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'FFFFFF']]
    ]);
    $sheet1->getStyle('A2:B2')->applyFromArray([
      'font' => ['bold' => true,'size' => 12,'name' => 'Candara', 'color' => ['rgb' => '5887b7']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'FFFFFF']]
    ]);
    $sheet1->getStyle('A3:B3')->applyFromArray([
      'font' => ['bold' => true, 'size' => 11,'name' => 'Candara'],   
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'FFFFFF']]
    ]);
    $sheet1->getStyle('A4:B4')->applyFromArray([
      'font' => ['bold' => true, 'size' => 10,'name' => 'Candara'],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'FFFFFF']]
    ]);
    //#b0c683 color Verde de borde
    //#90b9a2 Verde de letras
    // Row height
    $sheet1->getRowDimension('1')->setRowHeight(20.25);
    $sheet1->getRowDimension('2')->setRowHeight(16.50);
    $sheet1->getRowDimension('3')->setRowHeight(21.50);
    $sheet1->getRowDimension('4')->setRowHeight(16.00);
    $sheet1->getRowDimension('5')->setRowHeight(23.50);
    $sheet1->getRowDimension('6')->setRowHeight(51.00);

    // ==============================
    // 🖼️ LOGOS
    // ==============================
    // SIREMOP-OF-RC    
    $drawingRight = new Drawing();
    $drawingRight->setName('Logo SIREMOP');
    $drawingRight->setPath('libs/images/excel/SINEGOB2.png'); 
    $drawingRight->setHeight(75);
    $drawingRight->setOffsetX(10); // move right
    $drawingRight->setOffsetY(7);  // move down
    $drawingRight->setCoordinates('b1');
    $drawingRight->setWorksheet($sheet1);
    // LEFT LOGO
    $drawingLeft = new Drawing();
    $drawingLeft->setName('Logo Left');
    $drawingLeft->setPath('libs/images/excel/DGRC.png'); 
    $drawingLeft->setHeight(90);
    $drawingLeft->setCoordinates('E1');
    $drawingLeft->setWorksheet($sheet1);
    // SIREMOP-OF-RC    
    $drawingRight = new Drawing();
    $drawingRight->setName('Logo BackGround');
    $drawingRight->setPath('libs/images/excel/RImagen.png'); 
    $drawingRight->setHeight(120);
    $drawingRight->setCoordinates('K1');
    $drawingRight->setWorksheet($sheet1);

    $sheet1->getColumnDimension('A')->setWidth(2 + 0.71);
    $sheet1->getColumnDimension('B')->setWidth(11.14 + 0.71);
    $sheet1->getColumnDimension('C')->setWidth(26.14 + 0.71);
    $sheet1->getColumnDimension('D')->setWidth(14.71 + 0.71);
    $sheet1->getColumnDimension('E')->setWidth(15.43 + 0.71);
    $sheet1->getColumnDimension('F')->setWidth(13.43 + 0.71);
    $sheet1->getColumnDimension('G')->setWidth(15.71 + 0.71);
    $sheet1->getColumnDimension('H')->setWidth(36.86 + 0.71);
    $sheet1->getColumnDimension('I')->setWidth(10.71 + 0.71);
    $sheet1->getColumnDimension('J')->setWidth(10.29 + 0.71);
    $sheet1->getColumnDimension('K')->setWidth(14.14 + 0.71);
    $sheet1->getColumnDimension('L')->setWidth(10.29 + 0.71);
    $sheet1->getColumnDimension('M')->setWidth(10.14 + 0.71);
    $sheet1->getColumnDimension('N')->setWidth(12.71 + 0.71);
    $sheet1->getColumnDimension('O')->setWidth(13 + 0.71);
    $sheet1->getColumnDimension('P')->setWidth(14 + 0.71);


    $sheet1->getStyle("B5:P5")
        ->getFill()
        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
        ->getStartColor()->setRGB('fabf8f');
    $startRow = 6;
    $headers = ['', 'MES DE REGISTRO', 'FECHA DE REGISTRO', 'No. DE FOLIO HOMOLOGADO', 'CANTIDAD HOMOLOGADO',  'FOLIO SISTEMA', 'FOLIO FORMATO ÚNICO (NAC)', 'TIPO DE REGISTRO', 'PAGADAS', 'EXENTAS',  'CANCELADAS', 'INGRESO', 'SUBSIDIO', 'INSTITUCIÓN BANCARIA', 'No. De Referencia Bancaria y/o Oficio', 'FECHA DE DEPÓSITO'];
    $col = 'A';
    foreach ($headers as $header) {
      $sheet1->setCellValue($col . $startRow, $header);
      $col++;
    }

    $sheet1->getStyle('B6:P6')->applyFromArray([
        'font' => ['bold' => false, 'size' => 10 ,'name' => 'Arial Narrow'],
        'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
        'borders' => [
          'allBorders' => [
              'borderStyle' => Border::BORDER_THIN,
              'color' => ['rgb' => 'FF0000'],
          ],
          'bottom' => [
              'style' => Border::BORDER_THIN,
              'color' => array('rgb' => '808080'),
          ],
        ],
    ]);

    $rowNum = $startRow + 1;
    $count = 1;
    while ($row = $result_finalizados->fetch_assoc()) {
      $fecha = strtotime($row['date_reg']);
      $dia = date('d', $fecha);
      $año = date('Y', $fecha);
      $mes = date('m', $fecha);
      $esc_fecha = $dia." de ".$mes_esp[(int)$mes]." de ".$año;

      $num_reg = $row['registro'] ?? 0;
      $sheet1->setCellValue('B'.$rowNum, date('m/Y', $fecha));
      $sheet1->setCellValue('C'.$rowNum, $esc_fecha);
      $sheet1->setCellValue('D'.$rowNum, $row['fo_homo']);
      $sheet1->setCellValue('E'.$rowNum, 1);
      $sheet1->setCellValue('f'.$rowNum, $row['fo_sis']);
      $sheet1->setCellValue('g'.$rowNum, $row['fo_uni']);

      $sheet1->setCellValue('H' . $rowNum, isset($nombre_doc[$num_reg]) ? $nombre_doc[$num_reg]['Name'] : '');

      if($num_reg > 0 and $num_reg <= 10){
        $sheet1->setCellValue('I' . $rowNum, '1');
        $sheet1->setCellValue('L' . $rowNum, floatval($row['precio']));

      }
      elseif($num_reg >= 11 and $num_reg <= 21){
        $sheet1->setCellValue('J' . $rowNum, '1');
        $sheet1->setCellValue('M' . $rowNum, floatval($row['precio']));

      }else{
        $sheet1->setCellValue('K' . $rowNum, '1');
      };
      $sheet1->setCellValue('N' . $rowNum, $row['banca']);
      $sheet1->setCellValue('O' . $rowNum, $row['Ref_Banca']);
      $sheet1->setCellValue('P' . $rowNum, $row['date_dept']);
      $sheet1->getStyle('B'.$rowNum.':P'.$rowNum)->applyFromArray([
          'font' => ['name' => 'Arial Narrow', 'size' => 11],
          'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
          'borders' => [
              'allBorders' => [
                  'borderStyle' => Border::BORDER_THIN,
                  'color' => ['rgb' => 'fabf8f'], // Hex color code
              ],
          ],
      ]);
      $sheet1->getStyle('B'.$rowNum)->applyFromArray([
        'font' => ['name' => 'Calibri', 'size' => 11],
      ]);
      $sheet1->getStyle('H'.$rowNum)->applyFromArray([
        'font' => ['bold' => true, 'name' => 'Calibri', 'color' => ['rgb' => '944100']],
        'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT]
      ]);
      $sheet1->getStyle('O'.$rowNum)->applyFromArray([
        'font' => ['name' => 'Calibri', 'size' => 12]
      ]);
      $sheet1->getStyle('P'.$rowNum)->applyFromArray([
        'font' => ['name' => 'Calibri', 'size' => 11]
      ]);
      $rowNum++;
    }
    $sheet1->getStyle('L'.$startRow.':M'.$rowNum)
      ->getNumberFormat()
      ->setFormatCode('#,##0.00');
    // Wrap header text
    $sheet1->getStyle('A6:P6')->getAlignment()->setWrapText(true);

    // Auto height
    $sheet1->getRowDimension('1')->setRowHeight(-1);

    for ($i = 7; $i < $rowNum; $i++) {
      $sheet1->getRowDimension($i)->setRowHeight(20);
    }

    // =================================
    // Hoja 2: Estadisitca de documentos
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
    $sheet3->setTitle('Estadisticas F. Homologado');

    $sheet3->mergeCells('A1:G1');
    $sheet3->mergeCells('A2:G2');
    $sheet3->mergeCells('A3:G3');
    $sheet3->mergeCells('A4:G4');
    $sheet3->mergeCells('A5:G5');


    $sheet3->setCellValue('A1', '');
    $sheet3->setCellValue('A2', 'DIRECCION GENERAL DEL REGISTRO CIVIL');
    $sheet3->setCellValue('A3', 'OFICIALIA No. '.$oficialia_num.' DE '.$Municipio_nam.' N.L.');
    $sheet3->setCellValue('A5', 'REPORTE GENERAL DE REGISTROS FORMATO HOMOLOGADO');
    $sheet3->setCellValue('A6', 'MES DE REGISTRO');
    $sheet3->setCellValue('B6', $start);

    $sheet3->getStyle('A1:G1')->applyFromArray([
      'font' => ['bold' => true, 'size' => 11,'name' => 'Candara'],   
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    ]);
    $sheet3->getStyle('A2:G2')->applyFromArray([
      'font' => ['bold' => false,'size' => 14,'name' => 'Algerian', 'color' => ['rgb' => '9d4e0a']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    ]);
    $sheet3->getStyle('A3:G3')->applyFromArray([
      'font' => ['bold' => true,'size' => 12,'name' => 'Candara', 'color' => ['rgb' => '5887b7']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    ]);
    $sheet3->getStyle('A5:G5')->applyFromArray([
      'font' => ['bold' => true,'size' => 11,'name' => 'Calibri'],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'FF923D']]
    ]);
    $sheet3->getStyle('A6:B6')->applyFromArray([
      'font' => ['bold' => false,'size' => 11,'name' => 'Calibri'],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'dce6f1']]
    ]);

    $sheet3->getColumnDimension('A')->setWidth(19.43 + 0.71);
    $sheet3->getColumnDimension('B')->setWidth(9.57 + 0.71);
    $sheet3->getColumnDimension('C')->setWidth(9.29 + 0.71);
    $sheet3->getColumnDimension('D')->setWidth(8.57 + 0.71);
    $sheet3->getColumnDimension('E')->setWidth(12.43 + 0.71);
    $sheet3->getColumnDimension('F')->setWidth(8.57 + 0.71);
    $sheet3->getColumnDimension('G')->setWidth(9.86 + 0.71);

    //#b0c683 color Verde de borde
    //#90b9a2 Verde de letras
    // Row height
    $sheet3->getRowDimension('1')->setRowHeight(18.75);
    $sheet3->getRowDimension('2')->setRowHeight(16.5);
    $sheet3->getRowDimension('3')->setRowHeight(18.5);
    $sheet3->getRowDimension('4')->setRowHeight(15.5);

    $startRow = 8 ;

    $headers = ['Etiquetas de fila', 'CANTIDAD',	'PAGADAS', 	'EXENTAS', 	'CANCELADAS', 	'INGRESO', 	'SUBSIDIO'];  
    $col = 'A';
    foreach ($headers as $header) {
      $sheet3 ->setCellValue($col . $startRow, $header);
      $col++;
    }
    $sheet3->getStyle('A'.$startRow.':G'.$startRow)->applyFromArray([
      'font' => ['bold' => false,'size' => 11,'name' => 'Calibri', 'color' => ['rgb' => 'FFFFFF']],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'FF6E00']],
      'borders' => [
          'allBorders' => [
              'borderStyle' => Border::BORDER_THIN,
              'color' => ['rgb' => 'b0c683'], 
          ],
      ],
    ]);

      $total_cantidad = 0;
      $total_Pagadas = 0;
      $total_excentas  = 0;
      $canceladas  = 0;
      $total_ingresos  = 0;
      $total_subsidio  = 0;

    $rowNum = $startRow + 1;
    $count = 1;
    while ($row = $result_estadisiticas->fetch_assoc()) {
      $num_reg = $row['registro'] ?? 0;
      $sheet3->getStyle('A'.$rowNum.':G'.$rowNum)->applyFromArray([
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => 'b0c683'], 
            ],
        ],
      ]);
      $sheet3->setCellValue('A' . $rowNum, isset($nombre_doc[$num_reg]) ? $nombre_doc[$num_reg]['Name'] : '');

      $val = lookup_disc($num_reg, $place, $select_type, $start, $end);

      $sheet3->setCellValue('B' . $rowNum, $val[0]['val']);
      $total_cantidad = $total_cantidad + (int)$val[0]['val'];

      if($num_reg >= 1 and $num_reg <= 10){
        $val1 = lookup_disc_1($num_reg, $place, $select_type, $start, $end);
        $sheet3->setCellValue('C' . $rowNum, $val1[0]['pagado']);
        $sheet3->setCellValue('F' . $rowNum, $val1[0]['total']);
        $total_Pagadas = $total_Pagadas + (int)$val1[0]['pagado'];
        $total_ingresos = $total_ingresos + (int)$val1[0]['total'];
      }
      if($num_reg >= 11 and $num_reg < 22){
        $val2 = lookup_disc_2($num_reg, $place, $select_type, $start, $end);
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

      $sheet3->getStyle('A'.$rowNum.':G'.$rowNum)->applyFromArray([
        'font' => ['bold' => true, 'size' => 11,'name' => 'Calibri', 'color' => ['rgb' => '000000']],
        'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'FF923D']],
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => 'b0c683'], 
            ],
        ],
      ]);
      
      $sheet3->getStyle('G2:G' . $rowNum)
      ->getNumberFormat()
      ->setFormatCode('#,##0.00');
      $sheet3->getStyle('F2:F' . $rowNum)
      ->getNumberFormat()
      ->setFormatCode('#,##0.00');

    // ==============================
    // Hoja 3: Documentos Cancelados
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
    $sheet2->setTitle('Canceladas F-Homologado');

    $sheet2->mergeCells('B1:F1');
    $sheet2->mergeCells('B2:F2');
    $sheet2->mergeCells('B3:F3');
    $sheet2->mergeCells('B4:F4');
    $sheet2->mergeCells('B5:F5');

    $sheet2->setCellValue('B1', 'DIRECCION GENERAL DEL REGISTRO CIVIL');
    $sheet2->setCellValue('B2', 'OFICIALIA No. '.$oficialia_num.' DE '.$Municipio_nam.' N.L.');
    $sheet2->setCellValue('B3', 'CONTROL FORMATO CANCELADO HOMOLOGADO');

    $sheet2->getRowDimension('1')->setRowHeight(18.75);
    $sheet2->getRowDimension('2')->setRowHeight(15);
    $sheet2->getRowDimension('3')->setRowHeight(16.5);
    $sheet2->getRowDimension('4')->setRowHeight(8.25);
    $sheet2->getRowDimension('5')->setRowHeight(11.25);
    $sheet2->getRowDimension('6')->setRowHeight(38.25);

    $sheet2->getColumnDimension('A')->setWidth(3.57 + .71);
    $sheet2->getColumnDimension('B')->setWidth(9.86 + .71);
    $sheet2->getColumnDimension('C')->setWidth(35.57 + .71);
    $sheet2->getColumnDimension('D')->setWidth(13.14 + .71);
    $sheet2->getColumnDimension('E')->setWidth(13.14 + .71);
    $sheet2->getColumnDimension('F')->setWidth(27.29 + .71);


    $drawingLeft = new Drawing();
    $drawingLeft->setName('Logo Left');
    $drawingLeft->setPath('libs/images/excel/DGRC.png'); 
    $drawingLeft->setHeight(70);
    $drawingLeft->setOffsetX(30); // move right
    $drawingLeft->setOffsetY(4);  // move down
    $drawingLeft->setCoordinates('B1');
    $drawingLeft->setWorksheet($sheet2);

    $sheet2->getStyle('B1:F1')->applyFromArray([
      'font' => ['bold' => false,'size' => 12,'name' => 'Algerian'],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    ]);
    $sheet2->getStyle('B2:F2')->applyFromArray([
      'font' => ['bold' => true,'size' => 12,'name' => 'Candara', 'color' => ['rgb' => '5887b7']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    ]);
    $sheet2->getStyle('B3:F3')->applyFromArray([
      'font' => ['bold' => true,'size' => 11,'name' => 'Calibri'],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'FF6E00']]
    ]);

    $startRow = 6;

    $headers = ['', 'MES DE REGISTRO', 'FECHA DE MOVIMIENTO', 'No. DE FOLIO FORMATO ÚNICO', 'CANTIDAD DE FORMATO ÚNICO CANCELADO', 'TIPO DE MOVIMIENTO'];
    $col = 'A';
    foreach ($headers as $header) {
        $sheet2->setCellValue($col . $startRow, $header);
        $col++;
    } 

    $headerStyle = [
      'font' => ['bold' => true, 'size' => 8 ,'name' => 'Arial Narrow', 'color' => ['argb' => '8f0000']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER , 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
      'borders' => [
          'allBorders' => [
              'borderStyle' => Border::BORDER_THIN,
              'color' => ['rgb' => 'fabf8f'],
          ],
      ],
    ];
    $sheet2->getStyle('C'.$startRow.':F'.$startRow)->applyFromArray($headerStyle);

    $sheet2->getStyle('B'.$startRow)->applyFromArray([
      'font' => ['bold' => true, 'size' => 8 ,'name' => 'Arial Narrow', 'color' => ['argb' => '000000']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'borders' => [
          'allBorders' => [
              'borderStyle' => Border::BORDER_THIN,
              'color' => ['rgb' => 'fabf8f'],
          ],
      ],
    ]);

    $rowNum = $startRow + 1;
    $count = 1;
    while ($row = $result_cancelados->fetch_assoc()) {
        $fecha = strtotime($row['date_reg']);
        $dia = date('d', $fecha);
        $año = date('Y', $fecha);
        $mes = date('m', $fecha);
        $esc_fecha = $dia." de ".$mes_esp[(int)$mes]." de ".$año;

        $sheet2->setCellValue('B' . $rowNum, date('m/Y', $fecha));
        $sheet2->setCellValue('C' . $rowNum, $esc_fecha);
        $sheet2->setCellValueExplicit('D' . $rowNum, $row['fo_homo'], DataType::TYPE_STRING);
        $sheet2->setCellValue('E' . $rowNum, '1');
        $sheet2->setCellValue('F' . $rowNum, 'CANCELADO');
        $sheet2->getRowDimension($rowNum)->setRowHeight(20);

        $rowNum++;
    }
    $rowNum = $rowNum -1; 
    $sheet2->getStyle('B7'.':F'.$rowNum)->applyFromArray([
      'font' => ['bold' => false,'size' => 9,'name' => 'Arial Narrow'],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'borders' => [
          'allBorders' => [
              'borderStyle' => Border::BORDER_THIN,
              'color' => ['rgb' => 'fabf8f'], 
          ],
      ],
    ]);

    $sheet2->getStyle('A6:F6')->getAlignment()->setWrapText(true);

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
    // Hoja 0: Documentos Por Día
    // ==============================

    $query_finalizados_month = "
      WITH RECURSIVE fechas AS (
          SELECT DATE('{$start}') AS dia
          UNION ALL
          SELECT DATE_ADD(dia, INTERVAL 1 DAY)
          FROM fechas
          WHERE dia < '{$end}'
      ),
      tipos AS (
          SELECT 1 AS registro, 'PAGADO' AS nombre
          UNION ALL SELECT 3, 'EXENTO'
          UNION ALL SELECT 2, 'CANCELADO'
      ),
      base AS (
          SELECT 
              f.dia,
              t.registro,
              t.nombre,
              COUNT(fa.id) AS cantidad,
              COALESCE(SUM(fa.precio), 0) AS total,
              fa.banca,
              fa.Ref_Banca,
              fa.date_dept
          FROM fechas f
          CROSS JOIN tipos t
          LEFT JOIN formato_almacen fa 
              ON DATE(fa.date_reg) = f.dia
              AND fa.registro = t.registro
              AND fa.select_type = 1
              AND fa.lugar = {$place}
          GROUP BY f.dia, t.registro, t.nombre
      )
      SELECT *
      FROM base
      WHERE dia IN (
          SELECT dia 
          FROM base
          GROUP BY dia
          HAVING SUM(cantidad) > 0
      )
      ORDER BY dia, nombre desc;
    ";

    $result_finalizados = $db->query($query_finalizados_month);

    $spreadsheet = new Spreadsheet();
    $spreadsheet->getDefaultStyle()->getFill()
    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
    ->getStartColor()->setARGB('FFFFFFFF');
    $sheet1 = $spreadsheet->getActiveSheet();
    $sheet1->setTitle('Certificadas F. Único');
    // ==============================
    // 🧾 HEADER (TEXT)
    // ==============================

    $sheet1->mergeCells('B1:N1');
    $sheet1->mergeCells('B2:N2');
    $sheet1->mergeCells('B3:N3');
    $sheet1->mergeCells('B4:N4');

    $sheet1->setCellValue('B1', 'DIRECCION GENERAL DEL REGISTRO CIVIL');
    $sheet1->setCellValue('B2', 'DEPARTAMENTO DE CONTROL Y OPERACIONES');
    $sheet1->setCellValue('B3', 'OFICIALIA No. '.$oficialia_num.' DE '.$Municipio_nam.' N.L.');
    $sheet1->setCellValue('B4', 'FORMATO ÚNICO');

    $sheet1->getStyle('A1:B1')->applyFromArray([
    'font' => ['bold' => true,'size' => 14,'name' => 'Algerian', 'color' => ['rgb' => '9d4e0a']],
    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'FFFFFF']]
    ]);
    $sheet1->getStyle('A2:B2')->applyFromArray([
    'font' => ['bold' => true,'size' => 12,'name' => 'Candara', 'color' => ['rgb' => '5887b7']],
    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'FFFFFF']]
    ]);
    $sheet1->getStyle('A3:B3')->applyFromArray([
    'font' => ['bold' => true, 'size' => 11,'name' => 'Candara'],   
    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'FFFFFF']]
    ]);
    $sheet1->getStyle('A4:B4')->applyFromArray([
    'font' => ['bold' => true, 'size' => 10,'name' => 'Candara'],
    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'FFFFFF']]
    ]);
    //#b0c683 color Verde de borde
    //#90b9a2 Verde de letras
    // Row height
    $sheet1->getRowDimension('1')->setRowHeight(18.75);
    $sheet1->getRowDimension('2')->setRowHeight(16.5);
    $sheet1->getRowDimension('3')->setRowHeight(18.5);
    $sheet1->getRowDimension('4')->setRowHeight(15.5);

    // HEADERS
    $startRow = 6;

    $headers = ['', 'MES DE REGISTRO','FECHA DE REGISTRO','FORMATO ÚNICO','INVENTARIO INICIAL DEL MES','FORMATO RECIBIDO', 'CANTIDAD PAGADAS','CANTIDAD EXENTAS','CANCELADAS',	'INGRESO', 'SUBSIDIO', 'INSTITUCION BANCARIA', 'REFERENCIA DEPÓSITO', 'FECHA DE DEPOSITO'];
    $col = 'A';
    foreach ($headers as $header) {
        $sheet1->setCellValue($col . $startRow, $header);
        $col++;
    }

    $sheet1->getStyle('A6:N6')->applyFromArray([
        'font' => ['bold' => false, 'size' => 8 ,'name' => 'Arial Narrow'],
        'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => '000000'],
            ],
        ],
    ]);

    $sheet1->getStyle('D6')->applyFromArray([
        'font' => ['bold' => true, 'size' => 10 ,'name' => 'Arial Narrow', 'color' => ['rgb' => '566140']],
        'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => '000000'],
            ],
        ],
    ]);

    $sheet1->getRowDimension('6')->setRowHeight(30);

    // ==============================
    // 🖼️ LOGOS
    // ==============================
    // SIREMOP-OF-RC    
    $drawingRight = new Drawing();
    $drawingRight->setName('Logo SIREMOP');
    $drawingRight->setPath('libs/images/excel/Sinegom.png'); 
    $drawingRight->setHeight(65);
    $drawingRight->setCoordinates('b1');
    $drawingRight->setOffsetX(18); // move right
    $drawingRight->setOffsetY(10);  // move down
    $drawingRight->setWorksheet($sheet1);
    // LEFT LOGO
    $drawingLeft = new Drawing();
    $drawingLeft->setName('Logo Left');
    $drawingLeft->setPath('libs/images/excel/DGRC.png'); 
    $drawingLeft->setHeight(85);
    $drawingLeft->setOffsetX(30); // move right
    $drawingLeft->setOffsetY(4);  // move down
    $drawingLeft->setCoordinates('D1');
    $drawingLeft->setWorksheet($sheet1);
    // SIREMOP-OF-RC    
    $drawingRight = new Drawing();
    $drawingRight->setName('Logo BackGround');
    $drawingRight->setPath('libs/images/excel/RImagen.png'); 
    $drawingRight->setHeight(90);
    $drawingRight->setOffsetX(50); // move right
    $drawingRight->setCoordinates('J1');
    $drawingRight->setWorksheet($sheet1);

    // ==============================
    // 📊 DATA
    // ==============================
    $rowNum = $startRow + 1;
    while ($row = $result_finalizados->fetch_assoc()) {
      $fecha = strtotime($row['dia']);
      $dia = date('d', $fecha);
      $año = date('Y', $fecha);
      $mes = date('m', $fecha);
      $esc_fecha = $dia." de ".$mes_esp[(int)$mes]." de ".$año;
      $sheet1->getStyle('B'.$rowNum.':N'.$rowNum)->applyFromArray([
          'borders' => [
              'allBorders' => [
                  'borderStyle' => Border::BORDER_THIN,
                  'color' => ['rgb' => 'b0c683'], // Hex color code
              ],
          ],
      ]);
      $sheet1->setCellValue('B'.$rowNum, date('m/Y', $fecha));
      $sheet1->setCellValue('C'.$rowNum, $esc_fecha);
      $sheet1->setCellValue('D'.$rowNum, 'FORMATO ÚNICO ' . $row['nombre']);
      $pagadas = 0;
      $exentas = 0;
      $canceladas = 0;
      if($row['registro'] == 1){
          $pagadas = $row['cantidad'];
          $sheet1->setCellValue('G'.$rowNum, $pagadas);
          $sheet1->setCellValue('J'.$rowNum, $row['total']);
      }
      elseif($row['registro'] == 2){
          $canceladas = $row['cantidad'];
          $sheet1->setCellValue('I'.$rowNum, $canceladas);
      }
      else{
          $exentas = $row['cantidad'];
          $sheet1->setCellValue('H'.$rowNum, $exentas);
          $sheet1->setCellValue('K'.$rowNum, $row['total']);
      }
      $sheet1->setCellValue('L'.$rowNum, $row['banca']);
      $sheet1->setCellValue('M'.$rowNum, $row['Ref_Banca']);
      $sheet1->setCellValue('N'.$rowNum, $row['date_dept']);

      $rowNum++;
    }

    $color = 'B0C683';
    $sheet1->getStyle("B5:N5")
        ->getFill()
        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
        ->getStartColor()->setRGB($color);

    // Column widths (controlled layout)
    $sheet1->getColumnDimension('A')->setWidth(4.28);
    $sheet1->getColumnDimension('B')->setWidth(10.57);
    $sheet1->getColumnDimension('C')->setWidth(25.42);
    $sheet1->getColumnDimension('D')->setWidth(35.86);
    $sheet1->getColumnDimension('E')->setWidth(15.85);
    $sheet1->getColumnDimension('F')->setWidth(13.57);
    $sheet1->getColumnDimension('G')->setWidth(11.85);
    $sheet1->getColumnDimension('H')->setWidth(11.57);
    $sheet1->getColumnDimension('I')->setWidth(13.85);
    $sheet1->getColumnDimension('J')->setWidth(13.28);
    $sheet1->getColumnDimension('K')->setWidth(13.28);
    $sheet1->getColumnDimension('L')->setWidth(13.42);
    $sheet1->getColumnDimension('M')->setWidth(12.71);
    $sheet1->getColumnDimension('N')->setWidth(12);

    $sheet1->getStyle('B7:B'.$rowNum  )->applyFromArray([
        'font' => ['bold' => false, 'size' => 11 ,'name' => 'Calibri'],
        'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
    ]);

    $sheet1->getStyle('C7:C'.$rowNum)->applyFromArray([
        'font' => ['bold' => false, 'size' => 11 ,'name' => 'Arial Narrow'],
        'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
    ]);
    $sheet1->getStyle('D7:D'.$rowNum)->applyFromArray([
        'font' => ['bold' => true, 'size' => 10 ,'name' => 'Arial Narrow', 'color' => ['argb' => '566140']]
    ]);



    // Wrap header text
    $sheet1->getStyle('A6:N6')->getAlignment()->setWrapText(true);

    // Auto height
    $sheet1->getRowDimension('1')->setRowHeight(-1);

    for ($i = 7; $i < $rowNum; $i++) {
      $sheet1->getRowDimension($i)->setRowHeight(20);
    }
      $sheet1->getStyle('J7:J' . $rowNum)
      ->getNumberFormat()
      ->setFormatCode('$#,##0.00');
      $sheet1->getStyle('K7:K' . $rowNum)
      ->getNumberFormat()
      ->setFormatCode('$#,##0.00');

    // =================================
    // Hoja 2: Estadisitca de documentos
    // =================================

    $query_estadisiticas = "SELECT DISTINCT registro FROM formato_almacen
                            WHERE lugar = {$place}
                            AND select_type = {$select_type}
                            AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
                            ORDER BY registro ASC";

    $result_estadisiticas = $db->query($query_estadisiticas);
    $sheet2 = $spreadsheet->createSheet();
    $sheet2->setTitle('Canceladas F-Único');

    $sheet2->mergeCells('A1:G1');
    $sheet2->mergeCells('A2:G2');
    $sheet2->mergeCells('A3:G3');
    $sheet2->mergeCells('A4:G4');
    $sheet2->mergeCells('A6:G6');

    $sheet2->setCellValue('A1', '');
    $sheet2->setCellValue('A2', 'DIRECCION GENERAL DEL REGISTRO CIVIL');
    $sheet2->setCellValue('A3', 'OFICIALIA No. '.$oficialia_num.' DE '.$Municipio_nam.' N.L.');
    $sheet2->setCellValue('A4', 'REPORTE ESTADISTICAS DE FORMATO ÚNICO ');
    $sheet2->setCellValue('A5', 'MES DE REGISTRO ');
    $sheet2->setCellValue('B5', $start);
    $sheet2->setCellValue('A6', 'REPORTE ESTADISTICAS DE FORMATO ÚNICO');

    $sheet2->getStyle('A1:H1')->applyFromArray([
      'font' => ['bold' => true, 'size' => 11,'name' => 'Candara'],   
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    ]);
    $sheet2->getStyle('A2:H2')->applyFromArray([
      'font' => ['bold' => false,'size' => 14,'name' => 'Algerian', 'color' => ['rgb' => '9d4e0a']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    ]);
    $sheet2->getStyle('A3:H3')->applyFromArray([
      'font' => ['bold' => true,'size' => 12,'name' => 'Candara', 'color' => ['rgb' => '5887b7']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    ]);
    $sheet2->getStyle('A4:H4')->applyFromArray([
      'font' => ['bold' => true,'size' => 11,'name' => 'Calibri'],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'b0c683']]
    ]);
    $sheet2->getStyle('A5:B5')->applyFromArray([
      'font' => ['bold' => false,'size' => 11,'name' => 'Calibri'],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'dce6f1']]
    ]);
    $sheet2->getStyle('A6:H6')->applyFromArray([
      'font' => ['bold' => false,'size' => 11,'name' => 'Calibri'],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'b0c683']]
    ]);


    //#b0c683 color Verde de borde
    //#90b9a2 Verde de letras
    // Row height
    $sheet2->getRowDimension('1')->setRowHeight(18.75);
    $sheet2->getRowDimension('2')->setRowHeight(16.5);
    $sheet2->getRowDimension('3')->setRowHeight(18.5);
    $sheet2->getRowDimension('4')->setRowHeight(15.5);

    $startRow = 7;

    $headers = ['Etiquetas de fila', 'INV INICIAL DEL MES' ,'FORMATO RECIBIDO' ,'PAGADAS', 'EXENTAS', 'CANCELADAS', 'INGRESO', 'SUBSIDIO'];  
    $col = 'A';
    foreach ($headers as $header) {
      $sheet2->setCellValue($col . $startRow, $header);
      $col++;
    }
    $sheet2->getStyle('A'.$startRow.':H'.$startRow)->applyFromArray([
    'font' => ['bold' => true,'size' => 11,'name' => 'Calibri'],
    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'd8e4bc']]
    ]);

      $total_cantidad = 0;
      $total_Pagadas = 0;
      $total_excentas  = 0;
      $canceladas  = 0;
      $total_ingresos  = 0;
      $total_subsidio  = 0;

    $rowNum = 1 + $startRow;
    $count = 1;
    while ($row = $result_estadisiticas->fetch_assoc()) {      
      $val = lookup_disc($row['registro'], $place, $select_type, $start, $end);

      $sheet2->getStyle('A'.$rowNum.':H'.$rowNum)->applyFromArray([
          'borders' => [
              'allBorders' => [
                  'borderStyle' => Border::BORDER_THIN,
                  'color' => ['rgb' => 'b0c683'], // Hex color code
              ],
          ],
      ]);
      if($row['registro'] === '1'){
        $val1 = lookup_disc_1($row['registro'], $place, $select_type, $start, $end);
        $NewRowNum = (int)$startRow + 1;
        $sheet2->setCellValue('A' . $NewRowNum, "FORMATO ÚNICO PAGADO");
        $sheet2->setCellValue('B' . $NewRowNum, '');
        $sheet2->setCellValue('C' . $NewRowNum, '');

        $sheet2->setCellValue('D' . $NewRowNum, $val1[0]['pagado']);
        $sheet2->setCellValue('G' . $NewRowNum, $val1[0]['total']);
        $total_Pagadas = $total_Pagadas + (int)$val1[0]['pagado'];
        $total_ingresos = $total_ingresos + (int)$val1[0]['total'];
      }
      elseif($row['registro'] === '2'){
        $NewRowNum = (int)$startRow + 3;
        $sheet2->setCellValue('A' . $NewRowNum, "FORMATO ÚNICO CANCELADO");
        $sheet2->setCellValue('F' . $NewRowNum, $val[0]['val']);
        $canceladas  =  $canceladas  + (int)$val[0]['val'];
      }
      elseif($row['registro'] === '3'){
        $NewRowNum = (int)$startRow + 2;
        $sheet2->setCellValue('A' . $NewRowNum, "FORMATO ÚNICO EXENTO");
        $val2 = lookup_disc_2($row['registro'], $place, $select_type, $start, $end);
        $sheet2->setCellValue('E' . $NewRowNum, $val2[0]['pagado']);
        $sheet2->setCellValue('H' . $NewRowNum, $val2[0]['total']);
        $total_excentas  = $total_excentas + (int)$val2[0]['pagado'];
        $total_subsidio  = $total_subsidio + (int)$val2[0]['total'];
      }
      $rowNum++;
    }
    $sheet2->setCellValue('A' . $rowNum, 'TOTAL');
    $sheet2->setCellValue('D' . $rowNum, $total_Pagadas);
    $sheet2->setCellValue('E' . $rowNum, $total_excentas);
    $sheet2->setCellValue('F' . $rowNum, $canceladas);
    $sheet2->setCellValue('G' . $rowNum, $total_ingresos);
    $sheet2->setCellValue('H' . $rowNum, $total_subsidio);

    $sheet2->getStyle('A'.$rowNum.':H'.$rowNum)->applyFromArray([
      'font' => ['bold' => true,'size' => 11,'name' => 'Calibri'],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'd8e4bc']]
    ]);


    foreach (range('A', 'F') as $col) {
      $sheet2->getColumnDimension($col)->setAutoSize(true);
    }
      $sheet2->getStyle('G2:G' . $rowNum)
      ->getNumberFormat()
      ->setFormatCode('#,##0.00');
      $sheet2->getStyle('H2:H' . $rowNum)
      ->getNumberFormat()
      ->setFormatCode('#,##0.00');

    // ==============================
    // Hoja 3: Documentos Cancelados
    // ==============================
    $query_cancelados = "SELECT * FROM formato_almacen
      WHERE lugar = {$place}
        AND select_type = {$select_type}
        AND registro = 2
        AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
      ORDER BY date_reg ASC";

    $result_cancelados = $db->query($query_cancelados);
    $sheet3 = $spreadsheet->createSheet();
    $sheet3->setTitle('Estadistica F. Único');

    $sheet3->mergeCells('B1:F1');
    $sheet3->mergeCells('B2:F2');
    $sheet3->mergeCells('B3:F3');
    $sheet3->mergeCells('B4:F4');
    $sheet3->mergeCells('B5:F5');

    $sheet3->setCellValue('B1', 'DIRECCION GENERAL DEL REGISTRO CIVIL');
    $sheet3->setCellValue('B2', 'OFICIALIA No. '.$oficialia_num.' DE '.$Municipio_nam.' N.L.');
    $sheet3->setCellValue('B3', 'CONTROL DE CANCELACIÓNES FORMATO ÚNICO');

    $sheet3->getRowDimension('1')->setRowHeight(18.75);
    $sheet3->getRowDimension('2')->setRowHeight(15);
    $sheet3->getRowDimension('3')->setRowHeight(16.5);
    $sheet3->getRowDimension('4')->setRowHeight(8.25);
    $sheet3->getRowDimension('5')->setRowHeight(11.25);
    $sheet3->getRowDimension('6')->setRowHeight(38.25);

    $drawingLeft = new Drawing();
    $drawingLeft->setName('Logo Left');
    $drawingLeft->setPath('libs/images/excel/DGRC.png'); 
    $drawingLeft->setHeight(65);
    $drawingLeft->setOffsetX(30); // move right
    $drawingLeft->setOffsetY(4);  // move down
    $drawingLeft->setCoordinates('B1');
    $drawingLeft->setWorksheet($sheet3);

    $sheet3->getStyle('A1:F1')->applyFromArray([
      'font' => ['bold' => false,'size' => 12,'name' => 'Algerian'],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    ]);
    $sheet3->getStyle('A2:F2')->applyFromArray([
      'font' => ['bold' => true,'size' => 12,'name' => 'Candara', 'color' => ['rgb' => '5887b7']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    ]);
    $sheet3->getStyle('A3:F3')->applyFromArray([
      'font' => ['bold' => true,'size' => 11,'name' => 'Calibri'],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'b0c683']]
    ]);

    $startRow = 6;

    $headers = ['', 'MES DE REGISTRO', 'FECHA DE MOVIMIENTO', 'No. DE FOLIO FORMATO ÚNICO', 'CANTIDAD DE FORMATO ÚNICO CANCELADO', 'TIPO DE MOVIMIENTO'];
    $col = 'A';
    foreach ($headers as $header) {
        $sheet3->setCellValue($col . $startRow, $header);
        $col++;
    } 

    $headerStyle = [
      'font' => ['bold' => true, 'size' => 8 ,'name' => 'Arial Narrow', 'color' => ['argb' => '8f0000']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'borders' => [
          'allBorders' => [
              'borderStyle' => Border::BORDER_THIN,
              'color' => ['rgb' => 'b0c683'],
          ],
      ],
    ];
    $sheet3->getStyle('C'.$startRow.':F'.$startRow)->applyFromArray($headerStyle);

    $sheet3->getStyle('B'.$startRow)->applyFromArray([
      'font' => ['bold' => true, 'size' => 8 ,'name' => 'Arial Narrow', 'color' => ['argb' => '000000']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'borders' => [
          'allBorders' => [
              'borderStyle' => Border::BORDER_THIN,
              'color' => ['rgb' => 'b0c683'],
          ],
      ],
    ]);

    $rowNum = $startRow + 1;
    while ($row = $result_cancelados->fetch_assoc()) {
        $fecha = strtotime($row['date_reg']);
        $dia = date('d', $fecha);
        $año = date('Y', $fecha);
        $mes = date('m', $fecha);
        $esc_fecha = $dia." de ".$mes_esp[(int)$mes]." de ".$año;

        $sheet3->setCellValue('B' . $rowNum, date('m/Y', $fecha));
        $sheet3->setCellValue('C' . $rowNum, $esc_fecha);
        $sheet3->setCellValueExplicit('D' . $rowNum, $row['fo_homo'], DataType::TYPE_STRING);
        $sheet3->setCellValue('E' . $rowNum, '1');
        $sheet3->setCellValue('F' . $rowNum, 'CANCELADO');
        $sheet3->getRowDimension($rowNum)->setRowHeight(20);

        $rowNum++;
    };

    $sheet3->setCellValue('B3', 'CONTROL DE CANCELACIÓNES FORMATO ÚNICO');
    $sheet3->setCellValue('B3', 'CONTROL DE CANCELACIÓNES FORMATO ÚNICO');


        // Column widths (controlled layout)
    $sheet3->getColumnDimension('A')->setWidth(3.57 + .71);
    $sheet3->getColumnDimension('B')->setWidth(9.86 + .71);
    $sheet3->getColumnDimension('C')->setWidth(35.57 + .71);
    $sheet3->getColumnDimension('D')->setWidth(13.14 + .71);
    $sheet3->getColumnDimension('E')->setWidth(13.14 + .71);
    $sheet3->getColumnDimension('F')->setWidth(27.29 + .71);

    $rowNum = $rowNum - 1;

    $sheet3->getStyle('B7'.':F'.$rowNum)->applyFromArray([
      'font' => ['bold' => false,'size' => 9,'name' => 'Arial Narrow'],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'borders' => [
          'allBorders' => [
              'borderStyle' => Border::BORDER_THIN,
              'color' => ['rgb' => 'b0c683'], 
          ],
      ],
    ]);

    $sheet3->getStyle('A6:F6')->getAlignment()->setWrapText(true);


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
if (isset($_POST['download_excel_final'])) {
  if (ob_get_length()) ob_end_clean();

    // ==============================
    // Hoja 1: Documentos Por Día
    // ==============================
    $spreadsheet = new Spreadsheet();
    $spreadsheet->getDefaultStyle()->getFill()
    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
    ->getStartColor()->setARGB('FFFFFFFF');
    $sheet1 = $spreadsheet->getActiveSheet();
    $sheet1->setTitle('Certificadas F. Único');
    // ==============================
    // 🧾 HEADER (TEXT)
    // ==============================
    $sheet1->mergeCells('B1:I1');
    $sheet1->mergeCells('B2:I2');
    $sheet1->mergeCells('B3:I3');
    $sheet1->mergeCells('B4:I4');
    $sheet1->mergeCells('B5:I5');
    $sheet1->mergeCells('B7:I7');

    // Column widths (controlled layout)
    $sheet1->getColumnDimension('A')->setWidth(4.71 + 0.71);
    $sheet1->getColumnDimension('B')->setWidth(45.29 + 0.71);
    $sheet1->getColumnDimension('C')->setWidth(16.14 + 0.71);
    $sheet1->getColumnDimension('D')->setWidth(9.14 + 0.71);
    $sheet1->getColumnDimension('E')->setWidth(8 + 0.71);
    $sheet1->getColumnDimension('F')->setWidth(15 + 0.71);
    $sheet1->getColumnDimension('G')->setWidth(8 + 0.71);
    $sheet1->getColumnDimension('H')->setWidth(15 + 0.71);
    $sheet1->getColumnDimension('I')->setWidth(12.14 + 0.71);
    $infoPlace = get_Municipio_Oficialia($place);
    $oficialia_num = $infoPlace[0][0];
    $Municipio_nam = strtoupper($infoPlace[0][1]);

    $anio = date_anio($start);
    $mes = date_mouth($start);

    $sheet1->setCellValue('B1', 'DIRECCION GENERAL DEL REGISTRO CIVIL');
    $sheet1->setCellValue('B2', 'DEPARTAMENTO DE CONTROL Y OPERACIONES');
    $sheet1->setCellValue('B3', 'REPORTE MENSUAL DE MOVIMIENTOS CORRESPONDIENTE AL MES');
    $sheet1->setCellValue('B4', $mes.' de '.$anio);
    $sheet1->setCellValue('B5', 'OFICIALIA No. '.$oficialia_num.' DE '.$Municipio_nam.' N.L.');
    $sheet1->setCellValue('B7', 'FORMATO ÚNICO');

    $sheet1->getStyle('A1:B1')->applyFromArray([
    'font' => ['bold' => false,'size' => 12,'name' => 'Algerian', 'color' => ['rgb' => '000000']],
    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'FFFFFF']]
    ]);
    $sheet1->getStyle('A2:B2')->applyFromArray([
    'font' => ['bold' => true,'size' => 10,'name' => 'Candara', 'color' => ['rgb' => '000000']],
    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'FFFFFF']]
    ]);
    $sheet1->getStyle('A3:B3')->applyFromArray([
    'font' => ['bold' => false, 'size' => 11,'name' => 'Candara', 'color' => ['rgb' => 'ff000e']],   
    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'FFFFFF']]
    ]);
    $sheet1->getStyle('A4:B4')->applyFromArray([
    'font' => ['bold' => true, 'size' => 11,'name' => 'Candara', 'color' => ['rgb' => '00014d']],
    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'FFFFFF']]
    ]);
    $sheet1->getStyle('A5:B5')->applyFromArray([
    'font' => ['bold' => true, 'size' => 12,'name' => 'Candara', 'color' => ['rgb' => '00014d']],
    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'FFFFFF']]
    ]);
    $sheet1->getStyle('B7:B7')->applyFromArray([
    'font' => ['bold' => true, 'size' => 12,'name' => 'Calibri', 'color' => ['rgb' => '000000']],
    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'B0C683']]
    ]);
    //#b0c683 color Verde de borde
    //#90b9a2 Verde de letras
    // Row height
    $sheet1->getRowDimension('1')->setRowHeight(17.25);
    $sheet1->getRowDimension('2')->setRowHeight(15);
    $sheet1->getRowDimension('3')->setRowHeight(15);
    $sheet1->getRowDimension('4')->setRowHeight(15);
    $sheet1->getRowDimension('5')->setRowHeight(15.75);
    $sheet1->getRowDimension('6')->setRowHeight(9);
    $sheet1->getRowDimension('7')->setRowHeight(15.75);
    $sheet1->getRowDimension('8')->setRowHeight(8.25);
    $sheet1->getRowDimension('9')->setRowHeight(31.50);
    $sheet1->getRowDimension('10')->setRowHeight(10.50);
    $sheet1->getRowDimension('29')->setRowHeight(31.5);
    $sheet1->getRowDimension('67')->setRowHeight(22);

    // HEADERS
    $startRow = 9;
    $headers = ['', 'CONCEPTO', 'REPORTE OPERATIVO MOVIMIENTOS', '', 'INGRESO DE OPERACIÓN', '', '', '','SUBSIDIO'];
    $sheet1->mergeCells('C'.$startRow.':D'.$startRow);
    $sheet1->mergeCells('E'.$startRow.':F'.$startRow);
    $sheet1->getStyle('B'.$startRow.':I'.$startRow)->applyFromArray([
      'font' => ['bold' => true, 'size' => 8,'name' => 'Arial', 'color' => ['rgb' => '000000']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'd8e4bc']],
    ]);
    $col = 'A';
    foreach ($headers as $header) {
      $sheet1->setCellValue($col . $startRow, $header);
      $col++;
    }

    $sheet1->getStyle('B'.$startRow.':I'.$startRow)->getAlignment()->setWrapText(true);

    $sheet1->setCellValue('B11', 'INVENTARIO INICIAL FORMATO ÚNICO');
    $sheet1->setCellValue('C11', $Inven_inicioMes);

    $sheet1->setCellValue('B12', 'FORMATO ÚNICO RECIBIDO EN EL MES');
    $sheet1->setCellValue('C12', $Inven_recibiMes);

    $sheet1->setCellValue('B13', 'TOTAL FORMATO ÚNICO DISPONIBLE EN EL MES');
    $sheet1->setCellValue('C13', $Inven_totalMes);

    $sheet1->getStyle('B11:C13')->applyFromArray([
      'font' => ['bold' => false, 'size' => 11,'name' => 'Calibri', 'color' => ['rgb' => '000000']],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'd8e4bc']]
    ]);
    $sheet1->getStyle('B13:C13')->applyFromArray([
      'font' => ['bold' => true],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'B0C683']]
    ]);

    //---------------------- FORMATO UNICO ----------------------//					
    $sheet1->setCellValue('B15', 'COPIAS CERTIFICADAS PAGADAS EN EL MES');
    $sheet1->setCellValue('D15', 0);
    $sheet1->setCellValue('F15', 0);
    $sheet1->setCellValue('B16', 'COPIAS CERTIFICADAS EXENTAS EN EL MES');
    $sheet1->setCellValue('D16', 0);
    $sheet1->setCellValue('I16', 0);
    $sheet1->setCellValue('B17', 'FORMATO ÚNICO CANCELADO EN EL MES');
    $sheet1->setCellValue('D17', 0);
    $ingreso_uni = 0;
    $subsidio_uni = 0;
    $total_uni_mes = 0;


    $query_sumados_unic = "SELECT registro, COUNT(DISTINCT id) AS totales, SUM(precio) as suma 
                      FROM formato_almacen WHERE select_type = 1 AND lugar = $place AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59' 
                      GROUP BY registro;";
    $result_sumados_unic = $db->query($query_sumados_unic);
    while ($row = $result_sumados_unic->fetch_assoc()) {
      $reg_num = $row['registro'];
      if($reg_num === '1'){
        $sheet1->setCellValue('B15', 'COPIAS CERTIFICADAS PAGADAS EN EL MES');
        $sheet1->setCellValue('D15', $row['totales']);
        $sheet1->setCellValue('F15', $row['suma']);
        $total_uni_mes = $total_uni_mes + $row['totales'];
        $ingreso_uni = $row['suma'];

      }elseif($reg_num === '3'){
        $sheet1->setCellValue('B16', 'COPIAS CERTIFICADAS EXENTAS EN EL MES');
        $sheet1->setCellValue('D16', $row['totales']);
        $sheet1->setCellValue('I16', $row['suma']);
        $total_uni_mes = $total_uni_mes + $row['totales'];
        $subsidio_uni = $row['suma'];

      }elseif($reg_num === '2'){
        $sheet1->setCellValue('B17', 'FORMATO ÚNICO CANCELADO EN EL MES');
        $sheet1->setCellValue('D17', $row['totales']);
        $total_uni_mes = $total_uni_mes + $row['totales'];
      }
    }

    $sheet1->setCellValue('B18', 'TOTAL INGRESO/SUBSIDIO');
    $sheet1->setCellValue('F18', $ingreso_uni);
    $sheet1->setCellValue('I18', $subsidio_uni);

    $sheet1->setCellValue('B19', 'TOTAL DE FORMATO ÚNICO UTILIZADO EN EL MES');
    $sheet1->setCellValue('D19', $total_uni_mes);

    $sheet1->getStyle('B15:I18')->applyFromArray([
      'font' => ['bold' => false, 'size' => 10,'name' => 'Arial', 'color' => ['rgb' => '000000']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT],
      'borders' => [
          'allBorders' => [
              'borderStyle' => Border::BORDER_THIN,
              'color' => ['rgb' => 'a2cedf'], 
          ],
      ],
    ]);
    $sheet1->getStyle('B16:I16')->applyFromArray([
      'font' => ['color' => ['rgb' => '4d0000']],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'f8dac2']]
    ]);
    $sheet1->getStyle('B17:I17')->applyFromArray([
      'font' => ['color' => ['rgb' => '4d0000']],
    ]);
    $sheet1->getStyle('D16:D17')->applyFromArray([
      'font' => ['bold' => true]
    ]);
    $sheet1->getStyle('B18:I18')->applyFromArray([
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'dce6f1']]
    ]);
    $sheet1->getStyle('B14:B18')->applyFromArray([
      'font' => ['bold' => false, 'size' => 11,'name' => 'Calibri'],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT],
    ]);
    $sheet1->getStyle('B19:D19')->applyFromArray([
      'font' => ['bold' => true],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'd8e4bc']],
    ]);

    //Formato Unico
    $sheet1->setCellValue('B21', 'INVENTARIO FINAL DEL MES DISPONIBLE F-ÚNICO'); 
    $sheet1->setCellValue('C21', ''); 
    $sheet1->getStyle('B21:C21')->applyFromArray([
      'font' => ['bold' => true],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'd8e4bc']],
    ]);


    //RELACIÓN DE FOLIOS SOBRANTES			
    $sheet1->mergeCells('E20:H20');
    $sheet1->setCellValue('E20', 'RELACIÓN DE FOLIOS SOBRANTES');
    $sheet1->setCellValue('I20', 'Cantidad');
    $sheet1->getStyle('E20:H20')->applyFromArray([
      'font' => ['bold' => true, 'size' => 9 ,'name' => 'Arial Narrow', 'color' => ['rgb' => '000000']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'B0C683']],
      'borders' => [
          'allBorders' => [
              'borderStyle' => Border::BORDER_THIN,
              'color' => ['rgb' => 'a2cedf'], 
          ],
      ],
    ]);
    $sheet1->setCellValue('E21', 'del Folio');  $sheet1->setCellValue('F21', '');  $sheet1->setCellValue('G21', 'al Folio');  $sheet1->setCellValue('H21', '');  $sheet1->setCellValue('I21', '');
    $sheet1->setCellValue('E22', 'del Folio');  $sheet1->setCellValue('F22', '');  $sheet1->setCellValue('G22', 'al Folio');  $sheet1->setCellValue('H22', '');  $sheet1->setCellValue('I22', '');
    $sheet1->setCellValue('E23', 'del Folio');  $sheet1->setCellValue('F23', '');  $sheet1->setCellValue('G23', 'al Folio');  $sheet1->setCellValue('H23', '');  $sheet1->setCellValue('I23', '');
    $sheet1->setCellValue('E24', 'del Folio');  $sheet1->setCellValue('F24', '');  $sheet1->setCellValue('G24', 'al Folio');  $sheet1->setCellValue('H24', '');  $sheet1->setCellValue('I24', '');
    $sheet1->setCellValue('E25', 'Total');      $sheet1->setCellValue('F25', '');  $sheet1->setCellValue('G25', '');           $sheet1->setCellValue('H25', '');  $sheet1->setCellValue('I25', '');
    $sheet1->getStyle('E20:I25')->applyFromArray([
      'borders' => [
          'allBorders' => [
              'borderStyle' => Border::BORDER_THIN,
              'color' => ['rgb' => 'a2cedf'], 
          ],
      ],
    ]);
    $sheet1->getStyle('E21:I25')->applyFromArray([
      'font' => ['bold' => false, 'size' => 10 ,'name' => 'Arial', 'color' => ['rgb' => '000000']]
    ]);

    $unic_restantes  = get_folios_mes_full(1, $place, $start, $end);
    $total_temp_unic = 0;

    $i = 0;
    $len = count($unic_restantes);
    while ($i < $len) {
      $cords = $i + 21;
      $lote  = $unic_restantes[$i];
      if ((int)$lote['usados_en_mes'] > 0) {
        $desde    = (int)$lote['ultimo_usado'] + 1;
        $restante = (int)$lote['ra2_entr'] - (int)$lote['ultimo_usado'];
      } else {
        $desde    = (int)$lote['ra1_entr'];
        $restante = (int)$lote['format_delive'];
      }
      $sheet1->setCellValue('F'.$cords, $desde);
      $sheet1->setCellValue('H'.$cords, $lote['ra2_entr']);
      $sheet1->setCellValue('I'.$cords, $restante);
      $total_temp_unic += $restante;
      $i++;
    }

    $folios_enviados = get_delivered_mes(1, $place, $start, $end);
    $Inven_recibiMes = 0;

    foreach ($folios_enviados as $envios) {
      $Inven_recibiMes = $Inven_recibiMes + (int)$envios['format_delive'];
    }

    $sheet1->setCellValue('I25' , $total_temp_unic); 

    $sheet1->setCellValue('C21', $total_temp_unic); 
    $Inven_totalMes = $total_temp_unic + $total_uni_mes;
    $Inven_inicioMes =  $Inven_totalMes - $Inven_recibiMes;

    $sheet1->setCellValue('C11', $Inven_inicioMes);

    $sheet1->setCellValue('C12', $Inven_recibiMes);

    $sheet1->setCellValue('C13', $Inven_totalMes);

    //---------------------- FORMATO HOMOLOGADO ----------------------//					
    $sheet1->mergeCells('B27:I27');
    $sheet1->setCellValue('B27', 'FORMATO HOMOLOGADO');
    $sheet1->getStyle('B27')->applyFromArray([
      'font' => ['bold' => true, 'size' => 12 ,'name' => 'Calibri'],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'fdc597']]
    ]);
    $startRow = 29;
    $headers = ['', 'CONCEPTO', 'REPORTE OPERATIVO MOVIMIENTOS', '', 'INGRESO DE OPERACIÓN', '', '', '','SUBSIDIO'];
    $sheet1->mergeCells('C'.$startRow.':D'.$startRow);
    $sheet1->mergeCells('E'.$startRow.':F'.$startRow);
    $sheet1->getStyle('B'.$startRow.':I'.$startRow)->applyFromArray([
      'font' => ['bold' => true, 'size' => 8,'name' => 'Arial', 'color' => ['rgb' => '000000']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'ffe2ca']],
    ]);
    $col = 'A';
    foreach ($headers as $header) {
      $sheet1->setCellValue($col . $startRow, $header);
      $col++;
    }
    $sheet1->getStyle('B'.$startRow.':I'.$startRow)->getAlignment()->setWrapText(true);

    $sheet1->setCellValue('B31', 'INVENTARIO INICIAL DEL MES  F- HOMOLOGADO');
    $sheet1->setCellValue('C31', $Inven_inicioMes);

    $sheet1->setCellValue('B32', 'F.HOMOLOGADO RECIBIDO EN EL MES');
    $sheet1->setCellValue('C32', $Inven_recibiMes);

    $sheet1->setCellValue('B33', 'TOTAL FORMATO F.H.  DISPONIBLE EN EL MES');
    $sheet1->setCellValue('C33', $Inven_totalMes);

    $sheet1->getStyle('B31:C33')->applyFromArray([
      'font' => ['bold' => false, 'size' => 11,'name' => 'Calibri', 'color' => ['rgb' => '000000']],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'ffe2ca']]
    ]);
    $sheet1->getStyle('B33:C33')->applyFromArray([
      'font' => ['bold' => true],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'fdc597']]
    ]);
    $rowNum = 35;
    $formatos = ["F.H. REGISTRO NACIMIENTO EXTEMPORANEO", "F.H. REGISTRO MATRIMONIO OFICIALIA", "F.H. REGISTRO MATRIMONIO DOMICILIO", "F.H. REGISTRO DEFUNCION SOLTERO", "F.H. REGISTRO DEFUNCION CASADO", "F.H. REGISTRO DIVORCIO", "F.H. REG. RECONOCIMIENTO ", "F.H. REG ADOPCIÓN Y TUTELA", "F.H. REG INSCRIPCIÓN DE SENTENCIA", "F.H. REGISTRO INSCRIPCION EXTRANJERO ", "F.H. REGISTRO NACIMIENTO EXENTOS", "F.H. REGISTRO EXTEMPORANEO EXENTOS", "F.H. REGISTRO MATRIMONIO OFICIALÍA EXENTO", "F.H. REGISTRO MATRIMONIO DOMICILIO EXENTO", "F.H. REGISTRO DEFUNCION SOLTERO EXENTO", "F.H. REGISTRO DEFUNCION CASADO EXENTO", "F.H. REGISTRO DIVORCIO EXENTOS", "F.H. REG. RECONOCIMIENTO EXENTOS", "F.H. REG ADOPCIÓN Y TUTELA EXENTOS", "F.H. REG INSCRIPCIÓN DE SENTENCIA EXENTOS", "F.H. REGISTRO INSCRIPCION  EXTRANJERO EXENTO", "F-H CANCELADO EN EL MES"];
    foreach ($formatos as $formato) {
        $sheet1->setCellValue('B'.$rowNum, $formato);
        $sheet1->setCellValue('D'.$rowNum, 0);
      if($rowNum <= 44){
        $sheet1->setCellValue('F'.$rowNum, 0);
        $sheet1->getStyle('B'.$rowNum.':F'.$rowNum)->applyFromArray([
          'borders' => [
              'allBorders' => [
                  'borderStyle' => Border::BORDER_THIN,
                  'color' => ['rgb' => 'a2cedf'], 
              ],
          ],
        ]);
      }elseif($rowNum <= 55){
        $sheet1->setCellValue('I'.$rowNum, 0);
        $sheet1->getStyle('B'.$rowNum.':I'.$rowNum)->applyFromArray([
        'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'ffe2ca']],
          'borders' => [
              'allBorders' => [
                  'borderStyle' => Border::BORDER_THIN,
                  'color' => ['rgb' => 'a2cedf'], 
              ],
          ],
        ]);
      }else{
        $sheet1->getStyle('B'.$rowNum.':I'.$rowNum)->applyFromArray([
        'font' => ['bold' => true, 'color' => ['rgb' => '4d0000']],
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => 'a2cedf'], 
            ],
        ],
        ]);
      }
      $rowNum++;
    }
    $query_sumados_homo = "SELECT registro, COUNT(DISTINCT id) AS totales, SUM(precio) as suma 
                            FROM formato_almacen 
                            WHERE select_type = 2 AND lugar = $place AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
                            GROUP BY registro;";
    $count_homo = 0;
    $ingreso_homo = 0;
    $subsidio_homo = 0;
    $result_sumados_homo = $db->query($query_sumados_homo);
    while ($row = $result_sumados_homo->fetch_assoc()) {
      $reg_num = $row['registro'];

      $rowNum = 34 + $reg_num;
      if($rowNum <= 44){
        $sheet1->setCellValue('D'.$rowNum, $row['totales']);
        $sheet1->setCellValue('F'.$rowNum, $row['suma']);
        $ingreso_homo = $ingreso_homo + $row['suma'];
      }elseif($rowNum <= 56){
        $sheet1->setCellValue('D'.$rowNum, $row['totales']);
        $sheet1->setCellValue('I'.$rowNum, $row['suma']);
        $subsidio_homo = $subsidio_homo + $row['suma'];
      }
      $count_homo = $count_homo + $row['totales'];
    }
    
    $sheet1->setCellValue('B57', 'TOTAL INGRESO/SUBSIDIO');
    $sheet1->setCellValue('F57', $ingreso_homo);
    $sheet1->setCellValue('I57', $subsidio_homo);
    $sheet1->getStyle('B57:I57')->applyFromArray([
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'dce6f1']],
      'borders' => [
          'allBorders' => [
              'borderStyle' => Border::BORDER_THIN,
              'color' => ['rgb' => 'a2cedf'], 
          ],
      ],
    ]);
    $sheet1->getStyle('B58:D58')->applyFromArray([
      'font' => ['bold' => true],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'ffe2ca']],
    ]);
    $sheet1->setCellValue('B58', 'TOTAL F. HOMOLOGADO UTILIZADO EN EL MES');
    $sheet1->setCellValue('D58', $count_homo);

    //RELACIÓN DE FOLIOS SOBRANTES			
    $sheet1->mergeCells('E59:H59');
    $sheet1->setCellValue('E59', 'RELACIÓN DE FOLIOS SOBRANTES');
    $sheet1->setCellValue('I59', 'Cantidad');
    $sheet1->getStyle('E59:H59')->applyFromArray([
      'font' => ['bold' => true, 'size' => 9 ,'name' => 'Arial Narrow', 'color' => ['rgb' => '000000']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'fdc597']],
      'borders' => [
          'allBorders' => [
              'borderStyle' => Border::BORDER_THIN,
              'color' => ['rgb' => 'a2cedf'], 
          ],
      ],
    ]);
    $sheet1->setCellValue('E60', 'del Folio');  $sheet1->setCellValue('F60', '');  $sheet1->setCellValue('G60', 'al Folio');  $sheet1->setCellValue('H60', '');  $sheet1->setCellValue('I60', '');
    $sheet1->setCellValue('E61', 'del Folio');  $sheet1->setCellValue('F61', '');  $sheet1->setCellValue('G61', 'al Folio');  $sheet1->setCellValue('H61', '');  $sheet1->setCellValue('I61', '');
    $sheet1->setCellValue('E62', 'del Folio');  $sheet1->setCellValue('F62', '');  $sheet1->setCellValue('G62', 'al Folio');  $sheet1->setCellValue('H62', '');  $sheet1->setCellValue('I62', '');
    $sheet1->setCellValue('E63', 'del Folio');  $sheet1->setCellValue('F63', '');  $sheet1->setCellValue('G63', 'al Folio');  $sheet1->setCellValue('H63', '');  $sheet1->setCellValue('I63', '');
    $sheet1->setCellValue('E64', 'Total');      $sheet1->setCellValue('F64', '');  $sheet1->setCellValue('G64', '');           $sheet1->setCellValue('H64', '');  $sheet1->setCellValue('I64', '');
    $sheet1->getStyle('E59:I64')->applyFromArray([
      'borders' => [
          'allBorders' => [
              'borderStyle' => Border::BORDER_THIN,
              'color' => ['rgb' => 'a2cedf'], 
          ],
      ],
    ]);
    $sheet1->getStyle('E60:I64')->applyFromArray([
      'font' => ['bold' => false, 'size' => 10 ,'name' => 'Arial', 'color' => ['rgb' => '000000']]
    ]);
    //Formato Homologado
    $sheet1->setCellValue('B60', 'INVENTARIO FINAL DEL MES DISPONIBLE F-HOM.'); 
    $sheet1->getStyle('B60:C60')->applyFromArray([
      'font' => ['bold' => true],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'fdc597']],
    ]);


    $homo_restantes  = get_folios_mes_full(2, $place, $start, $end);
    $total_temp_homo = 0;

    $i = 0;
    $len = count($homo_restantes);
    while ($i < $len) {
      $cords = $i + 60;
      $lote  = $homo_restantes[$i];
      if ((int)$lote['usados_en_mes'] > 0) {
        $desde    = (int)$lote['ultimo_usado'] + 1;
        $restante = (int)$lote['ra2_entr'] - (int)$lote['ultimo_usado'];
      } else {
        $desde    = (int)$lote['ra1_entr'];
        $restante = (int)$lote['format_delive'];
      }
      $sheet1->setCellValue('F'.$cords, $desde);
      $sheet1->setCellValue('H'.$cords, $lote['ra2_entr']);
      $sheet1->setCellValue('I'.$cords, $restante);
      $total_temp_homo += $restante;
      $i++;
    }

    $folios_enviados = get_delivered_mes(2, $place, $start, $end);
    $Inven_recibiMes_homo = 0;

    foreach ($folios_enviados as $envios) {
      $Inven_recibiMes_homo = $Inven_recibiMes_homo + (int)$envios['format_delive'];
    }

    $sheet1->setCellValue('I64' , $total_temp_homo); 

    $Inven_totalMes_homo = $total_temp_homo + $count_homo;
    $Inven_inicioMes_homo =  $Inven_totalMes_homo - $Inven_recibiMes_homo;

    $sheet1->setCellValue('C60', $total_temp_homo); 

    $sheet1->setCellValue('C31', $Inven_inicioMes_homo);
    $sheet1->setCellValue('C32', $Inven_recibiMes_homo);
    $sheet1->setCellValue('C33', $Inven_totalMes_homo);
    

    //---------------------- ANOTACIONES MARGINALES ----------------------//					
    $sheet1->mergeCells('B66:I66');
    $sheet1->setCellValue('B66', 'ANOTACIONES MARGINALES');
    $sheet1->getStyle('B66')->applyFromArray([
      'font' => ['bold' => true, 'size' => 11 ,'name' => 'Calibri'],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'ff9e4f']]
    ]);
    $startRow = 67;
    $headers = ['', 'CONCEPTO', ' REPORTE OPERATIVO MOVIMIENTOS ', '', 'INGRESO DE OPERACIÓN', '', '', '','SUBSIDIO'];
    $sheet1->mergeCells('C'.$startRow.':D'.$startRow);
    $sheet1->mergeCells('E'.$startRow.':F'.$startRow);
    $sheet1->getStyle('B'.$startRow.':I'.$startRow)->applyFromArray([
      'font' => ['bold' => true, 'size' => 8,'name' => 'Arial', 'color' => ['rgb' => '000000']],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'ffe2ca']],
    ]);
    $col = 'A';
    foreach ($headers as $header) {
      $sheet1->setCellValue($col . $startRow, $header);
      $col++;
    }
    $sheet1->getStyle('B'.$startRow.':I'.$startRow)->getAlignment()->setWrapText(true);
    $rowNum = 68;
    $formatos = ["ANOTACIONES MARGINALES", "ANOTACIONES MARGINALES EXENTAS"];
    foreach ($formatos as $formato) {
      if($rowNum === 68){
        $sheet1->setCellValue('B'.$rowNum, $formato);
        $sheet1->setCellValue('D'.$rowNum, 0);
        $sheet1->setCellValue('F'.$rowNum, 0);
      }
      else{
        $sheet1->setCellValue('B'.$rowNum, $formato);
        $sheet1->setCellValue('D'.$rowNum, 0);
        $sheet1->setCellValue('I'.$rowNum, 0);
      }
        $sheet1->getStyle('B'.$rowNum.':I'.$rowNum)->applyFromArray([
          'borders' => [
              'allBorders' => [
                  'borderStyle' => Border::BORDER_THIN,
                  'color' => ['rgb' => 'a2cedf'], 
              ],
          ],
        ]);
      $rowNum++;
    }

    $query_anot = "SELECT n.name_doc, n.is_excent, f.registro, COUNT(DISTINCT f.id) AS totales, SUM(f.precio) as suma 
                  FROM formato_almacen f
                  left join name_doc_anot n on n.id = f.registro
                  WHERE f.select_type = 3 AND f.lugar = $place AND f.date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
                  GROUP BY f.registro ORDER BY n.is_excent;";
    $count_anot = 0;
    $ingreso_anot = 0;
    $subsidio_anot = 0;
    $result_anot = $db->query($query_anot);
    $rowNum = 68;

      while ($row = $result_anot->fetch_assoc()) {
        $reg_num = $row['registro'];
          $sheet1->setCellValue('B'.$rowNum, strtoupper($row['name_doc']));
          $sheet1->setCellValue('D'.$rowNum, $row['totales']);
          if($rowNum === 69){
            $sheet1->setCellValue('I'.$rowNum, '');
          }
          if($row['is_excent'] === '0'){
            $sheet1->setCellValue('F'.$rowNum, $row['suma']);
            $ingreso_anot = $ingreso_anot + $row['suma'];

          }elseif($row['is_excent'] === '1'){
            $sheet1->setCellValue('I'.$rowNum, $row['suma']);
            $subsidio_anot = $subsidio_anot + $row['suma'];

          }
        $count_anot = $count_anot + $row['totales'];
        $sheet1->getStyle('B'.$rowNum.':I'.$rowNum)->applyFromArray([
          'borders' => [
              'allBorders' => [
                  'borderStyle' => Border::BORDER_THIN,
                  'color' => ['rgb' => 'a2cedf'], 
              ],
          ],
        ]);
        $rowNum++;
      }
      if($rowNum === 68){
        $rowNum = 70;
        $rowPrice = $rowNum;
      }else{
        $sheet1->setCellValue('B'.$rowNum, 'TOTAL INGRESO/SUBSIDIO');
        $sheet1->setCellValue('F'.$rowNum, $ingreso_anot);
        $sheet1->setCellValue('I'.$rowNum, $subsidio_anot);
        $sheet1->getStyle('B'.$rowNum.':I'.$rowNum)->applyFromArray([
          'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'dce6f1']],
          'borders' => [
              'allBorders' => [
                  'borderStyle' => Border::BORDER_THIN,
                  'color' => ['rgb' => 'a2cedf'], 
              ],
          ],
        ]);
          $rowNum++;

        $rowPrice = $rowNum;
      }

    //---------------------- TOTAL DE INGRESO ----------------------//				
    $total = $ingreso_uni + $ingreso_homo + $ingreso_anot;
    $subsidio = $subsidio_uni +$subsidio_homo + $subsidio_anot;

    $rowNum++;
    $sheet1->setCellValue('B'.$rowNum, 'TOTAL DE INGRESO MENSUAL'); 
    $sheet1->setCellValue('C'.$rowNum, $total); 
    $sheet1->getStyle('B'.$rowNum.':C'.$rowNum)->applyFromArray([
      'borders' => [
        'outline' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => 'a2cedf'], 
        ],
      ],
    ]);
    $rowNum++;
    $sheet1->setCellValue('B'.$rowNum, 'TOTAL DE SUBSIDIO MENSUAL'); 
    $sheet1->setCellValue('C'.$rowNum, $subsidio); 
    $sheet1->getStyle('B'.$rowNum.':C'.$rowNum)->applyFromArray([
      'borders' => [
        'outline' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => 'a2cedf'], 
        ],
      ],
    ]);
    $rowLast = $rowNum -1;
    $sheet1->getStyle('B'.$rowLast.':B'.$rowNum)->applyFromArray([
      'font' => ['bold' => true],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'd8e4bc']],
    ]);

    //---------------------- FOOTER ----------------------//				
    $rowNum = $rowNum + 3;
    $sheet1->mergeCells('B'.$rowNum.':I'.$rowNum);
    $sheet1->setCellValue('B'.$rowNum, 'LIC. EDIL ALVARADO SIFUENTES');

    $rowNum++;
    $sheet1->mergeCells('B'.$rowNum.':I'.$rowNum);
    $sheet1->setCellValue('B'.$rowNum, 'OFICIAL -- DEL REGISTRO CIVIL');

    $rowNum++;
    $sheet1->mergeCells('B'.$rowNum.':I'.$rowNum);
    $sheet1->setCellValue('B'.$rowNum, 'Monterrey N.L. a ');

    $rowLast = $rowNum -2;
    $sheet1->getStyle('B'.$rowLast.':I'.$rowNum)->applyFromArray([
      'font' => ['bold' => true,  'italic' => true, 'size' => 11 ,'name' => 'Calibri'],
      'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
    ]);


    $sheet1->getStyle('F15:F18')
    ->getNumberFormat()
    ->setFormatCode('$#,##0.00');

    $sheet1->getStyle('I15:I18')
    ->getNumberFormat()
    ->setFormatCode('$#,##0.00'); 

    $sheet1->getStyle('F35:F57')
    ->getNumberFormat()
    ->setFormatCode('$#,##0.00');
    
    $sheet1->getStyle('I45:I57')
    ->getNumberFormat()
    ->setFormatCode('$#,##0.00');

    $rowRange1 = $rowNum - 6;
    $rowRange2 = $rowNum - 5;
    $sheet1->getStyle('C'.$rowRange1.':C'.$rowRange2)
    ->getNumberFormat()
    ->setFormatCode('$#,##0.00');

    $sheet1->getStyle('F68:I'.$rowPrice)
    ->getNumberFormat()
    ->setFormatCode('$#,##0.00');

    $sheet1->getStyle('B1:I'.$rowNum)->applyFromArray([
      'borders' => [
        'outline' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => 'a2cedf'], 
        ],
      ],
    ]);

    // ==============================
    // 🖼️ LOGOS
    // ==============================
    // SIREMOP-OF-RC    
    $drawingRight = new Drawing();
    $drawingRight->setName('Logo SIREMOP');
    $drawingRight->setPath('libs/images/excel/SINEGOB3.png'); 
    $drawingRight->setHeight(55);
    $drawingRight->setCoordinates('b1');
    $drawingRight->setOffsetX(15); // move right
    $drawingRight->setOffsetY(14);  // move down
    $drawingRight->setWorksheet($sheet1);
    // LEFT LOGO
    $drawingLeft = new Drawing();
    $drawingLeft->setName('Logo Left');
    $drawingLeft->setPath('libs/images/excel/DGRC.png'); 
    $drawingLeft->setHeight(90);
    $drawingLeft->setOffsetX(10); // move right
    $drawingLeft->setCoordinates('G1');
    $drawingLeft->setWorksheet($sheet1);

    // ==============================
    // 📊 DATA
    // ==============================
    $rowNum = $startRow + 1;

    // Wrap header text
    $sheet1->getStyle('A6:I6')->getAlignment()->setWrapText(true);

    // Auto height
    $sheet1->getRowDimension('1')->setRowHeight(-1);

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
      <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modalAgregarFolios">
        <span class="glyphicon glyphicon-search"></span> Buscar Folios
      </button>
      <a href="10-control_reception_neo?select_type=<?php echo $select_type ?>" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
    </div>
    </div>   
<div class="mb-3">
  
  <form id="rangeFormAdmin" class="form-inline text-center">
    <table class="table">
      <tr>
        <td class="text-center" style="width: 15%;">
          <label for="select_type" class="control-label">Formato:</label>
          <select name="select_type" class="form-control" autocomplete="off" required>
            <option value="">[Seleccionar Formato]</option>
            <?php if($select_type == '1'): ?>
            <option value="1" selected>Formato Unico</option>
            <option value="2">Formato Homologado</option>
            <option value="3">Anotaciones Marginales</option>
            <?php elseif($select_type == '2'): ?>
            <option value="1">Formato Unico</option>
            <option value="2" selected>Formato Homologado</option>
            <option value="3">Anotaciones Marginales</option>
            <?php elseif($select_type == '3'): ?>
            <option value="1">Formato Unico</option>
            <option value="2">Formato Homologado</option>
            <option value="3" selected>Anotaciones Marginales</option>
            <?php else: ?>
            <option value="1">Formato Unico</option>
            <option value="2">Formato Homologado</option>
            <option value="3">Anotaciones Marginales</option>
            <?php endif; ?>
          </select>
        </td>
        <td class="text-center" style="width: 15%;">
          <label for="start_date">Desde:</label>
          <input value='<?php echo $start; ?>' type="date" id="start_date" name="start_date" class="form-control mx-2" min="2010-01-01" max="2050-12-31" required>
        </td>
        <td class="text-center" style="width: 15%;">
          <label for="end_date">Hasta:</label>
          <input value='<?php echo $end; ?>' type="date" id="end_date" name="end_date" class="form-control mx-2" min="2010-01-01" max="2050-12-31" required>
        </td>
        <td class="text-center" style="width: 10%;">
          <br><button class="btn btn-accept" type="submit"><span class="glyphicon-btn-xl glyphicon-search"></span> Buscar</button>
        </td>
      </tr>
    </table>
  </form>

</div>

     <div class="panel-body">
    <?php
      $condition		.=	"1"; 
      //Main query
      $pages = new Paginator;
      $pages->default_ipp = 10;
        $sql_forms = $box_rem = $db->query
        ("SELECT DISTINCT id FROM formato_almacen a WHERE a.lugar = {$place} AND a.select_type = {$select_type} AND a.date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59' GROUP BY a.fo_homo ASC");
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
    </div> </td>         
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
          <th class="text-center" style="width: 10%;"> FOLIO SISTEMA :</th>
          <th class="text-center" style="width: 10%;"> FOLIO FORMATO ÚNICO (NAC):</th>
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

        <td class="text-center">  <?php echo count_id();?></td>
            <td class="text-center">  <?php echo remove_junk($val['date_reg']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['fo_homo']);?></td>
            <td class="text-center">  <?php echo remove_junk($formatoUnico[$val['registro']]); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['precio']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['banca']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['Ref_Banca']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['date_dept']); ?></td>
            <td class="text-center" <?php //Funcion de Botones?>>

              <a href="10-edit_registry?select=<?php echo (int)$val['select_type'];?>&id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
            <?php if($val['id_ticket'] !== NULL): ?>
                  <a href="10-view_doc_end_admin?id=<?php echo (int)$val['id_ticket'];?>&instance=2&place=<?php echo $place;?>" class="btn btn-info btn-xs"  title="Archivo Dos" data-toggle="tooltip"><span class="glyphicon glyphicon-file"></span></a>
            <?php endif ?>
            </td>   


<?php endif ?> 
<?php if($select_type === '2'): ?> 

        <td class="text-center">  <?php echo count_id();?></td>
            <td class="text-center">  <?php echo remove_junk($val['date_reg']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['fo_homo']);?></td>
            <td class="text-center">  <?php echo remove_junk($val['fo_sis']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['fo_uni']);?></td>
            <td class="text-center">  <?php print_r($totalDocName[$val['registro']]['Name']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['precio']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['banca']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['Ref_Banca']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['date_dept']); ?></td>

            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="10-edit_registry?select=<?php echo (int)$val['select_type'];?>&id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
            <?php if($val['id_ticket'] !== NULL): ?>
                  <a href="10-view_doc_end_admin?id=<?php echo (int)$val['id_ticket'];?>&instance=2&place=<?php echo $place;?>" class="btn btn-info btn-xs"  title="Archivo Dos" data-toggle="tooltip"><span class="glyphicon glyphicon-file"></span></a>
            <?php endif ?>
            </td>            

                   
<?php endif ?> 
<?php if($select_type === '3'): 
  ?> 

        <td class="text-center">  <?php echo count_id();?></td>
            <td class="text-center">  <?php echo remove_junk($val['date_reg']); ?></td>
            <td class="text-center">  <?php print_r($totalDocNameAnot[$val['registro']]['name_doc']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['precio']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['banca']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['Ref_Banca']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['date_dept']); ?></td>

            <td class="text-center" <?php //Funcion de Botones?>>
              <a href="10-edit_registry?select=<?php echo (int)$val['select_type'];?>&id=<?php echo (int)$val['id'];?>" class="btn btn-warning btn-xs"  title="Editar Archivo" data-toggle="tooltip"><span class="glyphicon-btn-s glyphicon-pencil"></span></a>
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
      <path d="M25 5h-.17v2H25a1 1 0 0 1 1 1v20a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h.17V5H7a3 3 0 0 0-3 3v20a3 3 0 0 0 3 3h18a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3"/>
      <path d="M23 3h-3V0h-8v3H9v6h14zm-2 4H11V5h3V2h4v3h3z"/>
      <path d="M10 13h12v2H10zm0 5h12v2H10zm0 5h12v2H10z" class="ouiIcon__fillSecondary"/>
    </g>
  </svg> Descargar Reporte Del <?php echo $tipos_formatos[$select_type] ?>
  </button> 
  <button class="pull-right btn btn-accept" type="submit" name="download_excel_final">
<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 48 48">
  <defs>
    <mask id="SVGjWkfddWq">
      <g fill="none" stroke="#fff" stroke-linecap="round" stroke-width="4">
        <path stroke-linejoin="round" d="M8 15V6a2 2 0 0 1 2-2h28a2 2 0 0 1 2 2v36a2 2 0 0 1-2 2H10a2 2 0 0 1-2-2v-9"/>
        <path d="M31 15h3m-6 8h6m-6 8h6"/><path fill="#555555" stroke-linejoin="round" d="M4 15h18v18H4z"/>
        <path stroke-linejoin="round" d="m10 21l6 6m0-6l-6 6"/>
      </g></mask>
    </defs>
    <path fill="currentColor" d="M0 0h48v48H0z" mask="url(#SVGjWkfddWq)"/>
</svg> Descargar Reporte Del Mes
  </button>
</form>

    </div>
    </div>

</div>

<!-- Modal Agregar Folios -->
<div class="modal fade" id="modalAgregarFolios" tabindex="-1" role="dialog" aria-labelledby="modalAgregarFoliosLabel">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="modalAgregarFoliosLabel">
          <span class="glyphicon glyphicon-plus"></span> Agregar Folios
        </h4>
      </div>
      <form id="formAgregarFolios" data-no-loader>
        <div class="modal-body">
          <div class="form-group">
            <label for="modal-inicio">Desde (folio):</label>
            <input type="number" id="modal-inicio" class="form-control" placeholder="Ej: 1001" min="1" required>
          </div>
          <div class="form-group">
            <label for="modal-fin">Hasta (folio):</label>
            <input type="number" id="modal-fin" class="form-control" placeholder="Ej: 1050" min="1" required>
          </div>
          <div id="modal-folios-error" class="alert alert-danger" style="display:none; margin-bottom:0;"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-success">
            <span class="glyphicon glyphicon-arrow-right"></span> Ir a Folios
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.getElementById('formAgregarFolios').addEventListener('submit', function(e) {
  e.preventDefault();
  var inicio  = document.getElementById('modal-inicio').value;
  var fin     = document.getElementById('modal-fin').value;
  var $err    = document.getElementById('modal-folios-error');
  var $btn    = this.querySelector('button[type="submit"]');
  $err.style.display = 'none';
  if (!inicio || !fin) return;

  $btn.disabled = true;
  $btn.textContent = 'Validando...';

  $.ajax({
    url: '',
    type: 'POST',
    data: { action: 'validate_folios', inicio: inicio, fin: fin },
    dataType: 'json',
    success: function(res) {
      if (res.valid) {
        window.location.href = '10-doc_add_many?select_type=<?php echo $select_type ?>&inicio=' + encodeURIComponent(inicio) + '&fin=' + encodeURIComponent(fin);
      } else {
        $err.textContent = res.msg || 'Rango no válido.';
        $err.style.display = 'block';
        $btn.disabled = false;
        $btn.innerHTML = '<span class="glyphicon glyphicon-arrow-right"></span> Ir a Folios';
      }
    },
    error: function() {
      $err.textContent = 'Error de conexión. Intente de nuevo.';
      $err.style.display = 'block';
      $btn.disabled = false;
      $btn.innerHTML = '<span class="glyphicon glyphicon-arrow-right"></span> Ir a Folios';
    }
  });
});
</script>

  <?php include_once('layouts/footer.php'); ?>