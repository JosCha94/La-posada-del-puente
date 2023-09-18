<?php
//Template name: Habitaciones

get_header();

?>
<?php
$ruta_actual = home_url();
$patron = "en/";
$longitud_patron = strlen($patron);
$eng = 0;
if (substr($ruta_actual, -$longitud_patron) === $patron){
  $eng = 1;  
} ?> 

<main class="container md:px-138 px-50 bg-pink2">
    <?php if (have_rows('nuestras_habitaciones')) : ?>
        <?php while (have_rows('nuestras_habitaciones')) :
            the_row(); ?>
            <section class="sec-habitaciones-1 md:vh-full flex flex-col md:gap-125 gap-50 justify-center items-center md:pb-150 pb-80 md:pt-300 pt-130">
                <h1 class="text-coffee2">
                    <?php the_sub_field('titulo'); ?>
                </h1>
                <?php the_sub_field('texto'); ?>
            </section>

            <section class="flex flex-col items-center">
                <?php if (have_rows('habitaciones')) : ?>
                    <?php while (have_rows('habitaciones')) :
                        the_row(); ?>
                        <?php if (get_sub_field('tipo') == '1') : ?>
                            <!-- BLOQUE NUMERO -->
                            <?php if (get_sub_field('titulo_bloque') == '' && get_sub_field('numero_habitacion') == '') : ?>

                            <?php else : ?>
                                <div class="text-coffee2 flex justify-between w-full items-baseline md:px-350 px-20 md:mb-62 mb-10">

                                    <?php if (get_sub_field('titulo_bloque') != '') : ?>
                                        <span class="text-coffee2 md:text-50 text-22 font-EBGaramond-Italic whitespace-nowrap"><?php the_sub_field('titulo_bloque') ?></span>
                                    <?php endif; ?>
                                    <div style="border-bottom:1px solid #000;" class="w-full"></div><span class="text-coffee2 md:text-30 text-18 whitespace-nowrap"><?php the_sub_field('numero_habitacion'); ?></span>
                                </div>
                            <?php endif ?>
                            <div class="flex md:mb-190 mb-50 relative md:w-auto w-full md:pl-0 pl-20">
                                <div>
                                    <?php $imagen = get_sub_field('imagen'); ?>
                                    <?php if ($imagen) : ?>
                                        <img src="<?php echo esc_url($imagen['url']); ?>" alt="<?php echo esc_attr($imagen['alt']); ?>" class="md:w-481 w-120 md:h-716 h-179  absolute" />
                                    <?php endif; ?>
                                </div>
                                <!-- <div class="md:w-88 w-30 md:h-88 h-30 absolute rounded-50% bg-coffee flex items-center justify-center md:top-670 top-164 md:left-254 left-80 md:text-22 text-10 md:text-black text-white">
                                    <?php the_sub_field('numero_habitacion'); ?>
                                </div> -->
                                <div class="md:w-643 w-161 flex flex-col items-end md:ml-300 ml-75 md:pt-219 pt-55">
                                    <div class="bg-white md:w-182 w-45 md:h-66 h-16"></div>
                                    <div class="bg-white md:w-345 w-86 md:h-66 h-16"></div>
                                    <div class="bg-white flex justify-end items-center w-full md:h-493 h-150 md:pr-35 pr-0">
                                        <div class="md:w-360 w-100">
                                            <!-- TITULO -->
                                            <h2 class="text-coffee md:text-49 md:leading-50 text-16 leading-15 md:mb-30 mb-5 md:pl-0 pl-0">
                                                <?php the_sub_field('titulo'); ?>
                                            </h2>
                                            <!-- TEXTO -->
                                            <div class="text-coffee2 md:text-25 text-8 md:leading-28 leading-10 md:mb-30 mb-0 md:pr-0 pr-10">
                                                <?php the_sub_field('texto'); ?>
                                            </div>
                                            <!-- BOTON -->
                                            <a href="<?php ($eng == 1)? the_sub_field('link_boton_2') : the_sub_field('link_boton') ?>" class="btn-coffee md:py-4 py-2 md:px-25 px-15 md:text-20 text-10 md:ml-0 ml-0 md:mt-0 mt-10 hover:text-white "><?php the_sub_field('texto_boton'); ?></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php elseif (get_sub_field('tipo') == '2') : ?>
                            <!-- BLOQUE NUMERO -->
                            <?php if (get_sub_field('titulo_bloque') == '' && get_sub_field('numero_habitacion') == '') : ?>

                            <?php else : ?>
                                <div class="text-coffee2 flex justify-between w-full items-baseline md:px-350 px-20 md:mb-62 mb-10">

                                    <?php if (get_sub_field('titulo_bloque') != '') : ?>
                                        <span class="text-coffee2 md:text-50 text-22 font-EBGaramond-Italic whitespace-nowrap"><?php the_sub_field('titulo_bloque') ?></span>
                                    <?php endif; ?>
                                    <div style="border-bottom:1px solid #000;" class="w-full"></div><span class="md:text-30 text-18 whitespace-nowrap"><?php the_sub_field('numero_habitacion'); ?></span>
                                </div>
                            <?php endif; ?>
                            <!-- cuadro blanco semicirculo arriba -->
                            <div class="flex md:mb-190 mb-50 relative">
                                <div class="flex items-end">
                                    <div class="bg-white flex justify-center items-center md:w-481 w-115 md:h-493 h-145 borde-redondo md:pl-45 md:pr-45 pr-0">
                                        <div class="md:mt-80 mt-20 md:w-360 w-100">
                                            <!-- TITULO -->
                                            <h2 class="text-coffee md:text-49 md:leading-50 text-16 leading-15 md:mb-30 mb-5 md:ml-0 ml-10">
                                                <?php the_sub_field('titulo'); ?>
                                            </h2>
                                            <div class="text-coffee2 md:text-25 text-8 md:leading-28 leading-10 md:mb-30 mb-5  md:pl-0 pl-10 md:pr-0 pr-0">
                                                <?php the_sub_field('texto'); ?>
                                            </div>
                                            <a href="<?php ($eng == 1)? the_sub_field('link_boton_2') : the_sub_field('link_boton') ?>" class="btn-coffee md:py-4 py-2 md:px-25 px-15 md:text-20 text-10 md:ml-0 ml-10 hover:text-white"><?php the_sub_field('texto_boton'); ?></a>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <?php $imagen = get_sub_field('imagen'); ?>
                                    <?php if ($imagen) : ?>
                                        <img src="<?php echo esc_url($imagen['url']); ?>" alt="<?php echo esc_attr($imagen['alt']); ?>" class="md:w-481 w-120 md:h-716 h-179" />
                                    <?php endif; ?>
                                    <!-- <div class="md:w-88 w-30  md:h-88 h-30 absolute rounded-50% bg-coffee flex items-center justify-center md:top-410 top-105 md:left-440 left-100 md:text-black text-white md:text-22 text-10 ">
                                        <?php the_sub_field('numero_habitacion'); ?>
                                    </div> -->
                                </div>
                            </div>
                        <?php elseif (get_sub_field('tipo') == '3') : ?>
                            <!-- BLOQUE NUMERO -->
                            <?php if (get_sub_field('titulo_bloque') == '' && get_sub_field('numero_habitacion') == '') : ?>

                            <?php else : ?>
                                <div class="text-coffee2 flex justify-between w-full items-baseline md:px-350 px-20 md:mb-62 mb-10">

                                    <?php if (get_sub_field('titulo_bloque') != '') : ?>
                                        <span class="text-coffee2 md:text-50 text-22 font-EBGaramond-Italic whitespace-nowrap"><?php the_sub_field('titulo_bloque') ?></span>
                                    <?php endif; ?>
                                    <div style="border-bottom:1px solid #000;" class="w-full"></div><span class="text-coffee2 md:text-30 text-18 whitespace-nowrap"><?php the_sub_field('numero_habitacion'); ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="flex md:mb-190 mb-50 relative">
                                <div class="md:w-481 w-115 md:h-716 h-179">
                                    <?php $imagen = get_sub_field('imagen'); ?>
                                    <?php if ($imagen) : ?>
                                        <img src="<?php echo esc_url($imagen['url']); ?>" alt="<?php echo esc_attr($imagen['alt']); ?>" class="md:w-481 w-115 md:h-716 h-150 absolute md:left-112 left-20 md:top-62 top-35" />
                                    <?php endif; ?>
                                </div>
                                <!-- <div class="md:w-88 md:h-88 w-30 h-30 absolute rounded-50% bg-coffee flex items-center justify-center md:top-20 top-110 md:left-550 left-115 md:text-22 text-10 md:text-black text-white">
                                    <?php the_sub_field('numero_habitacion'); ?>
                                </div> -->
                                <div class="flex items-top md:pr-112 pr-0">
                                    <div class="bg-white flex justify-center items-center md:w-595 w-160 md:h-595 h-160 rounded-50% md:pl-90">
                                        <div class="md:w-360 w-100">
                                            <h2 class="text-coffee md:text-49 md:leading-50 text-16 leading-15 mb-10 md:pl-0 pl-10 md:mb-30 mb-5">
                                                <?php the_sub_field('titulo'); ?>
                                            </h2>
                                            <div class="text-coffee2 md:text-25 text-8 md:leading-28 leading-10 md:mb-30 mb-10 md:pl-0 pl-10 md:pr-0 pr-0">
                                                <?php the_sub_field('texto'); ?>
                                            </div>
                                            <a href="<?php ($eng == 1)? the_sub_field('link_boton_2') : the_sub_field('link_boton') ?>" class="btn-coffee md:py-4 py-2 md:px-25 px-15 md:text-20 text-10 md:ml-0 ml-10 hover:text-white"><?php the_sub_field('texto_boton'); ?></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php elseif (get_sub_field('tipo') == '4') : ?>
                            <!-- BLOQUE NUMERO -->
                            <?php if (get_sub_field('titulo_bloque') == '' && get_sub_field('numero_habitacion') == '') : ?>

                            <?php else : ?>
                                <div class="text-coffee2 flex justify-between w-full items-baseline md:px-350 px-20 md:mb-62 mb-10">

                                    <?php if (get_sub_field('titulo_bloque') != '') : ?>
                                        <span class="text-coffee2 md:text-50 text-22 font-EBGaramond-Italic whitespace-nowrap"><?php the_sub_field('titulo_bloque') ?></span>
                                    <?php endif; ?>
                                    <div style="border-bottom:1px solid #000;" class="w-full"></div><span class="text-coffee2 md:text-30 text-18 whitespace-nowrap"><?php the_sub_field('numero_habitacion'); ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="flex md:mb-190 mb-80 relative">
                                <div class=" md:w-481 w-120 flex flex-col items-start md:pt-90 pt-29">
                                    <div class="md:pl-63 pl-15 bg-white flex justify-start items-center w-full md:h-493 h-150">
                                        <div class="md:w-360">
                                            <h2 class="text-coffee md:text-49 text-16 md:mb-25 mb-5 md:pt-0 pt-10">
                                                <?php the_sub_field('titulo'); ?>
                                            </h2>
                                            <div class="text-coffee2 md:text-25 text-8 md:leading-28 leading-10 md:mb-30 mb-10">
                                                <?php the_sub_field('texto'); ?>
                                            </div>
                                            <a href="<?php ($eng == 1)? the_sub_field('link_boton_2') : the_sub_field('link_boton') ?>" class="btn-coffee md:py-4 py-2 md:px-25 px-15 md:text-20 text-10 md:ml-0 ml-0 hover:text-white"><?php the_sub_field('texto_boton'); ?></a>
                                        </div>
                                    </div>
                                    <div class="bg-white md:w-345 md:h-66 w-86 h-16"></div>
                                    <div class="bg-white md:w-182 md:h-66 w-45 h-16"></div>
                                </div>
                                <!-- <div class="md:w-88 md:h-88 w-30 h-30 absolute rounded-50% bg-coffee flex items-center justify-center md:top-360 top-15 md:left-440 left-107 md:text-22 text-10 md:text-black text-white">
                                    <?php the_sub_field('numero_habitacion'); ?>
                                </div> -->
                                <div>
                                    <?php $imagen = get_sub_field('imagen'); ?>
                                    <?php if ($imagen) : ?>
                                        <img src="<?php echo esc_url($imagen['url']); ?>" alt="<?php echo esc_attr($imagen['alt']); ?>" class="md:w-481 md:h-716 w-120 h-179" />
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
