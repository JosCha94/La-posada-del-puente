import $, { speed } from "jquery";
import Splide from "@splidejs/splide"
import { AutoScroll } from "@splidejs/splide-extension-auto-scroll"
import Flickity from "flickity";
import flatpickr from "flatpickr";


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
      gap: "0",
      autoScroll: {
        speed: 1,
        pauseOnHover: false,
      },
      drag: false,

    })
    splide.mount({ AutoScroll })
  }


  // TEXTO CIRCULAR
//   let circulo = $("#circulo");
//   let carray = circulo.text().split('');
//   circulo.empty();

//   for (let i = 0; i < carray.length; i++) {
//     circulo.append('<span style="transform: rotate(' + ((i + 1) * 7) + 'deg)">' + carray[i] + '</span>');
//   }
});


// BORDER OASIS cambio bordes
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

// BORDER OASIS
$(window).scroll(function () {
  let scroll = $(window).scrollTop();
  let divWidth, marginLeft;
  if ($(window).width() > 768) {
    if (scroll < 1000) {
      divWidth = '100%';
      marginLeft = '0px';
    } else if (scroll >= 1000 && scroll < 1100) {
      divWidth = `calc(100vw * (2500 / var(--width-base)))`;
      marginLeft = `calc(100vw * (-295 / var(--width-base)))`;
    } else if (scroll >= 1100 && scroll < 1280) {
      divWidth = `calc(100vw * (3000 / var(--width-base)))`;
      marginLeft = `calc(100vw * (-545 / var(--width-base)))`;
    } else if (scroll >= 1280) {
      divWidth = '100%';
      marginLeft = '0px';
    }

    $('.div-oasis').css({
      'width': divWidth,
      'margin-left': marginLeft,
      'border-top-left-radius': (scroll < 1280) ? '50%' : '0%',
      'border-top-right-radius': (scroll < 1280) ? '50%' : '0%',
      'transition': '2s'
    });
  } else {
    if (scroll < 1000) {
      divWidth = '100%';
      marginLeft = '0px';
    } else if (scroll >= 1000 && scroll < 1100) {
      divWidth = `calc(100vw * (700 / var(--width-base)))`;
      marginLeft = `calc(100vw * (-163 / var(--width-base)))`;
    } 
    else if (scroll >= 1100 && scroll < 1280) {
      divWidth = `calc(100vw * (1200 / var(--width-base)))`;
      marginLeft = `calc(100vw * (-413 / var(--width-base)))`;
    } else if (scroll >= 1280) {
      divWidth = '100%';
      marginLeft = '0px';
    }

    $('.div-oasis').css({
      'width': divWidth,
      'margin-left': marginLeft,
      'border-top-left-radius': (scroll < 1280) ? '50%' : '0%',
      'border-top-right-radius': (scroll < 1280) ? '50%' : '0%',
      'transition': '2s'
    });
  }
});

// ROTAR CIRCULO OASIS

// $(window).scroll(function() {
//   var theta = $(document).scrollTop() / 40 % Math.PI;
//   $('#js-logo').css('transform', 'rotate(' + theta + 'rad)');
//   $('#js-logo').css('transition', '2s');
// });

window.onscroll = function () {
  scrollRotate();
};

function scrollRotate() {
  let image = document.getElementById("js-logo");
  image.style.transform = "rotate(" + window.pageYOffset/50 + "deg)";
}


//SLIDER 2
let mainCarousel = ".tricks-slider";
    let mainSlides = ".tricks-slider_slide";
    let parallaxAmount = 49;
    let verticalAmount = 60;
    let rotationAmount = 10;
    let flkty = new Flickity(mainCarousel, {
      contain: true,
      freeScroll: true,
      percentPosition: true,
      pageDots: false,
      cellSelector: mainSlides,
      cellAlign: "center",
      wrapAround: true,
      resize: true,
      selectedAttraction: 0.01,
      dragThreshold: 1,
      freeScrollFriction: 0.05
    });
    setInterval(() => { swiper.resize() }, 1);
    flkty.on("scroll", function (progress) {
      setImagePositions();
      $(".progress_fill").css("width", `${progress * 100}%`);
    });
    function setImagePositions() {
      $(mainSlides).each(function (index) {
        let targetElement = $(this);
        // Progress Left
        let elementOffsetLeft =
          targetElement.offset().left +
          targetElement.width() -
          $(mainCarousel).offset().left;
        let progressLeft =
          elementOffsetLeft / ($(mainCarousel).width() + targetElement.width());
        // Progress Center
        let elementOffsetCenter =
          targetElement.offset().left +
          targetElement.width() / 3 -
          $(mainCarousel).width() / 3;
        let parentWidth = $(mainCarousel).width() + targetElement.width();
        let progressCenter = elementOffsetCenter / parentWidth;
        // Progress Center invert
        let progressCenterInvert = progressCenter;
        if (progressCenterInvert < 0) {
          progressCenterInvert = progressCenterInvert * -1;
        }
        // Image Move Distance
        let imageMoveDistance = parallaxAmount * progressLeft;
        if (imageMoveDistance > parallaxAmount) {
          imageMoveDistance = parallaxAmount;
        } else if (imageMoveDistance < 0) {
          imageMoveDistance = 0;
        }
        targetElement
          .find(".image")
          .css("transform", `translateX(-${imageMoveDistance}%)`);
        targetElement
          .find(".tricks-slider_wrap")
          .css(
            "transform",
            `translateY(${verticalAmount * progressCenter}%) rotate(${rotationAmount * progressCenter
            }deg)`
          );
      });
    }
    setImagePositions();
