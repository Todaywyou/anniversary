<div id="game-quiz-root" class="mx-auto max-w-2xl glass-panel rounded-3xl p-6 sm:p-8 border border-white/90 shadow-xl shadow-rose-900/10">
    <div class="flex items-center justify-between gap-4 mb-6">
        <div>
            <span class="text-[11px] uppercase tracking-[0.2em] text-rose-500 font-semibold">Game 01</span>
            <h2 class="font-serif text-3xl font-semibold text-[#3f1f3a]">{{ $story['games']['quiz']['title'] }}</h2>
        </div>
        <div class="text-right">
            <span class="block text-[11px] uppercase tracking-widest text-[#8d6180]">Score</span>
            <span id="quiz-score-badge" class="font-serif text-2xl font-bold text-rose-600">0</span>
        </div>
    </div>

    {{-- Progress Bar --}}
    <div class="w-full h-2.5 rounded-full bg-rose-100 overflow-hidden mb-6">
        <div id="quiz-progress-bar" class="h-full rounded-full bg-gradient-to-r from-rose-400 to-purple-500 transition-all duration-500" style="width: 0%;"></div>
    </div>

    {{-- Active Question View --}}
    <div id="quiz-stage">
        <p id="quiz-counter" class="text-xs font-medium text-[#8a5d7c] mb-2"></p>
        <h3 id="quiz-question-text" class="font-serif text-2xl sm:text-3xl font-semibold text-[#3f1f3a] leading-snug"></h3>

        <div id="quiz-options-list" class="mt-6 grid gap-3"></div>

        <div id="quiz-feedback-box" class="mt-5 hidden rounded-2xl p-4 bg-rose-50/90 border border-rose-200 text-sm text-[#582e50]">
            <p id="quiz-feedback-title" class="font-semibold"></p>
            <p id="quiz-feedback-note" class="mt-1 text-xs sm:text-sm text-[#784e6e]"></p>
            <button
                id="quiz-next-btn"
                type="button"
                class="mt-4 px-5 py-2.5 rounded-full bg-gradient-to-r from-rose-500 to-pink-500 text-white text-xs sm:text-sm font-medium shadow-md hover:shadow-lg transition active:scale-95"
            >
                Next Question →
            </button>
        </div>
    </div>

    {{-- Result Screen --}}
    <div id="quiz-result-screen" class="hidden text-center py-6">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-br from-rose-400 to-purple-400 text-white text-3xl shadow-lg mb-4 animate-bounce">
            ♥
        </div>
        <p class="text-xs uppercase tracking-[0.2em] text-rose-500 font-semibold">Quiz Completed</p>
        <h3 id="quiz-result-headline" class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-[#3f1f3a]"></h3>
        <p id="quiz-result-score-text" class="mt-2 text-lg font-medium text-rose-600"></p>
        <p id="quiz-result-message" class="mt-3 max-w-md mx-auto text-sm sm:text-base text-[#6e4666] leading-relaxed"></p>

        <button
            id="quiz-restart-btn"
            type="button"
            class="mt-6 px-6 py-3 rounded-full bg-gradient-to-r from-rose-500 to-pink-500 text-white font-medium text-sm shadow-lg hover:shadow-xl transition active:scale-95"
        >
            Play Quiz Again
        </button>
    </div>
</div>
