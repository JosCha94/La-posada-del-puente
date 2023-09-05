<?php
//Template name: Descubrir

get_header();
?>

<main>
    <!-- BANNER -->
    <?php if (have_rows('banner')): ?>
        <?php while (have_rows('banner')):
            the_row(); ?>

            <section class="banner-descubrir vh-full w-full bg-coffee overflow-hidden md:mb-142 mb-35">
                <div class="container relative flex justify-center div1-descubrir">

                    <div class="w-1644 h-1644 rounded-50% absolute bg-pink2 top-180 left-125">

                        <div class="w-1024 h-1024 rounded-50% absolute bg-coffee top-310 left-310"></div>
                    </div>
                    <div class="absolute text-coffee text-130 top-650">
                        <h1 id="semi-circulo">
                            <?php the_sub_field('titulo'); ?>
                        </h1>
                    </div>

                </div>
            </section>

        <?php endwhile; ?>
    <?php endif; ?>

    <!-- POSIBLE NUEVO CIRCULO -->

    <!-- FIN -->

    <section class="container md:mb-90 mb-40 descubrir-sec ">
        <!-- DESCRIPCION -->
        <?php if (have_rows('descripcion')): ?>
            <?php while (have_rows('descripcion')):
                the_row(); ?>
                <div class="img-box flex justify-center md:mb-90 mb-50">
                    <?php $imagen = get_sub_field('imagen'); ?>
                    <?php if ($imagen): ?>
                        <img src="<?php echo esc_url($imagen['url']); ?>" class="w-1644 h-auto"
                            alt="<?php echo esc_attr($imagen['alt']); ?>" />
                    <?php endif; ?>
                </div>

                <div class="div2-descubrir md:mb-120 mb-40 md:ml-0 ml-30 md:mr-0 mr-45">
                    <h2 class="text-60 text-brown leading-60">
                        <?php the_sub_field('titulo'); ?>
                    </h2>
                </div>


                <div
                    class="div3-descubrir md:text-30 md:leading-40 text-15 leading-15 flex justify-end md:ml-0 ml-30 md:mr-0 mr-45">
                    <?php the_sub_field('texto'); ?>
                </div>

            <?php endwhile; ?>
        <?php endif; ?>

    </section>

    <section class="container descubrir-sec md:mb-120 mb-50">
        <!-- GALERIA -->
        <?php if (have_rows('galeria')): ?>
            <?php while (have_rows('galeria')):
                the_row(); ?>
                <?php $galeria_images = get_sub_field('galeria'); ?>
                <p class="w-1100 w-500 w-600 w-700 w-800 w-900 w-1000" style="display:none">p</p>
                <div class="cont-galeria flex md:gap-x-10 md:gap-y-20 flex-wrap md:mx-0 mx-30 md:mb-0 mb-30 gap-x-3 gap-y-5">
                    <?php if ($galeria_images): ?>
                        <?php $w = '500'; ?>
                        <?php
                        $indice = 1;
                        foreach ($galeria_images as $galeria_image): ?>
                            <a href="<?php echo esc_url($galeria_image['url']); ?>">
                                <img src="<?php echo esc_url($galeria_image['sizes']['thumbnail']); ?>"
                                    alt="<?php echo esc_attr($galeria_image['alt']); ?>"
                                    class="imagen<?= $indice ?> w-<?= $w ?> h-500" />
                            </a>
                            <p>
                                <?php echo esc_html($galeria_image['caption']); ?>
                            </p>

                            <?php
                            $indice++;
                            ($indice == 4) ? $w = '500' : $w = '1100';
                            ?>

                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div
                    class="div5-descubrir md:text-30 md:leading-40 text-15 leading-15 md:mt-90 mt-0 md:mx-0 mx-30 md:pt-0 pt-20">
                    <?php the_sub_field('texto'); ?>
                </div>
                <div class="div6-descubrir flex justify-end md:ml-0 ml-30 md:mr-0 mr-45 md:my-0 my-40">
                    <h2 class="text-60 text-brown">
                        <?php the_sub_field('frase'); ?>
                    </h2>
                </div>

            <?php endwhile; ?>
        <?php endif; ?>
    </section>


</main>

<?php
get_footer();