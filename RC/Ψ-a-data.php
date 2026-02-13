
<?php 
  $user           = current_user();
  $usfix          = remove_junk(ucfirst($user['id']));
  $uaenc          = remove_junk(ucfirst($user['user_enc']));
  $area           = remove_junk(ucfirst($user['user_dept']));
  $usposition     = remove_junk(ucfirst($user['user_carg']));

  $data_select  = $_GET['select'];
  if(isset($data_select)){$select_decry = spec_cha_d($data_select);}
  else{$select_decry = '0';}
?>

<?php 
  if($area === '1' || $area == '4' || $area == '13' || $area == '20' || $area == '24' || $area == '25' || $area === '21'){echo'';} //Informatica y Oficialia de Partes
  else
  {
    $session->msg('d','No tiene permiso para esta ventana.'); redirect('home',false);
  }
  if($uaenc === '1' || $uaenc === '2' || $uaenc === '3' || $uaenc === '5' || $uaenc === '6'){echo'';} //Admin y Encargado
  else
  {
    $session->msg('d','No tiene permiso para esta ventana.'); redirect('home',false);
  }
?>

