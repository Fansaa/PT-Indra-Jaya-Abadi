<section id="contact" class="bg-surface min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full grid md:grid-cols-2 gap-14">
        <div>
            <p class="text-primary text-xs font-bold tracking-[0.3em] mb-4">{{ __('messages.sections.contact') }}</p>
            <h2 class="text-ink text-4xl md:text-5xl font-black mb-8">{{ __('messages.sections.contact') }}</h2>
            <div class="space-y-4 text-muted mb-8">
                <div class="flex items-start gap-3">
                    <span class="text-xl shrink-0">📍</span>
                    <span>{{ setting('address') }}</span>
                </div>
                <div class="flex items-start gap-3">
                    <span class="text-xl shrink-0">📞</span>
                    <span>{{ setting('phone') }}</span>
                </div>
                @php $ep = explode('@', setting('email', '')); @endphp
                <div class="flex items-start gap-3">
                    <span class="text-xl shrink-0">✉</span>
                    <span class="js-email" data-u="{{ $ep[0] ?? '' }}" data-d="{{ $ep[1] ?? '' }}">{{ $ep[0] ?? '' }} [at] {{ $ep[1] ?? '' }}</span>
                </div>
            </div>
            @php
                $mapsRaw = setting('maps_embed', '');
                $mapsHost = parse_url($mapsRaw, PHP_URL_HOST);
                $mapsUrl = ($mapsHost === 'www.google.com') ? $mapsRaw : '';
            @endphp
            <iframe src="{{ $mapsUrl }}" title="Lokasi PT Indra Jaya Abadi" class="w-full h-72 rounded-xl border-0" loading="lazy"></iframe>
        </div>
        @include('partials.home.contact-form')
    </div>
</section>
