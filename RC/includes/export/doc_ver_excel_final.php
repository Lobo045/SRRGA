<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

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

    // La plantilla solo tiene 4 renglones fijos (21-24) para listar
    // segmentos de folios sin usar, pero puede haber mas de 4 en total (una
    // sola caja puede aportar varios si su uso fue intermitente -- ver
    // calc_restante_lote/get_todos_los_huecos). Se listan nada mas los
    // primeros 4 segmentos de TODAS las cajas juntas, pero el total suma el
    // remanente de TODAS las cajas para que la Cantidad nunca quede corta.
    $segmentos_unic = [];
    foreach ($unic_restantes as $lote) {
      $calc = calc_restante_lote($lote, 1, $place, $end);
      $total_temp_unic += $calc['restante'];
      foreach ($calc['segmentos'] as $seg) {
        $segmentos_unic[] = $seg;
      }
    }
    $rowOffset = 0;
    foreach ($segmentos_unic as $seg) {
      if ($rowOffset >= 4) break;
      $cords = $rowOffset + 21;
      $sheet1->setCellValue('F'.$cords, $seg['desde']);
      $sheet1->setCellValue('H'.$cords, $seg['hasta']);
      $sheet1->setCellValue('I'.$cords, $seg['cantidad']);
      $rowOffset++;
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
      $reg_num = (int)$row['registro'];
      if ($reg_num < 1 || $reg_num > 22) continue;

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

    // Igual que en Formato Unico: la plantilla solo tiene 4 renglones fijos
    // (60-63) para listar segmentos de folios sin usar (una caja puede
    // aportar varios si su uso fue intermitente). Se listan nada mas los
    // primeros 4 segmentos de TODAS las cajas juntas, pero el total suma el
    // remanente de TODAS las cajas devueltas.
    $segmentos_homo = [];
    foreach ($homo_restantes as $lote) {
      $calc = calc_restante_lote($lote, 2, $place, $end);
      $total_temp_homo += $calc['restante'];
      foreach ($calc['segmentos'] as $seg) {
        $segmentos_homo[] = $seg;
      }
    }
    $rowOffset = 0;
    foreach ($segmentos_homo as $seg) {
      if ($rowOffset >= 4) break;
      $cords = $rowOffset + 60;
      $sheet1->setCellValue('F'.$cords, $seg['desde']);
      $sheet1->setCellValue('H'.$cords, $seg['hasta']);
      $sheet1->setCellValue('I'.$cords, $seg['cantidad']);
      $rowOffset++;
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
    $perTemp = find_nom_oficial($place);
    $persona = $perTemp[0]['name'].' '.$perTemp[0]['ap_pat'].' '.$perTemp[0]['ap_mat'];
    $sheet1->mergeCells('B'.$rowNum.':I'.$rowNum);
    $sheet1->setCellValue('B'.$rowNum, $persona);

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
    $filename = '03 Reporte Mensual '.$mes.' 2026.xlsx';
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
  }