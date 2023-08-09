import $ from "jquery";
$(function () {
    $(".hamburger-box").click(function () {
      $("#slidemenu").toggleClass("active-menu");
      $("body").toggleClass("overflow-hidden");
    });
    $(".close-btn").click(function () {
      $("#slidemenu").toggleClass("active-menu");
      $("body").toggleClass("overflow-hidden");
    });
  });
