@php
  $faqs = isset($faqs) && is_countable($faqs) && count($faqs) > 0 ? $faqs : \App\Models\Faq::active()->get();
@endphp

<!-- SECTION 12: FAQ (Accordion Native <details>/<summary> & Schema JSON-LD) -->
<section id="faq" class="py-16 sm:py-24 bg-slate-50 relative border-t border-slate-100">
  <div class="max-w-4xl mx-auto px-4 sm:px-8 lg:px-12">
    
    <x-section-header 
      badge="Tanya Jawab Pelayanan" 
      badgeColor="purple"
      title="Pertanyaan yang Sering Diajukan"
      subtitle="Temukan jawaban cepat atas pertanyaan mendasar terkait legalitas NIB, persyaratan izin, retribusi, dan prosedur pengaduan."
    />

    <!-- Accordion Native List -->
    <div class="mt-10 space-y-4">
      @forelse($faqs as $index => $faq)
        <details data-reveal="fade-up" data-reveal-delay="{{ $index * 70 }}" class="group bg-white rounded-2xl border border-slate-200/90 shadow-sm transition-all duration-200 open:shadow-md open:border-blue-300">
          <summary class="flex items-center justify-between p-5 sm:p-6 cursor-pointer list-none select-none font-bold text-sm sm:text-base text-slate-900 group-hover:text-blue-700 transition-colors">
            <span class="flex items-center gap-3">
              <span class="w-6 h-6 rounded-full bg-blue-50 text-blue-700 font-extrabold text-xs flex items-center justify-center shrink-0">
                {{ $index + 1 }}
              </span>
              <span>{{ $faq['pertanyaan'] }}</span>
            </span>
            <span class="ml-4 w-7 h-7 rounded-full bg-slate-100 flex items-center justify-center shrink-0 group-open:rotate-180 transition-transform duration-200 text-slate-500">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </span>
          </summary>
          <div class="px-5 pb-6 pt-0 sm:px-6 sm:pb-6 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100 mt-2 pt-4">
            {{ $faq['jawaban'] }}
          </div>
        </details>
      @empty
        <div class="py-14 text-center bg-white border border-dashed border-slate-200 rounded-3xl">
          <p class="text-sm font-semibold text-slate-600">Belum ada pertanyaan yang tersedia.</p>
        </div>
      @endforelse
    </div>

    <!-- Bottom Link -->
    <div class="mt-10 text-center">
      <p class="text-xs sm:text-sm text-slate-600">
        Punya pertanyaan khusus yang belum terjawab? 
        <a href="#pengaduan-konsultasi" class="font-bold text-blue-700 hover:text-blue-800 underline">
          Konsultasikan langsung dengan tim helpdesk kami
        </a>
      </p>
    </div>

  </div>
</section>

<!-- JSON-LD FAQPage Schema for Search Engine SEO -->
@if(count($faqs) > 0)
@push('schema')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    @foreach($faqs as $index => $faq)
    {
      "@type": "Question",
      "name": "{{ addslashes($faq['pertanyaan']) }}",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "{{ addslashes($faq['jawaban']) }}"
      }
    }@if(!$loop->last),@endif
    @endforeach
  ]
}
</script>
@endpush
@endif

