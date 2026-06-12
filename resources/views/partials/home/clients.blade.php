<section class="bg-navy-dark min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <p class="text-primary text-xs font-bold tracking-[0.3em] text-center mb-4 uppercase">{{ __('messages.sections.clients') }}</p>
        <h3 class="text-white text-4xl md:text-5xl font-black text-center mb-14">{{ __('messages.clients_section.title') }}</h3>

        {{-- Klien --}}
        <p class="text-primary text-xs font-bold tracking-[0.3em] text-center mb-6 uppercase">{{ __('messages.clients_section.klien_label') }}</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-14">
            @foreach(array_slice(config('clients.klien'), 0, 8) as [$name, $type])
                <div class="flex items-center justify-center bg-navy/50 border border-white/10 rounded-2xl p-8 min-h-28 text-center hover:border-primary/50 transition-colors">
                    <div class="text-white font-bold">{{ $name }}</div>
                </div>
            @endforeach
        </div>

        {{-- Mitra --}}
        <div class="border-t border-white/10 pt-16">
            <p class="text-primary text-xs font-bold tracking-[0.3em] text-center mb-8 uppercase">{{ __('messages.clients_section.mitra_label') }}</p>
            <div class="flex flex-wrap gap-4 justify-center">
                @foreach(array_slice(config('clients.mitra'), 0, 8) as [$name, $type])
                    <div class="bg-navy/30 border border-white/10 rounded-lg px-6 py-3 text-white/70 text-sm">{{ $name }}</div>
                @endforeach
            </div>
        </div>

        <div class="text-center mt-14">
            <a href="{{ route('about') }}#klien-mitra"
               class="group relative inline-block overflow-hidden bg-primary text-navy-dark font-bold text-sm tracking-wide px-8 py-4 rounded-full shadow-lg shadow-primary/20 transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-xl hover:shadow-primary/40">
                <span class="relative z-10">{{ __('messages.clients_section.view_all') }}</span>
                {{-- shine sweep --}}
                <span class="pointer-events-none absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/50 to-transparent transition-transform duration-700 ease-out group-hover:translate-x-full"></span>
            </a>
        </div>
    </div>
</section>
