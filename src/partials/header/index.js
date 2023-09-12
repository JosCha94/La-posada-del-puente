import $ from "jquery";
$(function () {
  $(".hamburger").click(function () {
    $("#slidemenu").toggleClass("active-menu");
    $("body").toggleClass("overflow-hidden");
  });
  $(".close-btn").click(function () {
    $("#slidemenu").toggleClass("active-menu");
    $("body").toggleClass("overflow-hidden");
  });
});

$(document).ready(function () {
  let lastScrollTop = 0;
  const header = $(".page-header");
  let urlActual = window.location.href;
  $(window).scroll(function () {
    const currentScrollTop = $(this).scrollTop();

    if (currentScrollTop > lastScrollTop) {
      header.css("display", "none");
    } else {
      header.css("display", "block");
      let scroll = $(window).scrollTop();
      if(scroll > 80){
        header.removeClass('bg-trans')
        $('header .div-head').removeClass('p-60')
        $('header .div-head').addClass('py-30')
        if (urlActual.includes("/habitacion/h")) {
          $('header .div-head').css('background','#000')
        }

      }else {
        header.addClass('bg-trans')
        $('header .div-head').removeClass('p-30')
        $('header .div-head').addClass('md:p-60')
        if (urlActual.includes("/habitacion/h")) {
          $('header .div-head').css('background','transparent')
        }

      }

    }

    lastScrollTop = currentScrollTop;
  });
});

$('#menu-menu-principal-1 .menu-item-506 a').attr('onClick','return false')