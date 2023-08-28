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
                                </div>
                                <div class="w-88 h-88 absolute font-EBGaramond rounded-50% bg-coffee flex items-center justify-center top-670 left-254 text-22">
                                    <?php the_sub_field('numero_habitacion'); ?>
                                </div>
                                <div class=" w-643 flex flex-col items-end ml-300 pt-219">
                                    <div class="bg-white w-182 h-66"></div>
                                    <div class="bg-white w-345 h-66"></div>
                                    <div class="pl-63 bg-white flex justify-end items-center w-full h-493 pr-125">
                                        <div>
                                            <h2 class="text-coffee text-50 mb-10"><?php the_sub_field('titulo'); ?></h2>
                                            <div class="text-22 mb-30 leading-25">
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
                                            <h2 class="text-coffee text-50 mb-10"><?php the_sub_field('titulo'); ?></h2>
                                            <div class="text-22 mb-30 leading-25">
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
                                    <div class="w-88 h-88 absolute font-EBGaramond rounded-50% bg-coffee flex items-center justify-center top-410 left-440">
                                        <?php the_sub_field('numero_habitacion'); ?>
                                    </div>
                                </div>
                            </div>
                        <?php elseif (get_sub_field('tipo') == '3') : ?>
                            <div class="flex mb-190 relative">
                                <div class="w-481 h-716">
                                    <?php $imagen = get_sub_field('imagen'); ?>
                                    <?php if ($imagen) : ?>
                                        <img src="<?php echo esc_url($imagen['url']); ?>" alt="<?php echo esc_attr($imagen['alt']); ?>" class="w-481 h-716 absolute left-112 top-62" />
                                    <?php endif; ?>
                                </div>
                                <div class="w-88 h-88 absolute rounded-50% bg-coffee flex items-center justify-center top-20 left-550">
                                    <?php the_sub_field('numero_habitacion'); ?>
                                </div>
                                <div class="flex items-top pr-112">
                                    <div class="bg-white flex justify-center items-center w-595 h-595 rounded-50%">
                                        <div>
                                            <h2 class="text-coffee text-50 mb-10"><?php the_sub_field('titulo'); ?></h2>
                                            <div class="text-22 mb-30 leading-25">
                                                <?php the_sub_field('texto'); ?>
                                            </div>
                                            <a href="<?php the_sub_field('link_boton'); ?>" class="btn-coffee"><?php the_sub_field('texto_boton'); ?></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php elseif (get_sub_field('tipo') == '4') : ?>
                            <div class="flex mb-190 relative">
                                <div class=" w-481 flex flex-col items-start  pt-90">
                                    <div class="pl-63 bg-white flex justify-start items-center w-full h-493">
                                        <div>
                                            <h2 class="text-coffee text-50 mb-10"><?php the_sub_field('titulo'); ?></h2>
                                            <div class="text-22 mb-30 leading-25">
                                                <?php the_sub_field('texto'); ?>
                                            </div>
                                            <a href="<?php the_sub_field('link_boton'); ?>" class="btn-coffee"><?php the_sub_field('texto_boton'); ?></a>
                                        </div>
                                    </div>
                                    <div class="bg-white w-345 h-66"></div>
                                    <div class="bg-white w-182 h-66"></div>
                                </div>
                                <div class="w-88 h-88 absolute rounded-50% bg-coffee flex items-center justify-center top-360 left-440 text-22">
                                    <?php the_sub_field('numero_habitacion'); ?>
                                </div>
                                <div>
                                    <?php $imagen = get_sub_field('imagen'); ?>
                                    <?php if ($imagen) : ?>
                                        <img src="<?php echo esc_url($imagen['url']); ?>" alt="<?php echo esc_attr($imagen['alt']); ?>" class="w-481 h-716" />
                                    <?php endif; ?>

                                </div>
                            </div>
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
