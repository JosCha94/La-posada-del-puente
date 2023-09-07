<?php

get_header();

?>
<main>
    <section class="w-100% relative sec1-habi md:mb-90 mb-40">
        <?php if (have_rows('banner')) : ?>
            <?php while (have_rows('banner')) :
                the_row(); ?>
                <?php $imagen_de_fondo = get_sub_field('imagen_de_fondo'); ?>
                <?php if ($imagen_de_fondo) : ?>
                    <img class="h-full w-full" src="<?php echo esc_url($imagen_de_fondo['url']); ?>" alt="<?php echo esc_attr($imagen_de_fondo['alt']); ?>" />
                    <div class="titulo-banner-habitacion gap-30 flex items-center justify-center absolute md:top-400 top-200 md:left-310 left-30 md:pr-0 pr-30">
                        <div class="md:w-88 w-45 md:h-88 h-45 rounded-50% bg-transparent flex items-center justify-center ">
                            <?php the_sub_field('numero_habitacion'); ?>
                        </div>
                        <h1>
                            <?php the_sub_field('titulo'); ?>
                        </h1>
                    </div>

                <?php endif; ?>
            <?php endwhile; ?>
        <?php endif; ?>
            <!-- ------------------ -->
    <div class="md:w-600 w-300 absolute top-800 md:left-630 left-10">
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
                        <p class="md:text-30 text-15 ml-5 uppercase">
                            <?php the_sub_field('texto_boton_volver'); ?>
                        </p>
                    </a>
                </div>

                <div class="flex md:flex-row flex-col md:mx-350 mx-0 md:pt-0 pt-70 md:px-0 px-40">
                    <div class="detalles-box md:w-50% w-full md:mr-50 mr-0 md:mb-0 mb-30">
                        <!-- imagen zoom -->
                        <div class="relative md:mb-150 mb-50">
                            <?php $imagen_plano = get_sub_field('imagen_plano'); ?>
                            <?php if ($imagen_plano) : ?>
                                <img src="<?php echo esc_url($imagen_plano['url']); ?>" alt="<?php echo esc_attr($imagen_plano['alt']); ?>" class="w-full" />
                            <?php endif; ?>
                            <a href="#" onclick="return false" class="absolute rounded-50% border flex items-center justify-center btn-map border-coffee text-coffee md:w-60 w-40 md:h-60 h-40 md:bottom-40 bottom-20 md:right-40 right-20 z-950">+</a>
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
                            <img src="<?php echo esc_url($imagen_caracteristicas['url']); ?>" alt="<?php echo esc_attr($imagen_caracteristicas['alt']); ?>" class="w-full md:h-716 h-360" />
                        <?php endif; ?>
                    </div>
                </div>
                </div>
            </section>
        <?php endwhile; ?>
    <?php endif; ?>

    <div class="plano-full absolute w-full flex items-start justify-start md:pl-300 pl-45 md:pt-150 pt-250">
        <?php if ($imagen_plano) : ?>
            <img src="<?php echo esc_url($imagen_plano['url']); ?>" alt="<?php echo esc_attr($imagen_plano['alt']); ?>" class="" />
        <?php endif; ?>

        <a href="#" onclick="return false" class="absolute md:w-88 w-30 md:h-88 h-50 rounded-50% btn-white2 flex items-center justify-center btn-close-modal md:top-150 top-200 md:left-1600 left-300"><svg width="29" height="21" viewBox="0 0 29 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path class="top" d="M26.7588 8.75H2.25879C1.2923 8.75 0.508789 9.53351 0.508789 10.5C0.508789 11.4665 1.2923 12.25 2.25879 12.25H26.7588C27.7253 12.25 28.5088 11.4665 28.5088 10.5C28.5088 9.53351 27.7253 8.75 26.7588 8.75Z" fill="#FFFFFF"></path>
                <path class="middle" d="M2.25879 4.08301H26.7588C27.7253 4.08301 28.5088 3.2995 28.5088 2.33301C28.5088 1.36652 27.7253 0.583008 26.7588 0.583008H2.25879C1.2923 0.583008 0.508789 1.36652 0.508789 2.33301C0.508789 3.2995 1.2923 4.08301 2.25879 4.08301Z" fill="#FFFFFF"></path>
                <path class="bottom" d="M26.7588 16.916H2.25879C1.2923 16.916 0.508789 17.6995 0.508789 18.666C0.508789 19.6325 1.2923 20.416 2.25879 20.416H26.7588C27.7253 20.416 28.5088 19.6325 28.5088 18.666C28.5088 17.6995 27.7253 16.916 26.7588 16.916Z" fill="#FFFFFF"></path>
            </svg></a>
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
                                    <li class="splide__slide">
                                        <!-- <a href="<?php echo esc_url($galeria_image['url']); ?>"> -->
                                        <img src="<?php echo esc_url($galeria_image['sizes']['thumbnail']); ?>" alt="<?php echo esc_attr($galeria_image['alt']); ?>" class="ambiente" />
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
