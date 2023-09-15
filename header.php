<?php
$logo = get_site_logo(["class" => "site-logo w-full w-122 md:w-200", "alt" => get_bloginfo('name')]);
?>

<?php
//Template name: Home
get_header();
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <?php
  wp_head();
  ?>
  <?php
  $ruta_actual = $_SERVER['REQUEST_URI'];
  $patron = "la-posada/";
  $patron2 = "habitaciones/";
  $patron3 = "habitacion/";
  $color = '';
  if (substr($ruta_actual, -strlen($patron)) === $patron || substr($ruta_actual, -strlen($patron2)) === $patron2) {
    $color = "black";
  } elseif (strpos($ruta_actual, $patron3) !== false) {
    $color = "white";
  } else {
    $color = "pink2";
  }

  ?>
  <link rel="stylesheet" href="https://unpkg.com/flickity@2/dist/flickity.min.css">

  

</head>

<body <?php body_class(); ?> <?php generate_do_microdata('body'); ?>>

  <header class="page-header bg-trans">
    <div class="md:px-60 px-30 md:py-60 py-30 flex justify-between items-center  div-head">

      <!-- <?php if ($logo) : ?>
        <a href="<?= esc_url(home_url('/')) ?>">
          <?= $logo ?>
        </a>
      <?php else : ?>
        <a href="<?= esc_url(home_url('/')) ?>" class="text-pink2">
          <?= bloginfo('name') ?>
        </a>
      <?php endif ?> -->

      <!-- <?php
            wp_nav_menu(array(
              'menu' => 'Principal',
              'menu_class' => "flex items-center gap-30 [&_li]:DIN-next [&_li]:leading-0 [&_li_a]:text-18 [&_li_a]:leading-30",
              'container_class' => "header-menu-list-container hidden md:flex",
            ));
            ?> -->


      <?php if (have_rows('header', 'option')) : ?>
        <?php while (have_rows('header', 'option')) : the_row(); ?>
          <?php $logo = get_sub_field('logo'); ?>
          <?php if ($logo) : ?>
            <div class="w-360 logo">
              <a href="<?= esc_url(home_url('/')) ?>" class="inline-block">
                <!-- <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>" class="w-42 h-42" /> -->
                <?php
                switch ($color) {
                  case 'black':
                    echo '<img src="' . POSADA_URL_DIR . '/public/image/header/POSADA_ISO_1.webp" alt="Logo" class="w-62 h-62 hidden md:block">';
                    echo '<img src="' . POSADA_URL_DIR . '/public/image/header/POSADA_LOGO_1.webp" alt="Logo" class="w-170 block md:hidden">';

                    break;
                  case 'white':
                    echo '<img src="' . POSADA_URL_DIR . '/public/image/header/POSADA_ISO_4.webp" alt="Logo" class="w-62 h-62 hidden md:block blanco-d">';
                    echo '<img src="' . POSADA_URL_DIR . '/public/image/header/POSADA_LOGO_4.webp" alt="Logo" class="w-170 block md:hidden blanco-m">';

                    echo '<img src="' . POSADA_URL_DIR . '/public/image/header/POSADA_ISO_2.webp" alt="Logo" class="w-62 h-62 hidden rosa-d">';
                    echo '<img src="' . POSADA_URL_DIR . '/public/image/header/POSADA_LOGO_2.webp" alt="Logo" class="w-170 hidden rosa-m">';

                    break;
                  default:
                    echo '<img src="' . POSADA_URL_DIR . '/public/image/header/POSADA_ISO_2.webp" alt="Logo" class="w-62 h-62 hidden md:block">';
                    echo '<img src="' . POSADA_URL_DIR . '/public/image/header/POSADA_LOGO_2.webp" alt="Logo" class="w-170 block md:hidden">';
                }
                ?>
              </a>
            </div>
          <?php endif; ?>
          <a class="text-logo" href="<?= POSADA_URL ?>">
            <?php
            switch ($color) {
              case 'black':
                echo '<img src="' . POSADA_URL_DIR . '/public/image/header/POSADA_LOGO_10.webp" alt="Logo" class="w-240 hidden md:block">';
                break;
              case 'white':
                echo '<img src="' . POSADA_URL_DIR . '/public/image/header/POSADA_LOGO_13.webp" alt="Logo" class="w-240 hidden md:block blanco">';
                echo '<img src="' . POSADA_URL_DIR . '/public/image/header/POSADA_LOGO_11.webp" alt="Logo" class="w-240 hidden rosa">';
                break;
              default:
                echo '<img src="' . POSADA_URL_DIR . '/public/image/header/POSADA_LOGO_11.webp" alt="Logo" class="w-240 hidden md:block">';
            }
            ?>
          </a>
          <div class="flex boton">
            <div class="cw-112 ch-100% flex text-center grid-items-center ocultar-mov">
              <?php
              switch ($color) {
                case 'black':
                  echo '<a href="' . POSADA_URL . '/reservar/" class="btn-black">' . esc_html(get_sub_field('texto_boton_reservar')) . '</a>';

                  break;
                case 'white':
                  echo '<a href="' . POSADA_URL . '/reservar/" class="btn-white2 blanco">' . esc_html(get_sub_field('texto_boton_reservar')) . '</a>';
                  echo '<a href="' . POSADA_URL . '/reservar/" class=" btn-pink2 hidden rosa">' . esc_html(get_sub_field('texto_boton_reservar')) . '</a>';
                  break;
                default:
                  echo '<a href="' . POSADA_URL . '/reservar/" class=" btn-pink2">' . esc_html(get_sub_field('texto_boton_reservar')) . '</a>';
              }
              ?>
            </div>
            <?php
            
            $lang = apply_filters( 'wpml_current_language', NULL );
            if ($lang == "es") {
              $spanish = "EBGaramond Italic,sans-serif";
              $english = "Helvetica";
            }elseif ($lang == "en") {
              $spanish = "Helvetica";
              $english = "EBGaramond Italic,sans-serif";
            }

            //variables para el href
            $url_principal = site_url();
            $nombre_pagina_actual = basename($_SERVER['REQUEST_URI']);
            if ($nombre_pagina_actual == "posadadelpuente" || $nombre_pagina_actual == "en"){
              $nombre_pagina_actual = "";
            }
            // if ($url_principal == "https://apros-qa.net.pe/posadadelpuente/en") {
            //   $url_principal ="https://apros-qa.net.pe/posadadelpuente";
            // }
            // if ($url_principal == "http://laposada.local/en") {
            //   $url_principal ="http://laposada.local";
            // }
            
             ?>
             <?= basename($_SERVER['REQUEST_URI']); ?>
            <div class="cw-112 ch-100% text-<?= $color ?> flex text-center grid-items-center px-22 ocultar-mov idioma">
              <p class="language <?php if ($color == "black") : ?>
                  text-black
              <?php elseif ($color == "white") : ?>
                text-white2
              <?php else : ?>
                text-pink2
              <?php endif; ?>">
                <a href="<?= $url_principal; ?>/<?= $nombre_pagina_actual;  ?>" onclick="" class="
                <?php if ($color == "black") : ?>
                  language__link3
              <?php elseif ($color == "white") : ?>
                language__link2
              <?php else : ?>
                language__link
              <?php endif; ?> is-active text-<?= $color ?> ES " style="font-family:<?= $spanish ?>">ES</a> /
                <a href="<?= $url_principal; ?>/en/<?= $nombre_pagina_actual;  ?>" onclick="" class="
                <?php if ($color == "black") : ?>
                  language__link3
              <?php elseif ($color == "white") : ?>
                language__link2
              <?php else : ?>
                language__link
              <?php endif; ?> text-<?= $color ?> EN" style="font-family:<?= $english ?>">EN</a>
              </p>
            </div>
            <div class="hamburger hamburger--spring opacity-100 [&.is-active_hamburger-inner:before]:bg-white">

              <?php if ($color == "black") : ?>
                <img src="<?= POSADA_URL_DIR ?>/public/image/header/icon-menu-black.webp" alt="Logo" class="md:w-62 md:h-62 w-30 h-30">
              <?php elseif ($color == "white") : ?>
                <img src="<?= POSADA_URL_DIR ?>/public/image/header/icon-menu-white.webp" alt="Logo" class="md:w-62 md:h-62 w-30 h-30 blanco">
                <img src="<?= POSADA_URL_DIR ?>/public/image/header/icon-menu.webp" alt="Logo" class="md:w-62 md:h-62 w-30 h-30 hidden rosa">
              <?php else : ?>
                <img src="<?= POSADA_URL_DIR ?>/public/image/header/icon-menu.webp" alt="Logo" class="md:w-62 md:h-62 w-30 h-30">
              <?php endif; ?>
            </div>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </header>
  <div id="slidemenu" class="bg-pink2 w-100% h-100%">
    <div class="md:px-60 px-30 flex justify-between items-start md:mt-70 mt-30">

      <?php if (have_rows('header', 'option')) : ?>
        <?php while (have_rows('header', 'option')) : the_row(); ?>
          <?php $logo = get_sub_field('logo'); ?>
          <?php if ($logo) : ?>
            <div class="w-360">
              <a href="<?= esc_url(home_url('/')) ?>">
                <img src="<?= POSADA_URL_DIR ?>/public/image/header/POSADA_ISO_4.webp" alt="Logo" class="w-62 h-62 hidden md:block md:mt--3">
                <img src="<?= POSADA_URL_DIR ?>/public/image/header/POSADA_LOGO_4.webp" alt="Logo" class="w-170 block md:hidden">
              </a>
            </div>
          <?php endif; ?>

          <a href="<?= home_url() ?>">
            <img src="<?= POSADA_URL_DIR ?>/public/image/header/POSADA_LOGO_13.webp" alt="Logo" class="w-240 hidden md:block ">
          </a>
            <!-- TRADUCCION -->
          <div class="flex">
            <div class="cw-112 ch-100% text-white flex text-center grid-items-center hidden  ocultar-mov">
              <a href="<?= home_url() ?>/reservar/" class="btn-white2"><?php the_sub_field('texto_boton_reservar'); ?></a>
            </div>
            <div class="cw-112 ch-100% text-white flex text-center grid-items-center px-22  ocultar-mov">
              <p class="language">
                <a href="<?= $url_principal; ?>/<?= $nombre_pagina_actual;  ?>" onclick="" class="language__link2 is-active text-white ES" style="font-family:<?= $spanish ?>">ES</a> /
                <a href="<?= $url_principal; ?>/en/<?= $nombre_pagina_actual;  ?>" onclick="" class="language__link2 text-white EN" style="font-family:<?= $english ?>">EN</a>
              </p>
            </div>
            <div class="cw-112 ch-100% flex items-center justify-center">
              <a href="#" onclick="return false;" class="close-btn text-white">
                <img src="<?= POSADA_URL_DIR ?>/public/image/header/icon-close.webp" alt="Logo" class="md:w-62 md:h-62 w-30 h-30">
              </a>
            </div>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>

    <div style="--image-icon-after: url(<?= POSADA_URL_DIR ?>/public/image/header/arrow-menu.webp)" class="mb-30">
      <?= wp_nav_menu(
        array(
          'menu' => 'Principal',
          'menu_class' => "header-menu-list pt-42 h-full md:leading-120 leading-30 md:text-100 text-40 text-white",
          'container_class' => "header-menu-list-container md:px-63 px-30"
        )
      ); ?>
    </div>
    <div class="flex px-30 relative block md:hidden">
      <?php if (have_rows('footer', 'option')) : ?>
        <?php while (have_rows('footer', 'option')) : the_row(); ?>
          <div class="w-80% md:static pt-100">
            <div class="leading-20">
              <?php if (have_rows('sitios')) : ?>
                <?php while (have_rows('sitios')) : the_row(); ?>
                  <a href="<?php the_sub_field('link'); ?>" class="md:text-27 text-19 text-white2 font-EBGaramond-Italic"><?php the_sub_field('clase'); ?></a><br>
                <?php endwhile; ?>
              <?php else : ?>
                <?php // No rows found 
                ?>
              <?php endif; ?>
            </div>

          </div>
          <div class="w-20% flex justify-end items-start md:static absolute left-270 top-20">
            <div>
              <?php if (have_rows('redes')) : ?>
                <?php while (have_rows('redes')) : the_row(); ?>
                  <a href="<?php the_sub_field('link'); ?>" target="_blank" class="w-40 h-40 border border-white2 text-white2 rounded-50% text-20 flex items-center justify-center mb-16"><?php the_sub_field('icono'); ?></a>
                <?php endwhile; ?>
              <?php else : ?>
                <?php // No rows found 
                ?>
              <?php endif; ?>
            </div>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </div>

  <script type="text/javascript">
    var url_posada_1 = "<?= $url_principal; ?>/<?= $nombre_pagina_actual;  ?>";
    var url_posada_2 = "<?= $url_principal; ?>/en/<?= $nombre_pagina_actual;  ?>";

    var spanish = "<?= $spanish ?>";
    var english = "<?= $english ?>";
    
  </script>