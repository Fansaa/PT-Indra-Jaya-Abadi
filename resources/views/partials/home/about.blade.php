<section id="about" class="bg-surface min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="reveal-left">
                <p class="text-primary text-xs font-bold tracking-[0.3em] mb-4 uppercase">{{ __('messages.sections.about') }}</p>
                <h2 class="text-ink text-4xl md:text-5xl font-black mb-7 leading-tight">{{ setting('company_name') }}</h2>
                <p class="text-muted text-base leading-relaxed mb-5">{{ __('messages.about_section.desc1') }}</p>
                <p class="text-muted text-base leading-relaxed mb-8">{{ __('messages.about_section.desc2') }}</p>
                <a href="{{ url('/about') }}" class="inline-flex items-center gap-2 bg-primary text-black px-8 py-4 rounded font-bold hover:bg-yellow-400 transition-colors text-base">
                    {{ __('messages.common.read_more') }}
                </a>
            </div>
            <div class="reveal-right flex items-center justify-center">
                <div class="group relative overflow-hidden bg-navy rounded-2xl p-16 shadow-[0_20px_60px_rgba(26,46,74,0.5)] flex items-center justify-center w-full max-w-md transition-all duration-500 hover:scale-[1.03] hover:shadow-[0_30px_80px_rgba(26,46,74,0.7)] cursor-default">
                    {{-- shine sweep --}}
                    <div class="absolute inset-0 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-500"
                         style="background: linear-gradient(135deg, rgba(255,255,255,0) 20%, rgba(255,255,255,0.07) 50%, rgba(255,255,255,0) 80%);"></div>
                    {{-- top edge highlight --}}
                    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>
                    <img src="{{ asset('images/logo.png') }}" class="w-full relative z-10" alt="{{ setting('company_name') }}">
                </div>
            </div>
        </div>
    </div>
</section>
