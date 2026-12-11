@extends('layouts.app')

@section('title', 'One More Surprise · ' . $story['site_title'])

@section('content')
<section id="surprise-section" class="relative min-h-[calc(100vh-4rem)] flex flex-col justify-center pt-28 pb-20 px-4 sm:px-6 overflow-hidden">
    {{-- Fullscreen Fireworks, Hearts & Confetti Canvas --}}
    <canvas
        id="surprise-canvas"
        class="pointer-events-none fixed inset-0 z-20 w-full h-full"
        aria-hidden="true"
    ></canvas>

    <div class="relative z-30 mx-auto max-w-4xl w-full text-center">
        {{-- Pre-Reveal Intimate Screen --}}
        <div id="surprise-gate" class="py-12 transition-all duration-700">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-purple-100/90 text-purple-800 text-xs font-medium tracking-[0.18em] uppercase border border-purple-200">
                Chapter VII · Final Surprise
            </span>

            <h1 class="mt-5 font-serif text-4xl sm:text-5xl md:text-6xl font-semibold text-[#3f1f3a]">
                {{ $story['surprise']['pre_title'] }}
            </h1>

            <p class="mt-4 max-w-xl mx-auto text-base sm:text-lg text-[#744b6b]">
                {{ $story['surprise']['pre_subtitle'] }}
            </p>

            <div class="mt-10">
                <button
                    id="surprise-reveal-btn"
                    type="button"
                    class="heartbeat-cta inline-flex items-center gap-3 px-8 py-4 rounded-full bg-gradient-to-r from-rose-500 via-pink-500 to-purple-500 text-white font-semibold text-base sm:text-lg shadow-[0_14px_40px_rgba(236,72,153,0.45)] hover:shadow-[0_18px_48px_rgba(236,72,153,0.65)] transition-all active:scale-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400"
                >
                    <span>✨</span>
                    <span>{{ $story['surprise']['button_label'] }}</span>
                    <span>♥</span>
                </button>
            </div>
        </div>

        {{-- Grand Finale Reveal --}}
        <div id="surprise-finale" class="hidden opacity-0 scale-95 transition-all duration-700">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-rose-100 text-rose-700 text-xs font-semibold tracking-[0.22em] uppercase border border-rose-200 shadow-sm">
                {{ $story['dates']['anniversary_year_label'] }} · {{ $story['couple']['display_names'] }}
            </div>

            <h1 class="mt-5 font-serif text-5xl sm:text-7xl md:text-8xl font-bold tracking-tight bg-gradient-to-r from-rose-500 via-pink-500 to-purple-500 bg-clip-text text-transparent drop-shadow-sm">
                {{ $story['surprise']['headline'] }}
            </h1>

            <p class="mt-4 font-script text-3xl sm:text-4xl text-rose-500">
                {{ $story['surprise']['subheadline'] }}
            </p>

            <div class="mt-8 mx-auto max-w-2xl glass-panel rounded-3xl p-7 sm:p-9 border border-white shadow-2xl shadow-rose-900/15">
                <p class="font-serif text-xl sm:text-2xl leading-relaxed text-[#472341]">
                    {{ $story['surprise']['thank_you_message'] }}
                </p>
            </div>

            {{-- Future Promises Cards --}}
            <div class="mt-10 grid sm:grid-cols-3 gap-5 text-left">
                @foreach ($story['surprise']['promises'] as $idx => $promise)
                    <div class="glass-panel rounded-3xl p-6 border border-white/90 shadow-lg shadow-rose-900/8">
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-rose-100 text-rose-600 font-serif font-bold">
                            0{{ $idx + 1 }}
                        </span>
                        <h2 class="mt-3 font-serif text-2xl font-semibold text-[#3f1f3a]">
                            {{ $promise['title'] }}
                        </h2>
                        <p class="mt-1.5 text-sm text-[#734a6b] leading-relaxed">
                            {{ $promise['text'] }}
                        </p>
                    </div>
                @endforeach
            </div>

            {{-- Finale Actions --}}
            <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
                <button
                    id="surprise-more-fireworks-btn"
                    type="button"
                    class="px-6 py-3 rounded-full bg-gradient-to-r from-rose-500 to-pink-500 text-white font-semibold text-sm shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition active:scale-95"
                >
                    🎆 Launch More Fireworks
                </button>
                <a
                    href="{{ route('home') }}"
                    data-story-link
                    class="px-6 py-3 rounded-full glass-panel border border-rose-200 text-[#5b3052] font-semibold text-sm hover:bg-white transition"
                >
                    ↺ Replay Our Story
                </a>
            </div>
        </div>
    </div>
</section>

<x-chapter-footer :previous-chapter="$previousChapter" :next-chapter="$nextChapter" />
@endsection
