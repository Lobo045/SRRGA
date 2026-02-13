/* ------------------------------Busqueda Doc --------------------------------------*/
function Δ_suggetion_doc() {

  $('#sug_input_doc_s').keyup(function(e) {
      var formData = {
          'sugpro_doc_s' : $('input[name=title]').val()
      };
      if(formData['sugpro_doc_s'].length >= 1){
        // process the form
        $.ajax({
            type        : 'POST',
            url         : 'Δ-search_doc_js.php',
            data        : formData,
            dataType    : 'json',
            encode      : true
        })
            .done(function(data) {
                //console.log(data);
                $('#result-doc-s').html(data).fadeIn();
                $('#result-doc-s li').click(function() {
                  $('#sug_input_doc_s').val($(this).text());
                  $('#result-doc-s').fadeOut(500);
                });
                $("#sug_input_doc_s").blur(function(){
                  $("#result-doc-s").fadeOut(500);
                });
            });
      } else {
        $("#result-doc-s").hide();
      };
      e.preventDefault();
  });

}
$('#sug-form-doc-s').submit(function(e) {
  var formData = {
      'find_code' : $('input[name=title]').val()
  };
    // process the form
    $.ajax({
        type        : 'POST',
        url         : 'Δ-search_doc_js.php',
        data        : formData,
        dataType    : 'json',
        encode      : true
    })
        .done(function(data) {
            //console.log(data);
            $('#pro_info_doc_s').html(data).show();
            total();
            $('.datePicker').datepicker('update', new Date());

        }).fail(function() {
            $('#pro_info_doc_s').html(data).show();
        });
  e.preventDefault();
});

function total(){
  $('#pro_info_doc_s input').change(function(e)  {
          var price = +$('input[name=price]').val() || 0;
          var qty   = +$('input[name=quantity]').val() || 0;
          var total = qty * price ;
              $('input[name=total]').val(total.toFixed(2));
  });
}

$(document).ready(function() {
//Δ_suggetion_doc for finding product names
Δ_suggetion_doc();
// Callculate total ammont
//total();
//$('.datepicker')
//    .datepicker({
//        format: 'yyyy-mm-dd',
//        todayHighlight: true,
//        autoclose: true
//    });
});
/* ------------------------------Busqueda Doc --------------------------------------*/

/* ------------------------------Busqueda Doc Sub --------------------------------------*/
  function Δ_suggetion_sub_doc() {

    $('#sug_input_sub_doc').keyup(function(e) {
        var formData = {
            'sugpro_doc' : $('input[name=title]').val()
        };
        if(formData['sugpro_doc'].length >= 1){
          // process the form
          $.ajax({
              type        : 'POST',
              url         : 'Δ-search_sub_doc_js.php',
              data        : formData,
              dataType    : 'json',
              encode      : true
          })
              .done(function(data) {
                  //console.log(data);
                  $('#result-sub-doc').html(data).fadeIn();
                  $('#result-sub-doc li').click(function() {
                    $('#sug_input_sub_doc').val($(this).text());
                    $('#result-sub-doc').fadeOut(500);
                  });
                  $("#sug_input_sub_doc").blur(function(){
                    $("#result-sub-doc").fadeOut(500);
                  });
              });
        } else {
          $("#result-sub-doc").hide();
        };
        e.preventDefault();
    });

  }
  $('#sug-form-sub-doc').submit(function(e) {
    var formData = {
        'find_code' : $('input[name=title]').val()
    };
      // process the form
      $.ajax({
          type        : 'POST',
          url         : 'Δ-search_sub_doc_js.php',
          data        : formData,
          dataType    : 'json',
          encode      : true
      })
          .done(function(data) {
              //console.log(data);
              $('#pro_info_doc').html(data).show();
              total();
              $('.datePicker').datepicker('update', new Date());

          }).fail(function() {
              $('#pro_info_doc').html(data).show();
          });
    e.preventDefault();
  });

  function total(){
  $('#pro_info_doc input').change(function(e)  {
          var price = +$('input[name=price]').val() || 0;
          var qty   = +$('input[name=quantity]').val() || 0;
          var total = qty * price ;
              $('input[name=total]').val(total.toFixed(2));
  });
  }

  $(document).ready(function() {
  //Δ_suggetion_sub_doc for finding product names
  Δ_suggetion_sub_doc();
  // Callculate total ammont
  //total();
  //$('.datepicker')
  //    .datepicker({
  //        format: 'yyyy-mm-dd',
  //        todayHighlight: true,
  //        autoclose: true
  //    });
  });
/* ------------------------------Busqueda Doc Sub --------------------------------------*/