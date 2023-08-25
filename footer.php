<?php
$logo = get_site_logo(["class" => "site-logo w-full w-122 md:w-289", "alt" => get_bloginfo('name')]);
?>
<<<<<<< HEAD
<footer class="pt-77 md:pt-112 bg-green text-white">
<?php if ( have_rows( 'footer', 'option' ) ) : ?>
	<?php while ( have_rows( 'footer', 'option' ) ) : the_row(); ?>
		<?php the_sub_field( 'titulo_logo' ); ?>
		<?php $imagen_logo = get_sub_field( 'imagen_logo' ); ?>
		<?php if ( $imagen_logo ) : ?>
			<img src="<?php echo esc_url( $imagen_logo['url'] ); ?>" alt="<?php echo esc_attr( $imagen_logo['alt'] ); ?>" />
		<?php endif; ?>
		<?php the_sub_field( 'texto_volver_al_inicio' ); ?>
		<?php the_sub_field( 'direccion' ); ?>
		<?php if ( have_rows( 'redes' ) ) : ?>
			<?php while ( have_rows( 'redes' ) ) : the_row(); ?>
				<?php the_sub_field( 'clase' ); ?>
				<?php the_sub_field( 'link' ); ?>
			<?php endwhile; ?>
		<?php else : ?>
			<?php // No rows found ?>
		<?php endif; ?>
	<?php endwhile; ?>
<?php endif; ?>
=======
<footer class="py-77 md:py-100 bg-white text-pink2 flex container border border-t-pink2">
	<?php if (have_rows('footer', 'option')) : ?>
		<?php while (have_rows('footer', 'option')) : the_row(); ?>
			<div class="w-40% flex flex-col justify-center">
				<a href="<?= home_url(); ?>" class="btn-pink h-40 mb-180">
					<?php the_sub_field('texto_volver_al_inicio'); ?>
				</a>

				<?php $imagen_logo = get_sub_field('imagen_logo'); ?>
				<?php if ($imagen_logo) : ?>
					<img src="<?php echo esc_url($imagen_logo['url']); ?>" class="w-154" alt="<?php echo esc_attr($imagen_logo['alt']); ?>" />
				<?php endif; ?>
			</div>
			<div class="w-40%">
				<div class="mb-80">
					<?php the_sub_field('direccion'); ?>
				</div>
				<div>
					<?php if (have_rows('sitios')) : ?>
						<?php while (have_rows('sitios')) : the_row(); ?>
							<a href="<?php the_sub_field('link'); ?>" class="text-pink2"><?php the_sub_field('clase'); ?></a><br>
						<?php endwhile; ?>
					<?php else : ?>
						<?php // No rows found 
						?>
					<?php endif; ?>
				</div>

			</div>
			<div class="w-20% flex justify-end items-center">
				<div>
					<?php if (have_rows('redes')) : ?>
						<?php while (have_rows('redes')) : the_row(); ?>
							<a href="<?php the_sub_field('link'); ?>" target="_blank" class="w-60 h-60 border border-pink2 rounded-50% text-30 flex items-center justify-center my-10"><?php the_sub_field('icono'); ?></a>
						<?php endwhile; ?>
					<?php else : ?>
						<?php // No rows found 
						?>
					<?php endif; ?>
				</div>
			</div>

		<?php endwhile; ?>
	<?php endif; ?>
>>>>>>> 1f2dc10fe411b67a726cf6b8c0056adb28db338f
</footer>

<?php
wp_footer();
?>

</body>