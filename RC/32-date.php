<?php
date_default_timezone_set("America/Monterrey"); //Zona Horaria (Si lis datos grabar con una hora adelantada o atrazada cambiar este dato)
$Day    = date('d');
$Month  = date('m');
$Year   = date('Y');

$year   = $Year;
$month  = $Month;
$day    = $Day;
$hour   = '17';
$minute = '00';
$second = '00';
//Countdown Function
function countdown($year, $month, $day, $hour, $minute, $second)
{
  global $return;
  global $countdown_date;
  $countdown_date = mktime($hour, $minute, $second, $month, $day, $year);
  $today = time();
 $diff = $countdown_date - $today;
  if ($diff < 0)$diff = 0;
  $dl = floor($diff/60/60/24);
  $hl = floor(($diff - $dl*60*60*24)/60/60);
  $ml = floor(($diff - $dl*60*60*24 - $hl*60*60)/60);
  $sl = floor(($diff - $dl*60*60*24 - $hl*60*60 - $ml*60));
// OUTPUT
echo "\n<br>";
echo "<strong><span style='font-size:50px;' class='label label-info'>";
echo "Hoy es ".date("j/m/Y - g:i:s A")."<strong>";
echo "\n<br>";
$return = array($dl, $hl, $ml, $sl);
return $return;
}

countdown($year, $month, $day, $hour, $minute, $second);
list($dl,$hl,$ml,$sl) = $return;

?>