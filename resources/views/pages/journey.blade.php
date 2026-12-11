@extends('layouts.app')

@section('title', 'Our Journey · ' . $story['site_title'])

@section('content')
<section class="pt-28 sm:pt-32 pb-16 px-4 sm:px-6">
    <div class="mx-auto max-w-5xl">
        {{-- Header --}}
        <div class="text-center max-w-2xl mx-auto" data-reveal>
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-purple-100/90 text-purple-800 text-xs font-medium tracking-[0.18em] uppercase border border-purple-200">
                Chapter II · Scrapbook Timeline
            </span>
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl md:text-6xl font-semibold text-[#3f1f3a]">
                Our Journey Together
            </h1>
            <p class="mt-3 text-base sm:text-lg text-[#7c5372]">
                Scroll gently along our path—every milestone is a page pressed inside our favorite memory book.
            </p>
        </div>

        {{-- Interactive Scroll-Following Timeline --}}
        <div id="journey-timeline-container" class="relative mt-14 sm:mt-20">
            {{-- Background Dashed Line --}}
            <div
                class="absolute left-5 md:left-1/2 top-0 bottom-0 w-0.5 md:-translate-x-1/2 border-l-2 border-dashed border-rose-200"
                aria-hidden="true"
            ></div>

            {{-- Animated Scroll Progress Line --}}
            <div
                id="journey-progress-line"
                class="absolute left-5 md:left-1/2 top-0 w-1 md:-translate-x-1/2 rounded-full bg-gradient-to-b from-rose-400 via-pink-500 to-purple-400 shadow-[0_0_12px_rgba(236,72,153,0.45)]"
                style="height: 0%;"
                aria-hidden="true"
            ></div>

            {{-- Traveling Heart Marker --}}
            <div
                id="journey-traveler-heart"
                class="pointer-events-none absolute left-5 md:left-1/2 -translate-x-1/2 -translate-y-1/2 z-20 inline-flex items-center justify-center w-8 h-8 rounded-full bg-white text-rose-500 shadow-md border border-rose-200 transition-transform"
                style="top: 0%;"
                aria-hidden="true"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
            </div>

            <div class="space-y-12 sm:space-y-16">
                @foreach ($story['timeline'] as $index => $item)
                    @php
                        $isEven = $index % 2 === 0;
                    @endphp
                    <article
                        class="relative pl-14 md:pl-0 md:grid md:grid-cols-2 md:gap-12 items-center"
                        data-journey-item
                        data-reveal
                    >
                        {{-- Milestone Node Dot --}}
                        <span
                            class="absolute left-5 md:left-1/2 top-8 -translate-x-1/2 z-10 flex items-center justify-center w-5 h-5 rounded-full bg-white border-2 border-rose-400 shadow-sm"
                            aria-hidden="true"
                        >
                            <span class="w-2 h-2 rounded-full bg-rose-400"></span>
                        </span>

                        {{-- Scrapbook Card --}}
                        <div class="{{ $isEven ? 'md:col-start-1 md:pr-4' : 'md:col-start-2 md:pl-4' }}">
                            <div class="scrapbook-card relative rounded-3xl p-5 sm:p-6 border border-rose-100/90 transition-transform duration-300 hover:-translate-y-1">
                                <span class="washi-tape" aria-hidden="true"></span>

                                <div class="flex items-center justify-between gap-2 mb-4">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-50 text-rose-600 text-xs font-semibold">
                                        <span>Chapter {{ $item['chapter'] }}</span>
                                    </span>
                                    <span class="text-xs font-medium text-[#8d6282]">
                                        {{ $item['date'] }}
                                    </span>
                                </div>

                                <div class="rounded-2xl overflow-hidden aspect-[16/10] bg-rose-50 mb-4 shadow-inner">
                                    <img
                                        src="{{ $item['image'] }}"
                                        alt="{{ $item['title'] }}"
                                        loading="lazy"
                                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                                    >
                                </div>

                                <p class="text-[11px] uppercase tracking-[0.18em] text-purple-500 font-semibold">
                                    {{ $item['location'] }}
                                </p>
                                <h2 class="mt-1 font-serif text-2xl sm:text-3xl font-semibold text-[#3f1f3a]">
                                    {{ $item['title'] }}
                                </h2>
                                <p class="mt-2.5 text-sm sm:text-base leading-relaxed text-[#6b4464]">
                                    {{ $item['story'] }}
                                </p>

                                <div class="mt-4 pt-3 border-t border-rose-100 flex items-center justify-between">
                                    <span class="font-script text-lg text-rose-400">Memory #{{ $item['chapter'] }}</span>
                                    <button
                                        type="button"
                                        data-cherish-btn
                                        aria-pressed="false"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-rose-50 hover:bg-rose-100 text-rose-600 transition active:scale-95"
                                    >
                                        <span data-cherish-icon>♡</span>
                                        <span data-cherish-label>Cherish</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

<x-chapter-footer :previous-chapter="$previousChapter" :next-chapter="$nextChapter" />
@endsection
