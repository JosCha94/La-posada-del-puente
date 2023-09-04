<?php

get_header();

?>
<main>
    <section class="w-100% relative sec1-habi">
        <?php if (have_rows('banner')) : ?>
            <?php while (have_rows('banner')) : the_row(); ?>
                <?php $imagen_de_fondo = get_sub_field('imagen_de_fondo'); ?>
                <?php if ($imagen_de_fondo) : ?>
                    <img class="w-100% h-100" src="<?php echo esc_url($imagen_de_fondo['url']); ?>" alt="<?php echo esc_attr($imagen_de_fondo['alt']); ?>" />
                    <div class="titulo-banner-habitacion gap-30 flex items-center justify-center absolute">
                        <div class="w-88 h-88 rounded-50% bg-transparent flex items-center justify-center ">
                            <?php the_sub_field('numero_habitacion'); ?>
                        </div>
                        <h1><?php the_sub_field('titulo'); ?></h1>
                    </div>

                <?php endif; ?>
            <?php endwhile; ?>
        <?php endif; ?>
    </section>
    <section class="container sec2-habi relative">
        <?php if (have_rows('detalle')) : ?>
            <?php while (have_rows('detalle')) : the_row(); ?>
                <div class="absolute div-btn-volver">
                    <a href="<?= home_url(); ?>/habitaciones/" class="btn-volver text-coffee"><img src="<?= POSADA_URL_DIR ?>/public/image/habitacion/flecha.webp" alt="flecha" class="absolute flecha-return"> <?php the_sub_field('texto_boton_volver'); ?></a>

                </div>

                <div class="flex relative div-mb">
                    <div class="w-50% div-center">
                        <?php $imagen_plano = get_sub_field('imagen_plano'); ?>
                        <?php if ($imagen_plano) : ?>
                            <img src="<?php echo esc_url($imagen_plano['url']); ?>" alt="<?php echo esc_attr($imagen_plano['alt']); ?>" class="absolute img-plano" />
                        <?php endif; ?>
                    </div>
                    <div class="w-50% texto-habi">
                        <?php the_sub_field('frase'); ?>
                    </div>
                    <a href="#" onclick="return false" class="absolute rounded-50% border flex items-center justify-center btn-map">+</a>
                </div>
                <div class="flex relative div-mb">
                    <div class="w-50%">
                        <div class="div-caracteristicas">
                            <h3><?php the_sub_field('titulo_caracteristicas'); ?></h3>
                            <?php the_sub_field('texto_caracteristicas'); ?>
                        </div>
                    </div>
                    <div class="w-50%">
                        <?php $imagen_caracteristicas = get_sub_field('imagen_caracteristicas'); ?>
                        <?php if ($imagen_caracteristicas) : ?>
                            <img src="<?php echo esc_url($imagen_caracteristicas['url']); ?>" alt="<?php echo esc_attr($imagen_caracteristicas['alt']); ?>" class="w-481 h-716 absolute" />
                    </div>
                </div>
            <?php endif; ?>
        <?php endwhile; ?>
    <?php endif; ?>
    </section>
    <div class="plano-full absolute w-full flex items-start justify-start">
        <?php if ($imagen_plano) : ?>
            <img src="<?php echo esc_url($imagen_plano['url']); ?>" alt="<?php echo esc_attr($imagen_plano['alt']); ?>" class="" />
        <?php endif; ?>

        <a href="#" onclick="return false" class="absolute w-88 h-88 rounded-50% btn-white2 flex items-center justify-center btn-close-modal"><svg width="29" height="21" viewBox="0 0 29 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path class="top" d="M26.7588 8.75H2.25879C1.2923 8.75 0.508789 9.53351 0.508789 10.5C0.508789 11.4665 1.2923 12.25 2.25879 12.25H26.7588C27.7253 12.25 28.5088 11.4665 28.5088 10.5C28.5088 9.53351 27.7253 8.75 26.7588 8.75Z" fill="#FFFFFF"></path>
                <path class="middle" d="M2.25879 4.08301H26.7588C27.7253 4.08301 28.5088 3.2995 28.5088 2.33301C28.5088 1.36652 27.7253 0.583008 26.7588 0.583008H2.25879C1.2923 0.583008 0.508789 1.36652 0.508789 2.33301C0.508789 3.2995 1.2923 4.08301 2.25879 4.08301Z" fill="#FFFFFF"></path>
                <path class="bottom" d="M26.7588 16.916H2.25879C1.2923 16.916 0.508789 17.6995 0.508789 18.666C0.508789 19.6325 1.2923 20.416 2.25879 20.416H26.7588C27.7253 20.416 28.5088 19.6325 28.5088 18.666C28.5088 17.6995 27.7253 16.916 26.7588 16.916Z" fill="#FFFFFF"></path>
            </svg></a>
    </div>
    <section class="sec3-habi">
        <div class="slide-ambientes">
            <?php if (have_rows('galeria')) : ?>
                <?php while (have_rows('galeria')) : the_row(); ?>
                    <?php $galeria_images = get_sub_field('galeria'); ?>
                    <?php if ($galeria_images) :  ?>
                        <?php foreach ($galeria_images as $galeria_image) : ?>
                            <!-- <a href="<?php echo esc_url($galeria_image['url']); ?>"> -->
                            <img src="<?php echo esc_url($galeria_image['sizes']['thumbnail']); ?>" alt="<?php echo esc_attr($galeria_image['alt']); ?>" class="w-100%" />
                            <!-- </a> -->
                            <!-- <p><?php echo esc_html($galeria_image['caption']); ?></p> -->
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </section>
    <section class="splide" aria-label="Splide Basic HTML Example">
        <div class="splide__track">
            <ul class="splide__list">
                <li class="splide__slide">
                    <div class="vh-full w-full">
                        <div class="flex justify-start" class="w-full h-20%">
                            <img src="https://remembersingapore.files.wordpress.com/2014/10/raffles-place4-1960s.jpg" alt="" class="w-300 h-500">
                        </div>
                        <div class="flex justify-center" class="w-full h-50%">
                            <img src="https://remembersingapore.files.wordpress.com/2014/10/raffles-place4-1960s.jpg" alt="" class="w-300 h-500">
                        </div>
                        <div class="flex justify-end" class="w-full h-30%">
                            <img src="https://remembersingapore.files.wordpress.com/2014/10/raffles-place4-1960s.jpg" alt="" class="w-300 h-500">
                        </div>
                    </div>
                </li>
                <!-- <li class="splide__slide"><div class="vh-full w-full">
                        <div class="flex justify-start" class="w-full h-20%">
                            <img src="https://remembersingapore.files.wordpress.com/2014/10/raffles-place4-1960s.jpg" alt="" class="w-300 h-500">
                        </div>
                        <div class="flex justify-center" class="w-full h-50%">
                            <img src="https://remembersingapore.files.wordpress.com/2014/10/raffles-place4-1960s.jpg" alt="" class="w-300 h-500">
                        </div>
                        <div class="flex justify-end" class="w-full h-30%">
                            <img src="https://remembersingapore.files.wordpress.com/2014/10/raffles-place4-1960s.jpg" alt="" class="w-300 h-500">
                        </div>
                    </div>
                </li> -->
                <!-- <li class="splide__slide">
                <div class="vh-full w-full">
                        <div class="flex justify-start" class="w-full h-20%">
                            <img src="https://remembersingapore.files.wordpress.com/2014/10/raffles-place4-1960s.jpg" alt="" class="w-300 h-500">
                        </div>
                        <div class="flex justify-center" class="w-full h-50%">
                            <img src="https://remembersingapore.files.wordpress.com/2014/10/raffles-place4-1960s.jpg" alt="" class="w-300 h-500">
                        </div>
                        <div class="flex justify-end" class="w-full h-30%">
                            <img src="https://remembersingapore.files.wordpress.com/2014/10/raffles-place4-1960s.jpg" alt="" class="w-300 h-500">
                        </div>
                    </div>
                </li> -->
            </ul>
        </div>
    </section>

</main>

<?php
get_footer();
