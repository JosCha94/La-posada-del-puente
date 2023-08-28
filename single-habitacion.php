<?php
$ruta_actual = home_url();
$patron = "es/";
if (substr($ruta_actual, -strlen($patron)) === $patron) {
    $nuevaRuta = substr($ruta_actual, 0, -strlen($patron));
    $ruta = $nuevaRuta;
} else {
    $ruta = $ruta_actual;
}
?>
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
                        <h1 class="text-140"><?php the_sub_field('titulo'); ?></h1>

                    </div>

                <?php endif; ?>


            <?php endwhile; ?>
        <?php endif; ?>
    </section>
    <section class="container sec2-habi relative">
        <?php if (have_rows('detalle')) : ?>
            <?php while (have_rows('detalle')) : the_row(); ?>
                <div class="absolute div-btn-volver">
                    <a href="<?= $ruta; ?>/habitaciones/" class="btn-volver text-coffee"><img src="<?= $ruta; ?>/wp-content/uploads/2023/08/flecha.jpg" alt="flecha" class="absolute flecha-return"> <?php the_sub_field('texto_boton_volver'); ?></a>
                    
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
</main>

<?php
get_footer();
