<?php
//Template name: Descubrir

get_header();

$banner_principal = get_field('banner_principal');
$our_purpose = get_field('our_purpose');
$our_company = get_field('our_company');
$our_values = get_field('our_values');
$our_fair = get_field('our_fair');

?>

<main>
    <?php
    $banner_imagen = $banner_principal["imagen"];
    $banner_imagen_url = $banner_imagen ? $banner_imagen["url"] : null;
    $banner_titulo = $banner_principal["titulo"];
    $banner_texto = $banner_principal["texto"];
    ?>
    <section class="md:min-h-1000 min-h-610 bg-cover flex md:items-center bg-about justify-end px-15 md:px-0" style="background-image:url(<?= $banner_imagen_url; ?>)">
        <div class="max-w-1074 w-full mx-auto">
            <div class="max-w-369 w-full ml-a">
                <?php if ($banner_titulo) : ?>
                    <h2 class="text-green font-extrabold font-Luxura uppercase mb-15 md:text-54 text-28 mt-100 md:mt-0">
                        <?= $banner_titulo; ?>
                    </h2>

    <!-- BANNER -->
    <?php if (have_rows('banner')) : ?>
        <?php while (have_rows('banner')) : the_row(); ?>

            <section class="banner-descubrir vh-full w-full bg-coffee overflow-hidden mb-142">
                <div class="container relative flex justify-center div1-descubrir">

                    <div class="w-1644 h-1644 rounded-50% absolute bg-pink2 top-220 left-125">

                        <div class="w-1024 h-1024 rounded-50% absolute bg-coffee top-310 left-310"></div>
                    </div>
                    <div class="absolute text-red text-140 top-650">
                        <h1 id="semi-circulo"><?php the_sub_field('titulo'); ?></h1>
                    </div>
                    
                </div>
            </section>

        <?php endwhile; ?>
    <?php endif; ?>

    <section class="container mb-90 descubrir-sec">
        <!-- DESCRIPCION -->
        <?php if (have_rows('descripcion')) : ?>
            <?php while (have_rows('descripcion')) : the_row(); ?>
                <div class="flex justify-center mb-90">
                    <?php $imagen = get_sub_field('imagen'); ?>
                    <?php if ($imagen) : ?>
                        <img src="<?php echo esc_url($imagen['url']); ?>" class="w-1644 h-auto" alt="<?php echo esc_attr($imagen['alt']); ?>" />
                    <?php endif; ?>
                </div>
        
                    <div class="div2-descubrir">
                        <h2 class="text-50 text-brown"><?php the_sub_field('titulo'); ?></h2>
                    </div>


                    <div class="text-22 flex justify-end">
                        <?php the_sub_field('texto'); ?>
                    </div>

            <?php endwhile; ?>
        <?php endif; ?>

    </section>

    <section class="container descubrir-sec mb-30">
        <!-- GALERIA -->
        <?php if (have_rows('galeria')) : ?>
            <?php while (have_rows('galeria')) : the_row(); ?>
                <?php $galeria_images = get_sub_field('galeria'); ?>
                <p class="w-866 w-405" style="display:none">p</p>
                <div class="flex ">
                <?php if ($galeria_images) :  ?>                    
                    <?php $w = '405'; ?>
                    <?php foreach ($galeria_images as $galeria_image) : ?>
                        <a href="<?php echo esc_url($galeria_image['url']); ?>">
                            <img src="<?php echo esc_url($galeria_image['sizes']['thumbnail']); ?>" alt="<?php echo esc_attr($galeria_image['alt']); ?>" class="w-<?= $w ?> h-400" />
                        </a>
                        <p><?php echo esc_html($galeria_image['caption']); ?></p>

                        <?php ($w == '405') ? $w = '866' : $w = '405'; ?>
                    <?php endforeach; ?>

                <?php endif; ?>
                <?php if ($banner_texto) : ?>
                    <div class="text-14 leading-18 max-w-137 md:max-w-full md:text-18 md:leading-26 text-gray">
                        <?= $banner_texto; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>


</main>

<?php
get_footer();
