<section class="relative min-h-screen flex items-center overflow-hidden">
    {{-- Background image --}}
    <div class="absolute inset-0">
        <img src="{{ asset('images/header1-1024x521.jpg') }}" alt="PT Indra Jaya Abadi" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-navy-dark/90 via-navy-dark/75 to-navy-dark/40"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-5 w-full pt-24 pb-16">
        <div class="max-w-2xl">
            <p class="text-primary text-xs font-bold tracking-[0.3em] mb-5 uppercase">— Civil Work Specialist & Rental Heavy Equipment</p>
            <h1 id="hero-title" class="text-white text-5xl md:text-6xl font-black leading-tight mb-6">
                PT Indra Jaya<br><span class="text-primary">Abadi</span>
            </h1>
            <p class="text-white/75 text-base md:text-lg mb-8 leading-relaxed max-w-xl">
                Perusahaan kontraktor yang bergerak dalam bidang pekerjaan sipil, pengadaan alat berat dan konstruksi yang menawarkan sistem pekerjaan terpadu dan melakukan bisnis di seluruh Indonesia. Berpengalaman sejak 2006 didukung staff management dan teknisi-teknisi terampil.
            </p>
            <div class="flex flex-wrap gap-3 mb-14">
                <a href="#services" class="bg-primary text-black px-7 py-3 rounded font-bold hover:bg-yellow-400 transition-colors">{{ __('messages.hero.cta_services') }}</a>
                <a href="#contact" class="border border-white/40 text-white px-7 py-3 rounded hover:bg-white/10 transition-colors">{{ __('messages.hero.cta_contact') }}</a>
                <a href="{{ url('/about') }}" class="text-white/70 px-4 py-3 hover:text-primary transition-colors text-sm">Tentang Kami →</a>
            </div>
            <div class="grid grid-cols-4 gap-6 max-w-lg">
                @foreach(['years'=>'stat_years','projects'=>'stat_projects','clients'=>'stat_clients','services'=>'stat_services'] as $label=>$key)
                    <div class="text-center">
                        <div class="text-primary text-3xl md:text-4xl font-black counter" data-target="{{ setting($key) }}">0</div>
                        <div class="text-white/50 text-xs mt-1 leading-tight">{{ __('messages.stats.'.$label) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 text-white/30 animate-bounce">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
    </div>
</section>
