import $ from "jquery";

$(document).ready(function () {

    // TEXTO CIRCULAR para descubrir
    let circulo3 = $("#circulo3");
    let carray3 = circulo3.text().split('');
    circulo3.empty();

    for (let i = 0; i < carray3.length; i++) {
        circulo3.append('<span style="transform: rotate(' + ((i + 19) * 7) + 'deg)">' + carray3[i] + '</span>');
    }
});

// $(window).scroll(function () {
//     let scroll2 = $(window).scrollTop();
//     if (scroll2 >= 1520) {
//         $('.imagen1').removeClass('w-500')
//         $('.imagen2').removeClass('w-1100')
//         $('.imagen1').addClass('w-600')
//         $('.imagen2').addClass('w-1000')
//     }

// });

$(window).scroll(function () {
    let scroll2 = $(window).scrollTop();
    if (scroll2 >= 1520) {
        let newWidth = 500 + (scroll2 - 1520); // Calcula el nuevo ancho
        let newWidth2 = 1100 - (scroll2 - 1520); // Calcula el nuevo ancho
        if (newWidth <= 1100) {
            $('.imagen1').css('width', 'calc(100vw * (' + newWidth + ' / var(--width-base)))');
            $('.imagen2').css('width', 'calc(100vw * (' + newWidth2 + ' / var(--width-base)))');
        }
    }

    if (scroll2 >= 1820) {
        let newWidth = 500 + (scroll2 - 1520); // Calcula el nuevo ancho
        let newWidth2 = 1100 - (scroll2 - 1520); // Calcula el nuevo ancho
        if (newWidth <= 1100) {
            $('.imagen3').css('width', 'calc(100vw * (' + newWidth2 + ' / var(--width-base)))');
            $('.imagen4').css('width', 'calc(100vw * (' + newWidth + ' / var(--width-base)))');
        }
    }
});





