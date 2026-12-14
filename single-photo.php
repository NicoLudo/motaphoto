<?php
/**
 * Le template pour les photos individuelles.
 */

get_header();
?>

<main class="site-main single-photo">
	<!-- Récupération des informations des photos -->
	<?php 
	$photo_id = get_the_ID();

	$photo_image = get_the_post_thumbnail_url( $photo_id, 'full', array( 'class' => 'photo__image' ) );
	$photo_title = get_the_title( $photo_id );
	$photo_year = get_the_date( 'Y', $photo_id );
	$photo_categories = wp_get_post_terms( $photo_id, 'category' );
	$photo_formats = wp_get_post_terms( $photo_id, 'post_tag' );

	// Infos via ACF
	$photo_reference = (string) get_field( 'reference', $photo_id );
	$photo_type = get_field( 'type', $photo_id );
	?>

	<article class="photo">
		<div class="photo__infos">
			<h1 class="photo__title"><?php echo esc_html( $photo_title ); ?></h1>
			<p class="photo__reference">Référence : <?php echo esc_html( $photo_reference ); ?></p>
			<p class="photo__categorie">Catégorie : <?php echo esc_html( $photo_categories[0]->name ); ?></p>
			<p class="photo__format">Format : <?php echo esc_html( $photo_formats[0]->name ); ?></p>
			<p class="photo__type">Type : <?php echo esc_html( $photo_type ); ?></p>
			<p class="photo__year">Année : <?php echo esc_html( $photo_year ); ?></p>
		</div>
		<img class="photo__image" src="<?php echo esc_url( $photo_image ); ?>" alt="<?php echo esc_attr( $photo_title ); ?>">
	</article>
</main>

<?php
get_footer();
