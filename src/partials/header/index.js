import $ from "jquery";

// let ruta_nueva = "";
// let ruta_actual = window.location.href;
// // let patron = "https://apros-qa.net.pe/posadadelpuente/";
// let patron = "http://posadadelpuente.local/";
// // let patron2 = "https://apros-qa.net.pe/posadadelpuente/en/";
// let patron2 = "http://posadadelpuente.local/en";

// // cambiar ruta btn ingles
// $('.ES').on('click', function () {
//   if (ruta_actual.startsWith(patron2)) {
//     // let nuevo_valor = "https://apros-qa.net.pe/posadadelpuente/"; 
//     let nuevo_valor = "http://posadadelpuente.local"; 
//     ruta_nueva = nuevo_valor + ruta_actual.substring(patron2.length);
//   }
//   window.location.href = ruta_nueva;
// })

// // cambiar ruta btn español
// $('.EN').on('click', function () {
//   if (ruta_actual.startsWith(patron2)) {
//   } else
//     if (ruta_actual.startsWith(patron)) {
//     // let nuevo_valor = "https://apros-qa.net.pe/posadadelpuente/en/"; 
//     let nuevo_valor = "http://posadadelpuente.local/en"; 
//       ruta_nueva = nuevo_valor + ruta_actual.substring(patron.length);
//     }
//   window.location.href = ruta_nueva;
// })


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

$('#menu-menu-principal-1 .menu-item-506 a').attr('onClick', 'return false')

$('#menu-menu-principal-1 .menu-item-506 > a').click(function (event) {
  event.preventDefault();
  $('.sub-menu').slideToggle();
})

