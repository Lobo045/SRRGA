<?php
  $user = current_user();
  $uaenc = remove_junk(ucfirst($user['user_enc']));
?>

<ul>
  <li>
    <a href="admin">
    <img class="img-menu" src=".\libs\css\img\W\home.png">
      <span>Panel de control</span>
    </a>
  </li>
  <li>
  <table>
    <a href="#" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\user.png">
      <span>Accesos</span>
    </a>
    </table>
    <ul class="nav submenu">
      <li><a href="area">Departamentos</a> </li>
      <li><a href="group">Roles</a> </li>
      <li><a href="users">Usuarios</a> </li>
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
       <li><a href="solicitudresuplus">Solicitudes Resueltos</a> </li>
       <li><a href="search">Busqueda</a> </li>
   </ul>
  </li>

<li>
    <a href="#" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\rep.png">
       <span>Reportes</span>
      </a>
      <ul class="nav submenu">        
      <?php 
                if ($uaenc === '3')
                echo'<li><a href="report_solicitudes">Solicitud SIDEA por Fecha</a></li>';
                elseif ($uaenc === '2')
                echo'<li><a href="report_solicitudes+">Solicitud SIDEA por Fecha</a></li>';
                elseif ($uaenc === '1')
                echo'<li><a href="report_solicitudesplus">Solicitud SIDEA por Fecha</a></li>';
                elseif ($uaenc === '5')
                echo'<li><a href="report_solicitudesplus">Solicitud SIDEA por Fecha</a></li>';
                else
                echo'<li><a href="#">No Autorizado</a></li>';
      ?>
      </ul>
      <ul class="nav submenu">        
      <?php 
                if ($uaenc === '3')
                echo'<li><a href="report_solicitudes">Solicitud SIDEA por Fecha</a></li>';
                elseif ($uaenc === '2')
                echo'<li><a href="report_solicitudes+">Solicitud SIDEA por Fecha</a></li>';
                elseif ($uaenc === '1')
                echo'<li><a href="report_solicitudesdayplus">Solicitud SIDEA Dia</a></li>';
                elseif ($uaenc === '5')
                echo'<li><a href="report_solicitudesdayplus">Solicitud SIDEA Dia</a></li>';
                else
                echo'<li><a href="#">No Autorizado</a></li>';
      ?>
      </ul>
      <ul class="nav submenu">        
      <?php 
                if ($uaenc === '3')
                echo'<li><a href="#">No Autorizado</a></li>';
                elseif ($uaenc === '2')
                echo'<li><a href="#">No Autorizado</a></li>';
                elseif ($uaenc === '1')
                echo'<li><a href="report_global_a">Reporte Conteo Solicitud</a></li>';
                elseif ($uaenc === '5')
                echo'<li><a href="report_global_a">Reporte Conteo Solicitud</a></li>';
                else
                echo'<li><a href="#">No Autorizado</a></li>';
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
    <a href="mapa" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\map.png">
       <span>Revisar Municipios</span>
      </a>
  </li>
  
</ul>

