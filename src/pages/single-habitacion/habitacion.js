import $ from "jquery";

$('.btn-map').click( function() {
    $('.plano-full').css('display', 'block')
})

$('.btn-close-modal').click( function() {
    $('.plano-full').css('display', 'none')
})

$(document).ready(function() {

    $('.slide-ambientes').slick();
});