<?php

get_header();

?>
<main class="w-100%">
    <section class="container flex items-center justify-center flex-col pag-404">
        <h1>404</h1>
        <p>Página no encontrada</p>
        <a href="<?= home_url(); ?>">Regresar al home</a>
    </section>
</main>

<?php
get_footer();
