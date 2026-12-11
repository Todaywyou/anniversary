@extends('layouts.app')

@section('title', $story['site_title'] . ' · ' . $story['couple']['display_names'])

@section('content')
<section
    id="welcome-scene"
    class="welcome-sky relative min-h-screen flex flex-col justify-between overflow-hidden pt-24 pb-12 px-4 sm:px-6 text-white"
>
    {{-- Night sky stars, glowing moon, drifting clouds --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
        <div id="welcome-starfield" class="absolute inset-0"></div>

        {{-- Glowing Moon --}}
        <div
            class="welcome-moon absolute top-14 right-3 w-14 h-14 opacity-75 sm:opacity-100 sm:top-20 sm:right-20 md:right-32 sm:w-28 sm:h-28 rounded-full"
            data-parallax-depth="0.25"
        ></div>

        {{-- Drifting Translucent Clouds --}}
        <div class="welcome-cloud absolute top-24 left-[6%] w-64 sm:w-96 h-24 rounded-full blur-xl" style="--cloud-dur: 34s;"></div>
        <div class="welcome-cloud absolute top-44 right-[10%] w-72 sm:w-[28rem] h-28 rounded-full blur-2xl" style="--cloud-dur: 42s;"></div>
        <div class="welcome-cloud absolute bottom-32 left-[22%] w-80 h-24 rounded-full blur-2xl opacity-75" style="--cloud-dur: 38s;"></div>

        {{-- Horizon soft glow --}}
        <div class="absolute inset-x-0 bottom-0 h-52 bg-gradient-to-t from-rose-300/20 via-pink-300/5 to-transparent"></div>
    </div>

    {{-- Top poetic intro --}}
    <div class="relative z-10 mx-auto max-w-3xl text-center mt-4 sm:mt-8">
        <span class="welcome-fade-item inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-white/20 backdrop-blur-md text-[11px] sm:text-xs uppercase tracking-[0.22em] text-rose-100">
            <span class="w-1.5 h-1.5 rounded-full bg-rose-300 animate-pulse"></span>
            {{ $story['welcome']['badge'] }}
        </span>

        <p class="welcome-fade-item mt-4 font-script text-2xl sm:text-3xl text-rose-200/95">
            {{ $story['couple']['display_names'] }}
        </p>

        <h1 class="welcome-fade-item mt-3 font-serif text-3xl sm:text-5xl md:text-[3.4rem] font-semibold leading-[1.15] tracking-tight text-white drop-shadow-[0_4px_24px_rgba(255,182,213,0.25)]">
            “{{ $story['welcome']['quote'] }}”
        </h1>

        <p class="welcome-fade-item mt-4 max-w-xl mx-auto text-sm sm:text-base text-rose-100/80 leading-relaxed">
            {{ $story['welcome']['subtitle'] }}
        </p>
    </div>

    {{-- Main Attraction: Two Characters Walking & Meeting Under the Moon --}}
    <div class="relative z-10 my-auto py-2">
        <x-couple-characters
            variant="welcome"
            :person-one-name="$story['couple']['person_one']['short_name']"
            :person-two-name="$story['couple']['person_two']['short_name']"
        />
    </div>

    {{-- Primary CTA & Replay Control --}}
    <div class="relative z-10 flex flex-col items-center gap-3 pb-4">
        <a
            href="{{ route('beginning') }}"
            data-story-link
            data-open-story
            class="welcome-cta group relative inline-flex items-center gap-3 px-8 py-4 rounded-full bg-gradient-to-r from-rose-400 via-pink-500 to-purple-400 text-white font-medium text-base sm:text-lg shadow-[0_12px_36px_rgba(244,114,182,0.5)] hover:shadow-[0_16px_44px_rgba(244,114,182,0.72)] hover:-translate-y-0.5 active:scale-95 transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-200"
        >
            <span>{{ $story['welcome']['cta'] }}</span>
            <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
        </a>

        <button
            id="replay-meeting-btn"
            type="button"
            class="inline-flex items-center gap-1.5 text-xs text-rose-200/75 hover:text-white transition px-3 py-1.5 rounded-full hover:bg-white/10"
        >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            <span>Replay Meeting Moment</span>
        </button>
    </div>
</section>
@endsection
