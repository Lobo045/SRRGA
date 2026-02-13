
/* ------------------------------Busqueda de Equipo por Codigo --------------------------------------*/

// Chequeo de Code
$(document).ready(function() {	
  $('#boxav').on('blur', function(){
  $('#result-boxav').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var code = $(this).val();		
  var dataString = 'boxav='+code;
  $.ajax({
          type: "POST",
          url: "10-check_box_availablity",
          data: dataString,
          success: function(data) {
          $('#result-boxav').fadeIn(1000).html(data);
          }
        });
    });              
});   

//-----------------------------------------------------------------------------

// Chequeo de Orden (10)
$(document).ready(function() {	
    $('#order').on('blur', function(){
    $('#result-order').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
    var order = $(this).val();		
    var dataString = 'order='+order;
    $.ajax({
            type: "POST",
            url: "filter/delivery/10-check_availablity_ord",
            data: dataString,
            success: function(data) {
            $('#result-order').fadeIn(1000).html(data);
            }
          });
      });              
});  

// Chequeo de Rango 1 Entrega de Formatos (10)
$(document).ready(function() {	
    $('#ran1_01_d').on('blur', function(){
    $('#result-ran1_01_d').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
    var ran1 = $(this).val();
    var dataString = 'ran1_01_d='+ran1;
    
    $.ajax({
            type: "POST",
            url: "10-check_ran1_delivery_01",
            data: dataString,
            success: function(data) {
            $('#result-ran1_01_d').fadeIn(1000).html(data);
            }
          });
      });              
}); 

//Format 2
$(document).ready(function() {	
  $('#ran1_02_d').on('blur', function(){
  $('#result-ran1_02_d').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran1 = $(this).val();
  var dataString = 'ran1_02_d='+ran1;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran1_delivery_02",
          data: dataString,
          success: function(data) {
          $('#result-ran1_02_d').fadeIn(1000).html(data);
          }
        });
    });              
}); 

//Format 3
$(document).ready(function() {	
  $('#ran1_03_d').on('blur', function(){
  $('#result-ran1_03_d').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran1 = $(this).val();
  var dataString = 'ran1_03_d='+ran1;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran1_delivery_03",
          data: dataString,
          success: function(data) {
          $('#result-ran1_03_d').fadeIn(1000).html(data);
          }
        });
    });              
});

//Format 4
$(document).ready(function() {	
  $('#ran1_04_d').on('blur', function(){
  $('#result-ran1_04_d').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran1 = $(this).val();
  var dataString = 'ran1_04_d='+ran1;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran1_delivery_04",
          data: dataString,
          success: function(data) {
          $('#result-ran1_04_d').fadeIn(1000).html(data);
          }
        });
    });              
});

//Format 5
$(document).ready(function() {	
  $('#ran1_05_d').on('blur', function(){
  $('#result-ran1_05_d').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran1 = $(this).val();
  var dataString = 'ran1_05_d='+ran1;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran1_delivery_05",
          data: dataString,
          success: function(data) {
          $('#result-ran1_05_d').fadeIn(1000).html(data);
          }
        });
    });              
});

//Format 6
$(document).ready(function() {	
  $('#ran1_06_d').on('blur', function(){
  $('#result-ran1_06_d').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran1 = $(this).val();
  var dataString = 'ran1_06_d='+ran1;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran1_delivery_06",
          data: dataString,
          success: function(data) {
          $('#result-ran1_06_d').fadeIn(1000).html(data);
          }
        });
    });              
});

//Format 7
$(document).ready(function() {	
  $('#ran1_07_d').on('blur', function(){
  $('#result-ran1_07_d').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran1 = $(this).val();
  var dataString = 'ran1_07_d='+ran1;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran1_delivery_07",
          data: dataString,
          success: function(data) {
          $('#result-ran1_07_d').fadeIn(1000).html(data);
          }
        });
    });              
});

//Format 8
$(document).ready(function() {	
  $('#ran1_08_d').on('blur', function(){
  $('#result-ran1_08_d').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran1 = $(this).val();
  var dataString = 'ran1_05_d='+ran1;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran1_delivery_08",
          data: dataString,
          success: function(data) {
          $('#result-ran1_08_d').fadeIn(1000).html(data);
          }
        });
    });              
}); 

// Chequeo de Rango 2 Entrega de Formatos (10)
$(document).ready(function() {	
  $('#ran2_01_d').on('blur', function(){
  $('#result-ran2_01_d').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran2 = $(this).val();
  var dataString = 'ran2_01_d='+ran2;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran2_delivery_01",
          data: dataString,
          success: function(data) {
          $('#result-ran2_01_d').fadeIn(1000).html(data);
          }
        });
    });              
});

// Format 2
$(document).ready(function() {	
  $('#ran2_02_d').on('blur', function(){
  $('#result-ran2_02_d').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran2 = $(this).val();
  var dataString = 'ran2_02_d='+ran2;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran2_delivery_02",
          data: dataString,
          success: function(data) {
          $('#result-ran2_02_d').fadeIn(1000).html(data);
          }
        });
    });              
});

// Format 3
$(document).ready(function() {	
  $('#ran2_03_d').on('blur', function(){
  $('#result-ran2_03_d').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran2 = $(this).val();
  var dataString = 'ran2_03_d='+ran2;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran2_delivery_03",
          data: dataString,
          success: function(data) {
          $('#result-ran2_03_d').fadeIn(1000).html(data);
          }
        });
    });              
}); 

// Format 4
$(document).ready(function() {	
  $('#ran2_04_d').on('blur', function(){
  $('#result-ran2_04_d').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran2 = $(this).val();
  var dataString = 'ran2_04_d='+ran2;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran2_delivery_04",
          data: dataString,
          success: function(data) {
          $('#result-ran2_04_d').fadeIn(1000).html(data);
          }
        });
    });              
});

// Format 5
$(document).ready(function() {	
  $('#ran2_05_d').on('blur', function(){
  $('#result-ran2_05_d').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran2 = $(this).val();
  var dataString = 'ran2_05_d='+ran2;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran2_delivery_05",
          data: dataString,
          success: function(data) {
          $('#result-ran2_05_d').fadeIn(1000).html(data);
          }
        });
    });              
});

//Format 6
$(document).ready(function() {	
  $('#ran2_06_d').on('blur', function(){
  $('#result-ran2_06_d').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran2 = $(this).val();
  var dataString = 'ran2_06_d='+ran2;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran2_delivery_06",
          data: dataString,
          success: function(data) {
          $('#result-ran2_06_d').fadeIn(1000).html(data);
          }
        });
    });              
});

//Format 7
$(document).ready(function() {	
  $('#ran2_07_d').on('blur', function(){
  $('#result-ran2_07_d').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran2 = $(this).val();
  var dataString = 'ran2_07_d='+ran2;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran2_delivery_07",
          data: dataString,
          success: function(data) {
          $('#result-ran2_07_d').fadeIn(1000).html(data);
          }
        });
    });              
});

//Format 8
$(document).ready(function() {	
  $('#ran2_08_d').on('blur', function(){
  $('#result-ran2_08_d').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran2 = $(this).val();
  var dataString = 'ran2_08_d='+ran2;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran2_delivery_08",
          data: dataString,
          success: function(data) {
          $('#result-ran2_08_d').fadeIn(1000).html(data);
          }
        });
    });              
});





$(document).ready(function() {	
  $('#validator').on('blur', function(){
  $('#result-validator').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var $ran1 = $(this).val();
  var dataString = 'validator=' + encodeURIComponent($ran1);
  
  $.ajax({
          url: "g-validator_qr_b",
          type: "POST",
          data: dataString,
          success: function(dataString) {
          $('#result-validator').fadeIn(1000).html(dataString);
          }
        });
    });              
}); 

