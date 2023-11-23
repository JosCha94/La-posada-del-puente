<?php
//Template name: Reservar

get_header();

?>

<main>

    <section class="reservaciones bg-coffee2 container md:pt-200 pt-130 md:pb-400 pb-130 md:px-120 px-50 text-center text-pink2  h-auto sec-reserva ">

        <?php if (have_rows('desconexion')) : ?>
            <?php while (have_rows('desconexion')) :
                the_row(); ?>
                <h1 class="md:mb-80 mb-40 md:text-120 text-50 text-pink2">
                    <?php the_sub_field('titulo'); ?>
                </h1>
                <?php the_sub_field('texto'); ?>

                <form class="disponibilidad flex md:flex-row flex-col mt-49 gap-20 flex justify-center ocultar" id="reservation">

                    <input type="text" name="entry" class="arrival-time bg-transparent style-btn md:w-350 w-80% md:mx-0 mx-auto md:py-18 py-8 md:px-114 px-40 font-EBGaramond-Italic md:text-28 text-20 text-center" placeholder="<?php the_sub_field('texto_llegada'); ?>">
                    <input type="text" name="output" class="go_out-time bg-transparent style-btn md:w-350 w-80% md:mx-0 mx-auto md:py-18 py-8 md:px-114 px-40 font-EBGaramond-Italic md:text-28 text-20 text-center" placeholder="<?php the_sub_field('texto_salida'); ?>">
                    <input type="number" name="people" min="1" class="people bg-transparent style-btn md:w-350 w-80% md:mx-0 mx-auto md:py-18 py-8 md:px-114 px-40 font-EBGaramond-Italic md:text-28 text-20 text-center text-white" placeholder="<?php the_sub_field('texto_huespedes'); ?>">

                    <button type="submit" class="btn-pink3 md:w-fit w-80% md:mx-0 mx-auto text-center md:py-20 py-8 md:px-114 px-40 font-EBGaramond-Italic md:text-28 text-20 flex justify-center">
                        <?php the_sub_field('texto_disponibilidad'); ?>
                        <span class="hover-back"></span>
                    </button>

                </form>
            <?php endwhile; ?>
        <?php endif; ?>


    </section>
</main>

<?php
get_footer();
