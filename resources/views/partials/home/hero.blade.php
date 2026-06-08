<section class="relative min-h-screen flex items-center overflow-hidden">
    {{-- Background image --}}
    <div class="absolute inset-0">
        <picture>
            <source srcset="{{ asset('images/header1.webp') }}" type="image/webp">
            <img id="hero-bg" src="{{ asset('images/header1.jpg') }}" alt="PT Indra Jaya Abadi" class="w-full h-full object-cover scale-110" fetchpriority="high" width="1920" height="1074">
        </picture>
        <div class="absolute inset-0 bg-gradient-to-r from-navy-dark/90 via-navy-dark/70 to-navy-dark/40"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-5 w-full pt-24 pb-16">
        <div class="max-w-2xl">
            <p id="hero-tagline" class="text-primary text-xs font-bold tracking-[0.3em] mb-5 uppercase">{{ __('messages.hero.tagline') }}</p>
            <h1 id="hero-title" class="text-white text-5xl md:text-6xl font-black leading-tight mb-6">
                PT Indra Jaya<br><span class="text-primary">Abadi</span>
            </h1>
            <p id="hero-desc" class="text-white/75 text-base md:text-lg mb-8 leading-relaxed max-w-xl">
                {{ __('messages.hero.description') }}
            </p>
            <div id="hero-btns" class="flex flex-wrap gap-3 mb-14">
                <a href="#services" class="bg-primary text-black px-7 py-3 rounded font-bold hover:bg-yellow-400 transition-colors">{{ __('messages.hero.cta_services') }}</a>
                <a href="#contact" class="border border-white/40 text-white px-7 py-3 rounded hover:bg-white/10 transition-colors">{{ __('messages.hero.cta_contact') }}</a>
            </div>
            <div id="hero-stats" class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-lg">
                @foreach(['years'=>'stat_years','projects'=>'stat_projects','clients'=>'stat_clients','services'=>'stat_services'] as $label=>$key)
                    <div class="text-center">
                        <div class="text-primary text-3xl md:text-4xl font-black counter" data-target="{{ setting($key) }}">0</div>
                        <div class="text-white/70 text-xs mt-1 leading-tight">{{ __('messages.stats.'.$label) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
