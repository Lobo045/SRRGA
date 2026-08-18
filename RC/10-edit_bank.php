<?php
  $page_title = 'Finalizados';
  require_once('includes/load.php');

  page_require_level(9);
  $user = current_user();
  $place = remove_junk(ucfirst($user['pla_us']));
  $usfix = remove_junk(ucfirst($user['id']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));

  $start = isset($_GET['start_date']) && $_GET['start_date'] !== '' ? (int)$_GET['start_date'] : NULL;
  $end = isset($_GET['end_date']) && $_GET['end_date'] !== '' ? (int)$_GET['end_date'] : NULL;
  $select_type = $_GET['select_type'] ?? NULL;

  $data_info = search_keyFormat($user['pla_us'], $select_type);


  if($start != NULL AND $end != NULL){
    if(!verify_range($start, $select_type, $place)){
      $session->msg("d", "El numero de folio {$start} no esta registrado");
      redirect('10-control_reception_neo?select_type='.$select_type);
    }
    if(!verify_range($end, $select_type, $place)){
      $session->msg("d", "El numero de folio {$end} no esta registrado");
      redirect('10-control_reception_neo?select_type='.$select_type);
    }
  }

  $date_reg = $_GET['data-date_reg'] ?? '';
  $fo_uni = $_GET['data-fo_uni'] ?? '';
  $banca = $_GET['data-banca'] ?? '';
  $ref_banca = $_GET['data-ref_banca'] ?? '';
  $date_dept = $_GET['data-date_dept'] ?? '';
  $data_23 = isset($_GET['data-23']) && $_GET['data-23'] !== '' ? (int)$_GET['data-23'] : '';


  // $prueb = lookup_disc('11', $place, $select_type, $start, $end);

  if($select_type === '1'){
  $nombreformato= get_name_doc_unic();
  }
  if($select_type === '2'){
  $nombreformato = get_name_doc();

  }

  $querryHelper = " ";
  if($data_23 == ''){
      $querryHelper = "AND fo_homo >= {$start} AND fo_homo <= {$end}";
  }else{
      $querryHelper = "AND fo_homo >= {$start} AND fo_homo <= {$end} AND registro = {$data_23}";
  }

  $pages = null;
  $result = null;
  if ($start !== NULL && $end !== NULL) {
      $pages = new Paginator;
      $pages->default_ipp = 10;

      $sql_forms = $db->query(
          "SELECT DISTINCT id FROM formato_almacen a WHERE a.lugar = {$place} AND a.select_type = {$select_type} {$querryHelper} GROUP BY a.fo_homo ASC"
      );
      $pages->items_total = $sql_forms->num_rows;
      $pages->mid_range = 9;
      $pages->paginate();

      $result = $db->query(
          "SELECT * FROM formato_almacen a WHERE a.lugar = {$place} AND a.select_type = {$select_type} {$querryHelper} GROUP BY a.fo_homo ASC" . $pages->limit
      );
  }
?>


<?php
if (isset($_POST['edit_total'])) {
    global $db;

    $query = ""; 
    $filter = "";
    if($date_reg != ''){
      $query .= " date_reg = '{$date_reg} 00:00:00', ";    
    }
    if($banca != ''){
      $query .= " banca = '{$banca}', ";    
    }
    if($ref_banca != ''){
      $query .= " Ref_Banca = '{$ref_banca}', ";    
    }
    if($date_dept != ''){
      $query .= " date_dept = '{$date_dept}', ";    
    }
    if($fo_uni != ''){
      $query .= " fo_uni = '{$fo_uni}', ";    
    }
    if($data_23 != ''){
      $filter = " AND registro = {$data_23}";
    }

    $sql  = "UPDATE formato_almacen";
    $sql .=" SET {$query} cancel = CURRENT_TIMESTAMP";
    $sql .=" WHERE lugar = {$place} and select_type = {$select_type} AND fo_homo >= {$start} AND fo_homo <= {$end} {$filter}";
    $db->query($sql);
    $affected = $db->affected_rows();
    $session->msg("s", "{$affected} registro(s) actualizado(s) con folio {$start} a {$end}");
    redirect('10-control_reception_neo?select_type='.$select_type);
}
?>
<?php include_once('layouts/header.php'); ?>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-headingsolu clearfix">
                <strong>
                    <span class="glyphicon-panel glyphicon-level-up"></span>
                    <span>Editar Datos Bancarios Por Fecha</span>
                </strong>
                <div class="pull-right">
                    <a href="10-control_reception_neo?select_type=<?php echo $select_type ?>"
                        class="btn btn-default"><span class="glyphicon-btn-xl glyphicon-arrow-left"></span>Regresar</a>
                    <a value="Reload Page" onclick="history.go(0)" class="btn btn-primary"><span
                            class="glyphicon-btn-xl glyphicon-repeat"></span>Recargar Datos</a>

                </div>
            </div>
            <div class="mb-3">

                <table class="table">
                    <tr>
                        <th class="text-center" style="width: 30%;">Datos de Formato:</th>
                    </tr>
                </table>

                <table class="table menu-content">
                    <form id="rangeForm" class="form-inline text-center">

                        <td class="text-center" style="width: 5%;">
                            <label for="data-date_reg" class="control-label">Fecha De Registro:</label><br>
                            <input value="<?php echo $date_reg ?>" id="data-date_reg" type="date"
                                name="data-date_reg" min="2010-01-01" max="2050-12-31"
                                class="form-control form-number text-center" title="Fecha en la que se hizo el registro"
                                data-toggle="tooltip">
                        </td>
                        <?php if($select_type === '2'): ?>

                        <td class="text-center" style="width: 5%;">
                            <label for="data-fo_uni" class="control-label">No. Cadena de acta:</label><br>
                            <input value="<?php echo $fo_uni ?>" id="data-fo_uni" type="text" class="form-control"
                                name="data-fo_uni" placeholder="(opcional)" title="Numero de cadena de acta"
                                data-toggle="tooltip">
                        </td>
                        <?php endif ?>

                        <td class="text-center" style="width: 10%;">
                            <label for="data-banca">INSTITUCION BANCARIA:</label>
                            <input value="<?php echo $banca ?>" id="data-banca" type="text"
                                class="form-control" name="data-banca" placeholder="Ej. Afirme, Banamex, etc."
                                title="Insititucion bancaria donde se realizo el pago" data-toggle="tooltip">
                        </td>
                        <td class="text-center" style="width: 10%;">
                            <label for="data-ref_banca">REFERENCIA DEPÓSITO:</label>
                            <input value="<?php echo $ref_banca ?>" id="data-ref_banca" type="text" class="form-control"
                                name="data-ref_banca" placeholder="#" title="Numero de referencia del depósito"
                                data-toggle="tooltip">
                        </td>

                        <td class="text-center" style="width: 5%;">
                            <label for="data-date_dept" class="control-label">Fecha De Deposito:</label>
                            <input value="<?php echo $date_dept ?>" id="data-date_dept" type="date"
                                name="data-date_dept" min="2010-01-01" max="2050-12-31"
                                class="form-control form-number text-center"
                                title="Fecha en la que se realizo el deposito" data-toggle="tooltip">
                        </td>
                </table>

                <table class="table">
                    <td class="text-center" style="width: 1%;"></td>

                    <td class="text-center" style="width: 10%;">
                        <label for="start_date">Desde:</label>
                        <input value="<?php echo $start ?>" id="start_date" name="start_date" type="text"
                            class="form-control text-center" placeholder="" title="Nombre de Insititucion Bancaria"
                            data-toggle="tooltip">

                    </td>
                    <td class="text-center" style="width: 1%;"></td>
                    <td class="text-center" style="width: 10%;">
                        <label for="end_date">Hasta:</label>
                        <input value="<?php echo $end ?>" id="end_date" name="end_date" type="text"
                            class="form-control text-center" placeholder="" title="Nombre de Insititucion Bancaria"
                            data-toggle="tooltip">

                    </td>
                    <input type="hidden" name="select_type" value="<?php echo $select_type; ?>">
                    <td class="text-center" style="width: 1%;"></td>

                    <td class="text-center" style="width: 10%;">
                        <?php if($select_type === "1"): ?>
                        <label for="data-23">FORMATO ÚNICO:</label>

                        <?php elseif($select_type === "2"): ?>
                        <label for="data-23">FORMATO HOMOLOGADO:</label>

                        <?php endif; ?>

                        <!-- <input type="text" class="form-control" name="data-3" placeholder="No." title="Numero de oficio de subsidio." data-toggle="tooltip" > -->
                        <select class="form-control" name="data-23" placeholder="Seleccionar" max="200"
                            id="data-23">
                            <option value="">[Seleccionar]</option>
                            <?php $i = 1; while ($i < count($nombreformato)):?>
                            <?php if((int)$data_23 === $i): ?>
                            <option value="<?php echo $i ?>" selected>
                                <?php 
                                    if($select_type === '1'){
                                    print_r($nombreformato[$i]['name']);
                                    }else{
                                    print_r($nombreformato[$i][1]);
                                    };  
                                $i++?>
                            </option>
                            <?php else: ?>
                            <option value="<?php echo $i ?>">
                                <?php
                                    if($select_type === '1'){
                                    print_r($nombreformato[$i]['name']);
                                    }else{
                                    print_r($nombreformato[$i][1]);
                                    };    
                                $i++?>
                            </option>
                            <?php endif ?>
                            <?php endwhile; ?>
                        </select>
                    </td>
                </table>





                <table class="table">
                    <td class="text-right" style="width: 20%;"></td>

                    <td class="text-right" style="width: 1%;">
                        <button class="btn btn-accept" type="submit"><span
                                class="glyphicon-btn-xl glyphicon-search"></span> Buscar </button>
                        </form>
                    </td>
                    <td class="text-right" style="width: 1%;">
                        <form method="post" enctype="multipart/form-data" class="form-inline">

                            <?php if ($start === NULL || $end === NULL): ?>
                            <button id='A_D' class="pull-right btn btn-danger" disabled>
                                <span class="glyphicon-btn-xl glyphicon-share-alt"></span> Actualizar datos
                            </button>
                            <?php else: ?>
                            <button id='A_D' type="button" class="pull-right btn btn-danger" data-toggle="modal" data-target="#modalConfirmarActualizar">
                                <span class="glyphicon-btn-xl glyphicon-share-alt"></span> Actualizar datos
                            </button>

                            <div class="modal fade" id="modalConfirmarActualizar" tabindex="-1" role="dialog" aria-labelledby="modalConfirmarActualizarLabel">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content" style="text-align: left;">
                                  <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title" id="modalConfirmarActualizarLabel">
                                      <span class="glyphicon glyphicon-warning-sign"></span> Confirmar actualización masiva
                                    </h4>
                                  </div>
                                  <div class="modal-body">
                                    <p>Se actualizarán <strong><?php echo (int)$pages->items_total; ?></strong>
                                       registro(s) con folio <strong><?php echo remove_junk($start); ?></strong>
                                       a <strong><?php echo remove_junk($end); ?></strong>
                                       <?php if ($data_23 !== ''): ?>(filtrado por tipo de registro <?php echo remove_junk($data_23); ?>)<?php endif; ?>.</p>
                                    <ul>
                                      <?php if ($date_reg != ''): ?><li>Fecha de registro &rarr; <?php echo remove_junk($date_reg); ?></li><?php endif; ?>
                                      <?php if ($banca != ''): ?><li>Institución bancaria &rarr; <?php echo remove_junk($banca); ?></li><?php endif; ?>
                                      <?php if ($ref_banca != ''): ?><li>Referencia bancaria &rarr; <?php echo remove_junk($ref_banca); ?></li><?php endif; ?>
                                      <?php if ($date_dept != ''): ?><li>Fecha de depósito &rarr; <?php echo remove_junk($date_dept); ?></li><?php endif; ?>
                                      <?php if ($select_type === '2' && $fo_uni != ''): ?><li>No. cadena de acta &rarr; <?php echo remove_junk($fo_uni); ?></li><?php endif; ?>
                                    </ul>
                                    <div class="alert alert-warning">Esta acción no se puede deshacer.</div>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                    <button type="submit" name="edit_total" class="btn btn-danger">
                                      <span class="glyphicon-btn-xl glyphicon-share-alt"></span> Confirmar y Actualizar
                                    </button>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <?php endif ?>

                        </form>
                    </td>
                </table>

                </table>
                <table class="table">
                    <tr>
                        <th class="text-center" style="width: 100%;">Tabla de registros:</th>
                    </tr>
                </table>
            </div>
            <table class="table">

                <?php if($start != NULL): ?>

                <div class="panel-body">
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
                        <th class="text-center" style="width: 3%;">#</th>
                        <?php if($select_type === '1'): ?>
                        <th class="text-center" style="width: 10%;">FECHA DE REGISTRO:</th>
                        <th class="text-center" style="width: 10%;">No. DE FOLIO UNICO:</th>
                        <th class="text-center" style="width: 10%;">TIPO DE REGISTRO:</th>
                        <!-- <th class="text-center" style="width: 5%;">INGRESO/SUBSIDIO:</th> -->
                        <th class="text-center" style="width: 10%;">INSTITUCIÓN BANCARIA:</th>
                        <th class="text-center" style="width: 10%;">No. De Referencia Bancaria y/o Oficio:</th>
                        <th class="text-center" style="width: 10%;">FECHA DE DEPÓSITO:</th>
                        <th class="text-center" style="width: 4%;">Acciones:</th>
                        <?php endif ?>

                        <?php if($select_type === '2'): ?>
                        <th class="text-center" style="width: 10%;">FECHA DE REGISTRO:</th>
                        <th class="text-center" style="width: 10%;">No. DE FOLIO HOMOLOGADO:</th>
                        <th class="text-center" style="width: 10%;"> FOLIO SISTEMA :</th>
                        <th class="text-center" style="width: 10%;"> FOLIO FORMATO ÚNICO (NAC):</th>
                        <th class="text-center" style="width: 10%;">TIPO DE REGISTRO:</th>
                        <th class="text-center" style="width: 5%;">INGRESO/SUBSIDIO:</th>
                        <th class="text-center" style="width: 10%;">INSTITUCIÓN BANCARIA:</th>
                        <th class="text-center" style="width: 10%;">No. De Referencia Bancaria y/o Oficio:</th>
                        <th class="text-center" style="width: 10%;">FECHA DE DEPÓSITO:</th>
                        <th class="text-center" style="width: 4%;">Acciones:</th>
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
                        <?php if($select_type === '1'): ?>
                        <td class="text-center"> <?php echo remove_junk($val['id']);;?></td>
                        <td class="text-center"> <?php echo remove_junk($val['date_reg']); ?></td>
                        <td class="text-center"> <?php echo remove_junk($val['fo_homo']);?></td>
                        <td class="text-center"> <?php echo remove_junk($nombreformato[$val['registro']]['name']); ?></td>
                        <td class="text-center"> <?php echo remove_junk($val['banca']); ?></td>
                        <td class="text-center"> <?php echo remove_junk($val['Ref_Banca']); ?></td>
                        <td class="text-center"> <?php echo remove_junk($val['date_dept']); ?></td>
                        <?php endif ?>

                        <?php if($select_type === '2'): ?>
                        <td class="text-center"> <?php echo remove_junk($val['id']);;?></td>
                        <td class="text-center"> <?php echo remove_junk($val['date_reg']); ?></td>
                        <td class="text-center"> <?php echo remove_junk($val['fo_homo']);?></td>
                        <td class="text-center"> <?php echo remove_junk($val['fo_uni']);?></td>
                        <td class="text-center"> <?php echo remove_junk($val['fo_sis']);?></td>
                        <td class="text-center"> <?php echo remove_junk($nombreformato[$val['registro']][1]); ?></td>
                        <td class="text-center"> <?php echo remove_junk($val['precio']); ?></td>
                        <td class="text-center"> <?php echo remove_junk($val['banca']); ?></td>
                        <td class="text-center"> <?php echo remove_junk($val['Ref_Banca']); ?></td>
                        <td class="text-center"> <?php echo remove_junk($val['date_dept']); ?></td>

                        <?php endif ?>
                        <td class="text-center" <?php //Funcion de Botones?>>
                            <a href="10-edit_registry?select=<?php echo (int)$val['select_type'];?>&id=<?php echo (int)$val['id'];?>"
                                class="btn btn-warning btn-xs" title="Editar Archivo" data-toggle="tooltip"><span
                                    class="glyphicon-btn-s glyphicon-pencil"></span></a>
                        </td>
                    </tr>
                    <?php 
                        }
                    }else{?>
                    <tr>
                        <td colspan="13" align="center"><strong>No se Encontraron Resultados!</strong></td>
                    </tr>
                    <?php } ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="13" align="center"><strong>No se Encontraron Resultados!</strong></td>
                    </tr>
                    <?php endif  ?>

                </tbody>
            </table>
            <table class="table">
                <td class="text-right" style="width: 10%;">
                </td>

            </table>

        </div>
    </div>



</div>


<script>
const form = document.getElementById("rangeForm");
const submitBtn = document.getElementById("A_D");

if (form && submitBtn) {
    Array.from(form.elements).forEach(input => {
        input.addEventListener("input", () => {
            submitBtn.disabled = true;
        });
    });
}
</script>

<?php include_once('layouts/footer.php'); ?>