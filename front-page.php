<?php
/**
 * Le template pour l'accueil.
 */

get_header();
?>

<main class="site-main front-page">
	<section class="hero">
		<h1>Photographe Event</h1>
	</section>

    <section class="photos photo-cards-grid">
        <?php 
        // Code pour afficher les photos en utilisant le template photo-cards.php

        $photos = new WP_Query(
            array(
                'post_type' => 'photo',
                'posts_per_page' => 8,
            )
        );

        if ( $photos->have_posts() ) {
            while ( $photos->have_posts() ) {
                $photos->the_post();
                get_template_part( 'template-parts/photo-cards', null, array( 'photo_id' => get_the_ID() ) );
            }
        } else {
            echo '<p>Aucune photo trouvée.</p>';
        }
        ?>
    </section>
</main>

<?php
get_footer();
