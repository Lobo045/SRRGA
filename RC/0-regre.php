<?php
date_default_timezone_set("America/Monterrey"); //Zona Horaria (lis datos grabar con una hora adelantada o atrazada cambiar este dato)
/**************************************************************
* TITLE : Countdown to any particular date or event           *
* Credits    : Louai Munajim                                  *
* Notes      : Original script has been modified to           *
             produce difference                               *
*                in seconds, it's more effective as well!     *
***************************************************************/
//Any of following input can be retrieved by GET OR POST.
//Input is set for New Year event.
$Day    = date('d');
$Month  = date('m');
$Year   = date('Y');

$year   = $Year;
$month  = $Month;
$day    = $Day;
// $hour   = '14'; // Horario de Navidad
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
echo "Hoy es ".date("j/F/Y - g:i:s A")."<br/>";
echo "Cuenta Regresiva ".date("j/F/Y - g:i:s A",$countdown_date)."<br/>";
echo "\n<br>";
$return = array($dl, $hl, $ml, $sl);
return $return;
}

countdown($year, $month, $day, $hour, $minute, $second);
list($dl,$hl,$ml,$sl) = $return;
echo "Falta: ".$dl." Dias / ".$hl." Horas / ".$ml." Minutos / ".$sl." Segundos"."\n<br>";
/*
Above snippet produces following output:

Today's date January 12, 2008, XX:XX:XX PM
Countdown date December 31, 2008, 12:00:00 AM

Countdown 353 days XX hours XX minutes XX seconds left
*/
?>