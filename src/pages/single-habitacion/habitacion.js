import $ from "jquery";
import Splide from "@splidejs/splide"
$('.map').click(function () {
  $('.plano-full').css('display', 'block')
  window.scrollTo({
    top: 0,
    behavior: "smooth" // Esto hace que el desplazamiento sea suave
  });
})

$('.btn-close-modal').click(function () {
  $('.plano-full').css('display', 'none')
})

$(document).ready(function () {

  if ($("#slide-ambientes").length > 0) {

    const banner = document.querySelector("#slide-ambientes")
    const slides = banner.querySelectorAll(".splide__slide")
    const cantSlides = slides.length
    const splide = new Splide('#slide-ambientes', {
      type: "loop",
      speed: 2000,
      autoplay: false,
      interval: 6000,
      pauseOnHover: false,
      pagination: false,
      arrows: (cantSlides > 1) ? true : false,
      isNavigation: false,
      perPage: 1,
      perMove: 1,
      drag: (cantSlides > 1) ? true : false,
    });
    splide.mount();
  }

});

if ($("#slide-numeros").length > 0) {

  const splide_ambientes = new Splide('#slide-numeros', {
    type: "loop",
    pagination: false,
    perPage: 8,
    perMove: 1,
    isNavigation: false,
    arrows: true,
    focus: "center",
    gap: "5px",
    speed: 2000,
    breakpoints: {
      768: {
        perPage: 4,
        padding: "0",
        arrows: false,

      },
    },
  });
  splide_ambientes.mount();

}

