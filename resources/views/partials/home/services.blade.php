<section id="services" class="bg-white min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <p class="text-primary text-xs font-bold tracking-[0.3em] mb-4 uppercase">{{ __('messages.sections.services') }}</p>
        <h2 class="text-ink text-4xl md:text-5xl font-black mb-14">{{ __('messages.sections.services') }}</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach([
                ['title' => __('messages.services_data.civil_title'), 'img' => 'sipil1.jpg', 'desc' => __('messages.services_data.civil_desc')],
                ['title' => __('messages.services_data.construction_title'), 'img' => 'konstruksi.jpg', 'desc' => __('messages.services_data.construction_desc')],
                ['title' => __('messages.services_data.work_title'), 'img' => 'cut-and-fill.jpg', 'desc' => __('messages.services_data.work_desc')],
                ['title' => __('messages.services_data.trucking_title'), 'img' => 'trucking.jpg', 'desc' => __('messages.services_data.trucking_desc')],
            ] as $svc)
                <div class="reveal bg-surface rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow group">
                    <div class="relative h-72 overflow-hidden">
                        <img src="{{ asset('images/'.$svc['img']) }}" alt="{{ $svc['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-navy-dark/80 to-transparent"></div>
                        <h3 class="absolute bottom-5 left-5 text-white text-xl font-black">{{ $svc['title'] }}</h3>
                    </div>
                    <div class="p-7">
                        <p class="text-muted">{{ $svc['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
