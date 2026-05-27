<!DOCTYPE html>
<?php
  require_once('includes/load.php');
  $user       = current_user(); 
  $online     = remove_junk(ucfirst($user['us_online']));
  $last_ip    = remove_junk(ucfirst($user['last_ip']));
  $status     = remove_junk(ucfirst($user['status']));
  $see_names  = find_name('1');
  $_SESSION['loggedin_time'] = time();
  $usdepto      = remove_junk(ucfirst($user['user_dept']));
  $usgroup      = remove_junk(ucfirst($user['user_level']));
  $ustype       = remove_junk(ucfirst($user['user_enc']));
  $see_area     = find_namearea($usdepto);
  $see_group    = find_namegroup($usgroup);
  $see_type     = find_nametype($ustype);
  $uaenc        = remove_junk(ucfirst($user['user_enc']));
  $usarea       = remove_junk(ucfirst($user['user_dept']));
  $inhab        = remove_junk(ucfirst($user['user_inhab']));
  $ip_now       = $_SERVER['REMOTE_ADDR'];
?>

<?php
// $df contiene el número de bytes disponibles en "/"
$df = disk_free_space("/");

// En Windows:
$ds = disk_total_space("C:");
$df_c = disk_free_space("C:");
?>

<?php //Clasificacion
    if ($inhab === '0'){
      header("refresh:5;url=../logout");
    }
    elseif($status  === '0'){
      $session->msg('d',"Este usuario se encuentra ahora inactivo, se está cerrando esta sección..");
      header("refresh:10;url=../logout");
    }
    elseif (empty($usarea)){
      //redirect('../',false);
      header("Location: ../logout");
    }
    elseif ($usarea === '0'){
      //redirect('../',false);
      header("Location: ../logout");
    }
    elseif($online === '0'){
      $session->msg('w',"Se está accediendo en otro equipo o se cerro la sección en otro equipo, se está cerrando esta sección.");
      header("refresh:10;url=../logout");
    }
    elseif($last_ip <> $ip_now){
      $session->msg('w',"Se está accediendo en otro equipo o se cerro la sección en otro equipo, se está cerrando esta sección.");
      header("refresh:10;url=../logout");
    }
    else{
      echo'';
    }


    //session_start();
    //if (!isset($_SESSION['tiempo'])) {
    //    $_SESSION['tiempo']=time();
    //}
    //else if (time() - $_SESSION['tiempo'] > 21600) {
    //    session_destroy();
    //    header("Location: ../logout");
    //    die();  
    //}
    //$_SESSION['tiempo']=time(); //Si hay actividad seteamos el valor al tiempo actual
?>

<script type="text/javascript">
    //var timer = 0;
    function set_interval() {
    <?php if($user['id'] == "6"): ?> //Una modifiacion para Isabel para que su seccion dure 4 horas 
    timer = setInterval("auto_logout()", 14400000);
    <?php else: ?>                   //Una hora para los demas 
    timer = setInterval("auto_logout()", 3600000);
    <?php endif ?>
    }
    
    function reset_interval() {
    if (timer != 0) {
    clearInterval(timer);
    timer = 0;
    // second step: implement the timer again
    <?php if($user['id'] == "6"): ?> //Una modifiacion para Isabel para que su seccion dure 4 horas 
    timer = setInterval("auto_logout()", 14400000);
    <?php else: ?>                   //Una hora para los demas 
    timer = setInterval("auto_logout()", 3600000);
    <?php endif ?>
    // completed the reset of the timer
    }
  }
  function auto_logout() {

    window.location = "../logout?data=logout";
  }
</script>

<script type="text/javascript">
  function wordcounter(this_field) {
	show_word_count = true;
	show_char_count = false;
	var char_count = this_field.value.length;
	var fullStr = this_field.value + " ";
	var initial_whitespace_rExp = /^[^A-Za-z0-9]+/gi;
	var left_trimmedStr = fullStr.replace(initial_whitespace_rExp, "");
	var non_alphanumerics_rExp = rExp = /[^A-Za-z0-9']+/gi;
	var cleanedStr = left_trimmedStr.replace(non_alphanumerics_rExp, " ");
	var splitString = cleanedStr.split(" ");
	var word_count = splitString.length -1;
	if (fullStr.length <2) {
	word_count = 0;
	}
	if (word_count == 1) {
	wordOrWords = " palabra";
	}
	else {
	wordOrWords = " palabras";
	}
	if (char_count == 1) {
	charOrChars = " car&aacute;cter";
	} else {
	charOrChars = " caracteres";
	}
  document.getElementById('counted').innerHTML = "    " + word_count + wordOrWords + "\n" + "    " + char_count + charOrChars;
  }
</script>

<?php
  header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
  header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado
?>

<html lang="es" oncontextmenu="return false">
  <link href="./libs/images/tab/LogoR.png" rel="icon" type="image/png" />
    <head>
      
    <meta http-equiv="Content-type" content="application/xhtml+xml; charset=UTF-8" />
    <meta http-equiv="Expires" content="0">
    <meta http-equiv="Last-Modified" content="0">
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <title><?php if (!empty($page_title))
      echo remove_junk($page_title);
      elseif(!empty($user))
      echo ucfirst($user['name']);
      else echo "Sistema Reporte";?>
    </title>

<link rel="stylesheet" href="libs/css/main.css?nocache=" />
<link rel="stylesheet" href="libs/css/bootstrap.min.css?nocache=" type="text/css" media="screen" />
<link rel="stylesheet" href="libs/css/modern-overrides.css?nocache=" type="text/css" media="screen" />

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
setInterval(myTimer, 1000);
function myTimer() {
 const d = new Date();
 d.getTime();
 document.getElementById("demo").innerHTML = d.toLocaleTimeString();
}
</script>


</head>
  <?php //<body oncontextmenu="return false" onload="iniciar()" onkeypress="parar()" onclick="parar()">?>
  <body oncontextmenu="return false" id="homepage" onload="set_interval()" onmousemove="reset_interval()" onclick="reset_interval()" onkeypress="reset_interval()" onscroll="reset_interval()">
  <?php //<body oncontextmenu="return false">?>
  <?php  if ($session->isUserLoggedIn(true)): ?>
    <button id="toggleSidebarBtn" class="buttonTop"><span class="glyphicon glyphicon-align-justify"></span> Menu </button>
<header id="header">
    
  <div class="logo pull-left">
    <tr>
      <td></td>
    </tr>
  </div>

</head>
<body>
  <div class="header-content">
  <div class="header-date pull-left">
      <a href="home"><td class="text-center"><img class="logo-img" src="libs\images\men\LogoRC.png" alt="RGA"></td></a>
    <strong>&nbsp;</strong>
    <strong>&nbsp;</strong>
    <strong>Area: </strong>
    <span class="label label-info">
    <?php foreach ($see_area as  $area): ?>
	  <td class="text-center">
	  <?php echo ($area['area_name']); ?></span>
    <?php endforeach; ?>
    <strong>&nbsp;</strong>
    <strong>&nbsp;</strong>
    <strong>Tipo: </strong>
    <span class="label label-info">
    <?php foreach ($see_type as $type): ?>
	  <td class="text-center">
	  <?php echo ($type['enc_name']); ?></span>
    <?php endforeach; ?>
    <strong>&nbsp;</strong>


    <?php if($usarea === '1'):?>
    <strong><span class="label label-info"><span class="glyphicon-btn-xl glyphicon-hdd"></span>Total: <?php echo bytes($ds); ?></strong>
    <strong>&nbsp;</strong>
      <?php if($df_c >= 16106127360): //B-> 15GB?>
      <strong><span class="label label-success"><span class="glyphicon-btn-xl glyphicon-hdd"></span>Disponible: <?php echo bytes($df_c); ?></strong>
      <?php elseif($df_c <= 16106127360 and $df_c > 10737418240): //B-> 15GB?>
      <strong><span class="label label-success"><span class="glyphicon-btn-xl glyphicon-hdd"></span>Disponible: <?php echo bytes($df_c); ?></strong>
      <?php elseif($df_c <= 10737418240 and $df_c > 8589934592): //B-> 10GB?>
      <strong><span class="label label-success"><span class="glyphicon-btn-xl glyphicon-hdd"></span>Disponible: <?php echo bytes($df_c); ?></strong>
      <?php elseif($df_c <= 8589934592 and $df_c > 6442450944): //B-> 8GB?>
      <strong><span class="label label-warning"><span class="glyphicon-btn-xl glyphicon-hdd"></span>Disponible: <?php echo bytes($df_c); ?></strong>
      <?php elseif($df_c <= 6442450944): //B-> 6GB?>
      <strong><span class="label label-danger"><span class="glyphicon-btn-xl glyphicon-hdd"></span>Advertencia!: <?php echo bytes($df_c); ?></strong>
      <?php endif;?>
    <?php endif;?>
    <strong>&nbsp;</strong>
    <?php //<strong>Tiempo: </strong> ?>
    <?php //<strong><span id="demo" class="label label-info"></strong> ?>
    <strong>&nbsp;</strong>
    <strong>&nbsp;</strong>
    <strong>&nbsp;</strong>
    <strong>&nbsp;</strong>
    </div>
    <div class="pull-right clearfix">
      <ul class="info-menu list-inline list-unstyled">
        <li class="profile">
          <a class="submenu-toggle toggle" href="#">
            <img src="uploads/users/<?php echo $user['image'];?>" alt="user-image" class="img-circle img-profile">
            <span><?php echo remove_junk(ucfirst($user['name']));?> <?php echo remove_junk(ucfirst($user['ap_pat']));?> <?php echo remove_junk(ucfirst($user['ap_mat']));?><i class="caret"></i></span>
          &nbsp;
          </a>
          <ul class="nav submenu">
            <li><a href="edit_account" title="edit account"><span class="glyphicon-btn-xl glyphicon-cog"></span>Configuración</a></li>
            <li class="last"><a href="../logout"><span class="glyphicon-btn-xl glyphicon-off"></span>Salir</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</header>

<div class="sidebar">
    <?php include_once('menu.php'); //New Menu?>
</div>

<?php endif;?>


<?php //CHAT
//<button class="open-button" onclick="openForm()"><img class="img-menu" src=".\libs\css\img\W\comment.png"></button>
//<div class="form-popup" id="myForm">
//  <form action="/action_page.php" class="form-container">
//    <h1>Proximamente</h1>
//    <button type="button" class="btn cancel" onclick="closeForm()">Close</button>
//  </form>
//</div>
?>



<div class="page ">
<div class="container-fluid">



<script>
  function openForm(){
    document.getElementById("myForm").style.display = "block";
  }

  function closeForm(){
    document.getElementById("myForm").style.display = "none";
  }

const sidebar = document.querySelector(".sidebar");
const toggleBtn = document.getElementById("toggleSidebarBtn");
const container = document.querySelector(".container-fluid");
const page = document.querySelector(".page");

const isOpen = localStorage.getItem("sidebarOpen");

// Apply saved state
if (isOpen === "true") {
  sidebar.classList.add("open");
  container.classList.add("shifted");
  page.classList.add("shifted");
  toggleBtn.classList.add("open");
}

toggleBtn.addEventListener("click", () => {
  const open = sidebar.classList.toggle("open");
  container.classList.toggle("shifted");
  page.classList.toggle("shifted");
  toggleBtn.classList.toggle("open");

  localStorage.setItem("sidebarOpen", open);
});


</script>