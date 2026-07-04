$(document).ready(function(){
    $(window).scroll(function(){
        var scroll = $(window).scrolltop();
        if (scroll > 100) {
            $(".navbar").css("background","#4497fc");
            $(".nav-link").css("background", "#4497fc");
        }
        else{
            $(".navbar").css("background", "transparent");
            $(".nav-link").css("background", "transparent");
        }
    })
})