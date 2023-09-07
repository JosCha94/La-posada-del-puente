<?php
//Template name: Home
get_header();
?>

<main>
	<!-- BANNER -->
	<section id="splide-home" class="splide relative sec-banner-home text-pink2 ">
		<div class="splide__track " style="z-index:-1; position:relative">
			<ul class="splide__list">
				<li class="splide__slide">
					<div class="container">
						<?php if (have_rows('banner')) : ?>
							<?php while (have_rows('banner')) :
								the_row(); ?>
								<div class="flex justify-start w-full h-auto md:pl-82 ">
									<?php $imagen1 = get_sub_field('imagen1'); ?>
									<?php if ($imagen1) : ?>
										<img class="md:w-425 md:h-425 w-150 h-150" src="<?php echo esc_url($imagen1['url']); ?>" alt="<?php echo esc_attr($imagen1['alt']); ?>" />
									<?php endif; ?>
								</div>
								<div class="flex justify-end w-full h-auto md:pr-120">
									<?php $imagen2 = get_sub_field('imagen2'); ?>
									<?php if ($imagen2) : ?>
										<img class="md:w-425 md:h-490 rounded-t-220 w-150 h-180" src="<?php echo esc_url($imagen2['url']); ?>" alt="<?php echo esc_attr($imagen2['alt']); ?>" />
									<?php endif; ?>
								</div>
								<div class="flex justify-start w-full h-auto md:pl-82">
									<?php $imagen3 = get_sub_field('imagen3'); ?>
									<?php if ($imagen3) : ?>
										<img class="md:w-425 md:h-425 md:rounded-t-220 index-1 w-165 h-165 rounded-50%" src="<?php echo esc_url($imagen3['url']); ?>" alt="<?php echo esc_attr($imagen3['alt']); ?>" />
									<?php endif; ?>
								</div>
							<?php endwhile; ?>
						<?php endif; ?>
					</div>
				</li>
			</ul>
		</div>
		<?php while (have_rows('banner')) :
			the_row(); ?>
			<h1>
				<?php the_sub_field('titulo'); ?>
			</h1>
		<?php endwhile; ?>
	</section>
	<section class="bg-pink2 overflow-hidden">
		<!-- BIENVINIDA -->
		<?php if (have_rows('bienvenida')) : ?>
			<?php while (have_rows('bienvenida')) :
				the_row(); ?>
				<div class="flex flex-col grid-items-center pt-107 text-center div-bienvenida">
					<h2>
						<?php the_sub_field('titulo'); ?>
					</h2>
					<?php $imagen = get_sub_field('imagen'); ?>
					<?php if ($imagen) : ?>
						<img src="<?php echo esc_url($imagen['url']); ?>" alt="<?php echo esc_attr($imagen['alt']); ?>" class="w-275 h-275 my-35" />
					<?php endif; ?>
					<?php the_sub_field('texto'); ?>
					<a href="<?php the_sub_field('link_boton'); ?>" class="btn-coffee"><?php the_sub_field('texto_boton'); ?></a>
				</div>
			<?php endwhile; ?>
		<?php endif; ?>

		<!-- OASIS -->
		<div class="bg-coffee rounded-t-50% md:mt-100 w-full md:h-1920 flex justify-center mt-50 h-380 div-oasis relative">
			<?php if (have_rows('oasis')) : ?>
				<?php while (have_rows('oasis')) :
					the_row(); ?>
					<img class="absolute md:top-200 top-30 md:w-1400 w-350 titulo-oasis" src="<?= POSADA_URL_DIR ?>/public/image/home/POSADA_TEXTOCIRCULAR.webp" alt="Oasis cercano y secreto">

					<div class="flex flex-col grid-items-center md:pt-60 text-center w-auto h-auto rounded-50% md:mt-400 mt-460 relative">
						<h3 class="mb-56 md:static absolute top--25"> <?php the_sub_field('titulo'); ?>
						</h3>
						<?php $imagen = get_sub_field('imagen'); ?>
						<?php if ($imagen) : ?>
							<img src="<?php echo esc_url($imagen['url']); ?>" alt="<?php echo esc_attr($imagen['alt']); ?>" class="rounded-50% md:w-476 md:h-476 md:static mb-48 w-175 h-175 absolute md:top--80 top--95" />
						<?php endif; ?>
						<?php the_sub_field('texto'); ?>
						<a href="<?= home_url(); ?>/descubrir/" class="btn-pink3"><?php the_sub_field('texto_boton'); ?></a>

					</div>
				<?php endwhile; ?>
			<?php endif; ?>
		</div>
		<div class="w-full h-300 bg-coffee md:hidden">

		</div>
	</section>
	<!-- AMBIENTES SLIDER ANTIGUO codigo guardado por si acaso -->
	<!-- <section class="bg-coffee sec-ambientes md:pt-0 md:pt-10 md:pt-50 pt-100">
		<?php if (have_rows('ambientes')) : ?>
			<?php
			$mt = 10;
			while (have_rows('ambientes')) :
				the_row(); ?>
				<p class="mt-10 mt-80 mt-150 mt-220" style="display:none;"></p>
				<div class="flex justify-end gap-45 div-ambientes splide" id="splide-ambientes">
					<div class="splide__track">
						<ul class="splide__list">
							<?php if (have_rows('ambiente')) : ?>
								<?php while (have_rows('ambiente')) :
									the_row(); ?>
									<li class="splide__slide divi">
										<?php $imagen = get_sub_field('imagen'); ?>
										<?php if ($imagen) : ?>
											<div class="md:w-445 md:h-710 w-185 h-250 rounded-t-220 div-ambiente mt-<?php echo $mt ?>" style="background: url(<?php echo esc_url($imagen['url']); ?>)">
												<h3>
													<?php the_sub_field('titulo'); ?>
												</h3>
												
											</div>
										<?php endif; ?>
									</li>
									<?php $mt = $mt + 70 ?>
								<?php endwhile; ?>
							<?php else: ?>
								<?php // No rows found style="background: url(<?php echo esc_url($imagen['url'])
											?>
							<?php endif; ?>
						</ul>
					</div>
				</div>
				<div class="container flex md:mt-15 pb-150 md:flex-row flex-col mt-30 items-center">
					<div class="md:w-60% w-80%">
						<h2>
							<?php the_sub_field('texto'); ?>
						</h2>
					</div>
					<div class="flex justify-end md:items-end md:justify-end md:w-40% w-60% mt-30 justify-center">
						<a href="<?= home_url(); ?>/descubrir/" class="btn-pink3 md:ml-120 h-40 mb-10"><?php the_sub_field('texto_boton'); ?></a>
					</div>
				</div>
			<?php endwhile; ?>
		<?php endif; ?>
	</section> -->

	<!-- SLIDER NUEVO AMBIENTES -->
	<section class="slider-ambientes-nuevo">
	<?php if (have_rows('ambientes')): ?>
		<?php
		while (have_rows('ambientes')):
			the_row(); ?>
			<div class="section-home-slider bg-coffee w-full md:h-900 h-auto overflow-hidden">
				<div id="lightbox-carousel" class="tricks-slider">
					<?php if (have_rows('ambiente')): ?>
						<?php while (have_rows('ambiente')):
							the_row(); ?>
							<div class="tricks-slider_slide md:w-520 w-200 h-full">
								<div class="tricks-slider_wrap relative flex overflow-hidden w-full justify-center">
									<?php $imagen2 = get_sub_field('imagen'); ?>
									<?php if ($imagen2): ?>
										<img loading="lazy" src="<?php echo esc_url($imagen2['url']); ?>" alt=""
											class="image-10 md:w-445 w-180 md:h-750 h-300 object-cover rounded-t-250" />
										<div class="tricks-slider_flex absolute w-full h-full text-white flex items-center">
											<p class="tricks-slider_text-2 md:text-80 text-20 mx-auto">
												<?php the_sub_field('titulo'); ?>
											</p>
										</div>
									<?php endif; ?>
								</div>
							</div>
						<?php endwhile; ?>
					<?php endif; ?>
				</div>
				<div class="progress">
					<div class="progress_fill"></div>
				</div>
				
			</div>
			<div class="slider-texto-inf container flex md:mt-0 mt-0 md:pt-80 pt-50 pb-150 md:flex-row flex-col items-center bg-coffee">
					<div class="md:w-60% w-80%">
						<h2>
							<?php the_sub_field('texto'); ?>
						</h2>
					</div>
					<div class="flex justify-end md:items-end md:justify-end md:w-40% w-60% mt-30 justify-center">
						<a href="<?= home_url(); ?>/descubrir/" class="btn-pink3 md:ml-120 h-40 mb-10"><?php the_sub_field('texto_boton'); ?></a>
					</div>
				</div>
		<?php endwhile; ?>
	<?php endif; ?>
	</section>



	<!-- DESCONEXION -->
	<section class="bg-coffee2 container md:pt-229 pb-209 text-center text-pink2 h-1200 sec-reserva pt-80">

		<?php if (have_rows('desconexion')) : ?>
			<?php while (have_rows('desconexion')) : the_row(); ?>
				<h2 class="md:mb-80 mb-40 md:text-120 text-50 text-pink2"><?php the_sub_field('titulo'); ?></h1>
					<?php the_sub_field('texto'); ?>
				<?php endwhile; ?>
				<div class="flex mt-49 gap-20 flex justify-center flex md:flex-row flex-col items-center">

					<input type="datetime-local" class="arrival-time bg-transparent style-btn md:w-430 w-230 md:py-18 py-9 md:px-114 px-74 font-EBGaramond-Italic md:text-28 text-18 text-center" placeholder="Llegada" id="date-input">
					<input type="datetime-local" class="go_out-time bg-transparent style-btn md:w-430 w-230 md:py-18 py-9 md:px-114 px-74 font-EBGaramond-Italic md:text-28 text-18 text-center" placeholder="Salida" id="date-input">
					<input type="number" min="1" class="people bg-transparent style-btn md:w-430 w-230 md:py-18 py-9 md:px-114 px-74 font-EBGaramond-Italic md:text-28 text-18 text-center text-white" placeholder="Huéspedes">

					<a href="#" class="btn-pink3 md:w-430 w-230 md:py-18 py-9 md:px-114 px-74 font-EBGaramond-Italic md:text-28 text-18 justify-center">Ver
						Disponibilidad</a>
				</div>
			<?php endif; ?>


	</section>

	<?php if (have_rows('ambientes')): ?>
		<?php

		while (have_rows('ambientes')):
			the_row(); ?>
			<div class="section-home-slider bg-coffee w-full h-900 overflow-hidden">
				<div id="lightbox-carousel" class="tricks-slider">
					<?php if (have_rows('ambiente')): ?>
						<?php while (have_rows('ambiente')):
							the_row(); ?>
							<div class="tricks-slider_slide">
								<div class="tricks-slider_wrap relative flex overflow-hidden w-full justify-center">
									<?php $imagen2 = get_sub_field('imagen'); ?>
									<?php if ($imagen2): ?>
										<img loading="lazy" src="<?php echo esc_url($imagen2['url']); ?>" alt=""
											class="image-10 w-500 h-500 object-cover" />
										<div class="tricks-slider_flex absolute top-200 left-0 text-white">
											<p class="tricks-slider_text-2 text-80">
												<?php the_sub_field('titulo'); ?>
											</p>
										</div>
									<?php endif; ?>
								</div>
							</div>
						<?php endwhile; ?>
					<?php endif; ?>
				</div>
				<div class="progress">
					<div class="progress_fill"></div>
				</div>
			</div>
		<?php endwhile; ?>
	<?php endif; ?>
</main>

<?php
get_footer();
?>