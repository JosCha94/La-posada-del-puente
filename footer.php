<?php
$logo = get_site_logo(["class" => "site-logo w-full w-122 md:w-289", "alt" => get_bloginfo('name')]);
?>
<footer class="py-77 md:py-100 bg-white text-pink2 flex pl-60 pr-60 border border-t-pink2">
	<?php if (have_rows('footer', 'option')) : ?>
		<?php while (have_rows('footer', 'option')) : the_row(); ?>
			<div class="w-40% flex flex-col justify-center">
				<a href="<?= home_url(); ?>" class="btn-pink2 h-40 mb-180 btn-foot-volver">
					<?php the_sub_field('texto_volver_al_inicio'); ?>
				</a>

				<?php $imagen_logo = get_sub_field('imagen_logo'); ?>
				<?php if ($imagen_logo) : ?>
					<a href="<?= home_url(); ?>">
					<img src="<?php echo esc_url($imagen_logo['url']); ?>" class="logo-foot" alt="<?php echo esc_attr($imagen_logo['alt']); ?>" />
					</a>
				<?php endif; ?>
			</div>
			<div class="w-40%">
				<div class="mb-80 leading-30 text-22">
					<?php the_sub_field('direccion'); ?>
				</div>
				<div class="leading-30">
					<?php if (have_rows('sitios')) : ?>
						<?php while (have_rows('sitios')) : the_row(); ?>
							<a href="<?php the_sub_field('link'); ?>" class="text-27 text-pink2 font-EBGaramond-Italic"><?php the_sub_field('clase'); ?></a><br>
						<?php endwhile; ?>
					<?php else : ?>
						<?php // No rows found 
						?>
					<?php endif; ?>
				</div>

			</div>
			<div class="w-20% flex justify-end items-start
			">
				<div>
					<?php if (have_rows('redes')) : ?>
						<?php while (have_rows('redes')) : the_row(); ?>
							<a href="<?php the_sub_field('link'); ?>" target="_blank" class="w-47 h-47 border border-pink2 rounded-50% text-28 flex items-center justify-center mb-16"><?php the_sub_field('icono'); ?></a>
						<?php endwhile; ?>
					<?php else : ?>
						<?php // No rows found 
						?>
					<?php endif; ?>
				</div>
			</div>

		<?php endwhile; ?>
	<?php endif; ?>
</footer>

<?php
wp_footer();
?>

</body>