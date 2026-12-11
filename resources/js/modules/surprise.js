import { isReducedMotion } from './ambient.js';

/**
 * Grand Anniversary Surprise Finale:
 * "There Is One More Thing" -> Fireworks, Hearts, Petals, Confetti Canvas + Reveal.
 */
export function initSurprisePage() {
    const section = document.getElementById('surprise-section');
    const canvas = document.getElementById('surprise-canvas');
    if (!section || !canvas) {
        return () => {};
    }

    const gate = document.getElementById('surprise-gate');
    const finale = document.getElementById('surprise-finale');
    const revealBtn = document.getElementById('surprise-reveal-btn');
    const moreBtn = document.getElementById('surprise-more-fireworks-btn');

    const ctx = canvas.getContext('2d');
    const reduced = isReducedMotion();

    let rafId = null;
    let burstInterval = null;
    let particles = [];

    const resize = () => {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    };
    resize();

    const palette = ['#fb7185', '#f472b6', '#c084fc', '#fde68a', '#fda4af', '#ffffff'];

    const launchFirework = (cx, cy) => {
        const count = 48;
        for (let i = 0; i < count; i++) {
            const angle = (Math.PI * 2 * i) / count + (Math.random() - 0.5) * 0.2;
            const speed = 90 + Math.random() * 210;
            const kindRoll = Math.random();
            particles.push({
                x: cx,
                y: cy,
                vx: Math.cos(angle) * speed,
                vy: Math.sin(angle) * speed,
                gravity: 135,
                size: kindRoll > 0.72 ? 8 : 4,
                kind: kindRoll > 0.75 ? 'heart' : kindRoll > 0.45 ? 'confetti' : 'spark',
                color: palette[i % palette.length],
                alpha: 1,
                decay: 0.42 + Math.random() * 0.35,
                rot: Math.random() * Math.PI * 2,
                vRot: (Math.random() - 0.5) * 6,
            });
        }
    };

    const spawnFloatingCelebration = () => {
        for (let i = 0; i < 6; i++) {
            particles.push({
                x: Math.random() * canvas.width,
                y: -15,
                vx: (Math.random() - 0.5) * 45,
                vy: 55 + Math.random() * 65,
                gravity: 0,
                size: 7 + Math.random() * 5,
                kind: Math.random() > 0.45 ? 'confetti' : 'heart',
                color: palette[Math.floor(Math.random() * palette.length)],
                alpha: 0.9,
                decay: 0.12,
                rot: Math.random() * Math.PI * 2,
                vRot: (Math.random() - 0.5) * 3,
            });
        }
    };

    let lastTs = performance.now();
    const render = (ts) => {
        const dt = Math.min(0.05, (ts - lastTs) / 1000 || 0.016);
        lastTs = ts;

        ctx.clearRect(0, 0, canvas.width, canvas.height);

        const next = [];
        for (const p of particles) {
            p.vy += p.gravity * dt;
            p.x += p.vx * dt;
            p.y += p.vy * dt;
            p.rot += p.vRot * dt;
            p.alpha -= p.decay * dt;

            if (p.alpha <= 0 || p.y > canvas.height + 40) {
                continue;
            }

            ctx.save();
            ctx.globalAlpha = Math.max(0, p.alpha);
            ctx.translate(p.x, p.y);
            ctx.rotate(p.rot);
            ctx.fillStyle = p.color;

            if (p.kind === 'heart') {
                const s = p.size;
                ctx.beginPath();
                ctx.moveTo(0, s * 0.35);
                ctx.bezierCurveTo(-s * 0.5, -s * 0.35, -s, s * 0.15, 0, s);
                ctx.bezierCurveTo(s, s * 0.15, s * 0.5, -s * 0.35, 0, s * 0.35);
                ctx.fill();
            } else if (p.kind === 'confetti') {
                ctx.fillRect(-p.size / 2, -p.size / 3, p.size, p.size * 0.65);
            } else {
                ctx.beginPath();
                ctx.arc(0, 0, p.size * 0.55, 0, Math.PI * 2);
                ctx.fill();
            }
            ctx.restore();
            next.push(p);
        }
        particles = next;

        if (particles.length > 0 || burstInterval) {
            rafId = requestAnimationFrame(render);
        } else {
            rafId = null;
        }
    };

    const startShow = () => {
        if (reduced) {
            return;
        }
        launchFirework(canvas.width * 0.3, canvas.height * 0.32);
        launchFirework(canvas.width * 0.7, canvas.height * 0.28);
        window.setTimeout(() => launchFirework(canvas.width * 0.5, canvas.height * 0.22), 360);
        spawnFloatingCelebration();

        if (!burstInterval) {
            burstInterval = window.setInterval(() => {
                if (Math.random() > 0.35) {
                    launchFirework(
                        canvas.width * (0.18 + Math.random() * 0.64),
                        canvas.height * (0.18 + Math.random() * 0.38)
                    );
                }
                spawnFloatingCelebration();
            }, 1450);
        }

        if (!rafId) {
            lastTs = performance.now();
            rafId = requestAnimationFrame(render);
        }
    };

    const onReveal = () => {
        gate?.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
        window.setTimeout(() => {
            gate?.classList.add('hidden');
            finale?.classList.remove('hidden');
            requestAnimationFrame(() => {
                finale?.classList.remove('opacity-0', 'scale-95');
            });
            startShow();
        }, reduced ? 20 : 350);
    };

    const onMore = () => {
        if (reduced) return;
        launchFirework(canvas.width * (0.25 + Math.random() * 0.5), canvas.height * (0.2 + Math.random() * 0.3));
        launchFirework(canvas.width * (0.25 + Math.random() * 0.5), canvas.height * (0.2 + Math.random() * 0.3));
        spawnFloatingCelebration();
        if (!rafId) {
            lastTs = performance.now();
            rafId = requestAnimationFrame(render);
        }
    };

    revealBtn?.addEventListener('click', onReveal);
    moreBtn?.addEventListener('click', onMore);
    window.addEventListener('resize', resize);

    return () => {
        if (rafId) cancelAnimationFrame(rafId);
        if (burstInterval) clearInterval(burstInterval);
        revealBtn?.removeEventListener('click', onReveal);
        moreBtn?.removeEventListener('click', onMore);
        window.removeEventListener('resize', resize);
    };
}
