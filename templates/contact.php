<?php
//Template name: Contacto

get_header();

?>

<main>
    <section class="contacto pb-90 pt-240 flex items-center justify-center">

        <div class="div-form-reserva border border-pink2 rounded-20 p-30 text-pink2">
            <div class="date-today">
                <?php
                date_default_timezone_set('America/Mexico_City');

                $fecha_actual = date("d / m / y ");
                echo $fecha_actual;
                ?>
            </div>
            <?php echo do_shortcode(get_field('contacto')); ?>
        </div>
    </section>
</main>

<?php
get_footer();