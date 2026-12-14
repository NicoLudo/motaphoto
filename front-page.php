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

    <section class="photos">
        <?php 
        // Code pour afficher les photos

        $photos = get_posts(array(
            'post_type' => 'photo',
            'posts_per_page' => 8,
        ));

        if ($photos) {
            foreach ($photos as $photo) {
                ?>
                <div class="photo">
                    <a class="photo__link" href="<?php echo get_permalink($photo->ID); ?>">
                        <?php echo get_the_post_thumbnail($photo->ID, 'medium'); ?>
                    </a>
                </div>
                <?php
            }
        } else {
            echo '<p>Aucune photo trouvée.</p>';
        }
        ?>
    </section>
</main>

<?php
get_footer();
