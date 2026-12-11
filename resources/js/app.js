import gsap from 'gsap';
import { initAmbientEffects, isReducedMotion } from './modules/ambient.js';
import { initMusicPlayer } from './modules/music.js';
import { initWelcomeScene } from './modules/welcome.js';
import {
    initScrollReveals,
    initBeginningScene,
    initJourneyTimeline,
    initMemoriesGallery,
} from './modules/scroll-scenes.js';
import { initOurTime } from './modules/our-time.js';
import { initGamesPage } from './modules/games.js';
import { initLetterPage } from './modules/letter.js';
import { initSurprisePage } from './modules/surprise.js';

function loadConfig() {
    const el = document.getElementById('anniversary-config-data');
    if (!el) {
        return {};
    }
    try {
        return JSON.parse(el.textContent || '{}');
    } catch {
        return {};
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const config = loadConfig();
    initAmbientEffects();
    const music = initMusicPlayer();

    // Mobile drawer navigation
    const mobileToggle = document.getElementById('mobile-nav-toggle');
    const mobileDrawer = document.getElementById('mobile-nav-drawer');
    const closeMobileDrawer = () => {
        mobileDrawer?.classList.add('hidden');
        mobileToggle?.setAttribute('aria-expanded', 'false');
    };
    mobileToggle?.addEventListener('click', () => {
        const isHidden = mobileDrawer?.classList.toggle('hidden');
        mobileToggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
    });

    let cleanups = [];

    const mountCurrentPage = () => {
        cleanups.forEach((fn) => {
            try {
                fn();
            } catch {
                // Ignore cleanup errors on already removed nodes
            }
        });
        cleanups = [];

        const viewport = document.getElementById('story-viewport');
        const page = viewport?.dataset.page || 'home';

        cleanups.push(initScrollReveals());
        if (page === 'home') cleanups.push(initWelcomeScene());
        if (page === 'beginning') cleanups.push(initBeginningScene());
        if (page === 'journey') cleanups.push(initJourneyTimeline());
        if (page === 'memories') cleanups.push(initMemoriesGallery());
        if (page === 'our-time') cleanups.push(initOurTime(config));
        if (page === 'games') cleanups.push(initGamesPage(config));
        if (page === 'letter') cleanups.push(initLetterPage(config));
        if (page === 'surprise') cleanups.push(initSurprisePage());
    };

    const syncNavigationUI = (nextRoute, nextTitle) => {
        const navbar = document.getElementById('story-navbar');
        if (navbar) {
            navbar.dataset.welcomeMode = nextRoute === 'home' ? 'true' : 'false';
        }

        const pills = document.querySelectorAll('[data-nav-route]');
        let activeShort = '';
        pills.forEach((pill) => {
            const active = pill.dataset.navRoute === nextRoute;
            pill.classList.toggle('is-active', active);
            pill.setAttribute('aria-current', active ? 'page' : 'false');
            if (active && pill.textContent) {
                activeShort = pill.textContent.replace(/^\d+\s*/, '').trim();
            }
        });

        const mobileChip = document.getElementById('mobile-chapter-indicator');
        if (mobileChip && activeShort) {
            mobileChip.textContent = activeShort;
        }
        if (nextTitle) {
            document.title = nextTitle;
        }
    };

    // Smooth SPA-like StoryRouter so background music never interrupts between chapters
    const curtain = document.getElementById('chapter-transition-curtain');
    let isNavigating = false;

    const navigateTo = async (url, pushHistory = true) => {
        if (isNavigating) {
            return;
        }
        isNavigating = true;
        closeMobileDrawer();

        const reduced = isReducedMotion();
        try {
            if (curtain && !reduced) {
                curtain.classList.remove('pointer-events-none');
                await gsap.to(curtain, { opacity: 1, duration: 0.35, ease: 'power2.out' });
            }

            const res = await fetch(url, {
                headers: { 'X-Requested-With': 'StoryRouter' },
            });
            if (!res.ok) {
                window.location.href = url;
                return;
            }

            const html = await res.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const nextMain = doc.getElementById('story-viewport');
            const currentMain = document.getElementById('story-viewport');

            if (!nextMain || !currentMain) {
                window.location.href = url;
                return;
            }

            if (pushHistory) {
                window.history.pushState({ url }, '', url);
            }

            currentMain.dataset.page = nextMain.dataset.page || 'home';
            currentMain.innerHTML = nextMain.innerHTML;
            syncNavigationUI(currentMain.dataset.page, doc.title);

            window.scrollTo({ top: 0, behavior: 'auto' });
            mountCurrentPage();

            if (curtain && !reduced) {
                curtain.classList.add('pointer-events-none');
                await gsap.to(curtain, { opacity: 0, duration: 0.45, ease: 'power2.inOut' });
            }
        } catch {
            window.location.href = url;
        } finally {
            isNavigating = false;
        }
    };

    document.addEventListener('click', (e) => {
        const link = e.target.closest('a[data-story-link]');
        if (!link) {
            return;
        }
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || link.target === '_blank') {
            return;
        }

        // Start romantic background music gently when user clicks "Open Our Story"
        if (link.hasAttribute('data-open-story')) {
            music.startOnInteraction();
        }

        const href = link.getAttribute('href');
        if (!href) {
            return;
        }
        const targetUrl = new URL(href, window.location.origin);
        if (targetUrl.origin !== window.location.origin) {
            return;
        }

        e.preventDefault();
        if (targetUrl.href === window.location.href) {
            closeMobileDrawer();
            return;
        }
        navigateTo(targetUrl.href, true);
    });

    window.addEventListener('popstate', () => {
        navigateTo(window.location.href, false);
    });

    mountCurrentPage();
});
