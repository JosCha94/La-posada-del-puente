<?php

$texto = get_field("text");
?>

<?php
//Template name: Politicas de Privacidad
get_header();

?>

<style>
  
  /* LOS ESTILOS DE POLITICAS DE PRIVACIDAD SE PONDRA EN FOOTER.SCSS */
</style>

<main>
  <section class="contain-politicas md:pt-250 pt-100 pb-100 container md:px-300 px-50 sec-politicas">
    <h1 class="md:text-120 text-40 md:pb-100 pb-40 text-pink2 text-center ">Politicas <em class="font-EBGaramond-Italic md:text-130 text-51">de Privacidad</em></h1>
    <?= $texto ?>
  </section>
</main>

<?php
get_footer();
