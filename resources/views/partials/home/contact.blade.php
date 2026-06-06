<section id="contact" class="bg-surface min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full grid md:grid-cols-2 gap-10">
        <div>
            <p class="text-primary text-xs font-bold tracking-[0.3em] mb-2">{{ __('messages.sections.contact') }}</p>
            <h2 class="text-ink text-3xl font-black mb-6">{{ __('messages.sections.contact') }}</h2>
            <div class="space-y-3 text-muted text-sm mb-6">
                <div>📍 {{ setting('address') }}</div>
                <div>📞 {{ setting('phone') }}</div>
                <div>✉ {{ setting('email') }}</div>
            </div>
            <iframe src="{{ setting('maps_embed') }}" class="w-full h-56 rounded-lg border-0" loading="lazy"></iframe>
        </div>
        @include('partials.home.contact-form')
    </div>
</section>
