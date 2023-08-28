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
//Template name: La Posada
get_header();
?>
<main class="bg-pink2 ">

    <section class="contain-posada">

        <?php if (have_rows('bienvenida')) : ?>
            <?php while (have_rows('bienvenida')) : the_row(); ?>
                <section class="w-full h-800 flex items-end justify-center sec-bienvenida">
                    <h1><?php the_sub_field('titulo'); ?></h1>
                </section>
                <section class="flex h-650 section-1">
                    <div class="w-50%">
                        <?php $imagen_1 = get_sub_field('imagen_1'); ?>
                        <?php if ($imagen_1) : ?>
                            <img src="<?php echo esc_url($imagen_1['url']); ?>" alt="<?php echo esc_attr($imagen_1['alt']); ?>" class="h-full w-full" />
                        <?php endif; ?>
                    </div>
                    <div class="w-50% pl-50 text-50">
                        <?php the_sub_field('texto_1'); ?>
                    </div>
                </section>
                <section class="flex h-450 section-2 mb-80">
                    <div class="w-50% flex items-center justify-center text-22 ">
                        <?php the_sub_field('texto_2'); ?>
                    </div>
                    <div class="w-50% pl-60">
                        <?php $imagen_2 = get_sub_field('imagen_2'); ?>
                        <?php if ($imagen_2) : ?>
                            <img src="<?php echo esc_url($imagen_2['url']); ?>" alt="<?php echo esc_attr($imagen_2['alt']); ?>" class="h-full w-70%" />
                        <?php endif; ?>
                    </div>
                </section>
                <section class="flex h-auto section-3 mb-80">
                    <div class="w-50% flex items-center justify-center text-22">
                        <?php the_sub_field('texto_3'); ?>
                    </div>
                    <div class="w-50% pl-50 text-22">
                        <?php the_sub_field('texto_4'); ?>
                    </div>
                </section>
                <section class="flex items-center justify-center py-80 section-4">
                    <div class="grid justify-items-center text-center ">
                        <h2 class="text-80 mb-75"><?php the_sub_field('titulo_parte_inferior'); ?></h2>
                        <a href="<?php the_sub_field('link_boton'); ?>" class="btn-coffee text-22"><?php the_sub_field('texto_boton'); ?></a>
                    </div>

                </section>
            <?php endwhile; ?>
        <?php endif; ?>

    </section>
</main>
<?php
get_footer();
