<footer class="bg-navy-dark text-white/70 mt-0">
    <div class="max-w-7xl mx-auto px-5 py-16 grid md:grid-cols-3 gap-10">
        <div>
            <div class="text-white font-black text-lg mb-2">{{ setting('company_name') }}</div>
            <p class="text-sm leading-relaxed">{{ setting('tagline') }}</p>
        </div>
        <div class="text-sm space-y-2">
            <div class="text-white font-bold text-sm mb-4 uppercase tracking-widest">{{ __('messages.sections.contact') }}</div>
            <div class="flex items-start gap-2"><span class="text-primary shrink-0">📍</span> {{ setting('address') }}</div>
            <div class="flex items-center gap-2"><span class="text-primary shrink-0">📞</span> {{ setting('phone') }}</div>
            @php $ep = explode('@', setting('email', '')); @endphp
            <div class="flex items-center gap-2"><span class="text-primary shrink-0">✉</span>
                <span class="js-email" data-u="{{ $ep[0] ?? '' }}" data-d="{{ $ep[1] ?? '' }}">{{ $ep[0] ?? '' }} [at] {{ $ep[1] ?? '' }}</span>
            </div>
        </div>
        <div class="md:text-right">
            <div class="text-white font-bold text-sm mb-4 uppercase tracking-widest">{{ __('messages.footer.nav_title') }}</div>
            <nav class="flex flex-col gap-2.5 text-sm md:items-end">
                <a href="{{ url('/') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.home') }}</a>
                <a href="{{ url('/about') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.about') }}</a>
                <a href="{{ url('/projects') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.projects') }}</a>
                <a href="{{ url('/gallery') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.gallery') }}</a>
                <a href="{{ url('/experience') }}" class="hover:text-primary transition-colors">{{ __('messages.nav.experience') }}</a>
            </nav>
        </div>
    </div>
    <div class="border-t border-white/10 text-center text-xs py-4">
        © {{ date('Y') }} {{ setting('company_name') }}. All rights reserved.
    </div>
</footer>
