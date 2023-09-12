<?php
$logo = get_site_logo(["class" => "site-logo w-full w-122 md:w-289", "alt" => get_bloginfo('name')]);
?>
<footer
	class=" md:py-60 py-30 bg-white text-pink2 flex md:px-60 px-20 border border-t-pink2 md:flex-row flex-col relative">
	<?php if (have_rows('footer', 'option')): ?>
		<?php while (have_rows('footer', 'option')):
			the_row(); ?>
			<div class="w-40% flex flex-col justify-center">
				<a href="<?= home_url(); ?>" class="btn-pink2 md:h-auto h-auto md:mb-180 mb-260 btn-foot-volver md:case-normal uppercase">
					<?php the_sub_field('texto_volver_al_inicio'); ?>
				</a>

				<?php $imagen_logo = get_sub_field('imagen_logo'); ?>
				<?php if ($imagen_logo): ?>
					<a href="<?= POSADA_URL ?>">
						<img src="<?= POSADA_URL_DIR ?>/public/image/footer/POSADA_LOGO_5.webp" class="logo-footer" alt="Logo" />
					</a>
				<?php endif; ?>
			</div>
			<div class="md:w-40% w-70% md:static absolute top-107">
				<div class="md:mb-135 md:w-70% w-100% mb-27 md:leading-30 leading-18 md:text-24 text-16">
					<?php the_sub_field('direccion'); ?>
				</div>
				<div class="md:leading-30 leading-19 w-full">
					<?php if (have_rows('sitios')): ?>
						<?php while (have_rows('sitios')):
							the_row(); ?>
							<a href="<?php the_sub_field('link'); ?>" class="md:text-29 text-20 text-pink2 font-EBGaramond-Italic hover:font-600 hover:text-pink2"><?php the_sub_field('clase'); ?></a><br>
						<?php endwhile; ?>
					<?php else: ?>
						<?php // No rows found 
									?>
					<?php endif; ?>
				</div>

			</div>
			<div class="w-20% flex justify-end items-start md:static absolute left-270">
				<div>
					<?php if (have_rows('redes')): ?>
						<?php while (have_rows('redes')):
							the_row(); ?>
							<a href="<?php the_sub_field('link'); ?>" target="_blank"
								class="md:w-52 w-40 md:h-52 h-40 border border-pink2 rounded-50% md:text-28 text-22 flex items-center justify-center mb-16 hover:border-pink2 hover:bg-pink2 hover:text-white2"><?php the_sub_field('icono'); ?></a>
						<?php endwhile; ?>
					<?php else: ?>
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
<script src="https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js"></script>

<script src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=6410c45adf585d0f9cf7a342"
    type="text/javascript" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0="
    crossorigin="anonymous"></script>
  <script src="https://assets.website-files.com/6410c45adf585d0f9cf7a342/js/webflow.59994a03d.js"
    type="text/javascript"></script>
	
</body>