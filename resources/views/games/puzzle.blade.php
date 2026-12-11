<div id="game-puzzle-root" class="mx-auto max-w-3xl glass-panel rounded-3xl p-6 sm:p-8 border border-white/90 shadow-xl shadow-rose-900/10">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <span class="text-[11px] uppercase tracking-[0.2em] text-fuchsia-600 font-semibold">Game 04</span>
            <h2 class="font-serif text-3xl font-semibold text-[#3f1f3a]">{{ $story['games']['puzzle']['title'] }}</h2>
        </div>

        <div class="flex items-center gap-3">
            <div class="px-4 py-2 rounded-2xl bg-white/80 border border-rose-100 text-center">
                <span class="block text-[10px] uppercase tracking-wider text-[#8d6180]">Moves</span>
                <span id="puzzle-moves" class="font-serif text-xl font-bold text-rose-600 tabular-nums">0</span>
            </div>
            <div class="px-4 py-2 rounded-2xl bg-white/80 border border-rose-100 text-center">
                <span class="block text-[10px] uppercase tracking-wider text-[#8d6180]">Correct</span>
                <span id="puzzle-progress" class="font-serif text-xl font-bold text-purple-600 tabular-nums">0 / 9</span>
            </div>
        </div>
    </div>

    {{-- Photo Selector & Grid Size --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div class="flex flex-wrap items-center gap-2">
            @foreach ($story['games']['puzzle']['images'] as $idx => $img)
                <button
                    type="button"
                    data-puzzle-image="{{ $img['src'] }}"
                    data-puzzle-image-title="{{ $img['title'] }}"
                    class="puzzle-photo-btn px-3.5 py-1.5 rounded-full text-xs font-medium transition {{ $idx === 0 ? 'bg-gradient-to-r from-rose-500 to-purple-500 text-white shadow-sm' : 'bg-white/80 text-[#663e5e] border border-rose-200 hover:bg-white' }}"
                >
                    {{ $img['title'] }}
                </button>
            @endforeach
        </div>

        <div class="flex items-center gap-2">
            <button type="button" data-puzzle-size="3" class="puzzle-size-btn px-3 py-1.5 rounded-full text-xs font-medium bg-rose-500 text-white shadow-sm">
                3×3
            </button>
            <button type="button" data-puzzle-size="4" class="puzzle-size-btn px-3 py-1.5 rounded-full text-xs font-medium bg-white/80 text-[#663e5e] border border-rose-200">
                4×4
            </button>
            <button id="puzzle-peek-btn" type="button" class="px-3 py-1.5 rounded-full text-xs font-medium bg-white hover:bg-rose-50 text-rose-600 border border-rose-200">
                Peek Photo
            </button>
            <button id="puzzle-shuffle-btn" type="button" class="px-3 py-1.5 rounded-full text-xs font-medium bg-white hover:bg-rose-50 text-purple-600 border border-purple-200">
                Shuffle
            </button>
        </div>
    </div>

    {{-- Puzzle Board + Optional Peek Preview --}}
    <div class="relative mx-auto max-w-md">
        <p class="text-center text-xs text-[#7c5372] mb-3">
            Tap two pieces to swap them until the memory photo is complete!
        </p>
        <div
            id="puzzle-board"
            class="relative aspect-square w-full rounded-2xl overflow-hidden bg-rose-100/80 p-1.5 shadow-inner border border-rose-200 grid gap-1"
        ></div>

        <div
            id="puzzle-peek-overlay"
            class="hidden absolute inset-x-0 bottom-0 top-7 rounded-2xl overflow-hidden shadow-2xl border-2 border-white z-20 pointer-events-none"
        >
            <img id="puzzle-peek-img" src="{{ $story['games']['puzzle']['images'][0]['src'] }}" alt="Original memory preview" class="w-full h-full object-cover">
        </div>
    </div>

    {{-- Win Message --}}
    <div id="puzzle-win-banner" class="hidden mt-6 rounded-3xl p-6 bg-gradient-to-r from-rose-50 via-pink-50 to-purple-50 border border-rose-200 text-center">
        <p class="font-script text-3xl text-rose-500">Every Piece Belongs Together—Just Like Us!</p>
        <p id="puzzle-win-summary" class="mt-2 text-sm text-[#613959]"></p>
        <button
            id="puzzle-play-again-btn"
            type="button"
            class="mt-4 px-6 py-2.5 rounded-full bg-gradient-to-r from-rose-500 to-pink-500 text-white text-sm font-medium shadow-md hover:shadow-lg transition active:scale-95"
        >
            Play Another Photo
        </button>
    </div>
</div>
