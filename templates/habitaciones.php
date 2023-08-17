<?php
//Template name: Habitaciones

get_header();

?>

<main class="container bg-pink2">
    <?php if (have_rows('nuestras_habitaciones')) : ?>
        <?php while (have_rows('nuestras_habitaciones')) : the_row(); ?>
            <section class="sec-habitaciones-1 vh-full flex flex-col gap-125 justify-center items-center">
                <h1><?php the_sub_field('titulo'); ?></h1>

                <?php the_sub_field('texto'); ?>
            </section>
            <section class="flex flex-col items-center">
                <?php if (have_rows('habitaciones')) : ?>
                    <?php while (have_rows('habitaciones')) : the_row(); ?>
                        <?php if (get_sub_field('tipo') == '1') : ?>
                            <div class="flex mb-190 relative">
                                <div>
                                    <?php $imagen = get_sub_field('imagen'); ?>
                                    <?php if ($imagen) : ?>
                                        <img src="<?php echo esc_url($imagen['url']); ?>" alt="<?php echo esc_attr($imagen['alt']); ?>" class="w-481 h-716 absolute" />
                                    <?php endif; ?>
                                    <div class="w-62 h-62 absolute rounded-50% bg-brown flex items-center justify-center top-680 left-270">
                                        <?php the_sub_field('numero_habitacion'); ?>
                                    </div>
                                </div>
                                <div class=" w-643 flex flex-col items-end ml-300 pt-219">
                                    <div class="bg-white w-182 h-66"></div>
                                    <div class="bg-white w-345 h-66"></div>
                                    <div class="pl-63 bg-white flex justify-end items-center w-full h-493 pr-125">
                                        <div>
                                            <h2 class="text-brown text-50"><?php the_sub_field('titulo'); ?></h2>
                                            <div class="text -22">
                                                <?php the_sub_field('texto'); ?>
                                            </div>
                                            <a href="<?php the_sub_field('link_boton'); ?>" class="btn-coffee"><?php the_sub_field('texto_boton'); ?></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php elseif (get_sub_field('tipo') == '2') : ?>
                            <div class="flex mb-190 relative">


                                <div class="flex items-end">
                                    <div class="bg-white flex justify-center items-center w-481 h-493 rounded-t-50%">
                                        <div>
                                            <h2 class="text-brown text-50"><?php the_sub_field('titulo'); ?></h2>
                                            <div class="text -22">
                                                <?php the_sub_field('texto'); ?>
                                            </div>
                                            <a href="<?php the_sub_field('link_boton'); ?>" class="btn-coffee"><?php the_sub_field('texto_boton'); ?></a>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <?php $imagen = get_sub_field('imagen'); ?>
                                    <?php if ($imagen) : ?>
                                        <img src="<?php echo esc_url($imagen['url']); ?>" alt="<?php echo esc_attr($imagen['alt']); ?>" class="w-481 h-716" />
                                    <?php endif; ?>
                                    <div class="w-62 h-62 absolute rounded-50% bg-brown flex items-center justify-center top-420 left-450">
                                        <?php the_sub_field('numero_habitacion'); ?>
                                    </div>
                                </div>
                            </div>
                        <?php elseif (get_sub_field('tipo') == '3') : ?>

                        <?php elseif (get_sub_field('tipo') == '4') : ?>
                        <?php endif; ?>

                    <?php endwhile; ?>
                <?php else : ?>
                    <?php // No rows found 
                    ?>
                <?php endif; ?>
            </section>
        <?php endwhile; ?>
    <?php endif; ?>
</main>

<?php
get_footer();
