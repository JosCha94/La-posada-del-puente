<?php
//Template name: Reservar

get_header();

?>

<main>
    <section class="bg-coffee2 container pt-229 pb-209 text-center text-pink2 vh-full sec-reserva">

        <?php if (have_rows('desconexion')) : ?>
            <?php while (have_rows('desconexion')) : the_row(); ?>
                <h1 class="mb-30 text-120 text-pink2"><?php the_sub_field('titulo'); ?></h1>
                <?php the_sub_field('texto'); ?>                
            <?php endwhile; ?>
            <div class="flex mt-49 gap-20 flex justify-center">
                    <a href="#" class="btn-pink3 py-24 px-84 font-EBGaramond text-40 ">Llegada</a>
                    <a href="#" class="btn-pink3 py-24 px-84 font-EBGaramond text-40 ">salida</a>
                    <a href="#" class="btn-pink3 py-24 px-84 font-EBGaramond text-40 ">Huéspedes</a>
                    <a href="#" class="btn-pink3 py-24 px-84 font-EBGaramond text-40 ">Ver Disponibilidad</a>
                </div> 
        <?php endif; ?>

      
    </section>
</main>

<?php
get_footer();
