<?php
//Template name: La Posada
get_header();
?>
<main class="bg-pink2 ">

    <section class="contain-posada">

        <?php if (have_rows('bienvenida')): ?>
            <?php while (have_rows('bienvenida')):
                the_row(); ?>
                <section class="w-full md:pt-500 pt-120 md:pb-350 pb-70 text-center sec-bienvenida md:px-0 px-50 md:pb-220 pb-70">
                    <h1 class=" md:text-140 text-45 leading-45">
                        <?php the_sub_field('titulo'); ?>
                    </h1>
                </section>
                <section class="flex md:flex-row flex-col md:h-650 h-auto section-1 md:mb-0 mb-60">
                    <div class="md:w-50% w-full md:mb-0 mb-45">
                        <?php $imagen_1 = get_sub_field('imagen_1'); ?>
                        <?php if ($imagen_1): ?>
                            <img src="<?php echo esc_url($imagen_1['url']); ?>" alt="<?php echo esc_attr($imagen_1['alt']); ?>"
                                class="h-full w-full" />
                        <?php endif; ?>
                    </div>
                    <div class="md:w-34% w-full md:pl-50 md:mt-0 mt-0 pl-45 md:pr-0 pr-80 md:text-50 text-25">
                        <?php the_sub_field('texto_1'); ?>
                    </div>
                </section>
                <section class="flex md:flex-row flex-col-reverse md:h-450 h-auto section-2 mb-50">
                    <div
                        class="md:w-50% w-full md:flex inherit items-center justify-center md:text-30 text-20 md:px-0 pl-45 pr-120">
                        <?php the_sub_field('texto_2'); ?>
                    </div>
                    <div class="md:w-50% w-full md:pl-60 px-45 md:mb-0 mb-50">
                        <?php $imagen_2 = get_sub_field('imagen_2'); ?>
                        <?php if ($imagen_2): ?>
                            <img src="<?php echo esc_url($imagen_2['url']); ?>" alt="<?php echo esc_attr($imagen_2['alt']); ?>"
                                class="h-full md:w-70% w-full" />
                        <?php endif; ?>
                    </div>
                </section>
                <section class="flex md:flex-row flex-col justify-center h-auto section-3 md:mb-80 mb-0 md:px-300 px-45 gap-x-60">
                    <div class="md:w-530 w-full flex-col md:row items-center justify-center md:text-26 md:leading-30 text-16 leading-16">
                        <?php the_sub_field('texto_3'); ?>
                    </div>
                    <div class="md:w-580 w-full md:pl-50 px-0 md:pt-0 pt-35 md:text-26 md:leading-30 text-16 leading-16">
                        <?php the_sub_field('texto_4'); ?>
                    </div>
                </section>

                <!-- <section class="texto-columnas md:columns-2 columns-1 md:mb-80 mb-0 md:px-370 px-45 gap-100">
                <?php the_sub_field('texto_3'); ?>
                </section> -->

                <section class=" flex items-center justify-center md:py-80 py-40 section-4">
                        <div class="grid justify-items-center text-center ">
                            <h2 class="md:text-80 text-25 md:leading-80 leading-25 md:mb-68 mb-40">
                                <?php the_sub_field('titulo_parte_inferior'); ?>
                            </h2>
                            <a href="<?php the_sub_field('link_boton'); ?>" class="btn-black"><?php the_sub_field('texto_boton'); ?></a>
                        </div>

                </section>
                
            <?php endwhile; ?>
        <?php endif; ?>

    </section>
</main>
<?php
get_footer();