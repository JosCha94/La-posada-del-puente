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
	<!-- BANNER -->
	<section class="relative vh-full sec-banner-home text-pink2">
		<?php if (have_rows('banner')) : ?>
			<?php while (have_rows('banner')) : the_row(); ?>
				<?php $imagen1 = get_sub_field('imagen1'); ?>
				<?php if ($imagen1) : ?>
					<img class="absolute left-220 top--26 w-425 h-490 rounded-t-220" src="<?php echo esc_url($imagen1['url']); ?>" alt="<?php echo esc_attr($imagen1['alt']); ?>" />
				<?php endif; ?>
				<?php $imagen2 = get_sub_field('imagen2'); ?>
				<?php if ($imagen2) : ?>
					<img class="absolute left-1220 top-253 w-425 h-490 rounded-t-220" src="<?php echo esc_url($imagen2['url']); ?>" alt="<?php echo esc_attr($imagen2['alt']); ?>" />
				<?php endif; ?>
				<?php $imagen3 = get_sub_field('imagen3'); ?>
				<?php if ($imagen3) : ?>
					<img class="absolute left-330 top-696 w-425 h-490 rounded-t-220 index-1" src="<?php echo esc_url($imagen3['url']); ?>" alt="<?php echo esc_attr($imagen3['alt']); ?>" />
				<?php endif; ?>
				<h1><?php the_sub_field('titulo'); ?></h1>
			<?php endwhile; ?>
		<?php endif; ?>
	</section>
	<section class="bg-pink2">
		<!-- BIENVINIDA -->
		<?php if (have_rows('bienvenida')) : ?>
			<?php while (have_rows('bienvenida')) : the_row(); ?>
				<div class="flex flex-col grid-items-center pt-107 text-center div-bienvenida">
					<h2><?php the_sub_field('titulo'); ?></h2>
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
		<div class="bg-coffee rounded-t-50% mt-100 w-full h-1920 flex justify-center div-oasis">
			<?php if (have_rows('bienvenida_copiar')) : ?>
				<?php while (have_rows('bienvenida_copiar')) : the_row(); ?>

					<!-- 		<?php the_sub_field('titulo'); ?>		 -->
					<h2 class="absolute text-white text-140" id="circulo"><?php the_sub_field('titulo'); ?></h2>

					<div class="flex flex-col grid-items-center pt-107 text-center w-900 h-900 rounded-50% mt-400">
						<?php $imagen = get_sub_field('imagen'); ?>
						<?php if ($imagen) : ?>
							<img src="<?php echo esc_url($imagen['url']); ?>" alt="<?php echo esc_attr($imagen['alt']); ?>" class="rounded-50% w-324 h-340 mb-48" />
						<?php endif; ?>
						<?php the_sub_field('texto'); ?>
						<a href="<?php the_sub_field('link_boton'); ?>" class="btn-pink3"><?php the_sub_field('texto_boton'); ?></a>

					</div>
				<?php endwhile; ?>
			<?php endif; ?>
		</div>
	</section>
	<script>
		circulo = document.getElementById("circulo");
		carray = circulo.textContent.split('')
		circulo.textContent = ''

		for (var i = 0; i < carray.length; i++) {
			circulo.innerHTML += '<span style="transform: rotate(' + ((i + 1) * 7) + 'deg)">' + carray[i] + '</span>'
		}
	</script>
	<!-- AMBIENTES -->
	<section class="bg-coffee sec-ambientes">
		<?php if (have_rows('ambientes')) : ?>
			<?php
			$mt = 20;
			while (have_rows('ambientes')) : the_row(); ?>
			<p class="mt-20 mt-50 mt-80 mt-110" style="display:none;"></p>
				<div class="flex justify-end gap-40 div-ambienete ">
					<?php if (have_rows('ambiente')) : ?>
						<?php while (have_rows('ambiente')) : the_row(); ?>
							
							<?php $imagen = get_sub_field('imagen'); ?>
							
								<?php if ($imagen) : ?>
									<div class="w-425 h-490 rounded-t-220 div-ambiente mt-<?php echo $mt?>" style="background: url(<?php echo esc_url($imagen['url']); ?>)">
									<h3><?php the_sub_field('titulo'); ?></h3>
									<!-- <img src="<?php echo esc_url($imagen['url']); ?>" alt="<?php echo esc_attr($imagen['alt']); ?>" class="w-425 h-490 rounded-t-220" /> -->
									</div>
								<?php endif; ?>
							
							<?php $mt = $mt + 30 ?>
						<?php endwhile; ?>
					<?php else : ?>
						<?php // No rows found style="background: url(<?php echo esc_url($imagen['url'])
						?>
					<?php endif; ?>
				</div>
				<div class="container flex mt-80 pb-80">
					<div class="w-60%">
						<h2><?php the_sub_field('texto'); ?></h2>
					</div>
					<div class="flex justify-end items-end w-40%">
						<a href="<?php the_sub_field('link_boton'); ?>" class="btn-pink3 ml-120 h-40 text-22"><?php the_sub_field('texto_boton'); ?></a>
					</div>
				</div>
			<?php endwhile; ?>
		<?php endif; ?>
	</section>
	<!-- DESCONEXION -->
	<section class="bg-brown2 container pt-229 pb-209 text-center text-pink2 sec-desconexion">
		<?php if (have_rows('desconexion')) : ?>
			<?php while (have_rows('desconexion')) : the_row(); ?>
				<h2><?php the_sub_field('titulo'); ?></h2>
				<?php the_sub_field('texto'); ?>
			<?php endwhile; ?>
		<?php endif; ?>
		<div class="flex mt-49 gap-20 flex justify-center">
			<a href="#" class="btn-pink3 py-24 px-84 font-EBGaramond text-40 ">Llegada</a>
			<a href="#" class="btn-pink3 py-24 px-84 font-EBGaramond text-40 ">salida</a>
			<a href="#" class="btn-pink3 py-24 px-84 font-EBGaramond text-40 ">Huéspedes</a>
			<a href="#" class="btn-pink3 py-24 px-84 font-EBGaramond text-40 ">Ver Disponibilidad</a>
		</div>
	</section>
</main>

<?php
get_footer();
