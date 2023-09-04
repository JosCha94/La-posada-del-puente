import $ from "jquery";
import Splide from "@splidejs/splide"
import { AutoScroll } from "@splidejs/splide-extension-auto-scroll"


$(document).ready(function () {

    // SLIDER HOME
    const splide = new Splide('#splide-home', {
        type: "loop",
        drag: "free",
        focus: "center",
        perPage: 1,
        pagination: false,
        arrows: false,
        direction: "ttb",
        height: "100vh",
        autoHeight: true,
        wheel: false,
        gap: "1.5rem",
        autoScroll: {
            speed: 1,
            pauseOnHover: false,
        },
        drag: false,

    })
    splide.mount({ AutoScroll })

    // TEXTO CIRCULAR
    let circulo = $("#circulo");
    let carray = circulo.text().split('');
    circulo.empty();

    for (let i = 0; i < carray.length; i++) {
        circulo.append('<span style="transform: rotate(' + ((i + 1) * 7) + 'deg)">' + carray[i] + '</span>');
    }
});

    // BORDER OASIS

$(window).scroll(function() {

    var scroll = $(window).scrollTop();
  
    var tamanoScroll = [700,750, 800, 850, 900, 950, 1000, 1050, 1100, 1150, 1200, 1280];
    var Redondeo = [50, 45, 40, 35, 30, 25, 20, 17, 13, 10, 5, 0];
  
    for (var i = 0; i < tamanoScroll.length; i++) {
      if (scroll < tamanoScroll[i]) {
        $('.div-oasis').css({
          'border-top-left-radius': Redondeo[i] + '%',
          'border-top-right-radius': Redondeo[i] + '%'
        });
        break; 
      }
    }
  });