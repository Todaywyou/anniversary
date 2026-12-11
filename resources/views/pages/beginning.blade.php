@extends('layouts.app')

@section('title', 'Our Beginning · ' . $story['site_title'])

@section('content')
<section class="pt-28 sm:pt-32 pb-12 px-4 sm:px-6">
    <div class="mx-auto max-w-5xl">
        {{-- Chapter Header --}}
        <div class="text-center max-w-2xl mx-auto" data-reveal>
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-rose-100/90 text-rose-700 text-xs font-medium tracking-[0.18em] uppercase border border-rose-200">
                {{ $story['beginning']['date_badge'] }}
            </span>

            <h1 class="mt-4 font-serif text-4xl sm:text-5xl md:text-6xl font-semibold text-[#3f1f3a] leading-tight">
                {{ $story['beginning']['title'] }}
            </h1>

            <p class="mt-3 text-base sm:text-lg text-[#7c5372]">
                {{ $story['beginning']['subtitle'] }}
            </p>

            <div class="mt-5 inline-flex items-center gap-2.5 px-5 py-2 rounded-full glass-panel border border-rose-200/80 shadow-sm text-sm text-[#5b3052]">
                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>First Met: <strong class="font-semibold">{{ $story['dates']['first_met_display'] }}</strong></span>
            </div>
        </div>

        {{-- Animated First Meeting Duo + Framed Keepsake Scene --}}
        <div class="mt-10 sm:mt-14 grid lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 rounded-3xl overflow-hidden glass-panel border border-white shadow-xl shadow-rose-900/10 p-4 sm:p-6" data-reveal>
                <div class="relative rounded-2xl overflow-hidden bg-gradient-to-b from-[#2f1a43] via-[#6e3a68] to-[#f4b6c8] pt-6">
                    <x-couple-characters
                        variant="beginning"
                        :person-one-name="$story['couple']['person_one']['short_name']"
                        :person-two-name="$story['couple']['person_two']['short_name']"
                    />
                    <div class="px-5 py-4 bg-white/85 backdrop-blur-md flex items-center justify-between gap-4 border-t border-rose-100">
                        <div>
                            <p class="font-script text-xl text-[#4b2342]">The First Encounter</p>
                            <p class="text-xs text-[#845777]">Two separate paths gently leaning into one.</p>
                        </div>
                        <span class="shrink-0 inline-flex items-center justify-center w-9 h-9 rounded-full bg-rose-100 text-rose-500">♥</span>
                    </div>
                </div>
            </div>

            {{-- Framed Memory Card --}}
            <div class="lg:col-span-5" data-reveal>
                <div class="scrapbook-card relative rounded-3xl p-4 sm:p-5 border border-rose-100 rotate-1 hover:rotate-0 transition-transform duration-500">
                    <span class="washi-tape" aria-hidden="true"></span>
                    <div class="rounded-2xl overflow-hidden aspect-[4/3] bg-rose-50">
                        <img
                            src="{{ $story['beginning']['illustration'] }}"
                            alt="{{ $story['beginning']['title'] }}"
                            class="w-full h-full object-cover"
                        >
                    </div>
                    <div class="pt-4 px-1">
                        <p class="font-script text-2xl text-[#4a2342]">Day One Keepsake</p>
                        <p class="mt-1 text-xs text-[#875c7a]">{{ $story['dates']['first_met_display'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Scroll-Revealed Story Narrative --}}
        <div class="mt-12 sm:mt-16 mx-auto max-w-3xl space-y-6">
            @foreach ($story['beginning']['paragraphs'] as $idx => $paragraph)
                <article
                    class="glass-panel rounded-3xl p-6 sm:p-8 border border-white/90 shadow-lg shadow-rose-900/5"
                    data-reveal
                >
                    <div class="flex items-start gap-4">
                        <span class="shrink-0 inline-flex items-center justify-center w-9 h-9 rounded-full bg-gradient-to-br from-rose-400 to-purple-400 text-white font-serif text-base font-semibold shadow-sm">
                            {{ $idx + 1 }}
                        </span>
                        <p class="text-base sm:text-lg leading-relaxed text-[#4b2b46]">
                            {{ $paragraph }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Three Memory Highlight Cards --}}
        <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($story['beginning']['highlights'] as $item)
                <div
                    class="group glass-panel rounded-3xl overflow-hidden border border-white/90 shadow-lg shadow-rose-900/8 hover:-translate-y-1.5 transition-all duration-300"
                    data-reveal
                >
                    <div class="aspect-[16/10] overflow-hidden bg-rose-50">
                        <img
                            src="{{ $item['image'] }}"
                            alt="{{ $item['title'] }}"
                            loading="lazy"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        >
                    </div>
                    <div class="p-5 sm:p-6">
                        <span class="text-[11px] uppercase tracking-[0.18em] text-rose-500 font-semibold">
                            {{ $item['label'] }}
                        </span>
                        <h2 class="mt-1 font-serif text-2xl font-semibold text-[#3f1f3a]">
                            {{ $item['title'] }}
                        </h2>
                        <p class="mt-2 text-sm text-[#76506e] leading-relaxed">
                            {{ $item['description'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<x-chapter-footer :previous-chapter="$previousChapter" :next-chapter="$nextChapter" />
@endsection
