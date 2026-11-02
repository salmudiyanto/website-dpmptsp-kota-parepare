@props([
    'badge' => null,
    'badgeColor' => 'blue',
    'title' => '',
    'subtitle' => null,
    'centered' => true,
    'light' => false,
])

@php
    $badgeColors = [
        'blue' => 'bg-blue-50 text-blue-700 border-blue-200/60',
        'amber' => 'bg-amber-50 text-amber-700 border-amber-200/60',
        'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-200/60',
        'indigo' => 'bg-indigo-50 text-indigo-700 border-indigo-200/60',
        'purple' => 'bg-purple-50 text-purple-700 border-purple-200/60',
        'white' => 'bg-white/20 text-white border-white/30 backdrop-blur-sm',
    ];
    $selectedBadge = $badgeColors[$badgeColor] ?? $badgeColors['blue'];
@endphp

<div data-reveal="fade-up" class="{{ $centered ? 'text-center mx-auto' : 'text-left' }} max-w-3xl mb-10 sm:mb-14">
    @if($badge)
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold tracking-wide uppercase border mb-3 {{ $selectedBadge }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $light ? 'bg-amber-400' : 'bg-blue-600' }}"></span>
            {{ $badge }}
        </span>
    @endif

    <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight {{ $light ? 'text-white' : 'text-slate-900' }} leading-tight">
        {!! $title !!}
    </h2>

    @if($subtitle)
        <p class="mt-3 sm:mt-4 text-sm sm:text-base md:text-lg {{ $light ? 'text-blue-100' : 'text-slate-600' }} leading-relaxed">
            {{ $subtitle }}
        </p>
    @endif
</div>
