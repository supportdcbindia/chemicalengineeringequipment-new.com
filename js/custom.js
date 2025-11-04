 $(".click1").click(function() {
    // show Modal
    $('#onload').modal('show');
    });

 $(".click2").click(function() {
    // show Modal
    $('#onload1').modal('show');
    });

 $(".click2").click(function(event) {
    var hreff = $(this).attr('href');
    document.getElementById('pt').value = hreff;
    $("#contactdiv").css("display", "block");
    event.preventDefault();
    });

 setTimeout(function() {
    $('#onload23').modal('show');
    }, 1000);

  $(".number21").keypress(function(e) {
    //if the letter is not digit then display error and don't type anything
    if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
    //display error message
    $("#errmsg").html("Digits Only").show().fadeOut("slow");
    return false;
    }
    });

  /*$( document ).ready(function() {
    $("#header").load("external.html"); 
});     */





