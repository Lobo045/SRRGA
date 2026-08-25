<?php
  $page_title = 'Alta Masiva por Excel';
  require_once('includes/load.php');
  $user  = current_user();
  $place = $user['pla_us'];

  $mesesEsp = ["", "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];

  // ------------------------------------------------------------------
  // Catalogos de "Tipo de Registro" -> entero que espera formato_almacen.
  // Replican EXACTAMENTE como los arma 10-bulk_registry_range.php, para
  // que el registro que insertemos calce con el precio que calculará
  // bulk_save (Unico usa la POSICION del catalogo, no el id; Homologado
  // usa el id real de name_doc).
  // ------------------------------------------------------------------
  function mapa_registro_unico() {
    $out = [];
    $n = 0;
    foreach (get_name_doc_unic() as $row) {
      $nombre = mb_strtoupper(trim($row['name']), 'UTF-8');
      if ($nombre !== '') { $out[$nombre] = $n; }
      $n++;
    }
    return $out;
  }

  function mapa_registro_homologado() {
    $out = [];
    foreach (get_name_doc() as $row) {
      $nombre = mb_strtoupper(trim($row['Name']), 'UTF-8');
      if ($nombre !== '') { $out[$nombre] = (int)$row['id']; }
    }
    return $out;
  }

  function texto_por_registro($mapa, $id) {
    $id = (int)$id;
    foreach ($mapa as $texto => $valor) {
      if ((int)$valor === $id) { return $texto; }
    }
    return '(desconocido)';
  }

  // ------------------------------------------------------------------
  // Interpreta una celda de fecha: puede venir como fecha serial de Excel
  // (celda con formato numero) o como texto en varios formatos comunes.
  // ------------------------------------------------------------------
  function parse_fecha_excel($valor) {
    if ($valor === null || $valor === '') { return null; }
    if (is_numeric($valor)) {
      try {
        return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($valor);
      } catch (\Throwable $e) {
        return null;
      }
    }
    $valor = trim((string)$valor);
    foreach (['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'] as $formato) {
      $dt = DateTime::createFromFormat($formato, $valor);
      if ($dt && $dt->format($formato) === $valor) {
        return $dt;
      }
    }
    return null;
  }

  // ------------------------------------------------------------------
  // Clasifica cada fila leida del Excel. Orden de precedencia (una sola
  // categoria por fila, la primera que aplique):
  //   vacia > fuera_de_remesa > remesa_no_aceptada > fecha_invalida >
  //   tipo_invalido > conflicto > limpia
  // "sin_cambios" no es una categoria del asistente: es el caso de un
  // folio que ya existe y es identico al Excel -- no hay nada que hacer,
  // no se muestra en el asistente y no se vuelve a guardar.
  // ------------------------------------------------------------------
  function clasificar_filas_excel($filasExcel, $select_type, $place, $mesEsperado, $anioEsperado) {
    global $mesesEsp;

    $folios = [];
    foreach ($filasExcel as $f) {
      $n = (int)$f['fo_homo'];
      if ($n > 0) { $folios[$n] = true; }
    }

    $rangos = find_by_sql("
      SELECT fk.process, fd.ra1_entr, fd.ra2_entr
      FROM format_key fk
      JOIN rc_format_delivery fd ON fd.id = fk.id_fo_pro
      WHERE fk.pla_ent = " . intval($place) . " AND fk.select_type = " . intval($select_type) . "
    ");

    $existentesPorFolio = [];
    if (!empty($folios)) {
      $lista = implode(',', array_keys($folios));
      $existentes = find_by_sql("
        SELECT * FROM formato_almacen
        WHERE lugar = " . intval($place) . " AND select_type = " . intval($select_type) . "
          AND fo_homo IN ($lista)
      ");
      foreach ($existentes as $e) {
        $existentesPorFolio[(int)$e['fo_homo']] = $e;
      }
    }

    $mapaRegistro = $select_type === 1 ? mapa_registro_unico() : mapa_registro_homologado();

    $etiquetas = [
      'date_reg'  => 'Fecha de Registro',
      'registro'  => 'Tipo de Registro',
      'banca'     => 'Institución Bancaria',
      'Ref_Banca' => 'Referencia de Depósito',
      'date_dept' => 'Fecha de Depósito',
    ];
    if ($select_type === 2) {
      $etiquetas['fo_sis'] = 'Folio Sistema';
      $etiquetas['fo_uni'] = 'Folio Formato Único (NAC)';
    }

    $filas = [];
    foreach ($filasExcel as $f) {
      $fo_homo  = (int)$f['fo_homo'];
      $categoria = null;
      $detalle   = [];

      if ($fo_homo <= 0) {
        $categoria = 'vacia';
      } else {
        $rangoEncontrado = null;
        foreach ($rangos as $r) {
          if ($fo_homo >= (int)$r['ra1_entr'] && $fo_homo <= (int)$r['ra2_entr']) {
            $rangoEncontrado = $r;
            break;
          }
        }

        if ($rangoEncontrado === null) {
          $categoria = 'fuera_de_remesa';
        } elseif ((int)$rangoEncontrado['process'] !== 1) {
          $categoria = 'remesa_no_aceptada';
        } else {
          $fechaReg = parse_fecha_excel($f['date_reg']);
          if ($fechaReg === null) {
            $categoria = 'fecha_invalida';
            $detalle['motivo'] = 'formato';
          } elseif ((int)$fechaReg->format('n') !== (int)$mesEsperado || (int)$fechaReg->format('Y') !== (int)$anioEsperado) {
            $categoria = 'fecha_invalida';
            $detalle['motivo']   = 'mes';
            $detalle['mes_real'] = $mesesEsp[(int)$fechaReg->format('n')] . ' ' . $fechaReg->format('Y');
          } else {
            $registroInt = $mapaRegistro[mb_strtoupper(trim($f['registro_texto']), 'UTF-8')] ?? null;
            if ($registroInt === null) {
              $categoria = 'tipo_invalido';
              $detalle['texto'] = $f['registro_texto'];
            } else {
              $fechaDep = parse_fecha_excel($f['date_dept']);
              $nuevo = [
                'fo_homo'   => $fo_homo,
                'date_reg'  => $fechaReg->format('Y-m-d'),
                'registro'  => $registroInt,
                'banca'     => $f['banca'],
                'Ref_Banca' => $f['Ref_Banca'],
                'date_dept' => $fechaDep ? $fechaDep->format('Y-m-d') : '',
              ];
              if ($select_type === 2) {
                $nuevo['fo_sis'] = $f['fo_sis'] ?? '';
                $nuevo['fo_uni'] = $f['fo_uni'] ?? '';
              }

              if (isset($existentesPorFolio[$fo_homo])) {
                $actual  = $existentesPorFolio[$fo_homo];
                $difiere = false;
                $campos  = [];
                foreach ($etiquetas as $campo => $label) {
                  $actualVal = trim((string)($actual[$campo] ?? ''));
                  $nuevoVal  = trim((string)($nuevo[$campo] ?? ''));
                  if ($campo === 'date_reg' || $campo === 'date_dept') {
                    $actualVal = substr($actualVal, 0, 10);
                  }
                  $actualMostrar = $campo === 'registro' ? texto_por_registro($mapaRegistro, $actualVal) : $actualVal;
                  $nuevoMostrar  = $campo === 'registro' ? texto_por_registro($mapaRegistro, $nuevoVal)  : $nuevoVal;
                  if ($actualVal !== $nuevoVal) {
                    $difiere  = true;
                    $campos[] = ['label' => $label, 'actual' => $actualMostrar, 'nuevo' => $nuevoMostrar];
                  }
                }
                if ($difiere) {
                  $categoria = 'conflicto';
                  $detalle['campos'] = $campos;
                  $detalle['nuevo']  = $nuevo;
                } else {
                  $categoria = 'sin_cambios';
                }
              } else {
                $categoria = 'limpia';
                $detalle['nuevo'] = $nuevo;
              }
            }
          }
        }
      }

      $filas[] = [
        'excel_row' => $f['excel_row'],
        'fo_homo'   => $fo_homo,
        'categoria' => $categoria,
        'detalle'   => $detalle,
      ];
    }

    return $filas;
  }

  // ==================================================================
  // Procesar subida (action=validar)
  // ==================================================================
  $resultado    = null;
  $errorGeneral = null;
  // Preselecciona el Formato si se llego con ?select_type= (ej. desde
  // 10-control_reception_neo); se sobreescribe abajo si viene por POST.
  $select_type  = isset($_GET['select_type']) ? (int)$_GET['select_type'] : 0;

  if (isset($_POST['action']) && $_POST['action'] === 'validar') {
    $select_type = (int)($_POST['select_type'] ?? 0);
    $mes         = (int)($_POST['mes'] ?? 0);
    $anio        = (int)($_POST['anio'] ?? 0);

    if (!in_array($select_type, [1, 2], true) || $mes < 1 || $mes > 12 || $anio < 2010) {
      $errorGeneral = 'Selecciona Formato, Mes y Año válidos.';
    } elseif (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
      $errorGeneral = 'Error al subir el archivo.';
    } elseif (strtolower(pathinfo($_FILES['excel_file']['name'], PATHINFO_EXTENSION)) !== 'xlsx') {
      $errorGeneral = 'Sólo se acepta archivo .xlsx.';
    } else {
      try {
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($_FILES['excel_file']['tmp_name']);
      } catch (\Throwable $e) {
        $spreadsheet = null;
      }

      if (!$spreadsheet) {
        $errorGeneral = 'No se pudo abrir el archivo. Verifica que sea un Excel válido.';
      } else {
        $sheet         = $spreadsheet->getActiveSheet();
        $formatoNombre = $select_type === 1 ? 'Unico' : 'Homologado';
        $firmaEsperada = $formatoNombre . ' ' . str_pad((string)$mes, 2, '0', STR_PAD_LEFT) . '-' . $anio;
        $firmaArchivo  = trim((string)$sheet->getCell('A1')->getValue());

        if ($firmaArchivo !== $firmaEsperada) {
          $errorGeneral = "El archivo no corresponde a \"{$firmaEsperada}\" (trae \"{$firmaArchivo}\"). Descarga la plantilla correcta y vuelve a intentar.";
        } else {
          $headersEsperados = ['no. folio', 'fecha de registro', 'tipo de registro', 'institución bancaria', 'referencia de depósito', 'fecha de depósito'];
          if ($select_type === 2) {
            $headersEsperados[] = 'folio sistema';
            $headersEsperados[] = 'folio formato único (nac)';
          }
          $headersArchivo = [];
          $col = 'A';
          for ($i = 0; $i < count($headersEsperados); $i++) {
            $headersArchivo[] = mb_strtolower(trim((string)$sheet->getCell($col . '2')->getValue()), 'UTF-8');
            $col++;
          }

          if ($headersArchivo !== $headersEsperados) {
            $errorGeneral = 'Los encabezados de la fila 2 no coinciden con la plantilla esperada. Vuelve a descargar la plantilla.';
          } else {
            $filasExcel = [];
            $highestRow = $sheet->getHighestRow();
            for ($r = 3; $r <= $highestRow; $r++) {
              $folio     = trim((string)$sheet->getCell('A' . $r)->getValue());
              $registro  = trim((string)$sheet->getCell('C' . $r)->getValue());
              $banca     = trim((string)$sheet->getCell('D' . $r)->getValue());
              $refBanca  = trim((string)$sheet->getCell('E' . $r)->getValue());
              $fechaReg  = $sheet->getCell('B' . $r)->getValue();
              $fechaDep  = $sheet->getCell('F' . $r)->getValue();
              $foSis     = $select_type === 2 ? trim((string)$sheet->getCell('G' . $r)->getValue()) : '';
              $foUni     = $select_type === 2 ? trim((string)$sheet->getCell('H' . $r)->getValue()) : '';

              // Fila TOTALMENTE en blanco (ej. sobrante al final de la hoja):
              // se ignora sin más, ni siquiera cuenta como error "Vacía".
              // Si trae folio en blanco pero algún otro dato sí, es un
              // error real que el usuario debe ver en el asistente.
              $todoVacio = $folio === '' && $registro === '' && $banca === '' && $refBanca === ''
                && ($fechaReg === null || $fechaReg === '') && ($fechaDep === null || $fechaDep === '')
                && $foSis === '' && $foUni === '';
              if ($todoVacio) { continue; }

              $fila = [
                'excel_row'      => $r,
                'fo_homo'        => $folio,
                'date_reg'       => $fechaReg,
                'registro_texto' => $registro,
                'banca'          => $banca,
                'Ref_Banca'      => $refBanca,
                'date_dept'      => $fechaDep,
              ];
              if ($select_type === 2) {
                $fila['fo_sis'] = $foSis;
                $fila['fo_uni'] = $foUni;
              }
              $filasExcel[] = $fila;
            }

            if (empty($filasExcel)) {
              $errorGeneral = 'El archivo no trae ninguna fila con datos.';
            } else {
              $resultado = clasificar_filas_excel($filasExcel, $select_type, $place, $mes, $anio);
            }
          }
        }
      }
    }
  }
?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading clearfix">
                <strong><span class="glyphicon-panel glyphicon-import"></span> <span>Alta Masiva de Folios por
                        Excel</span></strong>
                <div class="pull-right">
                    <a href="10-control_reception_neo" class="btn btn-danger"><span
                            class="glyphicon glyphicon-circle-arrow-left"></span> Regresar</a>
                </div>
            </div>

            <div class="panel-body">
                <?php echo display_msg($msg); ?>

                <?php if ($errorGeneral): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($errorGeneral); ?></div>
                <?php endif; ?>

                <?php if ($resultado === null): ?>

                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="validar">
                    <table class="table">
                        <td class="text-center" style="width: 25%;">
                            <label>Formato:</label>
                            <select name="select_type" class="form-control" required>
                                <option value="">Seleccionar</option>
                                <option value="1" <?php echo $select_type === 1 ? 'selected' : ''; ?>>Único</option>
                                <option value="2" <?php echo $select_type === 2 ? 'selected' : ''; ?>>Homologado
                                </option>
                            </select>
                        </td>
                        <td class="text-center" style="width: 25%;">
                            <label>Mes:</label>
                            <select name="mes" class="form-control" required>
                                <option value="">Seleccionar</option>
                                <?php for ($m = 1; $m <= 12; $m++): ?>
                                <option value="<?php echo $m; ?>"><?php echo $mesesEsp[$m]; ?></option>
                                <?php endfor; ?>
                            </select>
                        </td>
                        <td class="text-center" style="width: 25%;">
                            <label>Año:</label>
                            <input type="number" name="anio" class="form-control" min="2010" max="2050"
                                value="<?php echo date('Y'); ?>" required>
                        </td>
                        <td class="text-center" style="width: 25%;">
                            <label>&nbsp;</label><br>
                            <button type="submit" formaction="10-plantilla_registro_excel.php" formmethod="get"
                                class="btn btn-primary">
                                <span class="glyphicon glyphicon-download"></span> Descargar Plantilla
                            </button>
                        </td>
                    </table>

                    <table class="table">
                        <td class="text-center" style="width: 60%;">
                            <label>Archivo lleno (.xlsx):</label>
                            <input type="file" name="excel_file" accept=".xlsx" class="form-control" required>
                        </td>
                        <td class="text-center" style="width: 40%;">
                            <label>&nbsp;</label><br>
                            <button type="submit" class="btn btn-accept"><span
                                    class="glyphicon glyphicon-upload"></span> Subir y Revisar</button>
                        </td>
                    </table>
                </form>

                <?php else: ?>

                <div id="asistente-root"></div>

                <script>
                const FILAS = <?php echo json_encode($resultado); ?>;
                const SELECT_TYPE = <?php echo (int)$select_type; ?>;

                const CATS_CON_PASO = ['vacia', 'fuera_de_remesa', 'remesa_no_aceptada', 'fecha_invalida',
                    'tipo_invalido', 'conflicto'
                ];
                const pendientes = FILAS.filter(f => CATS_CON_PASO.indexOf(f.categoria) !== -1);
                const resoluciones = {}; // excel_row -> 'actual' | 'excel' (solo para conflicto)

                let paso = 0;

                function mensajeFila(fila) {
                    switch (fila.categoria) {
                        case 'vacia':
                            return 'La fila del folio <strong>' + (fila.fo_homo || (fila.excel_row)) +
                                '</strong> está vacía.';
                        case 'fuera_de_remesa':
                            return 'Su folio <strong>' + fila.fo_homo + '</strong> no pertenece a una de sus remesas.';
                        case 'remesa_no_aceptada':
                            return 'Esta remesa aún no ha sido aceptada, acéptala primero en Control de Recepción.';
                        case 'fecha_invalida':
                            if (fila.detalle.motivo === 'formato') {
                                return 'La fecha del folio <strong>' + fila.fo_homo +
                                    '</strong> no tiene un formato válido (se esperaba DD/MM/AAAA).';
                            }
                            return 'El folio <strong>' + fila.fo_homo + '</strong> trae fecha de ' + fila.detalle
                                .mes_real + ', pero este archivo es de otro mes.';
                        case 'tipo_invalido':
                            return 'El folio <strong>' + fila.fo_homo +
                                '</strong> trae un "Tipo de Registro" no reconocido: "' + fila.detalle.texto + '".';
                        default:
                            return '';
                    }
                }

                function renderPaso() {
                    const root = document.getElementById('asistente-root');

                    if (paso >= pendientes.length) {
                        renderConfirmacion();
                        return;
                    }

                    const fila = pendientes[paso];
                    let html = '<div class="panel panel-default"><div class="panel-body">';
                    html += '<p class="text-muted">Revisando ' + (paso + 1) + ' de ' + pendientes.length + '</p>';

                    if (fila.categoria === 'conflicto') {
                        html += '<h4>Folio ' + fila.fo_homo + ' ya existe con datos distintos</h4>';
                        html +=
                            '<table class="table table-bordered"><thead><tr><th>Campo</th><th>Actual (sistema)</th><th>Nuevo (Excel)</th></tr></thead><tbody>';
                        fila.detalle.campos.forEach(function(c) {
                            html += '<tr><td>' + c.label + '</td><td>' + (c.actual || '<em>(vacío)</em>') +
                                '</td><td>' + (c.nuevo || '<em>(vacío)</em>') + '</td></tr>';
                        });
                        html += '</tbody></table>';
                        const actual = resoluciones[fila.excel_row] || 'actual';
                        html += '<div class="radio"><label><input type="radio" name="resolucion" value="actual" ' + (
                            actual === 'actual' ? 'checked' : '') + '> Conservar el actual</label></div>';
                        html += '<div class="radio"><label><input type="radio" name="resolucion" value="excel" ' + (
                            actual === 'excel' ? 'checked' : '') + '> Usar el del Excel</label></div>';
                    } else {
                        html += '<div class="alert alert-warning">' + mensajeFila(fila) + '</div>';
                    }

                    html += '<div class="clearfix" style="margin-top:15px;">';
                    html += '<button id="btnAnterior" class="btn btn-default"' + (paso === 0 ? ' disabled' : '') +
                        '><span class="glyphicon glyphicon-arrow-left"></span> Anterior</button> ';
                    html +=
                        '<button id="btnSiguiente" class="btn btn-accept pull-right">Siguiente <span class="glyphicon glyphicon-arrow-right"></span></button>';
                    html += '</div></div></div>';

                    root.innerHTML = html;

                    document.getElementById('btnAnterior').addEventListener('click', function() {
                        if (paso > 0) {
                            paso--;
                            renderPaso();
                        }
                    });
                    document.getElementById('btnSiguiente').addEventListener('click', function() {
                        if (fila.categoria === 'conflicto') {
                            const sel = document.querySelector('input[name="resolucion"]:checked');
                            resoluciones[fila.excel_row] = sel ? sel.value : 'actual';
                        }
                        paso++;
                        renderPaso();
                    });
                }

                function renderConfirmacion() {
                    const root = document.getElementById('asistente-root');

                    const limpias = FILAS.filter(f => f.categoria === 'limpia').length;
                    const conflictosExcel = pendientes.filter(f => f.categoria === 'conflicto' && resoluciones[f
                        .excel_row] === 'excel').length;
                    const conflictosActual = pendientes.filter(f => f.categoria === 'conflicto' && resoluciones[f
                        .excel_row] === 'actual').length;
                    const omitidas = pendientes.filter(f => f.categoria !== 'conflicto').length + conflictosActual;
                    const nuevos = limpias + conflictosExcel;

                    let html = '<div class="panel panel-default"><div class="panel-body">';
                    html += '<h4>Confirmación final</h4>';
                    html += '<p>Se registrarán <strong>' + nuevos + '</strong> folios';
                    if (conflictosExcel > 0) {
                        html += ' (' + conflictosExcel + ' de ellos reemplazando datos existentes)';
                    }
                    html += '.</p>';
                    if (conflictosActual > 0) {
                        html += '<p>' + conflictosActual +
                            ' conflicto(s) resueltos conservando el dato actual (no se tocan).</p>';
                    }
                    if (omitidas - conflictosActual > 0) {
                        html += '<p>' + (omitidas - conflictosActual) +
                            ' fila(s) se omitieron por errores (vacías, fuera de remesa, remesa no aceptada, fecha o tipo inválido).</p>';
                    }
                    html += '<div id="progresoGuardado" class="text-muted"></div>';
                    html +=
                        '<button id="btnConfirmar" class="btn btn-accept"><span class="glyphicon glyphicon-floppy-disk"></span> Confirmar y Guardar</button>';
                    html += '</div></div>';
                    root.innerHTML = html;

                    document.getElementById('btnConfirmar').addEventListener('click', function() {
                        guardar(limpias, conflictosExcel);
                    });
                }

                function filaAPayload(fila) {
                    const n = fila.detalle.nuevo;
                    const row = {
                        fo_homo: n.fo_homo,
                        date_reg: n.date_reg,
                        registro: n.registro,
                        banca: n.banca,
                        Ref_Banca: n.Ref_Banca,
                        date_dept: n.date_dept
                    };
                    if (SELECT_TYPE === 2) {
                        row.fo_sis = n.fo_sis;
                        row.fo_uni = n.fo_uni;
                    }
                    return row;
                }

                function guardar() {
                    const btn = document.getElementById('btnConfirmar');
                    btn.disabled = true;
                    btn.textContent = 'Guardando...';

                    const aGuardar = [];
                    FILAS.forEach(function(f) {
                        if (f.categoria === 'limpia') {
                            aGuardar.push(filaAPayload(f));
                        }
                        if (f.categoria === 'conflicto' && resoluciones[f.excel_row] === 'excel') {
                            aGuardar.push(filaAPayload(f));
                        }
                    });

                    const CHUNK = 10;
                    const chunks = [];
                    for (let i = 0; i < aGuardar.length; i += CHUNK) {
                        chunks.push(aGuardar.slice(i, i + CHUNK));
                    }

                    const progreso = document.getElementById('progresoGuardado');

                    function enviar(index) {
                        if (index >= chunks.length) {
                            progreso.textContent = '¡Guardado completo!';
                            setTimeout(function() {
                                window.location.href = '10-control_reception_neo?select_type=' + SELECT_TYPE;
                            }, 800);
                            return;
                        }
                        progreso.textContent = 'Guardando bloque ' + (index + 1) + ' de ' + chunks.length + '...';
                        fetch('10-bulk_registry_range.php?select_type=' + SELECT_TYPE, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded'
                                },
                                body: 'action=bulk_save&id_key_format=0&rows=' + encodeURIComponent(JSON.stringify(
                                    chunks[index]))
                            })
                            .then(r => r.json())
                            .then(function(res) {
                                if (res && res.ok) {
                                    enviar(index + 1);
                                } else {
                                    progreso.textContent = 'Error al guardar el bloque ' + (index + 1) + '.';
                                    btn.disabled = false;
                                    btn.textContent = 'Confirmar y Guardar';
                                }
                            })
                            .catch(function() {
                                progreso.textContent = 'Error de conexión en el bloque ' + (index + 1) + '.';
                                btn.disabled = false;
                                btn.textContent = 'Confirmar y Guardar';
                            });
                    }

                    if (chunks.length === 0) {
                        progreso.textContent = 'No hay folios nuevos que guardar.';
                        setTimeout(function() {
                            window.location.href = '10-control_reception_neo?select_type=' + SELECT_TYPE;
                        }, 1200);
                        return;
                    }
                    enviar(0);
                }

                renderPaso();
                </script>

                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include_once('layouts/footer.php'); ?>