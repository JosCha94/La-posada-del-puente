<?php
//Template name: Descubrir

get_header();
?>

<main>
<?php if ( have_rows( 'banner' ) ) : ?>
	<?php while ( have_rows( 'banner' ) ) : the_row(); ?>
		<!-- <?php the_sub_field( 'titulo' ); ?> -->
	<?php endwhile; ?>
<?php endif; ?>
    <section class="banner-descubrir vh-full w-full bg-coffee overflow-hidden">
<div class="container relative">

<div class="w-1500 h-1500 rounded-50% absolute bg-pink2 top-220 left-210">
    <div class="w-880 h-880 rounded-50% absolute bg-coffee top-310 left-310"></div>
</div>
</div>
    </section>


</main>

<?php
get_footer();
