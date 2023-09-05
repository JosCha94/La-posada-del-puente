import $ from "jquery";

$(document).ready(function () {
    var circulo = $("#semi-circulo");
    var texto = circulo.text();
    var radio = 50; // Radio del semicírculo
    var gradosPorLetra = 160 / texto.length;
    var angulo = 278; // Ángulo inicial

    circulo.empty();

    for (var i = 0; i < texto.length; i++) {
        var x = radio * Math.cos((angulo * Math.PI) / 180);
        var y = radio * Math.sin((angulo * Math.PI) / 180);

        circulo.append('<span style="position: absolute; left: calc(50% + ' + x + 'px); top: calc(50% + ' + y + 'px); transform: translateX(-50%) translateY(-50%) rotate(' + angulo + 'deg);">' + texto[i] + '</span>');

        angulo += gradosPorLetra;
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

