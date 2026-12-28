<?php
/**
 * Le template pour la popup de contact.
 */
?>

<dialog id="contact" class="popup-contact">
    <h2 class="popup-contact__title">Contactez-nous</h2>
    
    <shortcode class="popup-contact__form">
        <?php echo do_shortcode('[contact-form-7 id="41" title="Formulaire de contact"]'); ?>
    </shortcode>
</dialog>
