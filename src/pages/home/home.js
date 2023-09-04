import $ from "jquery";
import Splide from "@splidejs/splide"
import { AutoScroll } from "@splidejs/splide-extension-auto-scroll"
var circulo = $("#circulo");
    var carray = circulo.text().split('');
    circulo.empty();

    for (var i = 0; i < carray.length; i++) {
        circulo.append('<span style="transform: rotate(' + ((i + 1) * 7) + 'deg)">' + carray[i] + '</span>');
    }

    $(document).ready(function() {

    const splide = new Splide( '.splide', {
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
		gap: "1.5rem",
		autoScroll: {
			speed: 1,
            pauseOnHover: false,
            type: "loop",
		},
		drag: false,
       
	})
	splide.mount({ AutoScroll })

    });