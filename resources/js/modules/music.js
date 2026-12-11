/**
 * Background romantic music controller.
 * Never autoplays before user interaction; updates Play/Pause & equalizer visualizer.
 */
export function initMusicPlayer() {
    const audio = document.getElementById('bg-music-audio');
    const toggleBtn = document.getElementById('music-toggle-btn');
    const playIcon = document.getElementById('music-icon-play');
    const pauseIcon = document.getElementById('music-icon-pause');
    const visualizer = document.getElementById('music-visualizer');
    const statusText = document.getElementById('music-status-text');

    if (!audio || !toggleBtn) {
        return {
            startOnInteraction: () => {},
        };
    }

    audio.volume = 0.55;
    let userPausedExplicitly = false;

    const syncUI = (playing) => {
        toggleBtn.setAttribute('aria-pressed', playing ? 'true' : 'false');
        toggleBtn.setAttribute('aria-label', playing ? 'Pause romantic background music' : 'Play romantic background music');
        playIcon?.classList.toggle('hidden', playing);
        pauseIcon?.classList.toggle('hidden', !playing);
        visualizer?.classList.toggle('is-playing', playing);
        if (statusText) {
            statusText.textContent = playing ? 'Now playing · Romantic Waltz' : 'Paused · Tap to play';
        }
    };

    const playAudio = async () => {
        try {
            await audio.play();
            syncUI(true);
        } catch {
            syncUI(false);
        }
    };

    const pauseAudio = () => {
        audio.pause();
        syncUI(false);
    };

    toggleBtn.addEventListener('click', () => {
        if (audio.paused) {
            userPausedExplicitly = false;
            playAudio();
        } else {
            userPausedExplicitly = true;
            pauseAudio();
        }
    });

    audio.addEventListener('ended', () => syncUI(false));
    audio.addEventListener('pause', () => syncUI(false));
    audio.addEventListener('play', () => syncUI(true));

    return {
        startOnInteraction() {
            if (audio.paused && !userPausedExplicitly) {
                playAudio();
            }
        },
    };
}
