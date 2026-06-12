<section class="bg-navy-dark min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <p class="text-primary text-xs font-bold tracking-[0.3em] text-center mb-4 uppercase">{{ __('messages.sections.clients') }}</p>
        <h3 class="text-white text-4xl md:text-5xl font-black text-center mb-14">{{ __('messages.clients_section.title') }}</h3>

        {{-- Klien --}}
        <p class="text-primary text-xs font-bold tracking-[0.3em] text-center mb-6 uppercase">{{ __('messages.clients_section.klien_label') }}</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-14">
            @foreach(array_slice(config('clients.klien'), 0, 8) as [$name, $type])
                <div class="bg-navy/50 border border-white/10 rounded-2xl p-8 text-center hover:border-primary/50 transition-colors">
                    <div class="text-white font-bold mb-2">{{ $name }}</div>
                    <div class="text-white/60 text-sm">{{ __('messages.partner_types.'.$type) }}</div>
                </div>
            @endforeach
        </div>

        {{-- Mitra --}}
        <div class="border-t border-white/10 pt-12">
            <p class="text-primary text-xs font-bold tracking-[0.3em] text-center mb-6 uppercase">{{ __('messages.clients_section.mitra_label') }}</p>
            <div class="flex flex-wrap gap-4 justify-center">
                @foreach(array_slice(config('clients.mitra'), 0, 8) as [$name, $type])
                    <div class="bg-navy/30 border border-white/10 rounded-lg px-6 py-3 text-white/70 text-sm">{{ $name }}</div>
                @endforeach
            </div>
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('about') }}#klien-mitra" class="inline-flex items-center gap-2 text-primary font-bold text-sm tracking-wide hover:gap-3 transition-all">
                {{ __('messages.clients_section.view_all') }}
                <span>&rarr;</span>
            </a>
        </div>
    </div>
</section>
