import $, { speed } from "jquery";
import Splide from "@splidejs/splide"
import { AutoScroll } from "@splidejs/splide-extension-auto-scroll"


$(document).ready(function () {

  // SLIDER HOME

  if ($("#splide-home").length > 0) {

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
});


// BORDER OASIS
// let tamanoScroll = [700,750, 800, 850, 900, 950, 1000, 1050, 1100, 1150, 1200, 1280];
// let Redondeo = [50, 45, 40, 35, 30, 25, 20, 17, 13, 10, 5, 0];

// for (let i = 0; i < tamanoScroll.length; i++) {
//   if (scroll < tamanoScroll[i]) {
//     $('.div-oasis').css({
//       'border-top-left-radius': Redondeo[i] + '%',
//       'border-top-right-radius': Redondeo[i] + '%'
//     });
//     break; 
//   }
// }

// $(window).scroll(function () {

//   let scroll = $(window).scrollTop();


//   if (scroll < 1000) {
//     $('.div-oasis').css({
//       'width': '100%',
//       'margin-left': '0px',
//       'border-top-left-radius': '50%',
// 'border-top-right-radius': '50%',
// 'transition':'2s'
//     });
//   }
//   if (scroll >= 1000) {
//     $('.div-oasis').css({
//       'width': 'calc(100vw*(500/var(--width-base)))',
//       'margin-left': 'calc(100vw*(-95/var(--width-base)))',
//       'transition':'2s'
//     });
//   }
//   if (scroll >= 1100) {
//     $('.div-oasis').css({
//       'width': 'calc(100vw*(3000/var(--width-base)))',
//       'margin-left': 'calc(100vw*(-545/var(--width-base)))',
//       'transition':'2s'
//     });
//   }
//   if (scroll >= 1200) {
//     $('.div-oasis').css({
//       'width': '100%',
//       'margin-left': '0px',
//       'border-top-left-radius': '0%',
// 'border-top-right-radius': '0%',
// // 'transition':'2s'
//     });
//   }

// });
if ($(window).width() > 768) {
  $(window).scroll(function () {
    let scroll = $(window).scrollTop();
    let divWidth, marginLeft;

    if (scroll < 1000) {
      divWidth = '100%';
      marginLeft = '0px';
    } else if (scroll >= 1000 && scroll < 1100) {
      divWidth = `calc(100vw * (2500 / var(--width-base)))`;
      marginLeft = `calc(100vw * (-295 / var(--width-base)))`;
    } else if (scroll >= 1100 && scroll < 1200) {
      divWidth = `calc(100vw * (3000 / var(--width-base)))`;
      marginLeft = `calc(100vw * (-545 / var(--width-base)))`;
    } else if (scroll >= 1200) {
      divWidth = '100%';
      marginLeft = '0px';
    }

    $('.div-oasis').css({
      'width': divWidth,
      'margin-left': marginLeft,
      'border-top-left-radius': (scroll < 1200) ? '50%' : '0%',
      'border-top-right-radius': (scroll < 1200) ? '50%' : '0%',
      'transition': '2s'
    });
  });
}else{
  
}
// SLIDER AMBIENTES

if ($("#splide-home").length > 0) {

  const splide_ambientes = new Splide('#splide-ambientes', {
    type: "loop",
    pagination: false,
    perPage: 4,
    perMove: 1,
    isNavigation: false,
    arrows: false,
    focus: "left",
    gap: "1rem",
    speed: 2000,
    breakpoints: {
      768: {
        perPage: 2,
        padding: "0",

      },
    },
  });
  splide_ambientes.mount();

}