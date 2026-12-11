@extends('layouts.app')

@section('title', 'A Letter For You · ' . $story['site_title'])

@section('content')
<section class="relative pt-28 sm:pt-32 pb-16 px-4 sm:px-6 overflow-hidden">
    {{-- Soft warm candlelight & petal aura --}}
    <div class="pointer-events-none absolute inset-0 bg-radial from-rose-200/35 via-transparent to-transparent" aria-hidden="true"></div>

    <div class="relative z-10 mx-auto max-w-4xl">
        <div class="text-center max-w-2xl mx-auto" data-reveal>
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-rose-100/90 text-rose-700 text-xs font-medium tracking-[0.18em] uppercase border border-rose-200">
                Chapter VI · Sealed With Love
            </span>
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl md:text-6xl font-semibold text-[#3f1f3a]">
                {{ $story['letter']['title'] }}
            </h1>
            <p class="mt-3 text-base sm:text-lg text-[#7c5372]">
                Some feelings belong on paper—tap the envelope below to break the seal and read what is inside.
            </p>
        </div>

        {{-- Interactive Envelope Stage --}}
        <div id="love-envelope-stage" class="envelope-stage mt-12 sm:mt-16 mx-auto max-w-xl">
            {{-- Closed Envelope Interactive Shell --}}
            <div id="envelope-wrapper" class="relative mx-auto w-full max-w-md pt-10">
                <button
                    id="open-envelope-btn"
                    type="button"
                    aria-expanded="false"
                    class="envelope-shell group w-full text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400 rounded-3xl"
                >
                    <div class="relative h-64 sm:h-72 rounded-3xl bg-gradient-to-br from-[#fce1eb] via-[#f9d1df] to-[#efd7f7] shadow-2xl shadow-rose-900/20 border border-white/80 overflow-hidden">
                        {{-- Envelope inner lining --}}
                        <div class="absolute inset-0 bg-gradient-to-b from-rose-200/40 to-transparent"></div>

                        {{-- Top Triangle Flap --}}
                        <div
                            class="envelope-flap absolute inset-x-0 top-0 h-36 sm:h-40 z-20"
                            style="clip-path: polygon(0 0, 100% 0, 50% 100%); background: linear-gradient(180deg, #f8c6d8 0%, #f4b1ca 100%); box-shadow: inset 0 -6px 14px rgba(170,70,110,0.12);"
                        ></div>

                        {{-- Bottom Envelope Pocket --}}
                        <div
                            class="absolute inset-x-0 bottom-0 h-44 sm:h-48 z-10"
                            style="clip-path: polygon(0 100%, 0 18%, 50% 62%, 100% 18%, 100% 100%); background: linear-gradient(180deg, #ffeaf2 0%, #fbd6e4 100%);"
                        ></div>

                        {{-- Wax Seal --}}
                        <div
                            id="envelope-wax-seal"
                            class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 z-30 flex flex-col items-center gap-2 transition-all duration-500 group-hover:scale-105"
                        >
                            <span class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gradient-to-br from-rose-500 to-rose-700 text-rose-100 shadow-xl shadow-rose-900/30 border-2 border-rose-300/60 text-2xl">
                                ♥
                            </span>
                            <span class="px-3 py-1 rounded-full bg-white/85 backdrop-blur-sm text-[11px] font-semibold tracking-wider uppercase text-rose-700 shadow-sm">
                                {{ $story['letter']['open_hint'] }}
                            </span>
                        </div>

                        {{-- Address Label --}}
                        <div class="absolute bottom-5 inset-x-6 z-20 text-center">
                            <p class="font-script text-2xl sm:text-3xl text-[#5a2b4f]">
                                {{ $story['letter']['envelope_label'] }}
                            </p>
                        </div>
                    </div>
                </button>
            </div>

            {{-- Sliding Letter Parchment (revealed when envelope opens) --}}
            <article
                id="love-letter-sheet"
                class="letter-parchment hidden opacity-0 translate-y-10 mt-6 rounded-3xl p-7 sm:p-11 border border-rose-200/80 transition-all duration-700"
            >
                <div class="flex flex-wrap items-center justify-between gap-2 pb-5 border-b border-rose-200/60">
                    <span class="text-xs uppercase tracking-[0.2em] text-rose-500 font-semibold">
                        {{ $story['letter']['date_label'] }}
                    </span>
                    <div class="flex items-center gap-2">
                        <button
                            id="letter-skip-btn"
                            type="button"
                            class="px-3 py-1 rounded-full bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-medium transition"
                        >
                            Reveal Full Letter
                        </button>
                        <button
                            id="letter-replay-btn"
                            type="button"
                            class="px-3 py-1 rounded-full bg-white hover:bg-rose-50 text-[#6e4666] border border-rose-200 text-xs font-medium transition"
                        >
                            Replay Typing
                        </button>
                    </div>
                </div>

                <div class="mt-7 space-y-5 text-[#45233f]">
                    <p class="font-script text-3xl sm:text-4xl text-rose-600">
                        {{ $story['letter']['salutation'] }}
                    </p>

                    <div id="letter-typed-body" class="space-y-4 font-serif text-xl sm:text-[1.35rem] leading-relaxed text-[#462540]"></div>

                    <div id="letter-signature-block" class="pt-6 opacity-0 transition-opacity duration-700">
                        <p class="font-serif italic text-lg text-[#6e4466]">
                            {{ $story['letter']['closing'] }}
                        </p>
                        <p class="mt-1 font-script text-3xl text-rose-600">
                            {{ $story['letter']['signature'] }}
                        </p>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>

<x-chapter-footer :previous-chapter="$previousChapter" :next-chapter="$nextChapter" />
@endsection
