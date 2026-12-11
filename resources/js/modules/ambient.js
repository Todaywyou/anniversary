/**
 * Ambient romantic layer: twinkling stars, falling petals, and floating hearts.
 * Automatically scales back or disables motion if prefers-reduced-motion is enabled.
 */
export function isReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

export function initAmbientEffects() {
    const starsRoot = document.getElementById('ambient-stars');
    const petalsRoot = document.getElementById('ambient-petals');
    const heartsRoot = document.getElementById('ambient-hearts');

    if (!starsRoot || !petalsRoot || !heartsRoot) {
        return;
    }

    const reduced = isReducedMotion();
    const isMobile = window.innerWidth < 640;

    // Gentle twinkling background stars
    starsRoot.innerHTML = '';
    const starCount = reduced ? 12 : isMobile ? 22 : 38;
    for (let i = 0; i < starCount; i++) {
        const star = document.createElement('span');
        star.className = 'ambient-star';
        const size = (Math.random() * 2.5 + 1.5).toFixed(1);
        star.style.width = `${size}px`;
        star.style.height = `${size}px`;
        star.style.left = `${(Math.random() * 100).toFixed(2)}%`;
        star.style.top = `${(Math.random() * 100).toFixed(2)}%`;
        star.style.setProperty('--twinkle-dur', `${(Math.random() * 3 + 2.5).toFixed(1)}s`);
        star.style.setProperty('--twinkle-delay', `${(Math.random() * 4).toFixed(1)}s`);
        starsRoot.appendChild(star);
    }

    if (reduced) {
        petalsRoot.innerHTML = '';
        heartsRoot.innerHTML = '';
        return;
    }

    // Falling flower petals
    petalsRoot.innerHTML = '';
    const petalCount = isMobile ? 8 : 14;
    for (let i = 0; i < petalCount; i++) {
        const petal = document.createElement('span');
        petal.className = 'ambient-petal';
        const size = (Math.random() * 7 + 7).toFixed(1);
        petal.style.width = `${size}px`;
        petal.style.height = `${(size * 0.68).toFixed(1)}px`;
        petal.style.left = `${(Math.random() * 100).toFixed(2)}%`;
        petal.style.setProperty('--fall-dur', `${(Math.random() * 8 + 11).toFixed(1)}s`);
        petal.style.setProperty('--fall-delay', `${(-Math.random() * 14).toFixed(1)}s`);
        petal.style.setProperty('--drift-x', `${((Math.random() - 0.5) * 140).toFixed(0)}px`);
        petalsRoot.appendChild(petal);
    }

    // Subtle rising hearts
    heartsRoot.innerHTML = '';
    const heartCount = isMobile ? 5 : 9;
    for (let i = 0; i < heartCount; i++) {
        const heart = document.createElement('span');
        heart.className = 'ambient-float-heart';
        heart.textContent = '♥';
        heart.style.fontSize = `${(Math.random() * 10 + 12).toFixed(0)}px`;
        heart.style.left = `${(Math.random() * 100).toFixed(2)}%`;
        heart.style.setProperty('--float-dur', `${(Math.random() * 8 + 13).toFixed(1)}s`);
        heart.style.setProperty('--float-delay', `${(-Math.random() * 15).toFixed(1)}s`);
        heart.style.setProperty('--drift-x', `${((Math.random() - 0.5) * 90).toFixed(0)}px`);
        heartsRoot.appendChild(heart);
    }
}
