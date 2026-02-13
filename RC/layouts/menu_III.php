<?php //Menu Operador
  $user = current_user();
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $urank = remove_junk(ucfirst($user['user_level']));
?>

<ul>
  <li>
    <a href="vista">
    <img class="img-menu" src=".\libs\css\img\W\monit.png">
      <span>Monitoreo</span>
    </a>
  </li>
  <li>

  <li>
        <a href="#" class="submenu-toggle">
        <img class="img-menu" src=".\libs\css\img\W\bug.png">
          <span>Codigo Prueba</span>
        </a>
          <ul class="nav submenu">
          <li><a href="10-control_rem">Almacen</a> </li>
            <li><a href="0-add_doc">Agregar Documentos</a> </li>
            <li><a href="digi-control">Digitalizacion</a></li>
            <li><a href="code">Ping y Tracert</a> </li>
            <li><a href="code2">Video</a> </li>
            <li><a href="control_book_cap">Libros de Captura</a> </li>
    </ul>
  </li>

  <li>
        <a href="#" class="submenu-toggle">
        <img class="img-menu" src=".\libs\css\img\W\user.png">
          <span>Accesos</span>
        </a>
        <ul class="nav submenu">
          <li><a href="control_user_dept">Usuarios por Depto</a> </li>
          <li><a href="search_user">Buscar Usuario</a> </li>
      </ul>
  </li>    

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\note.png">
      <span>Solicitudes</span>
    </a>
    <ul class="nav submenu">
    <li><a href="add_solitip">Agregar Solicitud</a> </li>
       <li><a href="solicitud">Atender Solicitudes</a> </li>
       <li><a href="solicitall">Todas las Solicitudes</a></li>
       <li><a href="search">Busqueda</a> </li>
   </ul>
  </li>

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\comment.png">
       <span>Llamadas</span>
      </a>
      <ul class="nav submenu">
        <li><a href="add_call">Agregar Llamada</a> </li>
        <li><a href="log_call">Ver Registro</a> </li>
      </ul>
  </li>

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\config.png">
      <span>Soporte</span>
    </a>
    <ul class="nav submenu">
       <li><a href="count_support">Conteos</a> </li>
       <li><a href="add_support">Agregar Soporte</a> </li>
       <li><a href="support">Soportes</a> </li>
   </ul>
  </li>

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\group.png">
      <span>Brigadas</span>
    </a>
    <ul class="nav submenu">
    <li><a href="view_brig">Ver Brigadas</a> </li>
   </ul>
  </li>

<li>
    <a href="#" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\rep.png">
       <span>Reportes</span>
      </a>
      <ul class="nav submenu">
      <li><a href="report_global_user">Atendidas por Usuario</a> </li>        
      <?php 
        if ($uaenc === '3')
        echo'<li><a href="report_solicitudes">Solicitud por Fecha</a></li>';
        elseif ($uaenc === '2')
        echo'<li><a href="report_solicitudes+">Solicitud por Fecha</a></li>';
        elseif ($uaenc === '1')
        echo'<li><a href="report_solicitudesplus">Solicitud por Fecha</a></li>';
        elseif ($uaenc === '')
        echo'<li><a href="#">ERROR</a></li>';
      ?>
      <?php 
        if ($urank   === '3')
        echo'<li><a href="report_global_a">Reporte Global Solicitud</a></li>
            <li><a href="report_global_user">Reporte Solicitud por Usuario</a></li>';
        elseif ($urank === '2')
        echo'<li><a href="report_global_a">Reporte Global Solicitud</a></li>';
        elseif ($urank === '1')
        echo'<li><a href="report_global_a">Reporte Global Solicitud</a></li>';
        elseif ($urank === '')
        echo'<li><a href="#"></a></li>';
      ?>
      </ul>
  </li>

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\book.png">
       <span>Log</span>
      </a>
      <ul class="nav submenu">
        <li><a href="0-data_intern">Datos de Solicitudes</a></li>  
        <li><a href="Log">Log General</a></li>
        <li><a href="report_log">Log Proceso</a></li>
        <li><a href="loguser">Log Usuarios</a></li>
      </ul>
  </li>
  
  <li>
    <a href="inf_place" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\area.png">
      <span>Libreta de Contactos</span>
      </a>
  </li>

  <li>
    <a href="mapa" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\map.png">
       <span>Revisar Municipios</span>
      </a>
  </li>

</ul>

