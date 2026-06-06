<section id="services" class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-5">
        <p class="text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase">— {{ __('messages.sections.services') }}</p>
        <h2 class="text-ink text-3xl md:text-4xl font-black mb-12">{{ __('messages.sections.services') }}</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach([
                [
                    'title' => 'Pekerjaan Sipil',
                    'img' => 'sipil1.jpg',
                    'desc' => 'Pengerjaan sipil skala besar mencakup pondasi, struktur, dan infrastruktur.',
                    'items' => ['Fondasi & Piling Bore Pile','Structure Concrete','Dike & Tank Foundation','Retaining Wall','Road & Pavement','Graveling','Sanitasi & Drainase','Underground Facilities'],
                ],
                [
                    'title' => 'Konstruksi',
                    'img' => 'konstruksi.jpg',
                    'desc' => 'Layanan konstruksi dan instalasi peralatan industri berskala besar.',
                    'items' => ['Erection of Equipment','Piping Installation','Thermal Insulation','Painting & Sand Blasting','Welding (Long Sim, MPH)','Electrostatic Precipitator','Labour Supply'],
                ],
                [
                    'title' => 'Sewa Alat Berat',
                    'img' => 'alat-berat.jpg',
                    'desc' => 'Armada alat berat lengkap dengan operator terlatih dan berpengalaman.',
                    'items' => ['Excavator','Breaker','Loader','Trucking / Dump Truck','Forklift','Crane'],
                ],
            ] as $svc)
                <div class="reveal bg-surface rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow group">
                    <div class="relative h-48 overflow-hidden">
                        <img src="{{ asset('images/'.$svc['img']) }}" alt="{{ $svc['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-navy-dark/60 to-transparent"></div>
                        <h3 class="absolute bottom-4 left-4 text-white text-lg font-black">{{ $svc['title'] }}</h3>
                    </div>
                    <div class="p-5">
                        <p class="text-muted text-sm mb-4">{{ $svc['desc'] }}</p>
                        <ul class="space-y-1">
                            @foreach($svc['items'] as $item)
                                <li class="text-ink text-sm flex items-start gap-2">
                                    <span class="text-primary mt-0.5 shrink-0">▪</span>{{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
