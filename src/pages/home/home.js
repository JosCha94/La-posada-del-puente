import $ from "jquery";

var circulo = $("#circulo");
    var carray = circulo.text().split('');
    circulo.empty();

    for (var i = 0; i < carray.length; i++) {
        circulo.append('<span style="transform: rotate(' + ((i + 1) * 7) + 'deg)">' + carray[i] + '</span>');
    }

    $(document).ready(function() {

        $('.slide-ambientes').slick();
    });