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
    <div class="menu-page flex justify-between items-center py-22">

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
                    echo '<img src="' . $ruta . '/wp-content/uploads/2023/08/POSADA_ISO_1.png" alt="Logo" class="w-62">';

                    break;
                  case 'white':
                    echo '<img src="' . $ruta . '/wp-content/uploads/2023/08/POSADA_ISO_3.png" alt="Logo" class="w-62">';

                    break;
                  default:
                    echo '<img src="' . $ruta . '/wp-content/uploads/2023/08/POSADA_ISO_2.png" alt="Logo" class="w-62">';
                }
                ?>
              </a>
            </div>
          <?php endif; ?>
          <a href="<?= $ruta ?>">
            <?php
            switch ($color) {
              case 'black':
                echo '<p class="titu text-black">';

                break;
              case 'white':
                echo '<p class="titu text-white">';

                break;
              default:
                echo '<p class="titu text-pink2">';
            }
            ?>
            <?php the_sub_field('titulo'); ?>
            </p>
          </a>
          <div class="flex">
            <div class="cw-112 ch-100% flex text-center grid-items-center ">
              <?php
              switch ($color) {
                case 'black':
                  echo '<a href="' . home_url() . '/reservar/" class="btn-reserve btn-reserve3">' . esc_html(get_sub_field('texto_boton_reservar')) . '</a>';

                  break;
                case 'white':
                  echo '<a href="' . home_url() . '/reservar/" class="btn-white2">' . esc_html(get_sub_field('texto_boton_reservar')) . '</a>';

                  break;
                default:
                  echo '<a href="' . home_url() . '/reservar/" class="btn-reserve btn-reserve1">' . esc_html(get_sub_field('texto_boton_reservar')) . '</a>';
              }
              ?>
            </div>
            <div class="cw-112 ch-100% text-<?= $color ?> flex text-center grid-items-center px-22">
              <p class="language">
                <a href="#" class="language__link is-active text-<?= $color ?>">ES</a> /
                <a href="#" class="language__link text-<?= $color ?>">EN</a>
              </p>
            </div>
            <div class="hamburger hamburger--spring opacity-100 [&.is-active_hamburger-inner:before]:bg-white">

              <?php if($color == "black"):?>
                <img src="<?= POSADA_URL_DIR ?>/public/image/header/icon-menu-black.png" alt="Logo" class="w-62 h-62">
              <?php else:?>
                <img src="<?= POSADA_URL_DIR ?>/public/image/header/icon-menu.png" alt="Logo" class="w-62 h-62">
              <?php endif;?>  

              
              <!-- <div class="hamburger-box">
                <?php
                // switch ($color) {
                //   case 'black':
                //     echo '<div class="hamburger-inner bg-black after:bg-black before:bg-black"></div>';

                //     break;
                //   case 'white':
                //     echo '<div class="hamburger-inner bg-white after:bg-white before:bg-white"></div>';

                //     break;
                //   default:
                //     echo '<div class="hamburger-inner bg-pink2 after:bg-pink2 before:bg-pink2"></div>';
                // }
                ?>
              </div> -->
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
    <div class="menu-page-open flex justify-between items-center py-22">

      <?php if (have_rows('header', 'option')) : ?>
        <?php while (have_rows('header', 'option')) : the_row(); ?>
          <?php $logo = get_sub_field('logo'); ?>
          <?php if ($logo) : ?>
            <a href="<?= esc_url(home_url('/')) ?>">
              <img src="<?= POSADA_URL_DIR ?>/public/image/header/icon-menu-open.png" alt="Logo" class="w-62 h-62">
            </a>
          <?php endif; ?>
          <a href="<?= $ruta ?>">
            <p class="titu text-white">
              <?php the_sub_field('titulo'); ?>
            </p>
          </a>
          <div class="flex">
            <div class="cw-112 ch-100% text-white flex text-center grid-items-center">
              <a href="<?= home_url() ?>/reservar/" class="btn-reserve btn-reserve2"><?php the_sub_field('texto_boton_reservar'); ?></a>
            </div>
            <div class="cw-112 ch-100% text-white flex text-center grid-items-center px-22">
              <p class="language">
                <a href="#" class="language__link is-active text-white active">ES</a> /
                <a href="#" class="language__link text-white">EN</a>
              </p>
            </div>
            <div class="cw-112 ch-100% flex items-center justify-center">
              <a href="#" onclick="return false;" class="close-btn text-white">
                <img src="<?= POSADA_URL_DIR ?>/public/image/header/icon-close.png" alt="Logo" class="w-62 h-62">
                <!-- <svg width="29" height="21" viewBox="0 0 29 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path class="top" d="M26.7588 8.75H2.25879C1.2923 8.75 0.508789 9.53351 0.508789 10.5C0.508789 11.4665 1.2923 12.25 2.25879 12.25H26.7588C27.7253 12.25 28.5088 11.4665 28.5088 10.5C28.5088 9.53351 27.7253 8.75 26.7588 8.75Z" fill="#FFFFFF"></path>
                  <path class="middle" d="M2.25879 4.08301H26.7588C27.7253 4.08301 28.5088 3.2995 28.5088 2.33301C28.5088 1.36652 27.7253 0.583008 26.7588 0.583008H2.25879C1.2923 0.583008 0.508789 1.36652 0.508789 2.33301C0.508789 3.2995 1.2923 4.08301 2.25879 4.08301Z" fill="#FFFFFF"></path>
                  <path class="bottom" d="M26.7588 16.916H2.25879C1.2923 16.916 0.508789 17.6995 0.508789 18.666C0.508789 19.6325 1.2923 20.416 2.25879 20.416H26.7588C27.7253 20.416 28.5088 19.6325 28.5088 18.666C28.5088 17.6995 27.7253 16.916 26.7588 16.916Z" fill="#FFFFFF"></path>
                </svg> -->
              </a>
            </div>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>

    <div style="--image-icon-after: url(<?= POSADA_URL_DIR ?>/public/image/header/arrow-menu.png)">
      <?= wp_nav_menu(
        array(
          'menu' => 'Principal',
          'menu_class' => "header-menu-list pt-42 h-full leading-120 text-100 text-white",
          'container_class' => "header-menu-list-container px-63"
        )
      ); ?>
    </div>

  </div>