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

// GALERIA IMGS
$(window).scroll(function () {
    let scroll2 = $(window).scrollTop();
    console.log(scroll2);
    //$('.imgf0').html('<p>'+scroll2+'</p>');
    if (scroll2 >= 1800) {
        let newWidth = 500 + (scroll2 - 2000); // Calcula el nuevo ancho
        let newWidth2 = 1100 - (scroll2 - 2000); // Calcula el nuevo ancho
        if (newWidth < 1400) {
            //$('.imagen1').addClass('md:w-1100 ')
            $('.imagen1').css('width', 'calc(100vw * (' + newWidth + ' / var(--width-base)))');
            $('.imagen2').css('width', 'calc(100vw * (' + newWidth2 + ' / var(--width-base)))');
        }
        //$('.imgf1').html('<p>'+newWidth+'</p>');
        //$('.imgf2').html('<p>'+newWidth2+'</p>');
    }

    if (scroll2 >= 2300) {
        let newWidth = 500 + (scroll2 - 2300);
        let newWidth2 = 1100 - (scroll2 - 2300);
        if (newWidth <= 1200) {
            $('.imagen3').css('width', 'calc(100vw * (' + newWidth2 + ' / var(--width-base)))');
            $('.imagen4').css('width', 'calc(100vw * (' + newWidth + ' / var(--width-base)))');
        }
        //$('.imgf3').html('<p>'+newWidth+'</p>');
        //$('.imgf4').html('<p>'+newWidth2+'</p>');
    }
});





