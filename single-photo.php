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

	// Ajout d'une class CSS spécifique selon le format de la photo
	$photo_image_class = 'photo__image';

	if ( has_tag( 10, $photo_id ) ) {
		$photo_image_class .= ' photo--landscape';
	} elseif ( has_tag( 11, $photo_id ) ) {
		$photo_image_class .= ' photo--portrait';
	}

	// Navigation vers la photo précédente et suivante
	$prev_photo = get_previous_post();
	$next_photo = get_next_post();
	?>

	<article class="photo">
		<div class="photo__infos">
			<h1 class="photo__title"><?php echo esc_html( $photo_title ); ?></h1>
			<p class="photo__reference">Référence : <?php echo esc_html( $photo_reference ); ?></p>
			<p class="photo__category">Catégorie : <?php echo esc_html( $photo_categories[0]->name ); ?></p>
			<p class="photo__format">Format : <?php echo esc_html( $photo_formats[0]->name ); ?></p>
			<p class="photo__type">Type : <?php echo esc_html( $photo_type ); ?></p>
			<p class="photo__year">Année : <?php echo esc_html( $photo_year ); ?></p>
		</div>
		<img class="<?php echo esc_attr( $photo_image_class ); ?>" src="<?php echo esc_url( $photo_image ); ?>" alt="<?php echo esc_attr( $photo_title ); ?>">
	</article>

	<div class="photo-bottom">
		<div class="photo-contact">
			<p>Cette photo vous intéresse ?</p>
			<!-- À remplacer lorsque le formulaire de contact sera prêt -->
			<button class="photo-contact__link" href="#">Contactez-nous</button>
		</div>

		<nav class="photo-navigation">
			<?php if ( $prev_photo ) : ?>
				<a class="photo-navigation__arrow photo-navigation__prev" aria-label="Photo précédente" href="<?php echo esc_url( get_permalink( $prev_photo->ID ) ); ?>"><span></span></a>
			<?php endif; ?>

			<?php if ( $next_photo ) : ?>
				<a class="photo-navigation__arrow photo-navigation__next" aria-label="Photo suivante" href="<?php echo esc_url( get_permalink( $next_photo->ID ) ); ?>"><span></span></a>
			<?php endif; ?>
		</nav>
	</div>

	<div class="photo-similar">
		<h2 class="photo-similar__title">Vous aimerez aussi</h2>
		<div class="photo-similar__grid">
			<?php
			// Récupération des photos similaires (même catégorie)
			if ( !empty( $photo_categories ) ) {
				$photos = get_posts([
					'post_type' => 'photo',
					'posts_per_page' => 2,
					'post__not_in' => [ $photo_id ],
					// wp_list_pluck() est utilisé pour extraire l'ID de la catégorie de la photo actuelle
					'category__in' => wp_list_pluck( $photo_categories, 'term_id' ),
					'post_status' => 'publish',
				]);

				if ( $photos ) {
					foreach ( $photos as $photo ) {
						?>
						<div class="photo-similar__item">
							<a class="photo-similar__link" href="<?php echo esc_url( get_permalink( $photo->ID ) ); ?>">
								<?php echo get_the_post_thumbnail( $photo->ID, 'medium' ); ?>
							</a>
						</div>
						<?php
					}
				} else {
					echo '<p>Aucune photo similaire trouvée.</p>';
				}
			}
			?>
		</div>
	</div>
</main>

<?php
get_footer();
