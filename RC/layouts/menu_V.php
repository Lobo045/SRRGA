
<?php
  $user = current_user();
  $area  = remove_junk(ucfirst($user['user_dept']));
  $uaenc = remove_junk(ucfirst($user['user_enc']));
?>

<ul>
  <li>
    <a href="home">
    <img class="img-menu" src=".\libs\css\img\W\home.png">
    <span>Inicio</span>
    </a>
  </li>

  <?php if($area === '20'): //Mostrar si el Departamento Captura?>
  <li>
    <a href="vista">
    <img class="img-menu" src=".\libs\css\img\W\monit.png">
    <span>Monitoreo</span>
    </a>
  </li>
  <li>
  <?php endif;?>

  <li>
    <a href="#" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\note.png">
    <span>Solicitudes</span>
    </a>
    <ul class="nav submenu">
    <li><a href="add_solitip">Agregar Solicitud</a> </li>
    <?php 
      if ($uaenc === '3')
      echo'<li><a href="solicitud">Ver Solicitudes</a></li>';
      elseif ($uaenc === '2')
      echo'<li><a href="solicitudpen+">Pendientes</a></li>';
      elseif ($uaenc === '1')
      echo'<li><a href="solicitudpen+">Pendientes</a></li>';
      elseif ($uaenc === '')
      echo'<li><a href="#">ERROR</a></li>';
      ?>
      <?php 
        if ($uaenc === '3')
        echo'';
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
       <li><a href="report_global_user">Solicitud SIDEA por Fecha</a></li>
      </ul>
  </li>

  <li>
    <a href="mapa" class="submenu-toggle">
    <img class="img-menu" src=".\libs\css\img\W\map.png">
       <span>Revisar Municipios</span>
      </a>
  </li>

</ul>
