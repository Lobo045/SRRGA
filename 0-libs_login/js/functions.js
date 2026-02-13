
function getRemainingTimer(config) {
    var now = new Date();
    var timer = 10000;
    var remainingTimer = 0;
    var startTime = localStorage.getItem("startTime");
    if (startTime === null) {
      if (!config) return 0;
      localStorage.setItem("startTime", now.getTime());
      remainingTimer = timer;
    } else {
      remainingTimer = timer + parseInt(startTime) - now.getTime();
    }
    return remainingTimer;
  }

  function wa(config) {
    var remainingTimer = getRemainingTimer(config);
    console.log(remainingTimer);
    if (remainingTimer > 0) {
      $("#waside").attr("disabled", true).html('<img width="30" height="30" src="./0-libs_login/css/img/gif/loader.gif">');
      $("#sleepside").attr("disabled", true);
      var timeout = setTimeout(function() {
        $("#waside").removeAttr("disabled").html('Acceder');
        $("#sleepside").removeAttr("disabled");
        //window.location = 'index';//
        localStorage.removeItem("startTime");
      }, remainingTimer);
    } else {
      localStorage.removeItem("startTime");
    }
  }
  //wa(false);//