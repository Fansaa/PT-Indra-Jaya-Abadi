<section class="bg-navy-dark min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <p class="text-primary text-xs font-bold tracking-[0.3em] text-center mb-4 uppercase">{{ __('messages.sections.clients') }}</p>
        <h3 class="text-white text-4xl md:text-5xl font-black text-center mb-14">{{ __('messages.clients_section.title') }}</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
            @foreach([
                ['PT PLN (Persero)', __('messages.about_page.client_pln_type')],
                ['PT Krakatau Steel', __('messages.about_page.client_steel_type')],
                ['Indonesia Power', __('messages.about_page.client_power_type')],
                ['PT Lestari Banten Energi', __('messages.about_page.client_coal_type')],
            ] as [$name, $type])
                <div class="bg-navy/50 border border-white/10 rounded-2xl p-8 text-center hover:border-primary/50 transition-colors">
                    <div class="text-white font-bold mb-2">{{ $name }}</div>
                    <div class="text-white/60 text-sm">{{ $type }}</div>
                </div>
            @endforeach
        </div>
        <div class="border-t border-white/10 pt-10">
            <p class="text-primary text-xs font-bold tracking-[0.3em] text-center mb-6 uppercase">{{ __('messages.clients_section.partnership_label') }}</p>
            <div class="flex flex-wrap gap-4 justify-center">
                @foreach([
                    'But. Beijing Power Electrical Company',
                    'The Second Construction Engineering Bireu',
                    'China Harbor Indonesia',
                    'But. CCCC China Harbor Consultant',
                ] as $partner)
                    <div class="bg-navy/30 border border-white/10 rounded-lg px-6 py-3 text-white/70 text-sm">{{ $partner }}</div>
                @endforeach
            </div>
        </div>
    </div>
</section>
