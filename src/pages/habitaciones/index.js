import $ from "jquery";

    $(document).ready(function() {
        var circulo = $("#semi-circulo");
        var texto = circulo.text();
        var radio = 50; // Radio del semicírculo
        var gradosPorLetra = 160 / texto.length;
        var angulo = 278; // Ángulo inicial
    
        circulo.empty();
    
        for (var i = 0; i < texto.length; i++) {
            var x = radio * Math.cos((angulo * Math.PI) / 180);
            var y = radio * Math.sin((angulo * Math.PI) / 180);
    
            circulo.append('<span style="position: absolute; left: calc(50% + ' + x + 'px); top: calc(50% + ' + y + 'px); transform: translateX(-50%) translateY(-50%) rotate(' + angulo + 'deg);">' + texto[i] + '</span>');
            
            angulo += gradosPorLetra;
        }

        $('.slide-ambientes').slick();
    });

