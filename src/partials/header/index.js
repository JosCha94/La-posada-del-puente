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
  const patron = "en/";

  if (rutaActual.endsWith(patron)) {
    $('.ES').removeClass('garamond')
    $('#menu-menu-principal-1 .menu-item-506 .sub-menu li a:eq(1)').removeClass('garamond')
    $('.EN').addClass('garamond')
    $('#menu-menu-principal-1 .menu-item-506 .sub-menu li a:eq(0)').addClass('garamond')
  } else {
    $('.EN').removeClass('garamond')
    $('#menu-menu-principal-1 .menu-item-506 .sub-menu li a:eq(0)').removeClass('garamond')
    $('.ES').addClass('garamond')
    $('#menu-menu-principal-1 .menu-item-506 .sub-menu li a:eq(1)').addClass('garamond')
  }
  

});

$(document).ready(function () {

});

// produciion - boton idioma PROD:506 ----------------
$('#menu-menu-principal-1 .menu-item-506 a').attr('onClick', 'return false')

$('#menu-menu-principal-1 .menu-item-506 > a').click(function (event) {
  event.preventDefault();
  $('.sub-menu').slideToggle();
})

//EN-ES - produccion - SPANISH
//- boton ESPAÑOL
$('#menu-menu-principal-1 .menu-item-507 a').attr('onClick', 'return true')
$('#menu-menu-principal-1 .menu-item-507 a').attr('href',url_posada_1);
$('#menu-menu-principal-1 .menu-item-507 a').css('font-family',spanish);

//- boton INGLES
$('#menu-menu-principal-1 .menu-item-508 a').attr('onClick', 'return true')
$('#menu-menu-principal-1 .menu-item-508 a').attr('href',url_posada_2);
$('#menu-menu-principal-1 .menu-item-508 a').css('font-family',english);

// produciion - boton idioma
$('#menu-menu-principal-1 .menu-item-834 a').attr('onClick', 'return false')

$('#menu-menu-principal-1 .menu-item-834 > a').click(function (event) {
  event.preventDefault();
  $('.sub-menu').slideToggle();
})

//EN-ES - produccion - SPANISH
//- boton ESPAÑOL
$('#menu-menu-principal-1 .menu-item-836 a').attr('onClick', 'return true')
$('#menu-menu-principal-1 .menu-item-836 a').attr('href',url_posada_1);
$('#menu-menu-principal-1 .menu-item-836 a').css('font-family',spanish);

//- boton INGLES
$('#menu-menu-principal-1 .menu-item-835 a').attr('onClick', 'return true')
$('#menu-menu-principal-1 .menu-item-835 a').attr('href',url_posada_2);
$('#menu-menu-principal-1 .menu-item-835 a').css('font-family',english);



//--------------------------------------------


// // devLuis numero item local español - boton IDIOMA
// $('#menu-menu-principal-1 .menu-item-429 a').attr('onClick', 'return false')

// $('#menu-menu-principal-1 .menu-item-429 > a').click(function (event) {
//   event.preventDefault();
//   $('.sub-menu').slideToggle();
// })
// //EN-ES - LOCAL - SPANISH
// //- boton ESPAÑOL
// $('#menu-menu-principal-1 .menu-item-430 a').attr('onClick', 'return true')
// $('#menu-menu-principal-1 .menu-item-430 a').attr('href',url_posada_1);
// $('#menu-menu-principal-1 .menu-item-430 a').css('font-family',spanish);

// //- boton INGLES
// $('#menu-menu-principal-1 .menu-item-431 a').attr('onClick', 'return true')
// $('#menu-menu-principal-1 .menu-item-431 a').attr('href',url_posada_2);
// $('#menu-menu-principal-1 .menu-item-431 a').css('font-family',english);

// // devLuis numero item local ingles - boton IDIOMA
// $('#menu-menu-principal-ingles-1 .menu-item-455 a').attr('href', 'return false')

// $('#menu-menu-principal-ingles-1 .menu-item-455 > a').click(function (event) {
//   event.preventDefault();
//   $('.sub-menu').slideToggle();
// })

// //EN-ES - LOCAL - ENGLISH
// //- boton ESPAÑOL
// $('#menu-menu-principal-ingles-1 .menu-item-456 a').attr('onClick', 'return true')
// $('#menu-menu-principal-ingles-1 .menu-item-456 a').attr('href',url_posada_1);
// $('#menu-menu-principal-ingles-1 .menu-item-456 a').css('font-family',spanish);

// //EN-ES - LOCAL - ENGLISH
// //- boton INGLES
// $('#menu-menu-principal-ingles-1 .menu-item-457 a').attr('onClick', 'return true')
// $('#menu-menu-principal-ingles-1 .menu-item-457 a').attr('href',url_posada_2);
// $('#menu-menu-principal-ingles-1 .menu-item-457 a').css('font-family',english);

