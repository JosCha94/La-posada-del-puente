import $ from "jquery";
import flatpickr from "flatpickr";

$(document).ready(function() {
   let fechaActual = new Date().toISOString().split("T")[0];
    
    $('.div-form-reserva .wpcf7 form input[type="date"]').val(fechaActual);
    $('.div-form-reserva .wpcf7 form input[type="date"]').attr('readonly', 'readonly');
    // $('.div-form-reserva .wpcf7 form input[type="date"]').css('margin-left', '90%');

});

flatpickr(".arrival-time", {});
flatpickr(".go_out-time", {});
