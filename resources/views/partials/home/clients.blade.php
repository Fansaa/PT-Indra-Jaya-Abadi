<section class="bg-navy-dark min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <p class="text-white/40 text-xs font-bold tracking-[0.3em] text-center mb-3 uppercase">{{ __('messages.sections.clients') }}</p>
        <h3 class="text-white text-2xl font-black text-center mb-10">{{ __('messages.clients_section.title') }}</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            @foreach([
                ['PT PLN (Persero)','Perusahaan Listrik Negara'],
                ['PT Krakatau Steel','Industri Baja Nasional'],
                ['Indonesia Power','Pembangkit Listrik'],
                ['PT Lestari Banten Energi','Coal Fired Power Plant'],
            ] as [$name, $type])
                <div class="bg-navy/50 border border-white/10 rounded-xl p-5 text-center hover:border-primary/50 transition-colors">
                    <div class="text-white font-bold text-sm mb-1">{{ $name }}</div>
                    <div class="text-white/40 text-xs">{{ $type }}</div>
                </div>
            @endforeach
        </div>
        <div class="border-t border-white/10 pt-8">
            <p class="text-white/30 text-xs font-bold tracking-[0.3em] text-center mb-4 uppercase">{{ __('messages.clients_section.partnership_label') }}</p>
            <div class="flex flex-wrap gap-3 justify-center">
                @foreach([
                    'But. Beijing Power Electrical Company',
                    'The Second Construction Engineering Bireu',
                    'China Harbor Indonesia',
                    'But. CCCC China Harbor Consultant',
                ] as $partner)
                    <div class="bg-navy/30 border border-white/10 rounded-lg px-4 py-2 text-white/50 text-xs">{{ $partner }}</div>
                @endforeach
            </div>
        </div>
    </div>
</section>
