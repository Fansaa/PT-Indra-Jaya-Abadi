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
            <div class="reveal-right grid grid-cols-2 gap-4">
                <img src="{{ asset('images/IMG-20130514-00323_n.webp') }}" class="rounded-xl w-full h-56 object-cover" alt="Project">
                <img src="{{ asset('images/20150420_095922.webp') }}" class="rounded-xl w-full h-56 object-cover" alt="Project">
                <img src="{{ asset('images/header1.webp') }}" class="rounded-xl w-full h-56 object-cover col-span-2" alt="Project">
            </div>
        </div>
    </div>
</section>
