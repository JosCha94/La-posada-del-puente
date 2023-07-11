<?php
//Template name: Home

get_header();

?>

<main>
    
<?php if ( have_rows( 'banner' ) ) : ?>
	<?php while ( have_rows( 'banner' ) ) : the_row(); ?>
		<?php $imagen1 = get_sub_field( 'imagen1' ); ?>
		<?php if ( $imagen1 ) : ?>
			<img src="<?php echo esc_url( $imagen1['url'] ); ?>" alt="<?php echo esc_attr( $imagen1['alt'] ); ?>" />
		<?php endif; ?>
		<?php $imagen2 = get_sub_field( 'imagen2' ); ?>
		<?php if ( $imagen2 ) : ?>
			<img src="<?php echo esc_url( $imagen2['url'] ); ?>" alt="<?php echo esc_attr( $imagen2['alt'] ); ?>" />
		<?php endif; ?>
		<?php $imagen3 = get_sub_field( 'imagen3' ); ?>
		<?php if ( $imagen3 ) : ?>
			<img src="<?php echo esc_url( $imagen3['url'] ); ?>" alt="<?php echo esc_attr( $imagen3['alt'] ); ?>" />
		<?php endif; ?>
		<?php the_sub_field( 'titulo' ); ?>
	<?php endwhile; ?>
<?php endif; ?>



<?php if ( have_rows( 'bienvenida' ) ) : ?>
	<?php while ( have_rows( 'bienvenida' ) ) : the_row(); ?>
		<?php the_sub_field( 'titulo' ); ?>
		<?php $imagen = get_sub_field( 'imagen' ); ?>
		<?php if ( $imagen ) : ?>
			<img src="<?php echo esc_url( $imagen['url'] ); ?>" alt="<?php echo esc_attr( $imagen['alt'] ); ?>" />
		<?php endif; ?>
		<?php the_sub_field( 'texto' ); ?>
		<?php the_sub_field( 'link_boton' ); ?>
		<?php the_sub_field( 'texto_boton' ); ?>
	<?php endwhile; ?>
<?php endif; ?>



<?php if ( have_rows( 'bienvenida_copiar' ) ) : ?>
	<?php while ( have_rows( 'bienvenida_copiar' ) ) : the_row(); ?>
		<?php the_sub_field( 'titulo' ); ?>
		<?php $imagen = get_sub_field( 'imagen' ); ?>
		<?php if ( $imagen ) : ?>
			<img src="<?php echo esc_url( $imagen['url'] ); ?>" alt="<?php echo esc_attr( $imagen['alt'] ); ?>" />
		<?php endif; ?>
		<?php the_sub_field( 'texto' ); ?>
		<?php the_sub_field( 'link_boton' ); ?>
		<?php the_sub_field( 'texto_boton' ); ?>
	<?php endwhile; ?>
<?php endif; ?>




<?php if ( have_rows( 'ambientes' ) ) : ?>
	<?php while ( have_rows( 'ambientes' ) ) : the_row(); ?>
		<?php if ( have_rows( 'ambientes' ) ) : ?>
			<?php while ( have_rows( 'ambientes' ) ) : the_row(); ?>
				<?php the_sub_field( 'titulo' ); ?>
				<?php $imagen = get_sub_field( 'imagen' ); ?>
				<?php if ( $imagen ) : ?>
					<img src="<?php echo esc_url( $imagen['url'] ); ?>" alt="<?php echo esc_attr( $imagen['alt'] ); ?>" />
				<?php endif; ?>
			<?php endwhile; ?>
		<?php else : ?>
			<?php // No rows found ?>
		<?php endif; ?>
		<?php the_sub_field( 'texto' ); ?>
		<?php the_sub_field( 'link_boton' ); ?>
		<?php the_sub_field( 'texto_boton' ); ?>
	<?php endwhile; ?>
<?php endif; ?>




<?php if ( have_rows( 'ambientes' ) ) : ?>
	<?php while ( have_rows( 'ambientes' ) ) : the_row(); ?>
		<?php if ( have_rows( 'ambientes' ) ) : ?>
			<?php while ( have_rows( 'ambientes' ) ) : the_row(); ?>
				<?php the_sub_field( 'titulo' ); ?>
				<?php $imagen = get_sub_field( 'imagen' ); ?>
				<?php if ( $imagen ) : ?>
					<img src="<?php echo esc_url( $imagen['url'] ); ?>" alt="<?php echo esc_attr( $imagen['alt'] ); ?>" />
				<?php endif; ?>
			<?php endwhile; ?>
		<?php else : ?>
			<?php // No rows found ?>
		<?php endif; ?>
		<?php the_sub_field( 'texto' ); ?>
		<?php the_sub_field( 'link_boton' ); ?>
		<?php the_sub_field( 'texto_boton' ); ?>
	<?php endwhile; ?>
<?php endif; ?>

</main>

<?php
get_footer();
