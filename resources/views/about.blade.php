@extends('layouts.app')
@section('title', __('messages.sections.about').' — '.setting('company_name'))
@section('meta', __('messages.about_page.meta_desc'))
@section('content')

<x-page-header title="{{ __('messages.sections.about') }}" subtitle="{{ __('messages.about_page.intro_label') }}" />

{{-- Introduction --}}
<section class="bg-white min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="reveal-left">
                <p class="text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase">{{ __('messages.about_page.intro_label') }}</p>
                <h2 class="text-ink text-3xl font-black mb-6">{{ setting('company_name') }}</h2>
                <p class="text-muted leading-relaxed mb-4">{{ __('messages.about_page.desc1') }}</p>
                <p class="text-muted leading-relaxed mb-4">{{ __('messages.about_page.desc2') }}</p>
                <ul class="mb-4 space-y-1">
                    <li class="flex items-center gap-2 text-muted"><span class="text-primary">▪</span> PT Waringin Jaya Abadi</li>
                    <li class="flex items-center gap-2 text-muted"><span class="text-primary">▪</span> PT Jagat Baratama</li>
                </ul>
                <p class="text-muted leading-relaxed">{{ __('messages.about_page.desc3') }}</p>
            </div>
            <div class="reveal-right flex items-center justify-center">
                <div class="group relative overflow-hidden bg-navy rounded-2xl p-16 shadow-[0_20px_60px_rgba(26,46,74,0.5)] flex items-center justify-center w-full max-w-md transition-all duration-500 hover:scale-[1.03] hover:shadow-[0_30px_80px_rgba(26,46,74,0.7)] cursor-default">
                    <div class="absolute inset-0 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-500"
                         style="background: linear-gradient(135deg, rgba(255,255,255,0) 20%, rgba(255,255,255,0.07) 50%, rgba(255,255,255,0) 80%);"></div>
                    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>
                    <img src="{{ asset('images/logo.png') }}" class="w-full relative z-10" alt="{{ setting('company_name') }}">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Vision & Mission --}}
<section class="bg-navy-dark min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <p class="reveal text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase text-center">{{ __('messages.about_page.vision_mission_label') }}</p>
        <h2 class="reveal text-white text-3xl font-black text-center mb-10">{{ __('messages.about_page.vision_mission_label') }}</h2>
        <div class="grid md:grid-cols-2 gap-8">
            <div class="reveal-left bg-navy/50 border border-white/10 rounded-xl p-10">
                <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center text-black font-black text-xl mb-4">V</div>
                <h3 class="text-white text-xl font-black mb-4">{{ __('messages.about_page.vision_title') }}</h3>
                <p class="text-white/70 leading-relaxed">{{ __('messages.about_page.vision_text') }}</p>
            </div>
            <div class="reveal-right bg-navy/50 border border-white/10 rounded-xl p-10 flex flex-col items-end">
                <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center text-black font-black text-xl mb-4">M</div>
                <h3 class="text-white text-xl font-black mb-4 text-right">{{ __('messages.about_page.mission_title') }}</h3>
                <p class="text-white/70 leading-relaxed text-right">{{ __('messages.about_page.mission_text') }}</p>
            </div>
        </div>
    </div>
</section>

{{-- Culture PINTAR --}}
<section class="bg-surface min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <p class="reveal text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase text-center">{{ __('messages.about_page.culture_label') }}</p>
        <h2 class="reveal text-ink text-3xl font-black text-center mb-10">{{ __('messages.about_page.culture_title') }}</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach([
                ['P', 'pintar_p_name', 'pintar_p_desc'],
                ['I', 'pintar_i_name', 'pintar_i_desc'],
                ['N', 'pintar_n_name', 'pintar_n_desc'],
                ['T', 'pintar_t_name', 'pintar_t_desc'],
                ['A', 'pintar_a_name', 'pintar_a_desc'],
                ['R', 'pintar_r_name', 'pintar_r_desc'],
            ] as [$letter, $nameKey, $descKey])
                <div class="reveal bg-white rounded-xl p-6 border-t-4 border-primary shadow-sm hover:shadow-md transition-shadow flex flex-col items-center text-center">
                    <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center text-black font-black text-2xl mb-4">{{ $letter }}</div>
                    <h4 class="text-ink font-bold text-sm mb-2">{{ __('messages.about_page.'.$nameKey) }}</h4>
                    <p class="text-muted text-xs leading-relaxed">{{ __('messages.about_page.'.$descKey) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Scope of Company --}}
<section class="bg-white min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <p class="reveal text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase">{{ __('messages.about_page.scope_label') }}</p>
        <h2 class="reveal text-ink text-3xl font-black mb-10">{{ __('messages.about_page.scope_title') }}</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach([
                [__('messages.scope_titles.civil'), 'sipil1.jpg', [
                    __('messages.about_page.civil_foundation'),
                    __('messages.about_page.scope_structure'),
                    __('messages.about_page.scope_dike'),
                    __('messages.about_page.scope_retaining'), __('messages.about_page.scope_paving'),
                    __('messages.about_page.scope_road_pavement'), __('messages.about_page.scope_graveling'),
                    __('messages.about_page.civil_sanitation'), 'U/G Facilities',
                ]],
                [__('messages.about_page.construction_scope'), 'konstruksi.jpg', [
                    __('messages.about_page.scope_erection'),
                    __('messages.about_page.scope_piping'),
                    __('messages.about_page.scope_thermal'),
                    __('messages.about_page.scope_painting'),
                ]],
                [__('messages.scope_titles.equipment'), 'alat-berat.jpg', [
                    __('messages.about_page.scope_excavator'), __('messages.about_page.scope_breaker'), __('messages.about_page.scope_loader'),
                    __('messages.about_page.scope_trucking'), __('messages.about_page.scope_forklift'), __('messages.about_page.scope_crane'),
                ]],
                [__('messages.scope_titles.maintenance'), 'Pekerjaan-PUMPIT.jpg', [
                    __('messages.about_page.scope_repair'),
                    __('messages.about_page.scope_retubing'),
                ]],
                [__('messages.scope_titles.building'), 'about-header.jpg', [
                    __('messages.about_page.building_foundation'), __('messages.about_page.scope_wall_roof'),
                    __('messages.about_page.scope_interior'), __('messages.about_page.scope_architectural'),
                    __('messages.about_page.building_renovation'),
                    __('messages.about_page.building_demolition'), __('messages.about_page.building_design_build'),
                ]],
                [__('messages.scope_titles.general'), '20140606_094835.jpg', [
                    __('messages.about_page.scope_landscape'),
                    __('messages.about_page.scope_public_facilities'),
                    __('messages.about_page.scope_site_prep'), __('messages.about_page.scope_embankment'),
                    __('messages.about_page.scope_road'), __('messages.about_page.scope_plant_maintenance'),
                ]],
            ] as [$title, $img, $items])
                <div class="reveal bg-surface rounded-xl overflow-hidden shadow-sm">
                    <div class="relative h-44">
                        <img src="{{ asset('images/'.$img) }}" class="w-full h-full object-cover" alt="{{ $title }}">
                        <div class="absolute inset-0 bg-navy-dark/60"></div>
                        <h3 class="absolute bottom-3 left-4 text-white font-black text-lg">{{ $title }}</h3>
                    </div>
                    <ul class="p-5 space-y-1.5">
                        @foreach($items as $i => $item)
                            <li class="flex items-start gap-2 text-sm text-muted">
                                <span class="text-primary shrink-0">{{ $i+1 }}.</span>{{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Civil Struktur Foundation --}}
<section class="bg-surface min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <div class="grid md:grid-cols-2 gap-10 items-center">
            <img src="{{ asset('images/sipil-struktur.jpg') }}" class="reveal-left rounded-xl w-full h-80 object-cover" alt="">
            <div class="reveal-right">
                <p class="text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase">{{ __('messages.about_page.civil_struct_label') }}</p>
                <h2 class="text-ink text-3xl font-black mb-5">{{ __('messages.about_page.civil_struct_title') }}</h2>
                <ul class="space-y-3">
                    @foreach([
                        __('messages.about_page.civil_struct_item1'),
                        __('messages.about_page.civil_struct_item2'),
                        __('messages.about_page.civil_struct_item3'),
                        __('messages.about_page.civil_struct_item4'),
                    ] as $item)
                        <li class="flex items-center gap-3 text-muted">
                            <span class="w-6 h-6 bg-primary/20 rounded flex items-center justify-center text-primary text-xs font-bold shrink-0">✓</span>
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- Corporation Partnership --}}
<section class="bg-navy-dark min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <p class="reveal text-primary text-xs font-bold tracking-[0.3em] text-center mb-3 uppercase">{{ __('messages.about_page.partnership_label') }}</p>
        <h2 class="reveal text-white text-3xl font-black text-center mb-10">{{ __('messages.about_page.partnership_title') }}</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach([
                ['PT PLN (Persero)', __('messages.about_page.client_pln_type')],
                ['PT Krakatau Steel', __('messages.about_page.client_steel_type')],
                ['Indonesia Power', __('messages.about_page.client_power_type')],
                ['PT Lestari Banten Energi', __('messages.about_page.client_coal_type')],
                ['But. Beijing Power Electrical Company', __('messages.about_page.client_intl_type')],
                ['The Second Construction Engineering Bireu', __('messages.about_page.client_construction_type')],
                ['China Harbor Indonesia', __('messages.about_page.client_harbor_type')],
                ['But. CCCC China Harbor Consultant', __('messages.about_page.client_consultant_type')],
                ['PT. Hutama Karya', __('messages.about_page.client_construction_type')],
                ['PT. Dahana (Persero)', __('messages.about_page.client_mining_type')],
                ['PT. Benteng Indo Raya', __('messages.about_page.client_construction_type')],
                ['KSO Tata Wasco', __('messages.about_page.client_joint_type')],
            ] as [$name, $type])
                <div class="reveal bg-navy/50 border border-white/10 rounded-xl p-6 text-center">
                    <div class="text-white font-bold text-sm mb-1">{{ $name }}</div>
                    <div class="text-white/60 text-xs">{{ $type }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Legalitas --}}
<section class="bg-white min-h-screen flex items-center py-20">
    <div class="max-w-7xl mx-auto px-5 w-full">
        <p class="reveal text-primary text-xs font-bold tracking-[0.3em] mb-3 uppercase">{{ __('messages.sections.legality') }}</p>
        <h2 class="reveal text-ink text-3xl font-black mb-10">{{ __('messages.about_page.legality_title') }}</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5 items-stretch">
            @foreach([
                [__('messages.legality.akta_full_name'), __('messages.legality.akta_desc'),     'Akta-Pendirian-PT.-Indra-Jaya-Abadi.jpg'],
                [__('messages.legality.akta_bap_name'), __('messages.legality.akta_bap_desc'), 'Akta-PT.jpg'],
                [__('messages.legality.akta_pkr_name'), __('messages.legality.akta_pkr_desc'), 'Akta-Perubahan.jpg'],
                [__('messages.legality.sbu_full_name'),  __('messages.legality.sbu_full_desc'), 'SBU-PT.-Indra-Jaya-Abadi-1.jpg'],
                [__('messages.legality.iujk_name'),      __('messages.legality.iujk_desc'),     'SBU-PT.-Indra-Jaya-Abadi-2.jpg'],
                [__('messages.legality.siup_full_name'), __('messages.legality.siup_full_desc'),'SIUP-Menengah.jpg'],
                [__('messages.legality.tdp_full_name'),  __('messages.legality.tdp_full_desc'), 'TDP-PT.-Indra-Jaya-Abadi.jpg'],
            ] as [$name, $desc, $img])
                <div class="reveal group h-full">
                    <div class="rounded-xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-md transition-shadow flex flex-col h-full">
                        <div class="relative h-56 bg-slate-100 overflow-hidden cursor-pointer flex-shrink-0"
                             onclick="openLightbox('{{ asset('images/'.$img) }}', '{{ $name }}')">
                            <img src="{{ asset('images/'.$img) }}" alt="{{ $name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition"></div>
                        </div>
                        <div class="p-4 flex flex-col flex-1">
                            <div class="text-ink font-bold text-sm leading-snug flex-1">{{ $name }}</div>
                            <div class="text-muted text-xs mt-2">{{ $desc }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection

@push('modals')
<style>
#lightbox { transition: opacity 0.25s ease; }
#lightbox-card { transition: transform 0.25s cubic-bezier(0.34,1.56,0.64,1), opacity 0.25s ease; }
#lightbox.entering { opacity: 0; }
#lightbox.entering #lightbox-card { transform: scale(0.85); opacity: 0; }
</style>

<div id="lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/30 p-4" onclick="closeLightbox()">
    <div id="lightbox-card" class="relative bg-white rounded-xl shadow-2xl w-80 overflow-hidden" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100">
            <p id="lightbox-caption" class="text-ink font-bold text-xs leading-snug pr-2"></p>
            <button onclick="closeLightbox()" class="text-muted hover:text-ink text-xl leading-none flex-shrink-0">&times;</button>
        </div>
        <div class="p-3 bg-slate-50">
            <img id="lightbox-img" src="" alt="" class="w-full rounded" style="display:block;">
        </div>
    </div>
</div>
<script>
function openLightbox(src, caption) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox-caption').textContent = caption;
    const lb = document.getElementById('lightbox');
    lb.classList.remove('hidden');
    lb.classList.add('flex', 'entering');
    document.body.style.overflow = 'hidden';
    document.querySelector('main').style.filter = 'blur(4px)';
    document.querySelector('main').style.transition = 'filter 0.25s ease';
    requestAnimationFrame(() => requestAnimationFrame(() => lb.classList.remove('entering')));
}
function closeLightbox() {
    const lb = document.getElementById('lightbox');
    lb.classList.add('entering');
    document.querySelector('main').style.filter = '';
    setTimeout(() => {
        lb.classList.add('hidden');
        lb.classList.remove('flex', 'entering');
        document.body.style.overflow = '';
    }, 250);
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
</script>
@endpush
