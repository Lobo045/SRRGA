<?php
  require_once('includes/load.php');
  if (!$session->isUserLoggedIn(true)) { redirect('index.php', false);}
?>

<?php
 // Auto suggetion
    $html = '';
   if(isset($_POST['sug_us_name']) && strlen($_POST['sug_us_name']))
   {
     $usuarios = find_user_by_name($_POST['sug_us_name']);
     if($usuarios){
        foreach ($usuarios as $us):
           $html .= "<li class=\"list-group-item\">";
           $html .= $us['usname'];
           $html .= "</li>";
         endforeach;
      } else {
        $html .= "<li onClick=\"fill(\''.addslashes().'\')\" class=\"list-group-item\">";
        $html .= "No encontrado";
        $html .= "</li>";
      }
      echo json_encode($html);
   }
 ?>

 <?php
 // find all user
  if(isset($_POST['find_name_us']) && strlen($_POST['find_name_us']))
  {
    $solact_title = remove_junk($db->escape($_POST['find_name_us']));
    if($results = find_all_user_info_by_name($solact_title)){
        foreach ($results as $result) {

          $html .= "<tr>";
          $html .= "<td align=\"center\" id=\"s_name\">".$result['id']."</td>";
          $html .= "<td align=\"center\" id=\"s_name\">".$result['usname']."</td>";
          $html .= "<td align=\"center\" id=\"s_name\">".$result['group_name']."</td>";
          $html .= "<td align=\"center\" id=\"s_name\">".$result['place']."</td>";
          $html .= "<td align=\"center\" id=\"s_name\">".$result['area_name']."</td>";
          $html .= "<td align=\"center\" id=\"s_name\">".$result['us_enc']."</td>";
          $html .= "<td align=\"center\" id=\"s_name\">".$result['enc_name']."</td>";
          $html .= "<td align=\"center\" id=\"s_name\">".$result['last_ip']."</td>";

          if($result['user_inhab'] === '1')
          {
           $html .= "<td align=\"center\" id=\"s_name\"><span class=\"label label-success\">Empleado</span></td>";
          }
          else{
            $html .= "<td align=\"center\" id=\"s_name\"><span class=\"label label-danger\">Desocupado</span></td>";
          }


          $html .= "<td align=\"center\" id=\"s_name\"><a href=\"edit_user.php?id=".$result['id']."\" class=\"btn btn-info btn-xs\"  title=\"Editar\" data-toggle=\"tooltip\">
          <span class=\"glyphicon-btn-s glyphicon-pencil\"></span>
          </a></td>";
          $html .= "</tr>";

        }
    } else {
        $html ='<tr><td colspan="10" class="text-center">El usuario no esta Registrado</td></tr>';
    }

    echo json_encode($html);
  }
 ?>
