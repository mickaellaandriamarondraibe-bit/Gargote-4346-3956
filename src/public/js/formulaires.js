// Envoi des formulaires POST : retour visuel, protection contre le double envoi
// et message clair si le réseau ne répond pas.

// Remet le formulaire dans son état normal (boutons actifs, texte d'origine).
function reactiver(formulaire) {
    delete formulaire.dataset.envoi;
    formulaire.removeAttribute('aria-busy');
    formulaire.querySelectorAll('button[disabled][data-texte]').forEach((bouton) => {
        bouton.disabled = false;
        bouton.textContent = bouton.dataset.texte;
    });
}

// Affiche (ou remplace) le message d'erreur réseau juste au-dessus du formulaire.
function afficherErreurReseau(formulaire) {
    let message = formulaire.previousElementSibling;
    if (!message || !message.classList.contains('erreur-reseau')) {
        message = document.createElement('div');
        message.className = 'erreur-reseau';
        message.setAttribute('role', 'alert');
        formulaire.before(message);
    }
    message.innerHTML = '<strong>⚠ Envoi impossible : pas de connexion au serveur.</strong> '
        + 'Vérifiez votre réseau, vos saisies sont conservées. '
        + '<button type="button" class="back-link">Réessayer</button>';
    // Réessayer : renvoie le même formulaire, avec le même bouton qu'au premier essai.
    message.querySelector('button').addEventListener('click', () => {
        formulaire.requestSubmit(formulaire.boutonEnvoi || null);
    });
}

async function envoyer(formulaire, donnees) {
    try {
        const reponse = await fetch(formulaire.action, { method: 'POST', body: donnees });
        const html = await reponse.text();
        // Cas normal : le serveur a redirigé vers la fiche ou la liste,
        // l'adresse affichée devient celle de la page reçue.
        if (reponse.redirected) {
            history.replaceState(null, '', reponse.url);
        }
        // On affiche la page renvoyée par le serveur (fiche, liste ou formulaire avec erreurs).
        document.open();
        document.write(html);
        document.close();
    } catch (erreur) {
        // fetch échoue seulement quand le serveur est injoignable (réseau coupé).
        // La page n'a pas changé : les champs gardent la saisie, on réactive les boutons.
        reactiver(formulaire);
        afficherErreurReseau(formulaire);
    }
}

document.addEventListener('submit', (evenement) => {
    const formulaire = evenement.target;
    if (formulaire.method !== 'post' || evenement.defaultPrevented) {
        return;
    }
    evenement.preventDefault();
    if (formulaire.dataset.envoi === 'en-cours') {
        return;
    }
    // Un nouvel envoi commence : on retire l'ancien message d'erreur réseau.
    if (formulaire.previousElementSibling?.classList.contains('erreur-reseau')) {
        formulaire.previousElementSibling.remove();
    }
    formulaire.boutonEnvoi = evenement.submitter;
    // Données lues avant de désactiver les boutons : la valeur du bouton cliqué est gardée.
    const donnees = new FormData(formulaire, evenement.submitter);
    formulaire.dataset.envoi = 'en-cours';
    formulaire.setAttribute('aria-busy', 'true');
    formulaire.querySelectorAll('button[type=submit], button:not([type])').forEach((bouton) => {
        bouton.dataset.texte = bouton.textContent;
        bouton.disabled = true;
        bouton.textContent = 'Envoi en cours…';
    });
    envoyer(formulaire, donnees);
});

// Retour arrière : le navigateur peut restaurer la page avec les boutons désactivés.
window.addEventListener('pageshow', (evenement) => {
    if (evenement.persisted) {
        document.querySelectorAll('form[data-envoi]').forEach(reactiver);
    }
});

// Détection de l'état en ligne ou hors ligne : un bandeau prévient l'utilisateur.
function afficherEtatReseau() {
    let bandeau = document.getElementById('etat-reseau');
    if (!bandeau) {
        bandeau = document.createElement('div');
        bandeau.id = 'etat-reseau';
        bandeau.setAttribute('role', 'status');
        document.body.prepend(bandeau);
    }
    clearTimeout(bandeau.minuteur);
    if (navigator.onLine) {
        bandeau.className = 'etat-reseau en-ligne';
        bandeau.textContent = '✓ Connexion rétablie.';
        bandeau.minuteur = setTimeout(() => bandeau.remove(), 3000);
    } else {
        bandeau.className = 'etat-reseau hors-ligne';
        bandeau.textContent = '⚠ Vous êtes hors ligne : les envois échoueront tant que le réseau n’est pas revenu.';
    }
}
window.addEventListener('offline', afficherEtatReseau);
window.addEventListener('online', afficherEtatReseau);
if (!navigator.onLine) {
    afficherEtatReseau();
}
