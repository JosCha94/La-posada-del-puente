<?php
//Template name: Reservar

get_header();

?>

<main>
    <section class="pb-90 pt-240 flex items-center justify-center">
        <div class="div-form-reserva">
            <?php echo do_shortcode(get_field('url_form')); ?>
        </div>
    </section>
</main>

<?php
get_footer();
