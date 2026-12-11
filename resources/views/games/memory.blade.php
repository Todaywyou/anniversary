<div id="game-memory-root" class="mx-auto max-w-3xl glass-panel rounded-3xl p-6 sm:p-8 border border-white/90 shadow-xl shadow-rose-900/10">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <span class="text-[11px] uppercase tracking-[0.2em] text-purple-500 font-semibold">Game 02</span>
            <h2 class="font-serif text-3xl font-semibold text-[#3f1f3a]">{{ $story['games']['memory']['title'] }}</h2>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <div class="px-4 py-2 rounded-2xl bg-white/80 border border-rose-100 text-center">
                <span class="block text-[10px] uppercase tracking-wider text-[#8d6180]">Moves</span>
                <span id="memory-moves" class="font-serif text-xl font-bold text-rose-600 tabular-nums">0</span>
            </div>
            <div class="px-4 py-2 rounded-2xl bg-white/80 border border-rose-100 text-center">
                <span class="block text-[10px] uppercase tracking-wider text-[#8d6180]">Time</span>
                <span id="memory-timer" class="font-serif text-xl font-bold text-purple-600 tabular-nums">00:00</span>
            </div>
            <div class="px-4 py-2 rounded-2xl bg-white/80 border border-rose-100 text-center">
                <span class="block text-[10px] uppercase tracking-wider text-[#8d6180]">Pairs</span>
                <span id="memory-pairs" class="font-serif text-xl font-bold text-[#46213f] tabular-nums">0 / 8</span>
            </div>
        </div>
    </div>

    {{-- Difficulty & Restart Controls --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div class="inline-flex rounded-full bg-rose-50 p-1 border border-rose-100">
            <button type="button" data-memory-size="6" class="memory-size-btn px-3.5 py-1.5 rounded-full text-xs font-medium text-[#6e4666] transition">
                12 Cards (6 Pairs)
            </button>
            <button type="button" data-memory-size="8" class="memory-size-btn px-3.5 py-1.5 rounded-full text-xs font-medium bg-gradient-to-r from-rose-500 to-pink-500 text-white shadow-sm transition">
                16 Cards (8 Pairs)
            </button>
        </div>
        <button
            id="memory-restart-btn"
            type="button"
            class="px-4 py-2 rounded-full bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 text-xs font-semibold transition active:scale-95"
        >
            Shuffle & Restart
        </button>
    </div>

    {{-- Cards Grid --}}
    <div id="memory-board" class="grid grid-cols-3 sm:grid-cols-4 gap-3 sm:gap-4"></div>

    {{-- Victory Banner --}}
    <div id="memory-win-banner" class="hidden mt-6 rounded-3xl p-6 bg-gradient-to-r from-rose-50 via-pink-50 to-purple-50 border border-rose-200 text-center">
        <p class="font-script text-3xl text-rose-500">All Memories Matched!</p>
        <p id="memory-win-summary" class="mt-2 text-sm text-[#613959]"></p>
        <button
            id="memory-play-again-btn"
            type="button"
            class="mt-4 px-6 py-2.5 rounded-full bg-gradient-to-r from-rose-500 to-pink-500 text-white text-sm font-medium shadow-md hover:shadow-lg transition active:scale-95"
        >
            Play Again
        </button>
    </div>
</div>
