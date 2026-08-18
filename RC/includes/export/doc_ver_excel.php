<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
$infoPlace = get_Municipio_Oficialia($place);
$oficialia_num = $infoPlace[0][0];
$Municipio_nam = strtoupper($infoPlace[0][1]);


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
    // $sheet1->addPageBreak();
    $sheet1->setBreak('P10', \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet::BREAK_COLUMN);
    $sheet1->getPageSetup()->setPrintArea('B1:P'.$rowNum);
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
    $sheet3->setTitle('Canceladas F-Homologado');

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
      ORDER BY fo_homo ASC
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

    // Ajustar cada hoja al ANCHO de 1 pagina (vertical) para que ninguna
    // columna se corte entre paginas -- si la hoja tiene muchas filas puede
    // seguir usando varias paginas hacia abajo (fitToHeight=0 = sin limite).
    // El area de impresion se calcula segun el contenido real usado.
    foreach ($spreadsheet->getAllSheets() as $hojaImp) {
      $hojaImp->getPageSetup()
        ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_PORTRAIT)
        ->setFitToPage(true)
        ->setFitToWidth(1)
        ->setFitToHeight(0)
        ->setPrintArea('A1:' . $hojaImp->getHighestColumn() . $hojaImp->getHighestRow());
    }

    // ==============================
    // Exportar el archivo
    // ==============================
    ob_clean();
    $filename = '02 Plataforma Formato Homolgado '.$mes.' 2026.xlsx';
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
          GROUP BY f.dia, t.registro, t.nombre, fa.Ref_Banca
      )
      SELECT *
      FROM base
      WHERE dia IN (
          SELECT dia
          FROM base
          GROUP BY dia
          HAVING SUM(cantidad) > 0
      )
      ORDER BY dia, nombre desc, Ref_Banca;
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
    $query_con_cuantos_inicio = "SELECT DISTINCT registro FROM formato_almacen
                                  WHERE lugar = {$place}
                                  AND select_type = {$select_type}
                                  AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'
                                  ORDER BY registro ASC";

    $resutls_con_cuantos_inicio = $db->query($query_con_cuantos_inicio);

    // ------------------------------------------------------------------
    // Inventario inicial del mes: misma formula contable que ya usa
    // doc_ver_excel_final_copy.php (INVENTARIO INICIAL FORMATO ÚNICO / F-HOMOLOGADO):
    //   TOTAL DISPONIBLE = sobrante al fin de mes + usados este mes
    //   INICIAL          = TOTAL DISPONIBLE - recibido este mes
    // Esto evita tener que adivinar "cual lote estaba activo al inicio del
    // mes" y es consistente con el otro reporte ya validado.
    // ------------------------------------------------------------------
    $query_sumados_unic_setup = "SELECT COUNT(DISTINCT id) AS totales
                                  FROM formato_almacen
                                  WHERE select_type = 1 AND lugar = $place
                                    AND date_reg BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'";
    $result_sumados_unic_setup = $db->query($query_sumados_unic_setup);
    $row_sumados_unic_setup = $result_sumados_unic_setup->fetch_assoc();
    $total_uni_mes_setup = (int)$row_sumados_unic_setup['totales'];

    $unic_restantes_setup = get_folios_mes_full(1, $place, $start, $end);
    $total_temp_unic_setup = 0;
    foreach ($unic_restantes_setup as $lote_fin) {
      $calc_setup = calc_restante_lote($lote_fin, 1, $place, $end);
      $total_temp_unic_setup += $calc_setup['restante'];
    }

    $folios_recibidos_setup = get_delivered_mes(1, $place, $start, $end);
    $inventario_recibido_mes = 0;
    foreach ($folios_recibidos_setup as $envio_setup) {
      $inventario_recibido_mes += (int)$envio_setup['format_delive'];
    }

    $inventario_total_mes = $total_temp_unic_setup + $total_uni_mes_setup;
    $inventario_inicial_mes = $inventario_total_mes - $inventario_recibido_mes;

    // Fila propia para el resumen de inicio de mes (una fila abajo del encabezado,
    // separada de los datos por dia que ahora empiezan en $rowNum).
    $fecha_inicio_mes    = strtotime($start);
    $mes_anio_inicio     = date('m/Y', $fecha_inicio_mes);
    $fecha_larga_inicio  = date('d', $fecha_inicio_mes)." de ".$mes_esp[(int)date('m', $fecha_inicio_mes)]." de ".date('Y', $fecha_inicio_mes);

    $rowResumenInicio = $startRow + 1;
    $sheet1->setCellValue('B'.$rowResumenInicio, $mes_anio_inicio);
    $sheet1->setCellValue('C'.$rowResumenInicio, $fecha_larga_inicio);
    $sheet1->setCellValue('D'.$rowResumenInicio, "INV. INICIAL DEL MES FORMATO ÚNICO");
    $sheet1->setCellValue('E'.$rowResumenInicio, $inventario_inicial_mes);

    // Una fila por cada entrega real, con SU propia fecha (d.first_mov) en vez
    // de reusar la fecha de inicio de mes -- puede haber mas de una entrega.
    $filaRecibido = $startRow + 2;
    if (count($folios_recibidos_setup) > 0) {
      foreach ($folios_recibidos_setup as $envio_setup) {
        $fecha_entrega       = strtotime($envio_setup['first_mov']);
        $mes_anio_entrega    = date('m/Y', $fecha_entrega);
        $fecha_larga_entrega = date('d', $fecha_entrega)." de ".$mes_esp[(int)date('m', $fecha_entrega)]." de ".date('Y', $fecha_entrega);
        $sheet1->setCellValue('B'.$filaRecibido, $mes_anio_entrega);
        $sheet1->setCellValue('C'.$filaRecibido, $fecha_larga_entrega);
        $sheet1->setCellValue('D'.$filaRecibido, "INV. FORMATO ÚNICO RECIBIDO");
        $sheet1->setCellValue('F'.$filaRecibido, (int)$envio_setup['format_delive']);
        $filaRecibido++;
      }
    } else {
      $sheet1->setCellValue('D'.$filaRecibido, "INV. FORMATO ÚNICO RECIBIDO");
      $sheet1->setCellValue('F'.$filaRecibido, 0);
      $filaRecibido++;
    }
    $ultimaFilaResumen = $filaRecibido - 1;

    $sheet1->getStyle('B'.$rowResumenInicio.':N'.$ultimaFilaResumen)->applyFromArray([
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => 'b0c683'],
            ],
        ],
    ]);
    $rowNum = $ultimaFilaResumen + 1;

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

    $sheet1->getStyle('A6:N6')->getAlignment()->setWrapText(true);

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
    $sheet2->setTitle('Estadistica F. Único');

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

    // Dos filas dedicadas para inventario inicial/recibido del mes, dentro de la
    // tabla, justo debajo del encabezado y antes de PAGADO/EXENTO/CANCELADO.
    $rowInvInicial = $startRow + 1;
    $sheet2->setCellValue('A'.$rowInvInicial, 'INV. INICIAL DEL MES FORMATO ÚNICO');
    $sheet2->setCellValue('B'.$rowInvInicial, $inventario_inicial_mes);

    $rowInvRecibido = $startRow + 2;
    $sheet2->setCellValue('A'.$rowInvRecibido, 'INV. FORMATO ÚNICO RECIBIDO');
    $sheet2->setCellValue('C'.$rowInvRecibido, $inventario_recibido_mes);

    $sheet2->getStyle('A'.$rowInvInicial.':H'.$rowInvRecibido)->applyFromArray([
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => 'b0c683'],
            ],
        ],
    ]);

    $rowNum = $startRow + 3;
    $count = 1;

    while ($row = $result_estadisiticas->fetch_assoc()) {
      if ($row['registro'] === null) {
        continue;
      }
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
        $NewRowNum = (int)$startRow + 3;
        $sheet2->setCellValue('A' . $NewRowNum, "FORMATO ÚNICO PAGADO");
        $sheet2->setCellValue('B' . $NewRowNum, '');
        $sheet2->setCellValue('C' . $NewRowNum, '');

        $sheet2->setCellValue('D' . $NewRowNum, $val1[0]['pagado']);
        $sheet2->setCellValue('G' . $NewRowNum, $val1[0]['total']);
        $total_Pagadas = $total_Pagadas + (int)$val1[0]['pagado'];
        $total_ingresos = $total_ingresos + (int)$val1[0]['total'];
      }
      elseif($row['registro'] === '2'){
        $NewRowNum = (int)$startRow + 5;
        $sheet2->setCellValue('A' . $NewRowNum, "FORMATO ÚNICO CANCELADO");
        $sheet2->setCellValue('F' . $NewRowNum, $val[0]['val']);
        $canceladas  =  $canceladas  + (int)$val[0]['val'];
      }
      elseif($row['registro'] === '3'){
        $NewRowNum = (int)$startRow + 4;
        $sheet2->setCellValue('A' . $NewRowNum, "FORMATO ÚNICO EXENTO");
        $val2 = lookup_disc_2($row['registro'], $place, $select_type, $start, $end);
        $sheet2->setCellValue('E' . $NewRowNum, $val2[0]['pagado']);
        $sheet2->setCellValue('H' . $NewRowNum, $val2[0]['total']);
        $total_excentas  = $total_excentas + (int)$val2[0]['pagado'];
        $total_subsidio  = $total_subsidio + (int)$val2[0]['total'];
      }
      $rowNum++;
    }
    $sheet2->setCellValue('A' . $rowNum, 'Total general');
    $sheet2->setCellValue('B' . $rowNum, $inventario_inicial_mes);
    $sheet2->setCellValue('C' . $rowNum, $inventario_recibido_mes);
    $sheet2->setCellValue('D' . $rowNum, $total_Pagadas);
    $sheet2->setCellValue('E' . $rowNum, $total_excentas);
    $sheet2->setCellValue('F' . $rowNum, $canceladas);
    $sheet2->setCellValue('G' . $rowNum, $total_ingresos);
    $sheet2->setCellValue('H' . $rowNum, $total_subsidio);

    $sheet2->getStyle('A'.$rowNum.':H'.$rowNum)->applyFromArray([
      'font' => ['bold' => true,'size' => 11,'name' => 'Calibri'],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'd8e4bc']]
    ]);

    $inv_disp_formato = (int)$inventario_inicial_mes + (int)$inventario_recibido_mes - (int)$total_Pagadas - (int)$total_excentas - (int)$canceladas;

    $sheet2->setCellValue('A17', 'INVENTARIO DISPONIBLE DE FORMATO');
    $sheet2->setCellValue('B17', $inv_disp_formato);

    $sheet2->getStyle('A17:B17')->applyFromArray([
      'font' => ['bold' => false,'size' => 11,'name' => 'Calibri'],
      'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,'startColor' => ['rgb' => 'b0c683']]
    ]);

    foreach (range('A', 'F') as $col) {
      $sheet2->getColumnDimension($col)->setAutoSize(true);
    }
      $sheet2->getStyle('G2:G' . $rowNum)
      ->getNumberFormat()
      ->setFormatCode('$#,##0.00');
      $sheet2->getStyle('H2:H' . $rowNum)
      ->getNumberFormat()
      ->setFormatCode('$#,##0.00');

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
    $sheet3->setTitle('Canceladas F-Único');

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

    // Ajustar cada hoja al ANCHO de 1 pagina (vertical) para que ninguna
    // columna se corte entre paginas -- si la hoja tiene muchas filas puede
    // seguir usando varias paginas hacia abajo (fitToHeight=0 = sin limite).
    // El area de impresion se calcula segun el contenido real usado.
    foreach ($spreadsheet->getAllSheets() as $hojaImp) {
      $hojaImp->getPageSetup()
        ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_PORTRAIT)
        ->setFitToPage(true)
        ->setFitToWidth(1)
        ->setFitToHeight(0)
        ->setPrintArea('A1:' . $hojaImp->getHighestColumn() . $hojaImp->getHighestRow());
    }

    // ==============================
    // Exportar el archivo
    // ==============================
    ob_clean();
    $filename = '01 Plataforma Formato Único '.$mes.' 2026.xlsx';
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
  }
}