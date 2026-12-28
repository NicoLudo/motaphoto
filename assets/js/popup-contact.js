document.querySelectorAll('.photo-contact__link, #menu-item-71').forEach(button => {
    const contactPopup = document.getElementById('contact');

    // Récupère la référence de la photo à partir de l'attribut data-reference du bouton
    const reference = button.getAttribute('data-reference');
    const referenceInput = contactPopup.querySelector('input[name="ref-photo"]');
    
    // Afficher la popup lorsque le bouton est cliqué
    button.addEventListener('click', (event) => {
        event.preventDefault();
        if (contactPopup) {
            contactPopup.showModal();

            // Rempli le champ référence du formulaire
            if (referenceInput) {
                referenceInput.value = reference;
            }
        }
    });

    // Fermer la popup lorsque l'utilisateur clique en dehors de celle-ci
    if (contactPopup) {
        contactPopup.addEventListener('click', (event) => {
            if (event.target === contactPopup) {
                contactPopup.close();
            }
        });
    }
});
