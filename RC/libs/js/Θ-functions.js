/* ------------------------------Busqueda Doc --------------------------------------*/
function Θ_suggetion_doc() {

  $('#sug_input_doc').keyup(function(e) {
      var formData = {
          'sugpro_doc' : $('input[name=title]').val()
      };
      if(formData['sugpro_doc'].length >= 1){
        // process the form
        $.ajax({
            type        : 'POST',
            url         : 'Θ-search_doc_js.php',
            data        : formData,
            dataType    : 'json',
            encode      : true
        })
            .done(function(data) {
                //console.log(data);
                $('#result-doc').html(data).fadeIn();
                $('#result-doc li').click(function() {
                  $('#sug_input_doc').val($(this).text());
                  $('#result-doc').fadeOut(500);
                });
                $("#sug_input_doc").blur(function(){
                  $("#result-doc").fadeOut(500);
                });
            });
      } else {
        $("#result-doc").hide();
      };
      e.preventDefault();
  });

}
$('#sug-form-doc').submit(function(e) {
  var formData = {
      'find_code' : $('input[name=title]').val()
  };
    // process the form
    $.ajax({
        type        : 'POST',
        url         : 'Θ-search_doc_js.php',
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

/* ------------------------------Busqueda Doc --------------------------------------*/

/* ------------------------------Busqueda Doc Sub --------------------------------------*/
  function Θ_suggetion_sub_doc() {

    $('#sug_input_sub_doc').keyup(function(e) {
        var formData = {
            'sugpro_doc' : $('input[name=title]').val()
        };
        if(formData['sugpro_doc'].length >= 1){
          // process the form
          $.ajax({
              type        : 'POST',
              url         : 'Θ-search_sub_doc_js.php',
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
          url         : 'Θ-search_sub_doc_js.php',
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

/* ------------------------------Busqueda Doc Sub --------------------------------------*/