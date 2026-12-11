@extends('layouts.app')

@section('title', 'Our Memories · ' . $story['site_title'])

@section('content')
<section class="pt-28 sm:pt-32 pb-16 px-4 sm:px-6">
    <div class="mx-auto max-w-6xl">
        {{-- Header --}}
        <div class="text-center max-w-2xl mx-auto" data-reveal>
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-rose-100/90 text-rose-700 text-xs font-medium tracking-[0.18em] uppercase border border-rose-200">
                Chapter III · Polaroid Scrapbook
            </span>
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl md:text-6xl font-semibold text-[#3f1f3a]">
                Our Memories
            </h1>
            <p class="mt-3 text-base sm:text-lg text-[#7c5372]">
                Snapshots of laughter, quiet evenings, and moments we kept close. Tap any polaroid to read its story.
            </p>
        </div>

        {{-- Category Filter Pills --}}
        <div class="mt-8 flex flex-wrap items-center justify-center gap-2" data-reveal>
            @php
                $filters = [
                    'all' => 'All Memories',
                    'milestones' => 'Milestones',
                    'dates' => 'Dates',
                    'adventures' => 'Adventures',
                    'cozy' => 'Cozy Days',
                ];
            @endphp
            @foreach ($filters as $key => $label)
                <button
                    type="button"
                    data-gallery-filter="{{ $key }}"
                    class="gallery-filter-btn px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition-all {{ $key === 'all' ? 'bg-gradient-to-r from-rose-500 to-pink-500 text-white shadow-md' : 'glass-panel text-[#653b5e] hover:bg-white border border-rose-200/70' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        {{-- Organic Scrapbook Polaroid Grid --}}
        <div
            id="memories-grid"
            class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-7 items-start"
        >
            @foreach ($story['gallery'] as $index => $memory)
                <div class="{{ $index % 2 === 1 ? 'sm:mt-6' : '' }}">
                    <x-polaroid-card :memory="$memory" :index="$index" />
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Fullscreen Dreamy Lightbox Modal --}}
<div
    id="memory-lightbox"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6 bg-[#241122]/70 backdrop-blur-md opacity-0 transition-opacity duration-300"
    role="dialog"
    aria-modal="true"
    aria-labelledby="lightbox-title"
>
    <div class="relative w-full max-w-3xl rounded-3xl bg-[#fffafa] shadow-2xl border border-rose-100 overflow-hidden transform scale-95 transition-transform duration-300" id="lightbox-dialog">
        <button
            id="lightbox-close"
            type="button"
            aria-label="Close memory lightbox"
            class="absolute top-4 right-4 z-20 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-[#4b2342] shadow-md flex items-center justify-center transition active:scale-95"
        >
            ✕
        </button>

        <div class="grid md:grid-cols-12">
            <div class="md:col-span-7 bg-rose-50 aspect-[4/3] md:aspect-auto md:min-h-[360px]">
                <img id="lightbox-image" src="" alt="" class="w-full h-full object-cover">
            </div>
            <div class="md:col-span-5 p-6 sm:p-8 flex flex-col justify-between bg-gradient-to-b from-white to-rose-50/60">
                <div>
                    <span id="lightbox-date" class="text-[11px] uppercase tracking-[0.2em] text-rose-500 font-semibold"></span>
                    <h2 id="lightbox-title" class="mt-2 font-serif text-3xl font-semibold text-[#3f1f3a]"></h2>
                    <p id="lightbox-caption" class="mt-2 font-script text-xl text-rose-500"></p>
                    <p id="lightbox-story" class="mt-4 text-sm sm:text-base leading-relaxed text-[#6b4464]"></p>
                </div>

                <div class="mt-6 pt-4 border-t border-rose-100 flex items-center justify-between">
                    <button
                        id="lightbox-prev"
                        type="button"
                        class="px-4 py-2 rounded-full text-xs font-medium bg-rose-50 hover:bg-rose-100 text-rose-700 transition"
                    >
                        ← Prev
                    </button>
                    <span id="lightbox-counter" class="text-xs text-[#8e6383]"></span>
                    <button
                        id="lightbox-next"
                        type="button"
                        class="px-4 py-2 rounded-full text-xs font-medium bg-rose-50 hover:bg-rose-100 text-rose-700 transition"
                    >
                        Next →
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<x-chapter-footer :previous-chapter="$previousChapter" :next-chapter="$nextChapter" />
@endsection
