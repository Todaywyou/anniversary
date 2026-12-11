import { isReducedMotion } from './ambient.js';

/**
 * Interactive sealed love letter:
 * Click wax-sealed envelope -> flap opens -> parchment slides up -> typewriter reveal.
 */
export function initLetterPage(config) {
    const stage = document.getElementById('love-envelope-stage');
    if (!stage) {
        return () => {};
    }

    const openBtn = document.getElementById('open-envelope-btn');
    const waxSeal = document.getElementById('envelope-wax-seal');
    const sheet = document.getElementById('love-letter-sheet');
    const typedBody = document.getElementById('letter-typed-body');
    const signatureBlock = document.getElementById('letter-signature-block');
    const skipBtn = document.getElementById('letter-skip-btn');
    const replayBtn = document.getElementById('letter-replay-btn');

    const paragraphs = config?.letter?.paragraphs || [];
    const reduced = isReducedMotion();

    let opened = false;
    let typingTimer = null;

    const clearTyping = () => {
        if (typingTimer) {
            window.clearTimeout(typingTimer);
            typingTimer = null;
        }
    };

    const showInstant = () => {
        clearTyping();
        if (!typedBody) return;
        typedBody.innerHTML = '';
        paragraphs.forEach((text) => {
            const p = document.createElement('p');
            p.textContent = text;
            typedBody.appendChild(p);
        });
        signatureBlock?.classList.remove('opacity-0');
    };

    const startTyping = () => {
        clearTyping();
        if (!typedBody) return;

        if (reduced) {
            showInstant();
            return;
        }

        typedBody.innerHTML = '';
        signatureBlock?.classList.add('opacity-0');

        let pIdx = 0;
        let charIdx = 0;
        let currentP = null;

        const step = () => {
            if (pIdx >= paragraphs.length) {
                signatureBlock?.classList.remove('opacity-0');
                return;
            }

            if (!currentP) {
                currentP = document.createElement('p');
                typedBody.appendChild(currentP);
            }

            const fullText = paragraphs[pIdx];
            charIdx += 1;
            currentP.textContent = fullText.slice(0, charIdx);

            if (charIdx >= fullText.length) {
                pIdx += 1;
                charIdx = 0;
                currentP = null;
                typingTimer = window.setTimeout(step, 260);
            } else {
                typingTimer = window.setTimeout(step, 18);
            }
        };

        typingTimer = window.setTimeout(step, 350);
    };

    const onOpenEnvelope = () => {
        if (opened) {
            return;
        }
        opened = true;
        stage.classList.add('is-open');
        openBtn?.setAttribute('aria-expanded', 'true');
        waxSeal?.classList.add('opacity-0', 'scale-125', 'pointer-events-none');

        window.setTimeout(() => {
            sheet?.classList.remove('hidden');
            requestAnimationFrame(() => {
                sheet?.classList.remove('opacity-0', 'translate-y-10');
            });
            startTyping();
        }, reduced ? 20 : 480);
    };

    openBtn?.addEventListener('click', onOpenEnvelope);
    skipBtn?.addEventListener('click', showInstant);
    replayBtn?.addEventListener('click', startTyping);

    return () => {
        clearTyping();
        openBtn?.removeEventListener('click', onOpenEnvelope);
        skipBtn?.removeEventListener('click', showInstant);
        replayBtn?.removeEventListener('click', startTyping);
    };
}
