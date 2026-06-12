@extends('layouts.app')
@section('title', __('messages.nav.work').' — '.setting('company_name'))
@section('meta', __('messages.work_page.subtitle'))
@section('content')

<x-page-header title="{{ __('messages.nav.work') }}" subtitle="{{ __('messages.work_page.subtitle') }}" />

{{-- Scope of Company / Lingkup Pekerjaan --}}
<section class="bg-white py-20">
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
                    __('messages.about_page.civil_sanitation'), __('messages.work_page.civil_underground'),
                ]],
                [__('messages.about_page.construction_scope'), 'konstruksi.jpg', [
                    __('messages.about_page.scope_erection'),
                    __('messages.about_page.scope_piping'),
                    __('messages.about_page.scope_thermal'),
                    __('messages.about_page.scope_painting'),
                ]],
                [__('messages.scope_titles.equipment'), 'cut-and-fill.jpg', [
                    __('messages.work_page.equipment_item1'),
                    __('messages.work_page.equipment_item2'),
                    __('messages.work_page.equipment_item3'),
                    __('messages.work_page.equipment_item4'),
                    __('messages.work_page.equipment_item5'),
                ]],
                [__('messages.scope_titles.trucking'), 'trucking.jpg', [
                    __('messages.work_page.trucking_item1'),
                    __('messages.work_page.trucking_item2'),
                    __('messages.work_page.trucking_item3'),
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

@endsection
