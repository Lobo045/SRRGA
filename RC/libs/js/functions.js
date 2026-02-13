
let currentDiv = 1;
let timer = setInterval(changeDiv, 6000); //set to 60000 for 60 seconds
let maxNumOfDivs = 2;

function changeDiv() {
  if (currentDiv < maxNumOfDivs) {
    var currentElement = document.getElementById("div" + currentDiv);
    currentElement.classList.add("invisible");
    //var nextElement = document.getElementById("div" + (currentDiv + 1));
    //nextElement.classList.remove("invisible");
    //currentDiv += 1;
  } else {
    clearInterval(timer);
  }
}

//Telefono-Inicio
$('#phonetel').keyup(function(e){
  var ph = this.value.replace(/\D/g,'').substring(0,10);
  // Backspace and Delete keys
  var deleteKey = (e.keyCode == 8 || e.keyCode == 46);
  var len = ph.length;
  if(len==0){
      ph=ph;
  }else if(len<2){
    ph='('+ph;
  }else if(len==2){
    ph = '('+ph + (deleteKey ? '' : ') ');
  }else if(len<4){
      ph='('+ph.substring(0,2)+') '+ph.substring(2,4);
  }else if(len==4){
    ph='('+ph.substring(0,2)+') '+ph.substring(2,4)+(deleteKey ? '' : '-');
  }else if(len<6){
    ph='('+ph.substring(0,2)+') '+ph.substring(2,4)+'-'+ph.substring(4,6);
  }else if(len==6){
    ph='('+ph.substring(0,2)+') '+ph.substring(2,4)+'-'+ph.substring(4,6)+(deleteKey ? '' : '-');
  }else if(len<8){
    ph='('+ph.substring(0,2)+') '+ph.substring(2,4)+'-'+ph.substring(4,6)+'-'+ph.substring(6,8); 
  }else if(len==8){
    ph='('+ph.substring(0,2)+') '+ph.substring(2,4)+'-'+ph.substring(4,6)+'-'+ph.substring(6,8)+(deleteKey ? '' : '-');
  }else{
      ph='('+ph.substring(0,2)+') '+ph.substring(2,4)+'-'+ph.substring(4,6)+'-'+ph.substring(6,8)+'-'+ph.substring(8,10);
  }
  this.value = ph;
});
//Telefono-Fin

//Telefono-Inicio
  $('#phonecel-1').keyup(function(e){
    var ph = this.value.replace(/\D/g,'').substring(0,10);
    // Backspace and Delete keys
    var deleteKey = (e.keyCode == 8 || e.keyCode == 46);
    var len = ph.length;
    if(len==0){
        ph=ph;
    }else if(len<2){
        ph=ph;
    }else if(len==2){
        ph =ph + (deleteKey ? '' : '-');
    }else if(len<4){
        ph=ph.substring(0,2)+'-'+ph.substring(2,4);
    }else if(len==4){
      ph=ph.substring(0,2)+'-'+ph.substring(2,4)+(deleteKey ? '' : '-');
    }else if(len<6){
      ph=ph.substring(0,2)+'-'+ph.substring(2,4)+'-'+ph.substring(4,6);
    }else if(len==6){
      ph=ph.substring(0,2)+'-'+ph.substring(2,4)+'-'+ph.substring(4,6)+(deleteKey ? '' : '-');
    }else if(len<8){
      ph=ph.substring(0,2)+'-'+ph.substring(2,4)+'-'+ph.substring(4,6)+'-'+ph.substring(6,8); 
    }else if(len==8){
      ph=ph.substring(0,2)+'-'+ph.substring(2,4)+'-'+ph.substring(4,6)+'-'+ph.substring(6,8)+(deleteKey ? '' : '-');
    }else{
        ph=ph.substring(0,2)+'-'+ph.substring(2,4)+'-'+ph.substring(4,6)+'-'+ph.substring(6,8)+'-'+ph.substring(8,10);
    }
    this.value = ph;
  });
//Telefono-Fin

//Telefono-Inicio-2
$('#phonecel-2').keyup(function(e){
  var ph = this.value.replace(/\D/g,'').substring(0,10);
  // Backspace and Delete keys
  var deleteKey = (e.keyCode == 8 || e.keyCode == 46);
  var len = ph.length;
  if(len==0){
      ph=ph;
  }else if(len<2){
      ph=ph;
  }else if(len==2){
      ph =ph + (deleteKey ? '' : '-');
  }else if(len<4){
      ph=ph.substring(0,2)+'-'+ph.substring(2,4);
  }else if(len==4){
    ph=ph.substring(0,2)+'-'+ph.substring(2,4)+(deleteKey ? '' : '-');
  }else if(len<6){
    ph=ph.substring(0,2)+'-'+ph.substring(2,4)+'-'+ph.substring(4,6);
  }else if(len==6){
    ph=ph.substring(0,2)+'-'+ph.substring(2,4)+'-'+ph.substring(4,6)+(deleteKey ? '' : '-');
  }else if(len<8){
    ph=ph.substring(0,2)+'-'+ph.substring(2,4)+'-'+ph.substring(4,6)+'-'+ph.substring(6,8); 
  }else if(len==8){
    ph=ph.substring(0,2)+'-'+ph.substring(2,4)+'-'+ph.substring(4,6)+'-'+ph.substring(6,8)+(deleteKey ? '' : '-');
  }else{
      ph=ph.substring(0,2)+'-'+ph.substring(2,4)+'-'+ph.substring(4,6)+'-'+ph.substring(6,8)+'-'+ph.substring(8,10);
  }
  this.value = ph;
});
//Telefono-Fin-2


function suggetion() {
     $('#sug_input').keyup(function(e) {
         var formData = {
             'product_name' : $('input[name=title]').val()
         };
         if(formData['product_name'].length >= 1){
           // process the form
           $.ajax({
               type        : 'POST',
               url         : 'Ajax.php',
               data        : formData,
               dataType    : 'json',
               encode      : true
           })
               .done(function(data) {
                   //console.log(data);
                   $('#result').html(data).fadeIn();
                   $('#result li').click(function() {

                     $('#sug_input').val($(this).text());
                     $('#result').fadeOut(500);
                   });
                   $("#sug_input").blur(function(){
                     $("#result").fadeOut(500);
                   });
               });
         } else {
           $("#result").hide();
         };
         e.preventDefault();
     });
 }
  $('#sug-form').submit(function(e) {
      var formData = {
          'p_name' : $('input[name=title]').val()
      };
        // process the form
        $.ajax({
            type        : 'POST',
            url         : 'Ajax.php',
            data        : formData,
            dataType    : 'json',
            encode      : true
        })
            .done(function(data) {
                //console.log(data);
                $('#product_info').html(data).show();
                total();
                $('.datePicker').datepicker('update', new Date());

            }).fail(function() {
                $('#product_info').html(data).show();
            });
      e.preventDefault();
  });


//--------------------------------------------------------------------------



//------------------------------------------------


  //function total(){
  // $('#product_info input').change(function(e)  {
  //   var price = +$('input[name=price]').val() || 0;
  // var qty   = +$('input[name=quantity]').val() || 0;
  // var total = qty * price ;
  // $('input[name=total]').val(total.toFixed(2));
  // });
  // }

  $(document).ready(function() {

    //tooltip
    $('[data-toggle="tooltip"]').tooltip();

    $('.submenu-toggle').click(function () {
       $(this).parent().children('ul.submenu').toggle(200);
    });
  });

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

  function wordcounter2(this_field) {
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
document.getElementById('counted2').innerHTML = "    " + word_count + wordOrWords + "\n" + "    " + char_count + charOrChars;
}


//Export Document.

function export_table_to_csv(filename) {
	var csv = [];
	var rows = document.querySelectorAll("table tr");
	
    for (var i = 0; i < rows.length; i++) {
		var row = [], cols = rows[i].querySelectorAll("td, th");
		
        for (var j = 0; j < cols.length; j++) 
            row.push(cols[j].innerText);
        
		csv.push(row.join(","));		
	}

// ----------------------------Download CSV-----------------------------------------------------
    download_csv(csv.join("\n"), filename);
}
function download_csv(csv, filename) {
    var csvFile;
    var downloadLink;

    // CSV FILE
    csvFile = new Blob([csv], {type: "text/csv"});

    // Download link
    downloadLink = document.createElement("a");

    // File name
    downloadLink.download = filename;

    // We have to create a link to the file
    downloadLink.href = window.URL.createObjectURL(csvFile);

    // Make sure that the link is not displayed
    downloadLink.style.display = "none";

    // Add the link to your DOM
    document.body.appendChild(downloadLink);

    // Lanzamos
    downloadLink.click();
}

/* ------------------------------Busqueda de Equipo por Codigo --------------------------------------*/
function suggetioncode() {

    $('#sug_input_code').keyup(function(e) {
        var formData = {
            'sugpro_code' : $('input[name=title]').val()
        };
        if(formData['sugpro_code'].length >= 1){
          // process the form
          $.ajax({
              type        : 'POST',
              url         : 'search_equip_code_js.php',
              data        : formData,
              dataType    : 'json',
              encode      : true
          })
              .done(function(data) {
                  //console.log(data);
                  $('#result-code').html(data).fadeIn();
                  $('#result-code li').click(function() {
                    $('#sug_input_code').val($(this).text());
                    $('#result-code').fadeOut(500);
                  });
                  $("#sug_input_code").blur(function(){
                    $("#result-code").fadeOut(500);
                  });
              });
        } else {
          $("#result-code").hide();
        };
        e.preventDefault();
    });

}
 $('#sug-form-code').submit(function(e) {
     var formData = {
         'find_code' : $('input[name=title]').val()
     };
       // process the form
       $.ajax({
           type        : 'POST',
           url         : 'search_equip_code_js.php',
           data        : formData,
           dataType    : 'json',
           encode      : true
       })
           .done(function(data) {
               //console.log(data);
               $('#pro_info_code').html(data).show();
               total();
               $('.datePicker').datepicker('update', new Date());

           }).fail(function() {
               $('#pro_info_code').html(data).show();
           });
     e.preventDefault();
 });
 function total(){
   $('#pro_info_code input').change(function(e)  {
           var price = +$('input[name=price]').val() || 0;
           var qty   = +$('input[name=quantity]').val() || 0;
           var total = qty * price ;
               $('input[name=total]').val(total.toFixed(2));
   });
 }

/* -----------------------------Busqueda de Equipo por Serie -------------------------*/
function suggetionserie() {

    $('#sug_input_serie').keyup(function(e) {

        var formData = {
            'sugpro_name' : $('input[name=title]').val()
        };

        if(formData['sugpro_name'].length >= 1){

          // process the form
          $.ajax({
              type        : 'POST',
              url         : 'search_equip_ns_js.php',
              data        : formData,
              dataType    : 'json',
              encode      : true
          })
              .done(function(data) {
                  //console.log(data);
                  $('#result-serie').html(data).fadeIn();
                  $('#result-serie li').click(function() {

                    $('#sug_input_serie').val($(this).text());
                    $('#result-serie').fadeOut(500);

                  });

                  $("#sug_input_serie").blur(function(){
                    $("#result-serie").fadeOut(500);
                  });

              });

        } else {

          $("#result-serie").hide();

        };

        e.preventDefault();
    });
}

 $('#sug-form-serie').submit(function(e) {
     var formData = {
         'find_name' : $('input[name=title]').val()
     };
       // process the form
       $.ajax({
           type        : 'POST',
           url         : 'search_equip_ns_js.php',
           data        : formData,
           dataType    : 'json',
           encode      : true
       })
           .done(function(data) {
               //console.log(data);
               $('#pro_info_serie').html(data).show();
               total();
               $('.datePicker').datepicker('update', new Date());

           }).fail(function() {
               $('#pro_info_serie').html(data).show();
           });
     e.preventDefault();
 });
 function total(){
   $('#pro_info_serie input').change(function(e)  {
           var price = +$('input[name=price]').val() || 0;
           var qty   = +$('input[name=quantity]').val() || 0;
           var total = qty * price ;
               $('input[name=total]').val(total.toFixed(2));
   });
 }

/* -----------------------Busqueda de Usuario ---------------------------------*/
 function suggetion_s_u() {

    $('#sug_input_us').keyup(function(e) {
        var formData = {
            'sug_us_name' : $('input[name=title]').val()
        };
        if(formData['sug_us_name'].length >= 1){
          // process the form
          $.ajax({
              type        : 'POST',
              url         : 'search_user_2.php',
              data        : formData,
              dataType    : 'json',
              encode      : true
          })
              .done(function(data) {
                  //console.log(data);
                  $('#result_us').html(data).fadeIn();
                  $('#result_us li').click(function() {
                    $('#sug_input_us').val($(this).text());
                    $('#result_us').fadeOut(500);
                  });
                  $("#sug_input_us").blur(function(){
                    $("#result_us").fadeOut(500);
                  });
              });
        } else {
          $("#result_us").hide();
        };
        e.preventDefault();
    });

}
 $('#sug-form-us').submit(function(e) {
     var formData = {
         'find_name_us' : $('input[name=title]').val()
     };
       // process the form
       $.ajax({
           type        : 'POST',
           url         : 'search_user_2.php',
           data        : formData,
           dataType    : 'json',
           encode      : true
       })
           .done(function(data) {
               //console.log(data);
               $('#us_name_info').html(data).show();
               total();
               $('.datePicker').datepicker('update', new Date());

           }).fail(function() {
               $('#us_name_info').html(data).show();
           });
     e.preventDefault();
 });
 function total(){
   $('#us_name_info input').change(function(e)  {
           var price = +$('input[name=price]').val() || 0;
           var qty   = +$('input[name=quantity]').val() || 0;
           var total = qty * price ;
               $('input[name=total]').val(total.toFixed(2));
   });
 }

 /* -----------------------Busqueda de Usuario Soportes ---------------------------------*/
 function suggetion_support() {
    $('#sug_input_support').keyup(function(e) {
        var formData = {
            'sug_support_name' : $('input[name=title]').val()
        };
        if(formData['sug_support_name'].length >= 1){
          // process the form
          $.ajax({
              type        : 'POST',
              url         : 'search_add_support.php',
              data        : formData,
              dataType    : 'json',
              encode      : true
          })
              .done(function(data) {
                  //console.log(data);
                  $('#result_support').html(data).fadeIn();
                  $('#result_support li').click(function() {
                  $('#sug_input_support').val($(this).text());
                  $('#result_support').fadeOut(500);
                  });
                  $("#sug_input_support").blur(function(){
                    $("#result_support").fadeOut(500);
                  });

              });

        } else {

          $("#result_support").hide();

        };

        e.preventDefault();
    });

}
 $('#sug-form-support').submit(function(e) {
     var formData = {
         'find_name_us' : $('input[name=title]').val()
     };
       // process the form
       $.ajax({
           type        : 'POST',
           url         : 'search_add_support.php',
           data        : formData,
           dataType    : 'json',
           encode      : true
       })
           .done(function(data) {
               //console.log(data);
               $('#support_name_info').html(data).show();
               total();
               $('.datePicker').datepicker('update', new Date());

           }).fail(function() {
               $('#support_name_info').html(data).show();
           });
     e.preventDefault();
 });
 function total(){
   $('#support_name_info input').change(function(e)  {
           var price = +$('input[name=price]').val() || 0;
           var qty   = +$('input[name=quantity]').val() || 0;
           var total = qty * price ;
               $('input[name=total]').val(total.toFixed(2));
   });
 }

 //Fin de Seccion de Busqueda

 $(document).ready(function() {
   
   //suggetion_s_u for finding User names
   suggetion_s_u();
 });

/* ------------------------------Busqueda de Inhumacion por certificado --------------------------------------*/
function suggetion_cert_inhuma() {

  $('#32_sug_input').keyup(function(e) {
      var formData = {
          '32_sugpro' : $('input[name=title]').val()
      };
      if(formData['32_sugpro'].length >= 1){
        // process the form
        $.ajax({
            type        : 'POST',
            url         : '32_search_order_js.php',
            data        : formData,
            dataType    : 'json',
            encode      : true
        })
            .done(function(data) {
                //console.log(data);
                $('#32-result-code').html(data).fadeIn();
                $('#32-result-code li').click(function() {
                  $('#32_sug_input').val($(this).text());
                  $('#32-result-code').fadeOut(500);
                });
                $("#32_sug_input").blur(function(){
                  $("#32-result-code").fadeOut(500);
                });
            });
      } else {
        $("#32-result-code").hide();
      };
      e.preventDefault();
  });

}
$('#32-sug-form').submit(function(e) {
   var formData = {
       'find_cert' : $('input[name=title]').val()
   };
     // process the form
     $.ajax({
         type        : 'POST',
         url         : '32_search_order_js.php',
         data        : formData,
         dataType    : 'json',
         encode      : true
     })
         .done(function(data) {
             //console.log(data);
             $('#32_pro_info').html(data).show();
             total();
             $('.datePicker').datepicker('update', new Date());

         }).fail(function() {
             $('#32_pro_info').html(data).show();
         });
   e.preventDefault();
});
function total(){
 $('#32_pro_info input').change(function(e)  {
         var price = +$('input[name=price]').val() || 0;
         var qty   = +$('input[name=quantity]').val() || 0;
         var total = qty * price ;
             $('input[name=total]').val(total.toFixed(2));
 });
}

 // ---------------------------Funcion Get Fileselect--------------------------------------
 $(function() {

    // We can attach the `fileselect` event to all file inputs on the page
    $(document).on('change', ':file', function() {
      var input = $(this),
          numFiles = input.get(0).files ? input.get(0).files.length : 1,
          label = input.val().replace(/\\/g, '/').replace(/.*\//, '');
      input.trigger('fileselect', [numFiles, label]);
    });
  
    // We can watch for our custom `fileselect` event like this
    $(document).ready( function() {
        $(':file').on('fileselect', function(event, numFiles, label) {
  
            var input = $(this).parents('.input-group').find(':text'),
                log = numFiles > 1 ? numFiles + ' files selected' : label;
  
            if( input.length ) {
                input.val(log);
            } else {
                if( log ) alert(log);
            }
  
        });
    });
    
  });

// Chequeo de Code
$(document).ready(function() {	
    $('#code').on('blur', function(){
    $('#result-code').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
    var code = $(this).val();		
    var dataString = 'code='+code;
    $.ajax({
            type: "POST",
            url: "check_code_availablity",
            data: dataString,
            success: function(data) {
            $('#result-code').fadeIn(1000).html(data);
            }
          });
      });              
});   

// Chequeo de N/S
$(document).ready(function() {	
    $('#nser').on('blur', function(){
    $('#result-nser').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
    var nser = $(this).val();		
    var dataString = 'nser='+nser;
    $.ajax({
            type: "POST",
            url: "check_ns_availablity",
            data: dataString,
            success: function(data) {
            $('#result-nser').fadeIn(1000).html(data);
            }
          });
      });              
});  
      
// Chequeo de IP
$(document).ready(function() {	
    $('#ipadm').on('blur', function(){
    $('#result-ipadm').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
    var ipadm = $(this).val();		
    var dataString = 'ipadm='+ipadm;
    $.ajax({
            type: "POST",
            url: "check_ip_availablity",
            data: dataString,
            success: function(data) {
            $('#result-ipadm').fadeIn(1000).html(data);
            }
          });
      });              
});   

// Chequeo de Orden (10)
$(document).ready(function() {	
    $('#order').on('blur', function(){
    $('#result-order').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
    var order = $(this).val();		
    var dataString = 'order='+order;
    $.ajax({
            type: "POST",
            url: "10-check_availablity_ord",
            data: dataString,
            success: function(data) {
            $('#result-order').fadeIn(1000).html(data);
            }
          });
      });              
});  

// Chequeo de Rango 1 (10)
$(document).ready(function() {	
    $('#ran1').on('blur', function(){
    $('#result-ran1').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
    var ran1 = $(this).val();
    var dataString = 'ran1='+ran1;
    
    $.ajax({
            type: "POST",
            url: "10-check_ran1_01",
            data: dataString,
            success: function(data) {
            $('#result-ran1').fadeIn(1000).html(data);
            }
          });
      });              
}); 

// Chequeo de Rango 1 (10) /Revisando Dinamico
$(document).ready(function() {	
  $('#ran1-b').on('blur', function(){
  $('#result-ran1-b').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran1 = $(this).val();
  var dataString = 'ran1-b='+ran1;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran1_01_b?form=1",
          data: dataString,
          success: function(data) {
          $('#result-ran1-b').fadeIn(1000).html(data);
          }
        });
    });              
}); 

// Chequeo de Rango 2 (10)
$(document).ready(function() {	
    $('#ran2').on('blur', function(){
    $('#result-ran2').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
    var ran2 = $(this).val();		
    var dataString = 'ran2='+ran2;
    
    $.ajax({
            type: "POST",
            url: "10-check_ran2_01",
            data: dataString,
            success: function(data) {
            $('#result-ran2').fadeIn(1000).html(data);
            }
          });
      });              
});  

// Chequeo de Rango 1-2 (10)
$(document).ready(function() {	
    $('#ran1_2').on('blur', function(){
    $('#result-ran1_2').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
    var ran1_2 = $(this).val();
    var dataString = 'ran1_2='+ran1_2;
    
    $.ajax({
            type: "POST",
            url: "10-check_ran1_02",
            data: dataString,
            success: function(data) {
            $('#result-ran1_2').fadeIn(1000).html(data);
            }
          });
      });              
}); 

// Chequeo de Rango 2-2 (10)
$(document).ready(function() {	
    $('#ran2_2').on('blur', function(){
    $('#result-ran2_2').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
    var ran2_2 = $(this).val();		
    var dataString = 'ran2_2='+ran2_2;
    
    $.ajax({
            type: "POST",
            url: "10-check_ran2_02",
            data: dataString,
            success: function(data) {
            $('#result-ran2_2').fadeIn(1000).html(data);
            }
          });
      });              
}); 

// Chequeo de Rango 1-3 (10)
$(document).ready(function() {	
    $('#ran1_3').on('blur', function(){
    $('#result-ran1_3').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
    var ran1_3 = $(this).val();
    var dataString = 'ran1_3='+ran1_3;
    
    $.ajax({
            type: "POST",
            url: "10-check_ran1_03",
            data: dataString,
            success: function(data) {
            $('#result-ran1_3').fadeIn(1000).html(data);
            }
          });
      });              
}); 

// Chequeo de Rango 2-3 (10)
$(document).ready(function() {	
    $('#ran2_3').on('blur', function(){
    $('#result-ran2_3').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
    var ran2_3 = $(this).val();		
    var dataString = 'ran2_3='+ran2_3;
    
    $.ajax({
            type: "POST",
            url: "10-check_ran2_03",
            data: dataString,
            success: function(data) {
            $('#result-ran2_3').fadeIn(1000).html(data);
            }
          });
      });              
}); 

// Chequeo de Rango 1-4 (10)
$(document).ready(function() {	
    $('#ran1_4').on('blur', function(){
    $('#result-ran1_4').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
    var ran1_4 = $(this).val();
    var dataString = 'ran1_4='+ran1_4;
    
    $.ajax({
            type: "POST",
            url: "10-check_ran1_04",
            data: dataString,
            success: function(data) {
            $('#result-ran1_4').fadeIn(1000).html(data);
            }
          });
      });              
}); 

// Chequeo de Rango 2-4 (10)
$(document).ready(function() {	
    $('#ran2_4').on('blur', function(){
    $('#result-ran2_4').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
    var ran2_4 = $(this).val();		
    var dataString = 'ran2_4='+ran2_4;
    
    $.ajax({
            type: "POST",
            url: "10-check_ran2_04",
            data: dataString,
            success: function(data) {
            $('#result-ran2_4').fadeIn(1000).html(data);
            }
          });
      });              
}); 

// Chequeo de Rango 1-4 (10)
$(document).ready(function() {	
    $('#ran1_5').on('blur', function(){
    $('#result-ran1_5').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
    var ran1_5 = $(this).val();
    var dataString = 'ran1_5='+ran1_5;
    
    $.ajax({
            type: "POST",
            url: "10-check_ran1_05",
            data: dataString,
            success: function(data) {
            $('#result-ran1_5').fadeIn(1000).html(data);
            }
          });
      });              
}); 

// Chequeo de Rango 2-4 (10)
$(document).ready(function() {	
    $('#ran2_5').on('blur', function(){
    $('#result-ran2_5').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
    var ran2_5 = $(this).val();		
    var dataString = 'ran2_5='+ran2_5;
    
    $.ajax({
            type: "POST",
            url: "10-check_ran2_05",
            data: dataString,
            success: function(data) {
            $('#result-ran2_5').fadeIn(1000).html(data);
            }
          });
      });              
}); 

// Chequeo de Rango 1-6 (10)
$(document).ready(function() {	
  $('#ran1_6').on('blur', function(){
  $('#result-ran1_6').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran1_6 = $(this).val();
  var dataString = 'ran1_6='+ran1_6;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran1_06",
          data: dataString,
          success: function(data) {
          $('#result-ran1_6').fadeIn(1000).html(data);
          }
        });
    });              
}); 

// Chequeo de Rango 2-6 (10)
$(document).ready(function() {	
  $('#ran2_7').on('blur', function(){
  $('#result-ran2_7').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran2_7 = $(this).val();		
  var dataString = 'ran2_7='+ran2_7;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran2_07",
          data: dataString,
          success: function(data) {
          $('#result-ran2_7').fadeIn(1000).html(data);
          }
        });
    });              
});

// Chequeo de Rango 1-7 (10)
$(document).ready(function() {	
  $('#ran1_7').on('blur', function(){
  $('#result-ran1_7').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran1_7 = $(this).val();
  var dataString = 'ran1_7='+ran1_7;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran1_07",
          data: dataString,
          success: function(data) {
          $('#result-ran1_7').fadeIn(1000).html(data);
          }
        });
    });              
}); 

// Chequeo de Rango 2-7 (10)
$(document).ready(function() {	
  $('#ran2_7').on('blur', function(){
  $('#result-ran2_7').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran2_7 = $(this).val();		
  var dataString = 'ran2_7='+ran2_7;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran2_07",
          data: dataString,
          success: function(data) {
          $('#result-ran2_7').fadeIn(1000).html(data);
          }
        });
    });              
}); 


// Chequeo de Rango 1-8 (10)
$(document).ready(function() {	
  $('#ran1_8').on('blur', function(){
  $('#result-ran1_8').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran1_8 = $(this).val();
  var dataString = 'ran1_8='+ran1_8;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran1_08",
          data: dataString,
          success: function(data) {
          $('#result-ran1_8').fadeIn(1000).html(data);
          }
        });
    });              
}); 

// Chequeo de Rango 2-8 (10)
$(document).ready(function() {	
  $('#ran2_8').on('blur', function(){
  $('#result-ran2_8').html('<img width="25" height="25" src="libs/css/img/gif/loader.gif" />').fadeOut(1000);
  var ran2_8 = $(this).val();		
  var dataString = 'ran2_8='+ran2_8;
  
  $.ajax({
          type: "POST",
          url: "10-check_ran2_08",
          data: dataString,
          success: function(data) {
          $('#result-ran2_8').fadeIn(1000).html(data);
          }
        });
    });              
});


// Precio y decimales (this.value = this.value.replace(/[^0-9,.]/g, '').replace(/,/g, '.');)
$('.decimales').on('input', function () {
  this.value = this.value.replace(/[^0-9.]/g, '').replace(/,/g, '.');
});

//Input Number Only
document.querySelector(".form-number").addEventListener("keypress", function (evt)
{
  if (evt.which != 8 && evt.which != 0 && evt.which < 48 || evt.which > 57)
    {evt.preventDefault();}
});

//Input Number Only-1
document.querySelector(".form-number-1").addEventListener("keypress", function (evt) {
  if (evt.which != 8 && evt.which != 0 && evt.which < 48 || evt.which > 57)
  {
      evt.preventDefault();
  }
});

//Input Number Only-2
document.querySelector(".form-number-2").addEventListener("keypress", function (evt) {
  if (evt.which != 8 && evt.which != 0 && evt.which < 48 || evt.which > 57)
  {
      evt.preventDefault();
  }
});

//Input Number Only-3
document.querySelector(".form-number-3").addEventListener("keypress", function (evt) {
  if (evt.which != 8 && evt.which != 0 && evt.which < 48 || evt.which > 57)
  {
      evt.preventDefault();
  }
});

//Input Number Only-4
document.querySelector(".form-number-4").addEventListener("keypress", function (evt) {
  if (evt.which != 8 && evt.which != 0 && evt.which < 48 || evt.which > 57)
  {
      evt.preventDefault();
  }
});

//Input Number Only-5
document.querySelector(".form-number-5").addEventListener("keypress", function (evt) {
  if (evt.which != 8 && evt.which != 0 && evt.which < 48 || evt.which > 57)
  {
      evt.preventDefault();
  }
});

//Input Number Only-6
document.querySelector(".form-number-6").addEventListener("keypress", function (evt) {
  if (evt.which != 8 && evt.which != 0 && evt.which < 48 || evt.which > 57)
  {
      evt.preventDefault();
  }
});

//Input Number Only-7
document.querySelector(".form-number-7").addEventListener("keypress", function (evt) {
  if (evt.which != 8 && evt.which != 0 && evt.which < 48 || evt.which > 57)
  {
      evt.preventDefault();
  }
});

//Input Number Only-8
document.querySelector(".form-number-8").addEventListener("keypress", function (evt) {
  if (evt.which != 8 && evt.which != 0 && evt.which < 48 || evt.which > 57)
  {
      evt.preventDefault();
  }
});

//Input Number Only-9
document.querySelector(".form-number-9").addEventListener("keypress", function (evt) {
  if (evt.which != 8 && evt.which != 0 && evt.which < 48 || evt.which > 57)
  {
      evt.preventDefault();
  }
});


//Tabs
function opentab(evt, TabName) {
  // Declare all variables
    var i, tabcontent, tablinks;
  
    // Get all elements with class="tabcontent" and hide them
    tabcontent = document.getElementsByClassName("tabcontent");
    for (i = 0; i < tabcontent.length; i++) {
      tabcontent[i].style.display = "none";
    }
  
    // Get all elements with class="tablinks" and remove the class "active"
    tablinks = document.getElementsByClassName("tablinks");
    for (i = 0; i < tablinks.length; i++) {
      tablinks[i].className = tablinks[i].className.replace(" active", "");
    }
  
    // Show the current tab, and add an "active" class to the button that opened the tab
    document.getElementById(TabName).style.display = "block";
    evt.currentTarget.className += " active";
  } 