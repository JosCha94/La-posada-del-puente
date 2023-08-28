<?php

$texto = get_field("text");
?>

<?php
//Template name: Politicas de Privacidad
get_header();

?>

<style>
  .contain-politicas h2 {
    color: #ffa187;
  }

  .contain-politicas p {
    color: #ffa187;
  }
</style>

<main>
  <section class="contain-politicas ">
    <h1 class="text-120 text-pink2">Politicas de Privacidad</h1>
    <?= $texto ?>
  </section>
</main>

<?php
get_footer();
