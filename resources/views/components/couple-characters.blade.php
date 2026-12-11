@props([
    'variant' => 'welcome', // 'welcome' or 'beginning'
    'personOneName' => 'You',
    'personTwoName' => 'Me',
])

<div
    class="couple-stage relative w-full mx-auto select-none {{ $variant === 'welcome' ? 'max-w-3xl h-56 sm:h-68 md:h-72' : 'max-w-2xl h-52 sm:h-60' }}"
    data-couple-stage="{{ $variant }}"
>
    {{-- Soft ground glow / path --}}
    <div class="absolute inset-x-6 bottom-5 h-7 rounded-full bg-gradient-to-r from-transparent via-rose-300/25 to-transparent blur-md"></div>
    <div class="absolute inset-x-10 bottom-6 h-px bg-gradient-to-r from-transparent via-rose-200/45 to-transparent"></div>

    {{-- Blooming Hearts & Petals Container at meeting center --}}
    <div class="meeting-bloom-layer pointer-events-none absolute left-1/2 bottom-24 -translate-x-1/2 w-64 h-64" aria-hidden="true">
        <div class="meeting-halo absolute inset-4 rounded-full bg-radial from-rose-300/60 via-pink-300/20 to-transparent blur-xl opacity-0 scale-50"></div>
        {{-- Center blooming heart --}}
        <svg class="meeting-core-heart absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-16 h-16 text-rose-400 drop-shadow-[0_0_18px_rgba(251,113,133,0.9)] opacity-0 scale-0" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
        </svg>
        <div class="meeting-burst-particles absolute inset-0"></div>
    </div>

    {{-- Left Character --}}
    <div
        class="character-actor character-left absolute bottom-6 left-1/2 w-28 sm:w-32 -translate-x-1/2"
        data-char="left"
        aria-label="{{ $personOneName }}"
    >
        <div class="char-notice-spark opacity-0 absolute -top-5 left-1/2 -translate-x-1/2 text-rose-300">
            <svg class="w-5 h-5 drop-shadow" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </div>
        <svg viewBox="0 0 120 175" class="w-full h-auto overflow-visible drop-shadow-[0_10px_18px_rgba(25,10,35,0.4)]">
            {{-- Shadow --}}
            <ellipse cx="60" cy="166" rx="22" ry="5" fill="rgba(18,8,28,0.35)"/>
            {{-- Back leg --}}
            <g class="char-leg-back" style="transform-origin: 54px 118px;">
                <path d="M51 118 L47 156 L55 158 L59 118 Z" fill="#3a284f"/>
                <ellipse cx="52" cy="160" rx="8" ry="4.5" fill="#231433"/>
            </g>
            {{-- Front leg --}}
            <g class="char-leg-front" style="transform-origin: 64px 118px;">
                <path d="M60 118 L63 156 L71 156 L68 118 Z" fill="#4c3566"/>
                <ellipse cx="68" cy="159" rx="8" ry="4.5" fill="#2b193d"/>
            </g>
            {{-- Back arm --}}
            <g class="char-arm-back" style="transform-origin: 50px 76px;">
                <path d="M47 76 Q38 96 42 112" stroke="#533873" stroke-width="9" stroke-linecap="round" fill="none"/>
                <circle cx="42" cy="113" r="4.5" fill="#ffd9cc"/>
            </g>
            {{-- Torso / Jacket --}}
            <path d="M42 72 Q60 66 78 72 L82 122 Q60 126 39 122 Z" fill="#6b4b8b"/>
            <path d="M54 71 L66 71 L63 118 L57 118 Z" fill="#fff3f7" opacity="0.88"/>
            {{-- Cozy Scarf --}}
            <path d="M46 66 Q60 76 74 66 Q72 78 60 79 Q48 78 46 66 Z" fill="#f48fb1"/>
            <path class="char-scarf" d="M48 72 Q42 86 38 96" stroke="#f06292" stroke-width="7" stroke-linecap="round" fill="none"/>
            {{-- Head --}}
            <g class="char-head" style="transform-origin: 60px 58px;">
                <circle cx="60" cy="44" r="20" fill="#ffe1d6"/>
                {{-- Hair --}}
                <path d="M39 43 Q40 20 62 20 Q82 22 81 44 Q74 32 60 32 Q48 33 39 43 Z" fill="#2d1a38"/>
                <path d="M41 38 Q48 28 57 32" stroke="#472b59" stroke-width="3" stroke-linecap="round" fill="none"/>
                {{-- Soft eye & blush --}}
                <circle cx="67" cy="45" r="2.1" fill="#2c1736"/>
                <ellipse class="char-blush opacity-40" cx="69" cy="51" rx="4.2" ry="2.2" fill="#f48fb1"/>
                <path d="M62 54 Q66 57 70 54" stroke="#c96b86" stroke-width="1.8" stroke-linecap="round" fill="none"/>
            </g>
            {{-- Front arm --}}
            <g class="char-arm-front" style="transform-origin: 68px 76px;">
                <path d="M69 76 Q78 95 79 111" stroke="#7c5aa1" stroke-width="9" stroke-linecap="round" fill="none"/>
                <circle cx="80" cy="112" r="4.8" fill="#ffe1d6"/>
            </g>
        </svg>
    </div>

    {{-- Right Character --}}
    <div
        class="character-actor character-right absolute bottom-6 left-1/2 w-28 sm:w-32 -translate-x-1/2"
        data-char="right"
        aria-label="{{ $personTwoName }}"
    >
        <div class="char-notice-spark opacity-0 absolute -top-5 left-1/2 -translate-x-1/2 text-pink-300">
            <svg class="w-5 h-5 drop-shadow" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </div>
        <svg viewBox="0 0 120 175" class="w-full h-auto overflow-visible drop-shadow-[0_10px_18px_rgba(25,10,35,0.4)]">
            {{-- Shadow --}}
            <ellipse cx="60" cy="166" rx="22" ry="5" fill="rgba(18,8,28,0.35)"/>
            {{-- Back leg --}}
            <g class="char-leg-back" style="transform-origin: 65px 124px;">
                <path d="M62 124 L65 156 L72 156 L69 124 Z" fill="#f7d6e0"/>
                <ellipse cx="67" cy="159" rx="7.5" ry="4" fill="#d86b92"/>
            </g>
            {{-- Front leg --}}
            <g class="char-leg-front" style="transform-origin: 55px 124px;">
                <path d="M51 124 L48 156 L55 156 L58 124 Z" fill="#ffe6ee"/>
                <ellipse cx="50" cy="159" rx="7.5" ry="4" fill="#e87ca3"/>
            </g>
            {{-- Back arm --}}
            <g class="char-arm-back" style="transform-origin: 70px 78px;">
                <path d="M72 78 Q80 96 77 111" stroke="#e480a4" stroke-width="8" stroke-linecap="round" fill="none"/>
                <circle cx="77" cy="112" r="4.5" fill="#ffe1d6"/>
            </g>
            {{-- Flowy Dress / Coat --}}
            <path d="M44 74 Q60 68 75 74 L86 132 Q60 138 34 132 Z" fill="#f08cae"/>
            <path d="M49 74 Q60 70 71 74 L74 98 Q60 101 46 98 Z" fill="#fff4f8" opacity="0.72"/>
            {{-- Flowing Hair Back --}}
            <path class="char-scarf" d="M66 36 Q84 48 82 76 Q72 80 62 72 Z" fill="#3a2045"/>
            {{-- Head --}}
            <g class="char-head" style="transform-origin: 58px 58px;">
                <circle cx="58" cy="46" r="19" fill="#ffe3d8"/>
                {{-- Hair Front & Bow --}}
                <path d="M39 46 Q40 23 60 23 Q79 25 78 48 Q69 34 55 34 Q45 36 39 46 Z" fill="#3a2045"/>
                <circle cx="72" cy="31" r="4.5" fill="#ffd1e0"/>
                {{-- Soft eye & blush --}}
                <circle cx="50" cy="47" r="2.1" fill="#2c1736"/>
                <ellipse class="char-blush opacity-45" cx="48" cy="53" rx="4.2" ry="2.2" fill="#f06292"/>
                <path d="M47 56 Q51 59 55 56" stroke="#c96b86" stroke-width="1.8" stroke-linecap="round" fill="none"/>
            </g>
            {{-- Front arm --}}
            <g class="char-arm-front" style="transform-origin: 50px 78px;">
                <path d="M49 78 Q41 96 40 112" stroke="#f5a2be" stroke-width="8" stroke-linecap="round" fill="none"/>
                <circle cx="40" cy="113" r="4.6" fill="#ffe3d8"/>
            </g>
        </svg>
    </div>
</div>
