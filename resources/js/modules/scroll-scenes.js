import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { isReducedMotion } from './ambient.js';

gsap.registerPlugin(ScrollTrigger);

/**
 * Scroll reveals across chapters + Beginning duet + Journey scroll-line + Memories 3D tilt & Lightbox.
 */
export function initScrollReveals() {
    const targets = document.querySelectorAll('[data-reveal]');
    if (!targets.length) {
        return () => {};
    }

    if (isReducedMotion()) {
        gsap.set(targets, { opacity: 1, y: 0 });
        return () => {};
    }

    const triggers = [];
    targets.forEach((el) => {
        gsap.set(el, { opacity: 0, y: 26 });
        const tween = gsap.to(el, {
            opacity: 1,
            y: 0,
            duration: 0.75,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 88%',
                once: true,
            },
        });
        if (tween.scrollTrigger) {
            triggers.push(tween.scrollTrigger);
        }
    });

    return () => {
        triggers.forEach((st) => st.kill());
    };
}

export function initBeginningScene() {
    const stage = document.querySelector('[data-couple-stage="beginning"]');
    if (!stage) {
        return () => {};
    }

    const leftChar = stage.querySelector('[data-char="left"]');
    const rightChar = stage.querySelector('[data-char="right"]');
    const coreHeart = stage.querySelector('.meeting-core-heart');
    const halo = stage.querySelector('.meeting-halo');
    const reduced = isReducedMotion();
    const gap = window.innerWidth < 640 ? 34 : 44;

    if (reduced) {
        gsap.set(leftChar, { x: -gap });
        gsap.set(rightChar, { x: gap });
        gsap.set(coreHeart, { opacity: 1, scale: 0.9, y: -12 });
        gsap.set(halo, { opacity: 0.65, scale: 1 });
        return () => {};
    }

    const tl = gsap.timeline({ delay: 0.2 });
    gsap.set(leftChar, { x: -gap * 2.4, opacity: 0 });
    gsap.set(rightChar, { x: gap * 2.4, opacity: 0 });
    tl.to(leftChar, { x: -gap, opacity: 1, duration: 1.4, ease: 'power2.out' }, 0)
        .to(rightChar, { x: gap, opacity: 1, duration: 1.4, ease: 'power2.out' }, 0)
        .to(halo, { opacity: 0.75, scale: 1.1, duration: 0.8 }, 0.9)
        .to(coreHeart, { opacity: 1, scale: 0.95, y: -14, duration: 0.8, ease: 'back.out(1.7)' }, 0.95);

    return () => tl.kill();
}

export function initJourneyTimeline() {
    const container = document.getElementById('journey-timeline-container');
    if (!container) {
        return () => {};
    }

    const progressLine = document.getElementById('journey-progress-line');
    const travelerHeart = document.getElementById('journey-traveler-heart');

    const updateTimelineProgress = () => {
        const rect = container.getBoundingClientRect();
        const viewportH = window.innerHeight;
        const total = rect.height - viewportH * 0.3;
        const scrolled = viewportH * 0.55 - rect.top;
        const pct = Math.max(0, Math.min(100, (scrolled / Math.max(1, total)) * 100));

        if (progressLine) {
            progressLine.style.height = `${pct.toFixed(2)}%`;
        }
        if (travelerHeart) {
            travelerHeart.style.top = `${pct.toFixed(2)}%`;
        }
    };

    updateTimelineProgress();
    window.addEventListener('scroll', updateTimelineProgress, { passive: true });
    window.addEventListener('resize', updateTimelineProgress, { passive: true });

    // Interactive "Cherish Memory" micro-interactions
    const cherishBtns = container.querySelectorAll('[data-cherish-btn]');
    const onCherishClick = (e) => {
        const btn = e.currentTarget;
        const pressed = btn.getAttribute('aria-pressed') === 'true';
        const next = !pressed;
        btn.setAttribute('aria-pressed', next ? 'true' : 'false');
        const icon = btn.querySelector('[data-cherish-icon]');
        const label = btn.querySelector('[data-cherish-label]');
        if (icon) {
            icon.textContent = next ? '♥' : '♡';
        }
        if (label) {
            label.textContent = next ? 'Cherished' : 'Cherish';
        }
        btn.classList.toggle('bg-rose-500', next);
        btn.classList.toggle('text-white', next);
        btn.classList.toggle('bg-rose-50', !next);
        btn.classList.toggle('text-rose-600', !next);
    };
    cherishBtns.forEach((btn) => btn.addEventListener('click', onCherishClick));

    return () => {
        window.removeEventListener('scroll', updateTimelineProgress);
        window.removeEventListener('resize', updateTimelineProgress);
        cherishBtns.forEach((btn) => btn.removeEventListener('click', onCherishClick));
    };
}

export function initMemoriesGallery() {
    const grid = document.getElementById('memories-grid');
    if (!grid) {
        return () => {};
    }

    const reduced = isReducedMotion();
    const cards = Array.from(grid.querySelectorAll('[data-gallery-item]'));
    const filterBtns = document.querySelectorAll('[data-gallery-filter]');

    // 3D pointer tilt effect on polaroid cards
    const tiltHandlers = [];
    if (!reduced && window.matchMedia('(hover: hover)').matches) {
        cards.forEach((card) => {
            const inner = card.querySelector('.polaroid-inner');
            if (!inner) {
                return;
            }
            const onMove = (e) => {
                const rect = card.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                inner.style.transform = `rotateX(${(-y * 12).toFixed(2)}deg) rotateY(${(x * 12).toFixed(2)}deg) scale(1.03)`;
            };
            const onLeave = () => {
                inner.style.transform = '';
            };
            card.addEventListener('mousemove', onMove);
            card.addEventListener('mouseleave', onLeave);
            tiltHandlers.push({ card, onMove, onLeave });
        });
    }

    // Category Filtering
    const onFilterClick = (e) => {
        const btn = e.currentTarget;
        const selected = btn.dataset.galleryFilter;

        filterBtns.forEach((b) => {
            const active = b === btn;
            b.className = active
                ? 'gallery-filter-btn px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition-all bg-gradient-to-r from-rose-500 to-pink-500 text-white shadow-md'
                : 'gallery-filter-btn px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition-all glass-panel text-[#653b5e] hover:bg-white border border-rose-200/70';
        });

        cards.forEach((card) => {
            const wrapper = card.parentElement;
            const match = selected === 'all' || card.dataset.category === selected;
            wrapper?.classList.toggle('hidden', !match);
        });
    };
    filterBtns.forEach((btn) => btn.addEventListener('click', onFilterClick));

    // Lightbox Modal
    const modal = document.getElementById('memory-lightbox');
    const dialog = document.getElementById('lightbox-dialog');
    const imgEl = document.getElementById('lightbox-image');
    const dateEl = document.getElementById('lightbox-date');
    const titleEl = document.getElementById('lightbox-title');
    const captionEl = document.getElementById('lightbox-caption');
    const storyEl = document.getElementById('lightbox-story');
    const counterEl = document.getElementById('lightbox-counter');
    const closeBtn = document.getElementById('lightbox-close');
    const prevBtn = document.getElementById('lightbox-prev');
    const nextBtn = document.getElementById('lightbox-next');

    let currentIdx = 0;

    const visibleCards = () => cards.filter((c) => !c.parentElement?.classList.contains('hidden'));

    const renderLightbox = (idx) => {
        const pool = visibleCards();
        if (!pool.length || !modal) {
            return;
        }
        currentIdx = (idx + pool.length) % pool.length;
        const item = pool[currentIdx];
        imgEl.src = item.dataset.image || '';
        imgEl.alt = item.dataset.title || '';
        dateEl.textContent = item.dataset.date || '';
        titleEl.textContent = item.dataset.title || '';
        captionEl.textContent = item.dataset.caption || '';
        storyEl.textContent = item.dataset.story || '';
        counterEl.textContent = `${currentIdx + 1} / ${pool.length}`;
    };

    const openLightbox = (card) => {
        const pool = visibleCards();
        const idx = Math.max(0, pool.indexOf(card));
        renderLightbox(idx);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        requestAnimationFrame(() => {
            modal.classList.remove('opacity-0');
            dialog?.classList.remove('scale-95');
        });
    };

    const closeLightbox = () => {
        if (!modal || modal.classList.contains('hidden')) {
            return;
        }
        modal.classList.add('opacity-0');
        dialog?.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 250);
    };

    const cardListeners = [];
    cards.forEach((card) => {
        const onClick = () => openLightbox(card);
        const onKey = (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openLightbox(card);
            }
        };
        card.addEventListener('click', onClick);
        card.addEventListener('keydown', onKey);
        cardListeners.push({ card, onClick, onKey });
    });

    const onPrev = () => renderLightbox(currentIdx - 1);
    const onNext = () => renderLightbox(currentIdx + 1);
    const onBackdropClick = (e) => {
        if (e.target === modal) {
            closeLightbox();
        }
    };
    const onKeyDown = (e) => {
        if (modal?.classList.contains('hidden')) {
            return;
        }
        if (e.key === 'Escape') {
            closeLightbox();
        } else if (e.key === 'ArrowLeft') {
            onPrev();
        } else if (e.key === 'ArrowRight') {
            onNext();
        }
    };

    closeBtn?.addEventListener('click', closeLightbox);
    prevBtn?.addEventListener('click', onPrev);
    nextBtn?.addEventListener('click', onNext);
    modal?.addEventListener('click', onBackdropClick);
    window.addEventListener('keydown', onKeyDown);

    return () => {
        tiltHandlers.forEach(({ card, onMove, onLeave }) => {
            card.removeEventListener('mousemove', onMove);
            card.removeEventListener('mouseleave', onLeave);
        });
        filterBtns.forEach((btn) => btn.removeEventListener('click', onFilterClick));
        cardListeners.forEach(({ card, onClick, onKey }) => {
            card.removeEventListener('click', onClick);
            card.removeEventListener('keydown', onKey);
        });
        closeBtn?.removeEventListener('click', closeLightbox);
        prevBtn?.removeEventListener('click', onPrev);
        nextBtn?.removeEventListener('click', onNext);
        modal?.removeEventListener('click', onBackdropClick);
        window.removeEventListener('keydown', onKeyDown);
    };
}
