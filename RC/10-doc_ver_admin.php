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
  // $place = remove_junk(ucfirst($user['pla_us']));
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));

  $start = $_GET['start_date'];
  $end = $_GET['end_date'];
  $select_type = $_GET['select_type'];
  $mun = $_GET['data30'];
  $place = $_GET['data19'];

  $totalDocName = get_name_doc();


  $municipios = lookup_municipios();
  $places = lookup_places();

  $formatoUnico= ["","FORMATO ÚNICO PAGADO", "FORMATO ÚNICO CANCELADO",  "FORMATO ÚNICO EXCENTO", "","", "","", "","", "","FORMATO ÚNICO EXCENTO", "","", "","", "","", "",];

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
      ORDER BY fo_homo DESC";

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

      $num_reg = $row['registro'];
      $sheet1->setCellValue('B'.$rowNum, date('m/Y', $fecha));
      $sheet1->setCellValue('C'.$rowNum, $esc_fecha);
      $sheet1->setCellValue('D'.$rowNum, $row['fo_homo']);
      $sheet1->setCellValue('E'.$rowNum, $row['fo_sis']);
      $sheet1->setCellValue('F'.$rowNum, $row['fo_uni']);

      $sheet1->setCellValue('H' . $rowNum, $nombre_doc[$num_reg]['Name']);

      if($num_reg > 0 and $num_reg <= 11){
        $sheet1->setCellValue('I' . $rowNum, '1');
        $sheet1->setCellValue('L' . $rowNum, floatval($row['precio']));

      }
      elseif($num_reg > 11 and $num_reg <= 21){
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
      $num_reg = $row['registro'];
      $sheet3->getStyle('A'.$rowNum.':G'.$rowNum)->applyFromArray([
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => 'b0c683'], 
            ],
        ],
      ]);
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

    $headers = ['Etiquetas de fila', 'INV INICIAL DEL MES' ,'FORMATO RECIBIDO' ,'PAGADAS', 'EXCENTAS', 'CANCELADAS', 'INGRESO', 'SUBSIDIO'];  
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
      $sheet2->setCellValue('A' . $rowNum, $formatoUnico[$row['registro']]);
      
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
        $sheet2->setCellValue('B' . $rowNum, '');
        $sheet2->setCellValue('C' . $rowNum, '');

        $sheet2->setCellValue('D' . $rowNum, $val1[0]['pagado']);
        $sheet2->setCellValue('G' . $rowNum, $val1[0]['total']);
        $total_Pagadas = $total_Pagadas + (int)$val1[0]['pagado'];
        $total_ingresos = $total_ingresos + (int)$val1[0]['total'];
      }
      elseif($row['registro'] === '2'){
        $sheet2->setCellValue('E' . $rowNum, $val[0]['val']);
        $canceladas  =  $canceladas  + (int)$val[0]['val'];
      }
      elseif($row['registro'] === '3'){
        $val2 = lookup_disc_2($row['registro'], $place, $select_type, $start, $end);
        $sheet2->setCellValue('F' . $rowNum, $val2[0]['pagado']);
        $sheet2->setCellValue('H' . $rowNum, $val2[0]['total']);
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
      ORDER BY date_reg DESC";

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
    }
    else{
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
<div  class="col-md-12">
  <div class="panel panel-default">
    <div class="panel-headingsolu clearfix">
    <strong>
      <span class="glyphicon-panel glyphicon-level-up"></span>
      <span>Documentos Finalizados</span>
    </strong>
    <div class="pull-right">
      <a href="10-control_data_admin_area?instance=1" class="btn btn-danger"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
      <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>
    </div>
    </div>   
<div class="mb-3">
  
    <table class="table">
      <tr><th class="text-center" style="width: 100%;">Info a Buscar:</th></tr>
    </table>

      <table class="table">

  <form id="rangeFormAdmin" class="form-inline text-center">
          <td class="text-center" style="width: 10%;">
            <label for="select_type" class="control-label">Formato:</label>
            <select name="select_type" type="number" class="form-control" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
            <option value="">[Seleccionar Formato]</option>
            <?php if($select_type == '1'): ?>
            <option value="1" selected>Formato Unico</option>
            <option value="2">Seleccionar Homologado</option>
            <?php elseif($select_type == '2'):?>
            <option value="1">Formato Unico</option>
            <option value="2" selected>Seleccionar Homologado</option>
            <?php else:?>
            <option value="1">Formato Unico</option>
            <option value="2" >Seleccionar Homologado</option>
            <?php endif; ?>
          </select>
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="data30" class="control-label">Municipio:</label>
            <select onClick='setMunicipios()' id="state" onChange='setMunicipios()' type="number" class="form-control" name="data30" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
          <option value="">Seleccionar Municipio</option>
          <?php  foreach ($municipios as $muni): ?>
          <?php if($muni['id'] == $mun): ?>
          <option value="<?php echo (int)$muni['id'] ?>" selected>
            <script>setMunicipios()</script>
          <?php else: ?>
          <option value="<?php echo (int)$muni['id'] ?>">
          <?php endif ?>
          <?php echo $muni['name'] ?> (<?php echo $muni['id'] ?>)</option>
          <?php endforeach; ?>
          </select>
          </td>

          <td class="text-center" style="width: 10%;">
            <label for="data19" class="control-label">Municipio de Registro:</label>
            <select onChange='setMuni()' id="municipio" type="number" class="form-control" name="data19" placeholder="Seleccionar Municipio" max="200" autocomplete="off" required>
              <option value="">Selecionar un Registro</option></option>
          </select>
          </td>
    </table>
          <table class="table">
          <td class="text-center" style="width: 10%;"></td>

          <td class="text-center" style="width: 10%;">
          <label for="start_date">Desde:</label>
          <input value='<?php echo $start; ?>' type="date" id="start_date" name="start_date" class="form-control mx-2" min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>
          </td>
          <td class="text-center" style="width: 10%;">

          <label for="end_date">Hasta:</label>
          <input value='<?php echo $end; ?>' type="date" id="end_date" name="end_date" class="form-control mx-2 min="2010-01-01" max="2050-12-31" class="form-control form-number text-center" required>  
          </td>
          <td class="text-center" style="width: 10%;">
          <button class="btn btn-accept" type="submit" ><span class="glyphicon-btn-xl glyphicon-search"></span> Buscar </button></form>
    </table>


    <table class="table">
      <tr><th class="text-center" style="width: 100%;">Info a Buscar:</th></tr>
    </table>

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
          <?php if($user['id'] === '1'): ?>
          <th class="text-center" style="width: 10%;">Acciones:</th>			        
          <?php endif ?>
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
            <td class="text-center">  <?php print_r($totalDocName[$val['registro']]['Name']); ?></td>
            <?php endif ?>
            <td class="text-center">  <?php echo remove_junk($val['precio']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['banca']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['Ref_Banca']); ?></td>
            <td class="text-center">  <?php echo remove_junk($val['date_dept']); ?></td>

            <?php if($user['id'] === '1'): ?>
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
<?php if($place != NUll): ?>
<script>
setMunicipios()
</script>
<?php endif; ?>

  <?php include_once('layouts/footer.php'); ?>