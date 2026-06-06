<section class="relative min-h-screen flex items-center bg-gradient-to-br from-navy-dark via-navy to-navy-dark overflow-hidden">
    <div class="max-w-7xl mx-auto px-5 w-full grid md:grid-cols-2 gap-8 pt-24">
        <div>
            <p class="text-primary text-xs font-bold tracking-[0.3em] mb-4">— {{ setting('tagline') }}</p>
            <h1 id="hero-title" class="text-white text-5xl md:text-6xl font-black leading-tight mb-4">{{ setting('company_name') }}</h1>
            <p class="text-white/60 mb-8 max-w-md">Berpengalaman sejak 2006 dalam pekerjaan sipil, konstruksi & sewa alat berat di seluruh Indonesia.</p>
            <div class="flex gap-3">
                <a href="#services" class="bg-primary text-black px-6 py-3 rounded font-bold">{{ __('messages.hero.cta_services') }}</a>
                <a href="#contact" class="border border-white/30 text-white px-6 py-3 rounded">{{ __('messages.hero.cta_contact') }}</a>
            </div>
            <div class="flex gap-8 mt-12">
                @foreach(['years'=>'stat_years','projects'=>'stat_projects','clients'=>'stat_clients','services'=>'stat_services'] as $label=>$key)
                    <div>
                        <div class="text-primary text-3xl font-black counter" data-target="{{ setting($key) }}">0</div>
                        <div class="text-white/50 text-xs">{{ __('messages.stats.'.$label) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
