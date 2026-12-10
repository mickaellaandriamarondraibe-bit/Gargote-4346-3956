(() => {
    const track = document.querySelector('#food-track');

    if (!track) {
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const scrollByCard = (direction) => {
        const card = track.querySelector('.food-card');
        if (!card) {
            return;
        }

        const gap = Number.parseFloat(window.getComputedStyle(track).columnGap) || 0;
        track.scrollBy({
            left: direction * (card.getBoundingClientRect().width + gap),
            behavior: reducedMotion ? 'auto' : 'smooth',
        });
    };

    document.querySelectorAll('[data-carousel-direction]').forEach((button) => {
        button.addEventListener('click', () => {
            scrollByCard(Number(button.dataset.carouselDirection));
        });
    });

    track.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
            event.preventDefault();
            scrollByCard(event.key === 'ArrowRight' ? 1 : -1);
        }
    });
})();
