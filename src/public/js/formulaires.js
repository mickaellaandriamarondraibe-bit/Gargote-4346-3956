// Retour visuel et protection contre le double envoi pour tous les formulaires POST.
document.addEventListener('submit', (evenement) => {
    const formulaire = evenement.target;
    if (formulaire.method !== 'post' || evenement.defaultPrevented) {
        return;
    }
    if (formulaire.dataset.envoi === 'en-cours') {
        evenement.preventDefault();
        return;
    }
    formulaire.dataset.envoi = 'en-cours';
    formulaire.setAttribute('aria-busy', 'true');
    // Désactivé après le départ de l'envoi pour que la valeur du bouton soit transmise.
    setTimeout(() => {
        formulaire.querySelectorAll('button[type=submit], button:not([type])').forEach((bouton) => {
            bouton.dataset.texte = bouton.textContent;
            bouton.disabled = true;
            bouton.textContent = 'Envoi en cours…';
        });
    });
});

// Retour arrière : le navigateur peut restaurer la page avec les boutons désactivés.
window.addEventListener('pageshow', (evenement) => {
    if (!evenement.persisted) {
        return;
    }
    document.querySelectorAll('form[data-envoi]').forEach((formulaire) => {
        delete formulaire.dataset.envoi;
        formulaire.removeAttribute('aria-busy');
        formulaire.querySelectorAll('button[disabled][data-texte]').forEach((bouton) => {
            bouton.disabled = false;
            bouton.textContent = bouton.dataset.texte;
        });
    });
});
