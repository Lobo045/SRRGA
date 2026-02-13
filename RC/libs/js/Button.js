function Validator_NCap() {
  let a = document.getElementById("data-01").value;
  let b = document.getElementById("data-02").value;
  let c = document.getElementById("data-03").value;
  let d = document.getElementById("data-04").value;
  let e = document.getElementById("data-05").value;
  let f = document.getElementById("data-06").value;
  let g = document.getElementById("data-07").value;
  let h = document.getElementById("data-08").value;
  let i = document.getElementById("data-09").value;
  let j = document.getElementById("data-10").value;
  let k = document.getElementById("data-11").value;
  let l = document.getElementById("data-12").value;

  // If x is Not a Number or less than one or greater than 10
  let text;
  if (!a || !b || !c || !d || !e || !f || !g || !h || !i || !j || !k || !l) {
    $("#waside").attr("disabled", true).html('<span class="glyphicon-btn-s glyphicon-alert"></span> Falta un dato, Favor de llenarlo');
    var timeout = setTimeout(function() {$("#waside").removeAttr("disabled").html('<span class="glyphicon-btn-s glyphicon-floppy-disk"></span> Guardar');}, 10000);
  } else {
    $("#waside").attr("hidden", true);
    var timeout = setTimeout(function() {$("#waside").attr("disabled", true).html('Espere, esto esta tardando mas de lo esperado....');}, 10000);
    //var interval = localStorage.getItem(interval);
    //if (!interval) {
      //var now = new Date();
      //var timer = 10000;
      //var interval = now.getTime()
      //var interval = timer + parseInt(interval) - now.getTime();
      //console.log(interval);
      //console.log("Vacio")
      var timeout = setTimeout(function() {location.reload();text = "Completo"; document.getElementById("message").innerHTML = text;}, 6000);
    //}
    //else {
      //$("#waside").attr("hidden", true);
      //console.log(interval); 
      //console.log("lleno")

      //if(interval > 0)
      //var interval = 0;
      //var timeout = setTimeout(function() {text = "Completo"; document.getElementById("message").innerHTML = text;}, interval);
      //console.log(interval);
    //}
  }
}

function Validator_DCap() {
  let a = document.getElementById("data-01").value;
  let b = document.getElementById("data-02").value;
  let c = document.getElementById("data-03").value;
  let d = document.getElementById("data-04").value;
  let e = document.getElementById("data-05").value;
  let f = document.getElementById("data-06").value;
  let g = document.getElementById("data-07").value;
  let h = document.getElementById("data-08").value;
  let i = document.getElementById("data-09").value;
  let j = document.getElementById("data-10").value;
  let k = document.getElementById("data-11").value;

  // If x is Not a Number or less than one or greater than 10
  let text;
  if (!a || !b || !c || !d || !e || !f || !g || !h || !i || !j || !k) {
    $("#waside").attr("disabled", true).html('<span class="glyphicon-btn-s glyphicon-alert"></span> Falta un dato, Favor de llenarlo');
    var timeout = setTimeout(function() {$("#waside").removeAttr("disabled").html('<span class="glyphicon-btn-s glyphicon-floppy-disk"></span> Guardar');}, 10000);
  } else {
    $("#waside").attr("hidden", true);
    var timeout = setTimeout(function() {$("#waside").attr("disabled", true).html('Espere, esto esta tardando mas de lo esperado....');}, 10000);
    //var interval = localStorage.getItem(interval);
    //if (!interval) {
      //var now = new Date();
      //var timer = 10000;
      //var interval = now.getTime()
      //var interval = timer + parseInt(interval) - now.getTime();
      //console.log(interval);
      //console.log("Vacio")
      var timeout = setTimeout(function() {location.reload();text = "Completo"; document.getElementById("message").innerHTML = text;}, 6000);
    //}
    //else {
      //$("#waside").attr("hidden", true);
      //console.log(interval); 
      //console.log("lleno")

      //if(interval > 0)
      //var interval = 0;
      //var timeout = setTimeout(function() {text = "Completo"; document.getElementById("message").innerHTML = text;}, interval);
      //console.log(interval);
    //}
  }
}

function Validator_MCap() {
  let a = document.getElementById("data-01").value;
  let b = document.getElementById("data-02").value;
  let c = document.getElementById("data-03").value;
  let d = document.getElementById("data-04").value;
  let e = document.getElementById("data-05").value;
  let f = document.getElementById("data-06").value;
  let g = document.getElementById("data-07").value;
  let h = document.getElementById("data-08").value;
  let i = document.getElementById("data-09").value;
  let j = document.getElementById("data-10").value;
  let k = document.getElementById("data-11").value;
  let m = document.getElementById("data-12").value;
  let n = document.getElementById("data-13").value;
  let l = document.getElementById("data-14").value;
  let text;
  if (!a || !b || !c || !d || !e || !f || !g || !h || !i || !j || !k || !m || !n || !l) {
    $("#waside").attr("disabled", true).html('<span class="glyphicon-btn-s glyphicon-alert"></span> Falta un dato, Favor de llenarlo');
    var timeout = setTimeout(function() {$("#waside").removeAttr("disabled").html('<span class="glyphicon-btn-s glyphicon-floppy-disk"></span> Guardar');}, 10000);
  } else {
    $("#waside").attr("hidden", true);
    var timeout = setTimeout(function() {$("#waside").attr("disabled", true).html('Espere, esto esta tardando mas de lo esperado....');}, 10000);
    var timeout = setTimeout(function() {location.reload();text = "Completo"; document.getElementById("message").innerHTML = text;}, 6000);
  }
}
