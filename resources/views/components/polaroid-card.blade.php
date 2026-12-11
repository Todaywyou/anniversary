@props([
    'memory',
    'index' => 0,
])

<article
    class="polaroid-card group relative cursor-pointer select-none"
    style="--polaroid-tilt: {{ $memory['tilt'] ?? '0deg' }};"
    data-tilt-card
    data-gallery-item
    data-category="{{ $memory['category'] ?? 'all' }}"
    data-index="{{ $index }}"
    data-title="{{ $memory['title'] }}"
    data-date="{{ $memory['date'] }}"
    data-image="{{ $memory['image'] }}"
    data-caption="{{ $memory['caption'] }}"
    data-story="{{ $memory['story'] }}"
    tabindex="0"
    role="button"
    aria-label="Open memory: {{ $memory['title'] }}"
>
    {{-- Washi tape accent --}}
    <span class="washi-tape" aria-hidden="true"></span>

    <div class="polaroid-inner bg-white rounded-sm p-3 pb-5 sm:p-4 sm:pb-6 shadow-xl shadow-rose-950/10 border border-rose-100/80 transition-all duration-300">
        <div class="relative aspect-[4/3] overflow-hidden rounded-[2px] bg-rose-50">
            <img
                src="{{ $memory['image'] }}"
                alt="{{ $memory['title'] }}"
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
            >
            <div class="polaroid-sheen pointer-events-none absolute inset-0"></div>
            <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded-full text-[10px] font-medium bg-black/45 text-white backdrop-blur-xs opacity-0 group-hover:opacity-100 transition-opacity">
                View Story
            </span>
        </div>

        <div class="pt-3.5 px-1 text-center">
            <p class="font-script text-xl sm:text-2xl text-[#4a2644] leading-snug">
                {{ $memory['title'] }}
            </p>
            <p class="mt-1 text-xs text-[#8d6180] line-clamp-2">
                {{ $memory['caption'] }}
            </p>
            <span class="mt-2 inline-block text-[10px] uppercase tracking-[0.18em] text-rose-400 font-medium">
                {{ $memory['date'] }}
            </span>
        </div>
    </div>
</article>
