@props([
    'title' => '',
    'subtitle' => null,
    'breadcrumb' => []
])

<div class="relative pt-28 pb-12 sm:pt-36 sm:pb-16 bg-gradient-to-b from-blue-50/70 via-slate-50/50 to-white border-b border-slate-100 overflow-hidden">
  <!-- Subtle ambient decoration for detail pages -->
  <div class="absolute -top-16 right-1/4 w-72 h-72 bg-blue-500/5 rounded-full blur-3xl pointer-events-none ambient-orb"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 relative z-10">
    
    <!-- Breadcrumb -->
    @if(count($breadcrumb) > 0)
      <nav class="hero-stagger flex items-center gap-2 text-xs font-semibold text-slate-500 mb-4" style="--stagger-delay: 80ms;" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-blue-700 transition">Beranda</a>
        @foreach($breadcrumb as $label => $url)
          <span>/</span>
          @if($url)
            <a href="{{ $url }}" class="hover:text-blue-700 transition">{{ $label }}</a>
          @else
            <span class="text-blue-700 font-bold">{{ $label }}</span>
          @endif
        @endforeach
      </nav>
    @endif

    <h1 class="hero-stagger text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight text-slate-900 leading-tight" style="--stagger-delay: 150ms;">
      {{ $title }}
    </h1>

    @if($subtitle)
      <p class="hero-stagger mt-3 sm:mt-4 text-sm sm:text-base md:text-lg text-slate-600 leading-relaxed max-w-3xl" style="--stagger-delay: 230ms;">
        {{ $subtitle }}
      </p>
    @endif

  </div>
</div>
