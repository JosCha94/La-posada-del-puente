<?php
//Template name: Home

use ParagonIE\Sodium\Core\Curve25519\H;

get_header();
?>
<main>
	<!-- BANNER -->
	<section id="splide-home" class="splide relative sec-banner-home text-pink2 ">
		<div class="splide__track " style="z-index:-1; position:relative">
			<ul class="splide__list">
				<li class="splide__slide md:mb-0" style="margin-bottom:0">
					<div class="container">
						<?php if (have_rows('banner')) : ?>
							<?php while (have_rows('banner')) :
								the_row(); ?>
								<?php $imagenes = get_sub_field('imagenes'); ?>
								<?php
								$index = 0;
								foreach ($imagenes as $img) : ?>
									<?php if ($index == 0) : ?>
										<div class="flex justify-start w-full h-auto md:pl-82 md:mb-0 mb-100">
											<img class="<?php
																	if ($img['tipo_imagen'] == 'Cuadrado') {
																		echo "md:w-425 md:h-425 w-150 h-150";
																	} elseif ($img['tipo_imagen'] == 'Ventana') {
																		echo "md:w-425 md:h-490 rounded-t-220 w-150 h-180";
																	} elseif ($img['tipo_imagen'] == 'Circulo') {
																		echo "md:w-425 md:h-425 md:rounded-t-220 w-165 h-165 rounded-50%";
																	}
																	?>
									" src="<?= $img['imagen']['url'] ?>" alt="<?= $img['imagen']['name'] ?>" />
										</div>
									<?php else : ?>
										<div class="flex justify-end w-full h-auto md:pr-120 md:mb-0 mb-100">
											<img class="<?php
																	if ($img['tipo_imagen'] == 'Cuadrado') {
																		echo "md:w-425 md:h-425 w-150 h-150";
																	} elseif ($img['tipo_imagen'] == 'Ventana') {
																		echo "md:w-425 md:h-490 rounded-t-220 w-150 h-180";
																	} elseif ($img['tipo_imagen'] == 'Circulo') {
																		echo "md:w-425 md:h-425 md:rounded-t-220 w-165 h-165 rounded-50%";
																	}
																	?>
									" src="<?= $img['imagen']['url'] ?>" alt="<?= $img['imagen']['name'] ?>" />
										</div>
									<?php endif ?>
									<?php
									$index++;
									$index = ($index >= 2) ? 0 : $index;
									?>
								<?php endforeach; ?>
							<?php endwhile; ?>
						<?php endif; ?>
					</div>
				</li>
			</ul>
		</div>
		<div class="contenedor-titulo-banner h-full w-full flex justify-center items-center absolute top-0 left-0">
			<?php while (have_rows('banner')) :
				the_row(); ?>
				<h1>
					<?php the_sub_field('titulo'); ?>
				</h1>
			<?php endwhile; ?>
		</div>

	</section>
	<section class="bg-pink2 overflow-hidden">
		<!-- BIENVINIDA -->
		<?php if (have_rows('bienvenida')) : ?>
			<?php while (have_rows('bienvenida')) :
				the_row(); ?>
				<div class="flex flex-col grid-items-center pt-107 text-center div-bienvenida">
					<h2 class="text-coffee2">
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
		<?php if (have_rows('oasis')) : ?>
			<?php while (have_rows('oasis')) :
				the_row(); ?>
				<div class="bg-coffee rounded-t-50% md:mt-100 w-full md:h-1800 flex justify-center mt-50 h-380 div-oasis relative">
					<?php $texto_circular = get_sub_field('texto_circular'); ?>
					<?php if ($texto_circular) : ?>
						<div class="absolute top-0 left-0 flex justify-center items-center w-full h-full">
							<img id="js-logo" class=" md:w-1400 w-320 titulo-oasis" src="<?= esc_url($texto_circular['url']); ?>" alt="<?= esc_attr($texto_circular['alt']); ?>">
						</div>
					<?php endif; ?>
					<?php $imagen2 = get_sub_field('imagen'); ?>
					<?php if ($imagen2) : ?>
						<div class="absolute top-0 left-0 flex justify-center items-center w-full h-full">
							<img src="<?= esc_url($imagen2['url']); ?>" alt="<?= esc_attr($imagen2['alt']); ?>" class="rounded-50% md:w-476 md:h-476 w-175 h-175 md:hidden block " />
						</div>

					<?php endif; ?>

					<div class="flex flex-col grid-items-center md:pt-60 text-center w-auto h-auto rounded-50% md:mt-400 mt-300 relative">
						<div class="md:block hidden">
							<h3 class="mb-56 md:static absolute top--25 text-coffee2"> <?php the_sub_field('titulo'); ?>
							</h3>
						</div>
						<?php $imagen = get_sub_field('imagen'); ?>
						<?php if ($imagen) : ?>
							<img src="<?php echo esc_url($imagen['url']); ?>" alt="<?php echo esc_attr($imagen['alt']); ?>" class="rounded-50% md:w-476 md:h-476 md:static mb-48 w-175 h-175 absolute md:top--80 top--95" />
						<?php endif; ?>
						<div class="md:block hidden">
							<?php the_sub_field('texto'); ?>
							<a href="<?= home_url(); ?>/descubrir/" class="btn-pink3"><?php the_sub_field('texto_boton'); ?></a>
						</div>
					</div>

				</div>
				<div class="w-full bg-coffee md:hidden texto-oculto-oasis px-55 text-center pb-40">
					<h3 class="mb-30 px-0"> <?php the_sub_field('titulo'); ?></h3>
					<?php the_sub_field('texto'); ?>
					<a href="<?= home_url(); ?>/descubrir/" class="btn-pink3 mt-30"><?php the_sub_field('texto_boton'); ?></a>
				</div>
			<?php endwhile; ?>
		<?php endif; ?>
	</section>

	<!-- SLIDER NUEVO AMBIENTES -->
	<section class="slider-ambientes-nuevo">
		<?php if (have_rows('ambientes')) : ?>
			<?php
			while (have_rows('ambientes')) :
				the_row(); ?>
				<div class="section-home-slider bg-coffee w-full md:h-900 h-auto overflow-hidden">
					<div id="lightbox-carousel" class="tricks-slider relative">
						<?php if (have_rows('ambiente')) : ?>
							<?php while (have_rows('ambiente')) :
								the_row(); ?>
								<div class="tricks-slider_slide md:mx-20 mx-5 md:w-445 w-200 h-full absolute">
									<div class="tricks-slider_wrap md:h-710 h-300 relative flex overflow-hidden w-full justify-center">
										<?php $imagen2 = get_sub_field('imagen'); ?>
										<?php if ($imagen2) : ?>
											<img loading="lazy" src="<?php echo esc_url($imagen2['url']); ?>" alt="" class="image-10 md:w-445 w-180 md:h-750 h-300 object-cover rounded-t-250" />
											<div class="layer-opaco absolute md:h-750 h-300 md:w-445 w-180 bg-black z-800 rounded-t-250 opacity-30%"></div>
											<div class="tricks-slider_flex absolute w-full h-full text-white flex items-center z-900">
												<p class="tricks-slider_text-2 md:text-70 text-25 mx-auto">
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
				<div class="slider-texto-inf container flex md:mt-0 mt-0 md:pt-80 pt-50 md:pb-150 pb-50 md:flex-row flex-col bg-coffee md:items-end items-start sec-ambientes">
					<div class="md:w-60% w-80% pl-0 pl-30">
						<h2>
							<?php the_sub_field('texto'); ?>
						</h2>
					</div>
					<div class="flex justify-end md:items-end md:w-40% w-100% justify-center">
						<a href="<?= home_url(); ?>/descubrir/" class="btn-pink3 md:ml-120 h-auto mb-10 md:mt-0 mt-50"><?php the_sub_field('texto_boton'); ?></a>
					</div>
				</div>
			<?php endwhile; ?>
		<?php endif; ?>
	</section>
	<!-- DESCONEXION -->

	<section class="reservaciones bg-coffee2 container md:pt-200 pt-130 md:pb-400 pb-90 md:px-120 px-50 text-center text-pink2 h-auto sec-reserva ">
		<?php if (have_rows('desconexion')) : ?>
			<?php while (have_rows('desconexion')) :
				the_row(); ?>
				<h1 class="md:mb-80 mb-40 md:text-120 text-50 text-pink2">
					<?php the_sub_field('titulo'); ?>
				</h1>
				<?php the_sub_field('texto'); ?>

				<form class="disponibilidad flex md:flex-row flex-col mt-49 gap-20 flex justify-center ocultar" id="reservation">

					<input type="text" name="entry" class="arrival-time bg-transparent style-btn md:w-350 w-80% md:mx-0 mx-auto md:py-18 py-8 md:px-114 px-40 font-EBGaramond-Italic md:text-28 text-20 text-center" placeholder="<?php the_sub_field('texto_llegada'); ?>">
					<input type="text" name="output" class="go_out-time bg-transparent style-btn md:w-350 w-80% md:mx-0 mx-auto md:py-18 py-8 md:px-114 px-40 font-EBGaramond-Italic md:text-28 text-20 text-center" placeholder="<?php the_sub_field('texto_salida'); ?>">
					<input type="number" name="people" min="1" class="people bg-transparent style-btn md:w-350 w-80% md:mx-0 mx-auto md:py-18 py-8 md:px-114 px-40 font-EBGaramond-Italic md:text-28 text-20 text-center text-white" placeholder="<?php the_sub_field('texto_huespedes'); ?>">

					<button type="submit" class="btn-pink3 md:w-fit w-80% md:mx-0 mx-auto text-center md:py-20 py-8 md:px-114 px-40 font-EBGaramond-Italic md:text-28 text-20 flex justify-center">
						<?php the_sub_field('texto_disponibilidad'); ?>
						<span class="hover-back"></span>
					</button>

				</form>
			<?php endwhile; ?>
		<?php endif; ?>


	</section>

</main>
<?php
get_footer();
?>