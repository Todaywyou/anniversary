import gsap from 'gsap';
import { isReducedMotion } from './ambient.js';

/**
 * Welcome Screen centerpiece animation:
 * Dreamy starfield + two distant characters walking toward each other,
 * noticing each other, holding hands, and blooming hearts, petals, and light particles.
 */
export function initWelcomeScene() {
    const scene = document.getElementById('welcome-scene');
    if (!scene) {
        return () => {};
    }

    const starfield = document.getElementById('welcome-starfield');
    if (starfield) {
        starfield.innerHTML = '';
        const count = window.innerWidth < 640 ? 45 : 85;
        for (let i = 0; i < count; i++) {
            const dot = document.createElement('span');
            dot.className = 'ambient-star';
            const size = (Math.random() * 2.5 + 1).toFixed(1);
            dot.style.width = `${size}px`;
            dot.style.height = `${size}px`;
            dot.style.left = `${(Math.random() * 100).toFixed(2)}%`;
            dot.style.top = `${(Math.random() * 78).toFixed(2)}%`;
            dot.style.setProperty('--twinkle-dur', `${(Math.random() * 3.5 + 2).toFixed(1)}s`);
            dot.style.setProperty('--twinkle-delay', `${(Math.random() * 4).toFixed(1)}s`);
            starfield.appendChild(dot);
        }
    }

    const stage = scene.querySelector('[data-couple-stage="welcome"]');
    if (!stage) {
        return () => {};
    }

    const leftChar = stage.querySelector('[data-char="left"]');
    const rightChar = stage.querySelector('[data-char="right"]');
    const coreHeart = stage.querySelector('.meeting-core-heart');
    const halo = stage.querySelector('.meeting-halo');
    const burstLayer = stage.querySelector('.meeting-burst-particles');
    const replayBtn = document.getElementById('replay-meeting-btn');
    const fadeItems = scene.querySelectorAll('.welcome-fade-item');

    const reduced = isReducedMotion();
    let masterTl = null;
    let ambientFloatTween = null;

    const getSpreadDistance = () => {
        const w = stage.clientWidth || 640;
        return Math.min(240, Math.max(92, w * 0.31));
    };

    const spawnBloomParticles = () => {
        if (!burstLayer) {
            return;
        }
        burstLayer.innerHTML = '';

        const total = 24;
        for (let i = 0; i < total; i++) {
            const p = document.createElement('span');
            const isHeart = i % 3 === 0;
            const isPetal = i % 3 === 1;

            p.style.position = 'absolute';
            p.style.left = '50%';
            p.style.top = '50%';
            p.style.pointerEvents = 'none';

            if (isHeart) {
                p.textContent = '♥';
                p.style.color = i % 2 === 0 ? '#fb7185' : '#f472b6';
                p.style.fontSize = `${11 + (i % 4) * 3}px`;
            } else if (isPetal) {
                p.style.width = '10px';
                p.style.height = '7px';
                p.style.borderRadius = '75% 15% 75% 15%';
                p.style.background = 'linear-gradient(135deg, #ffd6e6, #f48fb1)';
            } else {
                p.style.width = '6px';
                p.style.height = '6px';
                p.style.borderRadius = '9999px';
                p.style.background = '#ffe5b4';
                p.style.boxShadow = '0 0 8px rgba(255, 229, 180, 0.9)';
            }

            burstLayer.appendChild(p);

            const angle = (Math.PI * 2 * i) / total + (Math.random() - 0.5) * 0.35;
            const dist = 58 + Math.random() * 95;
            const tx = Math.cos(angle) * dist;
            const ty = Math.sin(angle) * dist - 22;

            gsap.fromTo(
                p,
                { x: 0, y: 0, scale: 0, opacity: 1, rotation: 0 },
                {
                    x: tx,
                    y: ty,
                    scale: 1,
                    opacity: 0,
                    rotation: (Math.random() - 0.5) * 260,
                    duration: 1.8 + Math.random() * 0.9,
                    ease: 'power2.out',
                }
            );
        }
    };

    const runAnimation = () => {
        if (masterTl) {
            masterTl.kill();
        }
        if (ambientFloatTween) {
            ambientFloatTween.kill();
        }

        const spread = getSpreadDistance();
        const meetGap = window.innerWidth < 640 ? 28 : 34;

        const leftLegF = leftChar.querySelector('.char-leg-front');
        const leftLegB = leftChar.querySelector('.char-leg-back');
        const leftArmF = leftChar.querySelector('.char-arm-front');
        const leftArmB = leftChar.querySelector('.char-arm-back');
        const leftSpark = leftChar.querySelector('.char-notice-spark');
        const leftBlush = leftChar.querySelector('.char-blush');

        const rightLegF = rightChar.querySelector('.char-leg-front');
        const rightLegB = rightChar.querySelector('.char-leg-back');
        const rightArmF = rightChar.querySelector('.char-arm-front');
        const rightArmB = rightChar.querySelector('.char-arm-back');
        const rightSpark = rightChar.querySelector('.char-notice-spark');
        const rightBlush = rightChar.querySelector('.char-blush');

        if (reduced) {
            gsap.set(fadeItems, { opacity: 1, y: 0 });
            gsap.set(leftChar, { x: -meetGap, y: 0 });
            gsap.set(rightChar, { x: meetGap, y: 0 });
            gsap.set(coreHeart, { opacity: 1, scale: 1 });
            gsap.set(halo, { opacity: 0.7, scale: 1 });
            return;
        }

        // Reset initial distant state
        gsap.set(leftChar, { x: -spread, y: 0, opacity: 1 });
        gsap.set(rightChar, { x: spread, y: 0, opacity: 1 });
        gsap.set([leftLegF, leftLegB, leftArmF, leftArmB, rightLegF, rightLegB, rightArmF, rightArmB], { rotation: 0 });
        gsap.set([leftSpark, rightSpark], { opacity: 0, y: 6, scale: 0.5 });
        gsap.set(coreHeart, { opacity: 0, scale: 0, y: 12 });
        gsap.set(halo, { opacity: 0, scale: 0.4 });

        masterTl = gsap.timeline();

        // Fade in quote & intro smoothly
        masterTl.fromTo(
            fadeItems,
            { opacity: 0, y: 16 },
            { opacity: 1, y: 0, duration: 0.9, stagger: 0.14, ease: 'power2.out' },
            0
        );

        // Phase 1: Walking gently toward each other
        const walkDuration = 2.6;
        masterTl.to(leftChar, { x: -meetGap * 2.1, duration: walkDuration, ease: 'power1.inOut' }, 0.3);
        masterTl.to(rightChar, { x: meetGap * 2.1, duration: walkDuration, ease: 'power1.inOut' }, 0.3);

        // Synchronized step cycles
        const stepCount = 6;
        const stepDur = walkDuration / stepCount;
        for (let s = 0; s < stepCount; s++) {
            const dir = s % 2 === 0 ? 1 : -1;
            const t = 0.3 + s * stepDur;
            masterTl.to([leftLegF, rightLegF], { rotation: 16 * dir, duration: stepDur * 0.5, ease: 'sine.inOut' }, t);
            masterTl.to([leftLegB, rightLegB], { rotation: -16 * dir, duration: stepDur * 0.5, ease: 'sine.inOut' }, t);
            masterTl.to([leftArmF, rightArmF], { rotation: -12 * dir, duration: stepDur * 0.5, ease: 'sine.inOut' }, t);
            masterTl.to([leftChar, rightChar], { y: -4, duration: stepDur * 0.5, yoyo: true, repeat: 1, ease: 'sine.inOut' }, t);
        }

        // Reset limbs briefly when they spot each other
        masterTl.to(
            [leftLegF, leftLegB, rightLegF, rightLegB, leftArmF, rightArmF],
            { rotation: 0, duration: 0.25 },
            2.95
        );

        // Phase 2: Notice spark above heads!
        masterTl.to([leftSpark, rightSpark], { opacity: 1, y: -6, scale: 1.1, duration: 0.38, ease: 'back.out(2)' }, 3.05);
        masterTl.to([leftSpark, rightSpark], { opacity: 0, y: -16, duration: 0.35 }, 3.65);

        // Phase 3: Final tender steps into meeting position
        masterTl.to(leftChar, { x: -meetGap, duration: 0.9, ease: 'power2.out' }, 3.45);
        masterTl.to(rightChar, { x: meetGap, duration: 0.9, ease: 'power2.out' }, 3.45);

        // Reach hands toward each other & blush warmly
        masterTl.to(leftArmF, { rotation: -34, duration: 0.55, ease: 'power2.out' }, 4.2);
        masterTl.to(rightArmF, { rotation: 34, duration: 0.55, ease: 'power2.out' }, 4.2);
        masterTl.to([leftBlush, rightBlush], { opacity: 0.95, duration: 0.6 }, 4.25);

        // Phase 4: Meeting bloom — halo, heart bloom, petals & particle burst!
        masterTl.add(() => spawnBloomParticles(), 4.35);
        masterTl.to(halo, { opacity: 0.85, scale: 1.25, duration: 0.9, ease: 'power2.out' }, 4.35);
        masterTl.to(coreHeart, { opacity: 1, scale: 1.08, y: -14, duration: 0.85, ease: 'elastic.out(1, 0.55)' }, 4.4);
        masterTl.to(coreHeart, { scale: 1, duration: 0.4, ease: 'power1.out' }, 5.25);

        // Gentle continuous breathing/floating of the bloomed heart after meeting
        masterTl.add(() => {
            ambientFloatTween = gsap.to(coreHeart, {
                y: -22,
                scale: 1.07,
                duration: 1.8,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut',
            });
        }, 5.5);
    };

    runAnimation();

    const onReplay = () => runAnimation();
    replayBtn?.addEventListener('click', onReplay);

    // Gentle parallax on moon
    const moon = scene.querySelector('.welcome-moon');
    const onMouseMove = (e) => {
        if (reduced || !moon) {
            return;
        }
        const rx = (e.clientX / window.innerWidth - 0.5) * 18;
        const ry = (e.clientY / window.innerHeight - 0.5) * 14;
        gsap.to(moon, { x: rx, y: ry, duration: 1.2, ease: 'power2.out' });
    };
    window.addEventListener('mousemove', onMouseMove);

    return () => {
        masterTl?.kill();
        ambientFloatTween?.kill();
        replayBtn?.removeEventListener('click', onReplay);
        window.removeEventListener('mousemove', onMouseMove);
    };
}
