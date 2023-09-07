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

// $(document).ready(function () {
//   let lastScrollTop = 0;
//   const header = $(".page-header");

//   $(window).scroll(function () {
//     const currentScrollTop = $(this).scrollTop();

//     if (currentScrollTop > lastScrollTop) {
//       header.css("display", "none");
//     } else {
//       header.css("display", "block");
//       let scroll = $(window).scrollTop();
//       if(scroll > 80){
//         header.removeClass('bg-trans')
//       }else {
//         header.addClass('bg-trans')
//       }

//     }

//     lastScrollTop = currentScrollTop;
//   });
// });
