@props([
    'previousChapter' => null,
    'nextChapter' => null,
])

<footer class="relative z-10 mt-auto pt-8 pb-24 sm:pb-16 px-4">
    <div class="mx-auto max-w-4xl flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-rose-200/70 pt-8">
        @if ($previousChapter)
            <a
                href="{{ route($previousChapter['route']) }}"
                data-story-link
                class="w-full sm:w-auto inline-flex items-center justify-center sm:justify-start gap-3 px-5 py-3 rounded-full bg-white/75 hover:bg-white text-[#5d3354] border border-rose-200/80 shadow-sm hover:shadow-md transition-all group"
            >
                <span class="transition-transform group-hover:-translate-x-1" aria-hidden="true">←</span>
                <span class="text-left">
                    <span class="block text-[10px] uppercase tracking-widest text-rose-400">Previous Chapter</span>
                    <span class="block font-serif text-base font-semibold">{{ $previousChapter['label'] }}</span>
                </span>
            </a>
        @else
            <div></div>
        @endif

        @if ($nextChapter)
            <a
                href="{{ route($nextChapter['route']) }}"
                data-story-link
                class="w-full sm:w-auto inline-flex items-center justify-center sm:justify-end gap-3 px-6 py-3 rounded-full bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600 text-white shadow-lg shadow-rose-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all group"
            >
                <span class="text-right">
                    <span class="block text-[10px] uppercase tracking-widest text-rose-100">Continue Story</span>
                    <span class="block font-serif text-base font-semibold">{{ $nextChapter['label'] }}</span>
                </span>
                <span class="transition-transform group-hover:translate-x-1" aria-hidden="true">→</span>
            </a>
        @endif
    </div>
</footer>
