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
      header.slideUp();
    } else {
      header.slideDown();
      let scroll = $(window).scrollTop();
      if (scroll > 80) {
        header.removeClass('bg-trans')
        $('header .div-head').removeClass('p-60')
        $('header .div-head').addClass('p-30')
        if (urlActual.includes("/habitacion/")) {
          if ($(window).width() > 768) {
            $('header .div-head .logo .blanco-d').css('display', 'none')
            $('header .div-head .logo .rosa-d').css('display', 'block')
            $('header .div-head .text-logo .blanco').css('display', 'none')
            $('header .div-head .text-logo .rosa').css('display', 'block')
            $('header .div-head .boton .blanco').css('display', 'none')
            $('header .div-head .boton .rosa').css('display', 'block')
            $('header .div-head .idioma .language a').removeClass('language__link2').addClass('language__link')
            $('header .div-head .idioma .language a').css('color', '#ffb299')
            $('header .div-head .idioma .language').css('color', '#ffb299')
            $('header .div-head .hamburger .blanco').css('display', 'none')
            $('header .div-head .hamburger .rosa').css('display', 'block')
          } else {
            $('header .div-head .logo .blanco-m').css('display', 'none')
            $('header .div-head .logo .rosa-m').css('display', 'block')
            $('header .div-head .hamburger .blanco').css('display', 'none')
            $('header .div-head .hamburger .rosa').css('display', 'block')
          }
        }
      } else {
        header.addClass('bg-trans')
        $('header .div-head').removeClass('p-30')
        $('header .div-head').addClass('p-60')
        if (urlActual.includes("/habitacion/")) {
          if ($(window).width() > 768) {
            $('header .div-head .logo .blanco-d').css('display', 'block')
            $('header .div-head .logo .rosa-d').css('display', 'none')
            $('header .div-head .text-logo .blanco').css('display', 'block')
            $('header .div-head .text-logo .rosa').css('display', 'none')
            $('header .div-head .boton .blanco').css('display', 'block')
            $('header .div-head .boton .rosa').css('display', 'none')
            $('header .div-head .idioma .language a').removeClass('language__link').addClass('language__link2')
            $('header .div-head .idioma .language a').css('color', '#ffffff')
            $('header .div-head .idioma .language').css('color', '#ffffff')
            $('header .div-head .hamburger .blanco').css('display', 'block')
            $('header .div-head .hamburger .rosa').css('display', 'none')
          } else {
            $('header .div-head .logo .blanco-m').css('display', 'block')
            $('header .div-head .logo .rosa-m').css('display', 'none')
            $('header .div-head .hamburger .blanco').css('display', 'block')
            $('header .div-head .hamburger .rosa').css('display', 'none')
          }
        }

      }

    }

    lastScrollTop = currentScrollTop;
  });


  const rutaActual = window.location.href;
  const patron = "/en/";

  if (rutaActual.includes(patron)) {
    $('.ES').removeClass('garamond')
    $('#menu-menu-principal-1 li:nth-child(2) .sub-menu li a:eq(1)').removeClass('garamond')
    $('.EN').addClass('garamond')
    $('#menu-menu-principal-1 li:nth-child(2) .sub-menu li a:eq(0)').addClass('garamond')
    $('.ES').removeClass('garamond')
    $('#menu-menu-principal-ingles-1 li:nth-child(2) .sub-menu li a:eq(1)').removeClass('garamond')
    $('.EN').addClass('garamond')
    $('#menu-menu-principal-ingles-1 li:nth-child(2) .sub-menu li a:eq(0)').addClass('garamond')
  } else {
    $('.EN').removeClass('garamond')
    $('#menu-menu-principal-1 li:nth-child(2) .sub-menu li a:eq(0)').removeClass('garamond')
    $('.ES').addClass('garamond')
    $('#menu-menu-principal-1 li:nth-child(2) .sub-menu li a:eq(1)').addClass('garamond')
    $('.EN').removeClass('garamond')
    $('#menu-menu-principal-ingles-1 li:nth-child(2) .sub-menu li a:eq(0)').removeClass('garamond')
    $('.ES').addClass('garamond')
    $('#menu-menu-principal-ingles-1 li:nth-child(2) .sub-menu li a:eq(1)').addClass('garamond')
  }

  $('#menu-menu-principal-1 li:nth-child(2) > a').click(function (event) {
    event.preventDefault();
    $('.sub-menu').slideToggle();
  })

  $('#menu-menu-principal-ingles-1 li:nth-child(2) > a').click(function (event) {
    event.preventDefault();
    $('.sub-menu').slideToggle();
  })

});


//EN-ES - produccion - SPANISH

//- boton INGLES
$('#menu-menu-principal-1 li:nth-child(2) .sub-menu li a:eq(0)').attr('onClick', 'return true')
$('#menu-menu-principal-1 li:nth-child(2) .sub-menu li a:eq(0)').attr('href', url_posada_2);
// $('#menu-menu-principal-1 li:nth-child(2) .sub-menu li a:eq(0)').css('font-family', english);

//- boton ESPAÑOL
$('#menu-menu-principal-1 li:nth-child(2) .sub-menu li a:eq(1)').attr('onClick', 'return true')
$('#menu-menu-principal-1 li:nth-child(2) .sub-menu li a:eq(1)').attr('href', url_posada_1);
// $('#menu-menu-principal-1 li:nth-child(2) .sub-menu li a:eq(1)').css('font-family', spanish);

//EN-ES - produccion - ENGLISH

//- boton INGLES
$('#menu-menu-principal-ingles-1 li:nth-child(2) .sub-menu li a:eq(0)').attr('onClick', 'return false')
$('#menu-menu-principal-ingles-1 li:nth-child(2) .sub-menu li a:eq(0)').click(function(){
  Window.location.href= url_posada_2;
})
// $('#menu-menu-principal-ingles-1 li:nth-child(2) .sub-menu li a:eq(0)').attr('href', url_posada_2);
// $('#menu-menu-principal-ingles-1 li:nth-child(2) .sub-menu li a:eq(0)').css('font-family', english);

//- boton ESPAÑOL
$('#menu-menu-principal-ingles-1 li:nth-child(2) .sub-menu li a:eq(1)').attr('onClick', 'return false')
$('#menu-menu-principal-ingles-1 li:nth-child(2) .sub-menu li a:eq(1)').click(function(){
  window.location.href = url_posada_1;
})
// $('#menu-menu-principal-ingles-1 li:nth-child(2) .sub-menu li a:eq(1)').attr('href', url_posada_1);
// $('#menu-menu-principal-ingles-1 li:nth-child(2) .sub-menu li a:eq(1)').css('font-family', spanish);


//--------------------------------------------


