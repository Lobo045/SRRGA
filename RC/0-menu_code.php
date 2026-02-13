<?php //Configuracion y Datos
  //Configuracion de la Pagina
    $page_title = 'Menu Codigo Prueba';
    require_once('includes/load.php');
    include_once('layouts/header.php');
    // page_require_level(9);
  //Configuracion de Datos Generales
    $user = current_user();
?>

<?php //Permisos
      //          if ($uaenc === '5')
      //          redirect('home.php',false);
      //          elseif ($uaenc === '4')
      //          echo'';
      //          elseif ($uaenc === '6')
      //          echo'';
      //          elseif ($uaenc === '2')
      //          echo'';
      //          elseif ($uaenc === '1')
      //          echo'';
      //          else
      //          redirect('home.php',false);
?>

<div class="row" <?php //Cuerpo ?>>
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
   </div>

   <?php // Botones ?>
<div class="col-md-12">
<div class="panel panel-default">
<div class="panel-headingop clearfix">
<strong>
<img class="img-tittle" src=".\libs\css\img\B\note.png">
<span>Menu Codigos de Prueba</span>
</strong>
</div>
<div class="panel-body">
 
<table class="table table-bordered table-striped">
<thead>
<tr>
<th class="text-center">#</th>
<th class="text-center">Nombre:</th>
<th class="text-center">Status:</th>
<th class="text-center">Acceso:</th>
</tr>
</thead>

<tbody>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">Modulo de Almacen, entrega de formatos</td>
<td class="text-center">En Proceso</td>
<td class="text-center">
<a href="10-control_formatos_muestra" type="submit" name="Almacen" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\remes.png">Modulo Almacen</a>
</td>
</tr>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">Modulo Cambios</td>
<td class="text-center">En Proceso</td>
<td class="text-center">
<a href="0-control_fix" type="submit" name="Fix" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\setup.png">Modulo FIX</a>
</td>
</tr>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">Modulo Subir Documentos</td>
<td class="text-center">En Proceso</td>
<td class="text-center">
<a href="0-add_doc" type="submit" name="Documentos" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\note.png">Subir Documentos</a>
</td>
</tr>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">Modulo Subir Digitalizacion</td>
<td class="text-center">En Proceso</td>
<td class="text-center">
<a href="digi-control" type="submit" name="Digitalizacion" class="btn btn-accept"><img class="img-botton" src=".\libs\css\img\W\book.png">Modulo Digitalizacion</a>
</td>
</tr>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">Vista de Conteo de Soportes, lugar que mas reportan fallas</td>
<td class="text-center">Revision</td>
<td class="text-center">
<a href="count_supmuni" type="submit" name="Variadas" class="btn btn-info"><img class="img-botton" src=".\libs\css\img\W\enla.png">Conteo de Soportes</a>
</td>
</tr>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">Diferentes Codigos</td>
<td class="text-center">Revision</td>
<td class="text-center">
<a href="code" type="submit" name="Variadas" class="btn btn-info"><img class="img-botton" src=".\libs\css\img\W\bug.png">Ping y Tracert de Servidor</a>
</td>
</tr>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">Codigo para visualizar media</td>
<td class="text-center">Revision</td>
<td class="text-center">
<a href="code2" type="submit" name="Variadas" class="btn btn-info"><img class="img-botton" src=".\libs\css\img\W\equip.png">Video</a>
</td>
</tr>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">Codigo para Comentarios</td>
<td class="text-center">Revision y Falla</td>
<td class="text-center">
<a href="code2" type="submit" name="Variadas" class="btn btn-info"><img class="img-botton" src=".\libs\css\img\W\comment.png">Comentarios</a>
</td>
</tr>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">Modulo de Captura de Libros</td>
<td class="text-center">Detenido</td>
<td class="text-center">
<a href="control_book_cap" type="submit" name="Variadas" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\book.png">Libros de Captura</a>
</td>
</tr>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">Vista para Conteos de solicitudes de SIRABI</td>
<td class="text-center">Deshabilitado</td>
<td class="text-center">
<a href="count_soli" type="submit" name="Variadas" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\category.png">Conteo Solicitudes Sirabi</a>
</td>
</tr>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">Vista de Conteo de Brigadas</td>
<td class="text-center">Deshabilitdo</td>
<td class="text-center">
<a href="count_brig" type="submit" name="Variadas" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\group.png">Conteo de brigadas</a>
</td>
</tr>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">Reporte de SIDEA</td>
<td class="text-center">Deshabilitdo</td>
<td class="text-center">
<a href="report_solicitudesplus" type="submit" name="Variadas" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\nac.png">Reporte de SIDEA-1</a>
</td>
</tr>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">Reporte de SIDEA-2</td>
<td class="text-center">Deshabilitdo</td>
<td class="text-center">
<a href="report_solicitudesdayplus" type="submit" name="Variadas" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\nac.png">Reporte de SIDEA-2</a>
</td>
</tr>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">Reporte de conteo de Solicitudes</td>
<td class="text-center">Deshabilitdo</td>
<td class="text-center">
<a href="report_global" type="submit" name="Variadas" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\nac.png">Reporte de SIDEA-3</a>
</td>
</tr>

<tr>
<td class="text-center"> <?php echo count_id();?></td>
<td class="text-center">Reporte de conteo de Solicitudes en diferente modulo</td>
<td class="text-center">Deshabilitdo</td>
<td class="text-center">
<a href="report_equip(a)" type="submit" name="Variadas" class="btn btn-danger"><img class="img-botton" src=".\libs\css\img\W\nac.png">Reporte de SIDEA-4</a>
</td>
</tr>

<tbody>
</table>

</div>
</div>
</div>

<?php include_once('layouts/footer.php'); ?>
