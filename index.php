<?php
// Globalement la page 404
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main class="site-main">
    <h1>Page introuvable</h1>
    <p><a href="/">Retour à laccueil</a></p>
</main>

<?php get_footer();
