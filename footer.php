<?php
$logo = get_site_logo(["class" => "site-logo w-full w-122 md:w-289", "alt" => get_bloginfo('name')]);
?>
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
</footer>

<?php
wp_footer();
?>

</body>