<section id="legality" class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-5">
        <p class="text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase">{{ __('messages.sections.legality') }}</p>
        <h2 class="text-ink text-3xl font-black mb-10">{{ __('messages.sections.legality') }}</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @foreach([
                [__('messages.legality.akta_name'), __('messages.legality.akta_desc'), 'Akta-Pendirian-PT.-Indra-Jaya-Abadi.jpg'],
                [__('messages.legality.siup_name'), __('messages.legality.siup_desc'), 'SIUP-Menengah.jpg'],
                [__('messages.legality.tdp_name'),  __('messages.legality.tdp_desc'),  'TDP-PT.-Indra-Jaya-Abadi.jpg'],
                [__('messages.legality.sbu_name'),  __('messages.legality.sbu_desc'),  'SBU-PT.-Indra-Jaya-Abadi-1.jpg'],
            ] as [$name, $desc, $img])
                <div class="reveal group">
                    <div class="rounded-xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                        <div class="relative h-40 bg-slate-100 overflow-hidden">
                            <img src="{{ asset('images/'.$img) }}" alt="{{ $name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-4">
                            <div class="text-ink font-bold text-sm">{{ $name }}</div>
                            <div class="text-muted text-xs mt-1">{{ $desc }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
