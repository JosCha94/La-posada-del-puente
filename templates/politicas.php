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
    margin-top: 30px;
  }
  

  .contain-politicas p {
    color: #ffa187;
  }
</style>

<main>
  <section class="contain-politicas md:pt-200 pt-100 pb-100 container ">
    <h1 class="md:text-120 text-60 text-pink2">Politicas de Privacidad</h1>
    <?= $texto ?>
  </section>
</main>

<?php
get_footer();
