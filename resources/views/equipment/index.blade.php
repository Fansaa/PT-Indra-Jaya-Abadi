@extends('layouts.app')
@section('title', __('messages.nav.equipment').' — '.setting('company_name'))
@section('meta', __('messages.pages.equipment_subtitle'))
@section('content')
<x-page-header title="{{ __('messages.nav.equipment') }}" subtitle="{{ __('messages.pages.equipment_subtitle') }}" />
<section class="bg-white py-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-5">
        @if($equipment->isNotEmpty())
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($equipment as $item)
                    <div class="reveal bg-surface rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow group">
                        <div class="h-52 overflow-hidden bg-navy-dark">
                            <img src="{{ asset($item->image ?: 'images/alat-berat.jpg') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $item->localized('name') }}" loading="lazy">
                        </div>
                        <div class="p-5">
                            <h3 class="text-ink font-bold text-lg">{{ $item->localized('name') }}</h3>
                            @if($item->localized('description'))
                                <p class="text-muted text-sm mt-2">{{ $item->localized('description') }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted text-center py-20">{{ __('messages.pages.equipment_empty') }}</p>
        @endif
    </div>
</section>
@endsection
