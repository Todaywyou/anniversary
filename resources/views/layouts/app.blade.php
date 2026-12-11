<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fce4ec">

    <title>@yield('title', ($currentChapter['label'] ?? 'Welcome') . ' · ' . ($story['site_title'] ?? 'Our Love Story'))</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="antialiased selection:bg-rose-200 selection:text-rose-950 bg-[#fff8f9] text-[#3a2335] min-h-screen flex flex-col overflow-x-hidden">
    {{-- Global ambient romantic particles (managed cleanly with reduced-motion fallback) --}}
    <div id="ambient-layer" class="pointer-events-none fixed inset-0 z-0 overflow-hidden" aria-hidden="true">
        <div id="ambient-stars" class="absolute inset-0"></div>
        <div id="ambient-petals" class="absolute inset-0"></div>
        <div id="ambient-hearts" class="absolute inset-0"></div>
    </div>

    {{-- Persistent dreamy navigation --}}
    <x-story-nav
        :chapters="$chapters"
        :current-route="$currentRoute"
        :couple="$story['couple']"
        :anniversary-label="$story['anniversary_label']"
    />

    {{-- Page content viewport swapped smoothly by StoryRouter while keeping music playing --}}
    <main id="story-viewport" data-page="{{ $currentRoute }}" class="relative z-10 flex-1 flex flex-col">
        @yield('content')
    </main>

    {{-- Chapter transition curtain --}}
    <div id="chapter-transition-curtain" class="pointer-events-none fixed inset-0 z-50 flex items-center justify-center opacity-0" aria-hidden="true">
        <div class="curtain-backdrop absolute inset-0"></div>
        <div class="curtain-emblem relative flex flex-col items-center gap-3 text-center">
            <span class="curtain-heart inline-flex items-center justify-center w-14 h-14 rounded-full bg-white/80 shadow-lg text-rose-500">
                <svg class="w-7 h-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
            </span>
            <p class="font-serif italic text-lg text-[#4b2342] tracking-wide">Turning the page…</p>
        </div>
    </div>

    {{-- Persistent Background Music Dock (no autoplay before user interaction) --}}
    <x-music-player :music="$story['music']" />

    {{-- Centralized story configuration for frontend modules --}}
    <script id="anniversary-config-data" type="application/json">
        @json($story)
    </script>
</body>
</html>
