<?php
  $user = current_user();
  $uaenc = remove_junk(ucfirst($user['user_enc']));
?>

<ul>
  <li>
    <a href="admin.php">
    <img class="img-ico" src=".\libs\css\img\W\home.png">
      <span>Panel de control</span>
    </a>
  </li>

  <li>
    <a href="count.php">
    <img class="img-ico" src=".\libs\css\img\W\cancel.png">
      <span>Conteos (Pendiente)</span>
    </a>
  </li>

  <li>
  <table>
    <a href="#" class="submenu-toggle">
    <img class="img-ico" src=".\libs\css\img\W\user.png">
      <span>Accesos</span>
    </a>
    </table>
    <ul class="nav submenu">
      <li><a href="area.php">Departamentos</a> </li>
      <li><a href="group.php">Roles</a> </li>
      <li><a href="users.php">Usuarios</a> </li>
   </ul>
  </li>

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-ico" src=".\libs\css\img\W\note.png">
      <span>Solicitudes</span>
    </a>
    <ul class="nav submenu">
       <li><a href="add_solitip.php">Agregar Solicitud</a> </li>
       <li><a href="solicitud.php">Atender Solicitudes</a> </li>
       <li><a href="solicitall.php">Todas las Solicitudes</a> </li>
       <li><a href="search.php">Busqueda</a> </li>
   </ul>
  </li>

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-ico" src=".\libs\css\img\W\comment.png">
       <span>Llamadas</span>
      </a>
      <ul class="nav submenu">
        <li><a href="add_call.php">Agregar Llamada</a> </li>
        <li><a href="call.php">Ver Registro</a> </li>
      </ul>
  </li>

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-ico" src=".\libs\css\img\W\group.png">
      <span>Brigadas</span>
    </a>
      <ul class="nav submenu">
      <li><a href="view_brig.php">Ver Brigadas Asignadas</a> </li>
        <li><a href="add_brig.php">Registro Brigada</a> </li>
        <li><a href="add_fichcapt.php">Registro Ficha</a> </li>
        <li><a href="add_fichcapt(historico).php">Registro Ficha Historica</a> </li>
        <li><a href="brigadas.php">Control Brigadas</a> </li>
        <li><a href="fichbrig.php">Control Fichas de Brigadas</a> </li>
</ul>
  </li>

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-ico" src=".\libs\css\img\W\map.png">
      <span>Lugares</span>
      </a>
    <ul class="nav submenu">
        <li><a href="state.php">Estado</a> </li>
       <li><a href="municipality.php">Municipio</a> </li>
   </ul>
    </a>
  </li>

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-ico" src=".\libs\css\img\W\equip.png">
      <span>Equipos</span>
    </a>
    <ul class="nav submenu">
       <li><a href="control_inventory.php">Inventario</a> </li>
       <li><a href="product.php">Lista de Equipos (No Terminado)</a></li>
       <li><a href="add_product.php">Agregar Equipos</a> </li>
       <li><a href="mark.php">Marcas</a> </li>
       <li><a href="model.php">Modelos</a> </li>
   </ul>
  </li>

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-ico" src=".\libs\css\img\W\config.png">
      <span>Soporte</span>
    </a>
    <ul class="nav submenu">
       <li><a href="count_support.php">Conteos</a> </li>
       <li><a href="alert_support.php">Alerta de Soporte</a> </li>
       <li><a href="add_support.php">Agregar Soporte</a> </li>
       <li><a href="support.php">Ver Soportes</a> </li>
   </ul>
  </li>

<li>
    <a href="#" class="submenu-toggle">
    <img class="img-ico" src=".\libs\css\img\W\rep.png">
       <span>Reportes</span>
      </a>
      <ul class="nav submenu">        
      <?php 
                if ($uaenc === '3')
                echo'<li><a href="report_solicitudes.php">Solicitud SIDEA por Fecha</a></li>';
                elseif ($uaenc === '2')
                echo'<li><a href="report_solicitudes+.php">Solicitud SIDEA por Fecha</a></li>';
                elseif ($uaenc === '1')
                echo'<li><a href="report_solicitudesplus.php">Solicitud SIDEA por Fecha</a></li>';
                elseif ($uaenc === '')
                echo'<li><a href="#">ERROR</a></li>';
      ?>
      </ul>
      <ul class="nav submenu">        
      <?php 
                if ($uaenc === '3')
                echo'<li><a href="report_solicitudes.php">Solicitud SIDEA por Fecha</a></li>';
                elseif ($uaenc === '2')
                echo'<li><a href="report_solicitudes+.php">Solicitud SIDEA por Fecha</a></li>';
                elseif ($uaenc === '1')
                echo'<li><a href="report_solicitudesdayplus.php">Solicitud SIDEA Dia</a></li>';
                elseif ($uaenc === '')
                echo'<li><a href="#">ERROR</a></li>';
      ?>
      </ul>
      <ul class="nav submenu">        
      <?php 
                if ($uaenc === '3')
                echo'<li><a href="#">ERROR</a></li>';
                elseif ($uaenc === '2')
                echo'<li><a href="#">ERROR</a></li>';
                elseif ($uaenc === '1')
                echo'<li><a href="report_global.php">Reporte Conteo Solicitud</a></li>
                     <li><a href="report_global_user.php">Procesos por Usuario</a></li>';
                elseif ($uaenc === '')
                echo'<li><a href="#">ERROR</a></li>';
      ?>
      </ul>

      <ul class="nav submenu">        
      <?php 
                if ($uaenc === '3')
                echo'<li><a href="#">ERROR</a></li>';
                elseif ($uaenc === '2')
                echo'<li><a href="#">ERROR</a></li>';
                elseif ($uaenc === '1')
                echo'<li><a href="report_equip(a).php">Reporte Equipos</a></li>';
                elseif ($uaenc === '')
                echo'<li><a href="#">ERROR</a></li>';
      ?>
      </ul>
  </li>

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-ico" src=".\libs\css\img\W\book.png">
       <span>Log</span>
      </a>
      <ul class="nav submenu">
        <li><a href="Log.php">Log General</a></li>
        <li><a href="report_log.php">Log Proceso</a></li>
        <li><a href="loguser.php">Log Usuarios</a></li>
      </ul>
  </li>

  <li>
    <a href="mapa.php" class="submenu-toggle">
    <img class="img-ico" src=".\libs\css\img\W\map.png">
       <span>Revisar Municipios</span>
      </a>
  </li>

  <li>
    <a href="ad_mess.php" class="submenu-toggle">
    <img class="img-ico" src=".\libs\css\img\W\comment.png">
       <span>Comentarios</span>
      </a>
  </li>
  
</ul>