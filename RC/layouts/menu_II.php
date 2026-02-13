<!--Soporte-->
<?php
  $user = current_user();
  $uaenc = remove_junk(ucfirst($user['user_enc']));
  $usare = remove_junk(ucfirst($user['user_dept']));
?>

<ul>
  <li>
    <a href="home">
    <img class="img-menu" src=".\libs\css\img\W\home.png">
      <span>Inicio</span>
    </a>
  </li>

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\equip.png">
      <span>Equipos</span>
    </a>
    <ul class="nav submenu">
    <li><a href="control_inventory_user">Inv. por Usuario</a> </li>
    <?php 
                if ($usare === '1')
                echo'<li><a href="control_inventory">Inventario</a> </li>
                     <li><a href="equipdown">Equipos para Baja</a></li>';
                elseif ($usare === '2')
                echo'<li><a href="#">X</a> </li>';
      ?>
   </ul>
  </li>

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\config.png">
      <span>Soporte</span>
    </a>
    <ul class="nav submenu">
      <li><a href="support">Administrar Soportes</a> </li>
      <li><a href="alert_support">Alerta de Soporte</a> </li>
      <li><a href="count_support">Conteos</a> </li>
   </ul>
  </li>

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\group.png">
      <span>Brigadas</span>
    </a>
    <ul class="nav submenu">
       <li><a href="add_brig">Agregar Brigada</a> </li>
       <li><a href="view_brig">Ver Brigadas</a> </li>
   </ul>
  </li>

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\note.png">
       <span>Solicitudes</span>
      </a>
      <ul class="nav submenu">
      <li><a href="add_solitip">Agregar Solicitud</a> </li>
     </ul>
     <ul class="nav submenu">
     <?php 
                if ($uaenc === '3')
                echo'<li><a href="solicitudpen">Pendientes</a></li>';
                elseif ($uaenc === '2')
                echo'<li><a href="solicitudpen+">Pendientes</a></li>';
                elseif ($uaenc === '1')
                echo'<li><a href="solicitudpen+">Pendientes</a></li>';
                elseif ($uaenc === '')
                echo'<li><a href="#">ERROR</a></li>';
      ?>
     </ul>
     <ul class="nav submenu">
      <?php 
                if ($uaenc === '3')
                echo'<li><a href="solicitudresu">Solucionados</a></li>';
                elseif ($uaenc === '2')
                echo'<li><a href="solicitudresu+">Solucionados</a></li>';
                elseif ($uaenc === '1')
                echo'<li><a href="solicitudresu+">Solucionados</a></li>';
                elseif ($uaenc === '')
                echo'<li><a href="#">ERROR</a></li>';
      ?>
      <li><a href="search">Busqueda</a> </li>
     </ul>
  </li>

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\book.png">
       <span>Reportes</span>
      </a>
      <ul class="nav submenu"> 
      <li><a href="report_global_user">Reporte Completo</a> </li>       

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
