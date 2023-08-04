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

<main>
	<section class="relative h-full">
		<?php if (have_rows('banner')) : ?>
			<?php while (have_rows('banner')) : the_row(); ?>
				<?php $imagen1 = get_sub_field('imagen1'); ?>
				<?php if ($imagen1) : ?>
					<img class="absolute left-300 top--26 w-425 h-490 rounded-t-220" src="<?php echo esc_url($imagen1['url']); ?>" alt="<?php echo esc_attr($imagen1['alt']); ?>" />
				<?php endif; ?>
				<?php $imagen2 = get_sub_field('imagen2'); ?>
				<?php if ($imagen2) : ?>
					<img class="absolute left-1220 top-253 w-425 h-490 rounded-t-220" src="<?php echo esc_url($imagen2['url']); ?>" alt="<?php echo esc_attr($imagen2['alt']); ?>" />
				<?php endif; ?>
				<?php $imagen3 = get_sub_field('imagen3'); ?>
				<?php if ($imagen3) : ?>
					<img class="absolute left-330 top-696 w-425 h-490 rounded-t-220 index-1" src="<?php echo esc_url($imagen3['url']); ?>" alt="<?php echo esc_attr($imagen3['alt']); ?>" />
				<?php endif; ?>
				<?php the_sub_field('titulo'); ?>
			<?php endwhile; ?>
		<?php endif; ?>
	</section>
	<section class="bg-pink2">
		<?php if (have_rows('bienvenida')) : ?>
			<?php while (have_rows('bienvenida')) : the_row(); ?>
				<div class="flex flex-col grid-items-center pt-107 text-center">
					<?php the_sub_field('titulo'); ?>
					<?php $imagen = get_sub_field('imagen'); ?>
					<?php if ($imagen) : ?>
						<img src="<?php echo esc_url($imagen['url']); ?>" alt="<?php echo esc_attr($imagen['alt']); ?>" class="w-275 h-275 my-35" />
					<?php endif; ?>
					<?php the_sub_field('texto'); ?>
					<a href="<?php the_sub_field('link_boton'); ?>"><?php the_sub_field('texto_boton'); ?></a>

				</div>
			<?php endwhile; ?>
		<?php endif; ?>
		<div class="bg-coffee rounded-t-50% mt-100 w-1920 h-1920 flex justify-center">
		<?php if (have_rows('bienvenida_copiar')) : ?>
			<?php while (have_rows('bienvenida_copiar')) : the_row(); ?>
			<p class="absolute text-white">aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa</p>
				
				<!-- 		<?php the_sub_field('titulo'); ?>		 -->
				<div class="flex flex-col grid-items-center pt-107 text-center w-900 h-900 rounded-50% mt-400 bg-red">
				<?php $imagen = get_sub_field('imagen'); ?>
				<?php if ($imagen) : ?>
					<img src="<?php echo esc_url($imagen['url']); ?>" alt="<?php echo esc_attr($imagen['alt']); ?>" class="rounded-50% w-324 h-340 mb-48" />
				<?php endif; ?>
				<?php the_sub_field('texto'); ?>
				<a href="<?php the_sub_field('link_boton'); ?>"><?php the_sub_field('texto_boton'); ?></a>
				
				
				</div>
			<?php endwhile; ?>
		<?php endif; ?>
		</div>
	</section>

</main>

<?php
get_footer();
