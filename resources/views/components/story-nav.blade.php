@props([
    'chapters',
    'currentRoute',
    'couple',
    'anniversaryLabel' => 'Anniversary Edition',
])

@php
    $isWelcome = $currentRoute === 'home';
@endphp

<header
    id="story-navbar"
    data-welcome-mode="{{ $isWelcome ? 'true' : 'false' }}"
    class="fixed top-0 inset-x-0 z-40 transition-all duration-500 px-3 sm:px-6 pt-3 sm:pt-4 pointer-events-none"
>
    <div class="mx-auto max-w-6xl pointer-events-auto">
        <nav
            aria-label="Story Chapters"
            class="glass-nav flex items-center justify-between gap-3 rounded-full px-4 py-2.5 sm:px-5 shadow-lg shadow-rose-950/10 transition-all duration-500"
        >
            {{-- Couple Brand --}}
            <a
                href="{{ route('home') }}"
                data-story-link
                class="flex items-center gap-2.5 group shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400 rounded-full pr-2"
            >
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-br from-rose-400 to-purple-400 text-white shadow-sm group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                    </svg>
                </span>
                <div class="leading-tight">
                    <span class="block font-serif text-base sm:text-lg font-semibold tracking-tight nav-brand-title">
                        {{ $couple['display_names'] }}
                    </span>
                    <span class="hidden sm:block text-[10px] uppercase tracking-[0.2em] nav-brand-sub opacity-75">
                        {{ $anniversaryLabel }}
                    </span>
                </div>
            </a>

            {{-- Desktop Chapter Links --}}
            <ul class="hidden lg:flex items-center gap-1">
                @foreach ($chapters as $chapter)
                    @php
                        $active = $chapter['route'] === $currentRoute;
                    @endphp
                    <li>
                        <a
                            href="{{ route($chapter['route']) }}"
                            data-story-link
                            data-nav-route="{{ $chapter['route'] }}"
                            @class([
                                'nav-pill px-3 py-1.5 rounded-full text-xs font-medium tracking-wide transition-all duration-300 inline-flex items-center gap-1.5',
                                'is-active' => $active,
                            ])
                            aria-current="{{ $active ? 'page' : 'false' }}"
                        >
                            <span class="opacity-60 font-mono text-[10px]">{{ $chapter['number'] }}</span>
                            <span>{{ $chapter['short'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>

            {{-- Mobile Menu Toggle --}}
            <div class="flex items-center gap-2 lg:hidden">
                <span id="mobile-chapter-indicator" class="text-xs font-medium px-2.5 py-1 rounded-full bg-rose-500/15 text-rose-700 dark-mode-chip">
                    @foreach ($chapters as $chapter)
                        @if ($chapter['route'] === $currentRoute)
                            {{ $chapter['short'] }}
                        @endif
                    @endforeach
                </span>
                <button
                    id="mobile-nav-toggle"
                    type="button"
                    aria-expanded="false"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Toggle chapter menu"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-white/70 hover:bg-white text-[#4b2342] shadow-sm transition active:scale-95"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                </button>
            </div>
        </nav>

        {{-- Mobile Chapter Drawer --}}
        <div
            id="mobile-nav-drawer"
            class="hidden lg:hidden mt-2 rounded-3xl glass-panel p-3 shadow-xl border border-white/60"
        >
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                @foreach ($chapters as $chapter)
                    @php
                        $active = $chapter['route'] === $currentRoute;
                    @endphp
                    <a
                        href="{{ route($chapter['route']) }}"
                        data-story-link
                        data-nav-route="{{ $chapter['route'] }}"
                        @class([
                            'mobile-nav-pill px-3 py-2.5 rounded-2xl text-xs font-medium flex items-center gap-2 transition',
                            'is-active' => $active,
                        ])
                    >
                        <span class="text-[10px] font-mono opacity-60">{{ $chapter['number'] }}</span>
                        <span class="truncate">{{ $chapter['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</header>
