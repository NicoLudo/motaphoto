<?php
/**
 * Le template des autres pages du site.
 */

get_header();
?>

<main class="site-main page">
	<h1><?php the_title(); ?></h1>
	<p><?php the_content(); ?></p>
</main>

<?php
get_footer();
