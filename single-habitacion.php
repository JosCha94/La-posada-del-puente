<?php

get_header();

?>
<main>
    <section class="w-100% relative sec1-habi md:mb-90 mb-40">
        <div class="h-auto w-auto">
            <?php if (have_rows('banner')) : ?>
                <?php while (have_rows('banner')) :
                    the_row(); ?>
                    <div class="w-full h-full absolute top-0 left-0 flex justify-center items-center z-20">
                        <div class="text-center contenedor-textos-img3 md:text-66 text-26 text-white md:px-0 px-50 font-EBGaramond-Italic">
                            <?php the_sub_field('numero_habitacion'); ?>
                            <h1>
                                <?php the_sub_field('titulo'); ?>
                            </h1>
                        </div>
                    </div>
                    <?php $imagen_de_fondo = get_sub_field('imagen_de_fondo'); ?>
                    <?php if ($imagen_de_fondo) : ?>
                        <div class="w-full h-full absolute top-0 left-0" style="background: url('<?php echo esc_url($imagen_de_fondo['url']); ?>'); background-size: auto 100%;
    background-position: center top;">

                        </div>
                        <!-- <img class="h-auto w-full" src="<?php echo esc_url($imagen_de_fondo['url']); ?>" alt="<?php echo esc_attr($imagen_de_fondo['alt']); ?>" /> -->
                        <div class="h-full w-full absolute bg-black top-0 opacity-30% z-10"></div>
                        <!-- <div class="titulo-banner-habitacion gap-30 flex items-center justify-center absolute md:top-400 top-100 md:left-310 left-30 md:pr-0 pr-30 z-20 h-auto md:w-1350">
                            <div class="w-auto md:text-60 text-22 font-EBGaramond-Italic text-white flex items-center justify-center ">
                                <?php the_sub_field('numero_habitacion'); ?>
                            </div>
                            <h1>
                                <?php the_sub_field('titulo'); ?>
                            </h1>
                        </div> -->

                    <?php endif; ?>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
        <!-- ------------------ -->
        <div class="md:w-600 w-300 absolute top-800 md:left-630 left-10 hidden">
            <?php
            $numeros = get_field('numeros_habitaciones', 22);
            if ($numeros) :
            ?>

                <div id="slide-numeros" class="splide">
                    <div class="splide__track">
                        <ul class="splide__list">
                            <?php foreach ($numeros as $numero) : ?>
                                <?php
                                $url = $numero['url_habitacion'];
                                $num = $numero['numero_habitacion'];
                                ?>
                                <li class="splide__slide">
                                    <a class="text-white2" href="<?= esc_url($url) ?>">
                                        <p><?= esc_html($num) ?></p>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <!-- ----------------- -->

    </section>


    <?php if (have_rows('detalle')) : ?>
        <?php while (have_rows('detalle')) :
            the_row(); ?>
            <section class="contenido-detalles w-full relative md:px-30 px-20">
                <div class="boton-volver-contenedo absolute">
                    <a href="<?= home_url(); ?>/habitaciones/" class="flex text-coffee justify-center items-center">
                        <img src="<?= POSADA_URL_DIR ?>/public/image/habitacion/flecha.webp" alt="flecha" class="md:w-100 w-40">
                        <p class="md:text-22 text-15 ml-5 uppercase hover:font-600 hover:text-coffee ">
                            <?php the_sub_field('texto_boton_volver'); ?>
                        </p>
                    </a>
                </div>

                <div class="flex md:flex-row flex-col md:mx-350 mx-0 md:pt-0 pt-70 md:px-0 px-40">
                    <div class="detalles-box md:w-50% w-full md:mr-50 mr-0 md:mb-0 mb-30">
                        <!-- imagen zoom -->
                        <div class="relative md:mb-150 mb-50 md:h-400 h-auto">
                            <?php $imagen_plano = get_sub_field('imagen_plano'); ?>
                            <?php $orientacion = get_sub_field('orientacion_imagen_plano'); ?>
                            <?php if ($imagen_plano && $orientacion) : ?>
                                <?php if ($orientacion == 'Horizontal') : ?>
                                    <img src="<?php echo esc_url($imagen_plano['url']); ?>" alt="<?php echo esc_attr($imagen_plano['alt']); ?>" class="w-full map map-pointer" />
                                <?php elseif ($orientacion == 'Vertical') : ?>
                                    <img src="<?php echo esc_url($imagen_plano['url']); ?>" alt="<?php echo esc_attr($imagen_plano['alt']); ?>" class="h-full map map-pointer" />
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        <div class="detalles-caracteristicas">
                            <h3 class="uppercase font-bold md:text-25 text-15 md:mb-20 mb-10">
                                <?php the_sub_field('titulo_caracteristicas'); ?>
                            </h3>
                            <?php the_sub_field('texto_caracteristicas'); ?>

                        </div>
                    </div>
                    <div class="md:w-50% w-full md:ml-50 ml-0">
                        <div class="enunciado md:text-35 md:leading-45 md:text-20 text-25 text-coffee leading-25 md:mb-100 mb-50">
                            <?php the_sub_field('frase'); ?>
                        </div>
                        <?php $imagen_caracteristicas = get_sub_field('imagen_caracteristicas'); ?>
                        <?php if ($imagen_caracteristicas) : ?>
                            <img src="<?php echo esc_url($imagen_caracteristicas['url']); ?>" alt="<?php echo esc_attr($imagen_caracteristicas['alt']); ?>" class="w-full md:h-716 h-auto" />
                        <?php endif; ?>
                    </div>
                </div>
                </div>
            </section>
        <?php endwhile; ?>
    <?php endif; ?>

    <div class="plano-full absolute w-full flex items-start justify-start ">

        <?php if ($imagen_plano && $orientacion) : ?>
            <?php if ($orientacion == 'Horizontal') : ?>
                <img src="<?php echo esc_url($imagen_plano['url']); ?>" alt="<?php echo esc_attr($imagen_plano['alt']); ?>" class="rounded-20 plano md:w-1200 w-full h-auto absolute md:top-180 md:left-300 top-300" />
            <?php elseif ($orientacion == 'Vertical') : ?>
                <img src="<?php echo esc_url($imagen_plano['url']); ?>" alt="<?php echo esc_attr($imagen_plano['alt']); ?>" class="rounded-20 plano md:w-auto w-75% p-vertical absolute md:top-0 md:left-650 left-50 top-50" />
            <?php endif; ?>
        <?php endif; ?>
        <a href="#" onclick="return false">
            <img src="<?= POSADA_URL_DIR ?>/public/image/habitacion/ZOOM_CERRAR.webp" alt="Logo" class="w-88 btn-close-modal absolute md:top-150 top-600 md:left-1600 left-150">
        </a>

    </div>
    <section class="sec3-habi md:mx-30 md:mt-100 md:mb-50 mt-50 mx-0">
        <div id="slide-ambientes" class="splide">
            <div class="splide__track">
                <ul class="splide__list">
                    <?php if (have_rows('galeria')) : ?>
                        <?php while (have_rows('galeria')) :
                            the_row(); ?>
                            <?php $galeria_images = get_sub_field('galeria'); ?>
                            <?php if ($galeria_images) : ?>
                                <?php foreach ($galeria_images as $galeria_image) : ?>
                                    <li class="splide__slide h-auto w-auto">
                                        <!-- <a href="<?php echo esc_url($galeria_image['url']); ?>"> -->
                                        <img src="<?php echo esc_url($galeria_image['url']); ?>" alt="<?php echo esc_attr($galeria_image['alt']); ?>" class="h-auto w-full" />
                                        <!-- </a> -->
                                        <!-- <p><?php echo esc_html($galeria_image['caption']); ?></p> -->
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();
