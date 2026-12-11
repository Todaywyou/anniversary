@props(['music'])

<aside
    id="music-player-dock"
    aria-label="Background Music Controls"
    class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-40"
>
    <audio
        id="bg-music-audio"
        src="{{ $music['src'] }}"
        loop
        preload="metadata"
    ></audio>

    <div class="music-dock glass-panel flex items-center gap-3 rounded-full pl-2.5 pr-4 py-2 shadow-xl shadow-rose-900/15 border border-white/70">
        <button
            id="music-toggle-btn"
            type="button"
            aria-pressed="false"
            aria-label="Play romantic background music"
            class="relative inline-flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-rose-500 to-pink-500 text-white shadow-md shadow-rose-500/30 hover:scale-105 active:scale-95 transition-transform focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400"
        >
            {{-- Play icon --}}
            <svg id="music-icon-play" class="w-4 h-4 translate-x-0.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M8 5v14l11-7z"/>
            </svg>
            {{-- Pause icon --}}
            <svg id="music-icon-pause" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
            </svg>
        </button>

        {{-- Mini equalizer visualizer --}}
        <div id="music-visualizer" class="music-visualizer flex items-end gap-0.5 h-5" aria-hidden="true">
            <span class="eq-bar"></span>
            <span class="eq-bar"></span>
            <span class="eq-bar"></span>
            <span class="eq-bar"></span>
            <span class="eq-bar"></span>
        </div>

        <div class="hidden sm:block max-w-[155px] leading-tight">
            <p class="text-xs font-semibold text-[#47243f] truncate">{{ $music['title'] }}</p>
            <p id="music-status-text" class="text-[11px] text-[#8a5d7b] truncate">Tap to play · {{ $music['subtitle'] }}</p>
        </div>
    </div>
</aside>
