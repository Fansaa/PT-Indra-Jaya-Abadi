<section id="services" class="bg-white min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <p class="text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase">{{ __('messages.sections.services') }}</p>
        <h2 class="text-ink text-3xl md:text-4xl font-black mb-12">{{ __('messages.sections.services') }}</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach([
                ['title' => __('messages.services_data.civil_title'), 'img' => 'sipil1.jpg', 'desc' => __('messages.services_data.civil_desc')],
                ['title' => __('messages.services_data.construction_title'), 'img' => 'konstruksi.jpg', 'desc' => __('messages.services_data.construction_desc')],
                ['title' => __('messages.services_data.equipment_title'), 'img' => 'alat-berat.jpg', 'desc' => __('messages.services_data.equipment_desc')],
            ] as $svc)
                <div class="reveal bg-surface rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow group">
                    <div class="relative h-48 overflow-hidden">
                        <img src="{{ asset('images/'.$svc['img']) }}" alt="{{ $svc['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-navy-dark/60 to-transparent"></div>
                        <h3 class="absolute bottom-4 left-4 text-white text-lg font-black">{{ $svc['title'] }}</h3>
                    </div>
                    <div class="p-5">
                        <p class="text-muted text-sm">{{ $svc['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
