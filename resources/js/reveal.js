/**
 * Apparitions au défilement (fondu + léger glissement), sans librairie.
 *
 *  data-reveal            : l'élément apparaît quand il entre à l'écran.
 *                           Valeur facultative : "up" (défaut), "left", "right", "zoom", "fade".
 *  data-reveal-stagger    : sur un conteneur, ses enfants directs apparaissent l'un après l'autre.
 *  data-count             : sur un chiffre ("12", "3 ans"…), compte jusqu'à la valeur à l'apparition.
 *
 * Le contenu reste visible si JavaScript est désactivé, et rien ne bouge si le visiteur
 * a demandé à réduire les animations (réglage du système).
 */
const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function countUp(el) {
    const match = (el.textContent || '').trim().match(/^(\d+)(.*)$/s);
    if (!match) return;
    const target = parseInt(match[1], 10);
    const suffix = match[2];
    if (target < 2) return;
    const duration = 1200;
    const start = performance.now();
    const tick = (now) => {
        const p = Math.min(1, (now - start) / duration);
        const eased = 1 - Math.pow(1 - p, 3);
        el.textContent = Math.round(target * eased) + suffix;
        if (p < 1) requestAnimationFrame(tick);
    };
    el.textContent = '0' + suffix;
    requestAnimationFrame(tick);
}

export default function initReveal() {
    const root = document.documentElement;
    window.__revealReady = true;

    // Les enfants d'un conteneur « stagger » deviennent des éléments à révéler, avec un délai croissant.
    document.querySelectorAll('[data-reveal-stagger]').forEach((group) => {
        const step = parseInt(group.dataset.revealStagger, 10) || 90;
        [...group.children].forEach((child, i) => {
            if (!child.hasAttribute('data-reveal')) child.setAttribute('data-reveal', group.dataset.revealStaggerType || 'up');
            child.style.setProperty('--reveal-delay', `${Math.min(i, 8) * step}ms`);
        });
    });

    const items = document.querySelectorAll('[data-reveal]');
    if (reduced || !('IntersectionObserver' in window)) {
        root.classList.remove('js-reveal');
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            el.classList.add('is-visible');
            // Animation terminée : on rend la main aux styles d'origine (effets au survol des cartes, etc.).
            const delay = parseInt(getComputedStyle(el).getPropertyValue('--reveal-delay'), 10) || 0;
            setTimeout(() => {
                el.removeAttribute('data-reveal');
                el.classList.remove('is-visible');
                el.style.removeProperty('--reveal-delay');
            }, delay + 1000);
            el.querySelectorAll('[data-count]').forEach(countUp);
            if (el.hasAttribute('data-count')) countUp(el);
            observer.unobserve(el);
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });

    items.forEach((el) => observer.observe(el));
}
