<?php
  $user       = current_user();
  $uaenc      = remove_junk(ucfirst($user['user_enc']));
  //Nueva Funcion
  $usdept     = remove_junk(ucfirst($user['user_dept']));
  $uslevel	  = remove_junk(ucfirst($user['user_enc']));
  $year       = date('Y');

  $menu       = menu_view_1('0_table_menu',$usdept,$uslevel);
  $menu_name	= menu_view_2($usdept,$uslevel);
  $inhab      = remove_junk(ucfirst($user['user_inhab']));

  $usdata_m   = remove_junk(ucfirst($user['id']));
  $area_m     = remove_junk(ucfirst($user['user_dept']));
?>


<div style="overflow-y: scroll; height:100%;">
<?php if($inhab === '1'): //Menu Habilitado para empleados?>
  <ul>
    <li>
      <a href="0-menu_links">   
        <span class="glyphicon glyphicon-link"></span><span>Link de Interes</span>
      </a>
    </li>
  </ul>
  <?php if($vista === 'NO'): //Menu Habilitado para empleados?>
  <ul>
    <li>
      <a href="Γ-control_data_requests">
        <span class="glyphicon glyphicon-folder-close"></span><span>Compartido (<?php $count_a  = join_view_comp_a($usdata_m,$area_m);  $count_b  = join_view_comp_b($usdata_m,$area_m); foreach ($count_a as $cou_a): foreach ($count_b as $cou_b):  if ($cou_a['perm'] <= $cou_b['view'])  echo '0'; elseif ($cou_a['perm'] <> $cou_b['view']) echo ($cou_a['perm'] - $cou_b['view']); endforeach; endforeach;?>)</span>
      </a>
    </li>
  </ul>
  <ul>
    <li>
      <a href="Π-control_data_requests">
        <span class="glyphicon glyphicon-folder-close"></span><span>Juridico (<?php //$count_a  = join_view_comp_a($usdata_m,$area_m);  $count_b  = join_view_comp_b($usdata_m,$area_m); foreach ($count_a as $cou_a): foreach ($count_b as $cou_b):  if ($cou_a['perm'] <= $cou_b['view'])  echo '0'; elseif ($cou_a['perm'] <> $cou_b['view']) echo ($cou_a['perm'] - $cou_b['view']); endforeach; endforeach;?>)</span>
      </a>
    </li>
  </ul>
  <?php endif;?>

  <?php if($usdept === $menu['menu_dept']): //Menu?>
    <ul>
      <?php
        // 1 sola consulta para los submenus de todos los items,
        // en vez de 2 consultas (count_inmenu_submenu + menu_inmenu_4) por item.
        // Nota: el "$submenu > 1" original comparaba un array contra un int,
        // lo cual en PHP siempre es true (un array siempre es "mayor" que un
        // escalar) -- es decir, el wrapper <ul class="nav submenu"> ya se
        // renderizaba siempre, con o sin items adentro. Se preserva ese
        // mismo comportamiento aqui, solo que sin la consulta redundante.
        $menu_ids_all = array();
        foreach ($menu_name as $mena) { $menu_ids_all[] = remove_junk($mena['id']); }
        $sub_menu_all = menu_inmenu_4_batch($menu_ids_all,$uslevel);
      ?>
      <?php foreach ($menu_name as $mena): ?>

        <?php
          $id_menu  = remove_junk($mena['id']);
          $sub_menu = isset($sub_menu_all[$id_menu]) ? $sub_menu_all[$id_menu] : array();?>
          <li>
            <a href="<?php echo remove_junk($mena['menu_href']);?>" class="submenu-toggle">
              <span style="text-shadow: 1px 1px 1px #454545; color:<?php echo remove_junk($mena['menu_style']);?>;" class="glyphicon <?php echo remove_junk($mena['menu_glyphicon']);?>"></span><span><?php echo remove_junk($mena['menu_name']);?></span>
            </a>
                  <ul class="nav submenu">
                  <?php foreach ($sub_menu as $smena): ?>
                    <li><a style="color:black;" href="<?php echo remove_junk($smena['menu_href']);?>"><?php echo remove_junk($smena['menu_name']);?></a></li>
                  <?php endforeach;?>
                  </ul>
          </li>
      <?php endforeach;?>
    </ul>
  <?php endif; //menu?>

  <?php if($usare === '1'): //Sistemas?>
    <?php if($uaenc === '2'): //Encargado Sistemas?>
      <ul>
        <li>
          <a href="home">
          <span class="glyphicon glyphicon-home"></span><span>Inicio</span>
          </a>
        </li>
        <li>
          <a href="#" class="submenu-toggle">
          <span class="glyphicon glyphicon-th-large"></span><span>Inventario</span>
          </a>
          <ul class="nav submenu">
            <li><a href="control_inventory">Control de Equipos</a></li>
            <li><a href="equipdown">Lista Proceso de Baja</a></li>
            <li><a href="control_inv_baja">Lista Baja</a></li>
          </ul>
        </li>
        <li>
          <a href="#" class="submenu-toggle">
          <span class="glyphicon glyphicon-wrench"></span><span>Soporte</span>
          </a>
          <ul class="nav submenu">
            <li><a href="support">Administrar Soportes</a> </li>
            <li><a href="alert_support">Alerta de Soporte</a> </li>
            <li><a href="count_support">Conteos</a> </li>
          </ul>
        </li>
        <li>
          <a href="#" class="submenu-toggle">
          <span class="glyphicon glyphicon-bold"></span><span>Brigadas</span>
          </a>
          <ul class="nav submenu">
            <li><a href="11-control_brigadas">Control Brigada</a> </li>
            <li><a href="11-view_brig">Ver Brigadas</a> </li>
          </ul>
        </li>
        <li>
          <a href="#" class="submenu-toggle">
          <span class="glyphicon glyphicon-list-alt"></span><span>Solicitudes Actas</span>
          </a>
          <ul class="nav submenu">
            <li><a href="add_solitip">Agregar Solicitud</a> </li>
          </ul>
          <ul class="nav submenu">
            <li><a href="solicitud">Pendientes</a></li>
          </ul>
          <ul class="nav submenu">
            <li><a href="search">Busqueda</a> </li>
          </ul>
        </li>
        <li>
          <a href="#" class="submenu-toggle">
          <span class="glyphicon glyphicon-stats"></span><span>Reportes</span>
            </a>
            <ul class="nav submenu"> 
            <li><a href="0-data_intern">Datos de Solicitudes</a></li>
            <li><a href="report_global_a">Reporte Completo</a> </li>       

        </ul>
        </li>
        <li>
          <a href="inf_place" class="submenu-toggle">
          <span class="glyphicon glyphicon-book"></span><span>Libreta de Contactos</span>
            </a>
        </li>
        <li>
          <a href="mapa" class="submenu-toggle">
          <span class="glyphicon glyphicon-globe"></span><span>Revisar Municipios</span>
            </a>
        </li>
      </ul>
    <?php endif;?> 
  <?php endif; //Sistemas?>

  <?php if($usare === '7'): //Direccion?>
    <ul>
      <li>
      <a href="home" class="submenu-toggle">
      <span class="glyphicon glyphicon-home"></span><span>Inicio</span>
      </a>
      </li>
      <li>
      <a href="10-control_rem" class="submenu-toggle">
      <span class="glyphicon glyphicon-inbox"></span><span>Stock</span>
      </a>
      </li>
      <li>
      <a href="10-control_ent" class="submenu-toggle">
      <span class="glyphicon glyphicon-check"></span><span>Entrega</span>
      </a>
      </li>

      <li>
      <a href="11-control_brigadas?RC=<?php echo $year; ?>" class="submenu-toggle">
      <span class="glyphicon glyphicon-bold"></span></span><span>Brigadas</span>
      </a>
      </li>

      <li>
      <a href="add_comment" class="submenu-toggle">
      <span class="glyphicon glyphicon-comment"></span><span>Comentarios</span>
      </a>
      </li>
    </ul>
  <?php endif; //Direccion?>

  <?php if($usare === '8'): //Administracion?>
    <?php if($uaenc === '2'): //Encargado?>
      <ul>
      <li>
      <a href="home" class="submenu-toggle">
      <span class="glyphicon glyphicon-home"></span><span>Inicio</span>
      </a>
      </li>
      <li>
      <a href="10-control_rem" class="submenu-toggle">
      <span class="glyphicon glyphicon-inbox"></span><span>Stock</span>
      </a>
      </li>
      <li>
      <a href="10-control_ent" class="submenu-toggle">
      <span class="glyphicon glyphicon-check"></span><span>Entrega</span>
      </a>
      </li>

      <li>
      <a href="11-control_brigadas?RC=<?php echo $year; ?>" class="submenu-toggle">
      <span class="glyphicon glyphicon-bold"></span></span><span>Brigadas</span>
      </a>
      </li>

      <li>
      <a href="add_comment" class="submenu-toggle">
      <span class="glyphicon glyphicon-comment"></span><span>Comentarios</span>
      </a>
      </li>

    </ul>
    
    <?php endif;?>
  <?php endif; //Almacen?>
<?php endif;?>
</div>

<?php if($inhab === '0'): //No Habilitado?>
  <ul>
    <li>
      <a href="logout">
        <span style="color:#ba6a67"; class="glyphicon glyphicon-remove"></span><span style="color:#ba6a67";>No Autorizado</span>
      </a>
    </li>
  </ul>
<?php endif;?>
