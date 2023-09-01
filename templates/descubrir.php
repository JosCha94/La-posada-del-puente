<?php
//Template name: Descubrir

get_header();
?>

<main>
    <!-- BANNER -->
    <?php if (have_rows('banner')): ?>
        <?php while (have_rows('banner')):
            the_row(); ?>

            <section class="banner-descubrir vh-full w-full bg-coffee overflow-hidden mb-142">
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

    <section class="container mb-90 descubrir-sec">
        <!-- DESCRIPCION -->
        <?php if (have_rows('descripcion')): ?>
            <?php while (have_rows('descripcion')):
                the_row(); ?>
                <div class="img-box flex justify-center mb-90">
                    <?php $imagen = get_sub_field('imagen'); ?>
                    <?php if ($imagen): ?>
                        <img src="<?php echo esc_url($imagen['url']); ?>" class="w-1644 h-auto"
                            alt="<?php echo esc_attr($imagen['alt']); ?>" />
                    <?php endif; ?>
                </div>

                <div class="div2-descubrir mb-120">
                    <h2 class="text-60 text-brown leading-60">
                        <?php the_sub_field('titulo'); ?>
                    </h2>
                </div>


                <div class="div3-descubrir text-30 flex justify-end">
                    <?php the_sub_field('texto'); ?>
                </div>

            <?php endwhile; ?>
        <?php endif; ?>

    </section>

    <section class="container descubrir-sec mb-120">
        <!-- GALERIA -->
        <?php if (have_rows('galeria')): ?>
            <?php while (have_rows('galeria')):
                the_row(); ?>
                <?php $galeria_images = get_sub_field('galeria'); ?>
                <p class="w-1100 w-500" style="display:none">p</p>
                <div class="cont-galeria flex gap-x-10 gap-y-20 flex-wrap">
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
                <div class="div5-descubrir text-30 mt-90">
                    <?php the_sub_field('texto'); ?>
                </div>
                <div class="div6-descubrir flex justify-end">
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