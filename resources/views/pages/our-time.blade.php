@extends('layouts.app')

@section('title', 'Our Time · ' . $story['site_title'])

@section('content')
<section class="pt-28 sm:pt-32 pb-16 px-4 sm:px-6">
    <div class="mx-auto max-w-5xl text-center">
        <div data-reveal>
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-purple-100/90 text-purple-800 text-xs font-medium tracking-[0.18em] uppercase border border-purple-200">
                Chapter IV · Real-Time Counter
            </span>
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl md:text-6xl font-semibold text-[#3f1f3a]">
                Every Second With You Is Worth Remembering.
            </h1>
            <p class="mt-3 max-w-xl mx-auto text-base sm:text-lg text-[#7c5372]">
                {{ $story['our_time']['subtitle'] }}
            </p>
        </div>

        {{-- Start Date Pill --}}
        <div class="mt-6 inline-flex flex-wrap items-center justify-center gap-3 px-5 py-2.5 rounded-full glass-panel border border-rose-200/80 shadow-sm text-sm text-[#582e50]" data-reveal>
            <span>Together Since:</span>
            <strong id="our-time-start-label" class="font-semibold text-rose-600">
                {{ $story['dates']['relationship_start_display'] }}
            </strong>
        </div>

        {{-- Live Counter Grid: Years, Months, Days, Hours, Minutes, Seconds --}}
        <div
            id="our-time-counter"
            data-start-date="{{ $story['dates']['relationship_start'] }}"
            class="mt-10 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-5"
            data-reveal
        >
            @php
                $units = [
                    ['id' => 'years', 'label' => 'Years'],
                    ['id' => 'months', 'label' => 'Months'],
                    ['id' => 'days', 'label' => 'Days'],
                    ['id' => 'hours', 'label' => 'Hours'],
                    ['id' => 'minutes', 'label' => 'Minutes'],
                    ['id' => 'seconds', 'label' => 'Seconds'],
                ];
            @endphp
            @foreach ($units as $unit)
                <div class="glass-panel rounded-3xl p-5 sm:p-6 border border-white/90 shadow-xl shadow-rose-900/10 flex flex-col items-center justify-center hover:-translate-y-1 transition-transform">
                    <span
                        id="counter-{{ $unit['id'] }}"
                        class="font-serif text-4xl sm:text-5xl font-bold bg-gradient-to-br from-rose-500 to-purple-600 bg-clip-text text-transparent tabular-nums"
                    >
                        00
                    </span>
                    <span class="mt-2 text-xs uppercase tracking-[0.2em] text-[#7f5375] font-semibold">
                        {{ $unit['label'] }}
                    </span>
                </div>
            @endforeach
        </div>

        {{-- Secondary Meaningful Totals --}}
        <div class="mt-8 grid sm:grid-cols-3 gap-4 max-w-3xl mx-auto" data-reveal>
            <div class="glass-panel rounded-2xl p-4 border border-white/80">
                <span class="block text-xs uppercase tracking-widest text-[#8f6484]">Total Days Together</span>
                <span id="counter-total-days" class="mt-1 block font-serif text-2xl font-semibold text-[#472240] tabular-nums">0</span>
            </div>
            <div class="glass-panel rounded-2xl p-4 border border-white/80">
                <span class="block text-xs uppercase tracking-widest text-[#8f6484]">Total Hours Shared</span>
                <span id="counter-total-hours" class="mt-1 block font-serif text-2xl font-semibold text-[#472240] tabular-nums">0</span>
            </div>
            <div class="glass-panel rounded-2xl p-4 border border-white/80">
                <span class="block text-xs uppercase tracking-widest text-[#8f6484]">Total Minutes Together</span>
                <span id="counter-total-minutes" class="mt-1 block font-serif text-2xl font-semibold text-[#472240] tabular-nums">0</span>
            </div>
        </div>

        {{-- Live Customizable Start Date Preview --}}
        <div class="mt-12 mx-auto max-w-xl glass-panel rounded-3xl p-6 border border-rose-200/80 shadow-lg text-left" data-reveal>
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="font-serif text-2xl font-semibold text-[#3f1f3a]">Try Your Relationship Date</h2>
                    <p class="mt-1 text-xs sm:text-sm text-[#785070]">
                        Preview any start date right here in your browser. To save it permanently for everyone, update <code class="px-1.5 py-0.5 rounded bg-rose-100/80 text-rose-700 text-xs">dates.relationship_start</code> in <code class="px-1.5 py-0.5 rounded bg-rose-100/80 text-rose-700 text-xs">config/anniversary.php</code>.
                    </p>
                </div>
            </div>

            <div class="mt-4 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <input
                    id="custom-start-date-input"
                    type="datetime-local"
                    aria-label="Preview custom relationship start date"
                    class="flex-1 rounded-2xl border border-rose-200 bg-white/90 px-4 py-2.5 text-sm text-[#42203c] focus:outline-none focus:ring-2 focus:ring-rose-400"
                >
                <button
                    id="apply-custom-date-btn"
                    type="button"
                    class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-rose-500 to-pink-500 text-white text-sm font-medium shadow-md hover:shadow-lg active:scale-95 transition"
                >
                    Preview Date
                </button>
                <button
                    id="reset-custom-date-btn"
                    type="button"
                    class="px-4 py-2.5 rounded-2xl bg-white hover:bg-rose-50 text-[#683d60] border border-rose-200 text-sm font-medium transition"
                >
                    Reset
                </button>
            </div>
        </div>
    </div>
</section>

<x-chapter-footer :previous-chapter="$previousChapter" :next-chapter="$nextChapter" />
@endsection
