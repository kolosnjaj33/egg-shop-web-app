

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('cartPage', (lines, currency) => ({
    lines,
    currency,
    money(amount) {
        const safe = Number.isFinite(amount) ? Math.round(amount) : 0;

        return safe.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ' ' + this.currency;
    },
    quantity(line) {
        const qty = Number(line.quantity);

        if (! Number.isFinite(qty)) {
            return 1;
        }

        return Math.min(20, Math.max(1, Math.round(qty)));
    },
    lineTotal(line) {
        return line.unitPrice * this.quantity(line);
    },
    grandTotal() {
        return this.lines.reduce((sum, line) => sum + this.lineTotal(line), 0);
    },
}));

Alpine.start();

const revealCards = document.querySelectorAll('.reveal-card');
const motionOk = ! window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (motionOk) {
    document.documentElement.classList.add('reveal-ready');
}

if (! revealCards.length || ! motionOk) {
    revealCards.forEach((card) => card.classList.add('is-in'));
} else {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (! entry.isIntersecting) {
                return;
            }

            entry.target.classList.add('is-in');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.18, rootMargin: '0px 0px -8% 0px' });

    revealCards.forEach((card) => observer.observe(card));
}
