<?php
//Template name: Descubrir

get_header();
?>

<main>
    <!-- BANNER -->
    <?php if (have_rows('banner')) : ?>
        <?php while (have_rows('banner')) :
            the_row(); ?>
            <section class="bg-coffee w-full md:h-1000 h-250 flex justify-center relative overflow-hidden md:pt-200 pt-0 md:mb-150 mb-20">

                <div class="flex flex-col grid-items-center md:pt-107 pt-0 text-center md:w-900 w-160 md:h-900 h-160 rounded-50% md:mt-400 mt-180 relative bg-coffee borde-circular">

                </div>
                <?php $imagen = get_sub_field('imagen'); ?>
                <?php if ($imagen) : ?>
                    <div class="banner-curcular-img absolute md:w-1300 w-250 md:top-400 top-135">
                        <img class="w-full" src="<?php echo esc_url($imagen['url']); ?>" alt="">
                    </div>
                <?php endif; ?>
            </section>

        <?php endwhile; ?>
    <?php endif; ?>
    <!-- FIN -->

    <section class="container md:mb-90 mb-40 descubrir-sec ">
        <!-- DESCRIPCION -->
        <?php if (have_rows('descripcion')) : ?>
            <?php while (have_rows('descripcion')) :
                the_row(); ?>
                <div class="img-box flex justify-center md:mb-90 mb-50">
                    <?php $imagen = get_sub_field('imagen'); ?>
                    <?php if ($imagen) : ?>
                        <img src="<?php echo esc_url($imagen['url']); ?>" class="w-1644 h-auto" alt="<?php echo esc_attr($imagen['alt']); ?>" />
                    <?php endif; ?>
                </div>

                <div class="div2-descubrir md:mb-120 mb-40 md:ml-0 ml-30 md:mr-0 mr-45 md:w-60% w-full">
                    <h2 class="text-60 text-brown leading-60">
                        <?php the_sub_field('titulo'); ?>
                    </h2>
                </div>


                <div class="text-coffee2 div3-descubrir md:text-25 md:leading-28 text-18 leading-18 flex flex-col justify-end md:ml-0 ml-30 md:mr-0 mr-45 md:pl-810 pl-0">
                    <?php the_sub_field('texto'); ?>
                </div>

            <?php endwhile; ?>
        <?php endif; ?>

    </section>

    <!-- GALERIA 1 -->
    <!-- <section class="container descubrir-sec md:mb-120 mb-50">
        
        <?php if (have_rows('galeria')) : ?>
        
            <?php while (have_rows('galeria')) :
                the_row(); ?>
                <?php $galeria_images = get_sub_field('galeria'); ?>
                <p class="w-1100 w-500 w-600 w-700 w-800 w-900 w-1000" style="display:none">p</p>
                <div class="cont-galeria flex md:gap-x-10 md:gap-y-20 flex-wrap md:mx-0 mx-30 md:mb-0 mb-30 gap-x-3 gap-y-5">
                    <?php if ($galeria_images) : ?>
                        <?php $w = '500'; ?>
                        <?php
                        $indice = 1;
                        foreach ($galeria_images as $galeria_image) : ?>
                            <a href="<?php echo esc_url($galeria_image['url']); ?>">
                                <div alt="<?php echo esc_attr($galeria_image['alt']); ?>"
                                    class="imagenes-mostrar imagen<?= $indice ?> w-<?= $w ?> h-500" style="background: url('<?php echo esc_url($galeria_image['url']); ?>'); background-repeat: no-repeat;
  background-size: cover;"></div>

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
                    <h2 class="text-60 text-brown md:w-50% w-full">
                        <?php the_sub_field('frase'); ?>
                    </h2>
                </div>

            <?php endwhile; ?>
        <?php endif; ?>
    </section> -->


    <!-- BUEVA GALERIA -->
    <section class="container descubrir-sec md:mb-120 mb-50">
        <?php if (have_rows('galeria')) : ?>
            <?php while (have_rows('galeria')) :
                the_row(); ?>
                <?php $galeria_images = get_sub_field('galeria'); ?>
                <?php if ($galeria_images) : ?>
                    <?php
                    $calculo1 = "";
                    $calculo2 = "";
                    $calculo3 = "";
                    $calculo4 = "";
                    $z = 1;

                    foreach ($galeria_images as $galeria_image) : ?>

                        <?php ${"calculo$z"} = $galeria_image['url'];
                        $z++; ?>

                    <?php endforeach; ?>

                    <div class="section-about-heros md:mx-0 mx-30">
                        <div class="grid-wrapper">
                            <div id="w-node-fe6f49c7-c9e9-763e-f140-4ee54c12533f-eb5a0aba" class="stacked-content large">

                                <div class="gallery-wrapper md:gap-y-20 gap-y-5">
                                    <div class="large-growing-images md:h-500 h-160">
                                        <div class="growing-image small">
                                            <div class="growing-background" style="background-image: url('<?php echo $calculo1; ?>)'">
                                            </div>
                                        </div>
                                        <div class="growing-image right md:ml-20 ml-5">
                                            <div class="growing-background" style="background-image: url('<?php echo $calculo2; ?>)'">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="large-growing-images md:h-500 h-160">
                                        <div class="growing-image left md:mr-20 mr-5">
                                            <div class="growing-background" style="background-image: url('<?php echo $calculo3; ?>)'">
                                            </div>
                                        </div>
                                        <div class="growing-image small">
                                            <div class="growing-background" style="background-image: url('<?php echo $calculo4; ?>)'">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="text-coffee2 div5-descubrir md:text-25 md:leading-28 text-18 leading-18 md:mt-90 mt-0 md:mx-0 mx-30 md:pt-0 pt-20">
                    <?php the_sub_field('texto'); ?>
                </div>
                <div class="div6-descubrir flex justify-end md:ml-0 ml-30 md:mr-0 mr-45 md:my-0 my-40">
                    <h2 class="text-60 text-brown md:w-50% w-full">
                        <?php the_sub_field('frase'); ?>
                    </h2>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </section>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://assets.website-files.com/6410c45adf585d0f9cf7a342/js/webflow.59994a03d.js" type="text/javascript"></script>
<?php
get_footer();
