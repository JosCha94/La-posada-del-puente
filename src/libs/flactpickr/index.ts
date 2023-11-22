// import $ from "jquery";
// import 'flatpickr/dist/l10n/es';
// $(document).ready(function () {
//     let fechaActual = new Date().toISOString().split("T")[0];
//     $('.div-form-reserva .wpcf7 form input[type="date"]').val(fechaActual);
//     $('.div-form-reserva .wpcf7 form input[type="date"]').attr('readonly', 'readonly');
//     // $('.div-form-reserva .wpcf7 form input[type="date"]').css('margin-left', '90%');

// });


// let configDate = {
//     locale: lang,
//     minDate: "today",
//     disableMobile: "true"
// }

// flatpickr(".arrival-time", configDate);
// flatpickr(".go_out-time", configDate);


import flatpickr from "flatpickr"
import { Spanish } from "flatpickr/dist/l10n/es"

export function flatpickrRender(node: string, minDate: string = 'today') {
    const root = document.querySelector<HTMLElement>(node)
    if (!root) return

    flatpickr(root, {
        locale: {
            ...Spanish,
            weekdays: {
                shorthand: ["D", "L", "M", "M", "J", "V", "S"],
                longhand: ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"]
            }
        },
        minDate: minDate,
        dateFormat: "d/m/Y",
        disableMobile: true,
        onReady() {
            if (root) {
                //@ts-ignore
                this.calendarContainer.style.width = `${root.clientWidth}px`
            }
        }
    })
}
console.log('hola')