<?php
$logo = get_site_logo(["class" => "site-logo w-full w-122 md:w-200", "alt" => get_bloginfo('name')]);
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <?php
  wp_head();
  ?>

</head>

<body <?php body_class(); ?> <?php generate_do_microdata('body'); ?>>

  <header class="page-header">
    <div class="container flex justify-between items-center py-22">

    <h1 class="text-42 text-pink2">Logo</h1>

      <?php if ($logo) : ?>
        <a href="<?= esc_url(home_url('/')) ?>">
          <?= $logo ?>
        </a>
      <?php else : ?>
        <a href="<?= esc_url(home_url('/')) ?>" class="text-pink2">
          <?= bloginfo('name') ?>
        </a>
      <?php endif ?>
      

      <!-- <?php
      wp_nav_menu(array(
        'menu' => 'Principal',
        'menu_class' => "flex items-center gap-30 [&_li]:DIN-next [&_li]:leading-0 [&_li_a]:text-18 [&_li_a]:leading-30",
        'container_class' => "header-menu-list-container hidden md:flex",
      ));
      ?> -->

      <div class="hamburger hamburger--spring opacity-100 [&.is-active_hamburger-inner:before]:bg-white">
        <div class="hamburger-box">
          <div class="hamburger-inner bg-pink2 after:bg-pink2 before:bg-pink2"></div>
        </div>
      </div>
    </div>


    <?php if (have_rows('header', 'option')) : ?>
      <?php while (have_rows('header', 'option')) : the_row(); ?>
        <?php $logo = get_sub_field('logo'); ?>
        <?php if ($logo) : ?>
          <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>" />
        <?php endif; ?>
        <?php the_sub_field('titulo'); ?>
        <?php the_sub_field('texto_boton_reservar'); ?>
        <?php the_sub_field('link_boton_reservar'); ?>
      <?php endwhile; ?>
    <?php endif; ?>
  </header>

  <?php
  // wp_nav_menu(array(
  //   'menu' => 'Principal',
  //   'menu_class' => "flex flex-col gap-20 [&_li]:font-Luxura [&_li_a]:text-18 uppercase [&_.btn-primary]:mx-auto",
  //   'container_class' => "mobile-menu -mt-100",
  // ));
  // 
  ?>
  <div id="slidemenu" class="bg-pink2 w-25% h-100%">
    <h1 class="close-btn">Cerrar</h1>
    <?= wp_nav_menu(
      array(
        'menu' => 'Principal',
        'menu_class' => "header-menu-list pt-[42] mx-[30] h-full",
        'container_class' => "header-menu-list-container"
      )
    ); ?>
  </div>