<?php
$logo = get_site_logo(["class" => "site-logo w-full w-122 md:w-200", "alt" => get_bloginfo('name')]);
?>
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
  $patron3 = "habitacion85es/";
  $color = '';
  if (substr($ruta_actual, -strlen($patron)) === $patron || substr($ruta_actual, -strlen($patron2)) === $patron2) {
    $color = "black";
  } elseif (substr($ruta_actual, -strlen($patron)) === $patron3) {
    $color = "white";
  } else {
    $color = "pink2";
  }

  ?>
</head>

<body <?php body_class(); ?> <?php generate_do_microdata('body'); ?>>

  <header class="page-header">
    <div class="container flex justify-between items-center py-22">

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
            <div class="w-360">
              <a href="<?= esc_url(home_url('/')) ?>" class="inline-block">
                <!-- <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>" class="w-42 h-42" /> -->
                <?php
                switch ($color) {
                  case 'black':
                    echo '<img src="' . $ruta . '/wp-content/uploads/2023/08/POSADA_ISO_1.png" alt="Logo" class="w-42">';

                    break;
                  case 'white':
                    echo '<img src="' . $ruta . '/wp-content/uploads/2023/08/POSADA_ISO_3.png" alt="Logo" class="w-42">';

                    break;
                  default:
                    echo '<img src="' . $ruta . '/wp-content/uploads/2023/08/POSADA_ISO_2.png" alt="Logo" class="w-42">';
                }
                ?>
              </a>
            </div>
          <?php endif; ?>
          <?php
          switch ($color) {
            case 'black':
              echo '<p class="text-black">';

              break;
            case 'white':
              echo '<p class="text-white">';

              break;
            default:
              echo '<p class="text-pink2 text-24">';
          }
          ?>
          <?php the_sub_field('titulo'); ?>
          </p>
          <div class="flex">
            <div class="cw-112 ch-100% flex text-center grid-items-center ">
            <?php
                switch ($color) {
                  case 'black':
                    echo '<a href="' . esc_url(get_sub_field('link_boton_reservar')) . '" class="btn-black">' . esc_html(get_sub_field('texto_boton_reservar')) . '</a>';

                    break;
                  case 'white':
                    echo '<a href="' . esc_url(get_sub_field('link_boton_reservar')) . '" class="btn-white2">' . esc_html(get_sub_field('texto_boton_reservar')) . '</a>';

                    break;
                  default:
                  echo '<a href="' . esc_url(get_sub_field('link_boton_reservar')) . '" class="btn-pink2">' . esc_html(get_sub_field('texto_boton_reservar')) . '</a>';

                }
                ?>
            </div>
            <div class="cw-112 ch-100% text-<?= $color ?> flex text-center grid-items-center pl-20">
              <p><a href="#" class="text-<?= $color ?>">ES</a>/<a href="#" class="text-<?= $color ?>">EN</a></p>
            </div>
            <div class="hamburger hamburger--spring opacity-100 [&.is-active_hamburger-inner:before]:bg-white">
              <div class="hamburger-box">
                <?php
                switch ($color) {
                  case 'black':
                    echo '<div class="hamburger-inner bg-black after:bg-black before:bg-black"></div>';

                    break;
                  case 'white':
                    echo '<div class="hamburger-inner bg-white after:bg-white before:bg-white"></div>';

                    break;
                  default:
                    echo '<div class="hamburger-inner bg-pink2 after:bg-pink2 before:bg-pink2"></div>';
                }
                ?>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </header>

  <?php
  // wp_nav_menu(array(
  //   'menu' => 'Principal',
  //   'menu_class' => "flex flex-col gap-20 [&_li]:font-Luxura [&_li_a]:text-18 uppercase [&_.btn-primary]:mx-auto",
  //   'container_class' => "mobile-menu -mt-100",
  // ));
  // 
  ?>
  <div id="slidemenu" class="bg-pink2 w-100% h-100%">
    <div class="container flex justify-between items-center py-22">

      <?php if (have_rows('header', 'option')) : ?>
        <?php while (have_rows('header', 'option')) : the_row(); ?>
          <?php $logo = get_sub_field('logo'); ?>
          <?php if ($logo) : ?>
            <a href="<?= esc_url(home_url('/')) ?>">
              <!-- <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>" class="w-42 h-42" /> -->
              <img src="<?= $ruta ?>/wp-content\uploads\2023\08\POSADA_ISO_3.png" alt="Logo" class="w-42 h-42">
            </a>
          <?php endif; ?>
          <p class="text-white">
            <?php the_sub_field('titulo'); ?>
          </p>

          <div class="flex">
            <div class="cw-112 ch-100% text-white flex text-center grid-items-center">
              <a href="<?php the_sub_field('link_boton_reservar'); ?>" class="btn-white2"><?php the_sub_field('texto_boton_reservar'); ?></a>
            </div>
            <div class="cw-112 ch-100% text-white flex text-center grid-items-center pl-20">
              <p><a href="#" class="text-white">ES</a>/<a href="#" class="text-white">EN</a></p>
            </div>
            <div class="cw-112 ch-100% flex text-center grid-items-center close-btn text-white pl-20">
              <h1>Cerrar</h1>
            </div>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>

    <?= wp_nav_menu(
      array(
        'menu' => 'Principal',
        'menu_class' => "header-menu-list pt-42 mx-30 h-full text-100 text-white",
        'container_class' => "header-menu-list-container"
      )
    ); ?>
  </div>