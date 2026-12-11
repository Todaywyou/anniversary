@extends('layouts.app')

@section('title', 'Love Games · ' . $story['site_title'])

@section('content')
<section class="pt-28 sm:pt-32 pb-16 px-4 sm:px-6">
    <div class="mx-auto max-w-6xl">
        {{-- Header --}}
        <div class="text-center max-w-2xl mx-auto" data-reveal>
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-rose-100/90 text-rose-700 text-xs font-medium tracking-[0.18em] uppercase border border-rose-200">
                Chapter V · Interactive Arcade
            </span>
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl md:text-6xl font-semibold text-[#3f1f3a]">
                Our Love Games
            </h1>
            <p class="mt-3 text-base sm:text-lg text-[#7c5372]">
                Four little games made just for us—play, laugh, beat each other's scores, and unlock sweet messages along the way.
            </p>
        </div>

        {{-- Four Attractive Game Selector Cards --}}
        <div
            id="games-hub-grid"
            class="mt-10 grid sm:grid-cols-2 lg:grid-cols-4 gap-5 {{ $activeGame ? 'hidden' : '' }}"
        >
            @php
                $gameCards = [
                    [
                        'slug' => 'quiz',
                        'badge' => 'Game 01 · Quiz',
                        'title' => $story['games']['quiz']['title'],
                        'desc' => $story['games']['quiz']['description'],
                        'gradient' => 'from-rose-400 to-pink-500',
                        'best_key' => 'best-quiz',
                        'icon' => 'M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                    ],
                    [
                        'slug' => 'memory',
                        'badge' => 'Game 02 · Cards',
                        'title' => $story['games']['memory']['title'],
                        'desc' => $story['games']['memory']['description'],
                        'gradient' => 'from-purple-400 to-pink-500',
                        'best_key' => 'best-memory',
                        'icon' => 'M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z',
                    ],
                    [
                        'slug' => 'catch',
                        'badge' => 'Game 03 · Arcade',
                        'title' => $story['games']['catch']['title'],
                        'desc' => $story['games']['catch']['description'],
                        'gradient' => 'from-pink-500 to-amber-400',
                        'best_key' => 'best-catch',
                        'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
                    ],
                    [
                        'slug' => 'puzzle',
                        'badge' => 'Game 04 · Puzzle',
                        'title' => $story['games']['puzzle']['title'],
                        'desc' => $story['games']['puzzle']['description'],
                        'gradient' => 'from-fuchsia-400 to-purple-500',
                        'best_key' => 'best-puzzle',
                        'icon' => 'M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z',
                    ],
                ];
            @endphp

            @foreach ($gameCards as $card)
                <a
                    href="{{ route('games.show', $card['slug']) }}"
                    data-story-link
                    data-game-launch="{{ $card['slug'] }}"
                    class="group glass-panel rounded-3xl p-6 border border-white/90 shadow-xl shadow-rose-900/10 flex flex-col justify-between hover:-translate-y-2 hover:shadow-2xl hover:shadow-rose-500/15 transition-all duration-300"
                    data-reveal
                >
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-gradient-to-br {{ $card['gradient'] }} text-white shadow-md group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}"/>
                                </svg>
                            </span>
                            <span
                                data-game-best="{{ $card['best_key'] }}"
                                class="text-[11px] font-medium px-2.5 py-1 rounded-full bg-rose-50 text-rose-600 border border-rose-100"
                            >
                                Ready to Play
                            </span>
                        </div>

                        <p class="mt-5 text-[11px] uppercase tracking-[0.18em] text-rose-500 font-semibold">
                            {{ $card['badge'] }}
                        </p>
                        <h2 class="mt-1 font-serif text-2xl font-semibold text-[#3f1f3a] group-hover:text-rose-600 transition-colors">
                            {{ $card['title'] }}
                        </h2>
                        <p class="mt-2 text-sm text-[#76506e] leading-relaxed">
                            {{ $card['desc'] }}
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-rose-100 flex items-center justify-between text-xs font-semibold text-rose-600">
                        <span>Play Now</span>
                        <span class="transition-transform group-hover:translate-x-1">→</span>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Active Game Arena --}}
        <div
            id="game-arena-wrapper"
            data-active-game="{{ $activeGame ?? '' }}"
            class="mt-8 {{ $activeGame ? '' : 'hidden' }}"
        >
            {{-- Game Switcher Bar --}}
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <a
                    href="{{ route('games') }}"
                    data-story-link
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-panel border border-rose-200 text-xs sm:text-sm font-medium text-[#5c3254] hover:bg-white transition"
                >
                    <span>←</span>
                    <span>All 4 Love Games</span>
                </a>

                <div class="flex flex-wrap items-center gap-1.5">
                    @foreach (['quiz' => 'Quiz', 'memory' => 'Memory Match', 'catch' => 'Catch Hearts', 'puzzle' => 'Love Puzzle'] as $slug => $label)
                        <a
                            href="{{ route('games.show', $slug) }}"
                            data-story-link
                            class="px-3.5 py-1.5 rounded-full text-xs font-medium transition {{ $activeGame === $slug ? 'bg-gradient-to-r from-rose-500 to-pink-500 text-white shadow-sm' : 'glass-panel text-[#694061] hover:bg-white' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Render Active Game Partial --}}
            @if ($activeGame === 'quiz')
                @include('games.quiz')
            @elseif ($activeGame === 'memory')
                @include('games.memory')
            @elseif ($activeGame === 'catch')
                @include('games.catch')
            @elseif ($activeGame === 'puzzle')
                @include('games.puzzle')
            @endif
        </div>
    </div>
</section>

<x-chapter-footer :previous-chapter="$previousChapter" :next-chapter="$nextChapter" />
@endsection
