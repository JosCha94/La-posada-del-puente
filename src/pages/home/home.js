import $, { speed } from "jquery";
import Splide from "@splidejs/splide"
import { AutoScroll } from "@splidejs/splide-extension-auto-scroll"


$(document).ready(function () {

    // SLIDER HOME



    if($("#splide-home").length > 0){
      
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
            gap: "3rem",
            autoScroll: {
                speed: 1,
                pauseOnHover: false,
            },
            drag: false,
    
        })
        splide.mount({ AutoScroll })
    }


    // TEXTO CIRCULAR
    let circulo = $("#circulo");
    let carray = circulo.text().split('');
    circulo.empty();

    for (let i = 0; i < carray.length; i++) {
        circulo.append('<span style="transform: rotate(' + ((i + 1) * 7) + 'deg)">' + carray[i] + '</span>');
    }

    // SLIDER AMBIENTES

    if($("#splide-home").length > 0){

      const splide_ambientes = new Splide( '#splide-ambientes',{
        type: "loop",
        pagination: false,
        perPage: 4,
        perMove: 1,
        isNavigation: false,
        arrows:false,
        focus:"left",
        gap: "1rem",
        speed:2000,
        breakpoints: {
          768: {
            perPage: 2,
            padding: "0",
  
          },
        },
      });
      splide_ambientes.mount();
      
    }



});


// $('#splide-ambientes .splide__track .splide__list .is-active .div-ambiente').css('margin-top', 'calc(100vw * (10 / var(--width-base)))');
// $('#splide-ambientes .splide__track .splide__list .is-next .div-ambiente').css('margin-top', 'calc(100vw * (80 / var(--width-base)))');
// $('#splide-ambientes-slide03 .div-ambiente').css('margin-top', 'calc(100vw * (150 / var(--width-base)))');
// $('#splide-ambientes-slide04 .div-ambiente').css('margin-top', 'calc(100vw * (220 / var(--width-base)))');

    // BORDER OASIS

$(window).scroll(function() {

    let scroll = $(window).scrollTop();
  
    let tamanoScroll = [700,750, 800, 850, 900, 950, 1000, 1050, 1100, 1150, 1200, 1280];
    let Redondeo = [50, 45, 40, 35, 30, 25, 20, 17, 13, 10, 5, 0];
  
    for (let i = 0; i < tamanoScroll.length; i++) {
      if (scroll < tamanoScroll[i]) {
        $('.div-oasis').css({
          'border-top-left-radius': Redondeo[i] + '%',
          'border-top-right-radius': Redondeo[i] + '%'
        });
        break; 
      }
    }
  });