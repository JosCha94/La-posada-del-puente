import $ from "jquery";
import 'flatpickr/dist/l10n/es';
$(document).ready(function () {
    let fechaActual = new Date().toISOString().split("T")[0];
    $('.div-form-reserva .wpcf7 form input[type="date"]').val(fechaActual);
    $('.div-form-reserva .wpcf7 form input[type="date"]').attr('readonly', 'readonly');
    // $('.div-form-reserva .wpcf7 form input[type="date"]').css('margin-left', '90%');

});


let configDate = {
    locale: lang,
    minDate: "today",
    disableMobile: "true"
}

flatpickr(".arrival-time", configDate);
flatpickr(".go_out-time", configDate);
