var timer = 0;
  function set_interval() {
    timer = setInterval("auto_logout()", 360); //3600000 ms = 1hora
  }
  function reset_interval() {
  if (timer != 0) {
   clearInterval(timer);
   timer = 0;
   // second step: implement the timer again
   timer = setInterval("auto_logout()", 360);
   // completed the reset of the timer
  }
}
function auto_logout() {

  window.location = "../logout?data=logout";
}