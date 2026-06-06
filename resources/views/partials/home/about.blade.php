<section id="about" class="bg-surface py-20">
    <div class="max-w-7xl mx-auto px-5">
        <p class="text-primary text-xs font-bold tracking-[0.3em] mb-2">— {{ __('messages.sections.about') }}</p>
        <h2 class="text-ink text-3xl font-black mb-8">{{ setting('company_name') }}</h2>
        <div class="grid md:grid-cols-3 gap-4">
            @foreach(['Profesional','Integrity','Nimble','Target of Work','Awesome','Relationship'] as $val)
                <div class="reveal bg-white rounded-lg p-5 border-l-4 border-primary">
                    <div class="text-ink font-bold">{{ $val }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
