import $ from "jquery";
$(document).ready(function() {
   let fechaActual = new Date().toISOString().split("T")[0];
    
    $('.div-form-reserva .wpcf7 form input[type="date"]').val(fechaActual);
    $('.div-form-reserva .wpcf7 form input[type="date"]').attr('readonly', 'readonly');
    // $('.div-form-reserva .wpcf7 form input[type="date"]').css('margin-left', '90%');
    //$("[name='Nombre']").attr("maxlength", 30);
    //$("[name='Informacion']").attr("maxlength", 50);
    $('.infomacion-sobre').attr('for', 'infomacion-contacto');
    $('.infomacion-sobre').prop('for', 'infomacion-contacto');
    
});