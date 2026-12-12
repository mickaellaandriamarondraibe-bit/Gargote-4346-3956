const formulaireListe = document.querySelector('.liste-filtres');
const recherche = formulaireListe.elements.q;
let attente;

recherche.addEventListener('input', (event) => {
    clearTimeout(attente);
    if (!event.isComposing) {
        attente = setTimeout(() => formulaireListe.requestSubmit(), 400);
    }
});

// Laisser le temps de choisir un filtre après la saisie.
recherche.addEventListener('blur', () => clearTimeout(attente));
formulaireListe.addEventListener('submit', () => clearTimeout(attente));
if (new URLSearchParams(location.search).has('q')) {
    recherche.focus({ preventScroll: true });
    recherche.setSelectionRange(recherche.value.length, recherche.value.length);
}
