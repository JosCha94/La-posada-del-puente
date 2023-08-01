import $ from "jquery";
// export function initHeaderScript() {
//   const hamburger = document.querySelector<HTMLElement>('.hamburger')
//   const header = document.querySelector<HTMLElement>('.page-header')
//   const mobileMenu = document.querySelector<HTMLElement>('.mobile-menu')
//   if (!hamburger || !header || !mobileMenu) return

//   hamburger.addEventListener('click', () => {
//     hamburger.classList.toggle('is-active')
//     header.classList.toggle('is-open')
//     mobileMenu.classList.toggle('is-open')
//   })
// }


// export function handleScroll() {
//   const header = document.querySelector<HTMLElement>('.page-header')
//   if (!header) return

//   window.addEventListener('scroll', () => {
//     if (window.scrollY > 100) {
//       header.classList.add('is-scroll')
//     } else {
//       header.classList.remove('is-scroll')
//     }
//   })
// }


// export function handleMobileMenu() {
//   const mobileMenus = document.querySelectorAll<HTMLElement>('.mobile-menu .menu-item')
//   mobileMenus.forEach(menu => {
//     menu.addEventListener('click', _ => {
//       menu.classList.toggle('is-open')
//     })
//   })
// }
console.log('prueba');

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