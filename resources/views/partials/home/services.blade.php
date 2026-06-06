<section id="services" class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-5">
        <p class="text-primary text-xs font-bold tracking-[0.3em] mb-2">— {{ __('messages.sections.services') }}</p>
        <h2 class="text-ink text-3xl font-black mb-8">{{ __('messages.sections.services') }}</h2>
        <div class="grid md:grid-cols-3 gap-5">
            @foreach([
                ['Pekerjaan Sipil','Excavation, drainage, pondasi, struktur beton'],
                ['Konstruksi','Welding, instalasi, fabrication, erection'],
                ['Sewa Alat Berat','Excavator, crane, dump truck, forklift'],
            ] as [$t,$d])
                <div class="reveal bg-surface rounded-lg p-6 border-t-4 border-primary">
                    <h3 class="text-ink font-bold mb-2">{{ $t }}</h3>
                    <p class="text-muted text-sm">{{ $d }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
