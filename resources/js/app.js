

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const attachRipple = (event) => {
    const trigger = event.target.closest('.btn, [data-ripple]');

    if (!trigger || trigger.disabled) {
        return;
    }

    const rect = trigger.getBoundingClientRect();
    const ripple = document.createElement('span');

    ripple.className = 'ripple-dot';
    ripple.style.left = `${event.clientX - rect.left}px`;
    ripple.style.top = `${event.clientY - rect.top}px`;

    trigger.appendChild(ripple);

    window.setTimeout(() => ripple.remove(), 700);
};

const attachTiltCards = () => {
    document.querySelectorAll('[data-tilt]:not([data-tilt-ready])').forEach((card) => {
        card.setAttribute('data-tilt-ready', 'true');

        card.addEventListener('pointermove', (event) => {
            const rect = card.getBoundingClientRect();
            const x = (event.clientX - rect.left) / rect.width - 0.5;
            const y = (event.clientY - rect.top) / rect.height - 0.5;

            card.style.transform = `perspective(900px) rotateX(${y * -4}deg) rotateY(${x * 4}deg) translateY(-6px)`;
        });

        card.addEventListener('pointerleave', () => {
            card.style.transform = '';
        });
    });
};

document.addEventListener('click', attachRipple);
document.addEventListener('DOMContentLoaded', attachTiltCards);
