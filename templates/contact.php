<?php
//Template name: Contacto

get_header();

?>

<main>
    <section class="contacto md:pt-240 pt-120 md:px-0 px-40 flex items-center justify-center">

        <div class="div-form-reserva border border-pink2 rounded-t-20 b-b-0 md:pt-30 pt-25 md:px-60 px-25 md:pb-120 pb-50 text-pink2">
            <div class="date-today flex justify-end md:mb-80 mb-30 md:mt-30 mt-0 md:text-35 text-14">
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
