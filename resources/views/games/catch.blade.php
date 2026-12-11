<div id="game-catch-root" class="mx-auto max-w-3xl glass-panel rounded-3xl p-5 sm:p-8 border border-white/90 shadow-xl shadow-rose-900/10">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <span class="text-[11px] uppercase tracking-[0.2em] text-pink-500 font-semibold">Game 03</span>
            <h2 class="font-serif text-3xl font-semibold text-[#3f1f3a]">{{ $story['games']['catch']['title'] }}</h2>
        </div>

        <div class="flex items-center gap-3">
            <div class="px-4 py-2 rounded-2xl bg-white/80 border border-rose-100 text-center">
                <span class="block text-[10px] uppercase tracking-wider text-[#8d6180]">Score</span>
                <span id="catch-score" class="font-serif text-xl font-bold text-rose-600 tabular-nums">0</span>
            </div>
            <div class="px-4 py-2 rounded-2xl bg-white/80 border border-rose-100 text-center">
                <span class="block text-[10px] uppercase tracking-wider text-[#8d6180]">Time Left</span>
                <span id="catch-timer" class="font-serif text-xl font-bold text-purple-600 tabular-nums">{{ $story['games']['catch']['duration_seconds'] }}s</span>
            </div>
        </div>
    </div>

    {{-- Interactive Canvas Stage --}}
    <div class="relative rounded-3xl overflow-hidden border border-rose-200/80 shadow-inner bg-gradient-to-b from-[#25133a] via-[#4c2459] to-[#984874]">
        <canvas
            id="catch-canvas"
            width="720"
            height="420"
            class="block w-full h-[320px] sm:h-[380px] touch-none cursor-ew-resize"
        ></canvas>

        {{-- Start / End Overlay --}}
        <div
            id="catch-overlay"
            class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center bg-[#1e0e2e]/65 backdrop-blur-sm text-white"
        >
            <span class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-rose-500/30 border border-rose-300/40 text-2xl mb-3">
                ♥
            </span>
            <h3 id="catch-overlay-title" class="font-serif text-3xl font-semibold">Catch the Falling Hearts</h3>
            <p id="catch-overlay-desc" class="mt-2 max-w-md text-xs sm:text-sm text-rose-100/85">
                Move with <kbd class="px-1.5 py-0.5 rounded bg-white/15">←</kbd> <kbd class="px-1.5 py-0.5 rounded bg-white/15">→</kbd> keys, drag on the sky, or tap the controls below. Catch pink hearts (+1) and golden stars (+3)!
            </p>
            <button
                id="catch-start-btn"
                type="button"
                class="mt-5 px-7 py-3 rounded-full bg-gradient-to-r from-rose-400 to-pink-500 text-white font-semibold text-sm shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition active:scale-95"
            >
                Start Game
            </button>
        </div>
    </div>

    {{-- Mobile & Touch Controls --}}
    <div class="mt-4 flex items-center justify-between gap-4">
        <button
            id="catch-left-btn"
            type="button"
            class="flex-1 py-3.5 rounded-2xl bg-white/85 hover:bg-white active:bg-rose-100 border border-rose-200 font-semibold text-sm text-[#4e2747] shadow-sm select-none touch-manipulation"
        >
            ← Move Left
        </button>
        <button
            id="catch-right-btn"
            type="button"
            class="flex-1 py-3.5 rounded-2xl bg-white/85 hover:bg-white active:bg-rose-100 border border-rose-200 font-semibold text-sm text-[#4e2747] shadow-sm select-none touch-manipulation"
        >
            Move Right →
        </button>
    </div>
</div>
