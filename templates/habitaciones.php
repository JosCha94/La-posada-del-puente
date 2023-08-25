<?php
//Template name: Habitaciones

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
