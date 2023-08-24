<?php
//Template name: Reservar

get_header();

?>

<main>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <section class="bg-coffee2 container pt-229 pb-209 text-center text-pink2 h-1200 sec-reserva">

        <?php if (have_rows('desconexion')) : ?>
            <?php while (have_rows('desconexion')) : the_row(); ?>
                <h1 class="mb-30 text-120 text-pink2"><?php the_sub_field('titulo'); ?></h1>
                <?php the_sub_field('texto'); ?>                
            <?php endwhile; ?>
            <div class="flex mt-49 gap-20 flex justify-center">
                    <!-- <a href="#" class="btn-pink3 py-24 px-84 font-EBGaramond text-40 ">Llegada</a> -->
<!-- <a href="#" class="btn-pink3 py-24 px-84 font-EBGaramond text-40 ">salida</a> -->
<!-- <a href="#" class="btn-pink3 py-24 px-84 font-EBGaramond text-40 ">Huéspedes</a> -->


                    <input type="datetime-local" class="arrival-time bg-transparent style-btn w-430 py-24 px-84 font-EBGaramond text-40 text-center" placeholder="Llegada" id="date-input">
                    <input type="datetime-local" class="go_out-time bg-transparent style-btn w-430 py-24 px-84 font-EBGaramond text-40 text-center" placeholder="salida" id="date-input">
                    <input type="number" min="1" class="people bg-transparent style-btn w-430 py-24 px-84 font-EBGaramond text-40 text-center text-white" placeholder="Huéspedes">
                    
                    <a href="#" class="btn-pink3 py-24 px-84 font-EBGaramond text-40 ">Ver Disponibilidad</a>
                </div> 
        <?php endif; ?>

      
    </section>
</main>

<?php
get_footer();
