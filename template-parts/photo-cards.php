<?php
/**
 * Le template pour l'affichage en carré des listes de photos.
 */

$photo_id = $args['photo_id'];
$photo_title = get_the_title( $photo_id );

if ( ! $photo_id ) {
    return;
}
?>

<article class="photo-card">
    <a class="photo-card__link" href="<?php echo get_permalink( $photo_id ); ?>">
        <?php echo get_the_post_thumbnail( $photo_id, 'medium', array( 'class' => 'photo-card__image', 'alt' => $photo_title ) ); ?>
    </a>
</article>
